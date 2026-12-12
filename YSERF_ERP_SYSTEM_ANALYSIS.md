# YSERF Enterprise ERP — Complete System Analysis

**Source Baseline:** `YSERF_Complete_Software_Requirements_Specification.pdf` (v1.0, 11 December 2026)  
**Target Platform:** Yuva Shakti Education, Research & Social Welfare Foundation (YSERF)  
**Stack:** HTML5, CSS3, JavaScript, AJAX, Core PHP (8.3, layered MVC), MySQL (8.0, InnoDB, `utf8mb4`)

---

## 1. Executive Summary

YSERF requires an integrated, bilingual (English/Hindi) institutional platform consisting of two visually distinct but database-unified experiences:
1. **Public Institutional Website** (already restructured in Phase A/B).
2. **Enterprise Administration & Role-Based ERP** (14 logical user categories, 15 functional module areas, server-enforced RBAC, Razorpay payment verification, PDF/QR Document Studio, and audit logging).

This document synthesizes the 17-page SRS into a concrete engineering blueprint, clearly separating **Confirmed SRS Requirements**, **Recommended Design Decisions**, **Future-Phase Scope**, and **Items Pending Client Confirmation (OI-01 to OI-17)**.

---

## 2. Classification of Requirements

### 2.1 Confirmed SRS Requirements
- **Unified Authentication:** Single authentication system (`password_hash` / `password_verify`) supporting 14 logical user categories, multi-role assignment per user, post-login workspace selection when multiple roles exist, session regeneration, login throttling, password reset, and account activation/suspension.
- **Server-Side RBAC & Scoping:** Module, action (`view`, `create`, `edit`, `delete/archive`, `approve`, `reject`, `publish`, `export`, `issue`, `revoke`, `refund`, `configure`), and department/institution/record-level authorization.
- **Core Operational Modules:** Organisation Management, Course & Programme Management, Student & Admission ERP, Academic Management (Attendance/Assessments/Results), Fee Management, NGO & Beneficiary Management, Volunteer Management, Research & Publications, Events (FDPs/Workshops/Seminars/Conferences), Awards & Fellowships, Document & Certificate Studio (PDF + QR), Donations & Fundraising, Operational Finance Register, Bilingual Website CMS, and Governance/Audit Administration.
- **Razorpay Integration:** Server-side order creation, server-side signature verification, idempotent webhook handling, duplicate payment prevention, and gateway reconciliation.
- **Strict Compliance Guardrails:**
  - **No automatic DOI issuance** without a contracted DOI agency integration.
  - **No degree/diploma/recognized qualification documents** unless documentary authority is supplied.
  - **No 80G tax-benefit receipts or claims** until current documentary eligibility is verified.
  - **No unconsented beneficiary/student/trustee PII or photos** on public pages or verification endpoints.

### 2.2 Recommended Design Decisions
- **Layered Core PHP Architecture:** Preserve `app/Core`, `app/Controllers`, `app/Middleware`, `app/Policies`, `app/Repositories`, `app/Services`, and `resources/views`. Add dedicated `app/Integrations/Razorpay` and `app/Services/DocumentPdfService` layers.
- **Separate ERP & Public Assets:** Keep `public-website.css` for the public site and refactor `erp-portal.css` (or `yserf-design-system.css` scoped to `.erp-shell`) for restrained enterprise UI (`#172A45`, `#27466A`, `#F5F7FA`, `Inter`).
- **Configurable Dashboard Registry:** Build `DashboardService` with role-specific widget definitions backed strictly by live MySQL queries and user scope (`department_id`, `institution_id`, `user_id`).

### 2.3 Future-Phase Requirements (Out of Initial Release)
- Automated Email, SMS, WhatsApp, and In-App Notification delivery (design clean event hooks only).
- Native Android/iOS apps or PWA.
- Full double-entry general ledger, payroll, banking, or statutory tax filing.
- Historical data migration (until source inventory and sign-off are provided).

### 2.4 Items Pending Client Confirmation (SRS Section 21)
- **OI-01 to OI-04:** Final approved bilingual copy, high-res brand assets, final department/course/wing registers (do not treat 13/73/80 as final), and trustee publication consent.
- **OI-05 to OI-06:** Statutory credentials (Trust Deed, 12AB, 80G, CSR-1, NGO Darpan, FCRA) and academic/certificate nomenclature.
- **OI-07 to OI-09:** Admission/student rules, fee/refund policies, and Razorpay live/test merchant credentials & webhook secret.
- **OI-10 to OI-13:** Research ethics/plagiarism policy, beneficiary safeguarding fields, approved PDF templates/signatories, and finance scope confirmation.
- **OI-14 to OI-17:** Hosting/domain, data migration inventory, notification priority, and support/SLA terms.

---

## 3. Architectural Overview

- **Login Architecture:** Single credential form (Email/Username + Password) -> Server verifies status, lockouts, and `password_verify()` -> Loads `user_roles`, `permissions`, `department_id`, `institution_id` -> Single role redirects directly to `portal.php`; multiple roles redirect to `workspace.php` selector.
- **ERP Navigation Architecture:** Collapsible enterprise sidebar grouped into 11 logical domains (Overview, Organisation, Academics, Student Management, NGO & Volunteers, Research & Events, Documents, Donations & Finance, Website Management, Reports, Administration), filtered server-side by permissions.
- **Security Architecture:** CSRF tokens on all POST/AJAX mutations, PDO prepared statements, `htmlspecialchars` output escaping, `HttpOnly`/`SameSite` cookies, `session_regenerate_id(true)`, `AuditService` append-only logs, `AccessPolicy` IDOR/scope checks, and protected file downloads outside web root.
