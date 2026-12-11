# YSERF Test Report

Test date: 11 December 2026

## Executed tests

| Test | Expected | Actual | Result |
|---|---|---|---|
| Public index HTTP response | 200 response | 200 response | Pass |
| Public API CSRF endpoint | CSRF token returned | Token returned | Pass |
| PHP API syntax | No parse error | No parse error | Pass |
| Security PHP syntax | No parse error | No parse error | Pass |
| Environment, database, auth and permission syntax | No parse error | No parse error | Pass |
| Enquiry submission with valid CSRF | Submission succeeds | Submission succeeded; test record removed | Pass |
| Document verification with unknown serial | 404 JSON response | 404 JSON response | Pass |
| Public login with invalid account | Authentication failure | 401-style JSON failure | Pass |
| Inline JavaScript syntax | Node syntax check succeeds | Node syntax check succeeded | Pass |
| Database schema import | Core tables created | 11 tables and 7 foreign keys confirmed | Pass |
| Authentication migration | Auth columns added | Columns confirmed | Pass |
| Login page HTTP response | 200 response | 200 response | Pass |
| Protected admin HTTP response without session | Redirect to login | 302 redirect to login.php | Pass |
| Admin/login PHP syntax | No parse error | No parse errors | Pass |
| Sidebar JavaScript syntax | Node syntax check succeeds | Sidebar script syntax check succeeded | Pass |
| Login JavaScript syntax | Node syntax check succeeds | Inline login script syntax check succeeded | Pass |

## Not executed

- Browser visual and responsive testing.
- Full role permission matrix.
- Admission approval workflow.
- Payment verification.
- PDF/QR generation.
- File upload security.
- Staging deployment.
- Backup restoration.
- Load/performance testing.

## Known issue resolved during restructuring

The public API initially threw `Yserf\Auth` class-not-found. Explicit Auth and Permissions includes were added to `routes/api.php`; subsequent login and verification smoke tests passed.
