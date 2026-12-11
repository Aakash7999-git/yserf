# YSERF Deployment

## Apache target

Set the Apache document root to `public/`. Ensure `.env`, `app/`, `config/`, `database/`, `routes/`, `storage/` and `scripts/` are outside the document root or denied.

The repository-level `index.html` is only a compatibility redirect. Direct production hosting should use `public/index.html`.

## Environment

Copy `.env.example` to `.env` on the server.

Set:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_BASE_URL=https://your-domain.example`
- Database credentials
- Secure session name and application secret when implementing session signing/rotation

Do not commit `.env`.

## PHP

- Use PHP 8.4 or 8.5 if hosting-compatible.
- Enable PDO MySQL.
- Disable display_errors.
- Configure logs outside the public directory.
- Install Composer dependencies only after approval and lock-file review.

## HTTPS

- Redirect HTTP to HTTPS.
- Enable HSTS after confirming HTTPS.
- Set secure session cookies.
- Deny directory indexes.

## Database

- Take a verified backup.
- Apply versioned migrations on staging.
- Verify record counts and foreign keys.
- Apply to production only after approval.
- Document and test rollback.

## Cron and backup

Use `scripts/backup-mysql.ps1` only for Windows/XAMPP backup operations. Production Linux backups should use a server-specific mysqldump cron with encrypted private storage.
