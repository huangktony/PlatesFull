from __future__ import annotations

"""Flask entrypoint for chef matching.

Control flow for POST /match-chefs:
1. Parse and validate the incoming request payload.
2. Load the normalized chef catalog from the SQL dump.
3. Filter chefs by ZIP proximity and dietary support.
4. Embed the request cuisine + description text.
5. Fetch only the filtered chefs' embeddings from Supabase.
6. Score with cosine similarity and return the top 5 matches.
"""

import hmac
import json
import sys
import traceback
from functools import lru_cache
from typing import Any, Iterator

from dotenv import load_dotenv
from flask import Flask, jsonify, request
from sentence_transformers import SentenceTransformer
from supabase import Client, create_client

try:
    from backend.config import BACKEND_DIR, get_settings
    from backend.matching import (
        build_semantic_text,
        cosine_similarity,
        filter_chefs,
        parse_match_request,
    )
    from backend.sql_dump_loader import ChefCatalog, ChefRecord, load_chef_catalog
except ModuleNotFoundError:  # pragma: no cover - supports `python backend/app.py`
    from config import BACKEND_DIR, get_settings
    from matching import (
        build_semantic_text,
        cosine_similarity,
        filter_chefs,
        parse_match_request,
    )
    from sql_dump_loader import ChefCatalog, ChefRecord, load_chef_catalog


load_dotenv(BACKEND_DIR / ".env")

app = Flask(__name__)


@lru_cache(maxsize=1)
def get_catalog() -> ChefCatalog:
    """Parse database.sql once and keep the normalized chef catalog in memory."""
    settings = get_settings()
    return load_chef_catalog(settings.sql_dump_path)


@lru_cache(maxsize=1)
def get_model() -> SentenceTransformer:
    """Load the embedding model once so repeated requests stay fast."""
    settings = get_settings()
    return SentenceTransformer(settings.embedding_model_name)


@lru_cache(maxsize=1)
def get_supabase_client() -> Client:
    """Create the Supabase client once for embedding lookups."""
    settings = get_settings()
    if not settings.supabase_url or not settings.supabase_service_role_key:
        raise RuntimeError(
            "SUPABASE_URL and SUPABASE_SERVICE_ROLE_KEY must be configured"
        )
    return create_client(settings.supabase_url, settings.supabase_service_role_key)


def embed_text(text: str) -> list[float]:
    """Generate a normalized embedding for the request's semantic text."""
    model = get_model()
    embedding = model.encode(text, normalize_embeddings=True)
    return embedding.tolist()


def parse_embedding(value: Any) -> list[float]:
    """Accept embeddings in JSON/list/string form and convert them to floats."""
    if isinstance(value, list):
        return [float(item) for item in value]

    if isinstance(value, str):
        text = value.strip()
        if not text:
            return []
        try:
            decoded = json.loads(text)
            if isinstance(decoded, list):
                return [float(item) for item in decoded]
        except json.JSONDecodeError:
            pass

        if text.startswith("[") and text.endswith("]"):
            text = text[1:-1]
        if not text:
            return []
        return [float(item.strip()) for item in text.split(",") if item.strip()]

    return []


def candidate_lookup_value(chef: ChefRecord) -> Any:
    """Choose the key used to join local chefs with Supabase embedding rows."""
    settings = get_settings()
    if settings.supabase_vector_lookup_key == "chef_unique_id":
        return chef.chef_unique_id
    return chef.chef_id


def fetch_candidate_embeddings(candidates: list[ChefRecord]) -> dict[Any, list[float]]:
    """Fetch embeddings only for already-filtered chefs to limit Supabase work."""
    if not candidates:
        return {}

    settings = get_settings()
    supabase = get_supabase_client()
    values = [candidate_lookup_value(candidate) for candidate in candidates]
    select_clause = f"{settings.supabase_vector_id_column}, {settings.supabase_vector_embedding_column}"

    response = (
        supabase.table(settings.supabase_vector_table)
        .select(select_clause)
        .in_(settings.supabase_vector_id_column, values)
        .execute()
    )

    embeddings: dict[Any, list[float]] = {}
    for row in response.data or []:
        lookup_value = row.get(settings.supabase_vector_id_column)
        embedding = parse_embedding(row.get(settings.supabase_vector_embedding_column))
        if lookup_value is None or not embedding:
            continue
        embeddings[lookup_value] = embedding

    return embeddings


def serialize_match(chef: ChefRecord, similarity: float) -> dict[str, Any]:
    """Shape one ranked chef into the JSON response returned to the caller."""
    return {
        "chef": {
            "chef_id": chef.chef_id,
            "chef_unique_id": chef.chef_unique_id,
            "name": chef.display_name,
            "first_name": chef.first_name,
            "last_name": chef.last_name,
            "interested_in": chef.interested_in,
            "city_name": chef.city_name,
            "postal_codes": chef.postal_codes,
            "cuisines": chef.cuisines,
            "dietary_support": chef.dietary_support,
            "languages": chef.languages,
            "areas_of_expertise": chef.areas_of_expertise,
            "usp": chef.usp,
            "hourly_charges": chef.hourly_charges,
            "minimum_spend": chef.minimum_spend,
            "about_summary": chef.about_summary,
        },
        "similarity": round(similarity, 6),
    }

### REMBEDDING INCREMENTALLY ###

REEMBED_BATCH_SIZE = 64


def _join_list(values: Any) -> str:
    if not values:
        return ""
    if isinstance(values, str):
        return values
    return ", ".join(str(v) for v in values if v)


def build_chef_text(chef: ChefRecord) -> str:
    """Reconstruct the canonical embedding text for a chef.

    Format: "Cuisines: ... | Expertise: ... | Specialties: ... | Dietary: ... | <about>"
    Empty sections are omitted.
    """
    parts: list[str] = []

    cuisines = _join_list(chef.cuisines)
    if cuisines:
        parts.append(f"Cuisines: {cuisines}")

    expertise = _join_list(chef.areas_of_expertise)
    if expertise:
        parts.append(f"Expertise: {expertise}")

    # "Specialties" is sourced from chefUSP (sm_chef_usp).
    specialties = _join_list(chef.usp)
    if specialties:
        parts.append(f"Specialties: {specialties}")

    dietary = _join_list(chef.dietary_support)
    if dietary:
        parts.append(f"Dietary: {dietary}")

    about = (chef.about_summary or "").strip()
    if about:
        parts.append(about)

    return " | ".join(parts)


def chunked(seq: list, size: int) -> Iterator[list]:
    for i in range(0, len(seq), size):
        yield seq[i : i + size]


def fetch_existing_row_ids() -> list[Any]:
    """Return every current embedding row id using the configured Supabase key column."""
    settings = get_settings()
    supabase = get_supabase_client()
    table = settings.supabase_vector_table
    id_col = settings.supabase_vector_id_column

    row_ids: list[Any] = []
    page_size = 1000
    start = 0
    while True:
        resp = (
            supabase.table(table)
            .select(id_col)
            .range(start, start + page_size - 1)
            .execute()
        )
        rows = resp.data or []
        for row in rows:
            row_id = row.get(id_col)
            if row_id is None:
                continue
            row_ids.append(row_id)
        if len(rows) < page_size:
            break
        start += page_size
    return row_ids


def insert_embedding_rows(rows: list[dict[str, Any]]) -> None:
    if not rows:
        return
    settings = get_settings()
    supabase = get_supabase_client()
    supabase.table(settings.supabase_vector_table).insert(rows).execute()


def delete_embedding_rows_by_ids(row_ids: list[Any]) -> None:
    """Delete existing embedding rows in batches before rebuilding the table."""
    if not row_ids:
        return

    settings = get_settings()
    supabase = get_supabase_client()
    supabase.table(settings.supabase_vector_table).delete().in_(
        settings.supabase_vector_id_column, row_ids
    ).execute()


def run_reembed() -> dict[str, int]:
    """Rebuild the Supabase embeddings table from the current active chef catalog."""
    settings = get_settings()
    model = get_model()
    catalog = get_catalog()

    existing_row_ids = fetch_existing_row_ids()
    rebuilt_rows: list[tuple[ChefRecord, str]] = []
    skipped_empty_content = 0
    for chef in catalog.chefs:
        fresh_text = build_chef_text(chef)
        if not fresh_text:
            skipped_empty_content += 1
            continue
        rebuilt_rows.append((chef, fresh_text))

    deleted = 0
    for batch in chunked(existing_row_ids, 500):
        delete_embedding_rows_by_ids(batch)
        deleted += len(batch)

    processed = 0
    for batch in chunked(rebuilt_rows, REEMBED_BATCH_SIZE):
        texts = [text for _, text in batch]
        vectors = model.encode(texts, normalize_embeddings=True).tolist()

        rows: list[dict[str, Any]] = []
        for (chef, text), vector in zip(batch, vectors):
            rows.append(
                {
                    settings.supabase_vector_id_column: candidate_lookup_value(chef),
                    "chef_id": chef.chef_id,
                    "chef_unique_id": chef.chef_unique_id,
                    "chef_name": chef.display_name,
                    "content": text,
                    settings.supabase_vector_embedding_column: vector,
                }
            )
        insert_embedding_rows(rows)
        processed += len(rows)
        print(f"  inserted {processed}/{len(rebuilt_rows)}")

    summary = {
        "total_chefs": len(catalog.chefs),
        "deleted_existing_rows": deleted,
        "inserted": processed,
        "skipped_empty_content": skipped_empty_content,
    }
    print(f"reembed summary: {summary}")
    return summary

@app.post("/reembed")
def reembed_route():
    try:
        summary = run_reembed()
        return jsonify({"status": "ok", **summary}), 200
    except Exception as exc:
        traceback.print_exc()
        return jsonify({"error": str(exc)}), 500

### SINGLE-CHEF SYNC (called by PHP when a chef is saved/deleted) ###

# The text column the existing writers (run_reembed, generate_embeddings) populate.
EMBEDDING_TEXT_COLUMN = "content"


def _str_list(value: Any) -> list[str]:
    if not value:
        return []
    if isinstance(value, str):
        return [value]
    return [str(v) for v in value if v]


def chef_from_message(payload: dict[str, Any]) -> ChefRecord:
    """Build a minimal ChefRecord from the fields PHP sends; only embedding inputs matter."""
    return ChefRecord(
        chef_id=payload["chef_id"],
        chef_unique_id=str(payload.get("chef_unique_id") or ""),
        first_name="",
        last_name="",
        display_name=str(payload.get("display_name") or ""),
        interested_in=str(payload.get("interested_in") or ""),
        city_name="",
        postal_codes=[],
        cuisines=_str_list(payload.get("cuisines")),
        dietary_support=_str_list(payload.get("dietary_support")),
        languages=[],
        areas_of_expertise=_str_list(payload.get("areas_of_expertise")),
        usp=_str_list(payload.get("usp")),
        hourly_charges=0.0,
        minimum_spend=0.0,
        about_summary=str(payload.get("about_summary") or ""),
        raw={},
    )


def upsert_chef_embedding(chef: ChefRecord, text: str) -> None:
    settings = get_settings()
    id_col = settings.supabase_vector_id_column
    row = {
        id_col: candidate_lookup_value(chef),
        "chef_id": chef.chef_id,
        "chef_unique_id": chef.chef_unique_id,
        "chef_name": chef.display_name,
        EMBEDDING_TEXT_COLUMN: text,
        settings.supabase_vector_embedding_column: embed_text(text),
    }
    get_supabase_client().table(settings.supabase_vector_table).upsert(
        row, on_conflict=id_col
    ).execute()


def delete_chef_embedding(chef_id: int, chef_unique_id: Any) -> int:
    """Remove the chef's row; returns how many rows were deleted."""
    settings = get_settings()
    id_col = settings.supabase_vector_id_column
    key = chef_unique_id if settings.supabase_vector_lookup_key == "chef_unique_id" else chef_id
    if key in (None, ""):
        raise ValueError("chef_unique_id is required for delete with this lookup key")
    resp = (
        get_supabase_client()
        .table(settings.supabase_vector_table)
        .delete()
        .eq(id_col, key)
        .execute()
    )
    return len(resp.data or [])


@app.post("/chef-changed")
def chef_changed_route():
    # Fail closed: an unset secret must never let every caller through.
    expected = get_settings().chef_webhook_secret
    provided = request.headers.get("X-Webhook-Secret", "")
    if not expected or not hmac.compare_digest(provided, expected):
        return jsonify({"error": "unauthorized"}), 401

    try:
        payload = request.get_json(silent=True) or {}
        event = payload.get("event")
        chef_id = payload.get("chef_id")
        if event not in ("upsert", "delete"):
            raise ValueError("event must be 'upsert' or 'delete'")
        if not isinstance(chef_id, int) or isinstance(chef_id, bool):
            raise ValueError("chef_id must be an integer")

        if event == "delete":
            deleted = delete_chef_embedding(chef_id, payload.get("chef_unique_id"))
            return jsonify({"status": "ok", "event": event, "chef_id": chef_id, "deleted": deleted}), 200

        chef = chef_from_message(payload)
        text = build_chef_text(chef) or chef.display_name
        if not text:
            raise ValueError("chef has no embeddable text")
        upsert_chef_embedding(chef, text)
        return jsonify({"status": "ok", "event": event, "chef_id": chef_id}), 200

    except ValueError as exc:
        return jsonify({"error": str(exc)}), 400
    except Exception as exc:
        traceback.print_exc()
        return jsonify({"error": str(exc)}), 500

@app.get("/health")
def healthcheck():
    settings = get_settings()
    return jsonify(
        {
            "status": "ok",
            "sql_dump_path": str(settings.sql_dump_path),
            "embedding_model": settings.embedding_model_name,
            "vector_table": settings.supabase_vector_table,
        }
    )

@app.post("/match-chefs")
def match_chefs():
    try:
        payload = request.get_json(silent=True) or {}
        match_request = parse_match_request(payload)
        catalog = get_catalog()

        # First-pass filtering is deterministic and cheap: keep only chefs
        # who operate near the ZIP and can handle the requested dietary needs.
        candidates = filter_chefs(catalog.chefs, match_request)

        if not candidates:
            return jsonify({"matches": [], "candidate_count": 0}), 200

        # The semantic ranking phase only runs on the filtered candidates.
        semantic_text = build_semantic_text(match_request)
        query_embedding = embed_text(semantic_text)
        candidate_embeddings = fetch_candidate_embeddings(candidates)

        ranked: list[tuple[ChefRecord, float]] = []
        for chef in candidates:
            embedding = candidate_embeddings.get(candidate_lookup_value(chef))
            if not embedding:
                continue
            ranked.append((chef, cosine_similarity(query_embedding, embedding)))

        ranked.sort(key=lambda item: item[1], reverse=True)
        top_matches = [
            serialize_match(chef, similarity) for chef, similarity in ranked[:5]
        ]

        return (
            jsonify(
                {
                    "matches": top_matches,
                    "candidate_count": len(candidates),
                    "embedded_candidate_count": len(ranked),
                    "request": {
                        "postal_code": match_request.postal_code,
                        "dietary": match_request.dietary,
                        "semantic_text": semantic_text,
                    },
                }
            ),
            200,
        )

    except ValueError as exc:
        return jsonify({"error": str(exc)}), 400
    except Exception as exc:  # pragma: no cover - runtime error path
        traceback.print_exc()
        return jsonify({"error": str(exc)}), 500


if __name__ == "__main__":
    if len(sys.argv) > 1 and sys.argv[1] == "reembed":
        run_reembed()
    else:
        settings = get_settings()
        app.run(host=settings.flask_host, port=settings.flask_port)
