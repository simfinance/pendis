"""BL-09 — Distribution Management.

A *distribution order* (`DST-YYYY-NNN`) is the controlled movement of ONE
commodity in a stated quantity from a SOURCE WAREHOUSE to a DESTINATION REGION,
governed by an explicit six-state lifecycle:

    DRAFT -> APPROVED -> DISPATCHED -> IN_TRANSIT -> DELIVERED -> VERIFIED

Design note — why this is a NEW collection instead of a change to `shipments`:
the pre-existing Rantai Respons chain (Demand -> Allocation -> Shipment) runs a
DIFFERENT four-state machine (`PLANNED -> IN_TRANSIT -> DELIVERED ->
CONFIRMED`), and those literal status values are consumed by modules that are
LOCKED — BL-06's evidence map (`document_service.py` gates evidence upload on
DELIVERED/CONFIRMED, `PetaPage.js` styles points on `CONFIRMED`), the NLRI
resilience score and the dashboard KPIs. Renaming them to satisfy BL-09 would
therefore have changed locked behaviour. BL-09 is consequently ADDITIVE: it owns
its own collection and its own state machine, and it does not read or write a
single field of the existing shipment flow.

Authority separation (the "especially approval" requirement):
  * `distribution.write`   — create a DRAFT, dispatch it, put it in transit
  * `distribution.deliver` — record arrival at the destination
  * `distribution.approve` — the command gate: approve a DRAFT and verify receipt

Every transition is geo-scoped, validated against the state machine, attributed
to the acting user with a timestamp, appended to the order history and audited.
"""
from datetime import datetime, timedelta, timezone

from fastapi import HTTPException

from database import db, geo_predicate, next_public_id
from audit_service import audit

NOW = lambda: datetime.now(timezone.utc).isoformat()

# ---------------------------------------------------------------- state machine
STATUSES = ["DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED"]

FLOW = {
    "DRAFT": ["APPROVED"],
    "APPROVED": ["DISPATCHED"],
    "DISPATCHED": ["IN_TRANSIT"],
    "IN_TRANSIT": ["DELIVERED"],
    "DELIVERED": ["VERIFIED"],
    "VERIFIED": [],
}

STATUS_LABEL = {
    "DRAFT": "Draf",
    "APPROVED": "Disetujui",
    "DISPATCHED": "Dikirim dari Gudang",
    "IN_TRANSIT": "Dalam Perjalanan",
    "DELIVERED": "Tiba di Tujuan",
    "VERIFIED": "Terverifikasi",
}

# which permission a given TARGET status requires
TRANSITION_PERM = {
    "APPROVED": "distribution.approve",
    "DISPATCHED": "distribution.write",
    "IN_TRANSIT": "distribution.write",
    "DELIVERED": "distribution.deliver",
    "VERIFIED": "distribution.approve",
}

AUDIT_ACTION = {
    "APPROVED": "distribution.approve",
    "DISPATCHED": "distribution.dispatch",
    "IN_TRANSIT": "distribution.transit",
    "DELIVERED": "distribution.deliver",
    "VERIFIED": "distribution.verify",
}

# per-stage actor/timestamp fields, so the detail view can show WHO did WHAT WHEN
STAGE_FIELDS = {
    "APPROVED": ("approved_by", "approved_at"),
    "DISPATCHED": ("dispatched_by", "dispatched_at"),
    "IN_TRANSIT": ("in_transit_by", "in_transit_at"),
    "DELIVERED": ("delivered_by", "delivered_at"),
    "VERIFIED": ("verified_by", "verified_at"),
}

PRIORITIES = ["CRITICAL", "HIGH", "NORMAL", "LOW"]
PRIORITY_LABEL = {"CRITICAL": "Kritis", "HIGH": "Tinggi", "NORMAL": "Normal", "LOW": "Rendah"}
# delivery SLA per priority — drives the "Terlambat" (delayed) monitoring indicator
SLA_HOURS = {"CRITICAL": 24, "HIGH": 48, "NORMAL": 96, "LOW": 168}

# a delayed order is one past its SLA that has not yet physically arrived
OPEN_FOR_DELAY = ("DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT")
ACTIVE = ("DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED")


# --------------------------------------------------------------------- helpers
def _parse_iso(value):
    try:
        return datetime.fromisoformat(str(value).replace("Z", "+00:00"))
    except (TypeError, ValueError):
        return None


def _due_at(created_at, priority):
    base = _parse_iso(created_at)
    if base is None:
        return None
    return (base + timedelta(hours=SLA_HOURS.get(priority, 96))).isoformat()


def _project(doc, now=None):
    """Public projection of a distribution order (list + detail share this)."""
    now = now or datetime.now(timezone.utc)
    priority = doc.get("priority", "NORMAL")
    created_at = doc.get("created_at")
    due_at = doc.get("due_at") or _due_at(created_at, priority)
    due = _parse_iso(due_at)
    status = doc.get("status", "DRAFT")
    overdue = bool(due and now > due and status in OPEN_FOR_DELAY)
    created = _parse_iso(created_at)
    age_h = round((now - created).total_seconds() / 3600.0, 1) if created else None
    delay_h = round((now - due).total_seconds() / 3600.0, 1) if (due and overdue) else 0.0
    next_status = (FLOW.get(status) or [None])[0]
    return {
        "distribution_id": doc.get("public_id"),
        "public_id": doc.get("public_id"),
        "status": status,
        "status_label": STATUS_LABEL.get(status, status),
        "priority": priority,
        "priority_label": PRIORITY_LABEL.get(priority, priority),
        "destination": {
            "region_code": doc.get("region_code"),
            "region_name": doc.get("dest_region_name"),
            "note": doc.get("dest_note"),
        },
        "source": {
            "warehouse_id": doc.get("source_warehouse_id"),
            "warehouse_name": doc.get("source_warehouse_name"),
            "region_code": doc.get("source_region_code"),
        },
        "commodity": {
            "item_sku": doc.get("item_sku"),
            "item_name": doc.get("item_name"),
            "uom": doc.get("item_uom"),
        },
        "qty": doc.get("qty"),
        "pic": {"email": doc.get("pic_email"), "name": doc.get("pic_name")},
        "created_by": doc.get("created_by"),
        "created_at": created_at,
        "updated_at": doc.get("updated_at"),
        "note": doc.get("note"),
        "sla_hours": SLA_HOURS.get(priority, 96),
        "due_at": due_at,
        "age_hours": age_h,
        "is_delayed": overdue,
        "delay_hours": delay_h,
        "is_critical": priority == "CRITICAL" and status in ACTIVE,
        "next_status": next_status,
        "next_status_label": STATUS_LABEL.get(next_status) if next_status else None,
        "next_status_perm": TRANSITION_PERM.get(next_status) if next_status else None,
        "is_final": status == "VERIFIED",
        "stages": {
            s: {"by": doc.get(f[0]), "at": doc.get(f[1])}
            for s, f in STAGE_FIELDS.items()
        },
        "history_count": len(doc.get("history") or []),
        "is_demo": bool(doc.get("is_demo")),
    }


def _summary(projected):
    by_status = {s: 0 for s in STATUSES}
    by_priority = {p: 0 for p in PRIORITIES}
    critical = delayed = union = 0
    for p in projected:
        by_status[p["status"]] = by_status.get(p["status"], 0) + 1
        by_priority[p["priority"]] = by_priority.get(p["priority"], 0) + 1
        if p["is_critical"]:
            critical += 1
        if p["is_delayed"]:
            delayed += 1
        if p["is_critical"] or p["is_delayed"]:
            union += 1
    return {
        "total": len(projected),
        "by_status": by_status,
        "by_priority": by_priority,
        "draft": by_status["DRAFT"],
        "approved": by_status["APPROVED"],
        "dispatched": by_status["DISPATCHED"],
        "in_transit": by_status["IN_TRANSIT"],
        "delivered": by_status["DELIVERED"],
        "verified": by_status["VERIFIED"],
        "active": sum(by_status[s] for s in ACTIVE),
        "critical": critical,
        "delayed": delayed,
        "critical_or_delayed": union,
    }


async def _regions_in_scope(principal):
    q = {}
    scope = principal.get("geo_scope") or []
    if "*" not in scope:
        q = {"code": {"$in": scope}}
    rows = await db.regions.find(q, {"_id": 0, "code": 1, "name": 1}).to_list(500)
    return sorted(rows, key=lambda r: r["name"])


async def _catalogue(principal):
    regions = await _regions_in_scope(principal)
    # source warehouses follow the caller's geographic scope, consistent with the
    # rest of WARLOG (a regional operator only dispatches from its own depots)
    whs = await db.warehouses.find(
        dict(geo_predicate(principal)),
        {"_id": 0, "public_id": 1, "name": 1, "region_code": 1}).to_list(500)
    items = await db.items.find({}, {"_id": 0, "sku": 1, "name": 1, "uom": 1}).to_list(500)
    return {
        "statuses": list(STATUSES),
        "status_labels": dict(STATUS_LABEL),
        "priorities": list(PRIORITIES),
        "priority_labels": dict(PRIORITY_LABEL),
        "sla_hours": dict(SLA_HOURS),
        "flow": {k: list(v) for k, v in FLOW.items()},
        "transition_perms": dict(TRANSITION_PERM),
        "regions": regions,
        "warehouses": sorted(whs, key=lambda w: w["name"]),
        "items": sorted(items, key=lambda i: i["name"]),
    }


def _multi(raw, allowed, label):
    """Parse a single value / comma list / ALL into a validated list (or None)."""
    if raw is None:
        return None
    vals = [v.strip().upper() for v in str(raw).split(",") if v.strip()]
    if not vals or "ALL" in vals:
        return None
    bad = [v for v in vals if v not in allowed]
    if bad:
        raise HTTPException(
            status_code=400,
            detail=f"{label} tidak dikenal: {bad[0]}. Pilihan: {', '.join(sorted(allowed))}")
    out = []
    for v in vals:
        if v not in out:
            out.append(v)
    return out


def _matches_query(p, needle):
    """Plain (non-regex) case-insensitive substring search across the fields a
    commander would actually type: order number, destination, source warehouse,
    commodity and PIC. Regex metacharacters are literal and can never 500."""
    haystack = " ".join(str(v or "").lower() for v in (
        p["distribution_id"], p["status"], p["status_label"],
        p["priority"], p["priority_label"],
        p["destination"]["region_code"], p["destination"]["region_name"],
        p["destination"]["note"],
        p["source"]["warehouse_id"], p["source"]["warehouse_name"],
        p["commodity"]["item_sku"], p["commodity"]["item_name"],
        p["pic"]["email"], p["pic"]["name"], p["created_by"], p["note"],
    ))
    return needle in haystack


def _parse_date(raw, label):
    if raw is None or not str(raw).strip():
        return None
    txt = str(raw).strip()
    try:
        return datetime.fromisoformat(txt.replace("Z", "+00:00")).date()
    except ValueError:
        raise HTTPException(status_code=400,
                            detail=f"{label} bukan tanggal yang sah (format YYYY-MM-DD): {txt}")


# ------------------------------------------------------------------------ list
async def list_distributions(principal, q=None, region=None, status=None, sku=None,
                             priority=None, date_from=None, date_to=None):
    query = dict(geo_predicate(principal))
    rows = await db.distributions.find(query, {"_id": 0}).to_list(3000)
    now = datetime.now(timezone.utc)
    projected = [_project(d, now) for d in rows]

    known_regions = {r["code"] for r in await _regions_in_scope(principal)}
    all_region_codes = {p["destination"]["region_code"] for p in projected} | known_regions
    known_skus = {i["sku"] for i in await db.items.find({}, {"_id": 0, "sku": 1}).to_list(500)}
    all_skus = known_skus | {p["commodity"]["item_sku"] for p in projected}
    # a legacy row with a missing code must not poison the allowed vocabulary
    # (sorted() on a set containing None raises, which would surface as a 500)
    all_region_codes = {c for c in all_region_codes if c}
    all_skus = {s for s in all_skus if s}

    needle = (q or "").strip().lower() or None
    f_region = _multi(region, all_region_codes, "Wilayah")
    f_status = _multi(status, set(STATUSES), "Status")
    f_sku = _multi(sku, all_skus, "Komoditas/SKU")
    f_priority = _multi(priority, set(PRIORITIES), "Prioritas")
    d_from = _parse_date(date_from, "Tanggal mulai")
    d_to = _parse_date(date_to, "Tanggal akhir")
    if d_from and d_to and d_from > d_to:
        raise HTTPException(status_code=400,
                            detail="Tanggal mulai tidak boleh melewati tanggal akhir")

    def keep(p):
        if needle and not _matches_query(p, needle):
            return False
        if f_region and p["destination"]["region_code"] not in f_region:
            return False
        if f_status and p["status"] not in f_status:
            return False
        if f_sku and (p["commodity"]["item_sku"] or "").upper() not in f_sku:
            return False
        if f_priority and p["priority"] not in f_priority:
            return False
        if d_from or d_to:
            created = _parse_iso(p["created_at"])
            if created is None:
                return False
            day = created.date()
            if d_from and day < d_from:
                return False
            if d_to and day > d_to:
                return False
        return True

    items = [p for p in projected if keep(p)]
    # monitoring queue order: active first, earliest stage first, then priority,
    # delayed ahead of on-time, newest first
    p_rank = {p: n for n, p in enumerate(PRIORITIES)}
    s_rank = {s: n for n, s in enumerate(STATUSES)}
    items.sort(key=lambda p: (p["is_final"], s_rank.get(p["status"], 9),
                             not p["is_delayed"], p_rank.get(p["priority"], 9),
                             p["created_at"] or ""))
    return {
        "items": items,
        "count": len(items),
        "total": len(projected),
        "summary": _summary(projected),
        "filtered_summary": _summary(items),
        "filters": {
            "q": needle, "region": f_region, "status": f_status, "sku": f_sku,
            "priority": f_priority,
            "date_from": d_from.isoformat() if d_from else None,
            "date_to": d_to.isoformat() if d_to else None,
        },
        "catalogue": await _catalogue(principal),
        "is_demo": any(p["is_demo"] for p in projected),
    }


# ---------------------------------------------------------------------- detail
async def _require_order(principal, dist_id):
    q = {"public_id": dist_id}
    q.update(geo_predicate(principal))
    doc = await db.distributions.find_one(q, {"_id": 0})
    if not doc:
        raise HTTPException(status_code=404,
                            detail="Distribusi tidak ditemukan pada cakupan Anda")
    return doc


async def get_distribution(principal, dist_id):
    doc = await _require_order(principal, dist_id)
    out = _project(doc)
    history = list(doc.get("history") or [])
    out["history"] = list(reversed(history))           # newest first
    out["history_count"] = len(history)
    out["allowed_next"] = [
        {"status": s, "label": STATUS_LABEL.get(s, s),
         "perm": TRANSITION_PERM.get(s),
         "permitted": TRANSITION_PERM.get(s) in (principal.get("permissions") or [])}
        for s in FLOW.get(doc.get("status", "DRAFT"), [])
    ]
    # informational only — BL-09 never mutates inventory
    bal = await db.stock_balances.find_one(
        {"warehouse_id": doc.get("source_warehouse_id"), "item_sku": doc.get("item_sku")},
        {"_id": 0})
    on_hand = int(bal.get("qty_on_hand") or 0) if bal else 0
    reserved = int(bal.get("qty_reserved") or 0) if bal else 0
    out["source_stock"] = {
        "qty_on_hand": on_hand, "qty_reserved": reserved,
        "qty_available": max(0, on_hand - reserved),
        "sufficient": max(0, on_hand - reserved) >= int(doc.get("qty") or 0),
    }
    can_audit = "audit.view" in (principal.get("permissions") or [])
    out["audit_visible"] = can_audit
    out["audit"] = []
    if can_audit:
        rows = await db.audit_log.find(
            {"entity": "distribution", "entity_id": dist_id}, {"_id": 0}
        ).sort("seq", -1).to_list(200)
        out["audit"] = rows
    return out


# ---------------------------------------------------------------------- create
async def create_distribution(principal, body):
    region = (body.region_code or "").strip()
    scope = principal.get("geo_scope") or []
    if not region:
        raise HTTPException(status_code=400, detail="Wilayah tujuan wajib diisi")
    reg = await db.regions.find_one({"code": region}, {"_id": 0})
    if not reg:
        raise HTTPException(status_code=400, detail=f"Wilayah tujuan tidak dikenal: {region}")
    if "*" not in scope and region not in scope:
        raise HTTPException(status_code=403, detail="Wilayah tujuan di luar cakupan Anda")

    wh = await db.warehouses.find_one({"public_id": (body.source_warehouse_id or "").strip()}, {"_id": 0})
    if not wh:
        raise HTTPException(status_code=400,
                            detail=f"Gudang sumber tidak ditemukan: {body.source_warehouse_id}")

    sku = (body.item_sku or "").strip().upper()
    item = await db.items.find_one({"sku": sku}, {"_id": 0})
    if not item:
        raise HTTPException(status_code=400, detail=f"SKU tidak ditemukan di master: {body.item_sku}")

    try:
        qty = int(body.qty)
    except (TypeError, ValueError):
        raise HTTPException(status_code=400, detail="Jumlah harus berupa angka bulat")
    if qty <= 0:
        raise HTTPException(status_code=400, detail="Jumlah harus lebih besar dari 0")

    priority = (body.priority or "NORMAL").strip().upper()
    if priority not in PRIORITIES:
        raise HTTPException(
            status_code=400,
            detail=f"Prioritas tidak dikenal: {body.priority}. Pilihan: {', '.join(PRIORITIES)}")

    pic_email = (getattr(body, "pic_email", None) or principal["email"]).strip().lower()
    pic = await db.users.find_one({"email": pic_email}, {"_id": 0, "email": 1, "name": 1})
    if not pic:
        raise HTTPException(status_code=400, detail=f"PIC/operator tidak ditemukan: {pic_email}")

    now = NOW()
    pid = await next_public_id("DST")
    doc = {
        "public_id": pid,
        "region_code": region, "dest_region": region, "dest_region_name": reg["name"],
        "dest_note": (getattr(body, "dest_note", None) or "").strip() or None,
        "source_warehouse_id": wh["public_id"], "source_warehouse_name": wh["name"],
        "source_region_code": wh.get("region_code"),
        "item_sku": sku, "item_name": item["name"], "item_uom": item.get("uom"),
        "qty": qty, "priority": priority, "status": "DRAFT",
        "pic_email": pic["email"], "pic_name": pic.get("name"),
        "created_by": principal["email"], "created_at": now, "updated_at": now,
        "sla_hours": SLA_HOURS[priority], "due_at": _due_at(now, priority),
        "note": (getattr(body, "note", None) or "").strip() or None,
        "history": [{"from": None, "to": "DRAFT", "by": principal["email"],
                     "at": now, "note": (getattr(body, "note", None) or "").strip() or None,
                     "action": "distribution.create"}],
        "is_demo": False,
    }
    for f in ("approved_by", "approved_at", "dispatched_by", "dispatched_at",
              "in_transit_by", "in_transit_at", "delivered_by", "delivered_at",
              "verified_by", "verified_at"):
        doc[f] = None
    await db.distributions.insert_one(dict(doc))
    await audit(principal, "distribution.create", "distribution", pid, {
        "region": region, "source_warehouse": wh["public_id"], "item_sku": sku,
        "qty": qty, "priority": priority, "status": "DRAFT", "pic": pic["email"],
    })
    return await get_distribution(principal, pid)


# ------------------------------------------------------------------ transition
async def transition(principal, dist_id, to_status, note=None):
    doc = await _require_order(principal, dist_id)
    current = doc.get("status", "DRAFT")
    target = (to_status or "").strip().upper()

    if target not in STATUSES:
        raise HTTPException(
            status_code=400,
            detail=f"Status tujuan tidak dikenal: {to_status}. Pilihan: {', '.join(STATUSES)}")
    allowed = FLOW.get(current, [])
    if not allowed:
        raise HTTPException(
            status_code=400,
            detail=f"Distribusi {dist_id} sudah {STATUS_LABEL[current]} (final) dan tidak dapat diubah lagi")
    if target == current:
        raise HTTPException(status_code=400,
                            detail=f"Distribusi {dist_id} sudah berstatus {STATUS_LABEL[current]}")
    if target not in allowed:
        raise HTTPException(
            status_code=400,
            detail=(f"Transisi tidak sah: {current} → {target}. "
                    f"Dari {STATUS_LABEL[current]} hanya boleh ke {', '.join(allowed)}"))

    need = TRANSITION_PERM[target]
    if need not in (principal.get("permissions") or []):
        raise HTTPException(
            status_code=403,
            detail=f"Aksi ini memerlukan izin {need}")

    now = NOW()
    by_field, at_field = STAGE_FIELDS[target]
    clean_note = (note or "").strip() or None
    entry = {"from": current, "to": target, "by": principal["email"], "at": now,
             "note": clean_note, "action": AUDIT_ACTION[target]}
    await db.distributions.update_one(
        {"public_id": dist_id},
        {"$set": {"status": target, "updated_at": now,
                  by_field: principal["email"], at_field: now},
         "$push": {"history": entry}})
    await audit(principal, AUDIT_ACTION[target], "distribution", dist_id, {
        "from_status": current, "to_status": target, "note": clean_note,
        "region": doc.get("region_code"), "item_sku": doc.get("item_sku"),
        "qty": doc.get("qty"), "priority": doc.get("priority"),
        "source_warehouse": doc.get("source_warehouse_id"),
        "required_perm": need,
    })
    return await get_distribution(principal, dist_id)


# ------------------------------------------------------------------- indexes
async def ensure_indexes():
    try:
        await db.distributions.create_index("public_id", unique=True)
    except Exception:
        pass
    for field in ("region_code", "status", "item_sku", "priority", "created_at"):
        try:
            await db.distributions.create_index(field)
        except Exception:
            pass