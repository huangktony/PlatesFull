from __future__ import annotations

"""Runtime configuration for the matching service.

This module centralizes the environment variables used by the Flask app so the
rest of the code can ask for a single Settings object instead of reading
os.environ directly.
"""

import os
from dataclasses import dataclass
from functools import lru_cache
from pathlib import Path

from dotenv import load_dotenv


BACKEND_DIR = Path(__file__).resolve().parent
REPO_ROOT = BACKEND_DIR.parent
DEFAULT_SQL_DUMP_PATH = REPO_ROOT / "PlatesFull-New" / "public_html" / "database.sql"

# Prefer backend-local env vars, but also allow a repo-root .env.
load_dotenv(REPO_ROOT / ".env")
load_dotenv(BACKEND_DIR / ".env")


@dataclass(frozen=True)
class Settings:
    sql_dump_path: Path
    supabase_url: str
    supabase_service_role_key: str
    supabase_vector_table: str
    supabase_vector_id_column: str
    supabase_vector_embedding_column: str
    supabase_vector_lookup_key: str
    embedding_model_name: str
    flask_host: str
    flask_port: int
    chef_webhook_secret: str


def resolve_sql_dump_path() -> Path:
    """Use the configured SQL dump when it exists, otherwise fall back locally.

    This keeps machine-specific `.env` files from breaking the app when the repo
    is moved to a different absolute path.
    """
    configured = os.getenv("SQL_DUMP_PATH", "").strip()
    candidates: list[Path] = []

    if configured:
        configured_path = Path(configured).expanduser()
        candidates.append(configured_path)
        if not configured_path.is_absolute():
            candidates.append((REPO_ROOT / configured_path).resolve())

    candidates.append(DEFAULT_SQL_DUMP_PATH)

    for candidate in candidates:
        if candidate.exists():
            return candidate

    return candidates[0]


@lru_cache(maxsize=1)
def get_settings() -> Settings:
    """Read environment variables once and expose them as typed settings."""
    return Settings(
        sql_dump_path=resolve_sql_dump_path(),
        supabase_url=os.getenv("SUPABASE_URL", "").strip(),
        supabase_service_role_key=os.getenv("SUPABASE_SERVICE_ROLE_KEY", "").strip(),
        supabase_vector_table=os.getenv("SUPABASE_VECTOR_TABLE", "chef_embeddings").strip(),
        supabase_vector_id_column=os.getenv("SUPABASE_VECTOR_ID_COLUMN", "chef_id").strip(),
        supabase_vector_embedding_column=os.getenv("SUPABASE_VECTOR_EMBEDDING_COLUMN", "embedding").strip(),
        supabase_vector_lookup_key=os.getenv("SUPABASE_VECTOR_LOOKUP_KEY", "chef_id").strip(),
        embedding_model_name=os.getenv("EMBEDDING_MODEL", "Supabase/gte-small").strip(),
        flask_host=os.getenv("FLASK_HOST", "0.0.0.0").strip(),
        flask_port=int(os.getenv("FLASK_PORT", "4242")),
        chef_webhook_secret=os.getenv("CHEF_WEBHOOK_SECRET", "").strip(),
    )
