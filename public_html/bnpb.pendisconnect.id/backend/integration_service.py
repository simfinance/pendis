"""InaLOGPAL integration (D20) — READ-ONLY assessment + simulated sync.

MOCKED: no live InaLOGPAL API/credentials are available in this environment.
Mirrored data is synthetic, provenance-tagged, and flagged is_demo=True /
mocked=True. Per WARLOG-FOUNDATION §13 (ASSESS → INTEGRATE → MODERNIZE →
CONSOLIDATE → SCALE), WARLOG never overwrites its own master data: this is a
read-only inbound mirror only. MODERNIZE/CONSOLIDATE require an approved L1
migration decision and are out of scope here."""
from datetime import datetime, timezone

from database import db, next_public_id

NOW = lambda: datetime.now(timezone.utc).isoformat()

INALOGPAL = {
    "code": "INT-INALOGPAL", "system": "InaLOGPAL",
    "name": "InaLOGPAL — Inventarisasi Logistik & Peralatan Nasional",
    "owner": "BNPB Direktorat Logistik & Peralatan",
    "direction": "INBOUND", "mode": "READ_ONLY",
    "status": "ASSESSED",
    "data_domains": ["D01 Master Data", "D04 Inventory (referensi)", "D06 Equipment (referensi)"],
    "quality": {"completeness_pct": 82, "freshness": "H-1",
                "notes": "Katalog referensi; kualitas sedang; perlu rekonsiliasi satuan (UOM) & pemetaan SKU."},
    "assessment": ("ASSESS selesai: sumber teridentifikasi (katalog logistik & peralatan nasional). "
                   "INTEGRATE dijalankan via sinkronisasi read-only ter-provenance. "
                   "MODERNIZE/CONSOLIDATE menunggu keputusan migrasi L1 yang disetujui."),
    "mocked": True,
}

# Simulated external reference catalogue (what a read-only pull would return)
EXTERNAL_ITEMS = [
    {"ext_sku": "INA-TND-FAM", "name": "Tenda Pengungsi Keluarga", "category": "SHELTER", "uom": "unit", "warlog_sku": "TENDA"},
    {"ext_sku": "INA-BLK-STD", "name": "Selimut SNI", "category": "SHELTER", "uom": "lembar", "warlog_sku": "SELIMUT"},
    {"ext_sku": "INA-RTF-24", "name": "Ransum Siap Saji 24 Jam", "category": "FOOD", "uom": "paket", "warlog_sku": "MSS"},
    {"ext_sku": "INA-AQU-1500", "name": "Air Minum Kemasan", "category": "WASH", "uom": "dus", "warlog_sku": "AIR"},
    {"ext_sku": "INA-FKT-A", "name": "Paket Keluarga Tipe A", "category": "WASH", "uom": "paket", "warlog_sku": "FKIT"},
    {"ext_sku": "INA-TRP-STD", "name": "Terpal Plastik SNI", "category": "SHELTER", "uom": "unit", "warlog_sku": None},
    {"ext_sku": "INA-VEL-4X4", "name": "Kendaraan Taktis 4x4", "category": "EQUIPMENT", "uom": "unit", "warlog_sku": None},
    {"ext_sku": "INA-PMP-DWT", "name": "Pompa Air Submersible", "category": "EQUIPMENT", "uom": "unit", "warlog_sku": None},
    # Source carries a pointer to a SKU that does not exist in WARLOG master data
    # → surfaced by BL-04 mismatch detection as MISSING_MASTER (CRITICAL).
    {"ext_sku": "INA-HYG-KIT", "name": "Paket Kebersihan Higiene", "category": "WASH", "uom": "paket", "warlog_sku": "HYGKIT"},
]


async def register():
    """Idempotent registration of the InaLOGPAL endpoint (ASSESS record)."""
    fields = {k: v for k, v in INALOGPAL.items()}
    await db.integration_endpoints.update_one(
        {"code": INALOGPAL["code"]},
        {"$set": {**fields, "is_demo": True},
         "$setOnInsert": {"registered_at": NOW(), "last_sync_at": None}},
        upsert=True)


async def list_integrations():
    rows = await db.integration_endpoints.find({}, {"_id": 0}).to_list(100)
    for r in rows:
        job = await db.sync_jobs.find_one({"endpoint_code": r["code"]}, {"_id": 0},
                                          sort=[("started_at", -1)])
        r["last_job"] = job
    return {"items": rows, "count": len(rows), "mocked": True}


async def sync_inalogpal(principal):
    """Simulated read-only inbound sync. Mirrors provenance-tagged records into
    external_datasets; DOES NOT modify WARLOG master data. Produces a
    reconciliation summary vs current WARLOG items."""
    started = NOW()
    pid = await next_public_id("SYNC")
    await db.external_datasets.delete_many({"source": "InaLOGPAL"})
    mirror = [{**it, "source": "InaLOGPAL", "synced_at": started,
               "provenance": "INBOUND read-only mirror (MOCKED)",
               "is_demo": True, "mocked": True} for it in EXTERNAL_ITEMS]
    await db.external_datasets.insert_many([dict(m) for m in mirror])

    warlog_skus = {i["sku"] for i in await db.items.find({"is_demo": True}, {"_id": 0, "sku": 1}).to_list(200)}
    matched = [{"ext_sku": m["ext_sku"], "name": m["name"], "warlog_sku": m["warlog_sku"]}
               for m in EXTERNAL_ITEMS if m["warlog_sku"] in warlog_skus]
    unmatched = [{"ext_sku": m["ext_sku"], "name": m["name"], "category": m["category"]}
                 for m in EXTERNAL_ITEMS if m["warlog_sku"] not in warlog_skus]

    job = {
        "public_id": pid, "endpoint_code": INALOGPAL["code"], "system": "InaLOGPAL",
        "direction": "INBOUND", "mode": "READ_ONLY", "status": "SUCCESS",
        "records": len(mirror), "matched": len(matched), "unmatched": len(unmatched),
        "started_at": started, "finished_at": NOW(),
        "triggered_by": principal["email"], "mocked": True, "is_demo": True,
    }
    await db.sync_jobs.insert_one(dict(job))
    await db.integration_endpoints.update_one(
        {"code": INALOGPAL["code"]}, {"$set": {"last_sync_at": started, "status": "SYNCED"}})
    job.pop("_id", None)
    return {"job": job, "reconciliation": {"matched": matched, "unmatched": unmatched}, "mocked": True}


async def external_data():
    rows = await db.external_datasets.find({"source": "InaLOGPAL"}, {"_id": 0}).to_list(500)
    return {"items": rows, "count": len(rows), "source": "InaLOGPAL", "mocked": True}
