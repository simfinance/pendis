"""SKU Master & Data Mapping (D20 System Integration + D01 Master Data) — BL-04.

Lets data/analyst users (C8) and IT admins (C9) resolve external reference
items produced by the InaLOGPAL read-only sync ("unmatched") into canonical
WARLOG SKUs, improving master-data completeness and cross-system reporting.

Governance rules preserved from WARLOG-FOUNDATION §13 (ASSESS → INTEGRATE):
  * The InaLOGPAL source is a READ-ONLY inbound mirror; source records are never
    mutated destructively. A CONFIRMED mapping only ANNOTATES our own mirror copy
    with a warlog_sku pointer — it never rewrites the external system.
  * WARLOG master data (`items`) is never overwritten by a mapping.
  * Every create / confirm / reject is audited (D18).

SKU mapping is NATIONAL master-data governance, so it is not geo-scoped; the
actors (C8/C9) are national. Inventory coverage figures aggregate the national
demo balances to show how a mapped WARLOG SKU relates to warehouses/regions
(the "SKU ↔ inventory/gudang/wilayah" relation).
"""
from datetime import datetime, timezone
from difflib import SequenceMatcher

from fastapi import HTTPException

from database import db, next_public_id

NOW = lambda: datetime.now(timezone.utc).isoformat()

SOURCE = "InaLOGPAL"
STATUSES = {"SUGGESTED", "CONFIRMED", "REJECTED"}
FINAL = {"CONFIRMED", "REJECTED"}   # confirm/reject are one-way transitions
EDITABLE = {"SUGGESTED", "CONFIRMED"}  # BL-04: target SKU stays revisable (versioned)

# --- BL-04 commodity mismatch taxonomy -------------------------------------
MISMATCH_SEVERITY = {
    "MISSING_MASTER": "CRITICAL",   # external pointer references a non-existent WARLOG SKU
    "CATEGORY_MISMATCH": "WARNING",  # linked pair sits in different commodity categories
    "UOM_MISMATCH": "WARNING",      # linked pair uses different units of measure
    "NAME_DIVERGENCE": "INFO",      # nomenclature drift between the two catalogues
}
RESOLUTIONS = {"ACCEPT", "REMAP", "UOM_CONVERSION", "IGNORE"}
RESOLUTION_LABEL = {
    "ACCEPT": "Diterima (perbedaan dibenarkan)",
    "REMAP": "Dipetakan ulang",
    "UOM_CONVERSION": "Faktor konversi UOM ditetapkan",
    "IGNORE": "Diabaikan (tidak relevan)",
}
NAME_SIMILARITY_FLOOR = 0.45


async def ensure_indexes():
    # one ACTIVE (non-rejected) mapping per external SKU is enforced in code;
    # this index just speeds lookups and keeps public_id unique.
    await db.data_mappings.create_index("public_id", unique=True)
    await db.data_mappings.create_index("ext_sku")
    await db.data_mappings.create_index("status")
    await db.mapping_resolutions.create_index("key", unique=True)


async def _warlog_items():
    rows = await db.items.find({"is_demo": True}, {"_id": 0}).to_list(500)
    return {r["sku"]: r for r in rows}


async def _external_index():
    rows = await db.external_datasets.find({"source": SOURCE}, {"_id": 0}).to_list(500)
    return {r["ext_sku"]: r for r in rows}


async def _inventory_coverage(sku):
    """How a WARLOG SKU relates to inventory: warehouses, regions, totals."""
    rows = await db.stock_balances.find(
        {"is_demo": True, "item_sku": sku}, {"_id": 0}).to_list(2000)
    regions = sorted({r["region_code"] for r in rows})
    warehouses = sorted({r["warehouse_id"] for r in rows})
    total_on_hand = sum(r.get("qty_on_hand", 0) for r in rows)
    total_standard = sum(r.get("standard", 0) for r in rows)
    return {"warehouses": len(warehouses), "regions": regions,
            "region_count": len(regions), "total_on_hand": total_on_hand,
            "total_standard": total_standard}


async def sku_catalog():
    """WARLOG SKU master enriched with mapping + inventory relations (D01)."""
    items = await _warlog_items()
    # count confirmed external mappings per warlog sku
    confirmed = await db.data_mappings.find(
        {"status": "CONFIRMED"}, {"_id": 0, "warlog_sku": 1, "ext_sku": 1}).to_list(1000)
    by_sku = {}
    for m in confirmed:
        by_sku.setdefault(m["warlog_sku"], []).append(m["ext_sku"])
    mm = await mismatches()
    open_by_sku = {}
    for r in mm["items"]:
        if r.get("warlog_sku"):
            open_by_sku[r["warlog_sku"]] = open_by_sku.get(r["warlog_sku"], 0) + 1
    out = []
    for sku, it in items.items():
        cov = await _inventory_coverage(sku)
        out.append({
            "sku": sku, "name": it["name"], "category": it["category"], "uom": it["uom"],
            "mapped_external": by_sku.get(sku, []),
            "mapped_count": len(by_sku.get(sku, [])),
            "open_mismatches": open_by_sku.get(sku, 0),
            "inventory": cov,
        })
    out.sort(key=lambda x: (x["category"], x["sku"]))
    return {"items": out, "count": len(out), "is_demo": True}


async def unmatched():
    """External InaLOGPAL items still needing a WARLOG SKU: no native warlog_sku
    on the mirror AND no active (SUGGESTED/CONFIRMED) mapping yet."""
    ext = await _external_index()
    active = await db.data_mappings.find(
        {"status": {"$in": ["SUGGESTED", "CONFIRMED"]}},
        {"_id": 0, "ext_sku": 1, "status": 1}).to_list(1000)
    active_by_ext = {m["ext_sku"]: m["status"] for m in active}
    out = []
    for ext_sku, e in ext.items():
        if e.get("warlog_sku"):
            continue  # already carries a native mapping on the mirror
        if ext_sku in active_by_ext:
            continue  # already has a suggested/confirmed mapping
        out.append({"ext_sku": ext_sku, "name": e["name"],
                    "category": e.get("category"), "uom": e.get("uom"),
                    "source": SOURCE})
    return {"items": out, "count": len(out), "source": SOURCE, "is_demo": True}


async def _enrich(m):
    cov = await _inventory_coverage(m["warlog_sku"]) if m.get("warlog_sku") else None
    return {**m, "inventory": cov}


async def list_mappings(status=None):
    q = {}
    if status:
        s = status.upper()
        if s not in STATUSES:
            raise HTTPException(status_code=400, detail="Status tidak valid")
        q["status"] = s
    rows = await db.data_mappings.find(q, {"_id": 0}).sort("created_at", -1).to_list(1000)
    items = [await _enrich(r) for r in rows]
    counts = {}
    for r in rows:
        counts[r["status"]] = counts.get(r["status"], 0) + 1
    return {"items": items, "count": len(items), "by_status": counts, "is_demo": True}


# =====================================================================
# BL-04 — mapping validation (commodity compatibility)
# =====================================================================
def validate_pair(ext, item):
    """Non-blocking compatibility checks between an external reference item and
    a candidate WARLOG SKU. Returns a list of findings (code/severity/message).
    Hard-blocking validation (existence, duplicates, state) lives in the
    create/update paths; these findings describe *data* divergence that an
    authorised admin must resolve explicitly (D20 governance)."""
    findings = []
    ext_cat = (ext.get("category") or "").upper()
    wl_cat = (item.get("category") or "").upper()
    if ext_cat and wl_cat and ext_cat != wl_cat:
        findings.append({
            "code": "CATEGORY_MISMATCH", "severity": MISMATCH_SEVERITY["CATEGORY_MISMATCH"],
            "external": ext_cat, "warlog": wl_cat,
            "message": f"Kategori berbeda: eksternal {ext_cat} vs WARLOG {wl_cat}",
        })
    ext_uom = (ext.get("uom") or "").strip().lower()
    wl_uom = (item.get("uom") or "").strip().lower()
    if ext_uom and wl_uom and ext_uom != wl_uom:
        findings.append({
            "code": "UOM_MISMATCH", "severity": MISMATCH_SEVERITY["UOM_MISMATCH"],
            "external": ext_uom, "warlog": wl_uom,
            "message": f"Satuan berbeda: eksternal '{ext_uom}' vs WARLOG '{wl_uom}' — perlu faktor konversi",
        })
    ratio = SequenceMatcher(None, (ext.get("name") or "").lower(),
                            (item.get("name") or "").lower()).ratio()
    if ratio < NAME_SIMILARITY_FLOOR:
        findings.append({
            "code": "NAME_DIVERGENCE", "severity": MISMATCH_SEVERITY["NAME_DIVERGENCE"],
            "external": ext.get("name"), "warlog": item.get("name"),
            "similarity": round(ratio, 2),
            "message": f"Nomenklatur berbeda jauh (kemiripan {round(ratio * 100)}%)",
        })
    return findings


async def validate_candidate(ext_sku, warlog_sku):
    """Pre-flight validation used by the UI before saving a mapping."""
    ext = await _external_index()
    items = await _warlog_items()
    if ext_sku not in ext:
        raise HTTPException(status_code=404, detail="SKU eksternal tidak ditemukan pada cermin InaLOGPAL")
    if warlog_sku not in items:
        raise HTTPException(status_code=400, detail=f"SKU WARLOG '{warlog_sku}' tidak ada pada master item")
    findings = validate_pair(ext[ext_sku], items[warlog_sku])
    existing = await db.data_mappings.find_one(
        {"ext_sku": ext_sku, "status": {"$in": ["SUGGESTED", "CONFIRMED"]}}, {"_id": 0})
    return {"ext_sku": ext_sku, "warlog_sku": warlog_sku, "warnings": findings,
            "compatible": not findings,
            "active_mapping": existing["public_id"] if existing else None,
            "inventory": await _inventory_coverage(warlog_sku)}


# =====================================================================
# BL-04 — commodity mismatch detection & resolution
# =====================================================================
def _signature(kind, ext_sku, warlog_sku, finding):
    """Stable fingerprint of a mismatch. If the underlying data changes the
    signature changes and a previous resolution no longer suppresses it."""
    return "|".join([kind, ext_sku, str(warlog_sku),
                     str(finding.get("external")), str(finding.get("warlog"))])


async def _effective_links():
    """ext_sku → resolved WARLOG SKU pointer. A CONFIRMED mapping wins over the
    native pointer that arrived on the read-only mirror."""
    ext = await _external_index()
    links = {}
    for ext_sku, e in ext.items():
        if e.get("warlog_sku"):
            links[ext_sku] = {"warlog_sku": e["warlog_sku"], "via": "NATIVE", "mapping_id": None}
    confirmed = await db.data_mappings.find({"status": "CONFIRMED"}, {"_id": 0}).to_list(1000)
    for m in confirmed:
        if m["ext_sku"] in ext:
            links[m["ext_sku"]] = {"warlog_sku": m["warlog_sku"], "via": "MAPPING",
                                   "mapping_id": m["public_id"], "uom_factor": m.get("uom_factor")}
    return ext, links


async def mismatches(include_resolved=False):
    """Identify commodity mismatches across every effective external↔WARLOG link."""
    ext, links = await _effective_links()
    items = await _warlog_items()
    res_rows = await db.mapping_resolutions.find({}, {"_id": 0}).to_list(2000)
    resolved = {r["key"]: r for r in res_rows}

    out = []
    for ext_sku, link in sorted(links.items()):
        e = ext[ext_sku]
        wl_sku = link["warlog_sku"]
        item = items.get(wl_sku)
        findings = []
        if not item:
            findings.append({
                "code": "MISSING_MASTER", "severity": MISMATCH_SEVERITY["MISSING_MASTER"],
                "external": wl_sku, "warlog": None,
                "message": f"Pointer eksternal menunjuk SKU '{wl_sku}' yang tidak ada di master WARLOG",
            })
        else:
            findings = validate_pair(e, item)
        for f in findings:
            key = f"{ext_sku}:{f['code']}"
            sig = _signature(f["code"], ext_sku, wl_sku, f)
            r = resolved.get(key)
            is_resolved = bool(r and r.get("signature") == sig)
            row = {
                "key": key, "ext_sku": ext_sku, "ext_name": e.get("name"),
                "ext_category": e.get("category"), "ext_uom": e.get("uom"),
                "warlog_sku": wl_sku,
                "warlog_name": item["name"] if item else None,
                "warlog_category": item["category"] if item else None,
                "warlog_uom": item["uom"] if item else None,
                "type": f["code"], "severity": f["severity"], "message": f["message"],
                "detail": {k: v for k, v in f.items() if k not in ("code", "severity", "message")},
                "link_via": link["via"], "mapping_id": link.get("mapping_id"),
                "uom_factor": link.get("uom_factor"),
                "signature": sig, "resolved": is_resolved,
                "resolution": ({"type": r["resolution"], "label": RESOLUTION_LABEL.get(r["resolution"]),
                                "note": r.get("note"), "by": r.get("resolved_by"),
                                "at": r.get("resolved_at"), "version": r.get("version", 1)}
                               if is_resolved else None),
                "stale_resolution": bool(r and not is_resolved),
                "source": SOURCE, "is_demo": True,
            }
            out.append(row)

    if not include_resolved:
        out = [r for r in out if not r["resolved"]]
    order = {"CRITICAL": 0, "WARNING": 1, "INFO": 2}
    out.sort(key=lambda r: (r["resolved"], order.get(r["severity"], 9), r["ext_sku"]))
    by_sev, by_type = {}, {}
    for r in out:
        if not r["resolved"]:
            by_sev[r["severity"]] = by_sev.get(r["severity"], 0) + 1
            by_type[r["type"]] = by_type.get(r["type"], 0) + 1
    return {"items": out, "count": len(out),
            "open_count": sum(1 for r in out if not r["resolved"]),
            "by_severity": by_sev, "by_type": by_type,
            "resolutions": sorted(RESOLUTIONS), "is_demo": True}


async def _find_mismatch(key, include_resolved=True):
    data = await mismatches(include_resolved=include_resolved)
    for r in data["items"]:
        if r["key"] == key:
            return r
    raise HTTPException(status_code=404, detail="Ketidaksesuaian tidak ditemukan (mungkin sudah teratasi)")


async def resolve_mismatch(principal, key, resolution, note=None, warlog_sku=None, uom_factor=None):
    """Admin resolution of a commodity mismatch. Every resolution is versioned,
    justified and audited; REMAP additionally rewrites the mapping target."""
    resolution = (resolution or "").upper()
    if resolution not in RESOLUTIONS:
        raise HTTPException(status_code=400,
                            detail=f"Jenis penyelesaian tidak valid. Pilihan: {', '.join(sorted(RESOLUTIONS))}")
    mm = await _find_mismatch(key)
    if not (note or "").strip():
        raise HTTPException(status_code=400,
                            detail="Catatan justifikasi wajib diisi untuk setiap penyelesaian ketidaksesuaian")

    mapping_after = None
    if resolution == "REMAP":
        if not warlog_sku:
            raise HTTPException(status_code=400, detail="warlog_sku tujuan wajib diisi untuk penyelesaian REMAP")
        items = await _warlog_items()
        if warlog_sku not in items:
            raise HTTPException(status_code=400, detail=f"SKU WARLOG '{warlog_sku}' tidak ada pada master item")
        if mm.get("mapping_id"):
            mapping_after = await update_mapping(principal, mm["mapping_id"], warlog_sku,
                                                 note=f"[REMAP mismatch {key}] {note}")
        else:
            # native pointer only → create a CONFIRMED mapping that overrides it
            mapping_after = await create_mapping(principal, mm["ext_sku"], warlog_sku,
                                                 note=f"[REMAP mismatch {key}] {note}", confirm=True)
    elif resolution == "UOM_CONVERSION":
        if mm["type"] != "UOM_MISMATCH":
            raise HTTPException(status_code=400,
                                detail="Faktor konversi hanya berlaku untuk ketidaksesuaian UOM_MISMATCH")
        try:
            factor = float(uom_factor)
        except (TypeError, ValueError):
            raise HTTPException(status_code=400, detail="uom_factor wajib berupa angka > 0")
        if factor <= 0:
            raise HTTPException(status_code=400, detail="uom_factor harus lebih besar dari 0")
        if mm.get("mapping_id"):
            await db.data_mappings.update_one(
                {"public_id": mm["mapping_id"]},
                {"$set": {"uom_factor": factor, "updated_at": NOW()},
                 "$push": {"history": {"status": "UOM_CONVERSION", "by": principal["email"],
                                       "at": NOW(), "note": f"faktor {factor}: {note}"}}})
            mapping_after = await _enrich(await _get(mm["mapping_id"]))
        await db.external_datasets.update_one(
            {"source": SOURCE, "ext_sku": mm["ext_sku"]},
            {"$set": {"uom_factor": factor, "uom_factor_at": NOW()}})
    elif resolution == "ACCEPT" and mm["type"] == "MISSING_MASTER":
        raise HTTPException(
            status_code=400,
            detail="MISSING_MASTER tidak dapat diterima begitu saja — gunakan REMAP ke SKU master yang sah atau IGNORE dengan justifikasi")

    prev = await db.mapping_resolutions.find_one({"key": key}, {"_id": 0})
    version = (prev.get("version", 0) if prev else 0) + 1
    signature = (_signature(mm["type"], mm["ext_sku"], mapping_after["warlog_sku"], mm["detail"])
                 if (resolution == "REMAP" and mapping_after) else mm["signature"])
    doc = {
        "key": key, "ext_sku": mm["ext_sku"], "type": mm["type"], "severity": mm["severity"],
        "warlog_sku": (mapping_after or {}).get("warlog_sku", mm["warlog_sku"]),
        "resolution": resolution, "label": RESOLUTION_LABEL[resolution],
        "note": note, "uom_factor": uom_factor if resolution == "UOM_CONVERSION" else None,
        "signature": signature, "version": version,
        "resolved_by": principal["email"], "resolved_at": NOW(),
        "previous_version": prev.get("version") if prev else None,
        "is_demo": True,
    }
    await db.mapping_resolutions.update_one({"key": key}, {"$set": doc}, upsert=True)
    remaining = await mismatches()
    return {"resolution": doc, "mapping": mapping_after,
            "open_count": remaining["open_count"], "by_severity": remaining["by_severity"]}


async def update_mapping(principal, mapping_id, warlog_sku, note=None):
    """BL-04 editable mapping: revise the WARLOG target of a SUGGESTED or
    CONFIRMED mapping. Versioned, history-tracked, mirror re-annotated."""
    m = await _get(mapping_id)
    if m["status"] not in EDITABLE:
        raise HTTPException(status_code=400,
                            detail=f"Pemetaan berstatus {m['status']} tidak dapat diubah — buat pemetaan baru")
    if not warlog_sku:
        raise HTTPException(status_code=400, detail="warlog_sku wajib diisi")
    items = await _warlog_items()
    if warlog_sku not in items:
        raise HTTPException(status_code=400, detail=f"SKU WARLOG '{warlog_sku}' tidak ada pada master item")
    if warlog_sku == m["warlog_sku"]:
        raise HTTPException(status_code=400, detail="SKU tujuan sama dengan pemetaan saat ini")

    wl = items[warlog_sku]
    ext = await _external_index()
    warnings = validate_pair(ext.get(m["ext_sku"], {}), wl)
    before = m["warlog_sku"]
    entry = {"status": f"UPDATED ({m['status']})", "by": principal["email"], "at": NOW(),
             "note": note, "from_sku": before, "to_sku": warlog_sku}
    await db.data_mappings.update_one(
        {"public_id": mapping_id},
        {"$set": {"warlog_sku": warlog_sku, "warlog_name": wl["name"],
                  "warlog_category": wl["category"], "warlog_uom": wl.get("uom"),
                  "updated_at": NOW(), "updated_by": principal["email"],
                  "version": m.get("version", 1) + 1, "previous_warlog_sku": before,
                  "warnings": warnings, "uom_factor": None},
         "$push": {"history": entry}})
    if m["status"] == "CONFIRMED":
        await _annotate_mirror(m["ext_sku"], warlog_sku)
    out = await _enrich(await _get(mapping_id))
    out["previous_warlog_sku"] = before
    return out


async def create_mapping(principal, ext_sku, warlog_sku, note=None, confirm=False):
    """Create a SUGGESTED (or directly CONFIRMED) mapping with full validation."""
    if not ext_sku or not warlog_sku:
        raise HTTPException(status_code=400, detail="ext_sku dan warlog_sku wajib diisi")

    ext = await _external_index()
    if ext_sku not in ext:
        raise HTTPException(status_code=404,
                            detail="SKU eksternal tidak ditemukan pada cermin InaLOGPAL — jalankan sinkronisasi dulu")
    items = await _warlog_items()
    if warlog_sku not in items:
        raise HTTPException(status_code=400,
                            detail=f"SKU WARLOG '{warlog_sku}' tidak ada pada master item")

    # one active (SUGGESTED/CONFIRMED) mapping per external SKU
    existing = await db.data_mappings.find_one(
        {"ext_sku": ext_sku, "status": {"$in": ["SUGGESTED", "CONFIRMED"]}}, {"_id": 0})
    if existing:
        raise HTTPException(status_code=409,
                            detail=f"SKU eksternal {ext_sku} sudah memiliki pemetaan aktif ({existing['status']}: {existing['public_id']})")

    e = ext[ext_sku]
    wl = items[warlog_sku]
    warnings = validate_pair(e, wl)
    pid = await next_public_id("MAP")
    status = "CONFIRMED" if confirm else "SUGGESTED"
    doc = {
        "public_id": pid, "source": SOURCE,
        "ext_sku": ext_sku, "ext_name": e["name"], "ext_category": e.get("category"),
        "ext_uom": e.get("uom"),
        "warlog_sku": warlog_sku, "warlog_name": wl["name"], "warlog_category": wl["category"],
        "warlog_uom": wl.get("uom"),
        "status": status, "note": note, "warnings": warnings, "version": 1, "uom_factor": None,
        "mapped_by": principal["email"], "mapped_at": NOW() if confirm else None,
        "created_by": principal["email"], "created_at": NOW(), "updated_at": NOW(),
        "classification": "INTERNAL", "is_demo": True,
        "history": [{"status": status, "by": principal["email"], "at": NOW(), "note": note}],
    }
    await db.data_mappings.insert_one(dict(doc))
    doc.pop("_id", None)
    if confirm:
        await _annotate_mirror(ext_sku, warlog_sku)
    return await _enrich(doc)


async def _get(mapping_id):
    m = await db.data_mappings.find_one({"public_id": mapping_id}, {"_id": 0})
    if not m:
        raise HTTPException(status_code=404, detail="Pemetaan tidak ditemukan")
    return m


async def _annotate_mirror(ext_sku, warlog_sku):
    """Read-only-source-safe: annotate OUR mirror copy with the resolved pointer.
    Never mutates the source system; only our provenance-tagged mirror doc."""
    await db.external_datasets.update_one(
        {"source": SOURCE, "ext_sku": ext_sku},
        {"$set": {"warlog_sku": warlog_sku, "mapping_resolved": True,
                  "mapping_resolved_at": NOW()}})


async def confirm_mapping(principal, mapping_id, note=None):
    m = await _get(mapping_id)
    if m["status"] in FINAL:
        raise HTTPException(status_code=400,
                            detail=f"Pemetaan sudah final ({m['status']}) dan tidak dapat diubah")
    # revalidate target still exists
    items = await _warlog_items()
    if m["warlog_sku"] not in items:
        raise HTTPException(status_code=400, detail="SKU WARLOG tujuan sudah tidak ada")
    entry = {"status": "CONFIRMED", "by": principal["email"], "at": NOW(), "note": note}
    await db.data_mappings.update_one(
        {"public_id": mapping_id},
        {"$set": {"status": "CONFIRMED", "mapped_by": principal["email"],
                  "mapped_at": NOW(), "updated_at": NOW()},
         "$push": {"history": entry}})
    await _annotate_mirror(m["ext_sku"], m["warlog_sku"])
    return await _enrich(await _get(mapping_id))


async def reject_mapping(principal, mapping_id, note=None):
    m = await _get(mapping_id)
    if m["status"] in FINAL:
        raise HTTPException(status_code=400,
                            detail=f"Pemetaan sudah final ({m['status']}) dan tidak dapat diubah")
    entry = {"status": "REJECTED", "by": principal["email"], "at": NOW(), "note": note}
    await db.data_mappings.update_one(
        {"public_id": mapping_id},
        {"$set": {"status": "REJECTED", "updated_at": NOW(),
                  "rejected_by": principal["email"], "rejected_at": NOW()},
         "$push": {"history": entry}})
    return await _enrich(await _get(mapping_id))
