# YSERF Security Audit

**Audit Date:** 12 December 2026

## Implemented Controls

- **Password Security**: `PASSWORD_BCRYPT` hashing (`password_hash` / `password_verify`) and minimum complexity enforcement (`>= 8` chars with letters & digits) on registration and reset.
- **Anti-Enumeration & Rate Limiting**: `AuthWorkflowService::authenticate()` verifies passwords in constant time *before* returning restricted account states (`pending_verification`, `pending_approval`, `suspended`, `rejected`, `locked`), logs attempts to `login_attempts` (15-min IP + identifier throttling), and returns uniform responses on `forgot_password`.
- **Token Security**: Email verification (`24h`) and password reset (`30m`) tokens are 64-hex random secrets stored exclusively as SHA-256 hashes (`token_hash`), single-use (`used_at`), and validated against MySQL `NOW()`.
- **Privileged Self-Registration Prevention**: Public registration allows only `student`, `faculty`, `researcher`, `volunteer`, `donor`, `public_user`; all 8 privileged administrative/staff/trustee roles are rejected server-side (`HTTP 403`) and logged.
- **Session Hardening**: HttpOnly, SameSite=Lax cookies, `session_regenerate_id(true)` on login and workspace switches, 60-minute idle timeout.
- **CSRF Protection**: Token-verified on every state-changing `POST` via `CsrfMiddleware` (returns `HTTP 403` on mismatch/missing token).
- **Prepared SQL & Output Escaping**: Parameterized PDO statements (`PDO::ATTR_EMULATE_PREPARES => false`) across controllers/APIs and `View::e()` (`htmlspecialchars` UTF-8) across templates.
- **Server-Side RBAC & Scope Enforcement**: `SidebarService` filters UI menus, while `PortalController`, `PermissionMiddleware`, `AccessPolicy`, and `routes/api.php` enforce permissions and own-record/department scopes on the server.
- **Transactional Serial Allocation**: Replaced browser `Math.random()` serials with MySQL transactional `SerialAllocator` (`document_sequences`).
- **Private Storage & Security Headers**: `trust-deed.pdf` and `.env` remain outside `public/`; `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN`, `Referrer-Policy` headers active.
- **Audit & Security Logs**: Logins, failures, blocks, workspace switches, approvals, document issuance, revocations, and user changes are logged to `security_logs` and `audit_logs`.

## Pre-Production Checklist

1. Rotate all seeded dev passwords (`Yserf@2026!`) before staging/production deployment.
2. Point Apache/Nginx DocumentRoot directly to `public/` and deny dotfile access.
3. Enable HTTPS with HSTS and set `SESSION_SECRET` / `APP_ENV=production` / `APP_DEBUG=false` in server `.env`.
4. Add Razorpay signature/webhook verification when live payment gateway keys are configured.
