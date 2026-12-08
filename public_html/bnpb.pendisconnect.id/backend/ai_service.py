"""AI Allocation Assist — DECISION SUPPORT ONLY.
Recommends the best source warehouse for a demand from live stock, proximity,
and warehouse readiness. Never commits: it stores a PENDING recommendation and
returns it; a human must create + approve the allocation (allocation.approve).
This enforces: AI RECOMMENDATION -> HUMAN VALIDATION -> AUTHORIZED DECISION."""
import math
from datetime import datetime, timezone
from fastapi import HTTPException

from database import db, geo_predicate, next_public_id

NOW = lambda: datetime.now(timezone.utc).isoformat()


def _haversine(a_lat, a_lng, b_lat, b_lng):
    R = 6371.0
    dlat = math.radians(b_lat - a_lat)
    dlng = math.radians(b_lng - a_lng)
    x = math.sin(dlat / 2) ** 2 + math.cos(math.radians(a_lat)) * math.cos(math.radians(b_lat)) * math.sin(dlng / 2) ** 2
    return 2 * R * math.asin(math.sqrt(x))


async def suggest_source_warehouse(principal, demand_id):
    q = {"public_id": demand_id}
    q.update(geo_predicate(principal))
    demand = await db.demands.find_one(q, {"_id": 0})
    if not demand:
        raise HTTPException(status_code=404, detail="Kebutuhan tidak ditemukan pada cakupan Anda")

    regions = {r["code"]: r for r in await db.regions.find({"is_demo": True}, {"_id": 0}).to_list(100)}
    dest = regions.get(demand["region_code"])
    wh_q = geo_predicate(principal)
    warehouses = await db.warehouses.find({**wh_q}, {"_id": 0}).to_list(200)

    lines = demand.get("lines", [])
    candidates = []
    for wh in warehouses:
        # coverage across all demand lines
        cov = []
        per_line = []
        for ln in lines:
            bal = await db.stock_balances.find_one(
                {"warehouse_id": wh["public_id"], "item_sku": ln["item_sku"]}, {"_id": 0})
            avail = (bal["qty_on_hand"] - bal.get("qty_reserved", 0)) if bal else 0
            need = ln.get("qty_requested", 0) or 1
            ratio = min(avail / need, 1)
            cov.append(ratio)
            per_line.append({"item_sku": ln["item_sku"], "item_name": ln["item_name"],
                             "needed": ln.get("qty_requested", 0), "available": avail,
                             "coverage_pct": round(ratio * 100)})
        coverage = sum(cov) / len(cov) if cov else 0
        # proximity (0..1), 0 at >=3000km
        if dest and wh.get("lat") is not None:
            dist = _haversine(wh["lat"], wh["lng"], dest["lat"], dest["lng"])
            proximity = max(0.0, 1 - dist / 3000.0)
        else:
            dist, proximity = None, 0.5
        readiness = wh.get("readiness", 0) / 100.0
        score = 0.6 * coverage + 0.25 * proximity + 0.15 * readiness
        candidates.append({
            "warehouse_id": wh["public_id"], "warehouse_name": wh["name"],
            "region_code": wh["region_code"], "distance_km": round(dist) if dist is not None else None,
            "coverage_pct": round(coverage * 100), "readiness": wh.get("readiness", 0),
            "score": round(score * 100), "per_line": per_line,
        })

    if not candidates:
        raise HTTPException(status_code=400, detail="Tidak ada gudang pada cakupan Anda")
    candidates.sort(key=lambda c: c["score"], reverse=True)
    best = candidates[0]

    rationale = (
        f"{best['warehouse_name']} direkomendasikan: cakupan stok {best['coverage_pct']}%, "
        f"kesiapan {best['readiness']}%"
        + (f", jarak ~{best['distance_km']} km ke wilayah tujuan" if best['distance_km'] is not None else "")
        + ". Rekomendasi ini wajib divalidasi & disetujui oleh pejabat berwenang."
    )

    pid = await next_public_id("AIR")
    rec = {
        "public_id": pid, "type": "ALLOCATION", "demand_id": demand_id,
        "region_code": demand["region_code"],
        "recommended_warehouse_id": best["warehouse_id"],
        "recommended_warehouse_name": best["warehouse_name"],
        "confidence": best["score"], "rationale": rationale,
        "input_snapshot": {"candidates": candidates[:5], "demand_lines": lines},
        "status": "PENDING", "created_by": principal["email"], "created_at": NOW(),
        "validated_by": None, "is_demo": False,
    }
    await db.ai_recommendations.insert_one(dict(rec))
    rec.pop("_id", None)
    return {"recommendation_id": pid, "demand_id": demand_id, "best": best,
            "confidence": best["score"], "rationale": rationale,
            "candidates": candidates[:5],
            "governance": "AI decision-support only — human validation & authorized approval required."}


# ---------- governance: human validation lifecycle ----------
# Mandatory chain (foundation §11): AI RECOMMENDATION -> HUMAN VALIDATION ->
# AUTHORIZED DECISION -> ACTION. A recommendation is INERT until a human with
# ai.validate records a validation; allocations linked to a recommendation can
# only be APPROVED once the recommendation is VALIDATED.
VALID_DECISIONS = {"ACCEPT", "MODIFY", "REJECT"}


async def list_recommendations(principal):
    q = geo_predicate(principal)
    rows = await db.ai_recommendations.find(q, {"_id": 0}).sort("created_at", -1).to_list(200)
    return {"items": rows, "count": len(rows)}


async def validate_recommendation(principal, rec_id, decision, rationale):
    decision = (decision or "").upper().strip()
    if decision not in VALID_DECISIONS:
        raise HTTPException(status_code=400, detail="Keputusan harus ACCEPT, MODIFY, atau REJECT")
    if not rationale or len(rationale.strip()) < 5:
        raise HTTPException(status_code=400, detail="Rationale wajib diisi (min. 5 karakter) — setiap validasi harus dapat diaudit")

    q = {"public_id": rec_id}
    q.update(geo_predicate(principal))
    rec = await db.ai_recommendations.find_one(q, {"_id": 0})
    if not rec:
        raise HTTPException(status_code=404, detail="Rekomendasi tidak ditemukan pada cakupan Anda")
    if rec["status"] != "PENDING":
        raise HTTPException(status_code=400,
            detail=f"Rekomendasi sudah diputuskan (status {rec['status']}) — keputusan validasi bersifat final")

    new_status = "REJECTED" if decision == "REJECT" else "VALIDATED"
    await db.ai_recommendations.update_one({"public_id": rec_id}, {"$set": {
        "status": new_status, "validation_decision": decision,
        "validation_note": rationale.strip(),
        "validated_by": principal["email"], "validated_at": NOW(),
    }})
    return await db.ai_recommendations.find_one({"public_id": rec_id}, {"_id": 0})
