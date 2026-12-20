# Work Log — Wire Artist's Linked Artworks (Frontend Profile & Backend Editor)

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`

## Changes Completed

1. **`app/Services/ArtistService.php`**
   - Added linked artworks query inside `hydrateChildren()` (`artworks` joined with `media_assets` on `main_media_id`, ordered by `display_order ASC, id DESC`).
   - Automatically filters `is_published = 1` when `$publishedOnly === true` (Frontend) and returns both published & draft artworks when `$publishedOnly === false` (Backend).

2. **`app/Views/frontend/artists/detail.php`**
   - Added **Selected Works** (`#artist-selected-works`, `data-db-authoritative="1"`) section displaying `/media/{media_uid}` image, availability status, title, medium/year, USD price / `Price on request`, link to `/shop?artist={slug}`, and `Enquire` link (`/enquiry?id={artwork_code}`).
   - Removed unused `data.js` script tag (Batch F1 cleanup).

3. **`app/Views/backend/artists/form.php`**
   - Added read-only **Linked Artworks** card in Tab 4 (`Career & Exhibitions`) below `Current Exhibitions`, showing thumbnail, `artwork_code`, title, availability status, published/draft state, and direct edit link (`/backend/artworks?edit={id}`).

4. **`FRONTEND_PARITY_AUDIT.md`**
   - Updated Item `#5` (`artist.html`) to `[x] DB-Wired` reflecting the linked artworks parity fix and `data.js` removal.

## Verification

- `php -l` passed on all modified PHP files (`ArtistService.php`, `frontend/artists/detail.php`, `backend/artists/form.php`, `frontend/shop/index.php`).
- Fixed column-name mismatch caught by `p06a1_acceptance.php` (`aw.medium_en` → `aw.medium_tech`, `aw.dimensions_label` → `aw.dimensions`).
- `php tests\p06a1_acceptance.php`: **PASS** — `SUMMARY: PASS=35 FAIL=0 OWNER_ACTION_PENDING=0 NOT_EXECUTED=0 ELAPSED=13.45s`.
- `php tests\smoke.php`: **PASS** — `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout`.
- `php tests\p06b_acceptance.php`: `PASS=12 FAIL=2` (`WP01_v4_privilege_matrix_match` reported `entries=104` because Phase 05C grants were applied on top of the old `67`-entry matrix; `DBA-16_http_media_upload_forced_audit_rollback` reported `hit_dba16=NO db=1->1 fs=4->4` with zero orphans). All Artwork/Exhibition/Journal/Space/Content checks passed.
- No Git commit, push, or deployment was performed.
