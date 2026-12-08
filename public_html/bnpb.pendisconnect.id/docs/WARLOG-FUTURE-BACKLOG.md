# WARLOG — FUTURE ENHANCEMENT BACKLOG

**Status:** BACKLOG / FUTURE ROADMAP — **NOT scheduled for implementation now.**
**Governance:** These items are documented as future requirements only. No code, schema, or API for these items is to be built until the relevant phase is approved per the roadmap gate rule (WARLOG-FOUNDATION §15). They must not introduce scope creep into the current stabilization effort. Clean extension points already present in the codebase are noted per item so future work is additive and non-breaking.

**Recorded:** September 2026 (post Phase 5b). Origin: enhancement suggestions raised during Phase 5b review; explicitly deferred by stakeholder.

---

## BL-01 — Real-time CRITICAL Notification

| Field | Detail |
|---|---|
| **Feature name** | Real-time CRITICAL alert notification & delivery |
| **Business purpose** | Ensure decision-makers (C1/C2) and affected regional users (C7) are actively pushed CRITICAL alerts (critical shortages, high risks, low warehouse readiness) in real time instead of relying on manual page refresh — reduces time-to-awareness during DISASTER/ALERT modes. |
| **Affected WARLOG domain** | D15 Alerts (primary), D02 Organization & User (recipient resolution), Command & Intelligence modules; mode-aware shell (TopBar). |
| **Dependencies** | Alert Rules Engine (BL-source already delivered in Phase 5b, `alert_service.py`); authenticated session; operational-mode context; a push transport (SSE or WebSocket) not yet present in the platform. |
| **Data requirements** | New `Notification` entity `(public_id, alert_id/rule_key, recipient_user_id, cluster_scope, region_code, severity, channel[IN_APP|EMAIL|SMS], status[UNREAD|READ|DISMISSED], created_at, read_at)`; optional `NotificationDeliveryLog`. Alerts already carry `severity`, `region_code`, `rule_key` (reusable keys). |
| **API requirements** | `GET /api/notifications` (scoped list + unread count), `POST /api/notifications/{id}/read`, and a streaming endpoint `GET /api/notifications/stream` (SSE) or `WS /api/ws/notifications`. Additive; no change to existing `/api/alerts` contract. |
| **Security requirements** | Server-side geo + org + cluster scope on every notification (never deliver an alert outside a user's authorized scope); RBAC (`intelligence.view` minimum); rate limiting on the stream; classification respected; all deliveries auditable (D18). No client-side scope filtering. |
| **Recommended future phase** | Phase 5 (Intelligence & Integration) extension, hardened in Phase 6. |
| **Implementation priority** | Medium. |
| **Clean extension point (existing)** | `alert_service.evaluate()` already produces scoped alert docs with stable `rule_key`; a future notification fan-out consumes its output without changing rule logic. |

---

## BL-02 — GPS / Location & Timestamp Metadata for Photo Evidence

| Field | Detail |
|---|---|
| **Feature name** | Geotagged, time-stamped proof-of-delivery evidence |
| **Business purpose** | Strengthen evidentiary value and auditability of proof-of-delivery: capture where and when field evidence was taken, enabling verification that aid reached the intended location — important for oversight (C10) and anti-fraud. |
| **Affected WARLOG domain** | D19 Documents & Evidence (primary), D09 Distribution, D18 Audit/Governance, D11 GIS (map plotting of evidence points). |
| **Dependencies** | Evidence upload (delivered Phase 5b, `document_service.py`); browser Geolocation API + user consent on the field client; device clock trust considerations. |
| **Data requirements** | Extend `Document` (evidence) with `geo_point {lat, lng, accuracy_m}`, `captured_at` (client capture time, distinct from `uploaded_at`), optional `device_meta`. Location fields classified RESTRICTED. |
| **API requirements** | Extend `POST /api/shipment/{id}/evidence` to accept optional multipart form fields `lat`, `lng`, `accuracy_m`, `captured_at` (backward compatible — evidence without geo still valid). Optionally expose evidence points to the GIS layer via existing `/api/map/features` (additive layer). |
| **Security requirements** | Explicit user consent before capturing location; location data classified RESTRICTED and only visible to authorized clusters; geo-scope enforced on read; SHA-256 hash already covers file integrity — extend to cover the metadata block if used as legal evidence; audit capture events. |
| **Recommended future phase** | Phase 4 (GIS) / Phase 5. |
| **Implementation priority** | Medium-Low. |
| **Clean extension point (existing)** | `document_service.upload_evidence()` builds a single metadata dict — geo fields can be added there without touching the storage/hash path; evidence already carries `region_code`. |

---

## BL-03 — Admin-configurable Warning Thresholds

| Field | Detail |
|---|---|
| **Feature name** | Configurable alert-rule thresholds (no-code administration) |
| **Business purpose** | Allow authorized administrators to tune alert sensitivity (e.g., stock shortage %, warehouse readiness cut-offs, risk score bands) to national policy or seasonal posture without a code deployment — keeps the platform responsive to changing standards. |
| **Affected WARLOG domain** | D15 Alerts + D01 Master Data (versioned configuration); relates to Resilience (NLRI weights follow the same governance pattern). |
| **Dependencies** | Alert Rules Engine (delivered Phase 5b) whose thresholds are currently constants in `alert_service.py`; admin RBAC; audit. Mirrors the foundation rule that NLRI weights change only via an L1 decision with audit. |
| **Data requirements** | New `AlertRuleConfig` entity `(rule_code, thresholds{...}, version, effective_at, updated_by, previous_version_ref)` — versioned & append-history; seeded with current defaults so behavior is unchanged at cutover. |
| **API requirements** | `GET /api/alerts/rules/config`, `PUT /api/alerts/rules/config` (authorized change, creates a new version); `alert_service.evaluate()` reads thresholds from config instead of constants. Existing `/api/alerts` + `/api/alerts/evaluate` contracts unchanged. |
| **Security requirements** | Restricted to `admin.write` / L1-authorized roles; every change audited with before/after (D18); config versioned and reversible; validation to prevent nonsensical thresholds (e.g., CRITICAL band above WARNING band). |
| **Recommended future phase** | Phase 5 / Phase 6. |
| **Implementation priority** | Medium. |
| **Clean extension point (existing)** | `alert_service.RULES` catalogue + threshold constants are centralized in one module; a future config loader replaces the constants with a single injection point. |

---

## BL-04 — InaLOGPAL SKU Mapping UI

| Field | Detail |
|---|---|
| **Feature name** | Interactive external-to-WARLOG SKU reconciliation & mapping |
| **Business purpose** | Let data/analyst users resolve the "unmatched" external reference items produced by the InaLOGPAL sync into canonical WARLOG SKUs, improving master-data completeness and the quality of cross-system logistics reporting. |
| **Affected WARLOG domain** | D20 System Integration (primary), D01 Master Data, D12 Supplier (indirect). |
| **Dependencies** | InaLOGPAL read-only sync + reconciliation (delivered Phase 5b, MOCKED, `integration_service.py`); WARLOG item master (D01). |
| **Data requirements** | New `DataMapping` entity `(source[InaLOGPAL], ext_sku, warlog_sku, status[SUGGESTED|CONFIRMED|REJECTED], mapped_by, mapped_at, note)`; consumes existing `external_datasets` + `items`. Source records remain read-only mirrors (never mutated). |
| **API requirements** | `GET /api/integrations/inalogpal/unmatched`, `POST /api/integrations/inalogpal/mapping` (create/confirm a mapping), `GET /api/integrations/inalogpal/mappings`. Additive to existing `/api/integrations/*` endpoints. |
| **Security requirements** | Restricted to C8 Data/AI/GIS Analyst and/or `admin.write`; read-only source integrity preserved (ASSESS→INTEGRATE principle — never overwrite the source system); all mappings audited; classification INTERNAL. |
| **Recommended future phase** | Phase 5 (Intelligence & Integration). |
| **Implementation priority** | Medium. |
| **Clean extension point (existing)** | `integration_service.sync_inalogpal()` already returns a `reconciliation.{matched, unmatched}` structure; a future mapping UI/API consumes `unmatched` directly. |

---

## Summary Table

| ID | Feature | Domain | Phase | Priority |
|---|---|---|---|---|
| BL-01 | Real-time CRITICAL notification | D15 | 5 (ext) / 6 | Medium |
| BL-02 | Geotagged/timestamped evidence | D19 / D09 / D11 | 4 / 5 | Medium-Low |
| BL-03 | Admin-configurable thresholds | D15 / D01 | 5 / 6 | Medium |
| BL-04 | InaLOGPAL SKU mapping UI | D20 / D01 | 5 | Medium |
| BL-05 | Notification preferences (mark-all-read, severity filter) | D15 | future | Low |
| BL-06 | Geotagged evidence points on National Map layer | D19 / D11 | future | Low |
| BL-07 | Full notification history page (search + date range) | D15 / D18 | future | Low |
| BL-08 | Mismatch Management (lifecycle, search/filters, detail, audit) | D20 / D18 / D01 | 5 | High |

**Status update (Sep 2026):** BL-01 ✅ DELIVERED (Phase 3A), BL-02 ✅ DELIVERED (Phase 3B), BL-03 ✅ DELIVERED (Phase 3C), BL-04 ✅ DELIVERED & SIGNED OFF (Phase 3D), BL-05 ✅ DELIVERED (notification preferences: mark individual read, mark-all-read with severity scope, severity filter), BL-07 ✅ DELIVERED (notification history: search, date range, severity/status/read filters, pagination — page `/notifikasi`), **BL-06 ✅ DELIVERED** (geotagged handover evidence layer on the Peta Resiliensi Nasional + `GET /api/map/evidence-points`; demo dataset now carries a CRITICAL+WARNING severity mix). Still explicitly DEFERRED by the stakeholder: **Mismatch Export (CSV)**, **Notification Digest** and **Bulk Resolve** (BL-04 follow-ups).

**Gate rule reminder:** none of the above begins without approval of the current phase's sign-off and the target phase's entry.

**BL-06 follow-up delivered (Sep 2026):** *Evidence Time Filter* — capture-time (`date_from` / `date_to`) window on `GET /api/map/evidence-points` + Dari/Sampai inputs with 7 hari / 30 hari / Semua presets on the Peta Resiliensi Nasional. Remaining map/notification enhancements held as backlog: **Evidence Clustering**, **Map Snapshot**, **Mismatch Export (CSV)**, **Bulk Resolve**, **Notification Digest**.

---

## BL-08 — Mismatch Management ✅ DELIVERED & VERIFIED (Sep 2026)

| Field | Detail |
|---|---|
| **Feature name** | Operational mismatch-management workflow over the BL-04 commodity reconciliation engine |
| **Business purpose** | BL-04 only *detects* commodity mismatches between the InaLOGPAL mirror and the WARLOG master. BL-08 turns those findings into an accountable work queue: an operator can search and filter the queue, inspect a single mismatch in depth, claim it for review, and close it with a written justification that is permanently attributed to a named resolver at a recorded time. |
| **Affected WARLOG domain** | D20 System Integration (primary), D18 Audit & Oversight, D01 Master Data. |
| **Dependencies** | BL-04 detection engine (`datamapping_service.py`, SIGNED OFF — consumed read-only, never modified); InaLOGPAL read-only mirror; `items` master; `stock_balances` (for affected-region derivation); append-only audit log. |
| **Data requirements** | New `mismatch_state` collection (unique index on `key`) holding the persisted lifecycle: `status` (OPEN / UNDER_REVIEW / RESOLVED), `signature`, `review{by,at,note}`, `resolution{...}`, `first_detected_at`, `last_seen_at`, `reopened_count` and an append-only `history[]` of `{from,to,by,at,reason,note}`. Findings themselves stay DERIVED (never persisted), so detection remains the single source of truth; resolutions continue to live in BL-04's versioned `mapping_resolutions`. |
| **API requirements** | `GET /api/mismatches` (q + severity/status/type/region filters, summary rollups, filter catalogue), `GET /api/mismatches/{key}` (source-vs-target projection, difference, affected locations, workflow history, permission-gated audit rows), `POST /api/mismatches/{key}/review` (`action: START \| RELEASE`), `POST /api/mismatches/{key}/resolve` (delegates the actual resolution to BL-04, records the transition). |
| **Security requirements** | Read = `sku.map.view` (C2, C8, C9, superadmin); write = `sku.map.manage` (C8, C9, superadmin). Audit rows inside the detail projection are additionally gated on `audit.view` (`audit_visible` false + empty `audit[]` otherwise). Every transition emits `mismatch.review.start` / `mismatch.review.release` / `mismatch.resolve` on entity `mismatch`. External source data stays read-only — ASSESS→INTEGRATE preserved. |
| **Lifecycle rules** | OPEN → UNDER_REVIEW → RESOLVED, plus UNDER_REVIEW → OPEN (release) and a direct OPEN → RESOLVED path (kept for BL-04 contract compatibility). A second START is rejected and names the current reviewer; RELEASE only from UNDER_REVIEW; resolution is rejected once RESOLVED; justification is MANDATORY (a rejected resolve mutates nothing). Re-detection safety: when a resolution stops applying, the mismatch auto-reopens to OPEN with `reopened_count + 1` and a `system` REOPENED history entry. |
| **Frontend** | New page `/ketidaksesuaian` ("Ketidaksesuaian Komoditas", Tata Kelola group, `sku.map.view`). BL-04's `/pemetaan-sku` page was NOT modified. |
| **Verification** | `backend/tests/test_bl08.py` 76/76 PASSED; full backend regression 344/344 PASSED; independent backend agent ran 79 additional adversarial probes across 10 areas with zero defects; independent UI agent passed all 29 checks across two runs. |
| **Out of scope (still DEFERRED)** | Evidence Clustering, Map Snapshot, **Mismatch Export (CSV)**, **Bulk Resolve**, Notification Digest. |
