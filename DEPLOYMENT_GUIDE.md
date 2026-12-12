# YSERF Deployment Guide

## 1. Server Requirements

- PHP 8.2+ (8.4/8.5 compatible) with `pdo_mysql`, `mbstring`, `json`, `openssl`, `fileinfo`
- MySQL 8.0 / 8.4 LTS or MariaDB 10.4+ (`utf8mb4_unicode_ci`)
- Apache 2.4+ (`mod_headers`) or Nginx + PHP-FPM

## 2. Web Root & Environment

1. Point the virtual host DocumentRoot directly to `/path/to/YSERF/public`.
2. Ensure `app/`, `config/`, `database/`, `resources/`, `routes/`, `storage/`, and `.env` are **outside** the web root.
3. Copy `.env.example` to `.env` and set:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_BASE_URL=https://your-domain.example`
   - Production `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and `SESSION_SECRET`.

## 3. Database Migration & Backup

1. Back up existing database (`scripts/backup-mysql.ps1` on Windows XAMPP or `mysqldump` on Linux).
2. Apply migrations in order: `001` through `007` in `database/migrations/`.
3. Seed core institutional data: `php database/seeds/seed_core.php`.
4. Immediately rotate all seeded account passwords via `portal.php?module=admin&section=users`.

## 4. Verification & Rollback

1. Run `php tests/verify_platform.php` against staging URL.
2. To roll back, restore the pre-migration SQL dump from `database/backups/` and check out the prior Git commit (`9bb7f37`).
