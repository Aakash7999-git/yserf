# YSERF ERP Module Breakdown (15 Functional Modules)

Mapped directly from SRS Sections 7, 8, and 9, plus Sidebar Navigation Grouping.

---

## 1. Enterprise Sidebar Navigation Structure (11 Logical Groups)

1. **Overview:** Dashboard, My Tasks, Recent Activity.
2. **Organisation:** Organisation Profile, Departments, Institutions & Wings, Staff Directory.
3. **Academics:** Course Categories, Courses & Programmes, Batches & Cohorts, Faculty Assignments, Attendance, Assessments & Results.
4. **Student Management:** Admission Applications, Student Master, Enrolments.
5. **NGO & Volunteers:** NGO Projects, Beneficiaries (Restricted), Field Activities, Volunteer Applications, Volunteer Directory & IDs.
6. **Research & Events:** Research Submissions, Peer Review & Repository, FDPs/Workshops/Events, Event Registrations, Awards & Nominations.
7. **Documents:** Document Templates, Generate & Issue Studio, Issued Register, Revocation & Verification Logs.
8. **Donations & Finance:** Donation Campaigns, Donations & Receipts, Fee Structures & Collections, Income/Expense Register, Refunds & Reconciliation.
9. **Website Management:** Pages (EN/HI), Navigation & Homepage Sections, News & Gallery, Media Library, Contact Enquiries.
10. **Reports:** Module-wise Filterable Reports & CSV/XLSX/PDF Exports.
11. **Administration:** Users & Roles, Permissions, Approvals Queue, Document Numbering, Payment & System Config, Audit & Security Logs.

---

## 2. Module Specifications & Dependencies

| Code | Module | Core Entities | Key Workflows & Rules |
|---|---|---|---|
| **A** | Organisation Management | `departments`, `institutions`, `users`, `org_settings` | Hierarchy, unit heads, staff unit assignments, public visibility flags. |
| **B** | Course & Programme Mgmt | `courses`, `batches` | Code, eligibility, duration, mode, fees, capacity, faculty assignment, published status. |
| **C** | Student & Admission ERP | `admission_applications`, `students`, `enrolments` | Online form -> Ref ID -> Coordinator review/clarification -> Atomic approval -> Student Reg No (`YSERF/YYYY/STU/XXXX`) + Batch. |
| **D** | Academic Management | `attendance_records`, `assessments`, `results` | Session-based attendance, authorized correction with reason/audit, configurable grading, approver-gated result publication. |
| **E** | Fee Management | `fee_structures`, `fee_payments` | Fee heads, installments, waivers, Razorpay orders + authorized offline posting, unique receipts, dues & refunds. |
| **F** | NGO & Beneficiary Mgmt | `ngo_projects`, `ngo_activities`, `ngo_beneficiaries` | Project budgets/milestones, restricted beneficiary PII with consent, assistance delivery logs, outcome reports. |
| **G** | Volunteer Management | `volunteer_applications`, `volunteers`, `volunteer_assignments` | Application -> screening -> Volunteer ID + QR card -> project assignment & participation logs. |
| **H** | Research & Publications | `research_submissions` (+ review/version tables) | Submission -> initial screening -> reviewer assignment -> revision/decision -> editor approval -> repository. **No auto-DOI.** |
| **I** | Events Management | `events`, `event_registrations` | FDPs/workshops/conferences, Razorpay event fees, capacity/waitlist, attendance, feedback, eligibility-gated certificates. |
| **J** | Awards & Fellowships | `award_categories`, `award_nominations` | Categories, eligibility, nominations, jury assignment/review, awardee records, consent-gated public display. |
| **K** | Document & QR Studio | `document_templates`, `document_sequences`, `documents` | Bilingual templates, atomic serial allocation, server PDF generation, opaque QR token, public verification, revocation. **No degree/diploma.** |
| **L** | Donations & Fundraising | `donation_campaigns`, `donations` | Campaigns, targets, Razorpay checkout, general receipts, campaign reports. **80G disabled until verified.** |
| **M** | Finance & Accounts | `finance_transactions` | Operational income/expense register, category/project linkage, multi-level approval limits, reconciliation & exports. |
| **N** | Website CMS | `cms_pages`, `cms_posts`, `content_revisions`, `media_library`, `navigation_items`, `page_sections`, `contact_enquiries` | Bilingual EN/HI independent draft/review/approval/publish workflow, revision history, safe media uploads. |
| **O** | Governance & Admin | `users`, `roles`, `permissions`, `user_roles`, `approvals`, `audit_logs`, `security_logs` | User lifecycle, multi-role assignment, RBAC config, audit trails, system health, document numbering config. |
