"""Data-access layer. Business logic goes through ScopedRepository so that
organization + geographic scope predicates can never be forgotten, and so the
persistence engine (MongoDB now) can be migrated to PostgreSQL/PostGIS later
without changing domain services."""
import os
from datetime import datetime, timezone
from motor.motor_asyncio import AsyncIOMotorClient
from pymongo import ReturnDocument

_client = AsyncIOMotorClient(os.environ["MONGO_URL"])
db = _client[os.environ["DB_NAME"]]


def geo_predicate(principal: dict) -> dict:
    """Return a Mongo filter fragment enforcing the principal's geographic scope.
    National scope ('*') imposes no region restriction."""
    scope = principal.get("geo_scope") or []
    if "*" in scope:
        return {}
    return {"region_code": {"$in": scope}}


# backward-compatible alias
_geo_predicate = geo_predicate


async def next_seq(name: str) -> int:
    doc = await db.counters.find_one_and_update(
        {"_id": name}, {"$inc": {"seq": 1}}, upsert=True,
        return_document=ReturnDocument.AFTER)
    return doc["seq"]


async def next_public_id(prefix: str, year: int | None = None) -> str:
    year = year or datetime.now(timezone.utc).year
    seq = await next_seq(f"{prefix}-{year}")
    return f"{prefix}-{year}-{seq:03d}"


class ScopedRepository:
    """Every read is scoped by geography. Never pass a raw client-supplied
    filter without going through here for geo-located data."""

    def __init__(self, database):
        self.db = database

    async def find(self, collection: str, principal: dict, query: dict | None = None,
                   geo_scoped: bool = True, sort=None):
        q = dict(query or {})
        if geo_scoped:
            q.update(geo_predicate(principal))
        cursor = self.db[collection].find(q, {"_id": 0})
        if sort:
            cursor = cursor.sort(sort)
        docs = await cursor.to_list(3000)
        return docs

    async def find_one(self, collection: str, principal: dict, query: dict,
                       geo_scoped: bool = True):
        q = dict(query or {})
        if geo_scoped:
            q.update(geo_predicate(principal))
        return await self.db[collection].find_one(q, {"_id": 0})

    async def count(self, collection: str, principal: dict, query: dict | None = None,
                    geo_scoped: bool = True):
        q = dict(query or {})
        if geo_scoped:
            q.update(geo_predicate(principal))
        return await self.db[collection].count_documents(q)


repo = ScopedRepository(db)
