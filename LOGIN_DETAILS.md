# YSERF ERP — Login Details & Account Directory

- **Login URL:** `/login.php` (local: `http://127.0.0.1:8000/login.php`)
- **Accepted Identifiers:** Institutional **Email** or **Username**
- **Temporary Development Password (all 14 seeded accounts):** `password`
- **First-Login Requirement:** All 14 accounts have `must_change_password = 1`. On first sign-in, you will be redirected to `/change-password.php` to set a unique strong password (minimum 8 characters, at least 1 letter and 1 number) before accessing any ERP module.

> **Security Notice:** Replace the temporary password on every account before staging or production deployment.

---

## Seeded User Accounts (14 Roles)

| ID | Name | Email | Username | Assigned Role(s) | Workspace Behaviour |
|---:|---|---|---|---|---|
| 1 | Aakash Pandey | `admin@yserf.org` | `admin.it` | `super_admin` | Full ERP Administration |
| 2 | Managing Trustee Office | `founder@yserf.org` | `founder.trustee` | `founder_trustee` | Executive Governance Dashboard |
| 3 | Board Governance Member | `trustee@yserf.org` | `board.trustee` | `board_trustee` | Board Governance Dashboard |
| 4 | Dr. Kavita Joshi | `hod@yserf.org` | `kavita.joshi` | `department_head`, `faculty`, `researcher` | Multi-Role Workspace Selector (`/workspace.php`) |
| 5 | Prof. S. K. Dubey | `institution@yserf.org` | `inst.head` | `institution_head` | Institution Head Workspace |
| 6 | Er. Prateek Mishra | `faculty@yserf.org` | `prateek.mishra` | `faculty` | Faculty Academic Workspace |
| 7 | Priyanka Saxena | `office@yserf.org` | `office.ops` | `office_staff` | Operations Staff Workspace |
| 8 | Raghav Gupta | `accounts@yserf.org` | `accounts.fin` | `accounts` | Finance & Accounts Workspace |
| 9 | Neha Chaturvedi | `admissions@yserf.org` | `admissions.coord` | `admission_coordinator` | Admissions Workspace |
| 10 | Aarav Srivastava | `aarav.s@yserf-scholar.org` | `aarav.student` | `student` | Student Portal (own records & published results) |
| 11 | Rituja Tiwari | `volunteer@yserf.org` | `rituja.vol` | `volunteer` | Volunteer Portal |
| 12 | Meera Nair | `meera.nair@yserf-scholar.org` | `meera.research` | `researcher` | Researcher Portal |
| 13 | Vikramaditya Rao | `donor@yserf.org` | `vikram.donor` | `donor` | Donor Portal |
| 14 | Citizen Member | `member@yserf.org` | `public.member` | `public_user` | Redirected to Public Website (`/index.php`) |
