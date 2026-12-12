# YSERF Enterprise ERP — Recommended Implementation Roadmap

Aligned with SRS Section 19 and gated by client confirmation of Open Issues (`OI-01` to `OI-17`).

---

## Phase 0: Discovery, Audit & Approval Gate (CURRENT)
- **Deliverables:** Complete SRS analysis, existing system audit, role-permission matrix, login/dashboard/module/DB/UI architecture documents.
- **Exit Condition:** User reviews analysis and approves Phase 1–7 execution order and module scope.

## Phase 1: Login Reconstruction, ERP UI Shell & Security Hardening
- Redesign `resources/views/layouts/auth.php`, `resources/views/auth/login.php`, and `public/login.php` (unified enterprise login, `Inter`, no pre-auth role dropdown).
- Build `erp-portal.css` & refactor `resources/views/layouts/portal.php` (restrained `#172A45` enterprise shell, 11-group sidebar, breadcrumbs, search/filter/pagination patterns).
- Enforce `AccessPolicy` department/institution/owner scoping across `PortalController` and `routes/api.php`.
- Disable hardcoded `"80G Donation Receipt"` label until statutory verification flag is enabled; add rate limiting on public forms.

## Phase 2: Role-Based Dashboards & Governance / Administration (Module O)
- Refactor `DashboardService` for all 13 authenticated roles with real scoped DB metrics and configurable KPI cards.
- Complete User Lifecycle, Multi-Role Assignment, Approvals Queue, Document Numbering config, and Audit/Security Log viewers.

## Phase 3: Organisation, Courses & Student / Academic ERP (Modules A, B, C, D, E)
- Department/Institution hierarchy & unit-head scoping.
- Course & Batch management, Admission review/clarification/approval workflow, Student Master, Attendance Sessions & Corrections, Assessments & Approver-Gated Results, Fee Structures & Collections.

## Phase 4: NGO, Volunteers, Research, Events & Awards (Modules F, G, H, I, J)
- NGO projects, restricted beneficiary records with consent, Volunteer screening & QR ID cards.
- Research submission, reviewer assignment & repository (no auto-DOI).
- Events/FDPs with sessions, speakers, attendance & feedback; Awards jury & nominations.

## Phase 5: Document & Certificate Studio (Module K)
- Install maintained PHP PDF & QR libraries.
- Template studio, atomic serial allocation, server-side PDF generation, opaque QR tokens, public verification masking, revocation & bulk issuance.

## Phase 6: Razorpay Payments, Donations & Operational Finance (Modules L, M)
- Server-side Razorpay order creation, signature verification, idempotent webhook handler, duplicate protection.
- Donation campaigns, general receipts (80G gated), refunds, operational income/expense register, multi-level approvals & reconciliation exports.

## Phase 7: Hardening, UAT & Production Readiness
- Security & IDOR verification, CSV formula injection protection, backup/restore drill, UAT test execution, and handover documentation.

## Future Phase (Deferred per SRS 4.1 & 8.14)
- Email, SMS, WhatsApp, and In-App Notification providers using the Phase 2/6 event hooks.
