# FRONTEND_PARITY_AUDIT.md — Full Public Frontend Parity Audit (Read-Only)

- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Prototype Source of Truth:** `C:\Dev Projects\SpaceGallary\FrontEnd\` (`22` `.html` files)
- **Target CI4 Project:** `C:\Dev Projects\SpaceGallary-Production-CI4` (`app/Controllers/Frontend/`, `app/Views/frontend/`, `public/assets/`)
- **Audit Date:** `2026-12-20`
- **Status:** **Batches F1–F4 Complete (`19/19` active public pages `[x] Done`, `3` deferred pages unchanged).** `public/assets/js/main.js` hardened and stripped (`7,411` → `1,936` lines / `80,299` bytes).

---

## Executive Summary

| Check | Result across 28 CI4 Frontend View/Layout Files |
|---|---|
| Legacy `.html` internal links (`HTML_LINK`) | **`0` found (PASS)** |
| Broken relative paths `../images`, `../assets`, `../FrontEnd` (`REL_PATH`) | **`0` found (PASS)** |
| Inline `data:image/` Base64 strings (`BASE64`) | **`2` files** (`wine/index.php`, `wine/detail.php` — currently 404-gated) |
| Pages still loading `data.js` (`DATA_JS`) | **`3` deferred views only** (`wine/index.php`, `wine/detail.php` — 404-gated; `demo/settings.php` — admin-gated) |
| Forms still using JS submit / mock stubs (`JS_SUBMIT` / `LEGACY_SVC`) | **`0` active public forms** (Batches F2 & F3 complete; `enquiry`, `register-interest`, `book-event`, `book-visit`, `checkout`, and `layouts/footer.php` all post via CSRF to CI4/MariaDB) |
| OpenGraph + Canonical + Meta Description (`OG_META`) | **`11/11` core public pages** (Batch F4 complete via `layouts/seo_meta.php`; `journal/detail.php` inline SEO preserved) |
| MariaDB authoritative views (`data-db-authoritative="1"`) | **`15` active public pages** (`home`, `spaces`, `sansai`, `artist`, `shop`, `checkout`, `events`, `exhibition-detail`, `book-event`, `book-visit`, `journal`, `journal-detail`, `contact`, `enquiry`, `register-interest`) |
| `public/assets/js/main.js` dead prototype code | **Stripped** (`7,411` lines / `321,585` bytes → **`1,936` lines / `80,299` bytes**, `-75.0%`, `DEAD_REF_HITS=0`; `?v=filemtime` added to all 22 views) |

---

## 1. Complete Page-by-Page Mapping (22 Prototype HTML → CI4 Route, Controller & View)

| # | Prototype File | CI4 Route | Controller | CI4 View | Status | Flags & Findings |
|---|---|---|---|---|---|---|
| 1 | `index.html` (`554 KB`) | `GET /` | `Home::index` | `home/index.php` (`13 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Inline base64 removed; loads live MariaDB sections, spaces, journals, exhibitions & social links; Newsletter posts via CSRF to `POST /newsletter/subscribe`; dynamic SEO/OG/canonical meta added (Batch F4). |
| 2 | `spaces.html` | `GET /spaces` | `Spaces::index` | `spaces/index.php` (`2.7 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Server-renders `$dbSpaces` & `$dbSections`; unused `data.js` and `THE_SPACE_CMS_SERVICE` comment removed (Batch F1); SEO/OG/canonical meta added (Batch F4). |
| 3 | `sansai.html` (`1.2 MB`) | `GET /sansai` | `Spaces::sansai` | `spaces/sansai.php` (`6.4 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Inline base64 removed; renders live `$dbSpace`, gallery images, address, hours, phone, email, LINE; dynamic MariaDB SEO/OG/canonical meta added (Batch F4). |
| 4 | `artists.html` | `GET /artists` | `Artists::index` | `artists/index.php` (`4.3 KB`) | `[x] Done` | `OG_META`. Server-renders `$dbArtists` with `/media/{media_uid}` portraits; unused `data.js` removed (Batch F1); SEO/OG/canonical meta added (Batch F4). |
| 5 | `artist.html` | `GET /artists/{slug}`, `GET /artist` | `Artists::detail` | `artists/detail.php` (`14.2 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Renders `$dbArtist` incl. `current_exhibitions`, `awards`, and published **`artworks` (`Selected Works`)** with `/media/{media_uid}`, price USD/TBC, status, and `/shop` & `/enquiry` links; unused `data.js` removed; dynamic MariaDB SEO/OG/canonical meta added (Batch F4). Backend `artist-form.php` also displays read-only **Linked Artworks**. |
| 6 | `shop.html` | `GET /shop` | `Shop::index` | `shop/index.php` (`10.8 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Renders `$dbArtworks` & `$dbArtists` (honoring `is_published`, `show_in_shop`, `status`, `is_price_tbc`); SEO/OG/canonical meta added (Batch F4). *(Note: Product modal shows `Enquire` link.)* |
| 7 | `checkout.html` (`32 KB`) | `GET /checkout`, `POST /checkout/submit` | `Shop::checkout`, `Shop::submitCheckout` | `shop/checkout.php` | `[x] Done` | `DB_AUTH`. Server-renders `$dbArtworks` and DB-authoritative `payment_methods.php`; posts via CSRF to `POST /checkout/submit` → `OrderService::createPublicCheckoutOrder()`, validating live MariaDB prices/availability and creating `Pending / Unpaid` records in `orders` & `order_items` (`currency = USD`, gateway fail-closed). `data.js`, `THE_SPACE_ORDER_SERVICE`, and `localStorage` submit removed (Batch F3). |
| 8 | `events.html` | `GET /events` | `Events::index` | `events/index.php` (`4.0 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Renders live `$dbExhibitions`, filters Wine when `wineEnabled = false`; SEO/OG/canonical meta added (Batch F4). |
| 9 | `exhibition-detail.html` | `GET /exhibition-detail` | `Events::exhibition` | `events/exhibition.php` (`7.2 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Returns `404` when unpublished/missing; renders linked `exhibition_artworks`, lead artist, space, cover media; dynamic MariaDB SEO/OG/canonical meta added (Batch F4). |
| 10 | `book-event.html` (`15 KB`) | `GET /book-event` | `Events::book` | `events/book.php` | `[x] Done` | `DB_AUTH`. Server-renders `$dbExhibitions` & `$selectedEvent` (filtering Wine when disabled); posts via CSRF to `POST /contact/submit` (`contact_channel = event_booking`, `return_to = book-event`) with flash feedback; `data.js` and `JS_SUBMIT` removed (Batch F2). |
| 11 | `book-visit.html` (`16 KB`) | `GET /book-visit` | `Spaces::bookVisit` | `spaces/bookVisit.php` | `[x] Done` | `DB_AUTH`. Server-renders `$dbSpace` metadata; posts via CSRF to `POST /contact/submit` (`contact_channel = visit_booking`, `return_to = book-visit`) with flash feedback; `data.js` and `JS_SUBMIT` removed (Batch F2). |
| 12 | `journal.html` | `GET /journal` | `Journal::index` | `journal/index.php` (`4.2 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Renders live `$dbArticles`, pillar filter links, `Featured` badge, Wine filter; pillar-aware SEO/OG/canonical meta added (Batch F4). |
| 13 | `journal-detail.html` | `GET /journal/{slug}`, `GET /journal-detail` | `Journal::detail` | `journal/detail.php` (`8.8 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Full parity incl. Batch B #8 fields (`author_name`, `cover_alt`, `image_credit`, `images`, `video_url`, `seo_title`, `og_title`, `meta_description`, `og_description`, canonical) — preserved unchanged. |
| 14 | `contact.html` | `GET /contact` | `Contact::index` | `contact/index.php` (`8.5 KB`) | `[x] Done` | `DB_AUTH`, `OG_META`. Live MariaDB space contact info, social links, CSRF-protected `POST /contact/submit` → `enquiries`; dynamic MariaDB SEO/OG/canonical meta added (Batch F4). |
| 15 | `enquiry.html` (`29 KB`) | `GET /enquiry` | `Contact::enquiry` | `contact/enquiry.php` | `[x] Done` | `DB_AUTH`. Reads `?id=` via `ArtworkService::getPublishedForEnquiry()`, renders artwork details/extra images/video link, posts via CSRF to `POST /contact/submit` (`contact_channel = artwork_enquiry`, `artwork_id`, `return_to = enquiry`) with flash feedback; `data.js` & `THE_SPACE_ORDER_SERVICE` removed (Batch F2). |
| 16 | `register-interest.html` (`15 KB`) | `GET /register-interest` | `Contact::registerInterest` | `contact/registerInterest.php` | `[x] Done` | `DB_AUTH`. Server-renders `$dbSpace` hero & Wine-gated programme options; posts via CSRF to `POST /contact/submit` (`contact_channel = register_interest`, `return_to = register-interest`) with flash feedback; `data.js` and `JS_SUBMIT` removed (Batch F2). |
| 17 | `privacy-pdpa.html` | `GET /privacy-pdpa` | `Policies::privacy` | `policies/privacy.php` (`39.5 KB`) | `[x] Done` | Static legal content (TH); unused `data.js` removed (Batch F1). |
| 18 | `shipping-returns.html` | `GET /shipping-returns` | `Policies::shipping` | `policies/shipping.php` (`8.8 KB`) | `[x] Done` | Static legal content; unused `data.js` removed (Batch F1). |
| 19 | `terms-of-sale.html` | `GET /terms-of-sale` | `Policies::terms` | `policies/terms.php` (`8.6 KB`) | `[x] Done` | Static legal content; unused `data.js` removed (Batch F1). |
| 20 | `wine.html` (`24 KB`) | `GET /wine` *(404-gated)* | `Wine::index` | `wine/index.php` (`23.4 KB`) | `[ ] Deferred` | `BASE64`, `DATA_JS`, `TOAST_STUB`. Safely returns HTTP `404` while `wineEnabled = false`. Refactor to MariaDB only if/when Wine Mode is authorized. |
| 21 | `wine-detail.html` (`40 KB`) | `GET /wine-detail` *(404-gated)* | `Wine::detail` | `wine/detail.php` (`40.3 KB`) | `[ ] Deferred` | `BASE64`, `DATA_JS`, `STORAGE`, `TOAST_STUB`. Safely returns HTTP `404` while `wineEnabled = false`. Refactor only if/when Wine Mode is authorized. |
| 22 | `demo-settings.html` | `GET /demo-settings` *(admin-gated)* | `Demo::settings` | `demo/settings.php` (`10.0 KB`) | `[ ] Deferred` | `DATA_JS`, `STORAGE`, `LEGACY_SVC`. Protected by `admin` filter; legacy prototype helper page — consider retiring in favor of `/backend/settings`. |

---

## 2. Shared Layouts & Partial Parity Findings

| File | Status | Findings |
|---|---|---|
| `layouts/main.php`, `header.php`, `navbar.php`, `payment_methods.php`, `preferences.php` | `[x] Clean` | Zero `data.js`, zero `localStorage`, Wine links dynamically hidden when `wineEnabled = false`. |
| `layouts/footer.php` | `[x] Done` | Replaced `toast('Connect to newsletter service')` stub with CSRF-protected `<form id="footerNewsletterForm">` posting to `POST /newsletter/subscribe` with required PDPA consent checkbox and inline status feedback (Batch F3). |
| `layouts/cart.php` | `[ ] Minor Gap` | Payment methods are DB-authoritative, but account modal (`#am`) still shows placeholder `toast('Connect to Shopify customer accounts...')` buttons (`TOAST_STUB`). |

---

## 3. Recommended Fix Order (Small Batches)

### Batch F1 — Remove Unused `data.js` Script Tags & Legacy Comments (Zero-Risk Cleanup)
- Remove `<script src=".../data.js">` from `spaces/index.php`, `artists/index.php`, `artists/detail.php`, `policies/privacy.php`, `policies/shipping.php`, `policies/terms.php`.
- Remove obsolete `THE_SPACE_CMS_SERVICE` comment from `spaces/index.php`.

### Batch F2 — Wire All 4 Public Enquiry/Booking Forms to MariaDB `enquiries`
- Replace `JS_SUBMIT` / `data.js` / `localStorage` in:
  - `contact/enquiry.php` (pass `?id=` artwork context from `ArtworkService`)
  - `contact/registerInterest.php`
  - `events/book.php`
  - `spaces/bookVisit.php`
- Route all 4 to CSRF-protected `POST /contact/submit` (tagging `contact_channel` cleanly: `artwork_enquiry`, `register_interest`, `event_booking`, `visit_booking`).

### Batch F3 — Footer Newsletter + Checkout Persistence (`orders` / `order_items`)
- Wire `layouts/footer.php` newsletter form on all pages to `POST /newsletter/subscribe` with PDPA consent checkbox (removing `toast()` stub).
- Replace `THE_SPACE_ORDER_SERVICE` `localStorage` submit in `shop/checkout.php` with a CSRF-protected CI4 `POST /checkout/submit` creating `Pending / Unpaid` records in MariaDB `orders` & `order_items` (keeping payment integration fail-closed).

### Batch F4 — Global SEO / OpenGraph Meta Tags
- Add `<meta name="description">`, `og:title`, `og:description`, `og:url`, and `<link rel="canonical">` to `home`, `spaces`, `sansai`, `artists`, `artist`, `shop`, `events`, `exhibition-detail`, `journal`, and `contact`.

### Deferred (Only When Explicitly Authorized)
- `wine/index.php` & `wine/detail.php` (remain HTTP `404` while `wineEnabled = false`)
- `demo/settings.php` (retire or keep `admin`-gated)
- Customer account login modal (`#am` in `layouts/cart.php`)

---

> **Status Summary:** Batches F1, F2, F3, and F4 are complete, and `public/assets/js/main.js` dead prototype services have been removed. Only deferred items (`wine/index.php`, `wine/detail.php`, `demo/settings.php`, `#am` account modal stub in `layouts/cart.php`, and `shop/index.php` modal `Enquire`-only action) remain unchanged until explicitly authorized.

---

## Live Status Refresh (`2026-12-23`)

- Branch `ci4-production` and `origin/ci4-production` are synchronized at HEAD `ba46451`.
- DEV and TEST migrations are applied `10/10`.
- Smoke suite: PASS.
- Permanent newsletter regression: `15/15 PASS`.
- Latest media visibility fix is commit `caae3f6`; it adds published journal-image and CMS-section checks to private media serving.
- P06B remains open at `13 PASS / 1 FAIL`.
- Browser E2E, Owner UAT, hosting verification and production release remain pending.
