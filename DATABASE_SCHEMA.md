# YSERF Database Schema

- **Database**: `yserf` (MariaDB 10.4.32 / MySQL 8-compatible)
- **Engine & Charset**: `InnoDB`, `utf8mb4`, `utf8mb4_unicode_ci`
- **Total Tables**: 53

## Domain Table Summary

1. **Identity, RBAC, Auth & Governance**: `roles` (14 roles), `permissions` (49 codes including `cms.approve` & `dashboard.view` for `public_user`), `role_permissions`, `users` (with `email_verified_at`, `status_reason`), `user_roles` (multi-role + department/institution scope), `registration_applications`, `email_verification_tokens`, `password_reset_tokens`, `login_attempts`, `security_logs`, `audit_logs`, `approvals`, `user_tasks`.
2. **Organisation**: `departments` (13), `institutions` (5 pillars), `org_settings`, `trustees`, `board_resolutions`.
3. **Academic & Admissions**: `courses` (73), `batches`, `admission_applications`, `students`, `enrolments`, `attendance_records`, `assessments`, `results`.
4. **Fees & Finance**: `fee_structures`, `fee_payments`, `donation_campaigns`, `donations`, `finance_transactions`.
5. **NGO & Volunteers**: `ngo_projects`, `ngo_activities`, `ngo_beneficiaries`, `volunteer_applications`, `volunteers`, `volunteer_assignments`.
6. **Research, Events & Awards**: `research_submissions`, `events`, `event_registrations`, `award_categories` (17), `award_nominations`.
7. **Document Studio & Dynamic CMS**: `document_sequences` (atomic serial allocation), `document_templates`, `documents`, `cms_pages`, `cms_posts`, `page_sections`, `page_section_items`, `navigation_items`, `media_library`, `content_revisions`, `contact_enquiries`.
