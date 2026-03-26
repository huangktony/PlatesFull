# PlatesFull Matching Backend

This Flask service reads chef data from the current PHP codebase SQL dump at `PlatesFull-New/public_html/database.sql` and uses Supabase only for stored chef embeddings.

## Endpoint

`POST /match-chefs`

Accepted request keys:

- `postal_code` or `zipCode`
- `dietaryrestrictions`, `dietary`, or `dietary_restrictions`
- `cuisine` or `cuisines`
- `description`, `kitchenNotes`, or `details`

Example payload:

```json
{
  "postal_code": "78641",
  "cuisine": ["Italian", "Mediterranean"],
  "dietaryrestrictions": ["Vegan"],
  "description": "Birthday dinner for a small group with fresh pasta and light apps."
}
```

## Matching flow

1. Load active chefs from `database.sql`
2. Map chef service postal codes from `sm_postal_code`
3. Filter chefs whose service zips fall within request zip `+/- 5`
4. Filter chefs who support all requested dietary restrictions
5. Generate an embedding from `request cuisine + request description`
6. Fetch candidate chef embeddings from Supabase
7. Rank with cosine similarity and return the top 5

## Architecture

```text
Client
  |
  v
POST /match-chefs
  |
  v
Flask app (app.py)
  |
  +--> parse_match_request() in matching.py
  |      - normalize zip, cuisines, dietary, description
  |
  +--> load_chef_catalog() in sql_dump_loader.py
  |      - read PlatesFull-New/public_html/database.sql
  |      - extract active chefs, menus, ZIP coverage, dietary support
  |
  +--> filter_chefs() in matching.py
  |      - ZIP +/- 5
  |      - dietary support
  |
  +--> embed_text()
  |      - embed request cuisine + description with gte-small
  |
  +--> fetch_candidate_embeddings()
  |      - get filtered chefs' embeddings from Supabase
  |
  +--> cosine_similarity() in matching.py
  |      - compare request embedding vs chef embedding
  |
  v
Top 5 ranked chefs returned as JSON
```

## Run

```bash
cd backend
python3 -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt
cp .env.example .env
python app.py
```
