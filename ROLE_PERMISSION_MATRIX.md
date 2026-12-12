# YSERF Role and Permission Matrix

## 14 Supported Roles

`super_admin`, `founder_trustee`, `board_trustee`, `department_head`, `institution_head`, `faculty`, `office_staff`, `accounts`, `admission_coordinator`, `student`, `volunteer`, `researcher`, `donor`, and `public_user`.

## Enforcement Architecture

- **Database**: `roles`, `permissions` (48 granular codes), `role_permissions`, and `user_roles` (supporting multi-role assignments + `department_id` / `institution_id` scoping).
- **Server Middleware & Policies**: [PermissionMiddleware.php](file:///C:/xampp/htdocs/YSERF/app/Middleware/PermissionMiddleware.php), [PortalController.php](file:///C:/xampp/htdocs/YSERF/app/Controllers/PortalController.php), and [AccessPolicy.php](file:///C:/xampp/htdocs/YSERF/app/Policies/AccessPolicy.php) enforce permissions on every HTTP page and JSON API call.

## Permission Summary by Role Group

| Domain | Super Admin | Founder / Board | Dept / Inst Head | Faculty | Office Staff | Accounts | Admission Coord. | Student | Volunteer | Researcher | Donor |
|---|---|---|---|---|---|---|---|---|---|---|---|
| Dashboard (`dashboard.view`) | Full | Governance | Scoped | Teaching | Operations | Finance | Admissions | Own | Field | Research | Donor |
| Organisation (`org.*`) | Manage | View/Manage | View/Staff | View | View/Staff | View | View | - | View | View | - |
| Academic (`academic.*`) | Manage | View | Manage/Scope | Batches/View | View | - | View | View | - | - | - |
| Admissions (`admission.*`) | Manage | View | Manage/Scope | - | Manage | - | Manage | Own | - | - | - |
| Attendance & Results | Manage | View | View | Manage/Enter | View | - | - | Own View | - | - | - |
| Fees (`fees.*`) | Manage | View | - | - | - | Manage | View | Own View | - | - | - |
| NGO & Volunteers | Manage | View/Manage | View | - | - | - | - | - | View/Field | - | View NGO |
| Research (`research.*`) | Manage | View | Review/View | Submit/View | - | - | - | - | - | Submit/View | - |
| Events & Awards | Manage | View/Approve | Manage/View | View | Manage Events | - | - | View | View | View | - |
| Document Studio | Issue/Revoke | View/Verify | Issue/Scope | View | Issue/View | View | View | Own View | Own View | Own View | Own View |
| Donations & Finance | Manage | Approve/View | - | - | - | Manage | - | - | - | - | Own View |
| Website CMS | Manage | Manage/View | - | - | Manage | - | - | - | - | - | - |
| Admin & Logs | Full | Logs/Approvals | Approvals | - | - | - | - | - | - | - | - |
