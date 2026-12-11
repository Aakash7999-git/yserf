# YSERF Backup and Restore

## Pre-restructure backup

A verified local database dump was created at:

`database/backups/yserf-pre-restructure.sql`

This backup contains the local audit state and must not be placed in a public directory.

## Backup script

Windows/XAMPP:

`powershell -ExecutionPolicy Bypass -File scripts\backup-mysql.ps1`

The script creates a timestamped SQL dump under `database/backups/`.

## Restore procedure

1. Stop application writes.
2. Create a fresh staging database.
3. Import the SQL dump into staging.
4. Verify table counts and foreign-key relationships.
5. Test application reads and writes.
6. Obtain production approval.
7. Restore to production in a maintenance window.
8. Run post-restoration smoke tests.

## Rollback

Keep application and database changes paired with rollback instructions. Do not rename or drop production tables without a staged migration and rollback plan.
