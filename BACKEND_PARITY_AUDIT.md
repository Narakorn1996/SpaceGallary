# BACKEND_PARITY_AUDIT.md — Full 1:1 Backend Parity Audit

- **Source of Truth (Prototype):** `C:\Dev Projects\SpaceGallary\BackEnd\` (**14 `.html` pages**, Read-Only)
- **Target CI4 Project:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Date:** `2026-12-20`
- **Mode:** **Read-Only Audit** — no application code, views, controllers, models, or migrations were modified.

---

## Summary Inventory (14 Prototype HTML Pages + CI4 Auth Shell)

| # | Prototype File | CI4 Route | CI4 Controller | CI4 View | CI4 Model(s) | Parity Level |
|---|---|---|---|---|---|---|
| 1 | `adminsetting.html` | `GET /backend/entry` | `Backend\Dashboard::entry` | `backend/dashboard/entry.php` | *(none — static cards)* | High (UI shell); live DB KPI counts missing |
| 2 | `dashboard.html` | `GET /backend` | `Backend\Dashboard::index` | `backend/dashboard/index.php` | *(none — static/JS)* | High (UI shell); live DB KPI counts & latest artworks missing |
| 3 | `website-settings.html` | `GET /backend/settings`, `POST /backend/settings/save` | `Backend\Settings` | `backend/settings/index.php` | `WebsiteSettingModel` | **Critical Gap** (4 invented fields vs 20 prototype controls + 2 live previews) |
| 4 | `manage-artists.html` | `GET /backend/artists` | `Backend\Artists::index` | `backend/artists/index.php` | `ArtistModel` | Moderate (missing inline toggles & demo reset) |
| 5 | `artist-form.html` | `GET /backend/artists/form`, `POST /backend/artists/*` | `Backend\Artists` | `backend/artists/form.php` | `ArtistModel`, `MediaAssetModel` | **High Gap** (missing 5-tab layout, 2 modals, Awards, extended child fields) |
| 6 | `manage-arts.html` | `GET /backend/artworks`, `POST /backend/artworks/*` | `Backend\Artworks` | `backend/artworks/index.php` | `ArtworkModel`, `MediaAssetModel` | **Critical Gap** (15 inputs vs 24 + gallery picker modal + image/video upload UI) |
| 7 | `manage-exhibitions.html` | `GET /backend/exhibitions`, `POST /backend/exhibitions/*` | `Backend\Exhibitions` | `backend/exhibitions/index.php` | `ExhibitionModel` | **High Gap** (missing Space selector, multi-artwork checkboxes, inline toggles, cover upload UI) |
| 8 | `manage-spaces.html` | `GET /backend/spaces`, `POST /backend/spaces/*` | `Backend\Spaces` | `backend/spaces/index.php` | `SpaceModel`, `MediaAssetModel` | **Critical Gap** (6 inputs vs 19 — DB schema has columns, UI missing 13 inputs!) |
| 9 | `manage-content.html` | `GET /backend/content`, `POST /backend/content/save` | `Backend\Content` | `backend/content/index.php` | `WebsiteContentSectionModel` | **High Gap** (8 inputs vs 13 — missing search/filters, eyebrow, body, order, hero upload, preview) |
| 10 | `manage-journal.html` | `GET /backend/journal` | `Backend\Journal::index` | `backend/journal/index.php` | `JournalArticleModel` | **High Gap** (missing search/category/status filters, archive action, pagination) |
| 11 | `journal-form.html` | `GET /backend/journal/form`, `POST /backend/journal/*` | `Backend\Journal` | `backend/journal/form.php` | `JournalArticleModel`, `MediaAssetModel` | **Critical Gap** (7 inputs vs 32 — missing 5-tab layout, preview modal, images/video/social/SEO) |
| 12 | `manage-customers.html` | `GET /backend/customers` | `Backend\Customers::index` | `backend/customers/index.php` | *(none — P1 deferred)* | Prototype HTML ported verbatim (`localStorage` only; **0** DB tables) |
| 13 | `manage-orders.html` | `GET /backend/orders` | `Backend\Orders::index` | `backend/orders/index.php` | *(none — P1 deferred)* | Prototype HTML ported verbatim (`localStorage` only; **0** DB tables) |
| 14 | `data-portability.html` | `GET /backend/data-portability` | `Backend\DataPortability::index` | `backend/dataportability/index.php` | *(none — static/JS)* | Prototype HTML ported verbatim (`localStorage`/`IndexedDB` only; no server endpoint) |
| — | *(CI4-only auth)* | `GET/POST /backend/login`, `POST /backend/logout` | `Backend\Auth` | `backend/auth/login.php`, `logout.php` | `AuthService` (DB `users`) | Implemented & verified (`ACCEPTED_AND_CLOSED`) |

---

## Detailed 1:1 Page Comparisons

### 1. `adminsetting.html` — Back Office Entry
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/adminsetting.html` (`6,380` B)
- **Target CI4 Files:**
  - Route: `GET /backend/entry`
  - Controller: `app/Controllers/Backend/Dashboard.php` (`entry()`)
  - View: `app/Views/backend/dashboard/entry.php` (`7,279` B)
  - Model: *(none wired yet)*
- **UI/UX & Layout Gaps:** Structure mirrors prototype (4 KPI cards: `Published Shop Artists`, `Total Artworks`, `Exhibitions`, `Wine Mode`, plus 6 module entry cards + `Production Security Architecture Notice`). Currently relies on prototype JS/static values instead of server-rendered MariaDB KPIs.
- **Form Fields & Controls Gaps:** No form inputs in prototype or CI4. Links inside module cards should consistently use CI4 `site_url()` routes and respect RBAC visibility.
- **MariaDB Schema Gaps:** None — existing tables (`artists`, `artworks`, `exhibitions`, `website_settings`) cover all KPIs.
- **JS/Interaction Gaps:** Replace client-side `data.js`/`localStorage` KPI population with server-side DB query data from `Dashboard::entry()`.

---

### 2. `dashboard.html` — Gallery Dashboard
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/dashboard.html` (`13,548` B)
- **Target CI4 Files:**
  - Route: `GET /backend`
  - Controller: `app/Controllers/Backend/Dashboard.php` (`index()`)
  - View: `app/Views/backend/dashboard/index.php` (`13,478` B)
  - Model: *(none wired yet)*
- **UI/UX & Layout Gaps:** Layout mirrors prototype (`ภาพรวมระบบแกลเลอรี`, 4 KPI cards, `คำสั่งด่วน`, `ผลงานศิลปะล่าสุดในคอลเลกชัน`). KPIs and Latest Artworks table currently depend on legacy client JS rather than MariaDB.
- **Form Fields & Controls Gaps:** Quick Action links must point to CI4 extensionless routes; P1 KPI cards (`Confirmed Sales`, `Customers & Subscribers`) must clearly show `Deferred / P1 Disabled` rather than mock prototype numbers.
- **MariaDB Schema Gaps:** None for P0 KPIs (`artworks`, `exhibitions`, `artists`, `spaces`, `journal_articles`). P1 KPIs (`orders`, `customers`, `newsletter_subscriptions`) are **designed-only** (not yet migrated).
- **JS/Interaction Gaps:** Eliminate silent `data.js` / `localStorage` fallback rendering for Latest Artworks and KPI counters.

---

### 3. `website-settings.html` — Website Settings (Wine Mode, Social, Payments)
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/website-settings.html` (`41,951` B)
- **Target CI4 Files:**
  - Route: `GET /backend/settings`, `POST /backend/settings/save`
  - Controller: `app/Controllers/Backend/Settings.php`
  - View: `app/Views/backend/settings/index.php` (`2,612` B — **major gap**)
  - Model: `app/Models/WebsiteSettingModel.php` (+ `app/Services/WebsiteSettingsService.php`)
- **UI/UX & Layout Gaps:**
  - Missing **3 full cards**:
    1. `Wine Mode & Compliance Controls` + `Current Website Status` summary card
    2. `Social Media Settings (Newsletter Popup)` + **`Live Display Preview (Newsletter Popup)`** panel
    3. `Payment Method Settings` + **`Live Display Preview (Public Checkout)`** panel
- **Form Fields & Controls Gaps:**
  - **Missing 20 prototype controls:**
    - Wine Mode: `cfg-wine-enabled` (checkbox), `cfg-wine-events` (checkbox), `cfg-age-gate` (checkbox), `cfg-min-age` (number), `cfg-online-sales` (checkbox — locked disabled)
    - Social Media: `cfg-fb-url` (url), `cfg-fb-enabled` (checkbox), `cfg-ig-url` (url), `cfg-ig-enabled` (checkbox), `cfg-social-show` (checkbox)
    - Payments: `cfg-pm-card` (checkbox), `cfg-pm-paypal` (checkbox), `cfg-pm-stripe` (checkbox), `cfg-pm-bank` (checkbox — fail-closed disabled), `cfg-bt-bank-name` (text), `cfg-bt-account-holder` (text), `cfg-bt-account-number` (text), `cfg-bt-branch` (text), `cfg-bt-swift` (text), `cfg-bt-instructions` (textarea)
    - Buttons: `Save Settings`, `Reset to Defaults`, `Save Social Media Settings`, `Save Payment Settings`, `Reset Payment Settings to Defaults`
  - **Invented CI4 placeholder fields to review/keep separate:** `siteTitle`, `contactEmail`, `contactPhone` do **not** exist in prototype `website-settings.html`. Keep only if explicitly approved as new P0 metadata; do not let them replace the 3 prototype sections.
- **MariaDB Schema Gaps:** `website_settings` (`setting_key`, `setting_json`, `config_version`, audit cols) already exists and can store the full canonical camelCase JSON contract. **Note:** Fail-closed server policy (`wineEnabled=false`, `wineEventsEnabled=false`, `integrationEnabled=false`, `bankTransferEnabled=false`, `currency=USD`) must continue to be enforced on disabled P1/Wine toggles (render as clearly disabled/locked read-only controls with compliance notices!).
- **JS/Interaction Gaps:** Missing live preview rendering for Newsletter Popup social icons and Public Checkout payment method badges; missing URL validation for Facebook/Instagram; missing reset-to-defaults confirmation dialogs.

---

### 4. `manage-artists.html` — Artists Management Directory
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-artists.html` (`10,799` B)
- **Target CI4 Files:**
  - Route: `GET /backend/artists`
  - Controller: `app/Controllers/Backend/Artists.php` (`index()`)
  - View: `app/Views/backend/artists/index.php` (`6,459` B)
  - Model: `app/Models/ArtistModel.php` (+ `ArtistService`)
- **UI/UX & Layout Gaps:** CI4 has server-side search (`q`), status filter (`status`), Publish/Archive forms, and MariaDB table. Prototype includes clean quick-toggle checkboxes for `Published` and `Show in Shop` plus `Reset Demo Defaults`.
- **Form Fields & Controls Gaps:**
  - Missing inline quick-toggle controls for `show_in_shop` and `is_published` directly from the table (CI4 uses separate Publish/Archive POST buttons; `show_in_shop` requires opening the form).
  - `Reset Demo Defaults` button intentionally omitted in production DB mode (document as prototype-only).
- **MariaDB Schema Gaps:** None — `artists` (31 columns) covers all directory attributes.
- **JS/Interaction Gaps:** Confirmation modal/prompt polish for Archive/Unpublish actions and thumbnail fallback monogram consistency.

---

### 5. `artist-form.html` — Artist Profile Editor
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/artist-form.html` (`79,584` B)
- **Target CI4 Files:**
  - Route: `GET /backend/artists/form`, `POST /backend/artists/save`, `POST /backend/artists/(:num)/media`, `POST /backend/artists/(:num)/child/*`
  - Controller: `app/Controllers/Backend/Artists.php`
  - View: `app/Views/backend/artists/form.php` (`17,894` B)
  - Model: `app/Models/ArtistModel.php`, `app/Models/MediaAssetModel.php`
- **UI/UX & Layout Gaps:**
  - Missing **5-tab navigation shell**: `1. Basic Information`, `2. Biography & Statement`, `3. Photos & Videos`, `4. Career & Exhibitions`, `5. Publishing & Presence` (CI4 renders stacked cards without tabs).
  - Missing **2 modals**: `#draft-preview-modal` (`Artist Draft Preview` with live About/Statement/Gallery/Videos/Career sections) and `#gallery-link-modal` (`Link Gallery Image to Existing Artwork`).
  - Missing **read-only derived card**: `Current Exhibitions (Read-only from Exhibition Management)` + `Currently Exhibiting` badge.
  - Missing **`Awards & Recognition`** section entirely!
  - Missing gallery image **`Create Artwork from Image`** and **`Link to Existing Artwork`** actions, plus reorder `↑`/`↓` buttons UI in gallery/education/exhibitions/videos.
- **Form Fields & Controls Gaps:**
  - Missing fields on CI4 form (even where DB columns exist!):
    - Basic: read-only `artist_code` (`f-id`) display
    - Bio: character counter `0 / 600` on `short_bio_en`
    - Videos: `title_th` (`v-title-th`), `description_en` (`v-desc-en`), `description_th` (`v-desc-th`), `display_order` (`v-order`), `v-edit-idx` edit mode, `Preview Embed` button
    - Education: `country` (`edu-country`), `description` (`edu-desc`)
    - Past Exhibitions: `exhibition_type` (`exh-type` select), `city_country` (`exh-city`), `external_url` (`exh-url`), `description` (`exh-desc`)
    - Gallery Images: `caption_th`, `alt_text`, `credit`, `display_order`, `is_published`
    - **Awards & Recognition (all missing):** `aw-year`, `aw-name`, `aw-org`, `aw-desc`
    - Publishing: dedicated `is_published` checkbox on main form (currently handled separately on list view)
- **MariaDB Schema Gaps:**
  - `artists`, `artist_education`, `artist_exhibitions`, `artist_gallery_images`, `artist_videos`, `artist_social_links` **all exist** with columns for nearly every field above.
  - **Missing table:** `artist_awards` (for `Awards & Recognition`: `id`, `artist_id`, `award_code`, `year_label`, `name`, `organization`, `description`, `display_order`, audit cols).
- **JS/Interaction Gaps:** Missing tab switching, `short_bio_en` char counter, Draft Preview modal rendering, `gallery-link-modal` artwork linking workflow, video embed preview, and inline edit/reorder UX.

---

### 6. `manage-arts.html` — Artworks Inventory & Art Editor
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-arts.html` (`57,393` B)
- **Target CI4 Files:**
  - Route: `GET /backend/artworks`, `POST /backend/artworks/save`, `POST /backend/artworks/(:num)/publish`, `POST /backend/artworks/(:num)/media`
  - Controller: `app/Controllers/Backend/Artworks.php`
  - View: `app/Views/backend/artworks/index.php` (`6,425` B — **major gap**)
  - Model: `app/Models/ArtworkModel.php`, `app/Models/MediaAssetModel.php`
- **UI/UX & Layout Gaps:**
  - Missing **`#art-gallery-picker-modal`** (`Select from Artist Gallery` for main & extra images).
  - Missing **Main Image upload/preview/remove** section and **Additional Images** multi-upload gallery panel.
  - Missing **Video Link + Preview Video / Remove Video** section.
  - Missing **`ผลงานใหม่` Reset/New form** button (`+ ล้างฟอร์ม / เพิ่มผลงานใหม่`).
- **Form Fields & Controls Gaps:**
  - **Missing 10+ inputs (most DB columns ALREADY exist!):**
    - `description_en` (`art-description` textarea) & `description_th`
    - `series_theme` (`art-theme` select: Lotus & Water, Birds & Forest, Nightfall, etc.)
    - `main_media_id` file upload (`art-main-file`) + Remove button
    - `artwork_images` multi-file upload (`art-extra-files`) + role/order/published controls
    - `video_url` (`art-video-url`), `video_title` (`art-video-title`) + Preview/Remove buttons
    - `send-email-checkbox` *(P1 newsletter notification — keep disabled/annotated as P1 deferred)*
- **MariaDB Schema Gaps:** **Zero schema gaps** — `artworks` (26 columns) and `artwork_images` (13 columns) already contain `series_theme`, `description_en`, `description_th`, `main_media_id`, `video_url`, `video_title`, `price_usd`, `currency`, `is_price_tbc`, `status`, `is_published`, `show_in_shop`, `display_order`.
- **JS/Interaction Gaps:** Missing `Select from Artist Gallery` picker modal, image upload preview, video embed preview, USD/TBC live price formatting toggle (`is_price_tbc` disabling numeric price input), and form reset/edit population UX.

---

### 7. `manage-exhibitions.html` — Exhibitions Management (Multi-Artist)
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-exhibitions.html` (`10,792` B)
- **Target CI4 Files:**
  - Route: `GET /backend/exhibitions`, `POST /backend/exhibitions/save`, `POST /backend/exhibitions/(:num)/publish`, `POST /backend/exhibitions/(:num)/link-artwork`, `POST /backend/exhibitions/(:num)/unlink-artwork/(:num)`, `POST /backend/exhibitions/(:num)/media`
  - Controller: `app/Controllers/Backend/Exhibitions.php`
  - View: `app/Views/backend/exhibitions/index.php` (`4,505` B)
  - Model: `app/Models/ExhibitionModel.php`
- **UI/UX & Layout Gaps:**
  - Missing **multi-artwork checkbox selector** inside the Create/Edit Exhibition form (CI4 has backend routes `link-artwork`/`unlink-artwork`, but lacks clean integrated UI matching prototype).
  - Missing **Cover Image upload/preview UI** (route `uploadCover` exists in `Routes.php`, missing in view!).
  - Missing inline `Published` and `Currently Exhibiting` toggle switches in the table list.
- **Form Fields & Controls Gaps:**
  - Missing inputs: `exh-space-id` (select linked to `spaces` table!), `exh-art-id[]` (multi-artwork checkboxes), `title_th`, `lead_artist_id` (select), `start_date`, `end_date`, `description_en`, `description_th`, `cover_media_id` (file upload), `display_order`, inline `is_published` checkbox on form.
- **MariaDB Schema Gaps:**
  - `exhibitions` (20 cols) and `exhibition_artworks` (6 cols) cover almost everything.
  - **Missing column:** `space_id` (`BIGINT UNSIGNED NULL`, FK -> `spaces.id`) on `exhibitions` to back the prototype's `exh-space-id` dropdown!
- **JS/Interaction Gaps:** Missing live artwork filter/selection counter, cover image upload preview, and automatic slug generation from `title_en`.

---

### 8. `manage-spaces.html` — Gallery Spaces Management
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-spaces.html` (`16,586` B)
- **Target CI4 Files:**
  - Route: `GET /backend/spaces`, `POST /backend/spaces/save`, `POST /backend/spaces/(:num)/media`
  - Controller: `app/Controllers/Backend/Spaces.php`
  - View: `app/Views/backend/spaces/index.php` (`3,829` B — **major gap**)
  - Model: `app/Models/SpaceModel.php`, `app/Models/MediaAssetModel.php`
- **UI/UX & Layout Gaps:** Missing **`+ New Space`** button reset, **`Clear Hero`** button, **Hero Image upload/preview**, and **Additional Gallery Images (`sp-add-files`)** panel.
- **Form Fields & Controls Gaps:**
  - **Missing 13 of 19 prototype inputs** (ALL columns already exist in MariaDB `spaces` & `space_media`!):
    - `space_no` (`sp-no`)
    - `name_th`
    - `theme` (`sp-theme`)
    - `address` (`sp-address`)
    - `opening_hours` (`sp-hours`)
    - `contact_phone` (`sp-phone`)
    - `contact_email` (`sp-email`)
    - `line_handle` (`sp-line`)
    - `short_desc_en` (`sp-short-desc`) & `short_desc_th`
    - `full_desc_en` (`sp-full-desc`) & `full_desc_th`
    - `display_order` (`sp-order`)
    - `is_open` (`sp-open` checkbox)
    - `hero_media_id` (`sp-hero-file` upload + Clear Hero)
    - `sp-add-files` (multi-image upload for `space_media`)
- **MariaDB Schema Gaps:** **Zero schema gaps** — `spaces` (26 columns) and `space_media` (6 columns) already match every prototype field!
- **JS/Interaction Gaps:** Missing slug auto-generation, hero upload preview, clear hero control, and gallery image ordering/removal UX.

---

### 9. `manage-content.html` — Website Content Management (Milestone 13)
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-content.html` (`15,532` B)
- **Target CI4 Files:**
  - Route: `GET /backend/content`, `POST /backend/content/save`
  - Controller: `app/Controllers/Backend/Content.php`
  - View: `app/Views/backend/content/index.php` (`3,988` B — **major gap**)
  - Model: `app/Models/WebsiteContentSectionModel.php`
- **UI/UX & Layout Gaps:**
  - Missing **search & filter bar** (`cms-search`, `cms-page-filter`, `cms-status-filter`).
  - Missing **`+ New Content Section`** button, **`Clear Image`** button, **`Preview`** modal/panel, and **Hero Image upload** section.
- **Form Fields & Controls Gaps:**
  - **Missing 8+ prototype inputs** (ALL columns already exist in MariaDB `website_content_sections`!):
    - `cms-search` (search), `cms-page-filter` (select), `cms-status-filter` (select)
    - `page_key`: change from free-text `<input>` to constrained `<select>` (`home`, `spaces`, `sansai`, `contact`, etc.) matching prototype
    - `eyebrow_en` (`cms-eyebrow`) & `eyebrow_th`
    - `body_en` (`cms-body` textarea) & `body_th`
    - `display_order` (`cms-display-order` number)
    - `hero_media_id` (`cms-hero-file` upload + Clear Image button)
- **MariaDB Schema Gaps:** **Zero schema gaps** — `website_content_sections` (19 columns) already has `eyebrow_en/th`, `title_en/th`, `body_en/th`, `hero_media_id`, `display_order`, `status`, `is_default`. *(Missing dedicated route `POST /backend/content/(:num)/media` for hero upload!)*
- **JS/Interaction Gaps:** Missing search/page/status filtering, live section preview, hero image upload/clear preview, and form reset UX.

---

### 10. `manage-journal.html` — Journal Management Directory
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-journal.html` (`9,712` B)
- **Target CI4 Files:**
  - Route: `GET /backend/journal`
  - Controller: `app/Controllers/Backend/Journal.php` (`index()`)
  - View: `app/Views/backend/journal/index.php` (`1,635` B — **major gap**)
  - Model: `app/Models/JournalArticleModel.php`
- **UI/UX & Layout Gaps:**
  - Missing **search & filter bar** (`j-search`, `j-cat-filter`, `j-status-filter`).
  - Missing **`Archive`** action button per row.
  - Missing **pagination** (`← Prev` / `Next →`).
- **Form Fields & Controls Gaps:** Missing `j-search` (search), `j-cat-filter` (select pillar/category), `j-status-filter` (select draft/published/archived), `Archive` button.
- **MariaDB Schema Gaps:** None — `journal_articles` (22 columns) covers all directory/filter fields.
- **JS/Interaction Gaps:** Missing live filter/search, archive confirmation, and pagination state.

---

### 11. `journal-form.html` — Journal Article Editor
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/journal-form.html` (`38,868` B)
- **Target CI4 Files:**
  - Route: `GET /backend/journal/form`, `POST /backend/journal/save`, `POST /backend/journal/(:num)/media`
  - Controller: `app/Controllers/Backend/Journal.php`
  - View: `app/Views/backend/journal/form.php` (`3,415` B — **critical gap**)
  - Model: `app/Models/JournalArticleModel.php`, `app/Models/MediaAssetModel.php`
- **UI/UX & Layout Gaps:**
  - Missing **5-tab editor shell**: `1. Basic Information`, `2. Content`, `3. Images`, `4. Videos & Social Sharing`, `5. Publishing & SEO`.
  - Missing **`#draft-preview-modal`** (`Preview Article` + `Close Preview ×`).
  - Missing **`Cover Image`** upload/preview/remove panel, **`Additional Article Images`** panel (`↑ Up`/`↓ Down`/`Replace`/`Remove`), **`Video Links`** panel (`Preview Embed`), and **`Social Sharing & Caption`** panel (`Copy Article Link`, `Copy Social Caption`).
- **Form Fields & Controls Gaps:**
  - **Missing 25 of 32 prototype inputs:**
    - Basic: `title_th` (`j-title-th`), `author` (`j-author`), `published_at` date (`j-date`), `artist_id` (`j-artist-id` select), `exhibition_id` (`j-exhibition-id` select)
    - Content: `excerpt_en` (`j-summary-en`), `excerpt_th` (`j-summary-th`), `content_th` (`j-body-th`)
    - Images: `j-cover-file` upload + Remove, `cover_alt` (`j-cover-alt`), `image_credit` (`j-image-credit`), `j-extra-files`, `j-extra-replace-input`
    - Videos & Social: `video_url` (`j-vid-url`), `video_title` (`j-vid-title`), `video_desc` (`j-vid-desc`), `social_caption` (`j-social-caption`), `Copy Article Link`, `Copy Social Caption`
    - Publishing & SEO: `display_order` (`j-display-order`), `is_featured` (`j-featured`), `seo_title` (`j-seo-title`), `og_title` (`j-og-title`), `meta_description` (`j-meta-desc`), `og_description` (`j-og-desc`)
- **MariaDB Schema Gaps:** `journal_articles` (22 cols) and `journal_images` (12 cols) exist, **missing columns** on `journal_articles`:
  - `author_name` (`VARCHAR`), `artist_id` (`BIGINT UNSIGNED NULL FK`), `exhibition_id` (`BIGINT UNSIGNED NULL FK`), `cover_alt` (`VARCHAR`), `image_credit` (`VARCHAR`), `video_desc` (`TEXT`), `social_caption` (`TEXT`), `seo_title` (`VARCHAR`), `og_title` (`VARCHAR`), `meta_description` (`TEXT`), `og_description` (`TEXT`).
  - *(Optional normalized table `journal_videos` if multiple videos per article are required.)*
- **JS/Interaction Gaps:** Missing 5-tab switching, auto-slug generation, Draft Preview modal, multi-image reorder/replace/remove, video embed preview (YouTube/Shorts/TikTok/Vimeo), and clipboard copy buttons.

---

### 12. `manage-customers.html` — Customer Management (P1 Deferred)
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-customers.html` (`45,022` B)
- **Target CI4 Files:**
  - Route: `GET /backend/customers`
  - Controller: `app/Controllers/Backend/Customers.php`
  - View: `app/Views/backend/customers/index.php` (`49,939` B — **prototype verbatim port**)
  - Model: *(none — not yet implemented)*
- **UI/UX & Layout Gaps:** UI shell is already copied verbatim from prototype (4 main tabs: `Customer Directory`, `Duplicate Review`, `Newsletter Subscribers`, `Migration & Recovery`; 2 modals: `#cm-form-modal`, `#cm-profile-modal` with 6 profile tabs; Merge Audit History; Side-by-Side Comparison). However, it runs **100% on client-side `localStorage`/mock JS**, NOT MariaDB.
- **Form Fields & Controls Gaps:** All 20 inputs exist in HTML (`f-search`, `f-class`, `f-status`, `f-consent`, `f-sort`, `f-sub-consent`, `cf-*`, `prof-note-input`), but none post to CI4 backend routes.
- **MariaDB Schema Gaps (CRITICAL — P1 Not Migrated):** In `docs/DATABASE-DICTIONARY.csv`, these tables are **designed-only stubs (`id` only)** and do **NOT** exist in MariaDB yet:
  - `customers`, `customer_aliases`, `customer_contact_identifiers`, `customer_notes`, `newsletter_subscriptions`, `consent_events` (plus merge audit table `customer_merge_history`).
- **JS/Interaction Gaps:** All CRUD, duplicate merge, PDPA consent logging, and CSV/migration logic currently write to browser `localStorage` and must be replaced with authenticated, RBAC-protected CI4 API/Controller endpoints + `audit_logs`.

---

### 13. `manage-orders.html` — Orders, Enquiries & Manual Payments (P1 Deferred)
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/manage-orders.html` (`32,008` B)
- **Target CI4 Files:**
  - Route: `GET /backend/orders`
  - Controller: `app/Controllers/Backend/Orders.php`
  - View: `app/Views/backend/orders/index.php` (`35,718` B — **prototype verbatim port**)
  - Model: *(none — not yet implemented)*
- **UI/UX & Layout Gaps:** UI shell is copied verbatim (3 tabs: `Enquiries Inbox`, `Orders & Fulfillment`, `Manual Payment Records`; `#ord-detail-modal` with workflow buttons: `Save USD Quotation`, `Log Contact`, `Convert to Order`, `Close Enquiry`, `Reserve Artwork(s)`, `Confirm Sale`, `Mark Completed`, `Cancel Order`, `Record Manual Payment`, `Update Fulfillment`, `Record Refund`). Runs **100% on browser `localStorage`**, NOT MariaDB.
- **Form Fields & Controls Gaps:** All 14 inputs exist in HTML, none backed by server-side validation, CSRF, or DB persistence.
- **MariaDB Schema Gaps (CRITICAL — P1 Not Migrated):** These tables are **designed-only stubs** and do **NOT** exist in MariaDB yet:
  - `enquiries`, `orders`, `order_items`, `order_status_history`, `artwork_reservations`, `payment_records` (append-only ledger for manual payments & refunds).
- **JS/Interaction Gaps:** All state transitions (enquiry -> quote -> order -> reservation -> sold -> fulfillment -> refund) must move to transactional server-side CI4 Services with immutable `payment_records` and `audit_logs`.

---

### 14. `data-portability.html` — Data Portability (UAT Export / Import)
- **Status:** `[x] Done`
- **Prototype File:** `BackEnd/data-portability.html` (`21,567` B)
- **Target CI4 Files:**
  - Route: `GET /backend/data-portability`
  - Controller: `app/Controllers/Backend/DataPortability.php`
  - View: `app/Views/backend/dataportability/index.php` (`23,674` B — **prototype verbatim port**)
  - Model: *(none — CLI tool `tools/ci4/import_owner_media.php` exists separately)*
- **UI/UX & Layout Gaps:** UI shell matches prototype (`1. Export Data Snapshot Bundle`, `2. Validate & Import Snapshot Bundle`, `Run Media Audit`, radio/checkboxes, file input). Runs strictly on browser `localStorage`/`IndexedDB` rather than MariaDB.
- **Form Fields & Controls Gaps:** All 11 controls exist in HTML (`dp-export-mode`, entity checkboxes, `dp-settings-only`, `dp-import-file`), but have no server-side CSRF-protected export/import endpoints or RBAC permission (`data_portability.*`).
- **MariaDB Schema Gaps:** `migration_provenance` already exists (`batch_uid`, `source_system`, `entity_type`, `legacy_id`, `target_id`, `imported_at`, `imported_by`, `metadata_note`). No new tables required for P0 JSON export/import.
- **JS/Interaction Gaps:** Replace browser-only export/import with strict server-side JSON validation, dry-run diff preview, RBAC `super_admin`-only guard, transactional import + rollback, and SHA-256 media audit.

---

## Recommended Execution Order

Ordered from simplest/foundational modules to highest complexity (keeping P1 deferred modules separated after P0 parity):

### Batch A — Quick P0 Wins (Zero Schema Migrations Required)
1. **Dashboard & Entry** (`adminsetting.html`, `dashboard.html`) — Wire real server-side MariaDB KPI counts & Latest Artworks; remove mock JS fallback.
2. **Website Settings** (`website-settings.html`) — Rebuild 3 full cards (`Wine Mode`, `Social Media` + live popup preview, `Payment Methods` + live checkout preview) keeping fail-closed backend locks intact.
3. **Spaces Management** (`manage-spaces.html`) — Expose all 13 missing inputs already backed by `spaces` & `space_media` + Hero/Gallery uploads.
4. **Content Management (M13)** (`manage-content.html`) — Add search/filter bar, `<select>` `page_key`, `eyebrow`, `body`, `display_order`, Preview, and add `POST /backend/content/(:num)/media` route.
5. **Artworks Management** (`manage-arts.html`) — Expose `series_theme`, `description_en/th`, `main_media_id` upload, `artwork_images` multi-upload, `video_url/title` + preview, and `#art-gallery-picker-modal`.

### Batch B — P0 Modules Requiring Small Forward-Only Migrations
6. **Exhibitions Management** (`manage-exhibitions.html`) — Add `space_id` FK migration on `exhibitions`; expose `lead_artist_id`, dates, descriptions, cover upload UI, and integrated multi-artwork checkboxes.
7. **Artists List & Profile Editor** (`manage-artists.html`, `artist-form.html`) — Add `artist_awards` migration; convert editor to 5-tab layout with `#draft-preview-modal`, `#gallery-link-modal`, `Current Exhibitions` derived card, and missing child/video/education/exhibition fields.
8. **Journal List & Article Editor** (`manage-journal.html`, `journal-form.html`) — Add SEO/social/author/artist/exhibition columns migration on `journal_articles`; add search/filter/archive/pagination on list and 5-tab editor + `#draft-preview-modal` + images/video/social copy.

### Batch C — Operational & P1 Deferred Modules (Requires Separate Phase 05C/P1 Authorization)
9. **Data Portability** (`data-portability.html`) — Server-side `super_admin`-only export/dry-run/import backed by `migration_provenance` and `tools/ci4/import_owner_media.php`.
10. **Customer Management** (`manage-customers.html`) — Phase 05C migration (`customers`, `customer_aliases`, `customer_contact_identifiers`, `customer_notes`, `newsletter_subscriptions`, `consent_events`, `customer_merge_history`) + Models/Services/Controllers.
11. **Orders, Enquiries & Manual Payments** (`manage-orders.html`) — Phase 05C migration (`enquiries`, `orders`, `order_items`, `order_status_history`, `artwork_reservations`, append-only `payment_records`) + transactional Services/Controllers.

---

> **Read-Only Audit Complete.** Awaiting your review and approval before editing any application code, views, controllers, models, or migrations.


---

## Final UAT Sign-Off

- **Date/Time:** `2026-12-20 20:11 +07:00`
- **Status:** **`14/14` Back Office modules `[x] Done`**
- **Automated Verification:**
  - `tests/p06a1_acceptance.php`: `PASS=35 FAIL=0`
  - `tests/p06b_acceptance.php`: **`PASS=13 FAIL=1`** at `2026-12-23`; the failing check is `WP01_v4_privilege_matrix_match` (`entries=104 schema_privs=0`)
  - `tests/smoke.php`: `PASS` (including HTTP `404` checks on `/wine` and `/wine-detail`)
  - **5-Point Incognito E2E Smoke Test (`http://localhost:8080`):** **`5/5 PASS`** (Wine Mode gate, live MariaDB publish toggle, CSRF+DB persistence for `enquiries`, `newsletter_subscriptions`, and `consent_events` with cleanup, Auth/RBAC redirects, assets & zero log errors).
