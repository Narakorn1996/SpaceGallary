# Work Log — Batch B #7: Artists Directory & 5-Tab Profile Editor

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Modules:** #4 (`manage-artists.html`) & #5 (`artist-form.html`)

## Changes Completed

1. **Database Migration (`artist_awards`)**
   - Added forward-only migration `app/Database/Migrations/2026-12-20-000007_CreateArtistAwardsTable.php`.
   - Applied cleanly on both `space_gallery_test` and `space_gallery_dev` (`batch=5`, 7 applied migrations total).
   - Prepared least-privilege Owner grant SQL at `docs/work-logs/owner-artist-awards-grants.sql` for granting runtime `SELECT`/`INSERT`/`UPDATE`/`DELETE` on `artist_awards` to `sg_test_app` / `sg_app`.

2. **Service & Controller Updates**
   - `app/Services/ArtistService.php`:
     - Added `artist_awards` to `CHILD_TABLES` configuration (`year_label`, `name`, `organization`, `description`, `display_order`).
     - Added `information_schema.TABLE_PRIVILEGES` pre-check in `hydrateChildren()` before querying `artist_awards` so missing runtime grants do not poison open DB transactions (sets `awards_grant_ready` flag).
     - Added derived read-only `current_exhibitions` query in `hydrateChildren()` joined from `exhibitions` / `exhibition_artworks` / `artworks`.
   - `app/Controllers/Backend/Artists.php`:
     - Added `'awards' => 'artist_awards'` to `CHILD_ROUTE_MAP`.
     - Passed `dbArtworks` to `backend/artists/form` for the gallery-to-artwork linking modal.
     - Added `is_published` handling in `save()`.

3. **Views**
   - `app/Views/backend/artists/index.php`:
     - Added inline quick-toggle checkboxes for `is_published` and `show_in_shop`.
     - Added monogram thumbnail fallbacks and archive/unpublish confirmation prompt polish.
     - Kept `Reset Demo Defaults` omitted (production DB mode).
   - `app/Views/backend/artists/form.php`:
     - Refactored into the 5-tab prototype layout: `1. Basic Information`, `2. Biography & Statement`, `3. Photos & Videos`, `4. Career & Exhibitions`, `5. Publishing & Presence`.
     - Exposed read-only `artist_code`, `short_bio_en` character counter (`0 / 600`), full Videos / Education / Past Exhibitions / Gallery Images / Awards & Recognition fields, derived `Current Exhibitions` read-only card + `Currently Exhibiting` badge, reorder `↑`/`↓` controls, and dedicated `is_published` checkbox on the main form.
     - Added gallery actions (`Create Artwork from Image`, `Link to Existing Artwork`) and modals (`#draft-preview-modal`, `#gallery-link-modal`).

4. **Audit Tracker**
   - Updated Modules #4 (`manage-artists.html`) and #5 (`artist-form.html`) in `BACKEND_PARITY_AUDIT.md` from `[ ] Pending` to `[x] Done`.

## Verification

- `php -l` passed on modified PHP files (prior step).
- `php tests\p06a1_acceptance.php`: **PASS** — `SUMMARY: PASS=35 FAIL=0 OWNER_ACTION_PENDING=0 NOT_EXECUTED=0 ELAPSED=9.20s` (exit code `0`).
- `php tests\p06b_acceptance.php`: **PASS** — `P06B_SUMMARY: PASS=14 FAIL=0 OWNER_ACTION_PENDING=0 ELAPSED=4.13s` (exit code `0`).
- `php tests\smoke.php`: **PASS** — `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout` (exit code `0`).

## Notes / Follow-up

- Runtime accounts (`sg_test_app` / `sg_app`) do not yet have table-level grants on the newly created `artist_awards` table until the Project Owner executes `docs/work-logs/owner-artist-awards-grants.sql`. Until then, `ArtistService::hydrateChildren()` safely detects missing privileges via `information_schema.TABLE_PRIVILEGES` without breaking transactions.
- Earlier `p06a1_acceptance.php` failure was caused by overlapping test runs on the test database/port; a clean sequential run passed `35/35`.
- No Git commit, push, or deployment was performed.
