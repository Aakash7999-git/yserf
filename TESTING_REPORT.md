# YSERF Testing Report

**Date:** 12 December 2026  
**Branch:** `redesign/platform-v2`  
**Automated Suites:** [tests/verify_platform.php](file:///C:/xampp/htdocs/YSERF/tests/verify_platform.php) (`52 passed, 0 failed`) & [tests/verify_auth_system.php](file:///C:/xampp/htdocs/YSERF/tests/verify_auth_system.php) (`46 passed, 0 failed`) — **98 passed, 0 failed total**

## Executed Checks & Observed Results

1. **PHP Syntax (`php -l`)**: Checked all 60 PHP files across `app/`, `config/`, `routes/`, `public/`, `resources/`, `database/`, `tests/` — **0 syntax errors**.
2. **Public Website (15-Section Landing Page + 17 Pages + Left Sidebar + Bilingual EN/HI)**: All 17 `?page=` views returned `HTTP 200` with zero PHP warnings/errors; verified that `home.php` renders all 15 landing page sections (including separate Vision/Mission/Objectives cards, Research, Events/FDPs, Awards, Gallery, Donations, News, and On-Page Contact Form), `public.php` renders the left vertical `#portal-sidebar` without `.navbar-nav`, **Donate Now** and **Portal Login** remain strictly inside `<header class="yserf-public-header">` outside the sidebar, and `?lang=hi` renders Devanagari (`युवा शक्ति`).
3. **WebP Image Asset Verification**: All 33 unique DB & layout `.webp` paths verified present on disk in `public/assets/images/`.
4. **Authentication & Unauthenticated Protection**:
   - `portal.php` and `admin.php` unauthenticated requests returned `HTTP 302` redirecting to `login.php`.
   - `POST` to `api.php?action=enquiry` without CSRF token returned `HTTP 403`.
5. **Document Verification API**:
   - `GET api.php?action=verify&serial=YSERF-DON-2026-9001` returned `HTTP 200` (`success: true`).
   - Unknown serial returned `HTTP 404`.
6. **Role-Based Access Control (RBAC) & Dashboards**:
   - `super_admin` (`admin@yserf.org`) -> `portal.php?module=admin&section=users` (`HTTP 200`).
   - `student` (`aarav.s@yserf-scholar.org`) -> `portal.php?module=admin&section=users` (`HTTP 403 Forbidden`).
   - `donor` (`donor@yserf.org`) -> `portal.php?module=finance&section=expenses` (`HTTP 403 Forbidden`).
   - `faculty` (`faculty@yserf.org`) -> `portal.php?module=academic&section=attendance` (`HTTP 200`).
   - `accounts` (`accounts@yserf.org`) -> `portal.php?module=fees&section=collection` (`HTTP 200`).
   - `founder_trustee`, `board_trustee`, `institution_head`, `office_staff`, `admission_coordinator`, `volunteer`, `researcher` dashboards all returned `HTTP 200`.
   - Multi-role account (`hod@yserf.org`) triggered `needsRoleSelection` and rendered `workspace.php` (`HTTP 200`).
7. **Database Persistence Smoke Tests**:
   - Public enquiry `POST` persisted to `contact_enquiries` (`HTTP 201`) and cleaned up.
   - Public admission `POST` allocated transactional reference `YSERF-ADM-2026-0001` (`HTTP 201`) and cleaned up.

**Total Automated Assertions:** `52 passed, 0 failed` in [verify_platform.php](file:///C:/xampp/htdocs/YSERF/tests/verify_platform.php) + `46 passed, 0 failed` in [verify_auth_system.php](file:///C:/xampp/htdocs/YSERF/tests/verify_auth_system.php) (**98 passed, 0 failed**):
8. **Role-Based Auth, Registration & Token Security (`verify_auth_system.php`)**:
   - All 10 authentication screens (`login.php`, `register.php`, `forgot-password.php`, `reset-password.php`, `verify-email.php`, `account-status.php` for `pending_verification`, `pending_approval`, `suspended`, `rejected`, `locked`, `logged_out`, `expired`, plus `unauthorized.php` returning `HTTP 403`) verified in EN and HI.
   - Public registration strictly rejects privileged roles (`super_admin`, `board_trustee`, `accounts`) with `HTTP 403` and duplicate emails with `HTTP 409`.
   - Full Faculty onboarding flow: `register` -> `pending_verification` block -> hashed email verification -> `pending_approval` block -> Admin portal approval -> active faculty dashboard -> Admin suspension block -> non-revealing `HTTP 401` on wrong password for suspended user.
   - Full `public_user` auto-activation flow upon email verification and dedicated `public_user` dashboard rendering.
   - Password recovery: uniform non-revealing responses on `forgot_password`, single-use SHA-256 reset token validation & `HTTP 410` rejection on reuse, plus login with new password.
   - Logout confirmation (`logged_out`) and session expiry hint (`expired`) redirect verification.

## Scope Not Tested in Automated Suite

- Live Chrome DevTools visual viewport screenshots (Chrome remote debugging was unavailable on the host during this session; responsive layout rules for `320px`, `375px`, `425px`, `768px`, `1024px`, `1366px`, and `1920px` were audited in stylesheets and views).
- Print-to-PDF rendering in a desktop browser.
- Production payment gateway webhook verification (gateway integration remains `TBC` until merchant credentials are supplied).
