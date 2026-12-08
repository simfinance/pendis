"""DEMO seed data. All demo rows carry is_demo=True and are surfaced with a
DEMO badge in the UI. No real BNPB operational data is used."""
import os
from datetime import datetime, timezone, timedelta

from database import db
from security import hash_password, verify_password
from config import CLUSTERS

NOW = lambda: datetime.now(timezone.utc).isoformat()

REGIONS = [
    {"code": "31", "name": "DKI Jakarta", "lat": -6.2, "lng": 106.85, "readiness": 88},
    {"code": "32", "name": "Jawa Barat", "lat": -6.9, "lng": 107.6, "readiness": 84},
    {"code": "33", "name": "Jawa Tengah", "lat": -7.15, "lng": 110.14, "readiness": 74},
    {"code": "35", "name": "Jawa Timur", "lat": -7.54, "lng": 112.23, "readiness": 81},
    {"code": "51", "name": "Bali", "lat": -8.34, "lng": 115.09, "readiness": 77},
    {"code": "52", "name": "Nusa Tenggara Barat", "lat": -8.65, "lng": 117.36, "readiness": 58},
    {"code": "53", "name": "Nusa Tenggara Timur", "lat": -8.66, "lng": 121.08, "readiness": 61},
    {"code": "73", "name": "Sulawesi Selatan", "lat": -3.7, "lng": 119.97, "readiness": 79},
    {"code": "12", "name": "Sumatera Utara", "lat": 2.11, "lng": 99.55, "readiness": 70},
    {"code": "91", "name": "Papua", "lat": -4.27, "lng": 138.08, "readiness": 55},
]

ORGS = [
    {"org_id": "ORG-BNPB", "name": "BNPB Pusat", "type": "BNPB_NATIONAL", "region_code": "31"},
    {"org_id": "ORG-BPBD-32", "name": "BPBD Provinsi Jawa Barat", "type": "BPBD_PROV", "region_code": "32"},
    {"org_id": "ORG-BPBD-35", "name": "BPBD Provinsi Jawa Timur", "type": "BPBD_PROV", "region_code": "35"},
    {"org_id": "ORG-WH-JABAR", "name": "Depo Logistik Regional Jawa Barat", "type": "WAREHOUSE", "region_code": "32"},
]

WAREHOUSES = [
    {"public_id": "WH-2026-001", "name": "Gudang Utama Nasional Bekasi", "type": "NATIONAL", "region_code": "32", "lat": -6.24, "lng": 106.99, "capacity_pallet": 4200, "readiness": 92, "status": "READY"},
    {"public_id": "WH-2026-002", "name": "Depo Regional Jakarta", "type": "REGIONAL", "region_code": "31", "lat": -6.18, "lng": 106.83, "capacity_pallet": 2600, "readiness": 88, "status": "READY"},
    {"public_id": "WH-2026-003", "name": "Depo Regional Semarang", "type": "REGIONAL", "region_code": "33", "lat": -6.99, "lng": 110.42, "capacity_pallet": 1900, "readiness": 74, "status": "LIMITED"},
    {"public_id": "WH-2026-004", "name": "Depo Regional Surabaya", "type": "REGIONAL", "region_code": "35", "lat": -7.28, "lng": 112.79, "capacity_pallet": 2100, "readiness": 81, "status": "READY"},
    {"public_id": "WH-2026-005", "name": "Depo Regional Mataram", "type": "REGIONAL", "region_code": "52", "lat": -8.58, "lng": 116.11, "capacity_pallet": 1200, "readiness": 63, "status": "LIMITED"},
    {"public_id": "WH-2026-006", "name": "Depo Regional Makassar", "type": "REGIONAL", "region_code": "73", "lat": -5.14, "lng": 119.42, "capacity_pallet": 1500, "readiness": 79, "status": "READY"},
    {"public_id": "WH-2026-007", "name": "Depo Regional Medan", "type": "REGIONAL", "region_code": "12", "lat": 3.59, "lng": 98.67, "capacity_pallet": 1700, "readiness": 70, "status": "LIMITED"},
    {"public_id": "WH-2026-008", "name": "Depo Regional Jayapura", "type": "REGIONAL", "region_code": "91", "lat": -2.53, "lng": 140.72, "capacity_pallet": 900, "readiness": 55, "status": "LIMITED"},
]

ITEMS = [
    {"sku": "TENDA", "name": "Tenda Keluarga", "category": "SHELTER", "uom": "unit", "factor": 0.30},
    {"sku": "SELIMUT", "name": "Selimut", "category": "SHELTER", "uom": "unit", "factor": 1.20},
    {"sku": "MSS", "name": "Makanan Siap Saji", "category": "FOOD", "uom": "paket", "factor": 0.80},
    {"sku": "AIR", "name": "Air Mineral", "category": "WASH", "uom": "dus", "factor": 1.00},
    {"sku": "FKIT", "name": "Family Kit", "category": "WASH", "uom": "paket", "factor": 0.25},
    {"sku": "TERPAL", "name": "Terpal", "category": "SHELTER", "uom": "unit", "factor": 0.40},
]

EQUIPMENT = [
    {"public_id": "EQP-2026-001", "type": "Perahu Karet", "region_code": "32", "condition": "READY", "home_warehouse_id": "WH-2026-001"},
    {"public_id": "EQP-2026-002", "type": "Truk Serbaguna", "region_code": "31", "condition": "READY", "home_warehouse_id": "WH-2026-002"},
    {"public_id": "EQP-2026-003", "type": "Genset 50kVA", "region_code": "33", "condition": "LIMITED", "home_warehouse_id": "WH-2026-003"},
    {"public_id": "EQP-2026-004", "type": "Mobil Tangki Air", "region_code": "35", "condition": "READY", "home_warehouse_id": "WH-2026-004"},
    {"public_id": "EQP-2026-005", "type": "Excavator Mini", "region_code": "52", "condition": "DOWN", "home_warehouse_id": "WH-2026-005"},
    {"public_id": "EQP-2026-006", "type": "Perahu Karet", "region_code": "73", "condition": "READY", "home_warehouse_id": "WH-2026-006"},
    {"public_id": "EQP-2026-007", "type": "Genset 100kVA", "region_code": "12", "condition": "READY", "home_warehouse_id": "WH-2026-007"},
    {"public_id": "EQP-2026-008", "type": "Truk Serbaguna", "region_code": "91", "condition": "LIMITED", "home_warehouse_id": "WH-2026-008"},
]

EVENTS = [
    {"public_id": "EVT-2026-001", "type": "Banjir", "name": "Banjir Bandang Garut", "region_code": "32", "severity": "HIGH", "status": "ACTIVE", "lat": -7.21, "lng": 107.9},
    {"public_id": "EVT-2026-002", "type": "Gempa Bumi", "name": "Gempa Lombok Timur", "region_code": "52", "severity": "CRITICAL", "status": "ACTIVE", "lat": -8.54, "lng": 116.5},
    {"public_id": "EVT-2026-003", "type": "Erupsi", "name": "Erupsi Semeru", "region_code": "35", "severity": "HIGH", "status": "RECOVERY", "lat": -8.11, "lng": 112.92},
]

RISKS = [
    {"public_id": "RSK-2026-001", "category": "ROUTE", "region_code": "52", "score": 82, "status": "OPEN", "note": "Akses jalan ke Lombok Timur terputus longsor"},
    {"public_id": "RSK-2026-002", "category": "STOCK", "region_code": "52", "score": 88, "status": "OPEN", "note": "Family Kit di bawah ambang standar nasional"},
    {"public_id": "RSK-2026-003", "category": "EQUIPMENT", "region_code": "52", "score": 65, "status": "OPEN", "note": "Excavator mini kondisi DOWN"},
    {"public_id": "RSK-2026-004", "category": "WEATHER", "region_code": "32", "score": 71, "status": "OPEN", "note": "Curah hujan ekstrem diprediksi 72 jam"},
]

ALERTS = [
    {"public_id": "ALT-2026-001", "severity": "CRITICAL", "region_code": "52", "message": "Kekurangan kritis Family Kit di Depo Mataram", "status": "OPEN"},
    {"public_id": "ALT-2026-002", "severity": "WARNING", "region_code": "32", "message": "Peringatan dini cuaca ekstrem Jawa Barat", "status": "OPEN"},
    {"public_id": "ALT-2026-003", "severity": "WARNING", "region_code": "33", "message": "Kesiapan Depo Semarang di bawah 75%", "status": "ACK"},
]

NLRI_DIMS = [
    {"dimension": "Logistics Availability", "score": 74}, {"dimension": "Equipment Readiness", "score": 78},
    {"dimension": "Warehouse Readiness", "score": 76}, {"dimension": "Distribution Readiness", "score": 69},
    {"dimension": "Data Readiness", "score": 82}, {"dimension": "Response Capability", "score": 71},
    {"dimension": "Geographic Coverage", "score": 64}, {"dimension": "Supply Chain Resilience", "score": 67},
    {"dimension": "Digital Resilience", "score": 73}, {"dimension": "Governance Readiness", "score": 80},
]


def _demo(rows):
    return [{**r, "is_demo": True, "classification": "INTERNAL"} for r in rows]


async def _reseed(collection, rows):
    await db[collection].delete_many({"is_demo": True})
    if rows:
        await db[collection].insert_many(_demo(rows))


def _build_balances():
    """Generate warehouse×item balances. Standard = per-warehouse target scaled by
    capacity; on_hand = standard × fill. Mataram (52) intentionally short on WASH."""
    balances = []
    for wh in WAREHOUSES:
        base_fill = wh["readiness"] / 100.0
        for it in ITEMS:
            standard = max(200, round(wh["capacity_pallet"] * it["factor"]))
            fill = base_fill
            if wh["region_code"] == "52" and it["sku"] in ("FKIT", "AIR", "MSS"):
                fill = 0.22  # create critical shortage for demo
            on_hand = round(standard * fill)
            balances.append({
                "warehouse_id": wh["public_id"], "warehouse_name": wh["name"],
                "region_code": wh["region_code"], "item_sku": it["sku"],
                "item_name": it["name"], "uom": it["uom"],
                "qty_on_hand": on_hand, "qty_reserved": 0, "standard": standard,
            })
    return balances


def _region_map():
    return {r["code"]: r["name"] for r in REGIONS}


# ---------------------------------------------------------------------------
# BL-06 — demo handover (serah terima) shipments + geotagged digital evidence.
# These power the "Bukti Geotag" layer on the Peta Resiliensi Nasional. All rows
# carry is_demo=True and are fully reseeded on every startup.
# IDs use the reserved DEMO band so the SHP/DOC counters are never advanced.
# ---------------------------------------------------------------------------
HANDOVER_SHIPMENTS = [
    {"public_id": "SHP-DEMO-001", "allocation_id": None, "demand_id": "DMD-2026-001",
     "from_warehouse_id": "WH-2026-005", "from_warehouse_name": "Depo Regional Mataram",
     "dest_region": "52", "region_code": "52",
     "lines": [{"item_sku": "FKIT", "item_name": "Family Kit", "qty": 800},
               {"item_sku": "AIR", "item_name": "Air Mineral", "qty": 1200}],
     "status": "CONFIRMED", "assigned_officer": "c6@warlog.go.id",
     "received_by": "Kepala Desa Sembalun", "pod_note": "Serah terima di posko pengungsian Sembalun"},
    {"public_id": "SHP-DEMO-002", "allocation_id": None, "demand_id": "DMD-2026-002",
     "from_warehouse_id": "WH-2026-001", "from_warehouse_name": "Gudang Utama Nasional Bekasi",
     "dest_region": "32", "region_code": "32",
     "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 150}],
     "status": "DELIVERED", "assigned_officer": "c6@warlog.go.id",
     "received_by": None, "pod_note": None},
    {"public_id": "SHP-DEMO-003", "allocation_id": None, "demand_id": "DMD-2026-003",
     "from_warehouse_id": "WH-2026-004", "from_warehouse_name": "Depo Regional Surabaya",
     "dest_region": "35", "region_code": "35",
     "lines": [{"item_sku": "SELIMUT", "item_name": "Selimut", "qty": 600}],
     "status": "CONFIRMED", "assigned_officer": "c6@warlog.go.id",
     "received_by": "Camat Pronojiwo", "pod_note": "Distribusi lanjutan pemulihan Semeru"},
    {"public_id": "SHP-DEMO-004", "allocation_id": None, "demand_id": None,
     "from_warehouse_id": "WH-2026-003", "from_warehouse_name": "Depo Regional Semarang",
     "dest_region": "33", "region_code": "33",
     "lines": [{"item_sku": "TERPAL", "item_name": "Terpal", "qty": 400}],
     "status": "DELIVERED", "assigned_officer": "c6@warlog.go.id",
     "received_by": None, "pod_note": None},
]

# lat/lng sit on the real handover locations (posko / titik distribusi)
EVIDENCE_GEOTAGS = [
    {"public_id": "DOC-DEMO-001", "days_ago": 0, "linked_id": "SHP-DEMO-001", "region_code": "52",
     "filename": "serah-terima-sembalun-01.jpg", "content_type": "image/jpeg",
     "lat": -8.5512, "lng": 116.4831, "accuracy_m": 8.0, "source": "DEVICE_GPS",
     "uploaded_by": "c6@warlog.go.id"},
    {"public_id": "DOC-DEMO-002", "days_ago": 1, "linked_id": "SHP-DEMO-001", "region_code": "52",
     "filename": "berita-acara-sembalun.jpg", "content_type": "image/jpeg",
     "lat": -8.5364, "lng": 116.5217, "accuracy_m": None, "source": "EXIF",
     "uploaded_by": "c6@warlog.go.id"},
    {"public_id": "DOC-DEMO-003", "days_ago": 3, "linked_id": "SHP-DEMO-002", "region_code": "32",
     "filename": "penerimaan-tenda-garut.jpg", "content_type": "image/jpeg",
     "lat": -7.2043, "lng": 107.8912, "accuracy_m": 12.0, "source": "DEVICE_GPS",
     "uploaded_by": "c6@warlog.go.id"},
    {"public_id": "DOC-DEMO-004", "days_ago": 7, "linked_id": "SHP-DEMO-003", "region_code": "35",
     "filename": "serah-terima-pronojiwo.jpg", "content_type": "image/jpeg",
     "lat": -8.1187, "lng": 112.9043, "accuracy_m": 15.0, "source": "DEVICE_GPS",
     "uploaded_by": "c6@warlog.go.id"},
    {"public_id": "DOC-DEMO-005", "days_ago": 14, "linked_id": "SHP-DEMO-004", "region_code": "33",
     "filename": "distribusi-terpal-semarang.jpg", "content_type": "image/jpeg",
     "lat": -6.9812, "lng": 110.4043, "accuracy_m": 6.0, "source": "DEVICE_GPS",
     "uploaded_by": "c6@warlog.go.id"},
]

# 1x1 px PNG placeholder — keeps the download endpoint functional for demo rows
_DEMO_IMAGE_B64 = ("iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4"
                   "2mP8z8DwHwAFAAH/q842iQAAAABJRU5ErkJggg==")


async def _seed_evidence_geotags():
    """Reseed geotagged demo evidence (BL-06). Real uploads (is_demo=False) are
    never touched."""
    import base64
    import hashlib
    from document_service import EVIDENCE_DIR

    await db.documents.delete_many({"is_demo": True})
    content = base64.b64decode(_DEMO_IMAGE_B64)
    digest = hashlib.sha256(content).hexdigest()
    EVIDENCE_DIR.mkdir(parents=True, exist_ok=True)

    rows = []
    for e in EVIDENCE_GEOTAGS:
        stored_name = f"{e['public_id']}.png"
        path = EVIDENCE_DIR / stored_name
        if not path.exists():
            path.write_bytes(content)
        # capture stamps are spread over the last two weeks so the map's
        # capture-time (date range) filter is demonstrable out of the box
        captured = (datetime.now(timezone.utc)
                    - timedelta(days=e.get("days_ago", 0), hours=2)).isoformat()
        rows.append({
            "public_id": e["public_id"], "type": "EVIDENCE", "classification": "INTERNAL",
            "linked_entity": "shipment", "linked_id": e["linked_id"],
            "region_code": e["region_code"], "filename": e["filename"],
            "content_type": e["content_type"], "size": len(content),
            "sha256": digest, "storage_ref": str(path), "stored_name": stored_name,
            "geo": {"present": True, "source": e["source"],
                    "latitude": e["lat"], "longitude": e["lng"],
                    "accuracy_m": e["accuracy_m"],
                    "captured_at": captured, "recorded_at": captured},
            "uploaded_by": e["uploaded_by"], "uploaded_at": captured,
        })
    if rows:
        await db.documents.insert_many(_demo(rows))


# ---------------------------------------------------------------------------
# BL-09 — demo distribution orders (Manajemen Distribusi).
# Own collection + own six-state lifecycle:
#   DRAFT -> APPROVED -> DISPATCHED -> IN_TRANSIT -> DELIVERED -> VERIFIED
# IDs use the reserved DEMO band (DST-DEMO-0NN) so the live DST counter is
# never advanced. Stage actors respect the real authority split
# (approve = C1/C2, write = C2/C3/C5, deliver = C6/C7) so the detail view and
# the history read like a genuine chain of custody.
# `hours_ago` is the age of the order; combined with the per-priority SLA
# (CRITICAL 24h, HIGH 48h, NORMAL 96h, LOW 168h) it decides which rows show up
# as "Terlambat" in the monitoring summary.
# ---------------------------------------------------------------------------
DISTRIBUTION_ORDERS = [
    # seq, region, warehouse, sku, qty, priority, status, hours_ago, creator, pic, dest note
    ("001", "52", "WH-2026-001", "FKIT", 1200, "CRITICAL", "IN_TRANSIT", 30,
     "c3@warlog.go.id", "c6@warlog.go.id", "Posko pengungsian Sembalun, Lombok Timur"),
    ("002", "52", "WH-2026-005", "AIR", 2000, "CRITICAL", "DRAFT", 6,
     "c3@warlog.go.id", "c6@warlog.go.id", "Dapur umum Lombok Timur"),
    ("003", "32", "WH-2026-001", "TENDA", 500, "HIGH", "APPROVED", 60,
     "c3@warlog.go.id", "c7@warlog.go.id", "Hunian sementara Garut"),
    ("004", "32", "WH-2026-001", "TERPAL", 300, "NORMAL", "DISPATCHED", 20,
     "c5@warlog.go.id", "c7@warlog.go.id", "Titik distribusi Cisewu"),
    ("005", "35", "WH-2026-004", "SELIMUT", 800, "NORMAL", "DELIVERED", 50,
     "c3@warlog.go.id", "c6@warlog.go.id", "Balai Desa Pronojiwo"),
    ("006", "35", "WH-2026-004", "MSS", 1500, "HIGH", "VERIFIED", 120,
     "c3@warlog.go.id", "c6@warlog.go.id", "Posko induk Semeru"),
    ("007", "33", "WH-2026-003", "TERPAL", 250, "LOW", "DRAFT", 12,
     "c5@warlog.go.id", "c6@warlog.go.id", "Cadangan kesiapsiagaan Semarang"),
    ("008", "12", "WH-2026-007", "SELIMUT", 400, "NORMAL", "IN_TRANSIT", 40,
     "c3@warlog.go.id", "c6@warlog.go.id", "Gudang transit BPBD Sumatera Utara"),
    ("009", "91", "WH-2026-008", "MSS", 600, "HIGH", "DISPATCHED", 72,
     "c3@warlog.go.id", "c6@warlog.go.id", "Bandara Sentani — angkutan udara lanjutan"),
    ("010", "73", "WH-2026-006", "AIR", 900, "LOW", "APPROVED", 200,
     "c3@warlog.go.id", "c6@warlog.go.id", "Depo penyangga Makassar"),
    ("011", "51", "WH-2026-004", "FKIT", 350, "NORMAL", "DELIVERED", 90,
     "c3@warlog.go.id", "c6@warlog.go.id", "Posko Karangasem"),
    ("012", "31", "WH-2026-002", "TENDA", 200, "LOW", "VERIFIED", 180,
     "c3@warlog.go.id", "c6@warlog.go.id", "Gudang siaga Jakarta Utara"),
]

# who is allowed to perform each transition, mirrored from distribution_service
_STAGE_ACTOR = {
    "APPROVED": "c1@warlog.go.id",     # distribution.approve
    "DISPATCHED": "c2@warlog.go.id",   # distribution.write
    "IN_TRANSIT": "c2@warlog.go.id",   # distribution.write
    "DELIVERED": "c6@warlog.go.id",    # distribution.deliver
    "VERIFIED": "c1@warlog.go.id",     # distribution.approve
}

_STAGE_NOTE = {
    "APPROVED": "Disetujui pusat komando",
    "DISPATCHED": "Muatan keluar gudang, surat jalan diterbitkan",
    "IN_TRANSIT": "Konvoi bergerak menuju wilayah tujuan",
    "DELIVERED": "Tiba di titik tujuan, serah terima dilakukan",
    "VERIFIED": "Bukti serah terima diverifikasi",
}


async def _seed_distributions():
    """Reseed BL-09 demo distribution orders. Real orders (is_demo=False) created
    through the API are never touched."""
    from distribution_service import (
        STATUSES, STAGE_FIELDS, AUDIT_ACTION, SLA_HOURS, PRIORITY_LABEL)

    await db.distributions.delete_many({"is_demo": True})
    rmap = _region_map()
    wmap = {w["public_id"]: w for w in WAREHOUSES}
    imap = {i["sku"]: i for i in ITEMS}
    now = datetime.now(timezone.utc)
    rows = []

    for (seq, region, wh_id, sku, qty, priority, status, hours_ago,
         creator, pic, dest_note) in DISTRIBUTION_ORDERS:
        wh, item = wmap[wh_id], imap[sku]
        created = now - timedelta(hours=hours_ago)
        reached = STATUSES.index(status)          # 0 = DRAFT only
        # spread the stages that have already happened evenly over the order's age
        step = timedelta(hours=hours_ago / (reached + 1))

        doc = {
            "public_id": f"DST-DEMO-{seq}",
            "region_code": region, "dest_region": region,
            "dest_region_name": rmap.get(region, region), "dest_note": dest_note,
            "source_warehouse_id": wh_id, "source_warehouse_name": wh["name"],
            "source_region_code": wh["region_code"],
            "item_sku": sku, "item_name": item["name"], "item_uom": item["uom"],
            "qty": qty, "priority": priority, "status": status,
            "pic_email": pic, "pic_name": f"Petugas Distribusi ({pic.split('@')[0].upper()})",
            "created_by": creator,
            "created_at": created.isoformat(),
            "sla_hours": SLA_HOURS[priority],
            "due_at": (created + timedelta(hours=SLA_HOURS[priority])).isoformat(),
            "note": f"Distribusi {PRIORITY_LABEL[priority].lower()} "
                    f"{item['name']} ke {rmap.get(region, region)}",
        }
        for f in ("approved_by", "approved_at", "dispatched_by", "dispatched_at",
                  "in_transit_by", "in_transit_at", "delivered_by", "delivered_at",
                  "verified_by", "verified_at"):
            doc[f] = None

        history = [{"from": None, "to": "DRAFT", "by": creator,
                    "at": created.isoformat(), "note": "Draf distribusi dibuat",
                    "action": "distribution.create"}]
        prev, at = "DRAFT", created
        for idx in range(1, reached + 1):
            target = STATUSES[idx]
            at = at + step
            actor = _STAGE_ACTOR[target]
            by_field, at_field = STAGE_FIELDS[target]
            doc[by_field], doc[at_field] = actor, at.isoformat()
            history.append({"from": prev, "to": target, "by": actor,
                            "at": at.isoformat(), "note": _STAGE_NOTE[target],
                            "action": AUDIT_ACTION[target]})
            prev = target
        doc["history"] = history
        doc["updated_at"] = history[-1]["at"]
        rows.append(doc)

    await db.distributions.insert_many(_demo(rows))


async def seed_reference_data():
    await _reseed("regions", REGIONS)
    await _reseed("organizations", ORGS)
    await _reseed("warehouses", WAREHOUSES)
    await _reseed("items", ITEMS)
    await _reseed("stock_balances", _build_balances())
    await _reseed("equipment", EQUIPMENT)
    await _reseed("events", EVENTS)
    await _reseed("risks", RISKS)
    await _reseed("alerts", ALERTS)
    await _reseed("nlri", NLRI_DIMS)
    # workflow demo records (idempotent full reset of demo rows)
    await _seed_workflow()
    # BL-06 geotagged handover evidence for the national map
    await _seed_evidence_geotags()
    # BL-09 demo distribution orders (separate collection + lifecycle)
    await _seed_distributions()
    # clear demo transactions
    await db.stock_transactions.delete_many({"is_demo": True})


async def _seed_workflow():
    for c in ("demands", "allocations", "shipments"):
        await db[c].delete_many({"is_demo": True})

    def line(sku, name, qty, alloc=0, deliv=0):
        return {"item_sku": sku, "item_name": name, "qty_requested": qty,
                "qty_allocated": alloc, "qty_delivered": deliv}

    demands = [
        {"public_id": "DMD-2026-001", "event_id": "EVT-2026-002", "region_code": "52",
         "requester_org_id": "ORG-BPBD-32", "requester_email": "c7@warlog.go.id",
         "priority": "CRITICAL", "status": "SUBMITTED",
         "lines": [line("FKIT", "Family Kit", 2000), line("AIR", "Air Mineral", 3000)],
         "note": "Kebutuhan darurat pasca-gempa Lombok Timur",
         "history": [{"status": "SUBMITTED", "by": "c7@warlog.go.id", "at": NOW(), "note": "Pengajuan awal"}]},
        {"public_id": "DMD-2026-002", "event_id": "EVT-2026-001", "region_code": "32",
         "requester_org_id": "ORG-BPBD-32", "requester_email": "c7@warlog.go.id",
         "priority": "HIGH", "status": "VERIFIED",
         "lines": [line("TENDA", "Tenda Keluarga", 500), line("TERPAL", "Terpal", 300)],
         "note": "Kebutuhan hunian sementara Garut",
         "history": [{"status": "SUBMITTED", "by": "c7@warlog.go.id", "at": NOW()},
                     {"status": "VERIFIED", "by": "c3@warlog.go.id", "at": NOW()}]},
        {"public_id": "DMD-2026-003", "event_id": "EVT-2026-003", "region_code": "35",
         "requester_org_id": "ORG-BPBD-35", "requester_email": "c7@warlog.go.id",
         "priority": "NORMAL", "status": "APPROVED",
         "lines": [line("SELIMUT", "Selimut", 1000, alloc=1000)],
         "note": "Kebutuhan pemulihan Semeru",
         "history": [{"status": "SUBMITTED", "by": "c7@warlog.go.id", "at": NOW()},
                     {"status": "VERIFIED", "by": "c3@warlog.go.id", "at": NOW()},
                     {"status": "ALLOCATED", "by": "c3@warlog.go.id", "at": NOW()},
                     {"status": "APPROVED", "by": "arieftrisula@gmail.com", "at": NOW()}]},
    ]
    allocations = [
        {"public_id": "ALC-2026-001", "demand_id": "DMD-2026-003", "region_code": "35",
         "source_warehouse_id": "WH-2026-004", "source_warehouse_name": "Depo Regional Surabaya",
         "lines": [{"item_sku": "SELIMUT", "item_name": "Selimut", "qty": 1000}],
         "status": "APPROVED", "proposed_by": "c3@warlog.go.id", "decision_level": "L2",
         "ai_recommendation_id": None, "approved_by": "arieftrisula@gmail.com", "approved_at": NOW()},
    ]
    shipments = [
        {"public_id": "SHP-2026-001", "allocation_id": "ALC-2026-001", "demand_id": "DMD-2026-003",
         "from_warehouse_id": "WH-2026-004", "from_warehouse_name": "Depo Regional Surabaya",
         "dest_region": "35", "region_code": "35",
         "lines": [{"item_sku": "SELIMUT", "item_name": "Selimut", "qty": 1000}],
         "status": "PLANNED", "assigned_officer": "c6@warlog.go.id",
         "dispatched_at": None, "delivered_at": None, "confirmed_at": None,
         "received_by": None, "pod_note": None},
        {"public_id": "SHP-2026-002", "allocation_id": None, "demand_id": None,
         "from_warehouse_id": "WH-2026-001", "from_warehouse_name": "Gudang Utama Nasional Bekasi",
         "dest_region": "32", "region_code": "32",
         "lines": [{"item_sku": "TENDA", "item_name": "Tenda Keluarga", "qty": 200}],
         "status": "IN_TRANSIT", "assigned_officer": "c6@warlog.go.id",
         "dispatched_at": NOW(), "delivered_at": None, "confirmed_at": None,
         "received_by": None, "pod_note": None},
    ] + HANDOVER_SHIPMENTS
    for d in demands:
        d["created_at"] = NOW(); d["updated_at"] = NOW()
    for s in shipments:
        if not s["public_id"].startswith("SHP-DEMO-"):
            continue
        s.setdefault("dispatched_at", NOW())
        s.setdefault("delivered_at", NOW())
        s.setdefault("confirmed_at", NOW() if s["status"] == "CONFIRMED" else None)
    await db.demands.insert_many(_demo(demands))
    await db.allocations.insert_many(_demo(allocations))
    await db.shipments.insert_many(_demo(shipments))
    # reflect the approved allocation reservation on stock balance
    await db.stock_balances.update_one(
        {"warehouse_id": "WH-2026-004", "item_sku": "SELIMUT"},
        {"$set": {"qty_reserved": 1000}})
    # sync ID counters to the MAX existing suffix (demo + user rows) so generated
    # IDs never collide and counters never roll backward across restarts
    year = datetime.now(timezone.utc).year
    await _sync_counter("demands", "DMD", year)
    await _sync_counter("allocations", "ALC", year)
    await _sync_counter("shipments", "SHP", year)
    await _sync_counter("stock_transactions", "TX", year)
    await _sync_counter("distributions", "DST", year)


async def seed_users():
    admin_email = os.environ["ADMIN_EMAIL"].lower()
    admin_pw = os.environ["ADMIN_PASSWORD"]
    demo_pw = os.environ.get("DEMO_PASSWORD", "Warlog#2026")
    rmap = _region_map()

    def org_name(org_id):
        return next((o["name"] for o in ORGS if o["org_id"] == org_id), "BNPB Pusat")

    existing = await db.users.find_one({"email": admin_email})
    owner_doc = {
        "email": admin_email, "name": "Administrator WARLOG", "cluster": "C2",
        "org_id": "ORG-BNPB", "org_name": "BNPB Pusat",
        "geo_scope": ["*"], "geo_scope_label": "Nasional / Seluruh Indonesia",
        "is_superadmin": True, "is_demo": False, "status": "ACTIVE", "updated_at": NOW(),
    }
    if existing is None:
        await db.users.insert_one({**owner_doc, "password_hash": hash_password(admin_pw), "created_at": NOW()})
    else:
        update = {**owner_doc}
        if not verify_password(admin_pw, existing.get("password_hash", "")):
            update["password_hash"] = hash_password(admin_pw)
        await db.users.update_one({"email": admin_email}, {"$set": update})

    for code, c in CLUSTERS.items():
        email = f"{code.lower()}@warlog.go.id"
        org_id = c["org_default"]
        org = next((o for o in ORGS if o["org_id"] == org_id), ORGS[0])
        if org["type"] in ("BPBD_PROV", "WAREHOUSE"):
            geo = [org["region_code"]]
            geo_label = f"Provinsi {rmap.get(org['region_code'], org['region_code'])}"
        else:
            geo = ["*"]
            geo_label = "Nasional / Seluruh Indonesia"
        doc = {
            "email": email, "name": f"{c['name_id']} (DEMO)", "cluster": code,
            "org_id": org_id, "org_name": org_name(org_id),
            "geo_scope": geo, "geo_scope_label": geo_label,
            "is_superadmin": False, "is_demo": True, "status": "ACTIVE", "updated_at": NOW(),
        }
        found = await db.users.find_one({"email": email})
        if found is None:
            await db.users.insert_one({**doc, "password_hash": hash_password(demo_pw), "created_at": NOW()})
        else:
            upd = {**doc}
            if not verify_password(demo_pw, found.get("password_hash", "")):
                upd["password_hash"] = hash_password(demo_pw)
            await db.users.update_one({"email": email}, {"$set": upd})


async def _sync_counter(collection, prefix, year):
    """Set the counter to the max existing public_id suffix (never decreasing)."""
    prefix_str = f"{prefix}-{year}-"
    maxseq = 0
    async for d in db[collection].find({}, {"public_id": 1, "_id": 0}):
        pid = d.get("public_id", "")
        if pid.startswith(prefix_str):
            try:
                maxseq = max(maxseq, int(pid.rsplit("-", 1)[1]))
            except (ValueError, IndexError):
                pass
    await db.counters.update_one({"_id": f"{prefix}-{year}"},
                                 {"$max": {"seq": maxseq}}, upsert=True)


async def seed_all():
    await db.users.create_index("email", unique=True)
    for c in ("demands", "allocations", "shipments", "stock_transactions"):
        try:
            await db[c].create_index("public_id", unique=True)
        except Exception:
            pass  # pre-existing duplicates (legacy) — counter $max prevents new ones
    await seed_reference_data()
    await seed_users()
