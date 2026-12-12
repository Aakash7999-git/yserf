# YSERF Project Architecture

## Layered Core PHP Architecture

```text
c:\xampp\htdocs\YSERF\
├── app/
│   ├── Core/           (Autoloader, App, Request, Response, View, Translator, SerialAllocator)
│   ├── Controllers/    (PublicController, PortalController)
│   ├── Middleware/     (AuthMiddleware, CsrfMiddleware, PermissionMiddleware)
│   ├── Policies/       (AccessPolicy)
│   ├── Services/       (AuditService, SidebarService, DashboardService)
│   ├── Auth.php
│   ├── Database.php
│   ├── Environment.php
│   ├── Permissions.php
│   └── Security.php
├── config/             (app.php, database.php)
├── database/
│   ├── backups/        (yserf-pre-restructure.sql, yserf-20261212-001931.sql)
│   ├── migrations/     (001 through 007 SQL migrations)
│   └── seeds/          (seed_core.php)
├── public/             (Apache Document Root)
│   ├── .htaccess
│   ├── index.php       (Public 17-section website)
│   ├── login.php       (Role-based login)
│   ├── workspace.php   (Multi-role workspace selector)
│   ├── portal.php      (Authenticated 14-role ERP portal)
│   ├── admin.php       (Compatibility entry -> PortalController)
│   ├── api.php         (JSON API entry -> routes/api.php)
│   └── assets/         (css/, js/, images/, audio/, video/)
├── resources/
│   ├── lang/           (en.php, hi.php)
│   └── views/          (layouts/, components/, public/, auth/, portal/)
├── routes/             (api.php)
├── scripts/            (backup-mysql.ps1)
├── storage/private/    (trust-deed.pdf outside public root)
└── tests/              (verify_platform.php)
```

## Request Lifecycle

1. Browser hits `public/*.php`.
2. `Autoloader::register()` loads PSR-4 `Yserf\` classes.
3. `App::boot()` loads `.env`, initializes PDO MySQL (`utf8mb4`), starts secure HttpOnly session, and initializes bilingual `Translator` (`en`/`hi`).
4. Controllers / `routes/api.php` enforce `AuthMiddleware`, `CsrfMiddleware`, and `PermissionMiddleware` on the server before querying MySQL or rendering views.
