from __future__ import annotations

"""Convert the PHP app's SQL dump into normalized chef records.

The SQL dump stores data as INSERT statements plus many JSON-ish strings inside
individual columns. This module extracts only the tables needed for matching,
decodes those structures, and builds a clean in-memory chef catalog that the
Flask app can filter and rank.
"""

import html
import json
import re
from dataclasses import dataclass, field
from pathlib import Path
from typing import Any, Iterable


TARGET_TABLES = {
    "ppl_chef",
    "party_menu",
    "three_course_meal",
    "sm_areas_of_expertise",
    "sm_chef_usp",
    "sm_cuisines",
    "sm_dietary_attributes",
    "sm_languages_spoken",
    "sm_postal_code",
}

INSERT_RE = re.compile(
    r"INSERT INTO `(?P<table>[^`]+)` \((?P<columns>.*?)\)\s+VALUES\s*(?P<values>.*);\s*$",
    re.DOTALL,
)
TAG_RE = re.compile(r"<[^>]+>")

DIETARY_ALIASES = {
    "dairy free": "dairy free",
    "egg free": "egg free",
    "gluten free": "gluten free",
    "gluten freee": "gluten free",
    "gluten-free": "gluten free",
    "halal": "halal",
    "kosher": "kosher",
    "less spicy": "less spicy",
    "low sodium": "low sodium",
    "low sugar": "low sugar",
    "no restrictions": "",
    "no restriction": "",
    "none": "",
    "nut free": "nut free",
    "nuts free": "nut free",
    "soy free": "soy free",
    "vegan": "vegan",
    "vegetarian": "vegetarian",
}

DIETARY_KEYWORDS = {
    "dairy free",
    "egg free",
    "gluten free",
    "halal",
    "kosher",
    "less spicy",
    "low sodium",
    "low sugar",
    "nut free",
    "soy free",
    "vegan",
    "vegetarian",
}


@dataclass
class ChefRecord:
    chef_id: int
    chef_unique_id: str
    first_name: str
    last_name: str
    display_name: str
    interested_in: str
    city_name: str
    postal_codes: list[int]
    cuisines: list[str]
    dietary_support: list[str]
    languages: list[str]
    areas_of_expertise: list[str]
    usp: list[str]
    hourly_charges: float
    minimum_spend: float
    about_summary: str
    raw: dict[str, Any] = field(repr=False)


@dataclass
class ChefCatalog:
    chefs: list[ChefRecord]
    chefs_by_id: dict[int, ChefRecord]


def normalize_text(value: Any) -> str:
    """Strip HTML/entities and collapse whitespace for safer text matching."""
    text = html.unescape(TAG_RE.sub(" ", str(value or "")))
    text = text.replace("\xa0", " ")
    return re.sub(r"\s+", " ", text).strip()


def normalize_dietary_label(value: Any) -> str:
    """Map dietary labels from different spellings into one canonical form."""
    cleaned = normalize_text(value).lower().replace("&", " and ")
    cleaned = re.sub(r"[^a-z0-9]+", " ", cleaned)
    cleaned = re.sub(r"\s+", " ", cleaned).strip()
    return DIETARY_ALIASES.get(cleaned, cleaned)


def parse_sql_string(raw: str) -> str:
    result: list[str] = []
    escape = False

    for char in raw:
        if escape:
            result.append(
                {
                    "0": "\0",
                    "b": "\b",
                    "n": "\n",
                    "r": "\r",
                    "t": "\t",
                    "Z": "\x1a",
                    "\\": "\\",
                    "'": "'",
                    '"': '"',
                }.get(char, char)
            )
            escape = False
            continue

        if char == "\\":
            escape = True
            continue

        result.append(char)

    if escape:
        result.append("\\")

    return "".join(result)


def decode_sql_literal(token: str) -> Any:
    token = token.strip()

    if not token:
        return ""

    upper = token.upper()
    if upper == "NULL":
        return None

    if token.startswith("'") and token.endswith("'"):
        return parse_sql_string(token[1:-1])

    if re.fullmatch(r"-?\d+", token):
        try:
            return int(token)
        except ValueError:
            return token

    if re.fullmatch(r"-?\d+\.\d+", token):
        try:
            return float(token)
        except ValueError:
            return token

    return token


def parse_values_blob(values_blob: str) -> list[list[Any]]:
    """Parse the VALUES section of a MySQL INSERT into Python rows."""
    rows: list[list[Any]] = []
    row: list[Any] = []
    token: list[str] = []
    in_string = False
    in_row = False
    escape = False

    for char in values_blob:
        if not in_row:
            if char == "(":
                in_row = True
                row = []
                token = []
            continue

        if in_string:
            token.append(char)
            if escape:
                escape = False
            elif char == "\\":
                escape = True
            elif char == "'":
                in_string = False
            continue

        if char == "'":
            in_string = True
            token.append(char)
            continue

        if char == ",":
            row.append(decode_sql_literal("".join(token)))
            token = []
            continue

        if char == ")":
            row.append(decode_sql_literal("".join(token)))
            rows.append(row)
            row = []
            token = []
            in_row = False
            continue

        token.append(char)

    return rows


def iter_target_insert_statements(sql_dump_path: Path, target_tables: set[str]) -> Iterable[str]:
    """Stream only the INSERT statements for the tables used by matching."""
    buffer: list[str] | None = None
    target_table = ""

    with sql_dump_path.open("r", encoding="utf-8", errors="ignore") as handle:
        for line in handle:
            if buffer is None:
                if not line.startswith("INSERT INTO `"):
                    continue

                match = re.match(r"INSERT INTO `([^`]+)`", line)
                if not match:
                    continue

                candidate = match.group(1)
                if candidate not in target_tables:
                    continue

                target_table = candidate
                buffer = [line]

                if line.rstrip().endswith(");"):
                    yield "".join(buffer)
                    buffer = None
                    target_table = ""
                continue

            buffer.append(line)
            if line.rstrip().endswith(");"):
                yield "".join(buffer)
                buffer = None
                target_table = ""

    if buffer is not None:
        raise ValueError(f"Unterminated INSERT statement for table {target_table}")


def load_target_table_rows(sql_dump_path: Path) -> dict[str, list[dict[str, Any]]]:
    """Load the target SQL tables into row dictionaries keyed by table name."""
    table_rows: dict[str, list[dict[str, Any]]] = {table: [] for table in TARGET_TABLES}

    for statement in iter_target_insert_statements(sql_dump_path, TARGET_TABLES):
        match = INSERT_RE.match(statement)
        if not match:
            continue

        table = match.group("table")
        columns = re.findall(r"`([^`]+)`", match.group("columns"))
        rows = parse_values_blob(match.group("values"))

        for row in rows:
            if len(row) != len(columns):
                raise ValueError(
                    f"Column mismatch for table {table}: expected {len(columns)}, got {len(row)}"
                )
            table_rows[table].append(dict(zip(columns, row)))

    return table_rows


def flatten_serialized_values(value: Any) -> list[Any]:
    """Flatten JSON arrays/dicts and comma-delimited strings into one list."""
    if value is None:
        return []

    text = str(value).strip()
    if not text:
        return []

    try:
        decoded = json.loads(text)
    except json.JSONDecodeError:
        decoded = text

    flattened: list[Any] = []

    def _walk(item: Any) -> None:
        if item is None:
            return
        if isinstance(item, dict):
            for inner in item.values():
                _walk(inner)
            return
        if isinstance(item, list):
            for inner in item:
                _walk(inner)
            return
        if isinstance(item, str) and "," in item:
            for piece in item.split(","):
                cleaned = piece.strip()
                if cleaned:
                    flattened.append(cleaned)
            return
        flattened.append(item)

    _walk(decoded)
    return flattened


def to_int_list(value: Any) -> list[int]:
    """Extract integer IDs from serialized DB fields such as JSON arrays."""
    values: list[int] = []
    for item in flatten_serialized_values(value):
        if item is None:
            continue
        digits = re.sub(r"[^\d-]", "", str(item))
        if not digits:
            continue
        try:
            values.append(int(digits))
        except ValueError:
            continue
    return values


def normalize_zip(value: Any) -> int | None:
    digits = re.sub(r"\D", "", str(value or ""))
    if len(digits) != 5:
        return None
    return int(digits)


def resolve_zip_value(value: Any, postal_lookup: dict[int, int | None]) -> int | None:
    """Support both raw ZIPs and sm_postal_code IDs stored in chef fields."""
    digits = re.sub(r"\D", "", str(value or ""))
    if not digits:
        return None

    if len(digits) == 5:
        return int(digits)

    try:
        return postal_lookup.get(int(digits))
    except ValueError:
        return None


def dedupe_preserve_order(values: Iterable[str]) -> list[str]:
    """Remove duplicate strings without changing their original order."""
    seen: set[str] = set()
    ordered: list[str] = []
    for value in values:
        cleaned = normalize_text(value)
        if not cleaned:
            continue
        key = cleaned.lower()
        if key in seen:
            continue
        seen.add(key)
        ordered.append(cleaned)
    return ordered


def collect_keyword_dietary_support(text_blob: str) -> set[str]:
    """Fallback dietary extraction from free text when structured fields are sparse."""
    normalized_blob = normalize_dietary_label(text_blob)
    matches = set()

    for keyword in DIETARY_KEYWORDS:
        if keyword in normalized_blob:
            matches.add(keyword)

    return matches


def is_active_chef(row: dict[str, Any]) -> bool:
    """Keep only chefs that are active and fully registered in the dump."""
    return (
        int(row.get("chefRegisterDone") or 0) == 1
        and int(row.get("chefStatus") or 0) == 1
        and int(row.get("chefFlag") or 0) == 1
        and normalize_text(row.get("chefActive")).lower() == "active"
    )


def load_chef_catalog(sql_dump_path: Path) -> ChefCatalog:
    """Build the normalized catalog consumed by the Flask matcher.

    High-level flow:
    1. Load only the matching-related tables from the SQL dump.
    2. Build lookup maps for ZIPs, cuisines, dietary labels, languages, and tags.
    3. Group active party menus and three-course meals by chef.
    4. Walk the chef table and derive a clean ChefRecord for each active chef.
    """
    table_rows = load_target_table_rows(sql_dump_path)

    postal_lookup = {
        int(row["postalcodeID"]): normalize_zip(row["postalcodeName"])
        for row in table_rows["sm_postal_code"]
        if row.get("postalcodeID") is not None
    }
    expertise_lookup = {
        int(row["areasofexpertiseID"]): normalize_text(row["areasofexpertiseName"])
        for row in table_rows["sm_areas_of_expertise"]
        if row.get("areasofexpertiseID") is not None
    }
    cuisine_lookup = {
        int(row["cuisinesID"]): normalize_text(row["cuisinesName"])
        for row in table_rows["sm_cuisines"]
        if row.get("cuisinesID") is not None
    }
    dietary_lookup = {
        int(row["dietaryattributesID"]): normalize_dietary_label(row["dietaryattributesName"])
        for row in table_rows["sm_dietary_attributes"]
        if row.get("dietaryattributesID") is not None
    }
    language_lookup = {
        int(row["languagesspokenID"]): normalize_text(row["languagesspokenName"])
        for row in table_rows["sm_languages_spoken"]
        if row.get("languagesspokenID") is not None
    }
    usp_lookup = {
        int(row["chefuspID"]): normalize_text(row["chefuspName"])
        for row in table_rows["sm_chef_usp"]
        if row.get("chefuspID") is not None
    }

    party_menus_by_chef: dict[int, list[dict[str, Any]]] = {}
    for row in table_rows["party_menu"]:
        if int(row.get("partymenuStatus") or 0) != 1 or int(row.get("partymenuFlag") or 0) != 1:
            continue
        if normalize_text(row.get("partymenuActiveStatus")).lower() != "active":
            continue
        party_menus_by_chef.setdefault(int(row["chefID"]), []).append(row)

    three_course_by_chef: dict[int, list[dict[str, Any]]] = {}
    for row in table_rows["three_course_meal"]:
        if int(row.get("tcmStatus") or 0) != 1 or int(row.get("tcmFlag") or 0) != 1:
            continue
        if normalize_text(row.get("tcmActive")).lower() != "active":
            continue
        three_course_by_chef.setdefault(int(row["chefID"]), []).append(row)

    chefs: list[ChefRecord] = []

    for row in table_rows["ppl_chef"]:
        if not is_active_chef(row):
            continue

        chef_id = int(row["chefID"])

        # Chef ZIP coverage can come from both a home ZIP field and a list of
        # served ZIP IDs, so we merge both into one normalized postal_codes list.
        postal_codes: list[int] = []
        home_zip = resolve_zip_value(row.get("chefPincode"), postal_lookup)
        if home_zip is not None:
            postal_codes.append(home_zip)

        for postal_id in to_int_list(row.get("chefPincodeServed")):
            zip_code = resolve_zip_value(postal_id, postal_lookup)
            if zip_code is not None:
                postal_codes.append(zip_code)

        cuisines: list[str] = []
        dietary_support: set[str] = set()
        menu_text_segments: list[str] = [
            normalize_text(row.get("chefAboutSummary")),
            normalize_text(row.get("chefCookingExperience")),
            normalize_text(row.get("chefOtherDetails")),
        ]

        for menu in party_menus_by_chef.get(chef_id, []):
            cuisine_id = menu.get("partymenuCuisine")
            if isinstance(cuisine_id, int) and cuisine_id in cuisine_lookup:
                cuisines.append(cuisine_lookup[cuisine_id])
            for dietary_id in to_int_list(menu.get("partymenuDietaryAttributes")):
                dietary_name = dietary_lookup.get(dietary_id)
                if dietary_name:
                    dietary_support.add(dietary_name)
            menu_text_segments.extend(
                [
                    normalize_text(menu.get("partymenuName")),
                    normalize_text(menu.get("partymenuDetails")),
                ]
            )

        for course in three_course_by_chef.get(chef_id, []):
            cuisine_id = course.get("tcmCuisine")
            if isinstance(cuisine_id, int) and cuisine_id in cuisine_lookup:
                cuisines.append(cuisine_lookup[cuisine_id])
            for dietary_id in to_int_list(course.get("tcmDietaryAttributes")):
                dietary_name = dietary_lookup.get(dietary_id)
                if dietary_name:
                    dietary_support.add(dietary_name)
            menu_text_segments.extend(
                [
                    normalize_text(course.get("tcmName")),
                    normalize_text(course.get("tcmMenuDetails")),
                ]
            )

        # Structured dietary fields are preferred, but we also scan menu/about
        # text to recover support labels when the underlying data is incomplete.
        dietary_support.update(collect_keyword_dietary_support(" ".join(menu_text_segments)))
        dietary_support.discard("")

        languages = [
            language_lookup[item]
            for item in to_int_list(row.get("chefLanguagesSpoken"))
            if item in language_lookup
        ]
        areas_of_expertise = [
            expertise_lookup[item]
            for item in to_int_list(row.get("chefAreasofexpertise"))
            if item in expertise_lookup
        ]
        usp = [
            usp_lookup[item]
            for item in to_int_list(row.get("chefUSP"))
            if item in usp_lookup
        ]

        chef = ChefRecord(
            chef_id=chef_id,
            chef_unique_id=normalize_text(row.get("chefUniqueID")),
            first_name=normalize_text(row.get("chefFirstName")),
            last_name=normalize_text(row.get("chefLastName")),
            display_name=normalize_text(
                f"{row.get('chefFirstName', '')} {row.get('chefLastName', '')}"
            ),
            interested_in=normalize_text(row.get("chefInterestedIn")),
            city_name=normalize_text(row.get("chefCityName")),
            postal_codes=sorted({zip_code for zip_code in postal_codes if zip_code is not None}),
            cuisines=dedupe_preserve_order(cuisines),
            dietary_support=sorted(dietary_support),
            languages=dedupe_preserve_order(languages),
            areas_of_expertise=dedupe_preserve_order(areas_of_expertise),
            usp=dedupe_preserve_order(usp),
            hourly_charges=float(row.get("chefHourlyCharges") or 0),
            minimum_spend=float(row.get("chefMinimumSpend") or 0),
            about_summary=normalize_text(row.get("chefAboutSummary")),
            raw=row,
        )
        chefs.append(chef)

    return ChefCatalog(chefs=chefs, chefs_by_id={chef.chef_id: chef for chef in chefs})
