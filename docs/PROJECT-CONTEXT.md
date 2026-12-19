# PROJECT-CONTEXT.md — System Context & AI Onboarding

## CI4 foundation — 2026-12-17

Controllers are grouped under `app/Controllers/Frontend/` and `app/Controllers/Backend/`. Views use the corresponding lowercase directories. The root now contains CodeIgniter 4.7.7. Use [CI4 setup](CI4-SETUP.md) for current routing, directly maintained views and public assets and authentication. The original prototype inventory and verification notes below describe the earlier static environment. Persistence still uses browser storage.

> **Scope & Verification Note**: All facts in this document are derived from read-only inspection of files inside `C:\Dev Projects\SpaceGallary`. Runtime execution, database connectivity, and Shopify API transactions are **Not Verified**.

---

## 1. Project Identity

- **Project ID**: `THE-SPACE-GALLERY`
- **Project Name**: `The Space`
- **Workspace Root**: `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Brand Tagline**: `A CULTURAL NETWORK · CHIANG MAI` (`Art · Wine · Policy · Way of Life · Health`)
- **Primary Venue**: Space No. 01: San Sai Art Space, Chiang Mai, Thailand
- **Featured Artist (Observed in Source)**: Narongchai Pratummat (นรงค์ชัย ประทุมมาตย์)

---

## 2. Business Objectives & Functional Scope

Based on `FrontEnd/`, `BackEnd/`, and `All Document/` inventory:

1. **Cultural Showcase & Editorial Platform**: Present the five pillars (*Art, Wine, Public Policy, Way of Life, Health*), venue spaces (`spaces.html`, `sansai.html`), exhibitions (`exhibition-detail.html`), events (`events.html`), and editorial journal (`journal.html`).
2. **Art & Wine E-Commerce**: Display curated artworks and wine cellar portfolio (`shop.html`, `wine.html`, `wine-detail.html`) with client-side cart persistence (`localStorage` key `the_space_cart`) and checkout (`checkout.html`).
3. **Visitor & Collector Engagement**: Support visit/event booking (`book-visit.html`, `book-event.html`), artwork enquiries (`enquiry.html`), interest registration (`register-interest.html`), newsletter subscription (`localStorage` key `the_space_subscribers`), and contact forms (`contact.html`).
4. **PDPA & Legal Compliance**: Publish Thailand PDPA privacy notice (`privacy-pdpa.html`), terms of sale (`terms-of-sale.html`), and shipping/returns policy (`shipping-returns.html`).
5. **Admin Management**: Provide internal admin views (`BackEnd/dashboard.html`, `BackEnd/manage-arts.html`, `BackEnd/manage-customers.html`) and a PHP endpoint (`BackEnd/api/save_customer.php`) for customer lead/order capture.

---

## 3. Application Architecture

The application follows a **two-folder static multi-page + lightweight PHP API** architecture:

```text
[Browser: FrontEnd/*.html + main.js + data.js]
   │
   ├── Client State: localStorage ('the_space_cart', 'the_space_subscribers')
   ├── Navigation: Multi-page HTML routes + query params (?id=, ?post=, ?event=)
   ├── Planned Checkout (shopify-checkout.js, currently unlinked in *.html):
   │      ├── POST ../BackEnd/api/save_customer.php (JSON) ──► [MySQL: customers]
   │      └── ShopifyBuy SDK (Storefront API) ──► Redirect to Shopify Checkout webUrl
   │
[Browser: BackEnd/*.html + admin-main.js]
   ├── Reads ../FrontEnd/assets/js/data.js (in manage-arts.html)
   └── Reads localStorage ('the_space_subscribers' in manage-customers.html)
```

---

## 4. Technology Stack

| Layer | Technology Observed | Evidence |
| :--- | :--- | :--- |
| **Markup & Styling** | HTML5, CSS3 (Custom CSS variables) | `FrontEnd/*.html`, `FrontEnd/assets/css/style.css`, `BackEnd/assets/css/admin-style.css` |
| **Client Scripting** | Vanilla JavaScript (ES6+) | `FrontEnd/assets/js/main.js`, `data.js`, `shopify-checkout.js`, `BackEnd/assets/js/admin-main.js` |
| **Fonts** | Google Fonts (`Inter`, `Cormorant Garamond`, `IBM Plex Sans Thai`) | `<link>` tags in `FrontEnd/*.html` and `BackEnd/*.html` |
| **E-Commerce SDK** | Shopify Buy SDK v2 (`ShopifyBuy.buildClient`) | `FrontEnd/assets/js/shopify-checkout.js` (unlinked in HTML) |
| **Backend API** | PHP (PDO MySQL) | `BackEnd/api/save_customer.php` (comment references PHP 8.5 in `shopify-checkout.js`) |
| **Database** | MySQL (`utf8mb4`) | `BackEnd/api/save_customer.php` |
| **Build / Package Tools** | None | No `package.json`, `composer.json`, or bundler config present |

---

## 5. Frontend Structure (`FrontEnd/`)

### Pages (18 Active HTML Files)
- **Core & Brand**: `index.html`, `spaces.html`, `sansai.html`
- **Shop & Wine**: `shop.html`, `checkout.html`, `wine.html`, `wine-detail.html`
- **Content & Events**: `events.html`, `exhibition-detail.html`, `journal.html`
- **Booking & Forms**: `book-visit.html`, `book-event.html`, `enquiry.html`, `register-interest.html`, `contact.html`
- **Legal & Policy**: `privacy-pdpa.html`, `terms-of-sale.html`, `shipping-returns.html`

### Shared Components (`FrontEnd/components/`)
- `header.html` — Topbar, brand mark, primary nav, Admin & Cart links
- `footer.html` — Brand summary, Explore/Help links, Newsletter input
- `cart-drawer.html` — Product modal (`#pm`), Account modal (`#am`), and Cart drawer (`#cart`)

### Assets (`FrontEnd/assets/`)
- `css/style.css` — Primary design system & responsive layout
- `css/1style.css` — Earlier/alternate stylesheet (`Not Verified` if referenced)
- `js/data.js` (~3.83 MB) — Central dataset (`I` image base64 map, `works`, `posts`, etc.)
- `js/main.js` — Routing, filtering, modals, and `localStorage` cart management
- `js/shopify-checkout.js` — Customer save + Shopify Storefront checkout handler

---

## 6. Backend Structure (`BackEnd/`)

### Admin Pages (3 Active HTML Files)
- `dashboard.html` — Admin overview
- `manage-arts.html` — Artwork inventory table (loads `../FrontEnd/assets/js/data.js`) and add/edit form
- `manage-customers.html` — Static sample customer table + dynamic `localStorage` subscriber list

### Assets (`BackEnd/assets/`)
- `css/admin-style.css` — Admin sidebar and table styling matching The Space palette
- `js/admin-main.js` — Section switching (`showSection`) and simulated save button handler

### API (`BackEnd/api/`)
- `save_customer.php` — `POST` JSON endpoint with CORS headers (`Access-Control-Allow-Origin: *`), input validation/sanitization, and PDO `INSERT ... ON DUPLICATE KEY UPDATE` into `customers`.

---

## 7. Database Architecture

- **Engine**: MySQL (`mysql:host=...;dbname=...;charset=utf8mb4` via PHP PDO).
- **Schema Status**: **Not Verified** — No `.sql` schema or migration file exists in the workspace.
- **Inferred Table (`customers`) from `BackEnd/api/save_customer.php`**:
  - Expected columns: `first_name`, `last_name`, `email` (assumed `UNIQUE` index for `ON DUPLICATE KEY UPDATE`), `interest`, `marketing_consent`, `source`.
  - Connection values in `save_customer.php` are placeholders (`localhost`, `your_database_name`, `your_database_user`, `your_database_password`).

---

## 8. Shopify Integration & Customer Data Flow

- **Intended Flow (`FrontEnd/assets/js/shopify-checkout.js`)**:
  1. Collect `cust-fname`, `cust-lname`, `cust-email`, `cust-interest`, `cust-consent` from DOM.
  2. `POST` JSON payload to `../BackEnd/api/save_customer.php` (`source: 'website_cart'`).
  3. Initialize `ShopifyBuy.buildClient` with `domain` and `storefrontAccessToken` (currently placeholders).
  4. Create checkout (`shopifyClient.checkout.create()`), attach email (`updateEmail`), add line items (`addLineItems`), and redirect to `updatedCheckout.webUrl`.
- **Current Wiring Status**: `shopify-checkout.js` and the Shopify `js-buy-sdk` script are **not currently linked** in `FrontEnd/*.html`. `checkout.html` currently operates as a standalone UI page.
- **Customer Data Flow (Observed in UI)**:
  - Cart items persist in `localStorage` (`the_space_cart`).
  - Newsletter signups persist in `localStorage` (`the_space_subscribers`) and are read by `BackEnd/manage-customers.html`.
  - Account Sign-in / Create Account modals in `cart-drawer.html` show toast placeholders (`"Connect to Shopify customer accounts or Supabase Auth"`, `"Account creation: backend required"`).

---

## 9. UI and Brand Standards

- **Color Tokens**: Paper `#FAF8F3`, Off-White `#F3EFE6`, Linen `#EDE6D8`, Timber `#4A2E22`, Teak `#9C4A24`, Roof `#8E2B26`, Frame `#1E1E1E`, Stone `#8C8A85`, Leaf `#4E6B3A`, Glow `#E9B872`.
- **Typography**: `Cormorant Garamond` (editorial headings), `Inter` (UI/body), `IBM Plex Sans Thai` (Thai text).
- **Languages**: Bilingual English and Thai (with delivery country / language / buyer-type preference selector in `index.html`).

---

## 10. Runtime Requirements

- **Web Server**: HTTP server capable of serving static HTML/CSS/JS and executing PHP (for `BackEnd/api/save_customer.php`). **Not Verified** in live environment.
- **PHP**: PHP with `PDO` and `pdo_mysql` extensions.
- **Database**: MySQL server with `customers` table provisioned and credentials configured (outside version control).
- **External Network Dependencies**: Google Fonts CDN (`fonts.googleapis.com`), Shopify JS Buy SDK CDN (`sdks.shopifycdn.com` when activated), YouTube links for artist/exhibition videos.

---

## 11. Legacy Files (Reference-Only)

- `FrontEnd/first Version/The_Space_Website_v2.html` (~5.59 MB) — Monolithic early prototype.
- `FrontEnd/first Version/ToCart.html` — Early cart/checkout prototype (contains injected Kaspersky browser script tag).
- `BackEnd/FirstVersion/1Dashboard.html` — Early single-file admin dashboard prototype (contains injected Kaspersky browser script tag and links to `../FrontEnd/The_Space_Website_v2.html`).

All files in `FrontEnd/first Version/` and `BackEnd/FirstVersion/` are **Reference-only** and must not be edited, deleted, or promoted without explicit approval.

---

## 12. Security Constraints & Authoritative Documents

- **Security Constraints**: No real credentials or production PII are stored in the repository; `save_customer.php` currently lacks authentication and uses `Access-Control-Allow-Origin: *`. See `docs/PROJECT-STATUS.md` for full security findings.
- **Authoritative Documents**:
  1. `AGENTS.md`
  2. `.ai-rules.md`
  3. `docs/PROJECT-CONTEXT.md` (this file)
  4. `docs/PROJECT-STATUS.md`
  5. `docs/DATABASE-AUDIT-STANDARD.md` (Mandatory Database Audit & Data Accountability Standard)
  6. `README.md`
  7. `All Document/ภาพรวมเมนูต่าง ๆในปัจจุบัน.docx` (business menu reference; binary `.docx`, contents **Pending Confirmation**)

---

## 13. Approved Two-Phase Development Direction

1. **Current Phase — Prototype Development (`C:\Dev Projects\SpaceGallary`)**:
   - Preserve current `FrontEnd/` and `BackEnd/` static + lightweight JS prototype architecture.
   - Deliver UI and Functional Prototypes milestone by milestone on `main`.
   - Do **not** install CodeIgniter 4 (`app/`, `public/`, `writable/`, `vendor/`) during Prototype milestones.
2. **Future Phase — Production Development (After v1 Scope Approval)**:
   - Database Architecture & MySQL migration, CodeIgniter 4 migration, server-side Authentication & RBAC, PHP API hardening, Server-side Media Storage, Production Security & Acceptance.
   - **Future CI4 Asset Migration Mapping**: `FrontEnd/assets/brand/mainlogo-web.png` & `mainlogo-light.png` -> `public/assets/brand/` (`base_url('assets/brand/...')`), shared header/footer partials -> `app/Views/layouts/header.php` & `footer.php`.
   - **Client Requirements Backlog & Roadmap**: See [`docs/CLIENT-REQUIREMENTS-BACKLOG.md`](CLIENT-REQUIREMENTS-BACKLOG.md) for Milestone 09–17 requirements (`REQ-09-01` through `REQ-17-01`), Target Back Office Modules, and Deferred Findings Cross-Reference (`Prototype First, CI4 Later`; CI4 migration starts only after Client Acceptance and Prototype Freeze).
   - **Authoritative Revised Roadmap (Accelerated Production MVP — Target `2026-12-20`)**: `SG-MEDIA-01A.2` (`COMPLETED` @ `2691d58`) -> `SG-CMS-01` (Milestone 13: Content & Spaces Management — `IMPLEMENTED, PENDING ACCEPTANCE`) -> `SG-PROD-01` (CI4 Foundation) -> `SG-PROD-02` (MySQL Schema & Data Access) -> `SG-PROD-03` (FrontEnd & Back Office Integration) -> `SG-PROD-04` (MVP Acceptance & Deployment Prep) -> **Initial Production MVP Deployment (2026-12-20)** -> Deferred: `SG-MEDIA-01B` (Milestone 16B) -> `SG-EVENT-01` (Milestone 14) -> `SG-NFC-01` (Milestone 17). See [`docs/PRODUCTION-MVP-ROADMAP.md`](PRODUCTION-MVP-ROADMAP.md).
   - **Gallery Owner UAT V1 Approval (`2026-12-16`)**: `APPROVED` on accepted baseline `50ca0b2` (`Client UAT V1: OWNER APPROVED`; Deployment Authorization: `APPROVED BY GALLERY OWNER`; Actual Hosting Deployment: `NOT INDEPENDENTLY VERIFIED`; Actual Hosting Security: `VERIFICATION PENDING`; Production Architecture: `NOT STARTED`; Production Technical Readiness: `NOT APPROVED`).
   - **Data Portability (`THE_SPACE_UAT_BUNDLE_V1`)**: `FrontEnd/assets/js/main.js` (`window.THE_SPACE_PORTABILITY_SERVICE`) + `BackEnd/data-portability.html` support `Client UAT Export (Default)` (safe, non-transactional) and `Full Private Backup` (admin recovery), SHA-256 media verification, structured dry-run preview, pre-import backup with compensating rollback (`RECOVERY REQUIRED` on rollback failure), and post-import `auditMediaReferences()`. Final Restricted UAT packages build via `tools/release/build-uat-release.py` into `Release/UAT-V1-FINAL/`.
