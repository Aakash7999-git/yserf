# YSERF Role and Permission Matrix

## Logical roles

Super Admin, Founder/Managing Trustee, Board of Trustees, Department Head, Institution Head, Faculty/Trainer, Office/Operations, Accounts/Finance, Admission Coordinator, Student, Volunteer/NGO Coordinator, Researcher/Author, Donor and Public User.

## Permission model

Permission checks should combine:

1. Module permission.
2. Record-level scope.
3. Action permission.
4. Department or institution scope.
5. Own-record constraint where applicable.

## Baseline matrix

| Capability | Super Admin | Trustee | Department/Institution | Faculty | Staff | Accounts | Admission | Student | Volunteer/Research/Donor |
|---|---:|---:|---:|---:|---:|---:|---:|---:|---:|
| Platform settings | Manage | View | Limited | - | - | - | - | - | - |
| Organisation structure | Manage | View/approve | Department scope | View assigned | Manage operational | View | View | View | Limited/public |
| Admissions | Manage | View/approve | Department scope | Assigned | Manage | View | Manage | Own | - |
| Attendance/results | View/approve | View | Department scope | Assigned batches | Manage | - | View | Own | - |
| Fees/payments | Manage | View/approve | View assigned | - | - | Manage | View assigned | Own | Own receipts |
| NGO/beneficiaries | Manage | Approve/view | Project scope | - | Manage assigned | View project | - | - | NGO/own consent scope |
| Volunteers | Manage | Approve | Project scope | - | Manage | - | - | - | Own/assigned |
| Research | Manage | Approve | Department scope | Assigned | Manage submissions | - | - | Own | Author/reviewer scope |
| Events | Manage | Approve | Department scope | Assigned | Manage | View income | Manage registration | Own registration | Public registration |
| Documents | Manage/issue/revoke | Approve | Scope | Issuance assigned | Manage | Receipts | Issued records | Own | Verification only |
| Donations/finance | Manage | Approve | View | - | - | Manage/approve own limits | - | - | Own donor |
| CMS/publication | Manage/publish | Approve | Department scope | - | Manage draft | - | - | - | Public content |
| Reports/exports | Full scope | Approved scope | Department scope | Assigned | Operational scope | Finance scope | Admission scope | Own | Own/approved |

No menu, route or export is authorised without a server-side permission and scope check.
