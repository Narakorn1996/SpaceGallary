# E2E_INTEGRATION_AUDIT.md — Backend-to-Frontend Integration Audit (Read-Only)

- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Date:** 2026-12-20
- **Scope:** Read-only verification of whether CI4 Back Office MariaDB settings, publishing flags, and relations dynamically drive the CI4 Public Frontend (vs. static HTML or browser `localStorage` / `data.js`).
- **Result Summary:**
  - **Wired & Verified:** `2` partial/complete items (`Artists Directory` & `Artist Profile` core fields, `Spaces` directory listing)
  - **Gap Found:** **`14` integration gaps** across Website Settings, Home, Shop, Events/Exhibitions, Journal, Spaces/Sansai, Contact, Cart Drawer, Checkout, and Wine Mode.

> **Post-Fix Notice (2026-12-20):** The Root Cause Pattern below reflects a historical pre-fix snapshot superseded by Frontend Parity Batches **F1–F4** (`FRONTEND_PARITY_AUDIT.md`), artist linked artworks, and `public/assets/js/main.js` DB-authoritative guards & cleanup (`7,411` → `1,936` lines / `80,299` bytes, `DEAD_REF_HITS=0`, `?v=filemtime` added across all 22 views). Active public frontend views no longer load `data.js` or read `THE_SPACE_CMS_SERVICE` / `THE_SPACE_ORDER_SERVICE` / `THE_SPACE_CATALOG_SERVICE` (only deferred `wine/` pages remain HTTP `404`-gated and admin-gated `demo/settings.php` keeps `THE_SPACE_SETTINGS_SERVICE`).
>
> **Root Cause Pattern (Historical Snapshot):** Most CI4 Public Frontend views were ported from the static HTML5 prototype with `data.js` + `main.js` still reading browser `localStorage` (`THE_SPACE_SITE_SETTINGS_V1`, `THE_SPACE_JOURNAL_V1`, `THE_SPACE_CATALOG_SERVICE`, `THE_SPACE_CMS_SERVICE`, `THE_SPACE_CUSTOMER_SERVICE`). Even where CI4 Frontend controllers already query MariaDB (`Shop.php`, `Events.php`, `Journal.php`), several views either ignore the passed `$db*` variables or let client-side JS overwrite the server-rendered DOM.

---

## 1. Website Settings → Public Frontend (`site_config_v1`)

| # | Dependency | Status | Evidence / Root Cause | Exact CI4 Files to Update |
|---|---|---|---|---|
| 1 | **Wine Mode & Wine Events (`wineEnabled`, `wineEventsEnabled`) → Navbar & Footer** | `[x] Wired & Verified` | `navbar.php` unconditionally renders `'wine' => 'Wine'` (line 2). `footer.php` unconditionally renders `<a href="wine">Wine</a>` (line 8). Neither checks `WebsiteSettingsService::getConfig()['settings']['wineEnabled']`. | `app/Views/frontend/layouts/navbar.php`, `app/Views/frontend/layouts/footer.php`, `app/Controllers/BaseController.php` (inject `$siteSettings` globally) |
| 2 | **Wine Mode → `/wine` & `/wine-detail` Route Gate + Age Gate (`wineAgeGateEnabled`, `wineMinimumAge`)** | `[x] Wired & Verified` | `Frontend/Wine.php` does not load `WebsiteSettingsService` and does not block/404/hide Wine pages when `wineEnabled === false`. `wine/index.php` still relies on static JS/DOM. Age Gate enforcement is only in client-side `main.js` (where `isCi4Runtime` hardcodes `wineEnabled = false`). | `app/Controllers/Frontend/Wine.php`, `app/Views/frontend/wine/index.php`, `app/Views/frontend/wine/detail.php` |
| 3 | **Wine Mode → Homepage Threads, Wine Spaces, Wine Events, Wine Journal** | `[x] Wired & Verified` | `Frontend/Home.php` passes **zero** MariaDB data (`['page' => 'index']`). `home/index.php` has hardcoded title (`Art · Wine · Policy · Way of Life · Health`) and hardcoded copy (`Where art meets wine...`) regardless of `wineEnabled`. | `app/Controllers/Frontend/Home.php`, `app/Views/frontend/home/index.php` |
| 4 | **Social Media Settings (`facebook`, `instagram`, `showInNewsletter`) → Homepage Newsletter Popup** | `[x] Wired & Verified` | `home/index.php` renders an empty `<div id="splashSocialSection" style="display:none;"></div>` (line 88) populated by `main.js` reading `localStorage` (`THE_SPACE_SITE_SETTINGS_V1`) instead of MariaDB `website_settings.socialMedia`. Newsletter submit calls `window.THE_SPACE_CUSTOMER_SERVICE.subscribeNewsletter()` (`localStorage`) instead of a CI4 POST endpoint writing to `newsletter_subscriptions` / `consent_events`. | `app/Controllers/Frontend/Home.php`, `app/Views/frontend/home/index.php`, `app/Controllers/Frontend/Contact.php` (or new `Newsletter` POST endpoint), `public/assets/js/main.js` |
| 5 | **Payment Method Settings (`card`, `paypal`, `stripe`, `bankTransfer`, `bankTransferDetails`) → Cart Drawer & Checkout** | `[x] Wired & Verified` | `layouts/cart.php` (line 34), `artists/index.php`, `artists/detail.php`, `shop/index.php`, `journal/detail.php`, and `shop/checkout.php` (line 119) render empty `<div class="pay-cards"></div>` populated by `main.js` from `localStorage`. `Frontend/Shop.php::checkout()` passes **zero** `$siteSettings` from MariaDB. | `app/Controllers/Frontend/Shop.php`, `app/Views/frontend/layouts/cart.php`, `app/Views/frontend/shop/checkout.php`, `app/Views/frontend/artists/index.php`, `app/Views/frontend/artists/detail.php`, `app/Views/frontend/journal/detail.php`, `public/assets/js/main.js` |

---

## 2. Publishing & Visibility Toggles → Public Frontend

| # | Dependency | Status | Evidence / Root Cause | Exact CI4 Files to Update |
|---|---|---|---|---|
| 6 | **Artists (`is_published`) → Public Directory & Profile** | `[x] Wired & Verified` | `Frontend/Artists.php` queries `ArtistService::getPublishedDirectory()` and `getBySlugOrCode($lookup, true)` (returning HTTP `404` for unpublished/missing artists). `artists/index.php` and `artists/detail.php` render directly from `$dbArtists` / `$dbArtist` without `localStorage` overwrite. | *(Minor enhancement needed — see #7 below for `current_exhibitions`, `awards`, and `show_in_shop` filtering on Shop.)* |
| 7 | **Artists (`show_in_shop`, `current_exhibitions`, `awards`) → Artist Profile & Shop** | `[x] Wired & Verified` | `artists/detail.php` checks `show_in_shop` for the top CTA button (line 35), **but does NOT render** `$dbArtist['current_exhibitions']` or `$dbArtist['awards']` added in Batch B #7! | `app/Views/frontend/artists/detail.php` |
| 8 | **Artworks (`is_published`, `show_in_shop`, `status`, `is_price_tbc`) → Shop & Product Modal** | `[x] Wired & Verified` | `Frontend/Shop.php` queries `$dbArtworks` and `$dbArtists` from MariaDB, **but `app/Views/frontend/shop/index.php` completely ignores both variables**! It hardcodes `Works by Narongchai Pratummat` and calls `initAdaptiveShop()` from `data.js` / `localStorage`. | `app/Views/frontend/shop/index.php`, `app/Views/frontend/layouts/cart.php` (product modal), `app/Controllers/Frontend/Shop.php` |
| 9 | **Exhibitions (`is_published`, `currently_exhibiting`, `space_id`, `exhibition_artworks`) → Events Directory & Exhibition Detail** | `[x] Wired & Verified` | `Frontend/Events.php` queries `$dbExhibitions` (`getPublished()`) and `$dbExhibition` (`getById()`), **but both `events/index.php` and `events/exhibition.php` ignore them**! `events/index.php` runs `filt('eF', events, ...)` from `data.js`; `events/exhibition.php` renders hardcoded `Narongchai Pratummat` / `15 Nov 2026 – 28 Feb 2027` HTML. Also `exhibition()` should return HTTP `404` when unpublished/missing. | `app/Controllers/Frontend/Events.php`, `app/Views/frontend/events/index.php`, `app/Views/frontend/events/exhibition.php` |
| 10 | **Spaces (`is_open`, `display_order`) → Public Spaces Directory** | `[x] Wired & Verified` | `Frontend/Spaces.php` queries `SpaceService::getPublished()` and `ContentSectionService::getPublishedForPage('spaces')`. `spaces/index.php` renders `$dbSpaces` and `$dbSections['spaces_intro']` with `data-db-authoritative="1"`. | *(Verify `public/assets/js/main.js` does not overwrite `data-db-authoritative="1"` nodes.)* |
| 11 | **Spaces (`sansai`) → Sansai Art Space Page** | `[x] Wired & Verified` | `Frontend/Spaces.php::sansai()` queries `$dbSpace` and `$dbSections`, **but `spaces/sansai.php` contains hardcoded prototype HTML + massive inline base64 hero image** instead of rendering `$dbSpace` / `$dbSections`. | `app/Views/frontend/spaces/sansai.php` |
| 12 | **Content Management (M13: `website_content_sections`) → Home Page** | `[x] Wired & Verified` | `Frontend/Home.php` does not load `ContentSectionService::getPublishedForPage('home')` or `SpaceService`, `JournalService`, `ExhibitionService`. `home/index.php` uses hardcoded copy and inline base64 hero/space images. | `app/Controllers/Frontend/Home.php`, `app/Views/frontend/home/index.php` |
| 13 | **Journal (`status`, `pillar`, `is_featured`, `display_order`, SEO/OG meta) → Journal Listing & Detail** | `[x] Wired & Verified` | `Frontend/Journal.php` queries `$dbArticles` and `$dbArticle` from MariaDB, **but `journal/index.php` immediately overwrites `#jList` via JS `renderPublicJournalListing()` reading `localStorage` / `data.js`**! `journal/detail.php` renders basic `$dbArticle` fields, **but ignores** the new Batch B #8 columns (`author_name`, `cover_alt`, `image_credit`, `video_url`, `video_title`, `seo_title`, `og_title`, `meta_description`, `og_description`, `images`), does not return HTTP `404` when unpublished/missing, and still loads `data.js` JS that can overwrite `#journal-detail-root`. | `app/Controllers/Frontend/Journal.php`, `app/Views/frontend/journal/index.php`, `app/Views/frontend/journal/detail.php` |
| 14 | **Contact & Spaces (`contact_phone`, `contact_email`, `line_handle`, `opening_hours`, `address`, Social Links) → Contact Page** | `[x] Wired & Verified` | `Frontend/Contact.php` passes **zero** MariaDB data. `contact/index.php` hardcodes placeholder address, hours, phone, email, LINE (`@thespace`), and `#` social links, and uses JS `handleContactSubmit()` instead of a server-side CSRF-protected POST saving to `enquiries`! | `app/Controllers/Frontend/Contact.php`, `app/Views/frontend/contact/index.php` |

---

## 3. Recommended Remediation Order (Approval Required)

1. **Global Website Settings Injection & Wine Gate (`#1`, `#2`, `#5`)**
   - Expose `$siteSettings` from `WebsiteSettingsService::getConfig()['settings']` via `BaseController` (or shared View cell/helper).
   - Conditionally hide Wine links in `navbar.php` / `footer.php` and fail-close `Frontend/Wine.php` when `wineEnabled === false`.
   - Server-render Payment Method badges and bank transfer state in `cart.php` and `shop/checkout.php` (eliminating `localStorage` read).
2. **Server-Render Shop, Events/Exhibitions & Journal (`#8`, `#9`, `#13`)**
   - Update `shop/index.php` to render `$dbArtworks` / `$dbArtists` (honoring `is_published`, `show_in_shop`, `status`, `is_price_tbc`).
   - Update `events/index.php` & `events/exhibition.php` to render `$dbExhibitions` / `$dbExhibition` (honoring `is_published`, `currently_exhibiting`, `space_id`, `exhibition_artworks`, with HTTP `404` on unpublished).
   - Remove the `localStorage`/`data.js` overwrite in `journal/index.php` and `journal/detail.php`, add HTTP `404` on unpublished, and render all Batch B #8 SEO/OG/author/credit/video fields.
3. **Wire Home, Sansai, Contact & Artist Profile Extras (`#3`, `#4`, `#7`, `#11`, `#12`, `#14`)**
   - Wire `Frontend/Home.php` + `home/index.php` to MariaDB `website_content_sections`, `spaces`, `journal_articles` (filtering Wine when `wineEnabled === false`), `exhibitions`, and `website_settings.socialMedia` for the Newsletter Popup.
   - Replace hardcoded copy/base64 in `spaces/sansai.php` and `contact/index.php` with live MariaDB `$dbSpace` / `$dbSections`.
   - Display `$dbArtist['current_exhibitions']` and `$dbArtist['awards']` on `artists/detail.php`.
   - Add CSRF-protected POST endpoints for Public Newsletter subscription (`newsletter_subscriptions` + `consent_events`) and Contact Inquiry (`enquiries`) — replacing `localStorage` stubs.

---

> **Read-Only Audit Complete.** No application code, views, controllers, models, or database schemas were modified. Awaiting your approval before fixing any of the 14 identified gaps.


---

## Final UAT Sign-Off

- **Date/Time:** `2026-12-20 20:11 +07:00`
- **Live status refresh:** `2026-12-23`
- **Status:** **`14/14` Backend-to-Frontend integrations `[x] Wired & Verified`**
- **Git parity:** `ci4-production` HEAD `ba46451` matches `origin/ci4-production`; ahead/behind `0/0`
- **Permanent newsletter regression:** `15/15 PASS`
- **P06B refresh:** `13 PASS / 1 FAIL`; privilege matrix failure remains open
- **5-Point Incognito E2E Smoke Test (`http://localhost:8080`):** **`5/5 PASS`**
  1. Wine Mode Gate (`/` hides Wine links; `/wine` & `/wine-detail` return `404`): **PASS**
  2. Live Publishing Toggle (`is_published` 1 → 0 → 1 reflected immediately on `/shop`): **PASS**
  3. Public Forms (CSRF + MariaDB persistence in `enquiries`, `newsletter_subscriptions`, `consent_events`, temporary rows cleaned up): **PASS**
  4. Auth & RBAC Protection (`/backend/settings`, `/backend/artists` → `302 /backend/login`): **PASS**
  5. Assets & Server Logs (`4/4` HTTP `200`, `0` broken, `0` new `ERROR`/`CRITICAL` log entries): **PASS**
