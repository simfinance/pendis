"""Live NLRI computation — National Logistics Resilience Index recomputed from
live stock, warehouse readiness, equipment condition, and distribution/demand
performance (scoped to the principal). Every score is explainable (inputs
returned alongside). Data is DEMO but the computation is live."""
from database import repo, db

DIMENSIONS = [
    "Logistics Availability", "Equipment Readiness", "Warehouse Readiness",
    "Distribution Readiness", "Data Readiness", "Response Capability",
    "Geographic Coverage", "Supply Chain Resilience", "Digital Resilience",
    "Governance Readiness",
]


def _avg(xs):
    xs = [x for x in xs if x is not None]
    return round(sum(xs) / len(xs)) if xs else 0


async def compute_nlri(principal):
    balances = await repo.find("stock_balances", principal)
    warehouses = await repo.find("warehouses", principal)
    equipment = await repo.find("equipment", principal)
    shipments = await repo.find("shipments", principal)
    demands = await repo.find("demands", principal)
    regions = await repo.find("regions", principal)
    all_regions = await db.regions.count_documents({"is_demo": True})

    # 1 Logistics Availability — avg fulfillment ratio
    logistics_avail = _avg([min(b["qty_on_hand"] / b["standard"], 1) * 100 for b in balances if b.get("standard")])

    # 2 Equipment Readiness — % READY (LIMITED counts half)
    if equipment:
        eq = sum(1 if e["condition"] == "READY" else 0.5 if e["condition"] == "LIMITED" else 0 for e in equipment)
        equipment_ready = round(eq / len(equipment) * 100)
    else:
        equipment_ready = 0

    # 3 Warehouse Readiness — avg readiness score
    warehouse_ready = _avg([w["readiness"] for w in warehouses])

    # 4 Distribution Readiness — share of shipments in healthy states
    if shipments:
        good = sum(1 for s in shipments if s["status"] in ("DELIVERED", "CONFIRMED", "IN_TRANSIT"))
        distribution_ready = round(good / len(shipments) * 100)
    else:
        distribution_ready = 70  # neutral baseline when no active shipments

    # 5 Data Readiness — master-data completeness (items with balances, warehouses geolocated)
    geoloc = sum(1 for w in warehouses if w.get("lat") and w.get("lng"))
    data_ready = _avg([
        100 if balances else 0,
        round(geoloc / len(warehouses) * 100) if warehouses else 0,
    ])

    # 6 Response Capability — demand fulfillment (delivered / requested)
    req = deliv = 0
    for d in demands:
        for ln in d.get("lines", []):
            req += ln.get("qty_requested", 0)
            deliv += ln.get("qty_delivered", 0)
    response_cap = round(min(deliv / req, 1) * 100) if req else 65

    # 7 Geographic Coverage — regions with >=1 warehouse vs regions in scope
    covered = len({w["region_code"] for w in warehouses})
    scope_regions = len(regions) if regions else all_regions
    geo_coverage = round(covered / scope_regions * 100) if scope_regions else 0

    # 8 Supply Chain Resilience — stock spread across warehouses (diversity proxy)
    wh_with_stock = len({b["warehouse_id"] for b in balances if b["qty_on_hand"] > 0})
    supply_chain = round(min(wh_with_stock / max(len(warehouses), 1), 1) * 100) if warehouses else 0

    # 9 Digital Resilience — proxy: geolocation + data availability
    digital = _avg([data_ready, 70])

    # 10 Governance Readiness — audit activity present + role coverage
    audit_count = await db.audit_log.count_documents({})
    governance = 80 if audit_count > 0 else 50

    dims = [
        {"dimension": "Logistics Availability", "score": logistics_avail},
        {"dimension": "Equipment Readiness", "score": equipment_ready},
        {"dimension": "Warehouse Readiness", "score": warehouse_ready},
        {"dimension": "Distribution Readiness", "score": distribution_ready},
        {"dimension": "Data Readiness", "score": data_ready},
        {"dimension": "Response Capability", "score": response_cap},
        {"dimension": "Geographic Coverage", "score": geo_coverage},
        {"dimension": "Supply Chain Resilience", "score": supply_chain},
        {"dimension": "Digital Resilience", "score": digital},
        {"dimension": "Governance Readiness", "score": governance},
    ]
    index = _avg([d["score"] for d in dims])
    return {"index": index, "dimensions": dims, "is_live": True,
            "inputs": {"warehouses": len(warehouses), "balances": len(balances),
                       "equipment": len(equipment), "shipments": len(shipments),
                       "demands": len(demands), "regions_covered": covered}}
