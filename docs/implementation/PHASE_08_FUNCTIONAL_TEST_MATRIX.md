# Phase 08 — Functional Test Matrix

| Domain / Role | Test Scope | Evidence | Status |
|---|---|---|---|
| **Authentication (14 Categories)** | Login, wrong password (401), lockout, suspended, reset token (single-use), email verification, multi-role workspace, logout, expired session, `public_user` redirect from ERP | `verify_auth_system.php` (46/46) | **PASS** |
| **Public Website (17 Pages + HI)** | All 17 pages HTTP 200, Hindi Devanagari, 33 WebP images on disk, editorial horizontal nav without ERP sidebar, enquiry + admission POST | `verify_platform.php` | **PASS** |
| **RBAC & 13 ERP Dashboards** | `super_admin`, `founder_trustee`, `board_trustee`, `department_head`, `institution_head`, `faculty`, `office_staff`, `accounts`, `admission_coordinator`, `student`, `volunteer`, `researcher`, `donor` | `verify_platform.php` + `verify_phase8_erp.php` | **PASS** |
| **Document Studio & QR** | Dompdf + QRCode v6 PDF generation outside webroot (`YSERF-DON-2026-9001.pdf`), degree/diploma block (403), protected `document.php` (302 unauth, 403 donor, 200 admin), public `verify` (200/404) | `verify_phase8_erp.php` + `verify_platform.php` | **PASS** |
| **Razorpay Gateway** | Order creation without keys (`503` — no fake payment), invalid signature (`400`), invalid webhook signature (`401`). Live/test-mode checkout blocked awaiting `OI-09` merchant keys. | `verify_phase8_erp.php` | **GUARDED / KEYS PENDING** |
| **CMS Maker-Checker** | Author without `cms.approve` forced to `pending_review`; admin CMS screens 200 | `verify_platform.php` | **PASS** |
