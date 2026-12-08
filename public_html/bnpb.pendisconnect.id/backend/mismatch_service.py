"""BL-08 — Mismatch Management (D20 System Integration + D01 Master Data).

The operational workflow layer on top of the BL-04 commodity mismatch DETECTION
engine (`datamapping_service.mismatches`). BL-04 is signed off and LOCKED, so
nothing here mutates its behaviour: detection, the resolution taxonomy and the
versioned `mapping_resolutions` record remain the single source of truth. This
module adds what an operator needs to actually work the queue:

  * a persistent lifecycle per mismatch — OPEN → UNDER_REVIEW → RESOLVED —
    stored in `mismatch_state`, which also gives every mismatch a real
    DETECTION TIMESTAMP (`first_detected_at`) that a derived list cannot have;
  * search + severity / region / status filters and a severity summary;
  * a detail projection (source data, expected/target data, the concrete
    difference, affected regions/locations, timestamps, status);
  * an append-only workflow history per mismatch, mirrored into the global
    audit trail (D18) by the route layer.

Re-detection safety: BL-04 fingerprints every mismatch (`signature`). When the
underlying data changes the signature changes, the old resolution stops
suppressing it, and we reopen the lifecycle automatically instead of leaving a
stale RESOLVED row behind.

Scope note: SKU/commodity mastery is NATIONAL governance (same as BL-04), so the
queue itself is not geo-partitioned; the region dimension describes which
provinces are AFFECTED (derived from inventory coverage of the WARLOG SKU) and
is exposed as a filter.
"""
from datetime import datetime, timezone

from fastapi import HTTPException

import datamapping_service as dm
from database import db

NOW = lambda: datetime.now(timezone.utc).isoformat()

STATUSES = ("OPEN", "UNDER_REVIEW", "RESOLVED")
STATUS_LABEL = {
    "OPEN": "Terbuka",
    "UNDER_REVIEW": "Sedang Ditinjau",
    "RESOLVED": "Selesai",
}
SEVERITIES = ("CRITICAL", "WARNING", "INFO")
SEVERITY_ORDER = {"CRITICAL": 0, "WARNING": 1, "INFO": 2}
STATUS_ORDER = {"OPEN": 0, "UNDER_REVIEW": 1, "RESOLVED": 2}

DIFF_FIELD = {
    "MISSING_MASTER": "SKU WARLOG",
    "CATEGORY_MISMATCH": "Kategori komoditas",
    "UOM_MISMATCH": "Satuan (UOM)",
    "NAME_DIVERGENCE": "Nomenklatur komoditas",
}
SYSTEM_ACTOR = "system"


async def ensure_indexes():
    await db.mismatch_state.create_index("key", unique=True)
    await db.mismatch_state.create_index("status")


def _bad(detail):
    raise HTTPException(status_code=400, detail=detail)


def _parse_multi(raw, allowed, field):
    """Accept a single value, a comma list or ALL. Unknown values are rejected."""
    if raw is None or str(raw).strip() == "":
        return None
    parts = raw if isinstance(raw, list) else str(raw).split(",")
    vals = [p.strip().upper() for p in parts if p.strip()]
    if not vals:
        return None
    if "ALL" in vals:
        return None
    bad = [v for v in vals if v not in allowed]
    if bad:
        _bad(f"Nilai {field} tidak dikenal: {bad[0]}. Pilihan: {', '.join(sorted(allowed))}")
    return vals


# ---------------------------------------------------------------- enrichment
async def _region_catalogue():
    rows = await db.regions.find({}, {"_id": 0, "code": 1, "name": 1}).to_list(200)
    return {r["code"]: r["name"] for r in rows}


async def _coverage_index():
    """WARLOG SKU → affected regions + warehouses, derived from stock balances."""
    balances = await db.stock_balances.find(
        {"is_demo": True}, {"_id": 0, "item_sku": 1, "region_code": 1,
                            "warehouse_id": 1, "qty_on_hand": 1}).to_list(5000)
    warehouses = await db.warehouses.find(
        {}, {"_id": 0, "public_id": 1, "name": 1}).to_list(500)
    wh_name = {w["public_id"]: w["name"] for w in warehouses}
    out = {}
    for b in balances:
        sku = b.get("item_sku")
        entry = out.setdefault(sku, {"regions": {}, "warehouses": {}, "total_on_hand": 0})
        entry["regions"].setdefault(b.get("region_code"), 0)
        entry["regions"][b.get("region_code")] += b.get("qty_on_hand", 0)
        entry["warehouses"][b.get("warehouse_id")] = wh_name.get(b.get("warehouse_id"),
                                                                 b.get("warehouse_id"))
        entry["total_on_hand"] += b.get("qty_on_hand", 0)
    return out


def _difference(row):
    detail = row.get("detail") or {}
    diff = {
        "field": DIFF_FIELD.get(row["type"], row["type"]),
        "source_value": detail.get("external"),
        "target_value": detail.get("warlog"),
        "message": row.get("message"),
    }
    if detail.get("similarity") is not None:
        diff["similarity"] = detail["similarity"]
    return diff


def _location(row, coverage, rmap):
    cov = coverage.get(row.get("warlog_sku")) or {}
    codes = sorted([c for c in (cov.get("regions") or {}) if c])
    return {
        "region_codes": codes,
        "regions": [{"code": c, "name": rmap.get(c, c),
                     "qty_on_hand": cov["regions"][c]} for c in codes],
        "warehouses": sorted((cov.get("warehouses") or {}).values()),
        "warehouse_count": len(cov.get("warehouses") or {}),
        "total_on_hand": cov.get("total_on_hand", 0),
        "scope_label": (", ".join(rmap.get(c, c) for c in codes) if codes
                        else "Belum terhubung ke inventaris (nasional)"),
    }


# ------------------------------------------------------------ state lifecycle
def _history_entry(from_status, to_status, by, note=None, reason=None):
    return {"from": from_status, "to": to_status, "by": by, "at": NOW(),
            "note": note, "reason": reason}


async def _sync_states(rows):
    """Reconcile the persisted lifecycle with the live detection result.
    Returns {key: state}. Never deletes history — states of vanished mismatches
    are simply not returned."""
    keys = [r["key"] for r in rows]
    existing = {s["key"]: s for s in await db.mismatch_state.find(
        {"key": {"$in": keys}}, {"_id": 0}).to_list(2000)}
    states = {}
    for r in rows:
        key = r["key"]
        cur = existing.get(key)
        detected_resolved = bool(r.get("resolved"))
        snapshot = {
            "signature": r["signature"], "type": r["type"], "severity": r["severity"],
            "ext_sku": r["ext_sku"], "warlog_sku": r.get("warlog_sku"),
            "last_seen_at": NOW(),
        }
        if not cur:
            status = "RESOLVED" if detected_resolved else "OPEN"
            doc = {
                "key": key, "status": status,
                "first_detected_at": NOW(), "reopened_count": 0,
                "review": None,
                "resolution": r.get("resolution"),
                "history": [_history_entry(None, status, SYSTEM_ACTOR,
                                           reason="DETECTED",
                                           note="Terdeteksi oleh mesin pemeriksaan ketidaksesuaian")],
                **snapshot,
            }
            await db.mismatch_state.update_one({"key": key}, {"$setOnInsert": doc}, upsert=True)
            states[key] = doc
            continue

        status = cur.get("status", "OPEN")
        history_add = []
        if cur.get("signature") != r["signature"] and not detected_resolved:
            # source data changed → the old verdict no longer applies
            if status != "OPEN":
                history_add.append(_history_entry(status, "OPEN", SYSTEM_ACTOR,
                                                  reason="RE_DETECTED",
                                                  note="Data sumber berubah — ketidaksesuaian terdeteksi ulang"))
                cur["reopened_count"] = cur.get("reopened_count", 0) + 1
            status = "OPEN"
            cur["review"] = None
            cur["resolution"] = None
        elif detected_resolved and status != "RESOLVED":
            history_add.append(_history_entry(status, "RESOLVED", SYSTEM_ACTOR,
                                              reason="RESOLUTION_DETECTED",
                                              note="Penyelesaian tercatat pada Pemetaan SKU"))
            status = "RESOLVED"
            cur["review"] = None
            cur["resolution"] = r.get("resolution")
        elif not detected_resolved and status == "RESOLVED":
            history_add.append(_history_entry(status, "OPEN", SYSTEM_ACTOR,
                                              reason="REOPENED",
                                              note="Penyelesaian tidak lagi berlaku — ketidaksesuaian dibuka kembali"))
            status = "OPEN"
            cur["reopened_count"] = cur.get("reopened_count", 0) + 1
            cur["review"] = None
            cur["resolution"] = None

        update = {"$set": {**snapshot, "status": status,
                           "review": cur.get("review"),
                           "resolution": cur.get("resolution"),
                           "reopened_count": cur.get("reopened_count", 0)}}
        if history_add:
            update["$push"] = {"history": {"$each": history_add}}
        await db.mismatch_state.update_one({"key": key}, update)
        cur.update(snapshot)
        cur["status"] = status
        cur["history"] = (cur.get("history") or []) + history_add
        states[key] = cur
    return states


async def _detect(include_resolved=True):
    data = await dm.mismatches(include_resolved=include_resolved)
    return data["items"]


async def _projection():
    """Live rows joined with lifecycle state + enrichment, sorted for triage."""
    rows = await _detect(include_resolved=True)
    states = await _sync_states(rows)
    rmap = await _region_catalogue()
    coverage = await _coverage_index()

    items = []
    for r in rows:
        st = states.get(r["key"], {})
        loc = _location(r, coverage, rmap)
        items.append({
            "key": r["key"],
            "type": r["type"],
            "severity": r["severity"],
            "status": st.get("status", "OPEN"),
            "status_label": STATUS_LABEL.get(st.get("status", "OPEN")),
            "message": r.get("message"),
            "commodity": {
                "ext_sku": r["ext_sku"], "ext_name": r.get("ext_name"),
                "warlog_sku": r.get("warlog_sku"), "warlog_name": r.get("warlog_name"),
            },
            "source": {
                "system": r.get("source") or dm.SOURCE,
                "sku": r["ext_sku"], "name": r.get("ext_name"),
                "category": r.get("ext_category"), "uom": r.get("ext_uom"),
            },
            "target": {
                "system": "WARLOG",
                "sku": r.get("warlog_sku"), "name": r.get("warlog_name"),
                "category": r.get("warlog_category"), "uom": r.get("warlog_uom"),
                "exists": r.get("warlog_name") is not None,
            },
            "difference": _difference(r),
            "location": loc,
            "region_codes": loc["region_codes"],
            "link_via": r.get("link_via"), "mapping_id": r.get("mapping_id"),
            "uom_factor": r.get("uom_factor"),
            "detected_at": st.get("first_detected_at"),
            "last_seen_at": st.get("last_seen_at"),
            "reopened_count": st.get("reopened_count", 0),
            "review": st.get("review"),
            "resolution": r.get("resolution") or st.get("resolution"),
            "stale_resolution": bool(r.get("stale_resolution")),
            "history_count": len(st.get("history") or []),
            "signature": r["signature"],
            "is_demo": True,
        })
    items.sort(key=lambda i: (STATUS_ORDER.get(i["status"], 9),
                              SEVERITY_ORDER.get(i["severity"], 9), i["key"]))
    return items, rmap


def _summary(items):
    by_sev = {s: 0 for s in SEVERITIES}
    by_status = {s: 0 for s in STATUSES}
    by_type = {}
    open_by_sev = {s: 0 for s in SEVERITIES}
    for i in items:
        by_sev[i["severity"]] = by_sev.get(i["severity"], 0) + 1
        by_status[i["status"]] = by_status.get(i["status"], 0) + 1
        by_type[i["type"]] = by_type.get(i["type"], 0) + 1
        if i["status"] != "RESOLVED":
            open_by_sev[i["severity"]] = open_by_sev.get(i["severity"], 0) + 1
    return {"total": len(items), "by_severity": by_sev, "by_status": by_status,
            "by_type": by_type, "open_by_severity": open_by_sev,
            "outstanding": by_status.get("OPEN", 0) + by_status.get("UNDER_REVIEW", 0)}


def _matches_search(item, needle):
    haystack = " ".join(str(v or "") for v in [
        item["key"], item["type"], item["severity"], item["message"],
        item["commodity"]["ext_sku"], item["commodity"]["ext_name"],
        item["commodity"]["warlog_sku"], item["commodity"]["warlog_name"],
        item["source"]["category"], item["target"]["category"],
        item["location"]["scope_label"],
    ]).lower()
    return needle in haystack


async def list_mismatches(q=None, severity=None, status=None, region=None, type_=None):
    items, rmap = await _projection()
    summary = _summary(items)

    sev = _parse_multi(severity, set(SEVERITIES), "severity")
    sts = _parse_multi(status, set(STATUSES), "status")
    typ = _parse_multi(type_, set(dm.MISMATCH_SEVERITY.keys()), "type")

    reg = None
    if region is not None and str(region).strip() != "" and str(region).strip().upper() != "ALL":
        reg = str(region).strip().upper()
        if reg != "NONE" and reg not in rmap:
            _bad(f"Kode wilayah tidak dikenal: {region}")

    needle = (q or "").strip().lower()

    filtered = []
    for i in items:
        if sev and i["severity"] not in sev:
            continue
        if sts and i["status"] not in sts:
            continue
        if typ and i["type"] not in typ:
            continue
        if reg == "NONE" and i["region_codes"]:
            continue
        if reg and reg != "NONE" and reg not in i["region_codes"]:
            continue
        if needle and not _matches_search(i, needle):
            continue
        filtered.append(i)

    region_facets = {}
    for i in items:
        for c in i["region_codes"] or ["NONE"]:
            region_facets[c] = region_facets.get(c, 0) + 1

    return {
        "items": filtered, "count": len(filtered), "total": len(items),
        "summary": summary,
        "filters": {"q": (q or "").strip() or None, "severity": sev,
                    "status": sts, "region": reg, "type": typ},
        "catalogue": {
            "severities": list(SEVERITIES), "statuses": list(STATUSES),
            "status_labels": STATUS_LABEL,
            "types": sorted(dm.MISMATCH_SEVERITY.keys()),
            "resolutions": sorted(dm.RESOLUTIONS),
            "resolution_labels": dm.RESOLUTION_LABEL,
            "regions": [{"code": c, "name": rmap.get(c, c), "count": region_facets[c]}
                        for c in sorted(region_facets) if c != "NONE"],
            "unmapped_count": region_facets.get("NONE", 0),
        },
        "is_demo": True,
    }


async def _require_item(key):
    items, _ = await _projection()
    for i in items:
        if i["key"] == key:
            return i
    raise HTTPException(status_code=404,
                        detail="Ketidaksesuaian tidak ditemukan (mungkin sudah tidak terdeteksi)")


async def get_mismatch(key, principal=None):
    item = await _require_item(key)
    state = await db.mismatch_state.find_one({"key": key}, {"_id": 0}) or {}
    history = list(reversed(state.get("history") or []))

    audit_visible = "audit.view" in ((principal or {}).get("permissions") or [])
    audit_rows = []
    if audit_visible:
        audit_rows = await db.audit_log.find(
            {"entity_id": key}, {"_id": 0}).sort("seq", -1).to_list(200)

    return {**item, "history": history, "history_count": len(history),
            "audit": audit_rows, "audit_visible": audit_visible,
            "resolutions": sorted(dm.RESOLUTIONS),
            "resolution_labels": dm.RESOLUTION_LABEL}


async def start_review(principal, key, note=None):
    item = await _require_item(key)
    if item["status"] == "RESOLVED":
        _bad("Ketidaksesuaian sudah selesai — tidak dapat ditinjau kembali")
    if item["status"] == "UNDER_REVIEW":
        who = (item.get("review") or {}).get("by", "pengguna lain")
        _bad(f"Ketidaksesuaian sudah dalam peninjauan oleh {who}")
    review = {"by": principal["email"], "at": NOW(), "note": (note or "").strip() or None}
    await db.mismatch_state.update_one(
        {"key": key},
        {"$set": {"status": "UNDER_REVIEW", "review": review},
         "$push": {"history": _history_entry(item["status"], "UNDER_REVIEW",
                                             principal["email"], note=review["note"],
                                             reason="REVIEW_START")}})
    return await get_mismatch(key, principal)


async def release_review(principal, key, note=None):
    item = await _require_item(key)
    if item["status"] != "UNDER_REVIEW":
        _bad(f"Hanya ketidaksesuaian berstatus UNDER_REVIEW yang dapat dilepas (saat ini {item['status']})")
    await db.mismatch_state.update_one(
        {"key": key},
        {"$set": {"status": "OPEN", "review": None},
         "$push": {"history": _history_entry("UNDER_REVIEW", "OPEN", principal["email"],
                                             note=(note or "").strip() or None,
                                             reason="REVIEW_RELEASE")}})
    return await get_mismatch(key, principal)


async def resolve(principal, key, resolution, note=None, warlog_sku=None, uom_factor=None):
    """Delegates the actual resolution to the signed-off BL-04 engine (versioned
    `mapping_resolutions` + justification enforcement) and records the lifecycle
    transition on top of it."""
    item = await _require_item(key)
    if item["status"] == "RESOLVED":
        _bad("Ketidaksesuaian sudah selesai")
    if not (note or "").strip():
        _bad("Justifikasi penyelesaian wajib diisi")

    out = await dm.resolve_mismatch(principal, key, resolution, note=note,
                                   warlog_sku=warlog_sku, uom_factor=uom_factor)
    res = out["resolution"]
    summary_res = {"type": res["resolution"], "label": res["label"], "note": res["note"],
                   "by": res["resolved_by"], "at": res["resolved_at"],
                   "version": res["version"]}
    await db.mismatch_state.update_one(
        {"key": key},
        {"$set": {"status": "RESOLVED", "review": None, "resolution": summary_res,
                  "signature": res["signature"]},
         "$push": {"history": _history_entry(item["status"], "RESOLVED", principal["email"],
                                             note=res["note"], reason=f"RESOLVED_{res['resolution']}")}})

    after = await list_mismatches()
    return {"mismatch": await get_mismatch(key, principal) if _still_detected(after, key) else None,
            "resolution": res, "mapping": out.get("mapping"),
            "summary": after["summary"], "previous_status": item["status"],
            "key": key}


def _still_detected(listing, key):
    return any(i["key"] == key for i in listing["items"])
