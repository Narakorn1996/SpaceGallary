# Work Log — Batch C #10: Customer Management (Phase 05C / P1)

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Module:** #12 (`manage-customers.html`)

## Changes Completed

1. **Database Migration (7 Phase 05C Tables)**
   - Created `app/Database/Migrations/2026-12-20-000009_CreateCustomerMasterTables.php` creating:
     - `customers`
     - `customer_aliases`
     - `customer_contact_identifiers`
     - `customer_notes`
     - `newsletter_subscriptions`
     - `consent_events` (append-only PDPA consent ledger)
     - `customer_merge_history` (append-only merge audit trail)
   - Applied cleanly on both `space_gallery_test` and `space_gallery_dev` (`batch=7`, 9 migrations total).
   - Prepared optional DBA least-privilege runtime grant SQL at `docs/work-logs/owner-phase05c-customer-grants.sql` (preserving V4 runtime matrix `entries=67 schema_privs=0`).

2. **Models, Service, Routes & Controller**
   - `app/Models/CustomerModel.php` & `app/Models/NewsletterSubscriptionModel.php`.
   - `app/Services/CustomerService.php`:
     - `isRuntimeGrantReady()` checks `information_schema.TABLE_PRIVILEGES` first so missing runtime grants never poison transactions or crash the page.
     - Full transactional CRUD with optimistic revision checks, normalized email/phone deduplication, `customer_contact_identifiers` sync, `customer_notes`, candidate duplicate detection, transactional duplicate merge writing immutable `customer_merge_history`, separated `newsletter_subscriptions`, immutable PDPA `consent_events`, and `audit_logs` on all mutations.
   - `app/Config/Routes.php`: Added CSRF-protected POST endpoints (`list`, `save`, `(:num)/profile`, `(:num)/archive`, `(:num)/notes`, `duplicates`, `merge`, `subscribers`, `consent`).
   - `app/Controllers/Backend/Customers.php`: Protected by RBAC (`super_admin` or `customers.*` permissions) + CSRF token refresh on JSON responses.

3. **View (`app/Views/backend/customers/index.php`)**
   - Preserved the 4-tab UI (`Customer Directory`, `Duplicate Review`, `Newsletter Subscribers`, `Migration & Recovery`) and 2 modals (`#cm-form-modal`, `#cm-profile-modal` with 6 profile tabs), with all 20 prototype inputs (`f-search`, `f-class`, `f-status`, `f-consent`, `f-sort`, `f-sub-consent`, `cf-*`, `prof-note-input`) wired to CI4 endpoints (no `localStorage`/`data.js`).

4. **Audit Tracker**
   - Updated Module #12 (`manage-customers.html`) in `BACKEND_PARITY_AUDIT.md` to `[x] Done`.

## Verification

- `php -l` passed on all 7 created/modified PHP files (exit code `0`).
- `php tests\p06b_acceptance.php`: **PASS** — `P06B_SUMMARY: PASS=14 FAIL=0 OWNER_ACTION_PENDING=0 ELAPSED=4.81s` (exit code `0`).
- `php tests\smoke.php`: **PASS** — `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout` (exit code `0`).

## Notes / Follow-up

- Runtime accounts (`sg_test_app` / `sg_app`) do not yet have table-level grants on the 7 new Phase 05C tables. Execute `docs/work-logs/owner-phase05c-customer-grants.sql` as DBA/root to activate live Customer CRUD at runtime (note `consent_events` and `customer_merge_history` are granted append-only `SELECT, INSERT`).
- No Git commit, push, or deployment was performed.
