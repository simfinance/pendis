"""BL-01 — Real-time CRITICAL alert notification (Phase 3).

Dispatch is derived from the existing Phase 5 alert rule engine: every OPEN
CRITICAL alert produces exactly one notification per condition, identified by a
stable `dedupe_key` backed by a unique index (uncontrolled duplicates are
impossible even under concurrent evaluation). Recipients are resolved
server-side from cluster permission (`notification.view`) intersected with the
user's geographic scope, so a notification can never widen a user's scope.
Delivery is real-time via SSE with a polling fallback: the stored notification
is the source of truth, so if the stream is unavailable the client still sees
it on the next poll. Every dispatch/read is audited.
"""
import asyncio
import json
import re
from datetime import datetime, timezone

from pymongo.errors import DuplicateKeyError

from audit_service import audit
from config import CLUSTERS, perms_for
from database import db, geo_predicate, next_public_id

NOW = lambda: datetime.now(timezone.utc).isoformat()

NOTIFY_PERM = "notification.view"
STREAM_POLL_SECONDS = 3
HEARTBEAT_SECONDS = 15

_SYSTEM = {"user_id": None, "email": "system", "cluster": "SYSTEM"}


SEVERITIES = ("CRITICAL", "WARNING", "INFO")
STATUSES = ("OPEN", "RESOLVED")
HISTORY_PAGE_SIZE = 20
HISTORY_PAGE_SIZE_MAX = 100


async def ensure_indexes():
    await db.notifications.create_index("dedupe_key", unique=True)
    await db.notifications.create_index([("created_at", -1)])
    await db.notifications.create_index("target_emails")
    # BL-07: history filtering/pagination
    await db.notifications.create_index([("severity", 1), ("created_at", -1)])
    await db.notifications.create_index([("status", 1), ("created_at", -1)])


def _bad_request(detail):
    from fastapi import HTTPException
    raise HTTPException(status_code=400, detail=detail)


def parse_severities(raw, field="severity"):
    """Accept None, a comma-separated string or a list. Returns a validated list
    (empty list == no filter). Unknown values are rejected (400), never ignored."""
    if raw is None:
        return []
    values = raw if isinstance(raw, list) else str(raw).split(",")
    out = []
    for v in values:
        v = str(v).strip().upper()
        if not v:
            continue
        if v == "ALL":
            return []
        if v not in SEVERITIES:
            _bad_request(f"Nilai {field} tidak dikenal: '{v}'. Pilihan: {', '.join(SEVERITIES)}")
        if v not in out:
            out.append(v)
    return out


def parse_statuses(raw):
    if raw is None:
        return []
    values = raw if isinstance(raw, list) else str(raw).split(",")
    out = []
    for v in values:
        v = str(v).strip().upper()
        if not v:
            continue
        if v == "ALL":
            return []
        if v not in STATUSES:
            _bad_request(f"Nilai status tidak dikenal: '{v}'. Pilihan: {', '.join(STATUSES)}")
        if v not in out:
            out.append(v)
    return out


def _clusters_with_notify():
    return [c for c in CLUSTERS if NOTIFY_PERM in perms_for(c)]


async def _recipients(region_code):
    """Users allowed to receive an alert for `region_code`: cluster must carry
    notification.view and the user's geographic scope must cover the region."""
    users = await db.users.find(
        {"$or": [{"cluster": {"$in": _clusters_with_notify()}}, {"is_superadmin": True}]},
        {"_id": 0, "email": 1, "cluster": 1, "geo_scope": 1, "is_superadmin": 1},
    ).to_list(1000)
    out = []
    for u in users:
        scope = u.get("geo_scope") or ["*"]
        if "*" in scope or region_code in scope:
            out.append(u["email"])
    return sorted(set(out))


def _title(alert):
    return {
        "STOCK_SHORTAGE": "Kekurangan stok kritis",
        "WAREHOUSE_READINESS": "Kesiapan gudang kritis",
        "RISK_OPEN": "Risiko kritis terbuka",
    }.get(alert.get("rule_code"), "Peringatan kritis")


async def dispatch(actor_email="system", severities=("CRITICAL",)):
    """Create notifications for current OPEN alerts of `severities` (idempotent)
    and resolve notifications of those severities whose condition no longer holds.

    Default is CRITICAL-only, preserving the BL-01 contract. The resolve sweep is
    scoped to the dispatched severities so dispatching one severity can never
    resolve notifications belonging to another.
    """
    sev = [s for s in severities if s in SEVERITIES] or ["CRITICAL"]
    criticals = await db.alerts.find(
        {"severity": {"$in": sev}, "status": "OPEN"}, {"_id": 0}).to_list(2000)

    created, duplicates = 0, 0
    live_keys = []
    for a in criticals:
        severity = a.get("severity", "CRITICAL")
        key = f"{a.get('rule_key') or a.get('rule_code')}|{severity}"
        live_keys.append(key)
        targets = await _recipients(a.get("region_code"))
        pid = await next_public_id("NOTIF")
        doc = {
            "public_id": pid,
            "dedupe_key": key,
            "severity": severity,
            "title": _title(a),
            "message": a.get("message"),
            "rule_code": a.get("rule_code"),
            "rule_key": a.get("rule_key"),
            "alert_source": a.get("source", "RULE_ENGINE"),
            "region_code": a.get("region_code"),
            "context": a.get("meta") or {},
            "reference": {"entity": "alert", "rule_key": a.get("rule_key"), "route": "/intelijen"},
            "target_emails": targets,
            "status": "OPEN",
            "read_by": [],
            "created_at": NOW(),
            "last_seen_at": NOW(),
            "delivery": {"realtime": True, "channels": ["SSE", "POLL"]},
            "classification": "INTERNAL",
        }
        try:
            await db.notifications.insert_one(doc)
            created += 1
        except DuplicateKeyError:
            duplicates += 1
            await db.notifications.update_one(
                {"dedupe_key": key},
                {"$set": {"last_seen_at": NOW(), "status": "OPEN",
                          "message": a.get("message"), "target_emails": targets}})

    res = await db.notifications.update_many(
        {"status": "OPEN", "severity": {"$in": sev}, "dedupe_key": {"$nin": live_keys}},
        {"$set": {"status": "RESOLVED", "resolved_at": NOW()}})
    resolved = res.modified_count

    result = {"critical_alerts": len(criticals), "created": created,
              "deduplicated": duplicates, "resolved": resolved,
              "severities": sev, "at": NOW()}
    await audit({**_SYSTEM, "email": actor_email}, "notification.dispatch",
                "notifications", None, result)
    return result


async def dispatch_critical(actor_email="system"):
    """Backward-compatible BL-01 entry point (CRITICAL only)."""
    return await dispatch(actor_email, severities=("CRITICAL",))


def _mine(principal):
    q = {"target_emails": principal["email"]}
    q.update(geo_predicate(principal))
    return q


def _shape(n, principal):
    """Recipient-facing projection: never leak the full recipient roster."""
    out = {k: v for k, v in n.items() if k not in ("target_emails", "read_by")}
    out["recipient_count"] = len(n.get("target_emails") or [])
    out["is_read"] = principal["email"] in (n.get("read_by") or [])
    return out


async def _severity_counts(principal, base=None):
    """Per-severity rollup over the caller's scope (drives the BL-05 filter chips).

    `unread` is unread AND still OPEN, matching the bell badge / `unread_count`;
    `unread_all` also counts unread items whose condition has been RESOLVED.
    """
    q = dict(base or _mine(principal))
    rows = await db.notifications.find(
        q, {"_id": 0, "severity": 1, "read_by": 1, "status": 1}).to_list(2000)
    out = {s: {"total": 0, "unread": 0, "unread_all": 0} for s in SEVERITIES}
    for n in rows:
        s = n.get("severity")
        if s not in out:
            out[s] = {"total": 0, "unread": 0, "unread_all": 0}
        out[s]["total"] += 1
        if principal["email"] not in (n.get("read_by") or []):
            out[s]["unread_all"] += 1
            if n.get("status") == "OPEN":
                out[s]["unread"] += 1
    return out


async def list_notifications(principal, unread_only=False, severity=None, limit=50):
    """BL-01 list + BL-05 severity filter. `severity` accepts a comma list or list."""
    sev = parse_severities(severity)
    q = _mine(principal)
    if sev:
        q["severity"] = {"$in": sev}
    rows = await db.notifications.find(q, {"_id": 0}) \
        .sort("created_at", -1).to_list(limit)
    items = [_shape(n, principal) for n in rows]
    if unread_only:
        items = [n for n in items if not n["is_read"]]
    unread = len([n for n in items if not n["is_read"] and n["status"] == "OPEN"]) if unread_only \
        else len([n for n in rows if principal["email"] not in (n.get("read_by") or [])
                  and n.get("status") == "OPEN"])
    return {"items": items, "count": len(items), "unread_count": unread,
            "severity_filter": sev, "severity_counts": await _severity_counts(principal),
            "realtime": True, "fallback": "POLL"}


async def mark_read(principal, notif_id):
    q = _mine(principal)
    q["public_id"] = notif_id
    n = await db.notifications.find_one(q, {"_id": 0})
    if not n:
        from fastapi import HTTPException
        raise HTTPException(status_code=404, detail="Notifikasi tidak ditemukan pada cakupan Anda")
    if principal["email"] not in (n.get("read_by") or []):
        await db.notifications.update_one(
            {"public_id": notif_id}, {"$addToSet": {"read_by": principal["email"]}})
        await audit(principal, "notification.read", "notification", notif_id,
                    {"severity": n.get("severity"), "rule_key": n.get("rule_key")})
    return {"public_id": notif_id, "is_read": True}


# ---------- BL-05: mark all as read ----------
async def mark_all_read(principal, severity=None):
    """Mark every in-scope notification as read for this user. Idempotent: a
    second call marks 0. Optionally scoped to the severity filter currently
    applied in the UI so 'mark all read' never touches what the user cannot see.
    """
    sev = parse_severities(severity)
    q = _mine(principal)
    q["read_by"] = {"$ne": principal["email"]}
    if sev:
        q["severity"] = {"$in": sev}
    rows = await db.notifications.find(q, {"_id": 0, "public_id": 1, "severity": 1}).to_list(5000)
    ids = [r["public_id"] for r in rows]
    marked = 0
    if ids:
        res = await db.notifications.update_many(
            {"public_id": {"$in": ids}}, {"$addToSet": {"read_by": principal["email"]}})
        marked = res.modified_count
    by_sev = {}
    for r in rows:
        by_sev[r.get("severity")] = by_sev.get(r.get("severity"), 0) + 1
    remaining = await db.notifications.count_documents(
        {**_mine(principal), "read_by": {"$ne": principal["email"]}, "status": "OPEN"})
    result = {"marked": marked, "by_severity": by_sev, "severity_filter": sev,
              "ids": ids[:50], "unread_count": remaining}
    if marked:
        await audit(principal, "notification.read_all", "notifications", None,
                    {"marked": marked, "by_severity": by_sev, "severity_filter": sev})
    return result


# ---------- BL-07: notification history ----------
def _parse_day(raw, field, end_of_day=False):
    """Accept YYYY-MM-DD or a full ISO timestamp. Returns a comparable ISO string
    (documents store UTC ISO strings, so lexicographic comparison is exact)."""
    if raw is None or str(raw).strip() == "":
        return None
    s = str(raw).strip()
    try:
        if len(s) == 10:
            datetime.strptime(s, "%Y-%m-%d")
            return f"{s}T23:59:59.999999+00:00" if end_of_day else f"{s}T00:00:00+00:00"
        dt = datetime.fromisoformat(s.replace("Z", "+00:00"))
        if dt.tzinfo is None:
            dt = dt.replace(tzinfo=timezone.utc)
        return dt.astimezone(timezone.utc).isoformat()
    except ValueError:
        _bad_request(f"Format {field} tidak valid: '{raw}'. Gunakan YYYY-MM-DD atau ISO-8601.")


def _escape_regex(s):
    return re.sub(r"([.^$*+?()\[\]{}|\\])", r"\\\1", s)


async def history(principal, q=None, severity=None, status=None, read=None,
                  date_from=None, date_to=None, page=1, page_size=HISTORY_PAGE_SIZE):
    """Searchable, date-filtered, paginated notification history for the caller's
    scope. Geo + recipient scope is always enforced server-side; filters can only
    narrow what the user is already entitled to see."""
    sev = parse_severities(severity)
    sts = parse_statuses(status)

    try:
        page = int(page)
        page_size = int(page_size)
    except (TypeError, ValueError):
        _bad_request("page dan page_size harus berupa angka")
    if page < 1:
        _bad_request("page minimal 1")
    if page_size < 1 or page_size > HISTORY_PAGE_SIZE_MAX:
        _bad_request(f"page_size harus antara 1 dan {HISTORY_PAGE_SIZE_MAX}")

    frm = _parse_day(date_from, "date_from")
    to = _parse_day(date_to, "date_to", end_of_day=True)
    if frm and to and frm > to:
        _bad_request("date_from tidak boleh melebihi date_to")

    read_filter = None
    if read is not None and str(read).strip() != "" and str(read).lower() != "all":
        rl = str(read).strip().lower()
        if rl in ("true", "read", "1", "yes"):
            read_filter = True
        elif rl in ("false", "unread", "0", "no"):
            read_filter = False
        else:
            _bad_request("Nilai read tidak dikenal. Gunakan read | unread | all")

    query = _mine(principal)
    if sev:
        query["severity"] = {"$in": sev}
    if sts:
        query["status"] = {"$in": sts}
    if frm or to:
        rng = {}
        if frm:
            rng["$gte"] = frm
        if to:
            rng["$lte"] = to
        query["created_at"] = rng
    if read_filter is True:
        query["read_by"] = principal["email"]
    elif read_filter is False:
        query["read_by"] = {"$ne": principal["email"]}

    term = (q or "").strip()
    if term:
        rx = {"$regex": _escape_regex(term), "$options": "i"}
        query["$and"] = query.get("$and", []) + [{"$or": [
            {"title": rx}, {"message": rx}, {"rule_code": rx},
            {"public_id": rx}, {"region_code": rx},
        ]}]

    total = await db.notifications.count_documents(query)
    total_pages = max(1, -(-total // page_size))
    rows = await db.notifications.find(query, {"_id": 0}) \
        .sort("created_at", -1).skip((page - 1) * page_size).limit(page_size).to_list(page_size)

    return {
        "items": [_shape(n, principal) for n in rows],
        "count": len(rows),
        "page": page,
        "page_size": page_size,
        "total": total,
        "total_pages": total_pages,
        "has_next": page < total_pages,
        "has_prev": page > 1,
        "unread_count": await db.notifications.count_documents(
            {**_mine(principal), "read_by": {"$ne": principal["email"]}, "status": "OPEN"}),
        "severity_counts": await _severity_counts(principal),
        "filters": {"q": term or None, "severity": sev, "status": sts,
                    "read": read_filter, "date_from": frm, "date_to": to},
    }


async def event_stream(principal):
    """SSE generator. Emits notifications created after the connection opened;
    the client keeps the REST list as the authoritative fallback."""
    cursor_at = NOW()
    yield f"event: ready\ndata: {json.dumps({'at': cursor_at})}\n\n"
    idle = 0
    while True:
        q = _mine(principal)
        q["created_at"] = {"$gt": cursor_at}
        q["status"] = "OPEN"
        rows = await db.notifications.find(q, {"_id": 0}).sort("created_at", 1).to_list(50)
        for n in rows:
            cursor_at = n["created_at"]
            yield f"event: notification\ndata: {json.dumps(_shape(n, principal))}\n\n"
        idle = 0 if rows else idle + STREAM_POLL_SECONDS
        if idle >= HEARTBEAT_SECONDS:
            idle = 0
            yield f": heartbeat {NOW()}\n\n"
        await asyncio.sleep(STREAM_POLL_SECONDS)
