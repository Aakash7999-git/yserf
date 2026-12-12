# YSERF Role & Permission Matrix (14 SRS User Categories)

**Enforcement Rule:** All permissions are enforced server-side via `Permissions::can()`, `PermissionMiddleware`, and `AccessPolicy` (department/institution/owner scoping). Hiding sidebar items is presentation-only.

---

## 1. The 14 SRS Roles

| # | Role Slug | Display Name | Scope / Restriction | Default Workspace |
|---|---|---|---|---|
| 1 | `super_admin` | Super Admin / IT Administrator | Global (all modules, RBAC, config, audit) | Admin & System Overview |
| 2 | `founder_trustee` | Founder / Managing Trustee | Global executive & strategic approvals | Executive Governance |
| 3 | `board_trustee` | Board of Trustees | Global read + governance/resolutions/assigned approvals | Board Governance |
| 4 | `department_head` | Department Head | Scoped to assigned `department_id` | Department Workspace |
| 5 | `institution_head` | Institution Head | Scoped to assigned `institution_id` | Institution Workspace |
| 6 | `faculty` | Faculty / Trainer | Scoped to assigned courses & batches | Faculty Academic Workspace |
| 7 | `office_staff` | Office / Operations Staff | Scoped to assigned operational workflows | Operations Workspace |
| 8 | `accounts` | Accounts / Finance Team | Finance, fees, donations, refunds, reconciliation | Finance & Accounts |
| 9 | `admission_coordinator` | Admission / Student Coordinator | Admissions, verification, registration, batch allocation | Admissions Workspace |
| 10 | `student` | Student | Own profile, enrolments, attendance, published results, fees, docs | Student Portal |
| 11 | `volunteer` | Volunteer / NGO Coordinator | Own profile + assigned NGO projects/activities (restricted beneficiary PII) | Volunteer / NGO Workspace |
| 12 | `researcher` | Researcher / Author | Own manuscripts, reviews, publications, event registrations | Researcher Portal |
| 13 | `donor` | Donor | Own donation history, campaign contributions, receipts | Donor Portal |
| 14 | `public_user` | Public User | Public website, public forms, checkout, QR verification only | Public Website |

---

## 2. Module × Role Permission Matrix

Legend: **V** = View, **C** = Create, **E** = Edit, **A** = Approve/Reject, **P** = Publish, **I** = Issue/Revoke, **R** = Refund, **X** = Export, **Cfg** = Configure, **Own** = Self-records only, **Dept/Inst** = Assigned unit only.

| Module | Super Admin | Founder Trustee | Board Trustee | Dept Head | Inst Head | Faculty | Office Staff | Accounts | Admission Coord | Student | Volunteer | Researcher | Donor | Public |
|---|---|---|---|---|---|---|---|---|---|---|---|---|---|---|
| **A. Organisation** | V,C,E,Cfg | V,A,X | V | V(Dept) | V(Inst) | — | V | — | — | — | — | — | — | — |
| **B. Courses & Batches** | V,C,E,P | V,A | V | V,C,E,A(Dept) | V,C,E(Inst) | V(Own) | V | — | V | V(Pub) | — | — | — | V(Pub) |
| **C. Admissions & Students** | V,C,E,A,X | V,A,X | V | V(Dept) | V(Inst) | V(Batch) | V,C,E | V(Read) | V,C,E,A | V(Own) | — | — | — | C(App) |
| **D. Attendance & Results** | V,C,E,A,P | V,X | V | V,A,P(Dept) | V,A,P(Inst) | V,C,E(Batch) | V | — | V | V(Own/Pub) | — | — | — | — |
| **E. Fee Management** | V,C,E,R,Cfg | V,A,X | V | V(Dept) | V(Inst) | — | V(Read) | V,C,E,I,R,X | V | V(Own) | — | — | — | — |
| **F. NGO & Beneficiaries** | V,C,E,A,X | V,A,X | V | V(Dept) | V(Inst) | — | V,C,E | V(Budget) | — | — | V,C(Assigned) | — | — | V(Pub) |
| **G. Volunteers** | V,C,E,A,I | V,A | V | V(Dept) | V(Inst) | — | V,C,E | — | — | — | V,E(Own) | — | — | C(App) |
| **H. Research & Publications** | V,C,E,A,P | V,A,X | V | V,A(Dept) | V(Inst) | V,C(Own) | V | — | — | — | — | V,C,E(Own) | — | V(Pub) |
| **I. Events & FDPs** | V,C,E,P | V,A | V | V,C,E(Dept) | V,C,E(Inst) | V,C(Own) | V,C,E | V(Fees) | — | V(Reg) | V(Reg) | V(Reg) | — | C(Reg) |
| **J. Awards & Fellowships** | V,C,E,A,P | V,A | V,A | V(Dept) | V(Inst) | V | V | — | — | — | — | V(Nom) | — | C(Nom) |
| **K. Document & QR Studio** | V,C,I,Cfg | V,A,I | V | V,A(Dept) | V,A(Inst) | — | V,C | V(Receipt) | V,C(ID) | V(Own) | V(Own ID) | V(Own) | V(Own) | Verify |
| **L. Donations & Fundraising** | V,C,E,R,X | V,A,X | V | — | — | — | — | V,C,I,R,X | — | — | — | — | V(Own) | C(Pay) |
| **M. Finance & Accounts** | V,C,E,A,X | V,A,X | V,A | V(Dept) | V(Inst) | — | V(Req) | V,C,E,A,R,X | — | — | — | — | — | — |
| **N. Website CMS** | V,C,E,A,P | V,A,P | V | V,C(Dept) | V,C(Inst) | — | V,C,E | — | — | — | — | — | — | V(Pub) |
| **O. Governance & Admin** | V,C,E,Cfg,X | V,A,X | V,A | — | — | — | — | — | — | — | — | — | — | — |
