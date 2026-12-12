# YSERF Existing System Audit

**Audit Date:** 2026-12-12  
**Inspected:** Core PHP codebase (`app/`, `public/`, `resources/`, `routes/`), `composer.json`, and live MySQL `yserf` schema (53 tables).

---

## 1. Existing Implementation Inventory

### 1.1 Authentication & Session Management
- **Files:** `public/login.php`, `public/register.php`, `public/forgot-password.php`, `public/reset-password.php`, `public/verify-email.php`, `public/account-status.php`, `public/workspace.php`, `app/Auth.php`, `app/Services/AuthWorkflowService.php`, `app/Security.php`, `resources/views/auth/*`, `resources/views/layouts/auth.php`.
- **What Works:**
  - `password_hash()` / `password_verify()` authentication against `users`.
  - Login throttling (`failed_login_attempts`, 5-attempt lockout for 15 minutes via `locked_until`), `login_attempts` & `security_logs` tables.
  - `session_regenerate_id(true)` on login, 60-minute idle timeout (`SESSION_IDLE_TIMEOUT = 3600`), secure cookie flags (`httponly`, `samesite=Lax`).
  - Multi-role support via `user_roles` table and post-login `workspace.php` selector.
  - Registration, email verification tokens, and password reset tokens exist.

### 1.2 RBAC & Routing
- **Files:** `app/Permissions.php`, `app/Policies/AccessPolicy.php`, `app/Middleware/AuthMiddleware.php`, `app/Middleware/PermissionMiddleware.php`, `app/Middleware/CsrfMiddleware.php`, `app/Controllers/PortalController.php`, `routes/api.php`.
- **Database:** 14 seeded roles (`roles`), 49 permissions (`permissions`), mapped via `role_permissions`.
- **What Works:** Server-side permission check in `PortalController::resolveRequiredPermission()` and `PermissionMiddleware::require()` in `routes/api.php`.

### 1.3 Existing ERP Modules & Database (53 Tables)
- **Organisation:** `departments`, `institutions`, `org_settings`, `trustees`, `board_resolutions`.
- **Academics & Admissions:** `courses`, `batches`, `admission_applications`, `students`, `enrolments`, `attendance_records`, `assessments`, `results`.
- **Fees & Finance:** `fee_structures`, `fee_payments`, `donation_campaigns`, `donations`, `finance_transactions`.
- **NGO & Volunteers:** `ngo_projects`, `ngo_activities`, `ngo_beneficiaries`, `volunteers`, `volunteer_assignments`.
- **Research, Events & Awards:** `research_submissions`, `events`, `event_registrations`, `award_categories`, `award_nominations`.
- **Documents & CMS:** `documents`, `document_templates`, `document_sequences`, `cms_pages`, `cms_posts`, `content_revisions`, `media_library`, `navigation_items`, `page_sections`, `page_section_items`, `contact_enquiries`.
- **Governance:** `users`, `user_roles`, `approvals`, `user_tasks`, `audit_logs`, `security_logs`.

---

## 2. Critical Gaps, Security Concerns & Misalignments with SRS

| Category | Finding | Severity | Action Required |
|---|---|---|---|
| **Login UX** | `login.php` exposes a "Portal Entry Point" role selector dropdown before credentials, plus `auth.php` uses decorative `Cinzel` fonts, pill badges, and promotional copy. | Medium | Redesign `auth.php` & `login.php` to a clean, unified enterprise login without pre-auth role selection. |
| **80G Compliance** | `routes/api.php` (line 361) inserts `"80G Donation Receipt (दान रसीद)"` even though `statutory_status` is `TBC` and SRS 8.11 mandates 80G claims remain disabled until verified. | **High** | Gate 80G wording behind a verified config flag; issue general donation receipts by default. |
| **Razorpay Missing** | No Razorpay PHP SDK, order creation, signature verification, or webhook endpoint exists. `donate` marks payments `completed` directly on POST. | **High** | Implement `payment_orders`, `payment_transactions`, `payment_webhooks` + server-side Razorpay verification. |
| **PDF & QR Engine** | `composer.json` only includes `vlucas/phpdotenv`. No PDF generator or QR image generator exists; documents are only DB rows. | **High** | Add maintained PHP PDF & QR libraries, template renderer, and protected download endpoint. |
| **Record-Level IDOR** | `PortalController` checks module permission (`student.view`, `academic.view`, etc.) but does not consistently enforce `department_id`, `institution_id`, or `student_id`/`user_id` ownership across all queries and POST actions. | **High** | Enforce `AccessPolicy` scoping on every list query, detail view, export, and mutation. |
| **ERP UI Design** | `portal.php` and `portal/dashboard.php` use rounded-card/icon-heavy/Chart.js template styling (`yserf-design-system.css`). | Medium | Refactor ERP shell to restrained enterprise UI (`#172A45`, `#27466A`, `#F5F7FA`, `Inter`, clean tables/filters/pagination). |
| **Notification Hooks** | No `notification_events` / `notification_preferences` integration points exist yet for future Phase 10. | Low | Add lightweight event-hook interface without external provider dependencies. |
| **Anti-Bot on Public Forms** | Public forms (`api.php`) have CSRF + validation, but lack rate-limiting / anti-bot protection required by SRS 6.4. | Medium | Add server-side IP/session rate limiting on public submission endpoints. |

---

## 3. Reusability Assessment

- **Reuse As-Is:** `App`, `Request`, `Response`, `View`, `Translator`, `SerialAllocator`, `Security`, `AuditService`, `CmsRepository`, `CmsWorkflowService`, `MediaService`, and all 53 existing InnoDB tables.
- **Modify / Harden:** `Auth.php`, `login.php`, `layouts/auth.php`, `layouts/portal.php`, `PortalController.php`, `DashboardService.php`, `SidebarService.php`, `AccessPolicy.php`, `routes/api.php`.
- **New Development:** Razorpay integration service & webhook controller, PDF/QR document generation service, scoped CRUD/workflow handlers for all 15 ERP modules, and missing relational tables (detailed in `YSERF_DATABASE_GAP_ANALYSIS.md`).
