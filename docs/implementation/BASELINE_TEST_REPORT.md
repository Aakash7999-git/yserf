# Baseline Test Report (Gate 0)

- **Date:** 2026-12-12 21:26 IST
- **Git Branch & Commit:** `ashutosh` @ `cb92b69`
- **PHP Version:** `8.3.36` | **MySQL Version:** `8.0.46` | **Composer:** `2.11-dev`

## 1. Automated Baseline Checks

| Check | Command | Result | Notes |
|---|---|---|---|
| Composer Validation | `composer validate --no-check-publish` | **PASS** | Valid `composer.json` (warning: no license field) |
| PHP Syntax Lint | `php -l` across `app/`, `public/`, `routes/`, `resources/` | **PASS** | 0 syntax errors |
| DB Connectivity | `mysql -u root yserf -e "SHOW TABLES;"` | **PASS** | 53 InnoDB tables, 14 roles, 49 permissions, 14 users |
| Auth Test Suite | `php tests/verify_auth_system.php` | **ENV MISMATCH (0/46)** | Script hardcodes `http://localhost/YSERF/public` (Apache port 80 returning 404); local PHP dev server runs on `http://127.0.0.1:8000`. |
| Platform Test Suite | `php tests/verify_platform.php` | **ENV MISMATCH (2/52)** | Same hardcoded XAMPP URL; 33 WebP image files verified on disk (`PASS`), unknown serial 404 (`PASS`). |
| Live Dev Server Smoke | `Invoke-WebRequest http://127.0.0.1:8000/...` | **PASS** | All 17 public pages, `login.php`, and `api.php?action=csrf` return HTTP 200. |

## 2. Pre-Existing Findings
- `tests/verify_auth_system.php` and `tests/verify_platform.php` need `$baseUrl` to read `APP_BASE_URL` from `.env` (with fallback) and `verify_platform.php` has two legacy assertions expecting the old public sidebar (`Public layout uses left vertical sidebar`), which was intentionally removed per the Public Website Restructuring.
