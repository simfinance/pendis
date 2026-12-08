"""Region naming — the single source of truth that turns a BPS region code
(e.g. "32") into the human province name the operator actually recognises
("Jawa Barat").

Why this module exists: several modules used to ship only `region_code` in
their payloads, so the UI printed raw numeric codes. Instead of patching each
page, every read path now annotates its rows through here, and the frontend
resolves anything else through `GET /api/regions`.

Design rules:
- ADDITIVE ONLY. `annotate()` never removes or rewrites `region_code`; it only
  adds a `region_name` (and callers may ask for a different target key), so
  every signed-off contract and test that asserts `region_code` still holds.
- NO SCOPE WIDENING. Naming is reference data, not operational data: knowing
  that "32" is called "Jawa Barat" discloses nothing. Operational listing
  (`list_regions`) still marks which regions are inside the caller's
  geographic scope so the UI can restrict pickers.
- Unknown / missing codes degrade gracefully to the code itself (never "None").
"""
from database import db

_FALLBACK = "—"


async def region_docs():
    """All demo regions, sorted by name."""
    rows = await db.regions.find({"is_demo": True}, {"_id": 0}).to_list(200)
    rows.sort(key=lambda r: (r.get("name") or ""))
    return rows


async def region_map():
    """{code: name} lookup."""
    return {r["code"]: r.get("name") or r["code"] for r in await region_docs()}


def name_from_map(rmap, code, fallback=None):
    """Resolve one code against a pre-fetched map (no extra DB round trip)."""
    if not code:
        return fallback if fallback is not None else _FALLBACK
    return rmap.get(code, fallback if fallback is not None else str(code))


def label_from_map(rmap, code):
    """'Jawa Barat (32)' — for exports / print-outs where both are wanted."""
    if not code:
        return _FALLBACK
    name = rmap.get(code)
    return f"{name} ({code})" if name else str(code)


async def annotate(rows, code_field="region_code", name_field="region_name", rmap=None):
    """Add `name_field` to every dict in `rows` based on `code_field`.

    Accepts a single dict or an iterable of dicts. Existing values are kept
    (a module that already resolves its own name is never overwritten).
    """
    if rows is None:
        return rows
    single = isinstance(rows, dict)
    items = [rows] if single else list(rows)
    if not items:
        return rows
    if rmap is None:
        rmap = await region_map()
    for row in items:
        if not isinstance(row, dict):
            continue
        if row.get(name_field):
            continue
        code = row.get(code_field)
        if code is None:
            continue
        row[name_field] = name_from_map(rmap, code)
    return items[0] if single else items


async def list_regions(principal):
    """Reference list for UI pickers/labels, with in-scope flags."""
    scope = principal.get("geo_scope", []) or []
    national = "*" in scope
    items = []
    for r in await region_docs():
        items.append({
            "code": r["code"],
            "name": r.get("name") or r["code"],
            "label": f"{r.get('name') or r['code']} ({r['code']})",
            "lat": r.get("lat"),
            "lng": r.get("lng"),
            "readiness": r.get("readiness"),
            "in_scope": national or r["code"] in scope,
        })
    return {
        "items": items,
        "count": len(items),
        "in_scope_count": len([i for i in items if i["in_scope"]]),
        "national": national,
        "scope_label": principal.get("geo_scope_label"),
        "is_demo": True,
    }
