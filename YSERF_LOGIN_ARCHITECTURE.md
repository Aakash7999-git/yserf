# YSERF Enterprise Login & Authentication Architecture

## 1. Core Architectural Principle
- **One Unified Authentication System:** All 14 user categories authenticate through a single endpoint (`public/login.php` -> `POST api.php?action=login`).
- **No Pre-Login Role Selection:** Users never choose a role or portal dropdown before entering credentials.
- **Zero Hardcoded / Prefilled Credentials:** All credentials are verified strictly against MySQL `users.password_hash` using `password_verify()` (`PASSWORD_DEFAULT` / bcrypt/argon2id).

---

## 2. Authentication Flow

```text
[User enters Email/Username + Password on login.php]
       │
       ▼
[POST api.php?action=login (CSRF-protected)]
       │
       ├──► Rate limit / IP & account check (`login_attempts`, `failed_login_attempts`, `locked_until`)
       ├──► Account status check (`active = 1`, `status = 'active'`, `email_verified_at IS NOT NULL` where required)
       ├──► `password_verify()` check
       │        └── Fail: increment `failed_login_attempts`, lock 15m after 5 failures, log to `security_logs`
       │
       ▼ (Success)
[Session Hardening]
  1. `session_regenerate_id(true)`
  2. Reset `failed_login_attempts = 0`, `locked_until = NULL`, update `last_login_at`, `last_login_ip`
  3. Load `user_roles` + `roles` + `department_id` + `institution_id`
  4. Load permissions for active role via `Permissions::allForRole()`
  5. Log `login_success` to `security_logs`
       │
       ├──► If user has 1 assigned role:
       │        Redirect directly to `portal.php` (role-resolved dashboard)
       └──► If user has >1 assigned roles:
                Set `needs_role_selection = true` -> Redirect to `workspace.php`
                User selects authorized workspace -> Server validates ownership in `$_SESSION['user_roles']`
                -> `session_regenerate_id(true)` -> Redirect to `portal.php`
```

---

## 3. Redesigned Login Interface Specification

### Visual & Layout Structure
- **Layout:** Clean centred card (`max-width: 440px`) on a soft enterprise neutral canvas (`#F5F7FA`), or a restrained split with subtle `#172A45` institutional left panel (no promotional copy, no oversized headings, no floating badges).
- **Typography:** `Inter` (primary) / `Source Sans 3` (fallback), compact enterprise hierarchy.
- **Required Elements (12-Point Checklist):**
  1. Official YSERF logo (`assets/images/logo/yserf-crest.webp`, 48×48px).
  2. Institutional name (`Yuva Shakti Education, Research & Social Welfare Foundation`).
  3. Portal title (`YSERF Enterprise Portal` / `Sign in to your account`).
  4. Email address or username input.
  5. Password input.
  6. Password visibility toggle button.
  7. Remember me checkbox (7-day persistent session cookie where enabled).
  8. Forgot password link (`forgot-password.php`).
  9. Primary Sign In button (`#172A45` navy).
  10. English / Hindi language toggle.
  11. Return to public website link (`index.php`).
  12. Minimal copyright line (`© 2026 YSERF. All rights reserved.`).

### Removed Anti-Patterns (from current `login.php` / `auth.php`)
- Remove the pre-login "Portal Entry Point" dropdown (`portalEntrySelect`).
- Remove decorative `Cinzel` / `Cormorant Garamond` display headings.
- Remove promotional role pills and security marketing badges.

---

## 4. Account Lifecycle & Security Controls
- **Idle Timeout:** 60 minutes (`Auth::SESSION_IDLE_TIMEOUT = 3600`), enforced on every authenticated request in `Auth::user()`.
- **Account States:** `pending_verification`, `pending_approval`, `active`, `suspended`, `deactivated`, `locked` — handled via `AuthStatusException` and `account-status.php`.
- **Password Reset:** Cryptographically random token stored hashed in `password_reset_tokens` with short expiry, single-use invalidation, and `session_regenerate_id(true)` on completion.
- **Secure Logout:** `POST api.php?action=logout` clears session data, destroys session cookie, clears `yserf_session_hint`, logs security event, and redirects cleanly.
