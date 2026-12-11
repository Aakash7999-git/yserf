# YSERF Architecture

## Current layers

1. Public interface: `public/index.html`
2. Public PHP entry point: `public/api.php`
3. API routing/actions: `routes/api.php`
4. Configuration: `config/`
5. Application helpers: `app/`
6. Database schema/migrations: `database/`
7. Private and generated storage: `storage/`
8. Assets: `public/assets/`

## Request flow

Browser → `public/api.php` → `routes/api.php` → validation/security → PDO/repositories → MySQL.

The current API is an action-based JSON endpoint. It is not a framework router and is considered an intermediate compatibility implementation.

## Database

MySQL/InnoDB is the central data store. PDO is used with prepared statements and utf8mb4. Environment loading is implemented in `app/Environment.php`; database connection reuse is provided by `app/Database.php`.

## Authentication

`app/Auth.php` provides session login, logout, session regeneration and login throttling. `app/Permissions.php` provides database-backed role permission checks. Administrative endpoints must use these checks on the server.

## Intended target structure

The public web root should point to `public/`. Application code, configuration, migrations and private storage remain outside direct web access. Controller, service and repository boundaries should be introduced incrementally without changing existing URLs.

## Transitional limitations

- `index.html` remains a large inline application and has not yet been split into components.
- Module data is partly in `localStorage`.
- Business workflows and most ERP modules are not yet database-backed.
- No framework has been introduced.
