# YSERF — Public Website & Enterprise ERP

**Yuva Shakti Education, Research & Social Welfare Foundation (YSERF)**  
Bilingual (English / Hindi) institutional public website integrated with a 14-role Enterprise Resource Planning (ERP) platform.

---

## Architecture Overview

- **Public Institutional Website (`public/index.php`):** Editorial layout (`Lora` + `Inter`), 17 bilingual pages (`home`, `about`, `vision`, `leadership`, `departments`, `institutions`, `courses`, `admissions`, `research`, `events`, `awards`, `ngo`, `donate`, `gallery`, `verify`, `contact`, `policies`), horizontal navigation, and QR document verification.
- **Enterprise ERP (`public/portal.php`, `public/login.php`):** Unified single-entry authentication (`Inter`, `#172A45` / `#F5F7FA`), server-side RBAC (`AccessPolicy`, `Permissions`), mandatory first-login password change (`public/change-password.php`), 13 authenticated role workspaces, PDF + QR generation (`Dompdf` + `QRCode` stored in `storage/documents/`), and Razorpay server-side order/signature/webhook integration.
- **Database (`database/yserf.sql`):** One standalone installer for the 70-table InnoDB database, including the initial application records.

---

## Tech Stack

- **Backend:** Core PHP 8.3+ (layered MVC in `app/`), Composer (`vlucas/phpdotenv`, `dompdf/dompdf`, `chillerlan/php-qrcode`)
- **Database:** MySQL 8.0 / MariaDB 10.4+ (InnoDB)
- **Frontend:** HTML5, CSS3, Bootstrap 5.3, JavaScript, AJAX, DataTables

---

## Local Setup

1. **Install dependencies:**
   ```bash
   composer install
   ```
2. **Configure environment:**
   Copy `.env.example` to `.env` and set your database credentials and `APP_BASE_URL=http://127.0.0.1:8000`.
3. **Install the database:**
   For a fresh installation, import `database/yserf.sql` through phpMyAdmin. It creates and selects the `yserf` database and includes the schema and initial application data. The installer does not drop or overwrite existing tables; use an empty database.
4. **Run locally:**
   ```bash
   php -S 127.0.0.1:8000 -t public
   ```
   - Public Website: `http://127.0.0.1:8000/`
   - Enterprise ERP Login: `http://127.0.0.1:8000/login.php`

---

## Login Details

See [LOGIN_DETAILS.md](LOGIN_DETAILS.md) for all 14 seeded user accounts, roles, login identifiers, and first-login password change instructions.
