"""Serves real Indonesia province boundaries (GeoJSON) annotated with live
regional readiness, scoped to the principal. Boundary file is loaded once.
GeoJSON/srid concepts only — migration-safe toward PostGIS."""
import json
from pathlib import Path
from database import db

_GEO_PATH = Path(__file__).parent / "data" / "indonesia-provinces.geojson"

# province name (spaces removed, uppercased) -> BPS region code used in WARLOG
_NAME_TO_CODE = {
    "DKIJAKARTA": "31", "JAWABARAT": "32", "JAWATENGAH": "33", "JAWATIMUR": "35",
    "BALI": "51", "NUSATENGGARABARAT": "52", "NUSATENGGARATIMUR": "53",
    "SULAWESISELATAN": "73", "SUMATERAUTARA": "12",
    "IRIANJAYATIMUR": "91", "IRIANJAYATENGAH": "91", "IRIANJAYABARAT": "91",
}

_raw = None


def _load():
    global _raw
    if _raw is None:
        with open(_GEO_PATH, "r") as f:
            _raw = json.load(f)
    return _raw


def _norm(name):
    return "".join((name or "").upper().split())


async def regions_geojson(principal):
    fc = _load()
    regions = await db.regions.find({"is_demo": True}, {"_id": 0}).to_list(100)
    readiness = {r["code"]: r for r in regions}
    scope = principal.get("geo_scope", [])
    national = "*" in scope

    features = []
    for ft in fc.get("features", []):
        name = ft.get("properties", {}).get("Propinsi", "")
        code = _NAME_TO_CODE.get(_norm(name))
        if not code:
            continue  # only annotate provinces WARLOG tracks
        if not national and code not in scope:
            continue
        reg = readiness.get(code, {})
        features.append({
            "type": "Feature",
            "geometry": ft["geometry"],
            "properties": {
                "code": code, "name": reg.get("name", name.title()),
                "readiness": reg.get("readiness", 0),
            },
        })
    return {"type": "FeatureCollection", "features": features, "is_demo": True}
