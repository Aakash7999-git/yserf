# Phase 08 — Security Audit Report

## Verified Controls & Test Evidence

| Control | Test / Inspection | Result |
|---|---|---|
| **SQL Injection** | PDO prepared statements enforced across `Auth.php`, `PortalController.php`, `PublicController.php`, `routes/api.php` (raw `$stuId` interpolation in `collect_fee` eliminated in Phase 2). | **PASS** |
| **CSRF Protection** | `POST api.php?action=enquiry` without token returns HTTP `403`. | **PASS** |
| **XSS Prevention** | `View::e()` (`htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')`) used across public and ERP views. | **PASS** |
| **IDOR / BOLA** | Student blocked from `admin` (`403`), `finance` (`403`), `approve_admission` (`403`), `issue_document` (`403`); Donor blocked from student `document.php` (`403`); `public_user` redirected from `portal.php` (`302`). | **PASS** |
| **Session & Account Security** | `session_regenerate_id(true)`, `HttpOnly` + `SameSite=Lax`, 5-attempt lockout, single-use reset tokens (`410` on reuse), uniform `401` on bad password for suspended users. | **PASS** |
| **Payment & Webhook Security** | HMAC-SHA256 `hash_equals` signature checks; invalid signature (`400`) & webhook (`401`) rejected; no secrets in JS/HTML. | **PASS** |
| **CSV Formula Injection** | `Security::csvSafe('=CMD|calc')` returns `'=CMD|calc`. | **PASS** |
| **Compliance Guardrails** | 80G disabled by default; Degree/Diploma issuance returns `403`; Auto-DOI disabled. | **PASS** |
