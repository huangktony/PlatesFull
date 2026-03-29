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

import json
import traceback
from functools import lru_cache
from typing import Any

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
    settings = get_settings()
    app.run(host=settings.flask_host, port=settings.flask_port)
