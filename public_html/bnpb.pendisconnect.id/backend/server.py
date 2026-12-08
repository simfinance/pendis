"""WARLOG backend — Phase 2.
Phase 1 (auth, RBAC, org/geo scope, mode, audit, national dashboard) plus
core logistics backbone (stock in/out, balances, transactions) and the full
response workflow (demand -> verify -> allocation -> approval -> shipment ->
delivery -> POD -> closure) and live map features. API-first; business logic
uses the scoped repository + domain services so persistence can migrate to
PostgreSQL/PostGIS later."""
from dotenv import load_dotenv
from pathlib import Path

ROOT_DIR = Path(__file__).parent
load_dotenv(ROOT_DIR / ".env")

import os
import logging
from typing import List, Optional

from fastapi import FastAPI, APIRouter, Request, Response, Depends, HTTPException
from starlette.middleware.cors import CORSMiddleware
from pydantic import BaseModel, EmailStr

from database import db, repo
from security import (
    verify_password, create_access_token, create_refresh_token,
    set_auth_cookies, clear_auth_cookies, get_current_user, require, build_principal,
    check_lockout, register_failed_attempt, clear_failed_attempts,
)
from config import (
    NAV_GROUPS, MODE_PRIORITY, OPERATIONAL_MODES, CLUSTERS, DECISION_LEVELS, NLRI_DIMENSIONS,
)
from audit_service import audit, NOW
from seed import seed_all
import logistics_service as stock
import workflow_service as wf
import resilience_service as resilience
import geo_service
import ai_service
import alert_service
import integration_service
import document_service
import notification_service
import datamapping_service
import mismatch_service
import distribution_service
import region_service
import export_service
import drilldown_service

import jwt as _jwt
from bson import ObjectId
from fastapi import UploadFile, File, Form
from fastapi.responses import FileResponse, StreamingResponse

logging.basicConfig(level=logging.INFO, format="%(asctime)s - %(name)s - %(levelname)s - %(message)s")
logger = logging.getLogger("warlog")

app = FastAPI(title="WARLOG API", version="2.0.0")
api = APIRouter(prefix="/api")

# Demo dataset severity mix (presentation aid). Only affects which OPEN alert
# severities are turned into notifications at seed/startup time; the production
# dispatch contract (default CRITICAL-only) is untouched.
DEMO_NOTIFICATION_SEVERITIES = ("CRITICAL", "WARNING")


# ---------- models ----------
class LoginBody(BaseModel):
    email: EmailStr
    password: str

class ModeBody(BaseModel):
    mode: str
    scope: str = "national"

class StockTxBody(BaseModel):
    warehouse_id: str
    item_sku: str
    qty: int
    note: Optional[str] = None

class DemandLineIn(BaseModel):
    item_sku: str
    item_name: str
    qty_requested: int

class DemandBody(BaseModel):
    event_id: Optional[str] = None
    region_code: str
    priority: str = "NORMAL"
    lines: List[DemandLineIn]
    note: Optional[str] = None

class AllocLineIn(BaseModel):
    item_sku: str
    item_name: str
    qty: int

class AllocationBody(BaseModel):
    demand_id: str
    source_warehouse_id: str
    lines: List[AllocLineIn]
    recommendation_id: Optional[str] = None

class AiValidateBody(BaseModel):
    decision: str  # ACCEPT | MODIFY | REJECT
    rationale: str

class ShipmentBody(BaseModel):
    allocation_id: str

class PodBody(BaseModel):
    received_by: str
    note: Optional[str] = None

class AiSuggestBody(BaseModel):
    demand_id: str


class AlertRuleConfigBody(BaseModel):
    rule_code: str
    thresholds: dict
    note: Optional[str] = None


class SkuMappingBody(BaseModel):
    ext_sku: str
    warlog_sku: str
    note: Optional[str] = None
    confirm: bool = False


class SkuMappingActionBody(BaseModel):
    note: Optional[str] = None


class SkuMappingUpdateBody(BaseModel):
    warlog_sku: str
    note: Optional[str] = None


class SkuValidateBody(BaseModel):
    ext_sku: str
    warlog_sku: str


class MismatchResolveBody(BaseModel):
    resolution: str
    note: Optional[str] = None
    warlog_sku: Optional[str] = None
    uom_factor: Optional[float] = None


class RejectBody(BaseModel):
    note: Optional[str] = None


class MarkAllReadBody(BaseModel):
    """BL-05 — optional severity scope for 'mark all as read'."""
    severity: Optional[str] = None


# ---------- auth ----------
@api.post("/auth/login")
async def login(body: LoginBody, request: Request, response: Response):
    email = body.email.lower().strip()
    xff = request.headers.get("x-forwarded-for", "")
    ip = xff.split(",")[0].strip() if xff else (request.client.host if request.client else "unknown")
    identifier = f"{ip}:{email}"
    await check_lockout(identifier)
    user = await db.users.find_one({"email": email})
    if not user or not verify_password(body.password, user.get("password_hash", "")):
        count = await register_failed_attempt(identifier)
        remaining = max(0, 5 - count)
        detail = "Email atau kata sandi salah"
        if remaining <= 2 and remaining > 0:
            detail += f" — {remaining} percobaan tersisa sebelum akun terkunci"
        raise HTTPException(status_code=401, detail=detail)
    if user.get("status") != "ACTIVE":
        raise HTTPException(status_code=403, detail="Akun tidak aktif")
    await clear_failed_attempts(identifier)
    uid = str(user["_id"])
    set_auth_cookies(response, create_access_token(uid, email), create_refresh_token(uid))
    principal = build_principal(user)
    await audit(principal, "auth.login")
    return principal

@api.post("/auth/logout")
async def logout(response: Response, principal: dict = Depends(get_current_user)):
    clear_auth_cookies(response)
    await audit(principal, "auth.logout")
    return {"ok": True}

@api.get("/auth/me")
async def me(principal: dict = Depends(get_current_user)):
    return principal

@api.post("/auth/refresh")
async def refresh(request: Request, response: Response):
    token = request.cookies.get("refresh_token")
    if not token:
        raise HTTPException(status_code=401, detail="Not authenticated")
    try:
        payload = _jwt.decode(token, os.environ["JWT_SECRET"], algorithms=["HS256"])
        if payload.get("type") != "refresh":
            raise HTTPException(status_code=401, detail="Invalid token type")
        user = await db.users.find_one({"_id": ObjectId(payload["sub"])})
        if not user:
            raise HTTPException(status_code=401, detail="User not found")
        set_auth_cookies(response, create_access_token(str(user["_id"]), user["email"]),
                         create_refresh_token(str(user["_id"])))
        return {"ok": True}
    except _jwt.InvalidTokenError:
        raise HTTPException(status_code=401, detail="Invalid token")


# ---------- navigation ----------
@api.get("/navigation")
async def navigation(principal: dict = Depends(get_current_user), mode: str = "NORMAL"):
    mode = mode if mode in OPERATIONAL_MODES else "NORMAL"
    priority = MODE_PRIORITY.get(mode, [])
    perms = set(principal["permissions"])
    groups = []
    for g in NAV_GROUPS:
        items = [i for i in g["items"] if i["perm"] in perms]
        if not items:
            continue
        groups.append({"group": g["group"], "items": [
            {"label": i["label"], "route": i["route"], "icon": i["icon"], "priority": i["route"] in priority}
            for i in items]})
    landing = CLUSTERS.get(principal["cluster"], {}).get("landing", "/dashboard")
    return {"groups": groups, "landing": landing, "mode": mode, "priority_routes": priority}


# ---------- operational mode ----------
@api.get("/mode")
async def get_mode(principal: dict = Depends(get_current_user)):
    doc = await db.operational_mode.find_one({"active": True}, {"_id": 0})
    if not doc:
        doc = {"mode": "NORMAL", "scope": "national", "declared_by": "system", "declared_at": NOW(), "active": True}
    return {**doc, "modes": OPERATIONAL_MODES}

@api.post("/mode")
async def set_mode(body: ModeBody, principal: dict = Depends(require("mode.manage"))):
    if body.mode not in OPERATIONAL_MODES:
        raise HTTPException(status_code=400, detail="Mode tidak valid")
    await db.operational_mode.update_many({"active": True}, {"$set": {"active": False, "ended_at": NOW()}})
    doc = {"mode": body.mode, "scope": body.scope, "declared_by": principal["email"], "declared_at": NOW(), "active": True}
    await db.operational_mode.insert_one(dict(doc))
    await audit(principal, "mode.change", entity="operational_mode", extra={"mode": body.mode})
    return {"mode": body.mode, "scope": body.scope, "declared_by": principal["email"]}


# ---------- national dashboard ----------
def _pct(part, whole):
    return round((part / whole) * 100) if whole else 0

@api.get("/dashboard/national")
async def national_dashboard(principal: dict = Depends(require("dashboard.view"))):
    events = await repo.find("events", principal)
    warehouses = await repo.find("warehouses", principal)
    equipment = await repo.find("equipment", principal)
    balances = await repo.find("stock_balances", principal)
    risks = await repo.find("risks", principal)
    alerts = await repo.find("alerts", principal)
    shipments = await repo.find("shipments", principal)

    active_disasters = [e for e in events if e["status"] == "ACTIVE"]
    # inventory availability from live balances vs per-row standard
    ratios = [min(b["qty_on_hand"] / b["standard"], 1) for b in balances if b["standard"]]
    inv_avail = round((sum(ratios) / len(ratios)) * 100) if ratios else 0
    critical_shortages = [
        {"item": b["item_name"], "warehouse": b["warehouse_name"],
         "region_code": b.get("region_code"),
         "qty_on_hand": b["qty_on_hand"], "standard": b["standard"]}
        for b in balances if b["standard"] and b["qty_on_hand"] < b["standard"] * 0.4
    ]
    eq_ready = _pct(len([e for e in equipment if e["condition"] == "READY"]), len(equipment)) if equipment else 0
    wh_ready = round(sum(w["readiness"] for w in warehouses) / len(warehouses)) if warehouses else 0
    active_dist = len([s for s in shipments if s["status"] in ("PLANNED", "IN_TRANSIT")])
    critical_risks = [r for r in risks if r["score"] >= 80 and r["status"] == "OPEN"]

    # additive: every dashboard row that carries a region code also carries its name
    rmap = await region_service.region_map()
    for bucket in (events, warehouses, alerts, shipments, risks, critical_shortages):
        await region_service.annotate(bucket, rmap=rmap)
    await region_service.annotate(shipments, code_field="dest_region",
                                  name_field="dest_region_name", rmap=rmap)

    nlri_result = await resilience.compute_nlri(principal)
    nlri = nlri_result["index"]
    nlri_dims = nlri_result["dimensions"]

    kpis = {
        "active_disasters_count": len(active_disasters),
        "critical_shortages_count": len(critical_shortages),
        "inventory_availability_pct": inv_avail,
        "equipment_readiness_pct": eq_ready,
        "warehouse_readiness_pct": wh_ready,
        "active_distributions": active_dist,
        "critical_risks_count": len(critical_risks),
        "nlri_score": nlri,
    }
    return {
        "scope_label": principal["geo_scope_label"], "cluster": principal["cluster"],
        "cluster_name": CLUSTERS.get(principal["cluster"], {}).get("name_id"),
        "decision_level": principal["decision_level"], "kpis": kpis,
        "know": {"active_events": active_disasters, "open_alerts": [a for a in alerts if a["status"] == "OPEN"]},
        "decide": {"critical_shortages": critical_shortages[:12], "critical_risks": critical_risks},
        "do": {"distributions": [s for s in shipments if s["status"] in ("PLANNED", "IN_TRANSIT")],
               "low_readiness_warehouses": [w for w in warehouses if w["readiness"] < 75]},
        "nlri_dimensions": nlri_dims, "is_demo": True,
    }


# ---------- generic scoped resources ----------
_RESOURCE_PERM = {
    "warehouses": "warehouse.view", "equipment": "equipment.view",
    "events": "operasi.view", "risks": "intelligence.view", "alerts": "intelligence.view",
}

# ---------- region reference data (code -> human province name) ----------
@api.get("/regions")
async def regions_list(principal: dict = Depends(get_current_user)):
    """Reference list so NO screen ever has to print a bare region code."""
    return await region_service.list_regions(principal)


@api.get("/resources/{name}")
async def list_resource(name: str, principal: dict = Depends(get_current_user)):
    perm = _RESOURCE_PERM.get(name)
    if not perm:
        raise HTTPException(status_code=404, detail="Resource tidak ditemukan")
    if perm not in principal["permissions"]:
        raise HTTPException(status_code=403, detail="Forbidden")
    rows = await repo.find(name, principal)
    items = [{k: v for k, v in r.items() if k != "_id"} for r in rows]
    # additive: region_code stays, region_name is added for display
    await region_service.annotate(items)
    return {"items": items, "count": len(items), "is_demo": True}

@api.get("/items")
async def list_items(principal: dict = Depends(get_current_user)):
    rows = await db.items.find({"is_demo": True}, {"_id": 0}).to_list(100)
    return {"items": rows}


# ---------- stock backbone ----------
@api.get("/stock/balances")
async def stock_balances(principal: dict = Depends(require("inventory.view")),
                         warehouse_id: Optional[str] = None):
    q = {"warehouse_id": warehouse_id} if warehouse_id else {}
    rows = await repo.find("stock_balances", principal, q, sort=[("item_name", 1)])
    for b in rows:
        b["qty_available"] = b["qty_on_hand"] - b.get("qty_reserved", 0)
        b["fulfillment_pct"] = _pct(min(b["qty_on_hand"], b["standard"]), b["standard"])
    await region_service.annotate(rows)
    return {"items": rows, "count": len(rows), "is_demo": True}

@api.get("/stock/transactions")
async def stock_transactions(principal: dict = Depends(require("inventory.view")),
                             warehouse_id: Optional[str] = None):
    q = {"warehouse_id": warehouse_id} if warehouse_id else {}
    rows = await repo.find("stock_transactions", principal, q, sort=[("at", -1)])
    await region_service.annotate(rows)
    return {"items": rows[:300], "count": len(rows)}

@api.post("/stock/in")
async def stock_in(body: StockTxBody, principal: dict = Depends(require("inventory.write"))):
    return await stock.stock_in(principal, body.warehouse_id, body.item_sku, body.qty, body.note)

@api.post("/stock/out")
async def stock_out(body: StockTxBody, principal: dict = Depends(require("inventory.write"))):
    return await stock.stock_out(principal, body.warehouse_id, body.item_sku, body.qty, body.note)


# ---------- demand ----------
@api.get("/demand")
async def demand_list(principal: dict = Depends(require("demand.view"))):
    rows = await repo.find("demands", principal, sort=[("created_at", -1)])
    await region_service.annotate(rows)
    return {"items": rows, "count": len(rows), "is_demo": True}

@api.post("/demand")
async def demand_create(body: DemandBody, principal: dict = Depends(require("demand.write"))):
    return await wf.create_demand(principal, body)

@api.post("/demand/{demand_id}/verify")
async def demand_verify(demand_id: str, principal: dict = Depends(require("demand.verify"))):
    return await wf.verify_demand(principal, demand_id)

@api.post("/demand/{demand_id}/reject")
async def demand_reject(demand_id: str, body: RejectBody, principal: dict = Depends(require("demand.verify"))):
    return await wf.reject_demand(principal, demand_id, body.note)

@api.post("/demand/{demand_id}/close")
async def demand_close(demand_id: str, principal: dict = Depends(require("demand.verify"))):
    return await wf.close_demand(principal, demand_id)


# ---------- allocation ----------
@api.get("/allocation")
async def allocation_list(principal: dict = Depends(require("allocation.view"))):
    rows = await repo.find("allocations", principal, sort=[("created_at", -1)])
    await region_service.annotate(rows)
    await region_service.annotate(rows, code_field="dest_region", name_field="dest_region_name")
    return {"items": rows, "count": len(rows), "is_demo": True}

@api.post("/allocation")
async def allocation_create(body: AllocationBody, principal: dict = Depends(require("allocation.write"))):
    return await wf.create_allocation(principal, body)

@api.post("/allocation/{allocation_id}/approve")
async def allocation_approve(allocation_id: str, principal: dict = Depends(require("allocation.approve"))):
    return await wf.approve_allocation(principal, allocation_id)


# ---------- shipment / distribution ----------
@api.get("/shipment")
async def shipment_list(principal: dict = Depends(require("distribution.view"))):
    rows = await repo.find("shipments", principal, sort=[("created_at", -1)])
    await region_service.annotate(rows)
    await region_service.annotate(rows, code_field="dest_region", name_field="dest_region_name")
    return {"items": rows, "count": len(rows), "is_demo": True}

@api.post("/shipment")
async def shipment_create(body: ShipmentBody, principal: dict = Depends(require("distribution.write"))):
    return await wf.create_shipment(principal, body.allocation_id)

@api.post("/shipment/{shipment_id}/dispatch")
async def shipment_dispatch(shipment_id: str, principal: dict = Depends(require("distribution.write"))):
    return await wf.dispatch_shipment(principal, shipment_id)

@api.post("/shipment/{shipment_id}/deliver")
async def shipment_deliver(shipment_id: str, principal: dict = Depends(require("distribution.write"))):
    return await wf.deliver_shipment(principal, shipment_id)

@api.post("/shipment/{shipment_id}/pod")
async def shipment_pod(shipment_id: str, body: PodBody, principal: dict = Depends(require("distribution.deliver"))):
    return await wf.confirm_pod(principal, shipment_id, body.received_by, body.note)


# ---------- live map features ----------
@api.get("/map/features")
async def map_features(principal: dict = Depends(require("gis.view"))):
    regions = await db.regions.find({"is_demo": True}, {"_id": 0}).to_list(100)
    region_center = {r["code"]: r for r in regions}
    warehouses = await repo.find("warehouses", principal)
    events = await repo.find("events", principal)
    equipment = await repo.find("equipment", principal)
    shipments = await repo.find("shipments", principal)
    balances = await repo.find("stock_balances", principal)

    # summarize stock per warehouse
    wh_stock = {}
    for b in balances:
        wh_stock.setdefault(b["warehouse_id"], 0)
        wh_stock[b["warehouse_id"]] += b["qty_on_hand"]

    wh_points = [{
        "id": w["public_id"], "name": w["name"], "type": w["type"],
        "lat": w["lat"], "lng": w["lng"], "readiness": w["readiness"],
        "status": w["status"], "region_code": w["region_code"],
        "total_stock": wh_stock.get(w["public_id"], 0),
    } for w in warehouses]

    event_points = [{
        "id": e["public_id"], "name": e["name"], "type": e["type"],
        "lat": e["lat"], "lng": e["lng"], "severity": e["severity"],
        "status": e["status"], "region_code": e["region_code"],
    } for e in events]

    wh_by_id = {w["public_id"]: w for w in warehouses}
    routes = []
    for s in shipments:
        if s["status"] not in ("PLANNED", "IN_TRANSIT", "DELIVERED"):
            continue
        src = wh_by_id.get(s["from_warehouse_id"])
        dest = region_center.get(s["dest_region"])
        if not src or not dest:
            continue
        routes.append({
            "id": s["public_id"], "status": s["status"],
            "from": {"lat": src["lat"], "lng": src["lng"], "name": src["name"]},
            "to": {"lat": dest["lat"], "lng": dest["lng"], "name": dest["name"]},
        })

    region_readiness = [{
        "code": r["code"], "name": r["name"], "lat": r["lat"], "lng": r["lng"],
        "readiness": r.get("readiness", 0),
    } for r in regions if ("*" in principal["geo_scope"] or r["code"] in principal["geo_scope"])]

    return {
        "warehouses": wh_points, "events": event_points, "routes": routes,
        "equipment_count": len(equipment), "region_readiness": region_readiness,
        "scope_label": principal["geo_scope_label"], "is_demo": True,
    }


# ---------- BL-06 geotagged evidence layer on the national map ----------
@api.get("/map/evidence-points")
async def map_evidence_points(status: Optional[str] = None,
                              date_from: Optional[str] = None,
                              date_to: Optional[str] = None,
                              principal: dict = Depends(require("gis.view"))):
    """Geotagged handover (serah terima) evidence points for the national map.
    Geo-scoped; coordinates redacted for principals without evidence.geo.view.
    Optional capture-time window via date_from / date_to (YYYY-MM-DD or ISO)."""
    return await document_service.evidence_points(principal, status=status,
                                                  date_from=date_from, date_to=date_to)


# ---------- resilience (live NLRI) ----------
@api.get("/resilience/nlri")
async def resilience_nlri(principal: dict = Depends(require("resilience.view"))):
    return await resilience.compute_nlri(principal)


# ---------- map region choropleth ----------
@api.get("/map/regions-geojson")
async def map_regions_geojson(principal: dict = Depends(require("gis.view"))):
    return await geo_service.regions_geojson(principal)


# ---------- AI allocation assist (decision support only) ----------
@api.post("/ai/allocation-suggestion")
async def ai_allocation_suggestion(body: AiSuggestBody, principal: dict = Depends(require("allocation.write"))):
    result = await ai_service.suggest_source_warehouse(principal, body.demand_id)
    await audit(principal, "ai.suggestion", "ai_recommendation", result["recommendation_id"],
                {"demand": body.demand_id})
    return result


# ---------- AI recommendation governance (human validation lifecycle) ----------
@api.get("/ai/recommendations")
async def ai_recommendation_list(principal: dict = Depends(require("intelligence.view"))):
    return await ai_service.list_recommendations(principal)

@api.post("/ai/recommendations/{rec_id}/validate")
async def ai_recommendation_validate(rec_id: str, body: AiValidateBody,
                                     principal: dict = Depends(require("ai.validate"))):
    rec = await ai_service.validate_recommendation(principal, rec_id, body.decision, body.rationale)
    await audit(principal, "ai.validate", "ai_recommendation", rec_id,
                {"decision": rec["validation_decision"], "demand": rec.get("demand_id")})
    return rec


# ---------- alerts (rule engine) ----------
@api.get("/alerts")
async def alerts_list(principal: dict = Depends(require("intelligence.view"))):
    listing = await alert_service.list_alerts(principal)
    await region_service.annotate(listing.get("items") or [])
    return listing

@api.post("/alerts/evaluate")
async def alerts_evaluate(principal: dict = Depends(require("intelligence.view"))):
    result = await alert_service.evaluate(principal["email"])
    await audit(principal, "alert.evaluate", "alerts", None, result)
    dispatch = await notification_service.dispatch_critical(principal["email"])
    listing = await alert_service.list_alerts(principal)
    return {**listing, "evaluation": result, "notifications": dispatch}


# ---------- alert rule thresholds (BL-03, no-code administration) ----------
@api.get("/alerts/rules/config")
async def alert_rule_config_list(principal: dict = Depends(require("intelligence.view"))):
    return await alert_service.list_rule_configs()

@api.put("/alerts/rules/config")
async def alert_rule_config_update(body: AlertRuleConfigBody,
                                   principal: dict = Depends(require("alert.configure"))):
    result = await alert_service.update_config(principal, body.rule_code, body.thresholds, body.note)
    await audit(principal, "alert.config.update", "alert_rule_config", body.rule_code,
                {"version": result["config"]["version"], "before": result["before"],
                 "after": result["after"], "note": body.note})
    # config change takes effect immediately: re-evaluate rules + refresh CRITICAL notifications
    evaluation = await alert_service.evaluate(principal["email"])
    dispatch = await notification_service.dispatch_critical(principal["email"])
    return {**result, "evaluation": evaluation, "notifications": dispatch}


# ---------- notifications (BL-01 real-time CRITICAL; BL-05 preferences; BL-07 history) ----------
@api.get("/notifications")
async def notifications_list(unread_only: bool = False, severity: Optional[str] = None,
                             principal: dict = Depends(require("notification.view"))):
    listing = await notification_service.list_notifications(
        principal, unread_only=unread_only, severity=severity)
    await region_service.annotate(listing.get("items") or [])
    return listing

@api.get("/notifications/history")
async def notifications_history(q: Optional[str] = None, severity: Optional[str] = None,
                                status: Optional[str] = None, read: Optional[str] = None,
                                date_from: Optional[str] = None, date_to: Optional[str] = None,
                                page: int = 1, page_size: int = 20,
                                principal: dict = Depends(require("notification.view"))):
    listing = await notification_service.history(
        principal, q=q, severity=severity, status=status, read=read,
        date_from=date_from, date_to=date_to, page=page, page_size=page_size)
    await region_service.annotate(listing.get("items") or [])
    return listing

@api.get("/notifications/stream")
async def notifications_stream(principal: dict = Depends(require("notification.view"))):
    return StreamingResponse(
        notification_service.event_stream(principal),
        media_type="text/event-stream",
        headers={"Cache-Control": "no-cache", "Connection": "keep-alive",
                 "X-Accel-Buffering": "no"})

@api.post("/notifications/read-all")
async def notifications_read_all(body: Optional[MarkAllReadBody] = None,
                                 severity: Optional[str] = None,
                                 principal: dict = Depends(require("notification.view"))):
    sev = severity if severity is not None else (body.severity if body else None)
    return await notification_service.mark_all_read(principal, severity=sev)

@api.post("/notifications/{notif_id}/read")
async def notifications_read(notif_id: str,
                             principal: dict = Depends(require("notification.view"))):
    return await notification_service.mark_read(principal, notif_id)

@api.post("/notifications/dispatch")
async def notifications_dispatch(severities: Optional[str] = None,
                                 principal: dict = Depends(require("intelligence.view"))):
    sev = notification_service.parse_severities(severities, field="severities") or ["CRITICAL"]
    return await notification_service.dispatch(principal["email"], severities=tuple(sev))


# ---------- integrations (InaLOGPAL read-only, MOCKED) ----------
@api.get("/integrations")
async def integrations_list(principal: dict = Depends(require("admin.view"))):
    return await integration_service.list_integrations()

@api.post("/integrations/inalogpal/sync")
async def integrations_sync(principal: dict = Depends(require("admin.view"))):
    result = await integration_service.sync_inalogpal(principal)
    await audit(principal, "integration.sync", "integration_endpoint", "INT-INALOGPAL",
                {"records": result["job"]["records"], "mocked": True})
    return result

@api.get("/integrations/inalogpal/data")
async def integrations_data(principal: dict = Depends(require("admin.view"))):
    return await integration_service.external_data()


# ---------- SKU master & data mapping (BL-04) ----------
@api.get("/sku/catalog")
async def sku_catalog(principal: dict = Depends(require("sku.map.view"))):
    return await datamapping_service.sku_catalog()

@api.get("/sku/unmatched")
async def sku_unmatched(principal: dict = Depends(require("sku.map.view"))):
    return await datamapping_service.unmatched()

@api.get("/sku/mappings")
async def sku_mappings(status: Optional[str] = None,
                       principal: dict = Depends(require("sku.map.view"))):
    return await datamapping_service.list_mappings(status)

@api.post("/sku/mappings")
async def sku_mapping_create(body: SkuMappingBody,
                             principal: dict = Depends(require("sku.map.manage"))):
    m = await datamapping_service.create_mapping(
        principal, body.ext_sku, body.warlog_sku, note=body.note, confirm=body.confirm)
    await audit(principal, "sku.mapping.create", "data_mapping", m["public_id"],
                {"ext_sku": m["ext_sku"], "warlog_sku": m["warlog_sku"], "status": m["status"]})
    return m

@api.post("/sku/mappings/{mapping_id}/confirm")
async def sku_mapping_confirm(mapping_id: str, body: SkuMappingActionBody = SkuMappingActionBody(),
                              principal: dict = Depends(require("sku.map.manage"))):
    m = await datamapping_service.confirm_mapping(principal, mapping_id, note=body.note)
    await audit(principal, "sku.mapping.confirm", "data_mapping", mapping_id,
                {"ext_sku": m["ext_sku"], "warlog_sku": m["warlog_sku"]})
    return m

@api.post("/sku/mappings/{mapping_id}/reject")
async def sku_mapping_reject(mapping_id: str, body: SkuMappingActionBody = SkuMappingActionBody(),
                             principal: dict = Depends(require("sku.map.manage"))):
    m = await datamapping_service.reject_mapping(principal, mapping_id, note=body.note)
    await audit(principal, "sku.mapping.reject", "data_mapping", mapping_id,
                {"ext_sku": m["ext_sku"], "warlog_sku": m.get("warlog_sku"), "note": body.note})
    return m

@api.put("/sku/mappings/{mapping_id}")
async def sku_mapping_update(mapping_id: str, body: SkuMappingUpdateBody,
                             principal: dict = Depends(require("sku.map.manage"))):
    """BL-04 editable mapping — revise the WARLOG target (versioned + audited)."""
    m = await datamapping_service.update_mapping(principal, mapping_id, body.warlog_sku, note=body.note)
    await audit(principal, "sku.mapping.update", "data_mapping", mapping_id,
                {"ext_sku": m["ext_sku"], "before": m.get("previous_warlog_sku"),
                 "after": m["warlog_sku"], "status": m["status"],
                 "version": m.get("version"), "note": body.note,
                 "warnings": [w["code"] for w in (m.get("warnings") or [])]})
    return m

@api.post("/sku/validate")
async def sku_validate(body: SkuValidateBody, principal: dict = Depends(require("sku.map.view"))):
    """Pre-flight commodity compatibility validation for a candidate mapping."""
    return await datamapping_service.validate_candidate(body.ext_sku, body.warlog_sku)

@api.get("/sku/mismatches")
async def sku_mismatches(include_resolved: bool = False,
                         principal: dict = Depends(require("sku.map.view"))):
    return await datamapping_service.mismatches(include_resolved=include_resolved)

@api.post("/sku/mismatches/{key}/resolve")
async def sku_mismatch_resolve(key: str, body: MismatchResolveBody,
                               principal: dict = Depends(require("sku.map.manage"))):
    out = await datamapping_service.resolve_mismatch(
        principal, key, body.resolution, note=body.note,
        warlog_sku=body.warlog_sku, uom_factor=body.uom_factor)
    r = out["resolution"]
    await audit(principal, "sku.mismatch.resolve", "mapping_resolution", key,
                {"type": r["type"], "severity": r["severity"], "ext_sku": r["ext_sku"],
                 "resolution": r["resolution"], "warlog_sku": r.get("warlog_sku"),
                 "uom_factor": r.get("uom_factor"), "version": r["version"],
                 "note": r.get("note"), "open_after": out["open_count"]})
    return out


# ---------- BL-08 mismatch management (lifecycle on top of BL-04 detection) ----------
class MismatchReviewBody(BaseModel):
    action: str = "START"           # START | RELEASE
    note: Optional[str] = None


@api.get("/mismatches")
async def mismatch_list(q: Optional[str] = None, severity: Optional[str] = None,
                        status: Optional[str] = None, region: Optional[str] = None,
                        type: Optional[str] = None,
                        principal: dict = Depends(require("sku.map.view"))):
    """BL-08 mismatch queue: search + severity/status/region/type filters and a
    severity summary. Detection stays in the BL-04 engine."""
    return await mismatch_service.list_mismatches(q=q, severity=severity, status=status,
                                                  region=region, type_=type)


@api.get("/mismatches/{key}")
async def mismatch_detail(key: str, principal: dict = Depends(require("sku.map.view"))):
    return await mismatch_service.get_mismatch(key, principal)


@api.post("/mismatches/{key}/review")
async def mismatch_review(key: str, body: MismatchReviewBody = MismatchReviewBody(),
                          principal: dict = Depends(require("sku.map.manage"))):
    action = (body.action or "START").strip().upper()
    if action not in ("START", "RELEASE"):
        raise HTTPException(status_code=400, detail="action harus START atau RELEASE")
    if action == "START":
        out = await mismatch_service.start_review(principal, key, note=body.note)
        await audit(principal, "mismatch.review.start", "mismatch", key,
                    {"type": out["type"], "severity": out["severity"],
                     "ext_sku": out["commodity"]["ext_sku"], "status": out["status"],
                     "note": body.note})
    else:
        out = await mismatch_service.release_review(principal, key, note=body.note)
        await audit(principal, "mismatch.review.release", "mismatch", key,
                    {"type": out["type"], "severity": out["severity"],
                     "ext_sku": out["commodity"]["ext_sku"], "status": out["status"],
                     "note": body.note})
    return out


@api.post("/mismatches/{key}/resolve")
async def mismatch_resolve(key: str, body: MismatchResolveBody,
                           principal: dict = Depends(require("sku.map.manage"))):
    out = await mismatch_service.resolve(principal, key, body.resolution, note=body.note,
                                         warlog_sku=body.warlog_sku, uom_factor=body.uom_factor)
    r = out["resolution"]
    await audit(principal, "mismatch.resolve", "mismatch", key,
                {"type": r["type"], "severity": r["severity"], "ext_sku": r["ext_sku"],
                 "resolution": r["resolution"], "warlog_sku": r.get("warlog_sku"),
                 "uom_factor": r.get("uom_factor"), "version": r["version"],
                 "note": r.get("note"), "from_status": out["previous_status"],
                 "to_status": "RESOLVED",
                 "outstanding_after": out["summary"]["outstanding"]})
    return out




# ---------- affected-region logistics drilldown (dashboard -> region) ----------
@api.get("/events/{event_id}/logistics")
async def event_logistics(event_id: str,
                          principal: dict = Depends(require("dashboard.view"))):
    """Disaster row on the dashboard -> the logistics condition of the region it
    hits. Geo-scoped (out-of-scope event = 404) and each block is gated by the
    permission that already guards its own screen."""
    return await drilldown_service.event_logistics(principal, event_id)


@api.get("/regions/{region_code}/logistics")
async def region_logistics(region_code: str,
                           principal: dict = Depends(require("dashboard.view"))):
    """Same panel reachable straight from a region (map / region picker)."""
    return await drilldown_service.region_logistics(principal, region_code)


# ---------- report export (CSV / PDF) ----------
def _export_response(payload):
    """Attachment response. Content-Disposition is explicitly exposed so the
    browser fetch can read the server-generated filename cross-origin."""
    return Response(
        content=payload["content"], media_type=payload["media_type"],
        headers={
            "Content-Disposition": f'attachment; filename="{payload["filename"]}"',
            "Access-Control-Expose-Headers": "Content-Disposition",
            "X-Export-Rows": str(payload["rows"]),
            "Cache-Control": "no-store",
        })


def _export_format(fmt):
    value = (fmt or "csv").strip().lower()
    if value not in export_service.FORMATS:
        raise HTTPException(status_code=400,
                            detail=f"Format ekspor tidak dikenal: {fmt}. Gunakan csv atau pdf.")
    return value


@api.get("/exports/distributions")
async def export_distributions(format: str = "csv", q: Optional[str] = None,
                               region: Optional[str] = None, status: Optional[str] = None,
                               sku: Optional[str] = None, priority: Optional[str] = None,
                               date_from: Optional[str] = None, date_to: Optional[str] = None,
                               principal: dict = Depends(require("distribution.view"))):
    """BL-09 queue as a file. Rendered from the SAME scoped+filtered service the
    screen uses, so a report can never reveal a row the caller cannot see."""
    fmt = _export_format(format)
    payload = await export_service.distributions_report(
        principal, fmt, q=q, region=region, status=status, sku=sku,
        priority=priority, date_from=date_from, date_to=date_to)
    await audit(principal, "export.generate", "report", "distributions",
                {"format": fmt, "rows": payload["rows"], "total_in_scope": payload["total"],
                 "filters": payload["filters"], "filename": payload["filename"]})
    return _export_response(payload)


@api.get("/exports/mismatches")
async def export_mismatches(format: str = "csv", q: Optional[str] = None,
                            severity: Optional[str] = None, status: Optional[str] = None,
                            type: Optional[str] = None, region: Optional[str] = None,
                            principal: dict = Depends(require("sku.map.view"))):
    fmt = _export_format(format)
    payload = await export_service.mismatches_report(
        principal, fmt, q=q, severity=severity, status=status, type_=type, region=region)
    await audit(principal, "export.generate", "report", "mismatches",
                {"format": fmt, "rows": payload["rows"], "total_in_scope": payload["total"],
                 "filters": payload["filters"], "filename": payload["filename"]})
    return _export_response(payload)


# ---------- BL-09 distribution management (DST orders, own 6-state lifecycle) ----------
# NOTE: this is deliberately SEPARATE from the /shipment routes above. The
# Rantai Respons shipment flow runs PLANNED -> IN_TRANSIT -> DELIVERED ->
# CONFIRMED and those literal values are consumed by LOCKED modules (BL-06
# evidence gating, NLRI, dashboard KPIs), so BL-09 owns its own collection.
class DistributionBody(BaseModel):
    region_code: str
    source_warehouse_id: str
    item_sku: str
    qty: int
    priority: str = "NORMAL"
    pic_email: Optional[str] = None
    dest_note: Optional[str] = None
    note: Optional[str] = None


class DistributionTransitionBody(BaseModel):
    to_status: str
    note: Optional[str] = None


@api.get("/distributions")
async def distribution_list(q: Optional[str] = None, region: Optional[str] = None,
                            status: Optional[str] = None, sku: Optional[str] = None,
                            priority: Optional[str] = None,
                            date_from: Optional[str] = None, date_to: Optional[str] = None,
                            principal: dict = Depends(require("distribution.view"))):
    """BL-09 distribution queue + monitoring summary. Geo-scoped; filters can
    only ever NARROW the caller's scope, never widen it."""
    return await distribution_service.list_distributions(
        principal, q=q, region=region, status=status, sku=sku,
        priority=priority, date_from=date_from, date_to=date_to)


@api.get("/distributions/{dist_id}")
async def distribution_detail(dist_id: str,
                              principal: dict = Depends(require("distribution.view"))):
    return await distribution_service.get_distribution(principal, dist_id)


@api.post("/distributions")
async def distribution_create(body: DistributionBody,
                              principal: dict = Depends(require("distribution.write"))):
    """Create a DRAFT order. Approval is a separate authority (distribution.approve)
    so a logistics officer can never approve its own draft."""
    return await distribution_service.create_distribution(principal, body)


@api.post("/distributions/{dist_id}/transition")
async def distribution_transition(dist_id: str, body: DistributionTransitionBody,
                                  principal: dict = Depends(require("distribution.view"))):
    """Advance one step along DRAFT -> APPROVED -> DISPATCHED -> IN_TRANSIT ->
    DELIVERED -> VERIFIED. The service validates the state machine first, then
    enforces the permission required by the TARGET status (403)."""
    return await distribution_service.transition(
        principal, dist_id, body.to_status, note=body.note)


# ---------- documents & evidence (D19) ----------
@api.post("/shipment/{shipment_id}/evidence")
async def shipment_evidence_upload(shipment_id: str, file: UploadFile = File(...),
                                   latitude: Optional[float] = Form(None),
                                   longitude: Optional[float] = Form(None),
                                   accuracy_m: Optional[float] = Form(None),
                                   captured_at: Optional[str] = Form(None),
                                   principal: dict = Depends(require("distribution.deliver"))):
    doc = await document_service.upload_evidence(
        principal, shipment_id, file, latitude=latitude, longitude=longitude,
        accuracy_m=accuracy_m, captured_at=captured_at)
    geo = doc.get("geo") or {}
    await audit(principal, "evidence.upload", "document", doc["public_id"],
                {"shipment": shipment_id, "sha256": doc["sha256"],
                 "geo_present": bool(geo.get("present")), "geo_source": geo.get("source"),
                 "latitude": geo.get("latitude"), "longitude": geo.get("longitude"),
                 "captured_at": geo.get("captured_at")})
    return doc

@api.get("/shipment/{shipment_id}/evidence")
async def shipment_evidence_list(shipment_id: str, principal: dict = Depends(require("distribution.view"))):
    return await document_service.list_evidence(principal, shipment_id)

@api.get("/documents/{doc_id}/download")
async def document_download(doc_id: str, principal: dict = Depends(require("distribution.view"))):
    d = await document_service.get_document(principal, doc_id)
    return FileResponse(d["storage_ref"], media_type=d["content_type"], filename=d["filename"])


# ---------- admin & audit ----------
@api.get("/admin/users")
async def admin_users(principal: dict = Depends(require("admin.view"))):
    rows = await db.users.find({}, {"_id": 0, "password_hash": 0}).to_list(200)
    items = [{k: v for k, v in r.items() if k != "_id"} for r in rows]
    return {"items": items, "count": len(items)}

@api.get("/reference/clusters")
async def reference_clusters(principal: dict = Depends(get_current_user)):
    return {"clusters": CLUSTERS, "decision_levels": DECISION_LEVELS, "nlri_dimensions": NLRI_DIMENSIONS}

@api.get("/audit")
async def audit_list(action: Optional[str] = None, entity: Optional[str] = None,
                     entity_id: Optional[str] = None, limit: int = 300,
                     principal: dict = Depends(require("audit.view"))):
    """Append-only audit trail. Optional filters (action/entity/entity_id) let
    oversight query beyond the default 300-entry recency window."""
    q = {}
    if action:
        q["action"] = action
    if entity:
        q["entity"] = entity
    if entity_id:
        q["entity_id"] = entity_id
    limit = max(1, min(int(limit), 1000))
    cursor = db.audit_log.find(q, {"_id": 0}).sort("seq", -1)
    rows = await cursor.to_list(limit)
    items = [{k: v for k, v in r.items() if k != "_id"} for r in rows]
    return {"items": items, "count": len(items)}

@api.get("/")
async def root():
    return {"system": "WARLOG", "version": "2.0.0", "status": "ok"}


app.include_router(api)

app.add_middleware(
    CORSMiddleware,
    allow_origins=[os.environ.get("FRONTEND_URL", "http://localhost:3000")],
    allow_credentials=True, allow_methods=["*"], allow_headers=["*"],
)


@app.on_event("startup")
async def _startup():
    try:
        await seed_all()
        await integration_service.register()
        await alert_service.ensure_config()
        await alert_service.evaluate("system")
        await notification_service.ensure_indexes()
        # Demo severity mix: seed CRITICAL *and* WARNING notifications so the
        # BL-05 severity filter is demonstrable. dispatch() default stays
        # CRITICAL-only (BL-01 contract) — the mix is opt-in here.
        await notification_service.dispatch("system", severities=DEMO_NOTIFICATION_SEVERITIES)
        await datamapping_service.ensure_indexes()
        await mismatch_service.ensure_indexes()
        await distribution_service.ensure_indexes()
        logger.info("WARLOG Phase 5 seed + integrations + alert engine + notifications complete")
    except Exception as e:
        logger.exception("Seed failed: %s", e)
