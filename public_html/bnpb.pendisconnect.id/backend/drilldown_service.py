"""Affected-region logistics drilldown — answers the one question a commander
asks the moment a disaster row appears on the dashboard: *"what is the logistics
condition of that region right now?"*

It deliberately does NOT invent a new data source. Every number is read from the
same collections the operational screens use, through the geo-scoped repository,
so the drilldown can never reveal a region or a row the caller is not entitled
to see:

- the event itself is fetched through `repo.find_one` => an out-of-scope event
  is a 404 for that user, not a leak;
- each block is additionally gated by the permission that already guards its own
  screen (warehouse.view, inventory.view, demand.view, allocation.view,
  distribution.view, intelligence.view, equipment.view), and any block the
  caller may not see is reported in `restricted` instead of being silently
  emptied — an operator must be able to tell "zero" apart from "not allowed".

The readiness verdict is EXPLAINABLE on purpose: `condition.components` returns
every input and its weight, so leadership can challenge the number instead of
trusting a black box.
"""
from datetime import datetime, timezone

from fastapi import HTTPException

import distribution_service
import region_service
from database import db, repo

NOW = lambda: datetime.now(timezone.utc).isoformat()

OPEN_DEMAND_STATUSES = ("SUBMITTED", "VERIFIED", "ALLOCATED", "PARTIAL")
PENDING_ALLOCATION_STATUSES = ("PROPOSED", "PENDING", "DRAFT")
ACTIVE_SHIPMENT_STATUSES = ("PLANNED", "CONFIRMED", "DISPATCHED", "IN_TRANSIT")

SECTION_PERM = {
    "warehouses": "warehouse.view",
    "stock": "inventory.view",
    "demands": "demand.view",
    "allocations": "allocation.view",
    "shipments": "distribution.view",
    "distribution_orders": "distribution.view",
    "alerts": "intelligence.view",
    "equipment": "equipment.view",
}


def _pct(part, whole):
    return round(part / whole * 100) if whole else 0


def _requested(demand):
    return sum(l.get("qty_requested", 0) for l in demand.get("lines", []))


def _lines_label(doc):
    return ", ".join(
        f"{l.get('item_name') or l.get('item_sku')} {l.get('qty') or l.get('qty_requested') or 0}"
        for l in doc.get("lines", [])) or "—"


# ------------------------------------------------------------------ sections
async def _warehouses(principal, code):
    rows = await repo.find("warehouses", principal, {"region_code": code})
    items = [{
        "warehouse_id": w["public_id"], "name": w["name"],
        "readiness": w.get("readiness", 0), "status": w.get("status"),
        "capacity_pallet": w.get("capacity_pallet"),
    } for w in sorted(rows, key=lambda x: x.get("readiness", 0))]
    readiness = [i["readiness"] for i in items]
    return {
        "items": items,
        "count": len(items),
        "avg_readiness": round(sum(readiness) / len(readiness)) if readiness else 0,
        "below_standard": len([i for i in items if i["readiness"] < 75]),
    }


async def _stock(principal, code):
    rows = await repo.find("stock_balances", principal, {"region_code": code})
    items = []
    on_hand_total = standard_total = covered = 0
    for b in sorted(rows, key=lambda x: x.get("item_name") or ""):
        std = b.get("standard") or 0
        qty = b.get("qty_on_hand") or 0
        on_hand_total += qty
        standard_total += std
        covered += min(qty, std)
        items.append({
            "item_sku": b.get("item_sku"), "item_name": b.get("item_name"),
            "warehouse_name": b.get("warehouse_name"),
            "qty_on_hand": qty, "qty_reserved": b.get("qty_reserved", 0),
            "standard": std,
            "fulfillment_pct": _pct(min(qty, std), std),
            "shortage": max(std - qty, 0),
            "is_critical": bool(std and qty < std * 0.4),
        })
    critical = [i for i in items if i["is_critical"]]
    return {
        "items": items, "count": len(items),
        "coverage_pct": _pct(covered, standard_total),
        "qty_on_hand": on_hand_total, "standard": standard_total,
        "critical_items": critical[:8], "critical_count": len(critical),
    }


async def _demands(principal, code):
    rows = await repo.find("demands", principal, {"region_code": code},
                           sort=[("created_at", -1)])
    open_rows = [d for d in rows if d.get("status") in OPEN_DEMAND_STATUSES]
    by_status = {}
    for d in rows:
        by_status[d.get("status")] = by_status.get(d.get("status"), 0) + 1
    return {
        "items": [{
            "demand_id": d["public_id"], "status": d.get("status"),
            "priority": d.get("priority"), "requester": d.get("requester_email"),
            "qty_requested": _requested(d), "lines_label": _lines_label(d),
            "created_at": d.get("created_at"), "note": d.get("note"),
        } for d in open_rows[:8]],
        "open_count": len(open_rows), "total": len(rows), "by_status": by_status,
    }


async def _allocations(principal, code):
    rows = await repo.find("allocations", principal, {"region_code": code},
                           sort=[("created_at", -1)])
    pending = [a for a in rows if a.get("status") in PENDING_ALLOCATION_STATUSES]
    return {
        "items": [{
            "allocation_id": a["public_id"], "status": a.get("status"),
            "source_warehouse": a.get("source_warehouse_name"),
            "lines_label": _lines_label(a), "created_at": a.get("created_at"),
        } for a in rows[:8]],
        "pending_approval": len(pending), "total": len(rows),
    }


async def _shipments(principal, code):
    rows = await repo.find("shipments", principal, {"region_code": code},
                           sort=[("created_at", -1)])
    active = [s for s in rows if s.get("status") in ACTIVE_SHIPMENT_STATUSES]
    return {
        "items": [{
            "shipment_id": s["public_id"], "status": s.get("status"),
            "from_warehouse": s.get("from_warehouse_name"),
            "lines_label": _lines_label(s),
            "dispatched_at": s.get("dispatched_at"),
            "delivered_at": s.get("delivered_at"),
        } for s in active[:8]],
        "active_count": len(active), "total": len(rows),
        "delivered": len([s for s in rows if s.get("status") == "DELIVERED"]),
    }


async def _distribution_orders(principal, code):
    """BL-09 command orders — reuses the monitoring service so SLA/critical
    flags are computed exactly as on /manajemen-distribusi."""
    data = await distribution_service.list_distributions(principal, region=code)
    fs = data["filtered_summary"]
    items = [{
        "distribution_id": p["distribution_id"], "status": p["status"],
        "status_label": p["status_label"], "priority": p["priority"],
        "priority_label": p["priority_label"],
        "commodity": f"{p['commodity'].get('item_name')} · {p['qty']} "
                     f"{p['commodity'].get('uom') or ''}".strip(),
        "source_warehouse": p["source"].get("warehouse_name"),
        "destination_note": p["destination"].get("note"),
        "is_delayed": p["is_delayed"], "is_critical": p["is_critical"],
        "delay_hours": round(p["delay_hours"], 1) if p["is_delayed"] else 0,
        "created_at": p["created_at"],
    } for p in data["items"][:8]]
    return {
        # `count` is the region-filtered figure; `total` from the service is the
        # caller's whole scope, which would be misleading inside a region panel
        "items": items, "total": data["count"], "total_in_scope": data["total"],
        "summary": fs,
        "delayed": fs["delayed"], "critical": fs["critical"],
        "in_flight": fs["approved"] + fs["dispatched"] + fs["in_transit"],
    }


async def _alerts(principal, code):
    rows = await repo.find("alerts", principal, {"region_code": code})
    open_rows = [a for a in rows if a.get("status") == "OPEN"]
    return {
        "items": [{
            # rule-generated alerts (BL-03) carry rule_key instead of public_id
            "alert_id": a.get("public_id") or a.get("rule_key") or a.get("rule_code") or "—",
            "severity": a.get("severity"), "message": a.get("message"),
            "status": a.get("status"), "source": a.get("source") or "SEED",
        } for a in open_rows[:8]],
        "open_count": len(open_rows), "total": len(rows),
        "critical_open": len([a for a in open_rows if a.get("severity") == "CRITICAL"]),
    }


async def _equipment(principal, code):
    rows = await repo.find("equipment", principal, {"region_code": code})
    by_condition = {}
    for e in rows:
        by_condition[e.get("condition")] = by_condition.get(e.get("condition"), 0) + 1
    return {
        "total": len(rows), "by_condition": by_condition,
        "ready": by_condition.get("READY", 0),
        "not_ready": len(rows) - by_condition.get("READY", 0),
    }


async def _evidence(code):
    """Proof-of-delivery COUNT only — never coordinates, so this stays safe for
    every cluster (BL-06 keeps owning coordinate redaction)."""
    total = await db.documents.count_documents(
        {"region_code": code, "linked_entity": "shipment"})
    return {"count": total}


# ------------------------------------------------------------------ verdict
def _condition(stock, warehouses, orders, alerts):
    """Explainable readiness verdict: every input and weight is returned."""
    components = []
    total_weight = 0
    score = 0.0

    if stock is not None:
        components.append({"key": "stock_coverage", "label": "Ketersediaan stok vs standar",
                           "value": stock["coverage_pct"], "weight": 40})
        score += stock["coverage_pct"] * 40
        total_weight += 40
    if warehouses is not None:
        components.append({"key": "warehouse_readiness", "label": "Kesiapan gudang",
                           "value": warehouses["avg_readiness"], "weight": 30})
        score += warehouses["avg_readiness"] * 30
        total_weight += 30
    if orders is not None:
        total = orders["summary"]["total"]
        health = 100 - _pct(orders["delayed"], total) if total else 100
        components.append({"key": "distribution_health", "label": "Ketepatan waktu distribusi",
                           "value": health, "weight": 30})
        score += health * 30
        total_weight += 30

    base = round(score / total_weight) if total_weight else 0
    penalty = 0
    if alerts is not None and alerts["critical_open"]:
        penalty = min(alerts["critical_open"] * 5, 15)
    final = max(0, min(100, base - penalty))

    if not components:
        # every input is outside this caller's permissions — do NOT imply "0 = bad"
        return {
            "score": None, "label": "TIDAK TERSEDIA", "tone": "MUTED",
            "base_score": None, "critical_alert_penalty": 0, "components": [],
            "note": "Komponen penilaian berada di luar hak akses Anda.",
        }

    if final >= 75:
        label, tone = "SIAP", "GOOD"
    elif final >= 50:
        label, tone = "TERBATAS", "WARN"
    else:
        label, tone = "KRITIS", "CRITICAL"

    return {
        "score": final, "label": label, "tone": tone,
        "base_score": base, "critical_alert_penalty": penalty,
        "components": components,
        "note": "Skor dihitung dari komponen di atas; tidak ada nilai tersembunyi.",
    }


def _actions(stock, orders, demands, alerts, warehouses):
    """Concrete next steps, ordered by urgency — the 'so what' of the panel."""
    out = []
    if alerts and alerts["critical_open"]:
        out.append({"severity": "CRITICAL",
                    "text": f"{alerts['critical_open']} peringatan CRITICAL terbuka di wilayah ini "
                            f"— tinjau dan tindak lanjuti segera."})
    if stock and stock["critical_count"]:
        worst = min(stock["critical_items"], key=lambda i: i["fulfillment_pct"])
        out.append({"severity": "CRITICAL",
                    "text": f"{stock['critical_count']} komoditas di bawah 40% standar, "
                            f"terparah {worst['item_name']} ({worst['fulfillment_pct']}% "
                            f"— kurang {worst['shortage']} unit). Usulkan alokasi dari gudang terdekat."})
    if orders and orders["delayed"]:
        out.append({"severity": "WARNING",
                    "text": f"{orders['delayed']} perintah distribusi melewati SLA "
                            f"— minta status dari PIC lapangan."})
    if demands and demands["open_count"]:
        out.append({"severity": "WARNING",
                    "text": f"{demands['open_count']} permintaan kebutuhan belum tuntas "
                            f"— verifikasi dan alokasikan."})
    if warehouses and warehouses["below_standard"]:
        out.append({"severity": "INFO",
                    "text": f"{warehouses['below_standard']} gudang di bawah kesiapan 75% "
                            f"— jadwalkan pemenuhan."})
    if not out:
        if all(x is None for x in (stock, orders, demands, alerts, warehouses)):
            out.append({"severity": "INFO",
                        "text": "Detail logistik wilayah ini berada di luar hak akses Anda."})
        else:
            out.append({"severity": "INFO",
                        "text": "Tidak ada eksepsi logistik terbuka di wilayah ini."})
    return out


# ------------------------------------------------------------------ entry points
async def region_logistics(principal, region_code, event=None):
    perms = set(principal.get("permissions") or [])
    rmap = await region_service.region_map()
    if region_code not in rmap:
        raise HTTPException(status_code=404, detail="Wilayah tidak ditemukan")

    sections, restricted = {}, []

    scope_codes = principal.get("geo_scope", []) or []
    if "*" not in scope_codes and region_code not in scope_codes:
        # same rule as the event path: out of scope is a 404, never a partial
        # (and never an empty) panel that could be mistaken for "nothing there"
        raise HTTPException(
            status_code=404,
            detail=f"Wilayah {rmap[region_code]} ({region_code}) berada di luar "
                   f"cakupan wilayah Anda")

    async def load(key, loader):
        perm = SECTION_PERM[key]
        if perm not in perms:
            sections[key] = None
            restricted.append({"section": key, "required_permission": perm})
            return None
        value = await loader()
        sections[key] = value
        return value

    warehouses = await load("warehouses", lambda: _warehouses(principal, region_code))
    stock = await load("stock", lambda: _stock(principal, region_code))
    demands = await load("demands", lambda: _demands(principal, region_code))
    await load("allocations", lambda: _allocations(principal, region_code))
    await load("shipments", lambda: _shipments(principal, region_code))
    orders = await load("distribution_orders",
                        lambda: _distribution_orders(principal, region_code))
    alerts = await load("alerts", lambda: _alerts(principal, region_code))
    await load("equipment", lambda: _equipment(principal, region_code))
    sections["evidence"] = await _evidence(region_code)

    region_doc = await db.regions.find_one({"code": region_code}, {"_id": 0}) or {}
    scope = principal.get("geo_scope", []) or []

    return {
        "event": event,
        "region": {
            "code": region_code, "name": rmap[region_code],
            "label": f"{rmap[region_code]} ({region_code})",
            "readiness": region_doc.get("readiness"),
            "lat": region_doc.get("lat"), "lng": region_doc.get("lng"),
            "in_scope": "*" in scope or region_code in scope,
        },
        "condition": _condition(stock, warehouses, orders, alerts),
        "actions": _actions(stock, orders, demands, alerts, warehouses),
        "sections": sections,
        "restricted": restricted,
        "generated_at": NOW(),
        "is_demo": True,
    }


async def event_logistics(principal, event_id):
    """Dashboard drilldown: disaster row -> logistics condition of its region."""
    event = await repo.find_one("events", principal, {"public_id": event_id})
    if not event:
        raise HTTPException(
            status_code=404,
            detail="Kejadian tidak ditemukan atau berada di luar cakupan wilayah Anda")
    event = {k: v for k, v in event.items() if k != "_id"}
    await region_service.annotate(event)
    return await region_logistics(principal, event["region_code"], event=event)
