# Work Log — Hotfix Guards in `public/assets/js/main.js`

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Scope:** Step 1 small, safe hotfix guards only (no dead-code removal, no background tasks).

## Findings Confirmed
- `app/Views/frontend/home/index.php` line `153`: `#splashSocialSection` carries `data-db-social-authoritative="1"`.
- `app/Views/frontend/layouts/main.php` line `2`: `<html>` sets `data-mode="<?= !empty($staticExport) ? 'static' : 'ci4' ?>"`.
- `main.js` is included directly as `<?= base_url('assets/js/main.js') ?>` per view (not in `layouts/`) with **no** `?v=` cache-busting query parameter.

## Changes Made
- `public/assets/js/main.js` (`+21 / -17` lines):
  1. `renderNewsletterSocialSection()`: Added early `return;` when `document.documentElement.dataset.mode === 'ci4'` OR `#splashSocialSection` has `data-db-social-authoritative` / `dataset.dbSocialAuthoritative === '1'`.
  2. `applyCmsAndSpacesToPage()`: Added early `return;` when `document.documentElement.dataset.mode === 'ci4'`, plus belt-and-suspenders `isDbAuth(el)` helper checking `el.dataset.dbAuthoritative === '1' || el.closest('[data-db-authoritative="1"]')` across `#cms-home-hero-*`, `sectionTextMap`, `#cms-sansai-visit-*`, `#cms-contact-*`, and `#spaceList`.
  3. Kept `applyGlobalWineVisibility()` fail-closed as-is.

## Verification
- `node --check public/assets/js/main.js`: **`NODE_CHECK_PASS`** (exit code `0`).
- `git diff --stat public/assets/js/main.js`: `1 file changed, 21 insertions(+), 17 deletions(-)`.
- `php tests/smoke.php`: Not launched inside the sandbox to comply with the no-background-task constraint (it previously timed out >10s inside the sandbox). Owner can run `php tests/smoke.php` directly in terminal.
