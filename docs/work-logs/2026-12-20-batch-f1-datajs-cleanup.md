# Work Log — Batch F1: Remove Unused `data.js` Script Tags & Legacy Comments

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`

## Changes Completed

1. Removed unused `<script src="<?= base_url('assets/js/data.js') ?>"></script>` tags from:
   - `app/Views/frontend/spaces/index.php` (also removed obsolete `THE_SPACE_CMS_SERVICE` comment)
   - `app/Views/frontend/artists/index.php`
   - `app/Views/frontend/policies/privacy.php`
   - `app/Views/frontend/policies/shipping.php`
   - `app/Views/frontend/policies/terms.php`
   - *(Note: `app/Views/frontend/artists/detail.php` was already cleaned in the preceding Linked Artworks task.)*
2. Updated items `#2`, `#4`, `#17`, `#18`, and `#19` in `FRONTEND_PARITY_AUDIT.md` to `[x] Done`.

## Verification

- `php -l` passed on all 6 views (exit code `0`).
- `php tests\smoke.php`: **PASS** (HTTP `200` on all public routes, assets, CSRF, login, 14 admin pages, logout; `404` on `/wine` and `/wine-detail`).
- No Git commit, push, or deployment was performed.
