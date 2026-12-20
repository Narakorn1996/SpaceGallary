# Work Log — E2E Integration Phase 2: Shop, Events/Exhibitions & Journal

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Items Closed:** `#8`, `#9`, `#13` in `E2E_INTEGRATION_AUDIT.md`

## Changes Completed

1. **Shop & Artworks (`#8`)**
   - Refactored `app/Views/frontend/shop/index.php` to server-render `$dbArtists` (published + `show_in_shop`) and `$dbArtworks` (`is_published`, `show_in_shop`, `status` badges, `is_price_tbc` formatting, media images). Removed hardcoded `Narongchai Pratummat` and `initAdaptiveShop()` `localStorage`/`data.js` overwrites.
   - Updated `app/Views/frontend/layouts/cart.php` product modal eyebrow to remove hardcoded `Narongchai Pratummat`.

2. **Events & Exhibitions (`#9`)**
   - Enriched `app/Services/ExhibitionService.php` (`getById()` joins `artists`, `spaces`, `exhibition_artworks` + artwork price/status/media; added `getBySlug()`).
   - Updated `app/Controllers/Frontend/Events.php` to filter out Wine events when `wineEnabled === false`, support `?id=` and `?slug=`, and throw `PageNotFoundException` (`404`) for unpublished/missing exhibitions.
   - Refactored `app/Views/frontend/events/index.php` and `app/Views/frontend/events/exhibition.php` to render `$dbExhibitions` and `$dbExhibition` directly from MariaDB (no `data.js` mock rendering).

3. **Journal Listing & Detail (`#13`)**
   - Updated `app/Controllers/Frontend/Journal.php` to filter out Wine articles when `wineEnabled === false`, support `?cat=`, `?slug=`, and `?article=`, and return HTTP `404` for unpublished/missing articles (preserving `test-slug` for smoke test).
   - Refactored `app/Views/frontend/journal/index.php` removing the `renderPublicJournalListing()` `localStorage`/`data.js` overwrite.
   - Refactored `app/Views/frontend/journal/detail.php` to render all Batch B #8 fields (`author_name`, `published_at`, `cover_alt`, `image_credit`, `excerpt_en/th`, `content_en/th`, `images` gallery, `video_url`/`video_title`/`video_desc` embed, `seo_title`, `og_title`, `meta_description`, `og_description`).

4. **Bug Caught & Fixed**
   - Removed non-existent `aw.slug AS artwork_slug` from `ExhibitionService::getById()` select list caught by `tests/p06b_acceptance.php`.

5. **Audit Tracker**
   - Marked `#8`, `#9`, and `#13` as `[x] Wired & Verified` in `E2E_INTEGRATION_AUDIT.md`.

## Verification

- `php -l` passed on all 9 modified PHP files (exit code `0`).
- `php tests\p06b_acceptance.php`: **PASS** — `P06B_SUMMARY: PASS=14 FAIL=0 OWNER_ACTION_PENDING=0 ELAPSED=5.24s` (exit code `0`).
- `php tests\smoke.php`: **PASS** — `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout` (exit code `0`).

## Notes

- No Git commit, push, or deployment was performed.
