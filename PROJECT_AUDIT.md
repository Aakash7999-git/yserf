# YSERF Project Audit

Audit date: 11–12 December 2026
Audit mode: Discovery + Post-Redesign Status (`redesign/platform-v2`)
Legacy checkpoint commit: `9bb7f37` (`audit/restructure`)

## Existing architecture

The current application is a mixed static/API prototype:

- `index.html` is the principal public interface and contains the navigation, all tabbed modules, inline CSS and inline JavaScript.
- `routes/api.php` is a small JSON API endpoint for CSRF, document verification, admissions, volunteers and enquiries.
- `app/Security.php` contains session and CSRF helpers.
- `config/database.php` creates a PDO MySQL connection.
- `database/schema.sql` creates the initial database structure.
- `assets/` contains media assets.
- `trust-deed.pdf` was moved to `storage/private/trust-deed.pdf` outside the public web root.

The application does not currently have an MVC controller/router framework, public/webroot separation, Composer vendor directory or authentication system.

## Technology stack

- HTML5 and Tailwind CDN
- Vanilla JavaScript ES2020+
- PHP 8.2 local runtime
- PDO and MySQL 8-compatible InnoDB tables
- MySQL schema using utf8mb4_unicode_ci
- Composer manifest without vendor installation or lock file
- Apache and XAMPP local hosting

## Database overview

The local `yserf` database contains 11 tables:

- `roles`
- `permissions`
- `role_permissions`
- `users`
- `departments`
- `courses`
- `admission_applications`
- `volunteer_applications`
- `contact_enquiries`
- `documents`
- `audit_logs`

All listed tables use InnoDB and utf8mb4 Unicode collation. Seven foreign-key relationships are present. Seeded records contain five roles and five permissions. Operational tables are currently empty.

## Completed functionality

Observed and executable:

- Responsive tabbed public interface.
- English/Hindi visual content.
- Admission, volunteer and enquiry server submission endpoints.
- CSRF token issuance and validation.
- Server-side prepared SQL for public submissions.
- Document serial verification lookup against the `documents` table.
- Core role, permission and audit schema.
- Local MySQL schema import.
- Basic output escaping helper.

## Incomplete or UI-only functionality

Most of the 14 SRS modules are browser-state demonstrations rather than complete ERP workflows:

- Departments, institutions and courses: UI-only/static catalogue.
- Admission: partial UI and partial database submission; approval, registration, transactions and student portal are not implemented.
- Attendance, assessment and results: UI-only.
- Fee management: UI-only.
- NGO projects and beneficiaries: UI-only.
- Volunteers: partial database submission; approval, volunteer ID activation/deactivation and QR verification are not implemented.
- Research: UI-only.
- FDPs/events: UI-only.
- Awards: UI-only.
- Document studio: browser-generated UI and random serials; no PDF engine, atomic serial allocation or central issuance workflow.
- Donations: UI-only; no Razorpay verification or server-side receipt posting.
- Finance: UI-only; no approval or posted-record protection.
- News/media: UI-only.
- Reports/exports: UI-only.

## Critical errors and risks

1. `index.html` is 4,572 lines and combines presentation, business logic and browser persistence.
2. Business data is persisted primarily in `localStorage`, not MySQL.
3. Serial numbers and certificates are generated with `Math.random()` in the browser.
4. Statutory and organisational metrics remain mixed between approved content and TBC/static values.
5. Degree/diploma issuance is not disabled in all JavaScript branches.
6. The site does not load `.env` values. Database configuration currently falls back to local root credentials.
7. Composer dependencies are declared but not installed and `composer.lock` is missing.
8. No login, password, authentication middleware or server-side authorisation exists.
9. All public API submissions are not yet connected from every matching form.
10. CSRF is session-based but session cookie settings need secure/production hardening.
11. The `/routes/api.php` file is inside the public directory and should be behind routing/document-root separation.
12. `trust-deed.pdf` is root/publicly accessible.
13. No backup, migration, seed, test or deployment directories exist yet.
14. No `.gitignore` exists.
15. A tracked audio file was deleted and a replacement renamed to `anthemsong.mpeg`; this is not confirmed as intentional.
16. Existing asset files for logo, audio and video are not referenced by the current HTML.
17. A server-side enquiry smoke-test record was created and removed during audit; no production data was changed.

## Duplicate and obsolete components

- No confirmed duplicate PHP modules exist in the discovered file set.
- `index.html` duplicates module implementations across rendering, state and form handlers.
- The browser registry duplicates server-side document registry behavior.
- Random serial generation appears across admission, student, document, volunteer, award and donation UI code.
- Live static and persisted state metrics duplicate database concepts.

No file will be removed during audit because evidence is insufficient for automatic deletion.

## Deployment readiness

Not production-ready.

Blocking items:

- Public webroot separation
- `.env` loading and secret management
- Authentication and RBAC
- Server-side workflows for all modules
- Razorpay and 80G controls
- PDF/QR generation
- Database migrations/backups
- Security headers and upload validation
- Automated tests
- Production Apache/Nginx and PHP-FPM configuration

## SRS module classification

| Module | Status |
|---|---|
| Departments, Institutions and Courses | UI/static |
| Admission and Student ERP | Partially implemented |
| Attendance, Assessment and Results | UI/static |
| Fee Management | UI/static |
| NGO Projects and Beneficiaries | UI/static |
| Volunteer Management | UI/static with partial database submission |
| Research, Publications and Thesis | UI/static |
| FDPs, Workshops, Seminars and Conferences | UI/static |
| Awards, Fellowships and Nominations | UI/static |
| Document and Certificate Studio | Browser prototype |
| Donations and Fundraising | UI/static; no payment verification |
| Finance and Accounts | UI/static |
| News, Events, Gallery and Media | UI/static |
| Reports and Exports | UI/static |

## Recommended restructuring

1. Preserve `index.html` and existing URLs while incrementally extracting assets and scripts.
2. Establish a public webroot and route existing `/index.html` traffic without breaking local links.
3. Move PHP application code outside direct public access.
4. Implement environment loading and a single PDO factory.
5. Consolidate authentication, CSRF, permissions and audit services.
6. Replace random browser serial generation with transactional database allocation.
7. Convert module state first into read/write database APIs, then into server-rendered or modular frontend views.
8. Add migrations, seeds and test databases before schema changes.
9. Add staged dependency installation and lock management.
10. Add backup, rollback, deployment and security documentation.

No restructuring implementation has been performed in this audit.
