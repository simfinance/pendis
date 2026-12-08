"""Response workflow service — the end-to-end disaster logistics lifecycle:
Demand -> Verification -> Allocation -> Approval -> Distribution/Shipment ->
Delivery -> Proof of Delivery -> Closure. Status is tracked on the Demand
(master) with a full history; stock is reserved on allocation approval and
consumed on dispatch. Every transition is audited."""
from datetime import datetime, timezone
from fastapi import HTTPException

from database import db, geo_predicate, next_public_id
from audit_service import audit
import logistics_service as stock

NOW = lambda: datetime.now(timezone.utc).isoformat()

# Demand status machine
DEMAND_FLOW = {
    "SUBMITTED": ["VERIFIED", "REJECTED"],
    "VERIFIED": ["ALLOCATED", "REJECTED"],
    "ALLOCATED": ["APPROVED", "VERIFIED"],
    "APPROVED": ["IN_DISTRIBUTION"],
    "IN_DISTRIBUTION": ["DELIVERED"],
    "DELIVERED": ["CONFIRMED"],
    "CONFIRMED": ["CLOSED"],
}


def _hist(status, principal, note=None):
    return {"status": status, "by": principal["email"], "at": NOW(), "note": note}


async def _get_demand(principal, demand_id, geo=True):
    q = {"public_id": demand_id}
    if geo:
        q.update(geo_predicate(principal))
    d = await db.demands.find_one(q, {"_id": 0})
    if not d:
        raise HTTPException(status_code=404, detail="Kebutuhan tidak ditemukan pada cakupan Anda")
    return d


async def _set_demand_status(demand_id, status, principal, note=None):
    await db.demands.update_one(
        {"public_id": demand_id},
        {"$set": {"status": status, "updated_at": NOW()},
         "$push": {"history": _hist(status, principal, note)}})


# ---------- Demand ----------
async def create_demand(principal, body):
    region = body.region_code
    scope = principal.get("geo_scope", [])
    if "*" not in scope and region not in scope:
        raise HTTPException(status_code=403, detail="Wilayah di luar cakupan Anda")
    if not body.lines:
        raise HTTPException(status_code=400, detail="Minimal satu komoditas dibutuhkan")
    pid = await next_public_id("DMD")
    doc = {
        "public_id": pid, "event_id": body.event_id, "region_code": region,
        "requester_org_id": principal.get("org_id"), "requester_email": principal["email"],
        "priority": body.priority, "status": "SUBMITTED",
        "lines": [{"item_sku": l.item_sku, "item_name": l.item_name,
                   "qty_requested": l.qty_requested, "qty_allocated": 0, "qty_delivered": 0}
                  for l in body.lines],
        "note": body.note, "history": [_hist("SUBMITTED", principal, body.note)],
        "created_at": NOW(), "updated_at": NOW(), "is_demo": False,
    }
    await db.demands.insert_one(dict(doc))
    await audit(principal, "demand.create", "demand", pid, {"priority": body.priority})
    doc.pop("_id", None)
    return doc


async def verify_demand(principal, demand_id):
    d = await _get_demand(principal, demand_id)
    if d["status"] != "SUBMITTED":
        raise HTTPException(status_code=400, detail=f"Kebutuhan tidak dalam status SUBMITTED (saat ini {d['status']})")
    await _set_demand_status(demand_id, "VERIFIED", principal, "Verifikasi kebutuhan")
    await audit(principal, "demand.verify", "demand", demand_id)
    return await _get_demand(principal, demand_id)


async def reject_demand(principal, demand_id, note=None):
    d = await _get_demand(principal, demand_id)
    if d["status"] in ("CLOSED", "CONFIRMED", "DELIVERED"):
        raise HTTPException(status_code=400, detail="Kebutuhan tidak dapat ditolak pada tahap ini")
    await _set_demand_status(demand_id, "REJECTED", principal, note or "Ditolak")
    await audit(principal, "demand.reject", "demand", demand_id)
    return await _get_demand(principal, demand_id)


async def close_demand(principal, demand_id):
    d = await _get_demand(principal, demand_id)
    if d["status"] != "CONFIRMED":
        raise HTTPException(status_code=400, detail="Hanya kebutuhan berstatus CONFIRMED yang dapat ditutup")
    await _set_demand_status(demand_id, "CLOSED", principal, "Penutupan")
    await audit(principal, "demand.close", "demand", demand_id)
    return await _get_demand(principal, demand_id)


# ---------- Allocation ----------
async def create_allocation(principal, body):
    d = await _get_demand(principal, body.demand_id)
    if d["status"] != "VERIFIED":
        raise HTTPException(status_code=400, detail="Kebutuhan harus berstatus VERIFIED untuk dialokasikan")
    wh = await db.warehouses.find_one({"public_id": body.source_warehouse_id}, {"_id": 0})
    if not wh:
        raise HTTPException(status_code=404, detail="Gudang sumber tidak ditemukan")
    if not body.lines:
        raise HTTPException(status_code=400, detail="Minimal satu baris alokasi")
    # Optional link to an AI recommendation (governance trail, foundation §11).
    rec_id = getattr(body, "recommendation_id", None)
    if rec_id:
        rq = {"public_id": rec_id}
        rq.update(geo_predicate(principal))
        rec = await db.ai_recommendations.find_one(rq, {"_id": 0})
        if not rec:
            raise HTTPException(status_code=404, detail="Rekomendasi AI tidak ditemukan pada cakupan Anda")
        if rec.get("demand_id") != body.demand_id:
            raise HTTPException(status_code=400, detail="Rekomendasi AI tidak terkait dengan kebutuhan ini")
    pid = await next_public_id("ALC")
    doc = {
        "public_id": pid, "demand_id": body.demand_id, "region_code": d["region_code"],
        "source_warehouse_id": body.source_warehouse_id, "source_warehouse_name": wh["name"],
        "lines": [{"item_sku": l.item_sku, "item_name": l.item_name, "qty": l.qty} for l in body.lines],
        "status": "PROPOSED", "proposed_by": principal["email"], "decision_level": principal["decision_level"],
        "ai_recommendation_id": rec_id or None, "approved_by": None, "approved_at": None,
        "created_at": NOW(), "updated_at": NOW(), "is_demo": False,
    }
    await db.allocations.insert_one(dict(doc))
    await _set_demand_status(body.demand_id, "ALLOCATED", principal, f"Alokasi {pid} diusulkan")
    await audit(principal, "allocation.create", "allocation", pid,
                {"demand": body.demand_id, "ai_recommendation_id": rec_id or None})
    doc.pop("_id", None)
    return doc


async def approve_allocation(principal, allocation_id):
    a = await db.allocations.find_one({"public_id": allocation_id}, {"_id": 0})
    if not a:
        raise HTTPException(status_code=404, detail="Alokasi tidak ditemukan")
    if a["status"] != "PROPOSED":
        raise HTTPException(status_code=400, detail="Alokasi bukan berstatus PROPOSED")
    # GOVERNANCE GATE (foundation §11): an allocation created from an AI
    # recommendation may only be approved after a human has VALIDATED that
    # recommendation. AI never decides.
    rec_id = a.get("ai_recommendation_id")
    if rec_id:
        rec = await db.ai_recommendations.find_one({"public_id": rec_id}, {"_id": 0})
        if not rec or rec["status"] == "PENDING":
            raise HTTPException(status_code=400,
                detail="Rekomendasi AI terkait belum divalidasi manusia berwenang — validasi dahulu di Intelijen Logistik")
        if rec["status"] == "REJECTED":
            raise HTTPException(status_code=400,
                detail="Rekomendasi AI terkait telah DITOLAK — alokasi berbasis rekomendasi ini tidak dapat disetujui")
    # AUTHORIZED HUMAN DECISION — reserve stock atomically for each line
    for ln in a["lines"]:
        await stock.reserve(principal, a["source_warehouse_id"], ln["item_sku"], ln["qty"],
                            "allocation", allocation_id)
    await db.allocations.update_one({"public_id": allocation_id},
        {"$set": {"status": "APPROVED", "approved_by": principal["email"],
                  "approved_at": NOW(), "updated_at": NOW()}})
    # reflect allocated qty on demand lines
    d = await db.demands.find_one({"public_id": a["demand_id"]}, {"_id": 0})
    if d:
        lines = d["lines"]
        for ln in a["lines"]:
            for dl in lines:
                if dl["item_sku"] == ln["item_sku"]:
                    dl["qty_allocated"] = dl.get("qty_allocated", 0) + ln["qty"]
        await db.demands.update_one({"public_id": a["demand_id"]}, {"$set": {"lines": lines}})
    await _set_demand_status(a["demand_id"], "APPROVED", principal, f"Alokasi {allocation_id} disetujui")
    await audit(principal, "allocation.approve", "allocation", allocation_id,
                {"demand": a["demand_id"], "ai_recommendation_id": rec_id or None})
    return await db.allocations.find_one({"public_id": allocation_id}, {"_id": 0})


# ---------- Shipment / Distribution ----------
async def create_shipment(principal, allocation_id):
    a = await db.allocations.find_one({"public_id": allocation_id}, {"_id": 0})
    if not a:
        raise HTTPException(status_code=404, detail="Alokasi tidak ditemukan")
    if a["status"] != "APPROVED":
        raise HTTPException(status_code=400, detail="Alokasi harus disetujui sebelum pengiriman")
    d = await db.demands.find_one({"public_id": a["demand_id"]}, {"_id": 0})
    pid = await next_public_id("SHP")
    doc = {
        "public_id": pid, "allocation_id": allocation_id, "demand_id": a["demand_id"],
        "from_warehouse_id": a["source_warehouse_id"], "from_warehouse_name": a["source_warehouse_name"],
        "dest_region": d["region_code"], "region_code": d["region_code"],
        "lines": a["lines"], "status": "PLANNED",
        "assigned_officer": principal["email"],
        "dispatched_at": None, "delivered_at": None, "confirmed_at": None,
        "received_by": None, "pod_note": None,
        "created_at": NOW(), "updated_at": NOW(), "is_demo": False,
    }
    await db.shipments.insert_one(dict(doc))
    await _set_demand_status(a["demand_id"], "IN_DISTRIBUTION", principal, f"Pengiriman {pid} dibuat")
    await audit(principal, "shipment.create", "shipment", pid, {"allocation": allocation_id})
    doc.pop("_id", None)
    return doc


async def _get_shipment(principal, shipment_id, geo=True):
    q = {"public_id": shipment_id}
    if geo:
        q.update(geo_predicate(principal))
    s = await db.shipments.find_one(q, {"_id": 0})
    if not s:
        raise HTTPException(status_code=404, detail="Pengiriman tidak ditemukan pada cakupan Anda")
    return s


async def dispatch_shipment(principal, shipment_id):
    s = await _get_shipment(principal, shipment_id)
    if s["status"] != "PLANNED":
        raise HTTPException(status_code=400, detail="Pengiriman bukan berstatus PLANNED")
    for ln in s["lines"]:
        await stock.ship_out(principal, s["from_warehouse_id"], ln["item_sku"], ln["qty"],
                             "shipment", shipment_id)
    await db.shipments.update_one({"public_id": shipment_id},
        {"$set": {"status": "IN_TRANSIT", "dispatched_at": NOW(), "updated_at": NOW()}})
    await audit(principal, "shipment.dispatch", "shipment", shipment_id)
    return await _get_shipment(principal, shipment_id)


async def deliver_shipment(principal, shipment_id):
    s = await _get_shipment(principal, shipment_id)
    if s["status"] != "IN_TRANSIT":
        raise HTTPException(status_code=400, detail="Pengiriman bukan berstatus IN_TRANSIT")
    await db.shipments.update_one({"public_id": shipment_id},
        {"$set": {"status": "DELIVERED", "delivered_at": NOW(), "updated_at": NOW()}})
    await _set_demand_status(s["demand_id"], "DELIVERED", principal, f"Pengiriman {shipment_id} tiba")
    await audit(principal, "shipment.deliver", "shipment", shipment_id)
    return await _get_shipment(principal, shipment_id)


async def confirm_pod(principal, shipment_id, received_by, note=None):
    s = await _get_shipment(principal, shipment_id)
    if s["status"] != "DELIVERED":
        raise HTTPException(status_code=400, detail="Bukti terima hanya untuk pengiriman DELIVERED")
    await db.shipments.update_one({"public_id": shipment_id},
        {"$set": {"status": "CONFIRMED", "confirmed_at": NOW(),
                  "received_by": received_by, "pod_note": note, "updated_at": NOW()}})
    # mark delivered qty on demand
    d = await db.demands.find_one({"public_id": s["demand_id"]}, {"_id": 0})
    if d:
        lines = d["lines"]
        for ln in s["lines"]:
            for dl in lines:
                if dl["item_sku"] == ln["item_sku"]:
                    dl["qty_delivered"] = dl.get("qty_delivered", 0) + ln["qty"]
        await db.demands.update_one({"public_id": s["demand_id"]}, {"$set": {"lines": lines}})
    await _set_demand_status(s["demand_id"], "CONFIRMED", principal, "Bukti terima dikonfirmasi")
    await audit(principal, "shipment.pod", "shipment", shipment_id, {"received_by": received_by})
    return await _get_shipment(principal, shipment_id)
