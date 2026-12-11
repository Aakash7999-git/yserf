# YSERF Proposed Architecture

## Principle

Preserve the existing public experience and database while introducing a Core PHP layered architecture incrementally. Do not create a parallel ERP application or replace working records.

## Compatibility phase

- Keep `public/index.html` and `public/api.php` available.
- Keep existing browser workflows operational during migration.
- Add server-side routes and views for the new shell before removing legacy code.
- Preserve existing URLs with redirects or compatibility routes.

## Target runtime

```text
Browser
  -> public/ document root
  -> routes/web.php or routes/api.php
  -> Middleware
  -> Controller
  -> Validator
  -> Service
  -> Repository
  -> MySQL
  -> View or JSON response
```

## Application structure

- `app/Core/`: application, router, request, response, session, auth and view primitives.
- `app/Controllers/`: HTTP orchestration grouped by domain.
- `app/Models/`: domain entities only.
- `app/Repositories/`: SQL and aggregate queries.
- `app/Services/`: workflows and business rules.
- `app/Middleware/`: authentication, CSRF, permission and scope enforcement.
- `app/Validators/`: incoming request validation.
- `resources/views/`: public and admin layouts/components.
- `public/assets/`: public CSS, JavaScript and media.
- `storage/private/`: private uploads, certificates and receipts.

## Database domains

Identity, organisation, academic, admissions, attendance, fees, NGO, volunteers, research, events, awards, documents, donations, finance, CMS, consent/privacy, audit and approvals.

## Security boundaries

- Application and routes outside direct public access.
- Server-side permission checks on every action and query.
- Prepared statements and strict request validation.
- CSRF, secure sessions and login throttling.
- Private documents served through authorised download endpoints.
- Secrets loaded from environment variables.

## Migration strategy

1. Introduce design-system assets and layout components.
2. Add core router and application bootstrap.
3. Convert authentication to the new shell.
4. Convert public and admin navigation components.
5. Convert modules one at a time.
6. Replace browser persistence with database APIs as each module is migrated.
7. Add migrations and staging validation before production changes.
