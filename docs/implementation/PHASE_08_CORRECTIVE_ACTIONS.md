# Phase 08 — Corrective Actions Log

| # | Defect Found in Phase 8 | Root Cause | Fix Applied | Verification |
|---|---|---|---|---|
| 1 | `public_user` could load `portal.php` ERP dashboard | `PortalController::handle()` did not redirect `public_user` away from ERP | Added `if (($user['role_slug'] ?? '') === 'public_user') { Response::redirect($app->url('index.php')); }` in `app/Controllers/PortalController.php` | `verify_auth_system.php` (`HTTP 302` to `index.php`) |
| 2 | `verify_auth_system.php` & `verify_platform.php` targeted `http://localhost/YSERF/public` and legacy sidebar | Hardcoded XAMPP path and pre-redesign sidebar checks | Updated `$baseUrl` to `APP_BASE_URL` and updated layout assertions to match horizontal public nav | `verify_auth_system.php` (46/46) & `verify_platform.php` (52/52) |
| 3 | `chillerlan/php-qrcode` v6 constant mismatch in `DocumentStudioService` | `QRCode::OUTPUT_MARKUP_SVG` removed in v6 | Updated to `QRMarkupSVG::class` and `EccLevel::M` | `verify_phase8_erp.php` generated `YSERF-DON-2026-9001.pdf` |
