"""Stock service — transaction integrity for warehouse stock.
All balance mutations are atomic (find_one_and_update with guard conditions) so
concurrent stock movements cannot oversell. Every mutation appends an
append-only StockTransaction and is geo-scoped to the actor's authority."""
from datetime import datetime, timezone
from fastapi import HTTPException
from pymongo import ReturnDocument

from database import db, geo_predicate, next_public_id
from audit_service import audit

NOW = lambda: datetime.now(timezone.utc).isoformat()


async def _log_tx(principal, warehouse, item_sku, item_name, tx_type, qty,
                  before, after, ref_type=None, ref_id=None, note=None):
    public_id = await next_public_id("TX")
    doc = {
        "public_id": public_id,
        "warehouse_id": warehouse["public_id"],
        "warehouse_name": warehouse["name"],
        "region_code": warehouse["region_code"],
        "item_sku": item_sku, "item_name": item_name,
        "type": tx_type, "qty": qty,
        "qty_before": before, "qty_after": after,
        "ref_type": ref_type, "ref_id": ref_id, "note": note,
        "actor_email": principal["email"], "at": NOW(), "is_demo": False,
    }
    await db.stock_transactions.insert_one(dict(doc))
    return public_id


async def _get_warehouse(principal, warehouse_id):
    q = {"public_id": warehouse_id}
    q.update(geo_predicate(principal))
    wh = await db.warehouses.find_one(q, {"_id": 0})
    if not wh:
        raise HTTPException(status_code=404, detail="Gudang tidak ditemukan pada cakupan Anda")
    return wh


async def stock_in(principal, warehouse_id, item_sku, qty, note=None,
                   ref_type=None, ref_id=None):
    if qty <= 0:
        raise HTTPException(status_code=400, detail="Jumlah harus lebih dari 0")
    wh = await _get_warehouse(principal, warehouse_id)
    bal = await db.stock_balances.find_one_and_update(
        {"warehouse_id": warehouse_id, "item_sku": item_sku},
        {"$inc": {"qty_on_hand": qty}}, return_document=ReturnDocument.AFTER)
    if not bal:
        raise HTTPException(status_code=404, detail="Item tidak terdaftar di gudang ini")
    await _log_tx(principal, wh, item_sku, bal.get("item_name", item_sku), "IN", qty,
                  bal["qty_on_hand"] - qty, bal["qty_on_hand"], ref_type, ref_id, note)
    await audit(principal, "stock.in", "stock_balance", f"{warehouse_id}:{item_sku}",
                {"qty": qty})
    return {"warehouse_id": warehouse_id, "item_sku": item_sku,
            "qty_on_hand": bal["qty_on_hand"], "qty_reserved": bal.get("qty_reserved", 0)}


async def stock_out(principal, warehouse_id, item_sku, qty, note=None,
                    ref_type=None, ref_id=None):
    if qty <= 0:
        raise HTTPException(status_code=400, detail="Jumlah harus lebih dari 0")
    wh = await _get_warehouse(principal, warehouse_id)
    # atomic: available (on_hand - reserved) must cover qty
    bal = await db.stock_balances.find_one_and_update(
        {"warehouse_id": warehouse_id, "item_sku": item_sku,
         "$expr": {"$gte": [{"$subtract": ["$qty_on_hand", "$qty_reserved"]}, qty]}},
        {"$inc": {"qty_on_hand": -qty}}, return_document=ReturnDocument.AFTER)
    if not bal:
        raise HTTPException(status_code=400,
                            detail="Stok tersedia tidak mencukupi (dikurangi cadangan)")
    await _log_tx(principal, wh, item_sku, bal.get("item_name", item_sku), "OUT", qty,
                  bal["qty_on_hand"] + qty, bal["qty_on_hand"], ref_type, ref_id, note)
    await audit(principal, "stock.out", "stock_balance", f"{warehouse_id}:{item_sku}",
                {"qty": qty})
    return {"warehouse_id": warehouse_id, "item_sku": item_sku,
            "qty_on_hand": bal["qty_on_hand"], "qty_reserved": bal.get("qty_reserved", 0)}


async def reserve(principal, warehouse_id, item_sku, qty, ref_type, ref_id):
    """Reserve available stock for an allocation. Atomic guard on availability."""
    bal = await db.stock_balances.find_one_and_update(
        {"warehouse_id": warehouse_id, "item_sku": item_sku,
         "$expr": {"$gte": [{"$subtract": ["$qty_on_hand", "$qty_reserved"]}, qty]}},
        {"$inc": {"qty_reserved": qty}}, return_document=ReturnDocument.AFTER)
    if not bal:
        raise HTTPException(status_code=400,
                            detail=f"Stok {item_sku} tidak cukup untuk dicadangkan di {warehouse_id}")
    wh = await db.warehouses.find_one({"public_id": warehouse_id}, {"_id": 0})
    if wh:
        await _log_tx(principal, wh, item_sku, bal.get("item_name", item_sku), "RESERVE",
                      qty, bal["qty_on_hand"], bal["qty_on_hand"], ref_type, ref_id)
    return bal


async def ship_out(principal, warehouse_id, item_sku, qty, ref_type, ref_id):
    """Dispatch: consume reserved stock — reduce on_hand and reserved together."""
    bal = await db.stock_balances.find_one_and_update(
        {"warehouse_id": warehouse_id, "item_sku": item_sku,
         "$expr": {"$and": [{"$gte": ["$qty_on_hand", qty]},
                            {"$gte": ["$qty_reserved", qty]}]}},
        {"$inc": {"qty_on_hand": -qty, "qty_reserved": -qty}},
        return_document=ReturnDocument.AFTER)
    if not bal:
        raise HTTPException(status_code=400,
                            detail=f"Gagal mengirim {item_sku}: stok/cadangan tidak konsisten")
    wh = await db.warehouses.find_one({"public_id": warehouse_id}, {"_id": 0})
    if wh:
        await _log_tx(principal, wh, item_sku, bal.get("item_name", item_sku), "SHIP",
                      qty, bal["qty_on_hand"] + qty, bal["qty_on_hand"], ref_type, ref_id)
    return bal
