# YSERF Security Findings Log (Reconciled — Phase 8)

| ID | Severity | Component | Finding | Remediation & Evidence | Status |
|---|---|---|---|---|---|
| SEC-01 | High | `routes/api.php` | Hardcoded `"80G Donation Receipt"` without verified 80G status | Replaced with `"General Donation Receipt (दान रसीद)"` gated on `org_settings['80g_enabled'] === '1'`. | **Resolved (Verified)** |
| SEC-02 | High | `PortalController.php`, `AccessPolicy.php`, `document.php` | Module permissions checked, but record-level IDOR scoping incomplete | Enforced `AccessPolicy::canAccessStudentRecord()`, `department_id`, owner scoping, and `public_user` ERP redirect. Verified via `verify_phase8_erp.php`. | **Resolved (Verified)** |
| SEC-03 | Medium | `routes/api.php`, `Security.php` | Public forms lacked rate limiting | Added `Security::checkRateLimit()` (15 req / 300s per IP+action). | **Resolved (Verified)** |
| SEC-04 | Medium | `public/login.php`, `auth/login.php` | Pre-login role selector dropdown created UX confusion | Removed pre-login role dropdown; unified login resolves roles server-side post-auth. | **Resolved (Verified)** |
| SEC-05 | Low | `Security.php` | CSV exports must neutralize formula injection | Added `Security::csvSafe()`, verified via `verify_phase8_erp.php`. | **Resolved (Verified)** |
