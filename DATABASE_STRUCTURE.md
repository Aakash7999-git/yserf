# YSERF Database Structure

## Database

- Name: `yserf`
- Engine: InnoDB
- Character set: utf8mb4
- Collation: utf8mb4_unicode_ci

## Core tables

- `roles`
- `permissions`
- `role_permissions`
- `users`
- `departments`
- `courses`
- `admission_applications`
- `volunteer_applications`
- `contact_enquiries`
- `documents`
- `audit_logs`

## Relationships

- Users belong to roles.
- Roles contain permissions through `role_permissions`.
- Departments support parent-child relationships.
- Courses belong optionally to departments.
- Admissions belong to courses.
- Audit records may reference users.

## Unique and integrity constraints

The schema currently provides unique email and code fields, plus unique admission references, volunteer references and document serial/token fields. Financial receipt and certificate allocation require dedicated transactional allocation tables before production issuance.

## Migration status

- `database/migrations/001_initial_schema.sql`: initial core schema.
- `database/migrations/002_auth_security.sql`: login throttling and password-change fields.
- `database/backups/yserf-pre-restructure.sql`: verified pre-restructure local backup.

Production migration requires staging, record counts, relationship verification and rollback approval.
