"""WARLOG static configuration: clusters, permissions, navigation, operational modes.
Technology-neutral domain config — no DB coupling here."""

# ---- Permissions (domain.action) ----
PERMISSIONS = [
    # view
    "dashboard.view", "gis.view", "operasi.view", "inventory.view",
    "warehouse.view", "equipment.view", "demand.view", "allocation.view",
    "distribution.view", "intelligence.view", "resilience.view",
    "admin.view", "audit.view", "mode.manage",
    # write / workflow (Phase 2)
    "inventory.write", "demand.write", "demand.verify",
    "allocation.write", "allocation.approve",
    "distribution.write", "distribution.deliver",
    # BL-09 — command gate for distribution orders (approve a DRAFT, verify receipt)
    "distribution.approve",
    # AI governance (Phase 5) — human validation of AI recommendations
    "ai.validate",
    # Phase 3 (BL-01 / BL-02)
    "notification.view",     # receive real-time CRITICAL alert notifications
    "evidence.geo.view",     # see GPS coordinates attached to digital evidence
    # Phase 3 (BL-03) — no-code administration of alert-rule thresholds (L1 only)
    "alert.configure",
    # Phase 3 (BL-04) — external↔WARLOG SKU master data mapping
    "sku.map.view", "sku.map.manage",
]

# ---- User Clusters C1..C10 ----
# decision_level: L1 Strategic, L2 Tactical, L3 Operational, L4 Field
CLUSTERS = {
    "C1": {
        "code": "C1", "name_id": "Pimpinan Strategis", "name_en": "Strategic Leadership",
        "decision_level": "L1", "landing": "/dashboard", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "gis.view", "operasi.view", "inventory.view",
                  "warehouse.view", "equipment.view", "demand.view", "allocation.view",
                  "distribution.view", "intelligence.view", "resilience.view", "audit.view",
                  "notification.view", "alert.configure",
                  # BL-09 — strategic command gate: approve a DRAFT, verify receipt.
                  # Deliberately WITHOUT distribution.write: C1 approves, it does not execute.
                  "distribution.approve"],
    },
    "C2": {
        "code": "C2", "name_id": "Pusat Komando Nasional", "name_en": "National Command Center",
        "decision_level": "L1", "landing": "/dashboard", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "gis.view", "operasi.view", "inventory.view",
                  "warehouse.view", "equipment.view", "demand.view", "allocation.view",
                  "distribution.view", "intelligence.view", "resilience.view", "mode.manage",
                  "demand.verify", "allocation.write", "allocation.approve", "distribution.write",
                  "ai.validate", "notification.view", "evidence.geo.view", "alert.configure",
                  "sku.map.view",
                  # BL-09 — national command centre holds the approval authority
                  "distribution.approve"],
    },
    "C3": {
        "code": "C3", "name_id": "Manajemen Logistik", "name_en": "Logistics Management",
        "decision_level": "L2", "landing": "/dashboard", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "gis.view", "inventory.view", "warehouse.view",
                  "demand.view", "allocation.view", "distribution.view",
                  "intelligence.view", "resilience.view",
                  "inventory.write", "demand.write", "demand.verify",
                  "allocation.write", "distribution.write", "ai.validate",
                  "notification.view", "evidence.geo.view"],
    },
    "C4": {
        "code": "C4", "name_id": "Manajemen Peralatan", "name_en": "Equipment Management",
        "decision_level": "L2", "landing": "/peralatan", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "gis.view", "equipment.view", "distribution.view",
                  "intelligence.view", "resilience.view", "ai.validate", "notification.view"],
    },
    "C5": {
        "code": "C5", "name_id": "Operator Gudang", "name_en": "Warehouse Operator",
        "decision_level": "L3", "landing": "/gudang", "org_default": "ORG-WH-JABAR",
        "perms": ["dashboard.view", "inventory.view", "warehouse.view", "distribution.view",
                  "inventory.write", "distribution.write", "notification.view"],
    },
    "C6": {
        "code": "C6", "name_id": "Petugas Distribusi & Lapangan", "name_en": "Distribution & Field Officer",
        "decision_level": "L4", "landing": "/distribusi", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "gis.view", "distribution.view",
                  "distribution.write", "distribution.deliver",
                  "notification.view", "evidence.geo.view"],
    },
    "C7": {
        "code": "C7", "name_id": "Regional / BPBD", "name_en": "Regional / BPBD",
        "decision_level": "L2", "landing": "/dashboard", "org_default": "ORG-BPBD-32",
        "perms": ["dashboard.view", "gis.view", "operasi.view", "demand.view",
                  "distribution.view", "inventory.view", "warehouse.view",
                  "equipment.view", "intelligence.view", "resilience.view",
                  "demand.write", "distribution.deliver",
                  "notification.view", "evidence.geo.view"],
    },
    "C8": {
        "code": "C8", "name_id": "Analis Data / AI / GIS", "name_en": "Data / AI / GIS Analyst",
        "decision_level": "L2", "landing": "/intelijen", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "gis.view", "operasi.view", "inventory.view",
                  "warehouse.view", "equipment.view", "demand.view", "allocation.view",
                  "distribution.view", "intelligence.view", "resilience.view",
                  "notification.view", "sku.map.view", "sku.map.manage"],
    },
    "C9": {
        "code": "C9", "name_id": "TI / Keamanan Siber", "name_en": "IT / Cybersecurity",
        "decision_level": "L2", "landing": "/administrasi", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "admin.view", "audit.view",
                  "sku.map.view", "sku.map.manage"],
    },
    "C10": {
        "code": "C10", "name_id": "Audit / Pengawasan", "name_en": "Audit / Oversight",
        "decision_level": "L1", "landing": "/audit", "org_default": "ORG-BNPB",
        "perms": ["dashboard.view", "resilience.view", "audit.view", "gis.view",
                  "inventory.view", "warehouse.view", "equipment.view",
                  "demand.view", "allocation.view", "distribution.view",
                  "notification.view", "evidence.geo.view"],
    },
}

DECISION_LEVELS = {
    "L1": {"code": "L1", "name_id": "Strategis", "name_en": "Strategic"},
    "L2": {"code": "L2", "name_id": "Taktis", "name_en": "Tactical"},
    "L3": {"code": "L3", "name_id": "Operasional", "name_en": "Operational"},
    "L4": {"code": "L4", "name_id": "Lapangan", "name_en": "Field"},
}

# ---- Navigation (Bahasa Indonesia labels) ----
NAV_GROUPS = [
    {"group": "Pusat Komando", "items": [
        {"label": "Dashboard Nasional", "route": "/dashboard", "icon": "LayoutDashboard", "perm": "dashboard.view"},
        {"label": "Peta Resiliensi Nasional", "route": "/peta", "icon": "Map", "perm": "gis.view"},
    ]},
    {"group": "Operasi & Kejadian", "items": [
        {"label": "Operasi & Kejadian Bencana", "route": "/operasi", "icon": "Siren", "perm": "operasi.view"},
    ]},
    {"group": "Sumber Daya Logistik", "items": [
        {"label": "Inventaris", "route": "/inventaris", "icon": "Package", "perm": "inventory.view"},
        {"label": "Gudang & Depo Nasional", "route": "/gudang", "icon": "Warehouse", "perm": "warehouse.view"},
        {"label": "Peralatan & Kesiapsiagaan", "route": "/peralatan", "icon": "Truck", "perm": "equipment.view"},
    ]},
    {"group": "Rantai Respons", "items": [
        {"label": "Kebutuhan (Demand)", "route": "/kebutuhan", "icon": "ClipboardList", "perm": "demand.view"},
        {"label": "Alokasi", "route": "/alokasi", "icon": "GitBranch", "perm": "allocation.view"},
        {"label": "Distribusi", "route": "/distribusi", "icon": "Route", "perm": "distribution.view"},
        {"label": "Manajemen Distribusi", "route": "/manajemen-distribusi", "icon": "Send", "perm": "distribution.view"},
    ]},
    {"group": "Intelijen & Resiliensi", "items": [
        {"label": "Intelijen Logistik", "route": "/intelijen", "icon": "TrendingUp", "perm": "intelligence.view"},
        {"label": "Resiliensi (NLRI)", "route": "/resiliensi", "icon": "ShieldCheck", "perm": "resilience.view"},
        {"label": "Riwayat Notifikasi", "route": "/notifikasi", "icon": "BellRing", "perm": "notification.view"},
    ]},
    {"group": "Tata Kelola", "items": [
        {"label": "Administrasi", "route": "/administrasi", "icon": "Settings", "perm": "admin.view"},
        {"label": "Integrasi Sistem", "route": "/integrasi", "icon": "Plug", "perm": "admin.view"},
        {"label": "Pemetaan SKU", "route": "/pemetaan-sku", "icon": "Link2", "perm": "sku.map.view"},
        {"label": "Ketidaksesuaian Komoditas", "route": "/ketidaksesuaian", "icon": "GitCompare", "perm": "sku.map.view"},
        {"label": "Audit Trail", "route": "/audit", "icon": "FileText", "perm": "audit.view"},
    ]},
]

MODE_PRIORITY = {
    "NORMAL": ["/dashboard", "/gudang", "/inventaris", "/peralatan"],
    "ALERT": ["/dashboard", "/operasi", "/intelijen", "/peta", "/gudang"],
    "DISASTER": ["/dashboard", "/operasi", "/kebutuhan", "/alokasi", "/distribusi", "/peta"],
    "RECOVERY": ["/dashboard", "/inventaris", "/gudang", "/resiliensi", "/audit"],
}

OPERATIONAL_MODES = {
    "NORMAL": {"code": "NORMAL", "label_id": "Mode Normal (Rutin / Kesiapsiagaan)"},
    "ALERT": {"code": "ALERT", "label_id": "Mode Siaga Darurat"},
    "DISASTER": {"code": "DISASTER", "label_id": "Mode Tanggap Darurat"},
    "RECOVERY": {"code": "RECOVERY", "label_id": "Mode Pemulihan & Transisi"},
}

NLRI_DIMENSIONS = [
    "Logistics Availability", "Equipment Readiness", "Warehouse Readiness",
    "Distribution Readiness", "Data Readiness", "Response Capability",
    "Geographic Coverage", "Supply Chain Resilience", "Digital Resilience",
    "Governance Readiness",
]


def perms_for(cluster_code: str, is_superadmin: bool = False):
    if is_superadmin:
        return list(PERMISSIONS)
    return list(CLUSTERS.get(cluster_code, {}).get("perms", []))
