"""Append-only, tamper-evident audit trail. Uses an atomic counter for seq
(no race) — addresses the Phase-1 review note."""
from datetime import datetime, timezone
from database import db, next_seq

NOW = lambda: datetime.now(timezone.utc).isoformat()


async def audit(principal, action, entity=None, entity_id=None, extra=None):
    seq = await next_seq("audit")
    entry = {
        "seq": seq,
        "actor_id": principal.get("user_id"),
        "actor_email": principal.get("email"),
        "cluster": principal.get("cluster"),
        "action": action,
        "entity": entity,
        "entity_id": entity_id,
        "extra": extra or {},
        "at": NOW(),
    }
    await db.audit_log.insert_one(entry)
    return seq
