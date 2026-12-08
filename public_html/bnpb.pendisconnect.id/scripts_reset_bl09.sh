#!/usr/bin/env bash
# BL-09 — restore the Manajemen Distribusi demo baseline.
#
# Removes every non-demo (operator-created) distribution order plus its audit
# rows, then re-seeds the 12 DST-DEMO-0NN orders exactly as the backend does on
# startup. Safe to run repeatedly, and it does NOT restart any service.
set -euo pipefail
cd /app/backend

python3 - <<'PY'
import asyncio, os
from dotenv import load_dotenv
load_dotenv("/app/backend/.env")

async def main():
    from database import db
    from seed import _seed_distributions

    ids = [d["public_id"] async for d in db.distributions.find(
        {"is_demo": {"$ne": True}}, {"public_id": 1})]
    if ids:
        await db.distributions.delete_many({"is_demo": {"$ne": True}})
        await db.audit_log.delete_many(
            {"entity": "distribution", "entity_id": {"$in": ids}})
    # also drop audit rows belonging to demo orders so the trail starts clean
    await db.audit_log.delete_many(
        {"entity": "distribution", "entity_id": {"$regex": "^DST-DEMO-"}})

    await _seed_distributions()

    total = await db.distributions.count_documents({})
    demo = await db.distributions.count_documents({"is_demo": True})
    print(f"removed {len(ids)} operator order(s): {ids}")
    print(f"distributions now: {total} total / {demo} demo")
    for status in ("DRAFT", "APPROVED", "DISPATCHED", "IN_TRANSIT", "DELIVERED", "VERIFIED"):
        n = await db.distributions.count_documents({"is_demo": True, "status": status})
        print(f"  {status:<11} {n}")

asyncio.run(main())
PY
echo "BL-09 demo baseline restored."
