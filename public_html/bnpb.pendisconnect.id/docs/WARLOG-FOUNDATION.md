# WARLOG FOUNDATION
## Resilience Warlog System — Warung Logistik BNPB

**Program:** NATIONAL DISASTER LOGISTICS & EQUIPMENT TECHNOLOGY RESILIENCE PROGRAM 2026–2030
**Document:** Product & Enterprise Architecture Foundation
**Version:** 1.0 (Draft for Approval)
**Date:** June 2026
**Status:** AWAITING STAKEHOLDER APPROVAL — no implementation beyond this document is authorized until approved

---

## 0. Document Control

| Item | Value |
|---|---|
| Document Purpose | Establish the complete, reviewable architecture of WARLOG before any build stage |
| Audience | BNPB leadership, program management, enterprise architecture, engineering, security, audit |
| Language convention | Documentation in English; application UI labels in Bahasa Indonesia |
| Data policy | No real operational data is used. All seed/demo data must be clearly marked `DEMO` |
| Logo policy | The official BNPB logo is a replaceable asset. A clearly labeled placeholder ("BNPB LOGO") is used until the official asset is supplied. The logo must never be redesigned, distorted, or recolored |

---

## 1. Product Vision

WARLOG is the **national digital backbone for disaster logistics and equipment resilience** of the Republic of Indonesia, operated under BNPB.

WARLOG is **not** a warehouse app, an inventory app, a reporting app, a dashboard, or a CRUD system. It is an integrated national platform that transforms:

```
REGULATION → GOVERNANCE → PROCESS → DATA → PLATFORM → INTEGRATION
→ INTELLIGENCE → DECISION → ACTION → OUTCOME → RESILIENCE
```

**Core principle:**

> **ONE NATIONAL PICTURE — ONE LOGISTICS NETWORK — ONE RESILIENCE OBJECTIVE**

**Design principle:**

> **ONE PLATFORM — DIFFERENT VIEW.**

The platform dynamically adapts its interface according to:
`USER → ROLE → FUNCTION → ORGANIZATION → AUTHORITY → GEOGRAPHIC SCOPE → OPERATIONAL MODE → CURRENT TASK → DATA ACCESS LEVEL`

There is deliberately **no single universal dashboard**. Every authenticated user receives a view composed for their cluster, decision level, organization, geographic scope, and the current national operational mode.

---

## 2. Business Objectives

The platform enables BNPB and authorized regional users to:

| # | Objective | Primary Modules |
|---|---|---|
| 1 | Monitor national disaster logistics availability | Command, Inventory, GIS |
| 2 | Monitor disaster response logistics | Command, Distribution, Demand |
| 3 | Monitor warehouse readiness | Warehouse, Resilience |
| 4 | Monitor equipment readiness | Equipment, Resilience |
| 5 | Monitor inventory availability | Inventory |
| 6 | Manage disaster-related demand | Demand |
| 7 | Manage allocation and distribution | Allocation, Distribution |
| 8 | Monitor logistics routes | Distribution, GIS |
| 9 | Monitor logistics risks | Intelligence, Resilience |
| 10 | Provide national GIS-based logistics intelligence | GIS, Intelligence |
| 11 | Provide executive decision support | Command, Intelligence |
| 12 | Calculate disaster logistics resilience indicators | Resilience |
| 13 | Support NORMAL / ALERT / DISASTER / RECOVERY modes | All (mode-aware shell) |
| 14 | Integrate future AI, GIS, IoT and external data sources | Intelligence, Integration layer |
| 15 | Maintain complete auditability | Audit |

---

## 3. User Clustering Model (C1–C10)

### 3.1 Cluster Definitions

| Cluster | Name | Decision Level | Typical Organization | Geographic Scope | Primary Need |
|---|---|---|---|---|---|
| C1 | Strategic Leadership | L1 | BNPB Head Office / Ministry level | National | What do I need to know & decide — national picture, NLRI, critical escalations |
| C2 | National Command Center | L1–L2 | BNPB Pusdalops | National | Real-time operational picture, mode management, cross-region coordination |
| C3 | Logistics Management | L2 | BNPB Logistics Bureau | National / multi-region | Inventory, allocation, replenishment planning |
| C4 | Equipment Management | L2 | BNPB Equipment Bureau | National / multi-region | Equipment readiness, maintenance, mobilization |
| C5 | Warehouse Operator | L3–L4 | Warehouse unit (gudang) | Single facility | Stock in/out, stock opname, facility readiness tasks |
| C6 | Distribution & Field Officer | L3–L4 | Field units | Assigned routes / affected area | Delivery execution, proof of delivery, field reporting |
| C7 | Regional / BPBD | L2–L3 | BPBD Province / Regency | Own province/regency ONLY | Regional picture, demand submission, receipt confirmation |
| C8 | Data / AI / GIS Analyst | L2 | BNPB Data & IT unit | National (read) | Data quality, analytics, models, map products |
| C9 | IT / Cybersecurity | L2 | BNPB IT unit | System-wide (no business data need-to-know) | Platform health, security posture, integration status |
| C10 | Audit / Oversight | L1 (read-only) | Internal audit / external oversight (BPK, inspectorate) | National (read-only) | Audit trail, compliance, evidence, governance readiness |

### 3.2 User Clustering Matrix (Cluster × Capability)

| Capability | C1 | C2 | C3 | C4 | C5 | C6 | C7 | C8 | C9 | C10 |
|---|---|---|---|---|---|---|---|---|---|---|
| Executive national dashboard | ● | ● | ◐ | ◐ | – | – | ◐ | ◐ | – | ◐ |
| Operational mode declaration | – | ● | – | – | – | – | – | – | – | – |
| Inventory view / manage | V | V | ● | – | ● | – | ◐ | V | – | V |
| Warehouse readiness manage | V | V | ◐ | – | ● | – | ◐ | V | – | V |
| Equipment & maintenance manage | V | V | – | ● | ◐ | ◐ | ◐ | V | – | V |
| Demand submit / approve | V | ● | ● | – | – | ◐ | ● | V | – | V |
| Allocation decide | V | ● | ● | ◐ | – | – | ◐ | – | – | V |
| Distribution execute / track | V | ● | ◐ | – | ◐ | ● | ◐ | V | – | V |
| GIS national map | ● | ● | ● | ● | ◐ | ◐ | ◐ | ● | – | ◐ |
| Risk register & alerts | ● | ● | ● | ● | ◐ | ◐ | ● | ● | ◐ | V |
| NLRI & resilience analytics | ● | ● | ◐ | ◐ | – | – | ◐ | ● | – | V |
| AI recommendations (view) | ● | ● | ● | ● | – | – | ◐ | ● | – | V |
| AI recommendation validation | – | ● | ● | ● | – | – | – | – | – | – |
| Master data administration | – | – | ◐ | ◐ | – | – | – | ◐ | ● | – |
| User / org / role administration | – | – | – | – | – | – | – | – | ● | – |
| Security & integration monitoring | – | ◐ | – | – | – | – | – | – | ● | – |
| Audit trail access | ◐ | ◐ | – | – | – | – | – | – | ● | ● |

**Legend:** ● full/manage · ◐ scoped or partial · V view-only · – none

### 3.3 Decision Levels

| Level | Name | Time Horizon | Decision Type | Human Authority Required |
|---|---|---|---|---|
| L1 | Strategic | Weeks–Years | Policy, national posture, budget, NLRI thresholds | BNPB leadership |
| L2 | Tactical | Days–Weeks | Cross-region allocation, pre-positioning, mobilization | Authorized manager (mode-dependent) |
| L3 | Operational | Hours–Days | Warehouse dispatch, route assignment, stock transactions | Unit supervisor |
| L4 | Field | Minutes–Hours | Delivery execution, receipt confirmation, field situation report | Field officer (own task scope) |

**Rule:** every consequential action in WARLOG carries `decision_level`, and the platform enforces that the acting user's cluster is permitted at that level. AI may recommend at any level but may **never decide** (see §11).

---

## 4. Operational Modes

| Mode | Trigger | UI Behavior | Workflow Priority |
|---|---|---|---|
| **NORMAL** | Default state | Full navigation; light-gray/white dominant; no mode banner beyond a subtle status chip | Preparedness, data quality, maintenance, routine logistics |
| **ALERT (SIAGA)** | Declared by C2 (or C1) with scope (national/region) | Orange accent banner; risk & pre-positioning panels promoted; affected-region views auto-filtered | Early warning, risk monitoring, pre-positioning, readiness verification |
| **DISASTER (DARURAT)** | Declared with linked Disaster Event | Navy/orange high-contrast command theme; dashboard switches to response layout; rapid-decision queues (demand → allocation → distribution) surfaced first; non-essential modules deprioritized | Emergency response, rapid allocation, distribution velocity, situation reporting |
| **RECOVERY (PEMULIHAN)** | Declared post-disaster | Banner indicates recovery; replenishment, returns, after-action review, evidence collection promoted | Replenishment, recovery logistics, after-action review, NLRI recalculation |

**Mode model:** `OperationalMode` is a first-class entity with `mode`, `scope` (national or region list), `declared_by`, `declared_at`, `linked_event_id`, and `ended_at`. The shell, navigation ordering, alert thresholds, and dashboard composition are all **mode-aware**. All mode transitions are audited and require authorized declaration (C2/C1).

---

## 5. Data Architecture (D01–D20)

### 5.1 Data Domains

| ID | Domain | Core Entities (initial) | Owning Module |
|---|---|---|---|
| D01 | Master Data | ItemCategory, Item, UnitOfMeasure, Region (province/regency/district), EquipmentType | Administration |
| D02 | Organization & User | Organization, User, Role, Permission, UserScope | Administration |
| D03 | Disaster Events | DisasterEvent, EventPhase, EventImpact | Command |
| D04 | Inventory | StockBalance, StockTransaction, StockOpname | Inventory |
| D05 | Warehouse | Warehouse, WarehouseZone, WarehouseReadiness | Warehouse |
| D06 | Equipment | Equipment, EquipmentStatus, Mobilization | Equipment |
| D07 | Demand | DemandRequest, DemandLine, DemandApproval | Demand |
| D08 | Allocation | AllocationPlan, AllocationLine, AllocationDecision | Allocation |
| D09 | Distribution | Shipment, ShipmentLine, DeliveryConfirmation | Distribution |
| D10 | Transportation | Vehicle, Route, RouteSegment, TransportAssignment | Distribution |
| D11 | GIS / Spatial | GeoFeature, MapLayer, RegionGeometry, LogisticsHub | GIS |
| D12 | Supplier | Supplier, SupplierAgreement, SupplierPerformance | Inventory/Administration |
| D13 | Maintenance | MaintenancePlan, MaintenanceWorkOrder, MaintenanceRecord | Equipment |
| D14 | Risk | Risk, RiskAssessment, MitigationAction | Intelligence |
| D15 | Alerts | AlertRule, Alert, Notification | Intelligence/Command |
| D16 | AI / Analytics | AIRecommendation, RecommendationValidation, ModelRegistry, Dataset | Intelligence |
| D17 | IoT / Telemetry | IoTDevice, IoTEvent, TelemetryReading | Intelligence (future) |
| D18 | Audit & Governance | AuditLog, AccessLog, PolicyDecision, ComplianceCheck | Audit |
| D19 | Documents & Evidence | Document, EvidenceAttachment, SignatureRecord | Audit/all |
| D20 | System Integration | IntegrationEndpoint, SyncJob, ExternalSystem, DataMapping | Administration/IT |

### 5.2 Data Value Chain

```
SOURCE → DATA DOMAIN → DATASET → DATA PRODUCT → USER CLUSTER → DASHBOARD → DECISION
```

| Stage | Meaning in WARLOG | Example |
|---|---|---|
| SOURCE | Origin of data | Warehouse operator transaction, BPBD demand form, IoT sensor, InaLOGPAL sync |
| DATA DOMAIN | Governing domain D01–D20 | D04 Inventory |
| DATASET | Curated, validated, queryable collection | `inventory.stock_balance_current` |
| DATA PRODUCT | Decision-ready aggregate/indicator | "National availability of family tents vs. 72-hour standard" |
| USER CLUSTER | Consumer of the product | C3 Logistics Management |
| DASHBOARD | Composed view for that cluster | Logistics availability board |
| DECISION | Recorded, authorized action | Approve allocation plan ALC-2026-00142 |

### 5.3 Data Clustering Matrix (Domain × Cluster access)

| Domain | C1 | C2 | C3 | C4 | C5 | C6 | C7 | C8 | C9 | C10 |
|---|---|---|---|---|---|---|---|---|---|---|
| D01 Master Data | R | R | R/W | R/W | R | R | R | R/W | W | R |
| D02 Org & User | R | R | – | – | – | – | R(self) | R | W | R |
| D03 Disaster Events | R | R/W | R | R | R | R | R/W(region) | R/W | – | R |
| D04 Inventory | R | R | R/W | – | R/W(own WH) | R | R(region) | R | – | R |
| D05 Warehouse | R | R | R/W | R | R/W(own) | R | R(region) | R | – | R |
| D06 Equipment | R | R | R | R/W | R(own) | R | R(region) | R | – | R |
| D07 Demand | R | R | R/W | R | – | R | R/W(region) | R | – | R |
| D08 Allocation | R | R/W | R/W | R | – | R | R(region) | R | – | R |
| D09 Distribution | R | R/W | R | R | R | R/W(task) | R(region) | R | – | R |
| D10 Transportation | R | R | R/W | R | R | R/W(task) | R(region) | R | – | R |
| D11 GIS / Spatial | R | R | R | R | R | R | R | R/W | – | R |
| D12 Supplier | R | R | R/W | R | – | – | – | R | – | R |
| D13 Maintenance | R | R | – | R/W | R | R | R(region) | R | – | R |
| D14 Risk | R | R/W | R/W | R/W | R | R | R/W(region) | R/W | R | R |
| D15 Alerts | R | R/W | R/W | R/W | R | R | R/W(region) | R/W | R/W | R |
| D16 AI / Analytics | R | R | R | R | – | – | R | R/W | R | R |
| D17 IoT / Telemetry | R | R | R | R | R | R | R | R/W | R/W | R |
| D18 Audit & Governance | R(own-scope) | R | – | – | – | – | – | – | R/W | R |
| D19 Documents & Evidence | R | R/W | R/W | R/W | R/W | R/W | R/W | R/W | R | R |
| D20 System Integration | – | R | – | – | – | – | – | R | R/W | R |

R = read, W = write. All reads additionally constrained by organization & geographic scope (§8).

### 5.4 Geospatial Data Model (migration-safe)

All spatial data uses standard geographic concepts only: `latitude`, `longitude`, `geometry` (GeoJSON `Point` / `LineString` / `Polygon`), `srid` (default 4326). Business logic never calls MongoDB-specific geospatial operators directly; spatial queries go through the GIS repository interface so they can be re-pointed to PostGIS (`ST_*` functions) without domain redesign. Indonesian administrative hierarchy: `Province → Regency/City (Kabupaten/Kota) → District (Kecamatan) → Village (Desa)`, aligned to official Kemendagri region codes.

---

## 6. Module Architecture

### 6.1 Module Map

```
                         ┌────────────────────────────┐
                         │       WARLOG COMMAND       │  Executive picture, mode mgmt, decision queue
                         └──────────────┬─────────────┘
        ┌───────────────┬───────────────┼───────────────┬───────────────┐
        ▼               ▼               ▼               ▼               ▼
  WARLOG INVENTORY  WARLOG WAREHOUSE WARLOG EQUIPMENT WARLOG DEMAND  WARLOG ALLOCATION
        │               │               │               │               │
        └───────────────┴───────┬───────┴───────────────┴───────────────┘
                                ▼
                       WARLOG DISTRIBUTION ── routes, shipments, POD
                                │
        ┌───────────────────────┼───────────────────────┐
        ▼                       ▼                       ▼
   WARLOG GIS            WARLOG INTELLIGENCE      WARLOG RESILIENCE
   national map          risk, alerts, AI         NLRI indicators
        └───────────────────────┬───────────────────────┘
                                ▼
              ┌─────────────────┴─────────────────┐
              ▼                                   ▼
     WARLOG ADMINISTRATION                WARLOG AUDIT
     master data, org, users,             immutable trail,
     integration config                   evidence, compliance
```

### 6.2 Module Responsibilities

| # | Module | Responsibility | Primary Domains | Primary Clusters |
|---|---|---|---|---|
| 1 | WARLOG Command | National picture, mode declaration, decision queue, executive briefs | D03, D15, D18(read) | C1, C2 |
| 2 | WARLOG Inventory | Stock balances, transactions, opname, suppliers, replenishment | D04, D12 | C3, C5 |
| 3 | WARLOG Warehouse | Warehouse registry, zones, capacity, readiness scoring | D05 | C3, C5 |
| 4 | WARLOG Equipment | Equipment registry, condition, lifecycle, mobilization | D06, D13 | C4 |
| 5 | WARLOG Demand | Demand capture (BPBD/national), validation, approval workflow | D07 | C7, C3, C2 |
| 6 | WARLOG Allocation | Allocation planning against demand & availability, authorized decisions | D08 | C3, C2 |
| 7 | WARLOG Distribution | Shipment planning, routes, tracking, proof of delivery | D09, D10 | C6, C3 |
| 8 | WARLOG GIS | National map, layers (events, warehouses, routes, hubs, readiness), spatial queries | D11 | all (scoped) |
| 9 | WARLOG Intelligence | Risk register, alert rules, analytics, AI recommendations (support only) | D14, D15, D16, D17 | C2, C8 |
| 10 | WARLOG Resilience | NLRI computation, dimension drill-down, readiness trend | D16-derived | C1, C8, C10 |
| 11 | WARLOG Administration | Master data, organizations, users, roles, integration endpoints | D01, D02, D20 | C9 |
| 12 | WARLOG Audit | Immutable audit trail, access logs, evidence, compliance reporting | D18, D19 | C10, C9 |

### 6.3 Navigation Architecture (Bahasa Indonesia labels)

Mode-aware left navigation, ordered by cluster. Default national set:

```
Dashboard Nasional          (cluster-composed home)
Peta Nasional               (WARLOG GIS)
Operasi & Kejadian          (Disaster events, mode)
Inventaris                  (Stok, Transaksi, Opname)
Gudang                      (Registry, Kesiapan)
Peralatan                   (Registry, Kondisi, Pemeliharaan)
Kebutuhan (Demand)          (Pengajuan, Persetujuan)
Alokasi                     (Rencana, Keputusan)
Distribusi                  (Pengiriman, Rute, Bukti Terima)
Intelijen Logistik          (Risiko, Peringatan, Rekomendasi AI)
Resiliensi                  (NLRI, Dimensi, Tren)
Administrasi                (Master Data, Organisasi, Pengguna, Integrasi)
Audit                       (Jejak Audit, Bukti, Kepatuhan)
```

Each user's navigation is **filtered and ordered** by cluster, scope, and operational mode. Example: C5 Warehouse Operator in DISASTER mode sees `Gudang → Inventaris → Distribusi` first; C1 always lands on `Dashboard Nasional`.

---

## 7. Dashboard Architecture

### 7.1 Universal dashboard contract

Every dashboard answers, in this order:

1. **WHAT DO I NEED TO KNOW?** — summary indicators and exceptions
2. **WHAT DO I NEED TO DECIDE?** — pending authorizations at my decision level
3. **WHAT DO I NEED TO DO?** — my task queue

Information hierarchy on every view: `SUMMARY → DETAIL → ANALYSIS → ACTION`.

### 7.2 Dashboard composition per cluster

| Cluster | Landing View | Section 1 (KNOW) | Section 2 (DECIDE) | Section 3 (DO) |
|---|---|---|---|---|
| C1 | Executive National Picture | Active disasters, critical shortages, NLRI gauge, national readiness strip | L1 decision queue (national allocation posture, mode escalations) | Briefing items, signature requests |
| C2 | Command Operations Board | Live event board, mode status, alert stream, distribution velocity | Demand→allocation approvals, mode declarations | Coordination tasks, comms log |
| C3 | Logistics Availability Board | National/regional stock vs standard, shortage forecast | Allocation plans awaiting L2 decision | Replenishment orders, opname schedule |
| C4 | Equipment Readiness Board | Fleet readiness %, critical equipment down, maintenance backlog | Mobilization approvals | Work orders, inspections |
| C5 | Warehouse Operations Board | Own-facility stock, capacity, readiness checklist | Incoming dispatch confirmations | Receive/put-away/pick tasks, opname |
| C6 | Field Task Board | My shipments, route status, destination contacts | Delivery exception decisions | POD capture, situation reports |
| C7 | Regional (BPBD) Board | Regional events, my demand status, inbound shipments, regional readiness | Demand submission/validation | Receipt confirmation, regional reporting |
| C8 | Analyst Workbench | Data quality score, model runs, map products | Recommendation validation queue (with C2/C3) | Dataset curation, model monitoring |
| C9 | Platform Health Board | Service status, security events, integration sync status | Security incident escalations | Patch/config tasks, key rotation |
| C10 | Oversight Board | Compliance score, open findings, audit coverage | — (read-only) | Evidence requests, review assignments |

### 7.3 National Logistics Picture (executive indicators)

The C1/C2 national view must present: **Active Disasters · Critical Shortages · Inventory Availability · Equipment Readiness · Warehouse Readiness · Distribution Status · Critical Risks · National Logistics Resilience Index (NLRI)**.

### 7.4 National Map of Indonesia (Peta Nasional)

Layered map (D11) with toggleable layers: **Disaster Events · Warehouses · Equipment · Inventory status · Distribution Routes · Critical Areas · Logistics Hubs · Regional Readiness choropleth**. Implementation uses an open, license-clean stack (OpenStreetMap/Leaflet-compatible) with GeoJSON region boundaries; all layers query the GIS API, never the database directly.

---

## 8. Security Architecture

### 8.1 Model

```
AUTHENTICATE → AUTHORIZE (RBAC × ORG × GEO × MODE × CLASSIFICATION) → ACT → AUDIT
```

| Concept | Design |
|---|---|
| **RBAC** | Roles are bundles of permissions (`domain.action`, e.g. `inventory.write`, `allocation.approve`). Roles map to clusters C1–C10; users hold ≥1 role within ≥1 organization |
| **Organization-based access** | Every business record carries `org_id` (owning organization). Hierarchy: BNPB National → Province BPBD → Regency BPBD → Warehouse/Unit. Queries are automatically org-scoped |
| **Geographic scope** | Every user has `geo_scope` = list of region codes (national = all). Every geo-located record carries `region_code`. Enforcement is **server-side on every query**, never client-side |
| **Data classification** | `PUBLIC / INTERNAL / RESTRICTED / CONFIDENTIAL` per record; role permissions include max classification. Personal data & security logs default RESTRICTED |
| **Least privilege** | Default-deny. Permissions granted only via role; no per-user ad-hoc grants without a PolicyDecision record (D18) |
| **Authentication** | Stage-1: secure credential login (bcrypt) + signed JWT access/refresh tokens, short-lived access token. Stage-2: OAuth2/OIDC-compatible identity provider abstraction so BNPB SSO can be plugged in without changing app code |
| **Authorization** | Server-side policy middleware on every `/api` route; declarative permission map per endpoint |
| **Session management** | Refresh-token rotation, server-side revocation list, idle & absolute timeouts, concurrent-session policy per role |
| **API security** | HTTPS only, strict CORS allow-list, rate limiting, input validation at boundary (Pydantic), OpenAPI-documented contracts, no stack traces to clients |
| **Encryption readiness** | TLS in transit; field-level encryption hooks for CONFIDENTIAL data; secrets only in environment/secret store, never in code |
| **Security logging** | All auth events, permission denials, admin actions, mode changes, and data exports logged to D18 with actor, timestamp, IP, before/after for mutations |
| **Audit trail** | Append-only `AuditLog`; hash-chained records (each entry includes hash of previous) for tamper evidence; WORM export for C10 |

**Invariant:** *A user must never be able to access data outside their authorized organization, geography, or role.* This is enforced in the repository layer (scope predicates injected into every query) and verified by negative security tests.

### 8.2 Data-access layering

```
React UI ──HTTPS──▶ FastAPI routers (/api/*, OpenAPI)
                        │  (auth + policy middleware)
                        ▼
                   Domain Services  (business logic, mode rules, validation)
                        │
                        ▼
              Repository Interfaces  (org/geo/scope predicates injected here)
                        │
                        ▼
               MongoDB (current)  ──▶  PostgreSQL/PostGIS (target)
```

Business logic never contains MongoDB query syntax. This is the migration seam (§9.3).

---

## 9. Technology Architecture

### 9.1 Current implementation stack (Emergent environment)

| Layer | Technology | Rationale |
|---|---|---|
| Frontend | **React + TypeScript** (CRA/craco baseline, Tailwind, shadcn/ui, React Router, TanStack Query, Recharts, Leaflet-compatible map) | Native to the environment; component model supports "one platform, different view" |
| Backend | **FastAPI + Python 3.11** (Pydantic v2, Motor async driver) | Native to the environment; automatic OpenAPI generation satisfies API-first |
| Database | **MongoDB** (single `MONGO_URL`/`DB_NAME`) | Native to the environment; PostGIS **not available** in this environment (verified) |
| API | REST + auto-generated OpenAPI (`/docs`) | Contract-first integration |
| Auth | JWT (bcrypt password hashing) with OIDC-ready abstraction | Stage-1 secure, Stage-2 SSO-pluggable |
| Maps | GeoJSON + Leaflet-compatible client; MongoDB 2dsphere behind GIS repository | Migration-safe geospatial (§5.4) |
| Deployment | Supervisor-managed containers in the Emergent Kubernetes pod; `/api` prefix routed to backend :8001, frontend :3000 | Environment constraint |

### 9.2 Target enterprise architecture (technology-neutral)

| Layer | Target |
|---|---|
| Frontend | Vue.js/TypeScript or equivalent enterprise SPA |
| Backend services | Golang (or equivalent) domain services behind an API Gateway |
| Database | PostgreSQL + PostGIS (national geospatial) |
| Integration | API Gateway + event-driven backbone (pub/sub) |
| Cache | Redis-compatible |
| Object storage | S3-compatible (documents, evidence, map tiles) |
| Containers/Orchestration | Docker + Kubernetes |
| Identity | OAuth2 / OpenID Connect |
| Observability | OpenTelemetry traces/metrics/logs |
| AI | Python-based AI services consuming the data platform |

### 9.3 Technology Trade-off and Migration Strategy

**A. Target enterprise architecture** — §9.2: PostgreSQL/PostGIS, Golang services, API Gateway, event-driven, Redis, S3, K8s, OIDC, OpenTelemetry.

**B. Current Emergent implementation architecture** — §9.1: React + FastAPI + MongoDB in the managed pod.

**C. Reasons for using the native stack** — PostgreSQL/PostGIS is **not supported** in the current Emergent environment (verified at assessment time); the environment provides FastAPI, React, and MongoDB natively with hot-reload, ingress routing (`/api` → 8001), and managed Mongo. Using the native stack delivers a working, reviewable national foundation **now** instead of blocking the program on infrastructure.

**D. Benefits** — immediate productivity; auto OpenAPI; async Python suits IO-heavy logistics workflows; MongoDB handles flexible document models and basic geospatial indexes; React ecosystem covers command-center UI needs.

**E. Limitations** — no PostGIS-grade spatial analysis (advanced routing, topology, raster); document DB lacks enforced relational integrity (mitigated by application-level validation, §5 integrity rules); single-instance Mongo in pod is not a national HA topology; React ≠ Vue preference (cosmetic at this stage).

**F. Risks** — scope creep of MongoDB-specific query patterns into business logic; geospatial logic lock-in; transaction semantics differences on migration; data-model drift if contracts aren't versioned. Each risk has a mitigation in §H and the risk register (§13).

**G. Migration considerations** — migrate by **domain** (strangler pattern), not big-bang: stand up PostgreSQL+PostGIS, implement Postgres repositories behind existing interfaces, dual-run with reconciliation, cut over domain by domain (D01 → D05/D04 → D03/D07–D10 → rest). Event log / audit domain migrates last and is append-exported.

**H. Technology lock-in mitigation** —
1. Repository/service layering (§8.2) — business logic never touches driver APIs.
2. Geospatial access only via GIS repository using GeoJSON/srid concepts (§5.4).
3. Stable string IDs (`{PREFIX}-{SEQ}` public IDs + internal UUIDs) — no ObjectId leakage into APIs; `_id` never serialized.
4. API-first: every capability has an OpenAPI contract; frontend never sees storage shapes.
5. All timestamps UTC ISO-8601; decimal quantities, not floats.
6. Domain events published through an internal event interface today; swap to a real broker later.

**I. Future PostgreSQL/PostGIS migration strategy** — the entity model (§10) is deliberately relational-shaped (explicit foreign keys, join-friendly IDs), so each Mongo collection maps 1:1 to a future table; GeoJSON columns become `geometry(…, 4326)`; the region hierarchy maps to Kemendagri-coded tables; migration runbook is a Phase-4 roadmap deliverable (§12).

> **CURRENT STACK ≠ PERMANENT ENTERPRISE ARCHITECTURE.** WARLOG's business architecture, data architecture, API contracts, security model, governance model, and resilience architecture are technology-independent.

---

## 10. Initial Entity / Domain Model

Conventions: every entity has `id` (internal UUID), `public_id` (`{PREFIX}-{YYYY}-{SEQ}`), `org_id`, `region_code` (where geo-relevant), `classification`, `is_demo` (boolean, all seed data = true), `created_at/created_by/updated_at/updated_by` (UTC ISO), soft-delete via `voided_at`. Public IDs are the only IDs exposed in the UI.

### D01 Master Data
- **ItemCategory** `(code, name, parent_code)` — e.g. FOOD, SHELTER, MEDICAL, WASH
- **Item** `(sku, name, category_code, uom, shelf_life_days, standard_per_beneficiary)` — national logistics standard reference
- **Region** `(code, name, level[PROVINCE|REGENCY|DISTRICT], parent_code, geometry_ref)` — Kemendagri codes
- **EquipmentType** `(code, name, category, criticality)`

### D02 Organization & User
- **Organization** `(code, name, type[BNPB_NATIONAL|BPBD_PROV|BPBD_KAB|WAREHOUSE|UNIT], parent_org_id, region_code)`
- **User** `(name, email, password_hash, org_id, cluster[C1..C10], geo_scope[region_codes], status)`
- **Role** `(code, name, permissions[], max_classification)` · **UserRole** `(user_id, role_id, org_id)`

### D03 Disaster Events
- **DisasterEvent** `(public_id, type[earthquake|flood|eruption|…], name, region_codes[], severity, status[ACTIVE|RECOVERY|CLOSED], started_at, center_point)`
- **EventImpact** `(event_id, region_code, affected_population, displaced_population, assessed_by, assessed_at)`

### D04 Inventory
- **StockBalance** `(warehouse_id, item_sku, qty_on_hand, qty_reserved, uom, last_tx_at)` — derived, never edited directly
- **StockTransaction** `(public_id, warehouse_id, item_sku, type[IN|OUT|ADJUST|TRANSFER|RESERVE|RELEASE], qty, ref_type, ref_id, actor_id, mode_at_tx)` — append-only
- **StockOpname** `(warehouse_id, scheduled_at, status, variance_lines[])`

### D05 Warehouse
- **Warehouse** `(public_id, org_id, name, type[NATIONAL|REGIONAL|DISTRICT|TEMP], region_code, point, capacity_m3, capacity_pallet, status)`
- **WarehouseReadiness** `(warehouse_id, score, checklist{power, access_road, security, staffing, comms}, assessed_at)` — feeds NLRI

### D06 Equipment / D13 Maintenance
- **Equipment** `(public_id, type_code, org_id, home_warehouse_id, region_code, point, condition[READY|LIMITED|DOWN], hours, acquired_at)`
- **MaintenanceWorkOrder** `(equipment_id, type[PREVENTIVE|CORRECTIVE|INSPECTION], status, opened_at, closed_at, technician)`
- **Mobilization** `(equipment_id, from_wh, to_event_id, status, departed_at, arrived_at)`

### D07 Demand
- **DemandRequest** `(public_id, event_id, requester_org_id, region_code, priority[CRITICAL|HIGH|NORMAL], status[DRAFT|SUBMITTED|VALIDATED|ALLOCATING|FULFILLED|CLOSED|REJECTED])`
- **DemandLine** `(demand_id, item_sku, qty_requested, qty_allocated, qty_delivered, beneficiaries)`

### D08 Allocation
- **AllocationPlan** `(public_id, demand_id, proposed_by, decision_level, status[PROPOSED|VALIDATED|APPROVED|REJECTED], ai_recommendation_id?)`
- **AllocationLine** `(plan_id, source_warehouse_id, item_sku, qty)` — reservation transaction on approve
- **AllocationDecision** `(plan_id, decided_by, decision_level, decided_at, rationale)` — **always human**

### D09 Distribution / D10 Transportation
- **Shipment** `(public_id, allocation_plan_id, from_warehouse_id, dest_region_code, dest_point, status[PLANNED|LOADING|IN_TRANSIT|DELIVERED|CONFIRMED|EXCEPTION], assigned_officer_id)`
- **Route / RouteSegment** `(name, from_point, to_point, geometry_line, status[OPEN|RISK|CLOSED], risk_notes)`
- **DeliveryConfirmation** `(shipment_id, received_by, received_at, qty_lines[], evidence_doc_ids[], geo_point)`

### D11 GIS / D12 Supplier
- **GeoFeature / MapLayer** `(layer_code, name, feature_collection_ref, style)`
- **LogisticsHub** `(name, type, region_code, point, linked_warehouse_ids[])`
- **Supplier** `(public_id, name, categories[], agreements[], performance_score)`

### D14 Risk / D15 Alerts
- **Risk** `(public_id, category[ROUTE|STOCK|EQUIPMENT|WEATHER|SECURITY|DATA], region_code, likelihood, impact, score, status, owner_org_id)`
- **Alert** `(rule_code, severity[INFO|WARNING|CRITICAL], scope_region, message_id, status[OPEN|ACK|RESOLVED], linked_entity)`

### D16 AI / Analytics / D17 IoT
- **AIRecommendation** `(public_id, type[ALLOCATION|PREPOSITION|REPLENISH|ROUTE|RISK], input_snapshot_ref, recommendation, confidence, status[PENDING|VALIDATED|REJECTED|EXPIRED])`
- **RecommendationValidation** `(recommendation_id, validated_by, decision[ACCEPT|MODIFY|REJECT], rationale, decided_at)` — mandatory human gate
- **IoTDevice / IoTEvent** `(device_id, type, warehouse_id/equipment_id, last_seen, payload)` — schema now, ingestion later

### D18 Audit / D19 Documents / D20 Integration
- **AuditLog** `(seq, prev_hash, entry_hash, actor_id, action, entity, entity_id, before, after, ip, at)` — append-only, hash-chained
- **Document** `(public_id, type, classification, linked_entity, storage_ref, hash, uploaded_by)` — object-storage ready
- **IntegrationEndpoint / SyncJob** `(system[InaLOGPAL|…], direction, mapping_ref, schedule, last_run, status)`
- **ResilienceScore** `(scope[NATIONAL|PROVINCE], region_code, dimension, score, period, inputs_snapshot_ref)` — NLRI storage

---

## 11. AI Architecture & Governance

AI in WARLOG is **decision support, never autonomous decision-making**. Mandatory chain:

```
AI RECOMMENDATION → HUMAN VALIDATION → AUTHORIZED DECISION → ACTION → MONITORING → FEEDBACK
```

- Every `AIRecommendation` is inert until a human with the correct decision level records a `RecommendationValidation`; the linked action (e.g. AllocationPlan) cannot be approved from an unvalidated recommendation.
- Recommendations carry `input_snapshot_ref` (what data the model saw) and `confidence`; both are shown in the UI next to the recommendation.
- Feedback loop: outcomes (delivery time, variance, fulfillment rate) are written back to D16 for model evaluation by C8.
- C10 can audit the full chain recommendation → validation → decision → action.
- **Stage-1 scope:** the schema, UI surfaces, and governance workflow are built now; actual model integration (demand forecasting, pre-positioning, route risk) is a later phase per the roadmap. No advanced AI/IoT/digital-twin implementation in the foundation stage.

---

## 12. Resilience Architecture — National Logistics Resilience Index (NLRI)

### 12.1 Dimensions and initial computation approach

| # | Dimension | Primary data sources | Example signal |
|---|---|---|---|
| 1 | Logistics Availability | D04, D01 | Stock vs national standard per critical item |
| 2 | Equipment Readiness | D06, D13 | % fleet READY; overdue maintenance |
| 3 | Warehouse Readiness | D05 | Readiness checklist score |
| 4 | Distribution Readiness | D09, D10 | Route OPEN %, active vehicle coverage |
| 5 | Data Readiness | D18, D01 | Master-data completeness, freshness |
| 6 | Response Capability | D07–D09 history | Median demand→delivery time |
| 7 | Geographic Coverage | D05, D11 | Population/region coverage of warehouses & hubs |
| 8 | Supply Chain Resilience | D12 | Supplier diversity & performance |
| 9 | Digital Resilience | D17, D20 | Telemetry coverage, integration uptime |
| 10 | Governance Readiness | D18, D02 | Audit coverage, role hygiene, drill completion |

### 12.2 Rules

- NLRI is computed per scope (national, province) and stored in `ResilienceScore` with `inputs_snapshot_ref` for full explainability — every score can be drilled to its source rows.
- Dimension weights are configuration (D01), versioned, and change only via an L1 decision with audit record.
- All displayed scores are computed from stored data; where source data is demo, the UI badges the value `DEMO`.
- NLRI recalculation triggers: scheduled (daily in NORMAL), on mode change, on major transaction thresholds in DISASTER.

---

## 13. Integration Architecture

### 13.1 Principles

- **API-first:** every business capability is a versioned REST endpoint under `/api/v1/...` with an OpenAPI contract. Frontend and external systems consume the same contracts.
- **Event-ready:** domain events (`DemandSubmitted`, `AllocationApproved`, `ShipmentDelivered`, `ModeChanged`, …) are emitted through an internal event interface today; the interface targets a future message broker without consumer changes.
- **Existing systems are assets:** WARLOG follows `ASSESS → INTEGRATE → MODERNIZE → CONSOLIDATE → SCALE`. **InaLOGPAL and future BNPB systems are never overwritten or replaced without an explicit, approved migration strategy.**

### 13.2 Integration pattern per external system

| Step | Activity | Output |
|---|---|---|
| ASSESS | Inventory the system's data, APIs/files, ownership, quality | System assessment record (D20) |
| INTEGRATE | Read-only sync via IntegrationEndpoint + SyncJob with explicit DataMapping | Mirrored datasets, provenance-tagged |
| MODERNIZE | Wrap legacy function behind WARLOG API façade | Strangler façade, zero downtime |
| CONSOLIDATE | Migrate capability domain-by-domain after dual-run reconciliation | Approved migration decision (L1) |
| SCALE | Onboard onto target enterprise stack | Target-state service |

### 13.3 Planned integration surfaces

InaLOGPAL (inventory/equipment reference data) · BMKG early-warning feeds (ALERT mode triggers) · Basarnas/TNI/Polri logistics coordination (future) · national identity/SSO (OIDC) · object storage for D19 evidence · IoT ingestion gateway (D17, future) · OpenTelemetry exporter (future observability backend).

---

## 14. UI/UX Design System

- **Identity:** BNPB visual identity. Logo is a configurable, replaceable asset (placeholder labeled "BNPB LOGO" until the official asset is provided — never recreated, distorted, or recolored).
- **Palette:** White (base) · BNPB Navy Blue (primary/structure) · BNPB Orange (action/alert accent) · Light Gray (surfaces/dividers). Solid fills; no excessive gradients, shadows, or rounded cards; no neon/cyberpunk/gaming styling.
- **Character:** modern, minimalist, elegant, government-enterprise, national-command-center, executive intelligence. Generous whitespace; left-aligned content; strong typographic hierarchy.
- **Language:** all UI labels in **Bahasa Indonesia** (e.g. Dashboard Nasional, Inventaris, Gudang, Peralatan, Distribusi, Peta Nasional, Intelijen Logistik, Resiliensi).
- **Mode awareness:** persistent operational-mode chip/banner (NORMAL gray · ALERT orange · DISASTER navy/orange high-contrast · RECOVERY blue-gray); mode changes recompose navigation priority and dashboard sections without route changes.
- **Structure:** top bar (logo, product name, mode chip, org/scope indicator, user menu) + cluster-filtered left navigation + content area using the SUMMARY → DETAIL → ANALYSIS → ACTION hierarchy.
- **Components:** shadcn/ui + Tailwind; lucide icons; Recharts for indicators; Leaflet-compatible national map; `DEMO` badge component for all seeded data; sonner toasts for action feedback.
- **Responsive:** desktop-first command layouts that degrade cleanly to tablet/mobile for field roles (C5/C6).

---

## 15. Development Roadmap

| Phase | Name | Scope | Exit criteria |
|---|---|---|---|
| **0** | Foundation (THIS DELIVERABLE) | Architecture document, approval gate | This document approved |
| **1** | Platform Skeleton | Auth (JWT, OIDC-ready), RBAC + org/geo scope enforcement, org/user/role admin, mode-aware shell, BNPB design system, audit middleware, OpenAPI baseline, DEMO seed (regions, orgs, users C1–C10) | A user per cluster can log in and sees a different, correctly-scoped shell; all actions audited |
| **2** | Core Logistics Backbone | Master data (items, regions), Warehouse + Inventory (append-only transactions, balances), Equipment + Maintenance registry; cluster dashboards C3/C4/C5 | End-to-end stock in/out with correct scoping; readiness scores stored |
| **3** | Response Workflow | Disaster events, Demand → Allocation (human decision) → Distribution (shipments, routes, POD) with mode-aware priorities; C2/C6/C7 dashboards | Full demand-to-delivery flow executable in DISASTER mode with audit chain |
| **4** | GIS + Resilience | Peta Nasional layers, regional readiness choropleth, NLRI computation v1, risk & alerts; C1 executive picture complete | Executive dashboard shows all 8 national indicators + map |
| **5** | Intelligence & Integration | Alert rules engine, AI recommendation governance workflow (schema + validation UX), InaLOGPAL assessment & read-only integration, document/evidence storage | Recommendation→validation→decision chain demonstrable; first external sync job live |
| **6** | Hardening & Migration Prep | Security test pack (negative scope tests), performance baseline, OpenTelemetry hooks, PostgreSQL/PostGIS migration runbook, HA/backup design | Production-readiness review passed |

**Gate rule:** each phase ends with stakeholder review; no phase starts without approval of the previous phase's output.

---

## 16. Technical Risks

| # | Risk | Impact | Mitigation |
|---|---|---|---|
| R1 | PostGIS unavailable in current environment; spatial ambitions exceed MongoDB geo | Medium | Migration-safe GIS repository (§5.4, §9.3); constrain v1 spatial features to points/lines/polygons + choropleth |
| R2 | Mongo-specific query logic leaks into business code, blocking migration | High | Repository interfaces; code-review rule; no driver types above repository layer |
| R3 | Referential integrity not enforced by document DB | High | Application-level validation in domain services; integrity check jobs; transactional outbox pattern for multi-entity writes |
| R4 | Scope/authorization bypass (org/geo leak) | Critical | Server-side scope predicates in repository layer + negative security tests per release + C10 audit |
| R5 | Single-pod Mongo not national HA | Medium (now) | Accepted for foundation; HA/backup design in Phase 6; exportable audit trail |
| R6 | Demo data mistaken for real operations | Medium | `is_demo` flag + visible DEMO badge on every seeded surface |
| R7 | Scope of 12 modules encourages big-bang build | Medium | Phased roadmap with approval gates; foundation stage builds architecture + skeleton only |
| R8 | Legacy integration (InaLOGPAL) undocumented/unstable | Medium | ASSESS-first integration pattern; read-only sync; façade strategy |
| R9 | AI features pressure toward automation | Governance | Mandatory human-validation chain enforced in data model (§11), not just policy |
| R10 | Bahasa Indonesia domain terminology drift | Low | Glossary (§17) as single source; UI copy reviewed per phase |

---

## 17. Assumptions

1. Emergent environment provides React + FastAPI + MongoDB only; PostgreSQL/PostGIS is confirmed **unavailable** and the target stack remains the documented long-term architecture.
2. The official BNPB logo asset will be supplied later; a labeled placeholder is used meanwhile.
3. UI language is Bahasa Indonesia; documentation is English.
4. All seed data is synthetic and flagged `DEMO`; no real BNPB operational data is used.
5. InaLOGPAL and other existing BNPB systems remain authoritative until an approved migration decision exists.
6. AI is advisory only; every high-impact decision requires a recorded human authorization at the correct decision level.
7. JWT auth is stage-1; the identity layer is OIDC-abstracted for future BNPB SSO.
8. Indonesian administrative geography uses Kemendagri region codes; national map uses open-license boundaries.
9. This document is the approval gate: **implementation of Phase 1 begins only after stakeholder approval of this foundation.**
10. Naming: "WARLOG" / "WARLOK" in program material refer to the same platform — **Warung Logistik BNPB**; system naming standardized to **WARLOG**.

---

## 18. Glossary (UI / Domain Terms)

| Bahasa Indonesia | English | Domain |
|---|---|---|
| Dashboard Nasional | National Dashboard | Command |
| Peta Nasional | National Map | GIS |
| Kejadian Bencana | Disaster Event | D03 |
| Inventaris / Stok | Inventory / Stock | D04 |
| Gudang | Warehouse | D05 |
| Peralatan | Equipment | D06 |
| Kebutuhan | Demand | D07 |
| Alokasi | Allocation | D08 |
| Distribusi / Pengiriman | Distribution / Shipment | D09/D10 |
| Bukti Terima | Proof of Delivery | D09 |
| Intelijen Logistik | Logistics Intelligence | D14–D16 |
| Resiliensi | Resilience (NLRI) | Resilience |
| Jejak Audit | Audit Trail | D18 |
| Mode Operasi | Operational Mode | NORMAL/SIAGA/DARURAT/PEMULIHAN |
| Kesiapan | Readiness | D05/D06 |
| Peringatan | Alert | D15 |
| Rekomendasi AI | AI Recommendation | D16 |

---

*END OF WARLOG FOUNDATION v1.0 — Awaiting approval to proceed to Phase 1 (Platform Skeleton).*
