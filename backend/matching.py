from __future__ import annotations

"""Request parsing and match scoring helpers.

This module turns raw request payloads into a normalized MatchRequest, applies
the first-pass business filters, and exposes the cosine similarity function
used during semantic ranking.
"""

import math
from dataclasses import dataclass
from typing import Any, Iterable

try:
    from backend.sql_dump_loader import ChefRecord, normalize_dietary_label, normalize_text
except ModuleNotFoundError:  # pragma: no cover - supports `python backend/app.py`
    from sql_dump_loader import ChefRecord, normalize_dietary_label, normalize_text


@dataclass(frozen=True)
class MatchRequest:
    postal_code: int
    cuisines: list[str]
    description: str
    dietary: list[str]


def coerce_to_list(value: Any) -> list[str]:
    """Normalize strings/lists/single values into a clean list of strings."""
    if value is None:
        return []

    if isinstance(value, list):
        return [normalize_text(item) for item in value if normalize_text(item)]

    if isinstance(value, str):
        text = value.strip()
        if not text:
            return []
        return [normalize_text(item) for item in text.split(",") if normalize_text(item)]

    text = normalize_text(value)
    return [text] if text else []


def parse_match_request(payload: dict[str, Any]) -> MatchRequest:
    """Validate and normalize the incoming JSON payload for matching.

    We accept a few legacy aliases so this endpoint can be called from older
    code without forcing one exact request shape.
    """
    postal_code_raw = (
        payload.get("postal_code")
        or payload.get("zipCode")
        or payload.get("zip_code")
        or payload.get("postalCode")
    )

    if postal_code_raw is None:
        raise ValueError("postal_code is required")

    postal_digits = "".join(ch for ch in str(postal_code_raw) if ch.isdigit())
    if len(postal_digits) != 5:
        raise ValueError("postal_code must be a 5 digit US postal code")

    cuisines = coerce_to_list(payload.get("cuisine"))
    if not cuisines:
        cuisines = coerce_to_list(payload.get("cuisines"))

    description = normalize_text(payload.get("description") or payload.get("kitchenNotes") or payload.get("details"))

    dietary = coerce_to_list(payload.get("dietaryrestrictions"))
    if not dietary:
        dietary = coerce_to_list(payload.get("dietary"))
    if not dietary:
        dietary = coerce_to_list(payload.get("dietary_restrictions"))

    normalized_dietary = []
    for item in dietary:
        normalized = normalize_dietary_label(item)
        if normalized:
            normalized_dietary.append(normalized)

    if not cuisines and not description:
        raise ValueError("At least one cuisine or a request description is required")

    return MatchRequest(
        postal_code=int(postal_digits),
        cuisines=cuisines,
        description=description,
        dietary=sorted(set(normalized_dietary)),
    )


def build_semantic_text(match_request: MatchRequest) -> str:
    """Combine request cuisine + description into the text we embed."""
    cuisine_text = ", ".join(match_request.cuisines)
    return " ".join(part for part in [cuisine_text, match_request.description] if part).strip()


def chef_matches_postal_code(chef: ChefRecord, postal_code: int) -> bool:
    """Return True when any chef ZIP falls within the request ZIP +/- 5."""
    return any(abs(candidate_zip - postal_code) <= 5 for candidate_zip in chef.postal_codes)


def chef_matches_dietary(chef: ChefRecord, dietary: Iterable[str]) -> bool:
    """Return True only if the chef supports every requested dietary label."""
    required = [normalize_dietary_label(item) for item in dietary if normalize_dietary_label(item)]
    if not required:
        return True

    supported = {normalize_dietary_label(item) for item in chef.dietary_support if normalize_dietary_label(item)}
    return all(item in supported for item in required)


def filter_chefs(chefs: Iterable[ChefRecord], match_request: MatchRequest) -> list[ChefRecord]:
    """Apply the deterministic filters before any embedding work happens."""
    filtered = []
    for chef in chefs:
        if not chef_matches_postal_code(chef, match_request.postal_code):
            continue
        if not chef_matches_dietary(chef, match_request.dietary):
            continue
        filtered.append(chef)
    return filtered


def cosine_similarity(left: list[float], right: list[float]) -> float:
    """Compute cosine similarity for the request embedding vs chef embedding."""
    if not left or not right or len(left) != len(right):
        return -1.0

    dot = sum(a * b for a, b in zip(left, right))
    left_norm = math.sqrt(sum(a * a for a in left))
    right_norm = math.sqrt(sum(b * b for b in right))

    if left_norm == 0 or right_norm == 0:
        return -1.0

    return dot / (left_norm * right_norm)
