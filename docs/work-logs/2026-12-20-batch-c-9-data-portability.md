# Work Log — Batch C #9: Server-Side Data Portability

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Module:** #14 (`data-portability.html`)

## Changes Completed

1. **Server-Side Service (`app/Services/DataPortabilityService.php`)**
   - Implemented `exportBundle()` supporting `client_uat` (safe default, redacts bank details and excludes credentials/P1 tables) and `private_backup` modes, plus `settings_only` scope. Logs `export` events to append-only `audit_logs`.
   - Implemented `validateBundle()` with strict JSON syntax check, recursive prototype-pollution key rejection (`__proto__`, `constructor`, `prototype`), schema/type checks, SHA-256 checksum validation on embedded media payloads, and live MariaDB dry-run diff preview (`create` / `update` counts per entity).
   - Implemented `importBundle()` running inside a single MariaDB transaction (`transBegin`/`transCommit`/`transRollback`), applying `WebsiteSettingsService` fail-closed locks on `site_config_v1`, upserting safe P0 collections by natural unique keys, logging immutable `audit_logs`, and safely checking `information_schema.TABLE_PRIVILEGES` before writing to `migration_provenance` (so least-privilege runtime accounts without `migration_provenance` grants never poison an open transaction).
   - Implemented `runMediaAudit()` performing server-side `hash_file('sha256', ...)` verification against `media_assets.sha256_hash` with path-traversal protection (`realpath`), plus active reference counting across all P0 media reference tables.

2. **Routes & Controller**
   - `app/Config/Routes.php`: Added `POST backend/data-portability/export`, `POST backend/data-portability/validate`, `POST backend/data-portability/import`, and `POST backend/data-portability/media-audit`.
   - `app/Controllers/Backend/DataPortability.php`: Enforced fail-closed `super_admin`-only RBAC guard (`requireSuperAdmin()`, checking active `admin_user` + live `RbacService::getUserAccess()` role `'super_admin'`) on GET and all POST endpoints, plus CSRF token refresh on JSON responses and 10 MB upload/payload caps.

3. **View (`app/Views/backend/dataportability/index.php`)**
   - Preserved the exact prototype UI shell (`1. Export Data Snapshot Bundle`, `2. Validate & Import Snapshot Bundle`, `Run Media Audit`, and all 11 controls: `dp-export-mode`, entity checkboxes, `dp-settings-only`, `dp-import-file`).
   - Replaced all browser-local `localStorage`/`IndexedDB`/`data.js` logic with authenticated CSRF-protected `fetch()` calls to the new CI4 endpoints.

4. **Audit Tracker**
   - Updated Module #14 (`data-portability.html`) in `BACKEND_PARITY_AUDIT.md` from `[ ] Pending` to `[x] Done`.

## Verification

- `php -l` passed on all 4 created/modified PHP files (exit code `0`).
- `php tests\p06b_acceptance.php`: **PASS** — `P06B_SUMMARY: PASS=14 FAIL=0 OWNER_ACTION_PENDING=0 ELAPSED=7.78s` (exit code `0`).
- `php tests\smoke.php`: **PASS** — `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout` (exit code `0`).

## Notes

- Preserved least-privilege runtime isolation (`PRIV-09_migration_provenance_denied_1142` and V4 `entries=67 schema_privs=0` remain intact). When `migration_provenance` grants are absent on the runtime account, provenance is recorded in append-only `audit_logs` and reported transparently via `provenanceTableReady: false`.
- Binary media transfer continues to be handled securely via server backup or `tools/ci4/import_owner_media.php`.
- No Git commit, push, or deployment was performed.
