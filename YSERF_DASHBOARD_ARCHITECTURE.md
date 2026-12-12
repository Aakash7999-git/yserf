# YSERF Role-Based Dashboard Architecture

**Rule:** Dashboards are strictly role-specific, permission-filtered, and driven by live MySQL queries. No dummy numbers, no fake activity feeds, no artificial welcome paragraphs. Final KPI widgets remain configurable for client UAT sign-off.

---

## 1. Role-Specific Workspace Matrix

### 1.1 Super Admin / IT Administrator (`super_admin`)
- **KPI Strip (Compact Enterprise Metrics):** Total Users, Active Accounts, Pending Admissions, Active Courses, Departments & Institutions, Volunteers, NGO Projects, Research Submissions, Events, Issued Certificates, Verified Donations, Pending Approvals.
- **Operational Panels:** Pending Approvals Queue, Recent Audit & Security Events, Failed Payment/Webhook Alerts, System Health (DB/PHP/Storage status).
- **Quick Actions:** User & Role Management, System Configuration, Document Studio, Audit Logs.

### 1.2 Founder / Managing Trustee (`founder_trustee`)
- **KPI Strip:** Organisation-wide Active Programmes, Enrolled Students, NGO Beneficiaries Reached, Verified Donations, Operational Expenditure, Pending Strategic Approvals.
- **Operational Panels:** Department & Institution Performance Summary, Strategic Approvals Queue, Consolidated Financial & Impact Summary.

### 1.3 Board of Trustees (`board_trustee`)
- **KPI Strip:** Board Resolutions, Active Programmes, Verified Donations, Approved Financial Summary, Assigned Oversight Approvals.
- **Operational Panels:** Governance Resolutions Register, Assigned Approvals, Read-Only Audit & Impact Reports.

### 1.4 Department Head (`department_head`) & Institution Head (`institution_head`)
- **Scope:** Strictly filtered by `department_id` or `institution_id`.
- **KPI Strip:** Assigned Unit Staff, Active Courses/Programmes, Enrolled Students, Unit Attendance %, Pending Unit Approvals.
- **Operational Panels:** Unit Courses & Batches, Unit Activities, Pending Departmental/Institutional Approvals.

### 1.5 Faculty / Trainer (`faculty`)
- **Scope:** Strictly filtered to assigned courses & batches.
- **KPI Strip:** Assigned Courses, Active Batches, Total Assigned Learners, Pending Assessments/Evaluations.
- **Operational Panels:** Today's Attendance Sessions, Quick Attendance Entry, Assessment & Marks Entry.

### 1.6 Office / Operations Staff (`office_staff`)
- **KPI Strip:** Open Admissions, Upcoming Events, Unresolved Contact Enquiries, Pending Service Requests.
- **Operational Panels:** Operational Task Queue, Event Registrations, Enquiry Triage.

### 1.7 Accounts / Finance Team (`accounts`)
- **KPI Strip:** Total Fee Collections, Verified Donations, Pending Razorpay Reconciliation, Pending Refund Requests, Pending Expense Approvals.
- **Operational Panels:** Recent Payment Transactions, Pending Expense Approvals, Reconciliation & Export Shortcuts.

### 1.8 Admission / Student Coordinator (`admission_coordinator`)
- **KPI Strip:** Submitted Applications, Under Review, Clarification Required, Approved & Enrolled Students, Pending ID Cards.
- **Operational Panels:** Admission Review Queue, Batch Allocation, Student Registration Lookup.

### 1.9 Student (`student`)
- **Scope:** Strictly `user_id` / `student_id` = self.
- **KPI Strip:** Enrolment Status, Attendance %, Published Results, Fee Balance, Issued Documents.
- **Operational Panels:** My Courses & Batches, Application Status, Published Marksheets & Certificates, Fee Payment History.

### 1.10 Volunteer / NGO Coordinator (`volunteer`)
- **Scope:** Own volunteer profile + assigned `ngo_projects` (beneficiary PII masked unless explicitly permitted).
- **KPI Strip:** Volunteer Status & ID, Assigned Projects, Logged Field Activities, Participation Hours.
- **Operational Panels:** My Volunteer ID Card (QR), Assigned Project Milestones, Field Activity Log Entry.

### 1.11 Researcher / Author (`researcher`)
- **Scope:** Own `research_submissions` and `event_registrations`.
- **KPI Strip:** Total Submissions, Under Review, Revision Requested, Published Works, Registered Events.
- **Operational Panels:** Manuscript Status Tracker, Reviewer Comments, Publication & Event Certificates.

### 1.12 Donor (`donor`)
- **Scope:** Own `donations` and `documents` (receipts).
- **KPI Strip:** Total Contributed, Campaigns Supported, Issued Receipts.
- **Operational Panels:** Donation History & Payment Records, Downloadable/Verifiable Receipts, Supported Campaign Progress.

---

## 2. Configurable Layout Architecture
- `DashboardService::build(PDO $pdo, array $user)` returns a structured array:
  - `kpis`: max 6–12 compact metrics depending on role.
  - `panels`: role-relevant tables/queues (max 2–3 focused panels per view).
  - `filters`: date range and permitted `department_id` / `institution_id` selectors (for multi-unit roles).
  - `actions`: permitted primary workflow links.
