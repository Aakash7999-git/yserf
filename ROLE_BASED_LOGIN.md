# YSERF Role-Based Login, Registration & Authentication Guide

## Authentication Entry Points (10 Dedicated Screens)

All authentication screens share the bilingual responsive two-column institutional layout (`resources/views/layouts/auth.php`) with English / Hindi (`?lang=en|hi`) support, Privacy Policy / Terms links, and Campus/Support information:

1. **Login Page**: [public/login.php](file:///C:/xampp/htdocs/YSERF/public/login.php) & [resources/views/auth/login.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/login.php) (`?portal=<key>` selector for institutional portal identification — never grants role privileges)
2. **Role-Based Registration**: [public/register.php](file:///C:/xampp/htdocs/YSERF/public/register.php) & [resources/views/auth/register.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/register.php) (conditional role-specific fields for `student`, `faculty`, `researcher`, `volunteer`, `donor`, `public_user`; server rejects self-registration for privileged roles with `HTTP 403`)
3. **Forgot Password**: [public/forgot-password.php](file:///C:/xampp/htdocs/YSERF/public/forgot-password.php) & [resources/views/auth/forgot-password.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/forgot-password.php) (uniform non-revealing response)
4. **Reset Password**: [public/reset-password.php](file:///C:/xampp/htdocs/YSERF/public/reset-password.php) & [resources/views/auth/reset-password.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/reset-password.php) (validates SHA-256 hashed single-use token & 30-minute SQL expiry)
5. **Email Verification**: [public/verify-email.php](file:///C:/xampp/htdocs/YSERF/public/verify-email.php) & [resources/views/auth/verify-email.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/verify-email.php) (activates `donor` / `public_user` immediately or transitions `student` / `faculty` / `researcher` / `volunteer` to `pending_approval`)
6. **Account Pending Approval**: [public/account-status.php?state=pending_approval](file:///C:/xampp/htdocs/YSERF/public/account-status.php)
7. **Account Suspended / Rejected / Locked / Pending Verification**: [public/account-status.php](file:///C:/xampp/htdocs/YSERF/public/account-status.php) & [resources/views/auth/account-status.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/account-status.php)
8. **Unauthorized Access (`403`)**: [public/unauthorized.php](file:///C:/xampp/htdocs/YSERF/public/unauthorized.php) & [resources/views/portal/forbidden.php](file:///C:/xampp/htdocs/YSERF/resources/views/portal/forbidden.php)
9. **Multi-Role Workspace Selection**: [public/workspace.php](file:///C:/xampp/htdocs/YSERF/public/workspace.php) & [resources/views/auth/workspace.php](file:///C:/xampp/htdocs/YSERF/resources/views/auth/workspace.php)
10. **Logout Confirmation & Session Expired**: [public/account-status.php?state=logged_out](file:///C:/xampp/htdocs/YSERF/public/account-status.php) / `?state=expired`

## Authentication & Registration Workflow

Implemented across [AuthWorkflowService.php](file:///C:/xampp/htdocs/YSERF/app/Services/AuthWorkflowService.php), [Auth.php](file:///C:/xampp/htdocs/YSERF/app/Auth.php), [AuthMiddleware.php](file:///C:/xampp/htdocs/YSERF/app/Middleware/AuthMiddleware.php), and [routes/api.php](file:///C:/xampp/htdocs/YSERF/routes/api.php):

1. User submits email or username, password, optional `remember` flag, and CSRF token.
2. `AuthWorkflowService::authenticate()` enforces IP + identifier brute-force rate limiting (`login_attempts`) and executes constant-time `password_verify()` **before** revealing any account status (`locked`, `pending_verification`, `pending_approval`, `suspended`, `rejected`) so attackers cannot enumerate accounts.
3. `session_regenerate_id(true)` rotates the session ID on login and workspace switches.
4. `Auth::fetchUserRoles()` loads active rows from `user_roles` (with department/institution scopes).
5. Multi-role accounts route to [public/workspace.php](file:///C:/xampp/htdocs/YSERF/public/workspace.php); single-role accounts route directly to [public/portal.php](file:///C:/xampp/htdocs/YSERF/public/portal.php).
6. Privileged roles (`super_admin`, `founder_trustee`, `board_trustee`, `department_head`, `institution_head`, `office_staff`, `accounts`, `admission_coordinator`) cannot be created via public self-registration (`HTTP 403`) and can only be assigned in `portal.php?module=admin&section=users` (`Roles` modal & registration approvals queue).
7. Every login, failure, block, registration, verification, password reset, approval, rejection, status toggle, and workspace switch is recorded in `security_logs` and `audit_logs`.

## Seeded Verification Accounts (Local Dev Only)

Password for seeded accounts in [seed_core.php](file:///C:/xampp/htdocs/YSERF/database/seeds/seed_core.php): `Yserf@2026!` (change immediately in production).

| Role | Email | Username | Notes |
|---|---|---|---|
| Super Admin | `admin@yserf.org` | `admin.it` | Full system access |
| Founder / Managing Trustee | `founder@yserf.org` | `founder.trustee` | Executive & approvals |
| Board of Trustees | `trustee@yserf.org` | `board.trustee` | Governance & resolutions |
| Department Head | `hod@yserf.org` | `kavita.joshi` | Multi-role (`department_head` + `faculty` + `researcher`) |
| Institution Head | `institution@yserf.org` | `inst.head` | Wing administration |
| Faculty / Trainer | `faculty@yserf.org` | `prateek.mishra` | Courses, attendance, marks |
| Office / Operations Staff | `office@yserf.org` | `office.ops` | Admissions & documents |
| Accounts / Finance | `accounts@yserf.org` | `accounts.fin` | Fees, donations, finance |
| Admission Coordinator | `admissions@yserf.org` | `admissions.coord` | Applications & registration |
| Student | `aarav.s@yserf-scholar.org` | `aarav.student` | Personal student portal |
| Volunteer / NGO Coord. | `volunteer@yserf.org` | `rituja.vol` | Field assignments & ID |
| Researcher / Author | `meera.nair@yserf-scholar.org` | `meera.research` | Submissions & repository |
| Donor | `donor@yserf.org` | `vikram.donor` | Donation ledger & 80G |
| Public User | `member@yserf.org` | `public.member` | Public account |
