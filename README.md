# Yuva Shakti Foundation (YSERF) — Website & Institutional ERP

**Yuva Shakti Education, Research & Social Welfare Foundation**  
Bilingual (English / Hindi) institutional public website integrated with a 14-role Enterprise Resource Planning (ERP) portal and CMS.

---

## Folder Structure

```text
YSERF/
├── app/
│   ├── Controllers/        # PublicController & PortalController
│   ├── Core/               # App (asset versioning), Autoloader, Request, Response, Translator, View
│   ├── Integrations/       # RazorpayClient
│   ├── Middleware/         # AuthMiddleware, CsrfMiddleware, PermissionMiddleware
│   ├── Policies/           # Server-side RBAC (AccessPolicy)
│   ├── Repositories/       # CmsRepository
│   └── Services/           # AuthWorkflowService, CmsWorkflowService, DashboardService, MediaService, SidebarService, etc.
├── config/                 # app.php & database.php
├── database/               # yserf.sql schema/seed installer, migrations/ & backups/
├── public/                 # DocumentRoot entry points (index.php, portal.php, login.php, api.php, sitemap.xml)
│   └── assets/
│       ├── audio/          # Foundation anthem MP3
│       ├── css/
│       │   ├── public/     # Modular public CSS: tokens-base.css, components.css, pages.css
│       │   ├── animations.css
│       │   ├── yserf-design-system.css
│       │   ├── erp-portal.css
│       │   └── admin.css
│       ├── images/         # Optimized WebP assets (about/, awards/, courses/, departments/, events/, gallery/, hero/, institutions/, leadership/, logo/, ngo/, research/, volunteers/)
│       ├── js/             # public-website.js (shared YserfPublic helpers, lightbox, slideshow, video/audio, back-to-top), sidebar.js, yserf-app.js
│       ├── uploads/        # Admin CMS uploads
│       └── video/          # Foundation introductory MP4
├── resources/
│   ├── lang/               # en.php & hi.php translations
│   └── views/
│       ├── auth/           # Login, registration, workspace switcher, password reset
│       ├── components/     # Shared badges & empty-state partials
│       ├── layouts/        # public.php, portal.php, auth.php
│       ├── portal/         # Authenticated ERP & CMS modules
│       └── public/         # Public templates (_page_hero.php, home.php, about.php, works.php, courses.php, admissions.php, events.php, awards.php, ngo.php, donate.php, gallery.php, verify.php, contact.php)
├── routes/                 # API router (api.php)
├── scripts/                # Backup PowerShell helpers
├── storage/                # Generated QR documents & logs
└── tests/                  # Automated integration & HTTP verification scripts
```

---

## Consolidated Public Routes & Legacy Redirects

- **12 Canonical Public Pages (`public/index.php?page=<slug>`)**:
  `home`, `about`, `works`, `courses`, `admissions`, `events`, `awards`, `ngo`, `donate`, `gallery`, `verify`, `contact`.
- **Automatic HTTP `301` Legacy Redirects (preserving `?lang=en|hi`)**:
  - `vision` → `about#sec-vision-mission`
  - `leadership` → `about#sec-trustees`
  - `policies` → `about#sec-policies`
  - `departments` → `works#sec-departments`
  - `institutions` → `works#sec-institutions`
  - `research` → `works#sec-research`

---

## Tech Stack

- **Backend**: Core PHP 8.3+ layered MVC (`app/`), Composer (`vlucas/phpdotenv`, `dompdf/dompdf`, `chillerlan/php-qrcode`)
- **Database**: MySQL 8.0 / MariaDB 10.4+ (InnoDB)
- **Frontend**: HTML5, Modular CSS (`tokens-base.css`, `components.css`, `pages.css`, `animations.css`), Bootstrap 5.3, Vanilla JS (`public-website.js` + `window.YserfPublic`)

---

## Local Setup & Running

1. **Install Composer dependencies:**
   ```bash
   composer install
   ```
2. **Configure environment variables:**  
   Copy `.env.example` to `.env` and configure:
   - App: `APP_ENV`, `APP_DEBUG`, `APP_URL`, `APP_BASE_URL`
   - Database: `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - Session: `SESSION_NAME`, `SESSION_SECRET`
   - Payments (optional): `RAZORPAY_KEY_ID`, `RAZORPAY_KEY_SECRET`, `RAZORPAY_WEBHOOK_SECRET`
3. **Import database schema & initial data:**  
   Import `database/yserf.sql` into a fresh `yserf` MySQL/MariaDB database.
4. **Serve locally (PHP CLI or XAMPP Apache):**
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
   - Public Website: `http://127.0.0.1:8000/` (or `http://localhost/YSERF/public/` under XAMPP)
   - Portal Login: `http://127.0.0.1:8000/login.php`

---

## Shared Frontend Utilities & Asset Management

- **CSS/JS Cache Busting (`App::asset`)**: Automatically appends `?v=<filemtime>` to `.css` and `.js` asset URLs while keeping image paths clean.
- **Reusable Public JS (`window.YserfPublic`)**:
  - `bindFilterGroup(...)`: Handles category button toggles and search filtering (`courses.php`, `works.php`).
  - `bindJsonForm(...)`: Handles JSON POST submissions with CSRF token, button locking, and safe DOM alert rendering (`admissions.php`, `awards.php`, `contact.php`, `events.php`, `ngo.php`).
- **Adding New Public Pages**:
  1. Add template `resources/views/public/<slug>.php` using `View::partial('public/_page_hero', ...)` for inner headers.
  2. Whitelist `<slug>` in `PublicController::handle()` and `$defaultTitles`.
  3. Update navigation links in `resources/views/layouts/public.php` and `public/sitemap.xml`.

---

## Verification

Run the platform integration verification suite:
```bash
php tests/verify_platform.php
```

See [LOGIN_DETAILS.md](LOGIN_DETAILS.md) for seeded role accounts and first-login password setup notes.
