# YSERF Sidebar Navigation Architecture

Implemented in [public.php](file:///C:/xampp/htdocs/YSERF/resources/views/layouts/public.php), [portal.php](file:///C:/xampp/htdocs/YSERF/resources/views/layouts/portal.php), [SidebarService.php](file:///C:/xampp/htdocs/YSERF/app/Services/SidebarService.php), [yserf-design-system.css](file:///C:/xampp/htdocs/YSERF/public/assets/css/yserf-design-system.css), and [sidebar.js](file:///C:/xampp/htdocs/YSERF/public/assets/js/sidebar.js).

## 1. Public Website Left Sidebar

- Converted the public horizontal top navbar links into a collapsible left vertical sidebar (`#portal-sidebar` with `data-storage-key="yserf_public_sidebar"`).
- **Donate & Login Placement Preserved**: **Donate Now** (`?page=donate`) and **Portal Login / My Portal** (`login.php` / `portal.php`) remain fixed in the right-hand slot of `<header class="yserf-public-header">` on desktop, tablet, and mobile—completely separate from the sidebar.
- **5 Public Navigation Groups**:
  1. **Foundation**: Home, About YSERF, Vision/Mission & Motto, Trustees & Leadership
  2. **Academics & Institutions**: Departments (13), Institutions & Wings, Courses & Programs (73), Student & Admission
  3. **Research & Recognition**: Research & Publications, FDPs/Events & Conferences, Awards & Fellowships
  4. **Social Impact & Media**: NGO & Social Welfare, News & Gallery
  5. **Verification & Governance**: Certificate Verification, Contact Us, Policies & Legal

## 2. Authenticated ERP Dashboard Sidebar (18 Groups)

`SidebarService::forUser($pdo, $user)` renders only modules and items permitted for the active role:

1. Overview (`Dashboard`, `My Tasks`, `Recent Activity`)
2. Organisation Management (`Organisation Profile`, `Staff Directory`)
3. Departments & Institutions (`Departments (13)`, `Institutions & Wings`)
4. Academic Management (`Courses (73)`, `Categories`, `Batches`, `Faculty`)
5. Admission & Student ERP (`Admissions`, `Applications`, `Students`, `Enrolments`)
6. Attendance & Assessment (`Attendance`, `Assessments`, `Results & Marksheets`)
7. Fee Management (`Fee Structures`, `Fee Collection`, `Student Fee Ledger`, `Online Payments`, `Receipts`, `Concessions`, `Refunds`, `Reconciliation`)
8. NGO Projects (`Projects`, `Activities`, `Beneficiaries`, `Field Reports`, `Project Budgets`, `Impact Reports`)
9. Volunteer Management (`Applications`, `Volunteer Directory`, `Assignments`, `Participation History`, `Certificates`)
10. Research & Publications (`Submissions`, `Reviews`, `Authors`, `Publications`, `Thesis Repository`)
11. FDPs & Events (`FDPs`, `Workshops`, `Seminars`, `Conferences`, `Registrations`, `Attendance`)
12. Awards & Fellowships (`Categories`, `Nominations`, `Applications`, `Jury`, `Evaluation`, `Awardees`)
13. Document & Certificate Studio (`Templates`, `Certificates`, `ID Cards`, `Generate Documents`, `Issued Documents`, `QR Verification`, `Revoked Documents`)
14. Donations & Fundraising (`Campaigns`, `Donors`, `Donations`, `80G Receipts`, `Refunds`, `Reports`)
15. Finance & Accounts (`Income`, `Expenses`, `Approvals`, `Project Expenses`, `Financial Reports`)
16. News & Gallery (CMS) (`News`, `Gallery`, `Announcements`, `Pages & Menus`, `Banners & Media`, `Policies & SEO`)
17. Reports & Exports (`Academic`, `Admission`, `Student`, `Attendance`, `Fee`, `NGO`, `Volunteer`, `Research`, `Event`, `Finance Reports`, `Export Centre`)
18. Administration & Settings (`Users`, `Roles`, `Permissions`, `Approvals`, `Audit Logs`, `Security Logs`, `Organisation`, `Language`, `Payment`, `System Configuration`)
