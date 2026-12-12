# YSERF Migration Log

| Date | Migration / Action | Details | Status |
|---|---|---|---|
| 2026-12-11 | `001_initial_schema.sql` | Initial 11 core InnoDB tables | Applied |
| 2026-12-11 | `002_auth_security.sql` | Login throttling (`failed_login_attempts`, `locked_until`, `password_changed_at`) | Applied |
| 2026-12-12 | Pre-redesign Backup | `database/backups/yserf-20261212-001931.sql` created on branch `redesign/platform-v2` | Verified |
| 2026-12-12 | `003_rbac_14_roles_and_scopes.sql` | Added `user_roles`, `institutions`, `security_logs`, `user_tasks`, `approvals`, `document_sequences`, extended `roles` & `users` | Applied |
| 2026-12-12 | `004_organisation_academic_erp.sql` | Extended `departments`, `courses`, `admission_applications`; added `batches`, `students`, `enrolments`, `attendance_records`, `assessments`, `results` | Applied |
| 2026-12-12 | `005_fees_ngo_volunteers.sql` | Added `fee_structures`, `fee_payments`, `ngo_projects`, `ngo_activities`, `ngo_beneficiaries`, `volunteers`, `volunteer_assignments` | Applied |
| 2026-12-12 | `006_research_events_awards.sql` | Added `research_submissions`, `events`, `event_registrations`, `award_categories`, `award_nominations` | Applied |
| 2026-12-12 | `007_documents_donations_finance_cms.sql` | Extended `documents`; added `document_templates`, `donation_campaigns`, `donations`, `finance_transactions`, `cms_pages`, `cms_posts`, `org_settings`, `trustees`, `board_resolutions` | Applied |
| 2026-12-12 | `seed_core.php` | Idempotent seed for 14 roles, 48 permissions, 13 departments, 73 courses, 5 pillars, 17 award categories, 14 role accounts, verified documents, NGO/CMS records | Applied |
| 2026-12-12 | `008_dynamic_cms_system.sql` | Added `media_library`, `navigation_items`, `page_sections`, `page_section_items`, `content_revisions`; extended `cms_pages`, `cms_posts`, `events` with SEO, scheduling, soft-delete, and approval fields | Applied |
| 2026-12-12 | `seed_cms.php` | Seeded 15 media assets, 21 public sidebar navigation items, 13 homepage builder sections, 3 vision/mission cards, 4 SEO pages, `cms.approve` permission, and dynamic branding/footer settings | Applied |
| 2026-12-12 | `009_auth_registration_tokens.sql` | Added `registration_applications`, `email_verification_tokens`, `password_reset_tokens`, `login_attempts`; extended `users` (`email_verified_at`, `status_reason`); granted `dashboard.view` to `public_user` (53 total tables) | Applied |
