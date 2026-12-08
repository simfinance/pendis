"""Alert Rules Engine (D15). Evaluates deterministic rules against live data
and generates/updates alerts. Engine-managed alerts carry source='RULE_ENGINE'
and a stable rule_key so re-evaluation is fully idempotent (previous engine
alerts are cleared then regenerated). Seed alerts (no source) are untouched.
Every generated alert carries region_code so reads stay geo-scoped.

Phase 3 / BL-03: rule thresholds are ADMIN-CONFIGURABLE. The versioned
`alert_config` collection holds one document per (rule_code, version); the
highest version is the live config. Version 1 is seeded with the original
constants so behaviour is unchanged at cutover. evaluate() reads thresholds
from config (never constants). Severities supported: CRITICAL / WARNING /
INFO (INFO band disabled by default, opt-in via config). Every config change
is audited with before/after and produces a new version (reversible)."""
from datetime import datetime, timezone

from fastapi import HTTPException

from database import db, geo_predicate

NOW = lambda: datetime.now(timezone.utc).isoformat()

# Rule catalogue (shown in the UI for transparency) — desc is generated
# dynamically from the live thresholds so it always reflects the config.
RULES = [
    {"code": "STOCK_SHORTAGE", "name": "Kekurangan Stok Kritis", "category": "STOCK"},
    {"code": "WAREHOUSE_READINESS", "name": "Kesiapan Gudang Rendah", "category": "WAREHOUSE"},
    {"code": "RISK_OPEN", "name": "Risiko Terbuka Tinggi", "category": "RISK"},
]

# Original constants → seeded as version 1 (cutover-invariant defaults).
# kind "below": severity when metric < threshold (stock ratio %, readiness score)
# kind "at_or_above": severity when metric >= threshold (risk score)
DEFAULT_THRESHOLDS = {
    "STOCK_SHORTAGE": {"kind": "below", "critical": 40, "warning": 70, "info": None, "unit": "%"},
    "WAREHOUSE_READINESS": {"kind": "below", "critical": 55, "warning": 65, "info": None, "unit": "skor"},
    "RISK_OPEN": {"kind": "at_or_above", "critical": 80, "warning": 70, "info": None, "unit": "skor"},
}

RULE_CODES = set(DEFAULT_THRESHOLDS)


def _describe(code, t):
    """Human-readable, live-threshold description for the rules catalogue."""
    parts = [f"CRITICAL {'<' if t['kind'] == 'below' else '≥'}{t['critical']}{t['unit']}",
             f"WARNING {'<' if t['kind'] == 'below' else '≥'}{t['warning']}{t['unit']}"]
    if t.get("info") is not None:
        parts.append(f"INFO {'<' if t['kind'] == 'below' else '≥'}{t['info']}{t['unit']}")
    return ", ".join(parts) + "."


async def ensure_config():
    """Seed version 1 with the original defaults so cutover is behaviour-neutral."""
    for code, t in DEFAULT_THRESHOLDS.items():
        exists = await db.alert_config.find_one({"rule_code": code}, {"_id": 1})
        if not exists:
            await db.alert_config.insert_one({
                "rule_code": code, "version": 1,
                "thresholds": {k: v for k, v in t.items() if k != "kind"},
                "effective_at": NOW(), "updated_by": "system",
                "note": "Ambang bawaan (versi awal)", "is_demo": True})


async def get_config(rule_code):
    """Live thresholds for a rule (latest version), falling back to defaults."""
    doc = await db.alert_config.find_one(
        {"rule_code": rule_code}, {"_id": 0}, sort=[("version", -1)])
    base = DEFAULT_THRESHOLDS.get(rule_code)
    if not base:
        return None
    if not doc:
        return dict(base)
    t = dict(base)
    t.update(doc.get("thresholds") or {})
    return t


def _validate_thresholds(rule_code, thresholds):
    """Band sanity checks — rejects nonsensical configs with 400."""
    base = DEFAULT_THRESHOLDS.get(rule_code)
    if not base:
        raise HTTPException(status_code=404, detail=f"Aturan {rule_code} tidak dikenal")
    if not isinstance(thresholds, dict):
        raise HTTPException(status_code=400, detail="Thresholds harus berupa objek")
    try:
        crit = float(thresholds.get("critical"))
        warn = float(thresholds.get("warning"))
    except (TypeError, ValueError):
        raise HTTPException(status_code=400, detail="Ambang CRITICAL dan WARNING wajib berupa angka")
    info_raw = thresholds.get("info")
    info = None
    if info_raw is not None and info_raw != "":
        try:
            info = float(info_raw)
        except (TypeError, ValueError):
            raise HTTPException(status_code=400, detail="Ambang INFO harus angka atau kosong")
    for label, val in (("CRITICAL", crit), ("WARNING", warn), ("INFO", info)):
        if val is not None and not (0 <= val <= 100):
            raise HTTPException(status_code=400, detail=f"Ambang {label} harus dalam rentang 0–100")
    # band ordering: CRITICAL must be strictly stricter than WARNING, WARNING stricter than INFO
    if base["kind"] == "below":
        if not crit < warn:
            raise HTTPException(status_code=400,
                                detail="Untuk aturan 'di bawah ambang', CRITICAL harus lebih kecil dari WARNING")
        if info is not None and not warn < info:
            raise HTTPException(status_code=400,
                                detail="Untuk aturan 'di bawah ambang', WARNING harus lebih kecil dari INFO")
    else:
        if not crit > warn:
            raise HTTPException(status_code=400,
                                detail="Untuk aturan 'skor minimum', CRITICAL harus lebih besar dari WARNING")
        if info is not None and not warn > info:
            raise HTTPException(status_code=400,
                                detail="Untuk aturan 'skor minimum', WARNING harus lebih besar dari INFO")
    return {"critical": crit, "warning": warn, "info": info}


async def list_rule_configs():
    """Config view for the UI: current thresholds + version metadata per rule."""
    out = []
    for r in RULES:
        code = r["code"]
        t = await get_config(code)
        current = await db.alert_config.find_one(
            {"rule_code": code}, {"_id": 0}, sort=[("version", -1)])
        history = await db.alert_config.find(
            {"rule_code": code},
            {"_id": 0, "rule_code": 1, "version": 1, "effective_at": 1, "updated_by": 1, "note": 1}
        ).sort("version", -1).to_list(10)
        out.append({
            "code": code, "name": r["name"], "category": r["category"],
            "kind": t["kind"], "unit": t["unit"],
            "thresholds": {"critical": t["critical"], "warning": t["warning"], "info": t.get("info")},
            "desc": _describe(code, t),
            "version": current["version"] if current else 0,
            "effective_at": current["effective_at"] if current else None,
            "updated_by": current["updated_by"] if current else None,
            "history": history,
        })
    return {"items": out, "is_demo": True}


async def update_config(principal, rule_code, thresholds, note=None):
    """Create a new config version (never mutates history — reversible)."""
    clean = _validate_thresholds(rule_code, thresholds)
    before = await get_config(rule_code)
    current = await db.alert_config.find_one(
        {"rule_code": rule_code}, {"_id": 0}, sort=[("version", -1)])
    version = (current["version"] if current else 0) + 1
    doc = {"rule_code": rule_code, "version": version, "thresholds": clean,
           "effective_at": NOW(), "updated_by": principal["email"],
           "note": note, "previous_version": version - 1, "is_demo": True}
    await db.alert_config.insert_one(doc)
    doc.pop("_id", None)
    after = await get_config(rule_code)
    return {"config": doc,
            "before": {"critical": before["critical"], "warning": before["warning"], "info": before.get("info")},
            "after": {"critical": after["critical"], "warning": after["warning"], "info": after.get("info")}}


def _severity(kind, metric, t):
    """Classify a metric against live thresholds. None = below INFO band (no alert)."""
    if kind == "below":
        if metric < t["critical"]:
            return "CRITICAL"
        if metric < t["warning"]:
            return "WARNING"
        if t.get("info") is not None and metric < t["info"]:
            return "INFO"
        return None
    # at_or_above
    if metric >= t["critical"]:
        return "CRITICAL"
    if metric >= t["warning"]:
        return "WARNING"
    if t.get("info") is not None and metric >= t["info"]:
        return "INFO"
    return None


def _alert(rule_code, rule_key, severity, region_code, message, meta):
    return {
        "rule_code": rule_code, "rule_key": rule_key, "severity": severity,
        "region_code": region_code, "message": message, "meta": meta,
        "status": "OPEN", "source": "RULE_ENGINE", "auto": True,
        "evaluated_at": NOW(), "is_demo": True, "classification": "INTERNAL",
    }


async def evaluate(actor_email="system"):
    """Re-run all rules over live demo data. Idempotent: clears prior engine
    alerts and regenerates the current set. Thresholds come from the live
    (admin-configurable) config — never constants."""
    await db.alerts.delete_many({"source": "RULE_ENGINE"})
    generated = []

    t_stock = await get_config("STOCK_SHORTAGE")
    t_wh = await get_config("WAREHOUSE_READINESS")
    t_risk = await get_config("RISK_OPEN")

    # Rule 1 — stock shortage vs national standard
    balances = await db.stock_balances.find({"is_demo": True}, {"_id": 0}).to_list(5000)
    for b in balances:
        std = b.get("standard") or 0
        if not std:
            continue
        avail = b["qty_on_hand"] - b.get("qty_reserved", 0)
        ratio = avail / std
        sev = _severity("below", ratio * 100, t_stock)
        if sev:
            generated.append(_alert(
                "STOCK_SHORTAGE", f"STOCK:{b['warehouse_id']}:{b['item_sku']}", sev, b["region_code"],
                f"{b['item_name']} di {b['warehouse_name']} hanya {round(ratio * 100)}% dari standar nasional",
                {"item_sku": b["item_sku"], "warehouse_id": b["warehouse_id"], "ratio_pct": round(ratio * 100)}))

    # Rule 2 — warehouse readiness
    warehouses = await db.warehouses.find({"is_demo": True}, {"_id": 0}).to_list(500)
    for w in warehouses:
        r = w.get("readiness", 100)
        sev = _severity("below", r, t_wh)
        if sev:
            generated.append(_alert(
                "WAREHOUSE_READINESS", f"WH:{w['public_id']}", sev, w["region_code"],
                f"Kesiapan {w['name']} {r}% (di bawah ambang {t_wh['warning']}%)",
                {"warehouse_id": w["public_id"], "readiness": r}))

    # Rule 3 — open risks (incl. route risks)
    risks = await db.risks.find({"is_demo": True, "status": "OPEN"}, {"_id": 0}).to_list(500)
    for rk in risks:
        score = rk.get("score", 0)
        sev = _severity("at_or_above", score, t_risk)
        if sev:
            generated.append(_alert(
                "RISK_OPEN", f"RISK:{rk['public_id']}", sev, rk["region_code"],
                f"[{rk['category']}] {rk['note']} (skor {score})",
                {"risk_id": rk["public_id"], "score": score, "category": rk["category"]}))

    if generated:
        await db.alerts.insert_many(generated)
    return {"generated": len(generated), "evaluated_at": NOW(),
            "triggered_by": actor_email}


_SEV_ORDER = {"CRITICAL": 0, "WARNING": 1, "INFO": 2}


async def list_alerts(principal):
    rows = await db.alerts.find(geo_predicate(principal), {"_id": 0}).to_list(2000)
    rows.sort(key=lambda a: (_SEV_ORDER.get(a.get("severity"), 9), a.get("status") != "OPEN"))
    by_sev = {}
    for a in rows:
        by_sev[a["severity"]] = by_sev.get(a["severity"], 0) + 1
    # rules catalogue with LIVE thresholds (transparency for config changes)
    rules = []
    for r in RULES:
        t = await get_config(r["code"])
        rules.append({**r, "desc": _describe(r["code"], t),
                      "kind": t["kind"], "unit": t["unit"],
                      "thresholds": {"critical": t["critical"], "warning": t["warning"],
                                     "info": t.get("info")}})
    return {"items": rows, "count": len(rows), "by_severity": by_sev, "rules": rules, "is_demo": True}
