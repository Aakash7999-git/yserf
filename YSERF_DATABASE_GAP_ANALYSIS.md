# YSERF Database Gap Analysis

**Current State:** 53 InnoDB tables in `yserf` (`utf8mb4_unicode_ci`).  
**Constraint:** Do not delete existing tables or records. Add new normalized tables and columns via additive migrations (`010_*` onward).

---

## 1. Existing Tables Coverage Summary
- **Covered:** Core RBAC (`users`, `roles`, `permissions`, `role_permissions`, `user_roles`), Organisation (`departments`, `institutions`, `org_settings`, `trustees`, `board_resolutions`), Academics (`courses`, `batches`, `admission_applications`, `students`, `enrolments`, `attendance_records`, `assessments`, `results`), Fees (`fee_structures`, `fee_payments`), NGO/Volunteers (`ngo_projects`, `ngo_activities`, `ngo_beneficiaries`, `volunteers`, `volunteer_assignments`), Research/Events/Awards (`research_submissions`, `events`, `event_registrations`, `award_categories`, `award_nominations`), Documents (`documents`, `document_templates`, `document_sequences`), Finance/Donations (`donation_campaigns`, `donations`, `finance_transactions`), CMS (`cms_pages`, `cms_posts`, `content_revisions`, `media_library`, `navigation_items`, `page_sections`, `page_section_items`, `contact_enquiries`), Auth/Audit (`audit_logs`, `security_logs`, `login_attempts`, `registration_applications`, `email_verification_tokens`, `password_reset_tokens`, `approvals`, `user_tasks`).

---

## 2. Missing Tables & Schema Gaps vs. SRS

| Gap Area | Missing / Incomplete Schema | SRS Reference | Recommended Additive Migration |
|---|---|---|---|
| **Razorpay Gateway** | No gateway order, transaction, or webhook idempotency tables. | Sec 9, 10.1 | Add `payment_orders`, `payment_transactions`, `payment_webhooks`, `payment_refunds` with unique `razorpay_order_id` & `razorpay_payment_id` / `webhook_event_id`. |
| **Attendance Sessions** | `attendance_records` lacks a parent session header (date, batch, faculty, topic) and correction audit fields. | Sec 8.3, 10.1 | Add `attendance_sessions`; add `session_id`, `corrected_by`, `correction_reason` to `attendance_records`. |
| **Fee Installments & Heads** | `fee_structures` is flat; lacks `fee_heads`, `fee_installments`, and `discount_waivers`. | Sec 8.4, 10.1 | Add `fee_heads`, `fee_installments`, `student_fee_accounts`. |
| **Research Peer Review** | `research_submissions` lacks normalized reviewers, review rounds, and manuscript file versions. | Sec 8.7, 10.1 | Add `research_reviewers`, `research_reviews`, `research_versions`. |
| **Events Detail** | `events` lacks multi-session agenda, speaker list, and post-event feedback. | Sec 8.8, 10.1 | Add `event_sessions`, `event_speakers`, `event_feedback`. |
| **Awards Jury** | `award_nominations` lacks jury assignment & scoring records. | Sec 8.9, 10.1 | Add `award_jury_assignments`, `award_jury_reviews`. |
| **Document Verification Log** | `documents` tracks issued/revoked state, but lacks verification event logs and PDF file path / hash. | Sec 8.10, 10.1 | Add `pdf_path`, `pdf_sha256` to `documents`; add `document_verification_logs` and `document_revisions`. |
| **Consent Tracking** | Public forms store `consent_verified` boolean, but SRS 6.4 requires `consent_version` and `consent_recorded_at`. | Sec 6.4 | Add `consent_version`, `consent_recorded_at` to `admission_applications`, `volunteer_applications`, `donations`, `ngo_beneficiaries`. |
| **Bilingual CMS Approval** | `cms_pages` / `cms_posts` need independent `status_en` / `status_hi` or per-language approval flags. | Sec 6.2 | Add `status_en`, `status_hi`, `reviewed_by_en`, `reviewed_by_hi` to `cms_pages` & `cms_posts`. |
| **Future Notifications** | No hook/preference tables for Phase 10. | Sec 8.14 | Add `notification_preferences`, `notification_outbox` (inactive/queued hook only). |
