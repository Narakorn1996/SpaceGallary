# Work Log — Strip Dead Prototype Services from `public/assets/js/main.js` (Step 2)

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Scope:** Remove dead prototype IIFEs (`lines 2047–7411`), trim dangling references, add `?v=` cache-busting across all 22 frontend views. No background tasks/servers launched; `php tests/smoke.php` deferred to Owner terminal run.

## Summary of Changes

### 1. Dead Prototype Code Removed (`public/assets/js/main.js`)
- **Before:** `7,411` lines (`321,585` bytes)
- **After:** **`1,936` lines (`80,299` bytes)** (`-5,475` lines / `-241,286` bytes / **75.0% size reduction**)
- Deleted lines `2047–7411` removing:
  - `initSharedCatalogService` / `CATALOG_KEY` / `THE_SPACE_CATALOG_SERVICE`
  - `THE_SPACE_JOURNAL_SERVICE` / `JOURNAL_KEY`
  - `THE_SPACE_MEDIA_DB`
  - `THE_SPACE_ORDER_SERVICE` / `ORDERS_KEY` / `LEGACY_ENQ_KEY`
  - `THE_SPACE_PORTABILITY_SERVICE` / `PERSISTENT_KEYS`
  - `THE_SPACE_TX_COORDINATOR`
  - `THE_SPACE_CUSTOMER_SERVICE` / `CUST_KEY` / `LEGACY_SUB_KEY`
  - `THE_SPACE_CMS_SERVICE` / `CONTENT_KEY` / `SPACES_KEY` / `applyCmsAndSpacesToPage` + its `DOMContentLoaded` listener
- Trimmed remaining calls to `THE_SPACE_CATALOG_SERVICE`, `THE_SPACE_JOURNAL_SERVICE`, `THE_SPACE_MEDIA_DB`, `THE_SPACE_VIDEO_SERVICE`, and `hydrateCatalogMediaImages` in `jc()`, `openPost()`, `addArtworkToCart()`, `openArt()`, `openCurrentArtVideo()`, `resolveCartArtistName()`, `resolveCartItemMediaInfo()`, `filt()`, `upd()`, and `applyGlobalWineVisibility()`.
- **Preserved intact:** `galleryUrl()`, `galleryDetailUrl()`, `escapeHtml()`, `initMobileNav()`, `toggleMobileNav()`, cart drawer (`the_space_cart`, `toggleCart()`, `saveCart()`, `removeFromCart()`, `upd()`), `openAcct()`, `atab()`, `toast()`, `pmode()`, `renderPaymentMethodCards()` (with `data-db-payment-authoritative` guard), `renderNewsletterSocialSection()` (with `data-db-social-authoritative` & `data-mode="ci4"` guards), `applyGlobalWineVisibility()` (fail-closed), and **`THE_SPACE_SETTINGS_SERVICE`** (kept intact so admin-gated `app/Views/frontend/demo/settings.php` continues to work without changes).

### 2. Cache-Busting Added (`22` Frontend Views)
Updated every `<?= base_url('assets/js/main.js') ?>` include to:
```php
<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>
```
Files updated:
`artists/detail.php`, `artists/index.php`, `contact/enquiry.php`, `contact/index.php`, `contact/registerInterest.php`, `demo/settings.php`, `events/book.php`, `events/exhibition.php`, `events/index.php`, `home/index.php`, `journal/detail.php`, `journal/index.php`, `policies/privacy.php`, `policies/shipping.php`, `policies/terms.php`, `shop/checkout.php`, `shop/index.php`, `spaces/bookVisit.php`, `spaces/index.php`, `spaces/sansai.php`, `wine/detail.php`, `wine/index.php`.

## Verification
- Dead-reference grep on `public/assets/js/main.js`: **`DEAD_REF_HITS=0`**.
- `node --check public/assets/js/main.js`: **`NODE_CHECK_PASS`** (exit code `0`).
- `php tests/smoke.php`: Not run in sandbox per request — Owner to run locally.
