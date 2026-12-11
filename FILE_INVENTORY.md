# YSERF File Inventory

Audit date: 11 December 2026

No obsolete or duplicate file has been approved for deletion or archival.

| File | Classification | Current state | References | Safe removal? |
|---|---|---|---|---|
| `index.html` | Essential; requires modification | Principal public UI and ERP prototype | Direct `/YSERF/` entry | No |
| `routes/api.php` | Essential but requires restructuring | JSON API for CSRF, verification and submissions | Referenced by inline JavaScript | No |
| `app/Security.php` | Essential | Session/CSRF/text sanitisation helpers | Required by `routes/api.php` | No |
| `config/database.php` | Essential; requires modification | PDO connection using environment variables/fallbacks | Required by `routes/api.php` | No |
| `database/schema.sql` | Essential; requires migration conversion | Initial core schema | Imported manually | No |
| `composer.json` | Configuration; incomplete | Requires vendor installation and lock file | PSR-4 declaration present | No |
| `.env.example` | Configuration | Placeholder environment settings | Not loaded by PHP yet | No |
| `README.md` | Documentation | Project setup summary | None | No |
| `assets/images/logo.jpeg` | User-provided asset | Supplied image | No direct reference found | No |
| `assets/audio/anthemsong.mpeg` | User-provided media | Audio asset | No direct reference found | No |
| `assets/video/WhatsApp Video 2026-12-10 at 8.27.14 PM.mp4` | User-provided media | Video asset | No direct reference found | No |
| `storage/private/trust-deed.pdf` | Sensitive/user-generated document; private storage | Moved outside public web root | No direct reference found | No |
| Deleted `assets/audio/WhatsApp Audio 2026-12-10 at 8.27.13 PM.mpeg` | Git deletion; approval needed | Replaced in working tree by a differently named file | No direct reference found in current HTML | No |

## Sensitive and environment-specific files

- `.env.example` contains no real secret but must remain outside public access once created with real values.
- `trust-deed.pdf` may contain sensitive or personally identifying information and should not be public until its intended access level is approved.
- Database data is local and currently contains no operational records.

## Dependency inventory

Frontend:

- Tailwind CDN
- Google Fonts
- Browser APIs
- No confirmed local Bootstrap, Chart.js or DataTables vendor files

Backend:

- PHP PDO
- Declared `vlucas/phpdotenv`
- No installed vendor directory
- No `composer.lock`
- No Razorpay package installed
- No PDF, QR or spreadsheet package installed

## Proposed archive policy

Before moving or deleting any asset:

1. Confirm the file is not dynamically loaded.
2. Verify file purpose with YSERF.
3. Create a Git commit or archive copy.
4. Update references.
5. Run broken-link and HTTP checks.

## Deletion exclusions

The following will not be deleted under any normal audit cleanup:

- `storage/private/trust-deed.pdf`
- `assets/images/logo.jpeg`
- `assets/audio/anthemsong.mpeg`
- `assets/video/WhatsApp Video 2026-12-10 at 8.27.14 PM.mp4`
- Database schema and live database files
