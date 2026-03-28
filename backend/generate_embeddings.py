#!/usr/bin/env python3
"""Generate chef embeddings and upload them to Supabase.

Usage (from backend/ with venv activated):
    python generate_embeddings.py
"""

from __future__ import annotations

import json
import sys
from pathlib import Path

from dotenv import load_dotenv
from sentence_transformers import SentenceTransformer
from supabase import create_client

# Allow imports from the backend package
sys.path.insert(0, str(Path(__file__).resolve().parent))

from config import BACKEND_DIR, get_settings
from sql_dump_loader import ChefRecord, load_chef_catalog

load_dotenv(BACKEND_DIR / ".env")


def build_chef_semantic_text(chef: ChefRecord) -> str:
    """Build a rich text representation of the chef for embedding.

    Combines cuisines, areas of expertise, USP, dietary support,
    and about summary into a single searchable string.
    """
    parts = []

    if chef.cuisines:
        parts.append("Cuisines: " + ", ".join(chef.cuisines))

    if chef.areas_of_expertise:
        parts.append("Expertise: " + ", ".join(chef.areas_of_expertise))

    if chef.usp:
        parts.append("Specialties: " + ", ".join(chef.usp))

    if chef.dietary_support:
        parts.append("Dietary: " + ", ".join(chef.dietary_support))

    if chef.about_summary:
        parts.append(chef.about_summary)

    if chef.interested_in:
        parts.append(chef.interested_in)

    return " | ".join(parts) if parts else chef.display_name


def main():
    settings = get_settings()

    # ── Validate Supabase config ────────────────────────────────────────
    if not settings.supabase_url or "your-project" in settings.supabase_url:
        print("ERROR: SUPABASE_URL is not configured in .env")
        sys.exit(1)
    if not settings.supabase_service_role_key or "your-service-role" in settings.supabase_service_role_key:
        print("ERROR: SUPABASE_SERVICE_ROLE_KEY is not configured in .env")
        sys.exit(1)

    # ── Load chef catalog from SQL dump ─────────────────────────────────
    print(f"Loading chefs from: {settings.sql_dump_path}")
    catalog = load_chef_catalog(settings.sql_dump_path)
    print(f"Found {len(catalog.chefs)} active chefs")

    if not catalog.chefs:
        print("No active chefs found. Nothing to embed.")
        sys.exit(0)

    # ── Load embedding model ────────────────────────────────────────────
    print(f"Loading embedding model: {settings.embedding_model_name}")
    model = SentenceTransformer(settings.embedding_model_name)
    print("Model loaded.")

    # ── Generate embeddings ─────────────────────────────────────────────
    print("\nGenerating embeddings for each chef...")
    chef_data = []
    for i, chef in enumerate(catalog.chefs, 1):
        semantic_text = build_chef_semantic_text(chef)
        embedding = model.encode(semantic_text, normalize_embeddings=True).tolist()

        chef_data.append({
            "chef_id": chef.chef_id,
            "chef_unique_id": chef.chef_unique_id,
            "chef_name": chef.display_name,
            "semantic_text": semantic_text[:500],  # store truncated for debugging
            "embedding": embedding,
        })

        if i % 10 == 0 or i == len(catalog.chefs):
            print(f"  Embedded {i}/{len(catalog.chefs)} chefs")

    print(f"\nGenerated {len(chef_data)} embeddings (dimension: {len(chef_data[0]['embedding'])})")

    # ── Connect to Supabase ─────────────────────────────────────────────
    print(f"\nConnecting to Supabase: {settings.supabase_url}")
    supabase = create_client(settings.supabase_url, settings.supabase_service_role_key)

    # ── Create table if needed (via upsert) ─────────────────────────────
    table_name = settings.supabase_vector_table  # "chef_embeddings"

    # First, try to check if table exists by doing a small select
    try:
        test = supabase.table(table_name).select("*").limit(1).execute()
        existing_count = len(test.data) if test.data else 0
        print(f"Table '{table_name}' exists. Current rows: checking...")

        count_resp = supabase.table(table_name).select("*", count="exact").execute()
        existing_count = count_resp.count if count_resp.count is not None else 0
        print(f"Table '{table_name}' currently has {existing_count} rows.")
    except Exception as e:
        print(f"\nERROR: Table '{table_name}' doesn't exist or can't be accessed.")
        print(f"Details: {e}")
        print(f"\nPlease create the table in Supabase SQL Editor with:")
        print(f"""
CREATE TABLE {table_name} (
    id BIGSERIAL PRIMARY KEY,
    chef_id INTEGER NOT NULL UNIQUE,
    chef_unique_id TEXT,
    chef_name TEXT,
    semantic_text TEXT,
    embedding VECTOR({len(chef_data[0]['embedding'])}),
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX ON {table_name} (chef_id);
""")
        # Also save the SQL to a file for convenience
        sql_path = BACKEND_DIR / "create_embeddings_table.sql"
        with open(sql_path, "w") as f:
            f.write(f"""-- Run this in Supabase SQL Editor to create the embeddings table
-- Make sure the 'vector' extension is enabled first:
CREATE EXTENSION IF NOT EXISTS vector;

CREATE TABLE IF NOT EXISTS {table_name} (
    id BIGSERIAL PRIMARY KEY,
    chef_id INTEGER NOT NULL UNIQUE,
    chef_unique_id TEXT,
    chef_name TEXT,
    semantic_text TEXT,
    embedding VECTOR({len(chef_data[0]['embedding'])}),
    created_at TIMESTAMPTZ DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_{table_name}_chef_id ON {table_name} (chef_id);
""")
        print(f"\nSQL also saved to: {sql_path}")
        print("After creating the table, re-run this script.")
        sys.exit(1)

    # ── Upload embeddings in batches ────────────────────────────────────
    print(f"\nUploading {len(chef_data)} embeddings to '{table_name}'...")

    batch_size = 50
    uploaded = 0
    errors = 0

    for i in range(0, len(chef_data), batch_size):
        batch = chef_data[i:i + batch_size]

        rows = []
        for item in batch:
            rows.append({
                settings.supabase_vector_id_column: item["chef_id"],
                "chef_unique_id": item["chef_unique_id"],
                "chef_name": item["chef_name"],
                "content": item["semantic_text"],
                settings.supabase_vector_embedding_column: item["embedding"],
            })

        try:
            result = supabase.table(table_name).insert(rows).execute()
            uploaded += len(batch)
            print(f"  Uploaded batch {i // batch_size + 1}: {len(batch)} rows (total: {uploaded})")
        except Exception as e:
            errors += len(batch)
            print(f"  ERROR on batch {i // batch_size + 1}: {e}")

    print(f"\n{'='*50}")
    print(f"DONE! Uploaded: {uploaded}, Errors: {errors}")
    print(f"You can now test: curl -X POST http://localhost:4242/match-chefs \\")
    print(f'  -H "Content-Type: application/json" \\')
    print(f'  -d \'{{"postal_code": "78641", "cuisine": ["Italian"], "description": "dinner party"}}\'')


if __name__ == "__main__":
    main()
