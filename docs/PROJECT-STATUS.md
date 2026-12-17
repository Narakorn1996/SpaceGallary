# PROJECT-STATUS.md — Single Source of Truth

- **Project ID**: `THE-SPACE-GALLERY` (`The Space`)
- **Last Updated**: `2026-12-17`
- **Local Apache** — The application root calls `Home::index()` directly. Verified HTTP 200 with zero redirects at `http://php8.local/SpaceGallary/public/` and `http://localhost:8080/`.
- **CI4 phases 1-4** — 36 pages use module controllers, shared layouts, extensionless routes and CI4 URL helpers. Legacy HTML links redirect. Chrome Guest verified artist and journal detail navigation on php8.local. [Work log](work-logs/2026-12-17-ci4-phases-1-4.md).
- **Repository hygiene** — Runtime sessions, logs and cache files are excluded from tracking. Earlier commit `aee22a9` still contains copies. Invalidate any affected active sessions.
- **SG-PROD-01** — [CI4 foundation](CI4-SETUP.md) implemented. Docker PHP 8.3.32 HTTP smoke tests passed for 22 storefront pages (including protected demo settings), 14 protected backend pages, assets, CSRF, login and logout. Visual checks and production deployment are pending. Single administrator only. MySQL migration, RBAC and server-side media remain open.
- **Earlier audit method**: Static inspection + Local HTTP Preview (`Chrome DevTools` on `C:\Dev Projects\SpaceGallary`)

---

## 1. Current Application Status & Milestone

- **Historical prototype phase**: `Prototype Development` (`C:\Dev Projects\SpaceGallary`; CodeIgniter 4 migration, MySQL, server-side media storage & auth deferred to **Future Phase** after v1 scope approval)
- **Active Milestone**: **FrontEnd Milestone 02 — USD Pricing & Payment Interface Enhancement** (`SG-PAY-01` – `SG-PAY-04`)
- **Milestone 02 Status**: `COMPLETED WITH KNOWN LIMITATIONS`
- **Acceptance Level**: `Development UI Prototype`
- **Previous Milestone**: **FrontEnd Milestone 01 — Responsive Website & Wine Feature Suspension** (`COMPLETED WITH KNOWN LIMITATIONS`, Commit `a2d845e`)
- **Milestone 02 Summary**:
  - **Payment UI Implementation**: `Completed` — Supports `Credit / Debit Card`, `PayPal`, and `Stripe Checkout` only (`window.THE_SPACE_PAYMENT_CONFIG` in `FrontEnd/assets/js/main.js`)
  - **USD Currency Standardization**: `Completed` (`formatUSD()` via `Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' })`)
  - **Payment Methods**: `3` (`Credit / Debit Card`, `PayPal`, `Stripe Checkout`)
  - **Bank Transfer and PromptPay**: `Removed` (removed from `checkout.html`, `components/cart-drawer.html`, and all `18/18` `FrontEnd/*.html` static Cart Drawers)
  - **Artwork Price Protection**: `Implemented` (`NP-01`–`NP-13` remain `p: "TBC"`, displayed as `Price on request`, payment blocked for unpriced works, negative prices, and quote-based shipping)
  - **Pricing Unit Tests**: `PASS 9/9` (`TC-01`–`TC-05` + empty/null/undefined/invalid/negative/EUR/mixed integrity checks)
  - **Browser Runtime Limitations**: `TC-02` to `TC-04` pending (`NOT VERIFIED` in browser due to `evaluate_script` 60s permission timeout; `TC-01` & `TC-05` `PASS`; Checkout visual clipping recorded as Pending Visual Verification)
  - **Git Environment**: `Recovered` (`git version 2.56.1.windows.1` at `C:\Program Files\Git\cmd\git.exe`)
  - **Image Integrity**: `Verified 30/30` (Base64 SHA-256 verified directly against Git baseline `a2d845e`)
  - **Payment Integration**: `Disabled` (`integrationEnabled: false`)
  - **Shipping Charges**: `Pending Confirmation` (`Quote on confirmation` for insured/international delivery; `$0.00` for Store Collection)
  - **Credit Card Data Collection**: `Not implemented` (card inputs removed from `checkout.html`)
  - **Payment Policy (`terms-of-sale.html`, `shipping-returns.html`)**: `Development Preview — Pending Business/Legal Review`
  - **Payment Provider Architecture**: `Not finalized` (overlap between Card, Stripe Checkout, PayPal, and `shopify-checkout.js` pending decision)
  - **Shopify Integration**: `Unchanged`
  - **Production Readiness**: `NOT APPROVED`

---

## Milestone 03 — Client Demo Launcher (`SG-DEMO-01`)

- **Status**: `COMPLETED` (`TC-01`–`TC-12` verified; Document Root isolated to `FrontEnd/` on `127.0.0.1:8765`)
- **Launcher Files**: `START-DEMO.bat`, `STOP-DEMO.bat`, `CHECK-DEMO.bat`, `tools/demo/demo-control.ps1`, `DEMO-GUIDE.md`
- **Runtime Files**: PID and logs stored in `tools/demo/.runtime/` (excluded via `.gitignore`).

## Milestone 04 — Admin-controlled Wine Mode & Age Gate (`SG-WINE-02` & `SG-WINE-03`)

- **Status**: `COMPLETED WITH KNOWN LIMITATIONS` (`Ready for Client Demonstration: YES`)
- **Admin & Demo Settings UI**: `BackEnd/adminsetting.html` (Back Office Entry), `BackEnd/dashboard.html`, `BackEnd/manage-artists.html`, `BackEnd/manage-arts.html`, `BackEnd/manage-exhibitions.html`, `BackEnd/manage-customers.html`, `BackEnd/website-settings.html`
## Milestone 05 — Multi-Artist Gallery & Back Office Management (`SG-ART-01`–`SG-ART-03`)

- **Status**: `COMPLETED WITH KNOWN LIMITATIONS — CLIENT DEMO READY`
- **Capabilities & Governance**:
  - **Artist Master Data**: `Implemented` (`THE_SPACE_CATALOG_V1` + `BackEnd/manage-artists.html`)
  - **Artwork Management**: `Implemented` (`BackEnd/manage-arts.html` with Artist Selection & USD/`TBC` validation)
  - **Exhibition Management**: `Implemented` (`BackEnd/manage-exhibitions.html` with multi-artist artwork links & derived `Currently Exhibiting` status)
  - **Adaptive Artist Selection**: `Implemented` (`FrontEnd/shop.html` + `FrontEnd/assets/js/main.js`, including `?artist=<slug>` direct URL & unavailable notice)
  - **Default Public Artists**: `1` (`Narongchai Pratummat`, `13` works `NP-01`–`NP-13`)
  - **Sample Artists**: `2 — Hidden by default` (`Demo Artist 02` & `Demo Artist 03`, `2` distinct SVG sample works each = `17` total works)
  - **Public Admin Button**: `Removed` (removed from all `18` `FrontEnd/*.html` pages, `components/header.html`, and mobile drawer)
  - **Back Office Entry**: `/backend/adminsetting.html` (`BackEnd/adminsetting.html`, unified 7-item sidebar via `BackEnd/assets/js/admin-main.js`)
  - **`START-ADMIN.bat`**: `Implemented` (reuses shared `127.0.0.1:8765` server via `tools/demo/demo-control.ps1` & `tools/demo/demo-server.py`, order-independent `-NonInteractive` args)
  - **Demo Catalogue Persistence**: `Browser-local only` (`localStorage`, `docs/ARTIST-ARTWORK-DATA-MODEL.md`)
  - **Production Authentication**: `Not implemented`
  - **Production Database**: `Not implemented`
  - **Payment Integration**: `Disabled` (`integrationEnabled: false`, `currency: USD`)
  - **Wine Online Sales**: `Disabled` (`allowWineOnlineSales = false`, `wineEnabled: false`)
  - **Production Readiness**: `NOT APPROVED`
- **Verification**:
  - `TC-F01`–`TC-F06`: **PASS** (Seed `3` artists / `17` works, `shop.html` `390×844` / `768×1024` / `1366×768` 0 overflow, `?artist=` direct URL & unavailable notices, individual artist visibility & unpublished block, derived exhibition consistency, order-independent launcher args; Browser auto-open via double-click `NOT VERIFIED` in headless test mode)
  - **Demo Server Safety (`tools/demo/demo-server.py` on Python 3)**: **PASS** (`127.0.0.1` bind, same origin, directory listings disabled, `.git` / `BackEnd/api` / `All Document` / `FirstVersion` / `first Version` / URL-encoded & backslash traversal return `404`; PHP built-in fallback does not include custom routing/security rules)
  - **Base64 Image Integrity (vs `d97460e`)**: **Verified 30/30** (`data.js`: 20, `index.html`: 2, `sansai.html`: 8)

## Milestone 06 — Artist Profile & Multimedia Management (`SG-PROFILE-01` – `SG-ARTIST-09`)

- **Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE`
- **Capabilities & Governance**:
  - **Artist Profile Form**: `Implemented` (`BackEnd/artist-form.html`, 5 tabs, linked from `BackEnd/manage-artists.html` via `Edit Profile` & `+ Add New Artist`)
  - **Multilingual Biography**: `Implemented` (EN/TH Short Bio with `600`-char counter, Full Bio, Artist Statement)
  - **Gallery Verification Method**: `1-image Browser IndexedDB verified; 3-image MCP upload_file BLOCKED by chrome_devtools workspace-root restriction (Manual Test Checklist provided for owner acceptance)`
  - **Storage Failure Test Evidence**: `Behavioral Node Integration Test PASS (Cases A–E: IDB write failure, Metadata write failure + compensating rollback + Retry snapshot restoration, Replace Portrait + save failure, Cancel cleanup, Retry Save)`
  - **Draft Profile Preview**: `Implemented & Browser Verified` (In-page Back Office `#draft-preview-modal` with `Preview — Not Published` badge, unsaved form data, IndexedDB media, Click-to-load 16:9 video; `artist.html` public guard preserved)
  - **BackEnd Mobile Verification**: `390×844, 768×1024, 1366×768 PASS (0 clipping, 0 JS errors); 320×568 minor right-edge clipping (Known Limitation)`
  - **IndexedDB Media Storage**: `Implemented` (`THE_SPACE_MEDIA_DB` / `artist_media`, JPEG/PNG/WebP `<= 5 MB`, `<= 10` gallery images, SVG/HTML/JS rejected)
  - **Video Links**: `Implemented` (`THE_SPACE_VIDEO_SERVICE`, HTTPS YouTube/Vimeo parser, Edit/Unpublish/Remove/Order, Click-to-load 16:9 embed; Vimeo external playback NOT VERIFIED)
  - **Career & Exhibition History**: `Implemented` (Education, Past Exhibition History, Awards; derived read-only `Current Exhibitions`)
  - **Public Artist Profile**: `Implemented` (`FrontEnd/artist.html`, conditional 17 sections, text-based layout without portrait, integrated with `FrontEnd/shop.html` & `FrontEnd/exhibition-detail.html`)
  - **Browser-local Media Persistence**: `localStorage` (`THE_SPACE_CATALOG_V1`) + `IndexedDB` (`THE_SPACE_MEDIA_DB`) — **Git does not back up uploaded artist images**
  - **Production Authentication / Database / Media Storage**: `Not implemented`
  - **Production Readiness**: `NOT APPROVED`
- **Verification**:
  - `SG-PROFILE-01`–`03`: Draft Preview, Video Links, Public Profile Integration, Exhibition Consistency, Storage Failure Rollback (Cases A–E): **PASS**; `TC-P04` 3-image browser upload: **BLOCKED (MCP `upload_file`)**; `320×568` BackEnd Tab 3: **Known Limitation**
  - **Base64 Image Integrity (vs `93e0fb3`)**: **Verified 30/30** (`data.js`: 20, `index.html`: 2, `sansai.html`: 8)

## Milestone 07 — Social Media Integration & Website Settings (`SG-SOCIAL-01`)

- **Status**: `FUNCTIONAL ACCEPTANCE PASSED — PENDING GIT CLOSEOUT` (uncommitted working tree on baseline `93e0fb3`)
- **Capabilities & Governance**:
  - **Newsletter Popup Social Section (`FrontEnd/index.html`, `FrontEnd/assets/css/style.css`, `FrontEnd/assets/js/main.js`)**: Monochrome `STAY CONNECTED` section (`Facebook` & `Instagram` inline SVG `<a target="_blank" rel="noopener noreferrer">`) below `Subscribe` inside `#splashModal`, independent of newsletter form submission/validation.
  - **Back Office Website Settings (`BackEnd/website-settings.html`)**: Added Social Media Settings (Facebook/Instagram ON-OFF, HTTPS URL inputs, Open/Test links, Show in Newsletter toggle, Live Display Preview without auto-saving, `Save Social Media Settings`).
  - **Shared Settings Model (`THE_SPACE_SITE_SETTINGS_V1`)**: Extended `THE_SPACE_SETTINGS_SERVICE` with `socialMedia` (fail-closed defaults: `facebook.enabled: false, url: ""`, `instagram.enabled: false, url: ""`, `showInNewsletter: true`), backward-compatible migration, strict HTTPS + exact hostname allowlist (`facebook.com`, `www.facebook.com`, `m.facebook.com`, `instagram.com`, `www.instagram.com`) + non-root path validation, and separated `wineConfigVersion` so saving Social Media does not reset active Age Gate confirmation.
  - **Production Readiness**: `NOT APPROVED` (Browser-local `localStorage` Demo only; no server-side persistence or authentication).
- **Verification**:
  - Node Unit & URL Security Tests: **PASS** (migration, Wine + Age Gate preservation, 9 unsafe/lookalike URLs rejected, corrupted storage fail-closed, defaults verified).
  - Browser Verification (`320×568`, `390×844`, `768×1024`, `844×390`, `1366×768`, `1920×1080`): **PASS** (`TC-SOC-02`/`03`/`04`/`05`/`10` conditional rendering, Cross-tab `storage` event live update preserving email/checkboxes & Wine/Age Gate state, `target="_blank" rel="noopener noreferrer"` independent link behavior, `>= 44px` touch target, `0` horizontal overflow, `0` JS console errors).
  - **Base64 Image Integrity (vs `93e0fb3`)**: **Verified 30/30** (`data.js`: 20, `index.html`: 2, `sansai.html`: 8)

## Milestone 08 — Main Logo & Brand Identity Enhancement (`SG-BRAND-01` & `SG-BRAND-02`)

- **Status**: `FUNCTIONAL ACCEPTANCE PASSED — PENDING GIT CLOSEOUT` (uncommitted working tree on baseline `93e0fb3`)
- **Development Direction**: `Prototype First, CI4 Later` (see `docs/PROJECT-CONTEXT.md` Section 13)
- **Original Logo Asset**: `FrontEnd/brand/MainLogo.png` (`1135×413`, `75,512 bytes`, `SHA-256: 7184BE193D47011ED41D9222345F1BF38865E0838BE39634FFFB8CA235FE6BB0` — unchanged)
- **Derived Logo Assets**: `FrontEnd/assets/brand/mainlogo-web.png` (`1023×174` transparent PNG) & `FrontEnd/assets/brand/mainlogo-light.png` (`1023×174` monochrome light PNG for dark footer & Back Office sidebar)
- **Implementation**: Replaced `.mark` + `THE SPACE` brand lockups across all `FrontEnd/*.html` headers/footers, `components/header.html`, `components/footer.html`, mobile drawer (`FrontEnd/assets/js/main.js`), and Back Office sidebar (`BackEnd/assets/js/admin-main.js` + `admin-style.css`), with responsive sizing in `FrontEnd/assets/css/style.css` (`the collected space — Art and Way of Life`). Logo does not change with Wine Mode. `SG-BRAND-02` added `textarea.f` (`width: 100%; min-height: 140px;`) and scoped `.dark #homeE .ev` contrast enhancements (`11.6:1` / `9.92:1` / `6.78:1` on `#4A2E22`).
- **Verification**:
  - `TC-BRAND-01`–`TC-BRAND-12`, `TC-BRAND-F01`–`TC-BRAND-F09` & Responsive (`320×568`, `390×844`, `768×1024`, `844×390`, `1024×768`, `1366×768`, `1920×1080`): **PASS** (`0` JS console errors, `0` broken images, `0` horizontal overflow)
  - **Base64 Image Integrity (vs `93e0fb3`)**: **Verified 30/30** (`data.js`: 20, `index.html`: 2, `sansai.html`: 8)
  - **Production Readiness**: `NOT APPROVED`
- **Centralized Configuration (`THE_SPACE_SETTINGS_SERVICE` in `FrontEnd/assets/js/main.js`)**: `THE_SPACE_SITE_SETTINGS_V1` with fail-closed defaults (`wineEnabled: false`, `wineEventsEnabled: false`, `wineAgeGateEnabled: true`, `wineMinimumAge: 20`, `wineOnlineSalesEnabled: false`)
- **Verification**:
  - `TC-W01`–`TC-W15` (including `TC-W07` `Wine ON / Events OFF / Age confirmed`): **PASS**
  - Mobile Navigation 8-step regression (`390×844` & `844×390`): **PASS**
  - Legacy Wine Cart protection (`isWineCartItem`): **Implemented & Verified**
  - Base64 Image Integrity (vs `e525abc`): **Verified 30/30**
- **Governance & Limitations**:
  - **Admin Persistence**: `Browser-local Demo Only` (`localStorage`)
  - **Age Gate**: `Self-declaration` (`sessionStorage`, invalidated on `wineMinimumAge` / `configVersion` change)
  - **Production Authentication**: `Not implemented`
  - **Database Configuration**: `Not implemented`
  - **Wine Online Sales**: `Disabled` (`allowWineOnlineSales = false`)
  - **Production Readiness**: `NOT APPROVED`
- **Overall Status**:
  - **FrontEnd Responsive Milestone**: `COMPLETED`
  - **Wine Commerce**: `SUSPENDED` (`wineEnabled: false`)
  - **Wine Events**: `SUSPENDED` (`wineEventsEnabled: false`)
  - **Backend Integration**: `NOT VERIFIED`
  - **Production Readiness**: `NOT APPROVED`
  - **Further Development**: `READY`
- **Completed Capabilities**:
  - Responsive Foundation ครอบคลุม 18 `FrontEnd/*.html` Pages (`320px–2560px`)
  - Mobile Hamburger Navigation (`aria-expanded`, `aria-controls`, `Escape`, Focus Return, `inert` on background)
  - Responsive Forms (`.form-grid-2` across 6 form pages)
  - Responsive Artwork Presentation (`object-fit: contain`)
  - Responsive Cart Drawer (`transform: translateX()`, `390×844` to `1024×768` & `844×390`)
  - Responsive Newsletter Popup (`#splashModal` scrollable on Portrait & Landscape + `Escape`)
  - Mobile Landscape Improvements (`844×390`)
  - Wine Commerce Suspension & Wine Events Suspension (`window.THE_SPACE_FEATURES`)
  - Centralized Feature Flags (`wineEnabled: false`, `wineEventsEnabled: false`)
  - Base64 Image Integrity `30/30` (`SHA-256` verified)
- **Testing Status**:
  - **FrontEnd Responsive Milestone**: `ACCEPTED WITH KNOWN LIMITATIONS`
  - **Previous Responsive Matrix**: `18 Pages × 9 Viewports` (SG-02C)
  - **Final Regression**: Previous Full Matrix + Targeted Regression (SG-03 & SG-04 Pre-Closeout)
  - **Feature Flag Logic**: `PASS 4/4`
  - **Newsletter Popup (`#splashModal`)**: `PASS 5/5` (`320×568`, `390×844`, `768×1024`, `844×390`, `1366×768`)
  - **Cart Drawer (`#cart`)**: `PASS` (`390×844`, `768×1024`, `1024×768`, `844×390` on `shop.html` & `index.html`)
  - **Base64 Image Integrity**: `VERIFIED 30/30` (`data.js`: 20, `index.html`: 2, `sansai.html`: 8)
  - **Browser**: `Chrome DevTools`
  - **Physical Mobile Device Testing**: `NOT VERIFIED`
  - **Cross-browser Testing**: `NOT VERIFIED`
  - **Exact CSS Viewport Verification**: มีข้อจำกัดจาก Host DPI Scaling (`125%` Windows DPI บน `1024×768`)

---

## 2. Feature Implementation Matrix

### Implemented in Source Code
- **Responsive Multi-page FrontEnd UI (Local Preview `PASS`)**: 18 HTML pages covering Home, Spaces, San Sai microsite, Shop, Wine (suspended), Events, Exhibitions, Journal, Booking/Enquiry forms, and PDPA/Legal pages; shared `style.css` breakpoints (`320px–2560px`), `.form-grid-2`, and accessible Mobile Hamburger Drawer (`main.js`).
- **Centralized Wine & Wine Events Suspension (Local Preview `PASS`)**: `window.THE_SPACE_FEATURES = { wineEnabled: false, wineEventsEnabled: false }` in `FrontEnd/assets/js/main.js` + CSS FOUC guard in `style.css` hides Wine nav/footer/topbar and `EV-02` (`Wine in the garden`) while preserving `wine.html`, `wine-detail.html`, `EV-02` data, 5 Cultural Pillars, and Journal Wine articles; direct URLs show `#wine-suspended-notice`.
- **Client-Side Cart & Filtering**: `FrontEnd/assets/js/main.js` implements category filtering, artwork modal + fullscreen view, and `localStorage`-backed cart (`the_space_cart`).
- **Central Static Catalog**: `FrontEnd/assets/js/data.js` provides embedded artwork/editorial data and Base64 images.
- **Admin Art Inventory View**: `BackEnd/manage-arts.html` dynamically renders artwork rows from `../FrontEnd/assets/js/data.js`.
- **Admin Subscriber View**: `BackEnd/manage-customers.html` reads `the_space_subscribers` from `localStorage`.
- **Customer Capture Endpoint**: `BackEnd/api/save_customer.php` implements `POST` JSON validation, sanitization, and PDO `INSERT ... ON DUPLICATE KEY UPDATE`.

### Mockup / Simulated Features
- **Account Authentication (`cart-drawer.html` / modals)**: Sign-in and Create Account buttons display toast messages (`"Connect to Shopify customer accounts or Supabase Auth"`, `"Account creation: backend required"`).
- **Newsletter Subscribe (`footer.html`)**: Displays toast (`"Connect to newsletter service"`).
- **Admin Art Save (`BackEnd/assets/js/admin-main.js`)**: Simulates saving with `setTimeout` and `alert('บันทึกข้อมูลสำเร็จ!')`; no backend persistence.
- **Admin Customer Table (`BackEnd/manage-customers.html`)**: Contains 3 hardcoded sample customer rows (`CUS-1092`, `CUS-1093`, `CUS-1094`) and simulated `alert()` actions for receipts, e-Tax, and CSV export.
- **QR PromptPay (`cart-drawer.html`)**: Marked `"Demo only. A unique QR is generated per order."`

### Features Pending Verification
- End-to-end `POST BackEnd/api/save_customer.php` against a real MySQL `customers` table.
- Shopify Storefront API checkout creation (`FrontEnd/assets/js/shopify-checkout.js`).
- `All Document/ภาพรวมเมนูต่าง ๆในปัจจุบัน.docx` alignment with current FrontEnd/BackEnd navigation.
- Whether `FrontEnd/assets/css/1style.css` is unused or still referenced.

---

## 3. Known Issues & Technical Debt

1. **Shopify Checkout Script Disconnected**: `FrontEnd/assets/js/shopify-checkout.js` is not included in `checkout.html` or any other `FrontEnd/*.html` page, and `js-buy-sdk` is not loaded in `<head>`.
2. **Hardcoded Placeholder Credentials & IDs**:
   - `BackEnd/api/save_customer.php` uses placeholder DB credentials (`your_database_name`, `your_database_user`, `your_database_password`).
   - `FrontEnd/assets/js/shopify-checkout.js` uses placeholder `domain`, `storefrontAccessToken`, and a hardcoded sample `variantId`.
3. **Large Embedded Base64 Assets**: `FrontEnd/assets/js/data.js` (~3.83 MB), `FrontEnd/sansai.html` (~1.23 MB), `FrontEnd/index.html` (~554 KB), and legacy `FrontEnd/first Version/The_Space_Website_v2.html` (~5.59 MB) embed Base64 images inline, impacting page load and Git repository size.
4. **Duplicated Header/Footer/Modal Markup**: `FrontEnd/components/` exists, yet individual `FrontEnd/*.html` pages duplicate header/modal markup rather than loading components dynamically.
5. **Legacy Browser-Saved Artifacts**: `FrontEnd/first Version/ToCart.html` and `BackEnd/FirstVersion/1Dashboard.html` contain injected Kaspersky script tags (`gc.kis.v2.scr.kaspersky-labs.com`).
6. **DOM XSS Risk in Admin Subscribers**: `BackEnd/manage-customers.html` interpolates `sub.email` from `localStorage` directly into `innerHTML` without HTML escaping.
7. **Wine Page Mobile Overflow (`320px` & `375px` when `wineEnabled: true`)**: `wine.html` ที่ `320×568` และ `375×812` ยังมี Horizontal Overflow จากปุ่ม Action บน `.wine-card` และ Hero heading (`select#terroirFilter.f` ที่ `390×844` แก้ไขแล้ว `PASS`) — **Must Fix Before Wine Activation**.
8. **Host DPI Scaling**: Host Windows 125% DPI ทำให้ Requested Viewport กับ Actual CSS Viewport ไม่ตรงกันบางรายการ (เช่น `1024×768` แสดงผลที่ `~819px` CSS width)
9. **Form Accessibility Warnings**: พบ DOM/Form accessibility warnings ในเบราว์เซอร์ (เช่น label/input association บางจุด)
10. **Missing Favicon**: Local preview logs a `404` for `/favicon.ico`.
11. **PHP API Hardening, MySQL Schema & Integration, Shopify Integration, Production Security & Deployment Readiness**: ยังไม่ได้เชื่อมต่อหรือทดสอบใน Runtime จริง (`Not Verified` / `Not Approved`)

---

## 4. Security Findings (Read-Only Audit)

- **Credentials / Secrets**: No real database passwords, private API keys, or Shopify Admin API tokens were found. Only placeholder strings exist in `save_customer.php` and `shopify-checkout.js`.
- **Sensitive Files**: No `.env`, `.sql`, `.bak`, `.log`, `.dump`, `.pem`, or `.key` files exist in the workspace.
- **Customer PII**: `BackEnd/manage-customers.html` contains 3 fictional/masked sample entries (`somchai@email.com`, `081-445-XXXX`, etc.) — no production PII detected.
- **API Hardening Needed (Before Production)**: `BackEnd/api/save_customer.php` sets `Access-Control-Allow-Origin: *` and has no rate limiting, CSRF protection, or authentication; database credentials should be moved to environment variables or an untracked config file outside web root.

---

## 5. Git Repository Status

- **Git Repository**: Initialized (`C:\Dev Projects\SpaceGallary`)
- **Branch**: `main`
- **Remote Repository**: Not Configured (verified via `git remote -v`)
- **Initial Baseline Commit**: `6713a9c` (`chore: initialize The Space project baseline and AI governance`)
- **Latest Commit**: Check dynamically via `git log -1 --oneline` (do not rely on a static snapshot)
- **`.gitignore`**: Created at Workspace Root (excludes `/All Document/`, `/FrontEnd/first Version/`, `/BackEnd/FirstVersion/`, credentials, logs, and dumps)

---

## 6. AI Context Governance Status

- **AI Context Governance**: COMPLETED (`2026-12-02`) — `AGENTS.md`, `.ai-rules.md`, `README.md`, `docs/PROJECT-CONTEXT.md`, and `docs/PROJECT-STATUS.md`
- **STEP 05A–05D**: COMPLETED (Baseline Commit `3021062`)
- **SG-01 — Responsive & Wine Feature Audit**: COMPLETED
- **SG-02A — Temporary Wine Feature Suspension**: COMPLETED & Verified (`PASS`)
- **SG-02B — Responsive Foundation & Wine Events Suspension**: COMPLETED & Verified (`PASS`)
- **SG-02C — Full Website Responsive Enhancement & Image Preservation**: COMPLETED & Verified (`18×9` Matrix `PASS`, 30/30 Base64 SHA-256 `PASS`)
- **SG-03 — Final Corrective Action & Responsive Quality Gate**: COMPLETED
- **SG-04 Pre-Closeout — Targeted Visual Corrections**: COMPLETED (`#splashModal` `5/5 PASS`, `#cart` `PASS`)
- **SG-04 Final Closeout — Final Acceptance & Milestone Closeout**: COMPLETED (`ACCEPTED WITH KNOWN LIMITATIONS`)
- **Visual Review Evidence (Non-Git Browser Artifacts)**:
  - SG-03 Artifact: `96469382-180e-4784-8819-906ee8f01a52`
  - SG-04 Pre-Closeout Artifact: `c985f53f-e2b5-42a5-b52b-b22eb37ebe20`
- **Workspace Isolation**: Preliminary PASS
- **FrontEnd Local Preview Verification**: ACCEPTED WITH KNOWN LIMITATIONS (`Chrome DevTools`, Physical Mobile & Cross-browser `NOT VERIFIED`)
- **BackEnd / DB / Shopify Runtime Verification**: NOT VERIFIED
- **Production Readiness**: NOT VERIFIED / NOT APPROVED

---

## 7. Open Questions

1. Should `FrontEnd/first Version/` and `BackEnd/FirstVersion/` be included in the initial Git commit as historical reference or excluded?
2. Will `BackEnd/api/save_customer.php` remain PHP/MySQL, or will customer accounts/orders move to Shopify Customer Accounts / Supabase (as hinted in `cart-drawer.html` toast messages)?
3. Are real MySQL schema `.sql` definitions available outside the workspace?

---

## 8. Proposed Next Steps (Pending Approval)

- *(When re-enabling Wine)*: Fix `.wine-card` action button wrapping and hero heading sizing at `320px`/`375px` in `FrontEnd/wine.html` before flipping `THE_SPACE_FEATURES.wineEnabled = true`.
- *(Cross-browser & Physical Device)*: Verify Responsive layout on physical iOS/Android devices and Safari/Firefox before production launch.
- *(Backend & E-Commerce)*: Externalize DB config in `BackEnd/api/save_customer.php`, restrict CORS origin, fix DOM XSS in `BackEnd/manage-customers.html`, and decide on wiring `shopify-checkout.js` to `checkout.html`.

---

## 9. SG-BRAND-02 — Visual Acceptance Review Package (`2026-12-13`)

- **Corrective Action A (`FrontEnd/assets/css/style.css`)**: Added `textarea.f` (`width: 100%`, `min-height: 140px`, `box-sizing: border-box`, `resize: vertical`, `:focus-visible`) — **PASS** (`1366×768`, `768×1024`, `390×844`, `320×568`).
- **Corrective Action B (`FrontEnd/assets/css/style.css`)**: Scoped `.dark #homeE .ev` contrast overrides on `--timber` (`#4A2E22`) — `--paper` (`11.6:1`), `--linen` (`9.92:1`), `--glow` (`6.78:1`) — **PASS** (light `events.html` unaffected).
- **Visual Acceptance Review Package**: `Review/SG-BRAND-02/` (`35` PNGs across `6` subfolders + `SCREENSHOT-INDEX.md` + `REVIEW-SUMMARY.md`) and `Review/SG-BRAND-02-REVIEW.zip` (`21,540,940` bytes, `37` entries, `0` console errors across all captures).
- **Git & Integrity**: `/Review/` added to `.gitignore`; `30/30` Base64 SHA-256 verified against `93e0fb3`; 3 Logo SHA-256s unchanged; uncommitted working tree preserved (no commit/push).
- **Minor Observation**: `BackEnd/website-settings.html` at `390×844` full-page capture measured `410px` width (`20px` overflow) — logged in `REVIEW-SUMMARY.md` Recommendation List.

---

## 10. SG-BRAND-03 — Independent Visual Review Corrective Actions (`2026-12-13`)

- **Finding V01 (Artwork Image Loading)**: Confirmed Screenshot Capture Timing only (`loading="lazy"` in `FrontEnd/assets/js/main.js`); all `13/13` artwork images (`NP-01`–`NP-13`) loaded cleanly after scrolling at `390×844`, `768×1024`, and `1366×768` — **PASS** (no source change).
- **Finding V02 (Mobile Newsletter Social Media)**: Tested `#splashModal` with FB/IG test URLs at `390×844` and `320×568`, then restored defaults — **PASS** (no source change).
- **Finding V03 (Contact Mobile Clipping)**: Verified `contact.html` at `390×844` and `320×568` with sticky header/hamburger menu and full-width textarea inside viewport (`scrollX = 0`) — **PASS** (no source change).
- **Finding V04 (`BackEnd/website-settings.html` Overflow)**: Fixed flex/grid shrinking (`min-width: 0; max-width: 100%; box-sizing: border-box;`, `flex-wrap: wrap` on `.setting-row`, `min-width: 0` on URL inputs) — **PASS** at `320×568` (`320px`), `390×844` (`390px`), `768×1024`, `1366×768`.
- **Finding V05 (`BackEnd/manage-artists.html` Mobile Table)**: Verified internal table horizontal scroll (`Artist`–`Specialty` left, `Published`–`Edit Profile` right) at `390×844` — **PASS**.
- **Finding V06 (`FrontEnd/artist.html?artist=narongchai-pratummat`)**: Verified actual Artist Profile page at `390×844` — **PASS** (unpopulated optional Portrait/Bio/Gallery/Video sections omitted cleanly).
- **Finding V07 (`BackEnd/artist-form.html` Tab 3 Mobile)**: Verified `3. Photos & Videos` layout at `390×844` without clipping or overflow — **PASS** (Visual Verification only; Milestone 06 Manual `TC-P04` remains `PENDING`).
- **Finding V08 (Homepage Event Title Contrast)**: Removed inline `onmouseover="this.style.color='var(--teak)'"` in `FrontEnd/assets/js/main.js` and scoped `.dark #homeE .ev h3` (`--paper` default, `--glow` hover/focus/active) in `FrontEnd/assets/css/style.css` — **PASS**.
- **Findings V09–V11**: Deferred (Report-only).
- **Deliverable**: `Review/SG-BRAND-03-REVIEW.zip` (`14` PNGs + `REVIEW-SUMMARY.md` + `SCREENSHOT-INDEX.md`).

---

## 11. SG-BRAND-04 — Milestone 06–08 Checkpoint & Client Requirement Backlog (`2026-12-13`)

### Independent Visual Acceptance Summary (`SG-BRAND-02` & `SG-BRAND-03`)
- **Main Logo & Brand Identity**: `ACCEPTED`
- **Desktop FrontEnd**: `ACCEPTED`
- **Mobile FrontEnd**: `ACCEPTED WITH KNOWN LIMITATIONS`
- **Back Office Desktop**: `ACCEPTED`
- **Back Office Mobile**: `ACCEPTED WITH KNOWN LIMITATIONS`
- **Artwork Image Rendering**: `ACCEPTED` (`V01`: PASS — 13/13 loaded)
- **Contact Textarea**: `ACCEPTED` (`V03`: PASS)
- **Homepage Events Contrast**: `ACCEPTED` (`V08`: PASS — default contrast; interactive states verified by Antigravity)
- **Social Media Settings**: `FUNCTIONAL ACCEPTANCE PASSED` (`V02`: PASS at 390px; lower buttons at 320px not independently visible in supplied screenshot)
- **Artist Profile Multimedia**: `VISUAL ACCEPTANCE PASSED, PENDING MANUAL TC-P04` (`V06`: PASS; `V07`: VISUAL PASS)
- **Website Settings Mobile Overflow**: `V04`: PASS
- **Artists Management Mobile Table**: `V05`: Right-side Table Actions visible; left-side columns not independently evidenced

### Milestone Checkpoint Status
- **Milestone 01–05**: Preserved (`COMPLETED`)
- **Milestone 06 (Artist Profile & Multimedia Management)**: `IMPLEMENTED — CHECKPOINTED — PENDING MANUAL TC-P04` (Known Limitations: Multiple Gallery Upload 3+ images `PENDING`; IndexedDB/localStorage Demo Persistence Only; Back Office Artist Form at 320px Known Minor Clipping; Vimeo External Playback `NOT VERIFIED`; Production Authentication & Database `NOT IMPLEMENTED`)
- **Milestone 07 (Social Media Integration & Website Settings)**: `COMPLETED WITH KNOWN LIMITATIONS — PROTOTYPE` (Official Social Media URLs waiting for gallery owner confirmation)
- **Milestone 08 (Main Logo & Brand Identity Enhancement)**: `ACCEPTED WITH KNOWN LIMITATIONS — CLIENT DEMO READY`
- **Milestone 09–17**: `RECORDED — NOT STARTED` (Single Source of Truth: [`docs/CLIENT-REQUIREMENTS-BACKLOG.md`](CLIENT-REQUIREMENTS-BACKLOG.md))

### Overall Readiness & Next Step
- **Client Demo Readiness**: `YES`
- **Production Readiness**: `NOT APPROVED`
- **CodeIgniter Migration**: `NOT STARTED` (`Prototype First, CI4 Later`)
- **Recommended Next Task**: `SG-COPY-01` — Milestone 09 Naming & Editorial Corrections (`Sansai`, Spaces CTA, Journal Heading) — **Do not start until instructed**.

---

## 12. SG-COPY-01 / SG-COPY-02 — Milestone 09: Sansai Naming Standard & Editorial Corrections (`2026-12-13`)

- **Milestone 09 Status**: `ACCEPTED WITH KNOWN LIMITATIONS` (Closeout Commit on `main`)
- **REQ-09-01 (Sansai Naming Standard)**: Updated `San Sai` -> `Sansai`, `San Sai Art Space` -> `Sansai Art Space`, `SAN SAI ART SPACE` -> `SANSAI ART SPACE` across Public FrontEnd (`22` HTML files), `FrontEnd/assets/js/data.js`, `FrontEnd/assets/js/main.js`, and Back Office (`dashboard.html`, `manage-customers.html`, `manage-exhibitions.html`).
  - **Protected Exceptions Preserved**: `sansai.html` URL/IDs, `San Sai District, Chiang Mai 50210, Thailand` (`contact.html`), Legal body text (`privacy-pdpa.html`, `terms-of-sale.html` — Cart Drawer & Footer normalized only), embedded signage in Base64 photographs, and Google Maps embed URLs.
- **REQ-09-02 (Spaces CTA)**: Updated `FrontEnd/spaces.html` CTA from `Visit microsite` to `Visit this Space` (renders `VISIT THIS SPACE` via CSS, navigates to `sansai.html`).
- **REQ-09-03 (Journal Heading)**: Updated `FrontEnd/journal.html` and `FrontEnd/assets/js/main.js` so `#journal h2` consistently displays `Art and way of life` in all states.
- **Targeted Verification (`SG-COPY-02`)**:
  - **TC-COPY-04 (Wine Mode Regression — Browser Test)**: `PASS` (`0` console errors across State A Wine OFF -> 5 filters, State B Wine ON before Age Gate -> 5 filters, State C Wine ON after Age Gate 20+ -> 6 filters including `WINE` & Wine article; Wine Online Sales remains Disabled; Heading remains `Art and way of life` in all 3 states; defaults restored).
  - **TC-COPY-05 (Storage Normalization — Unit Test + Code Inspection)**: Refined `normalizeSansaiDisplay()` in `FrontEnd/assets/js/main.js` to an exact-match `LEGACY_SANSAI_MAP` (in-memory display only, does not overwrite `localStorage`); Node.js unit test `7/7 PASS` (normalizes legacy seed strings; preserves user-edited free text, `San Sai District`, IDs, slugs, and `mediaId`s). *(Browser runtime seeding of legacy `THE_SPACE_CATALOG_V1` not separately executed in SG-COPY-02.)*
  - **Integrity**: Artwork Base64 `30/30` Identical; Logo `3/3` Unchanged.
- **Review Package**: `Review/SG-COPY-01/` & `Review/SG-COPY-01-REVIEW.zip` (ignored by Git).
- **Preserved Status**: Manual `TC-P04` remains `PENDING`; Milestone 10–17 remain `RECORDED — NOT STARTED`.
- **Recommended Next Task**: `SG-ARTIST-01` — Milestone 10: Artists Directory (do not start until instructed).

---

## 13. SG-ARTIST-01 – SG-ARTIST-09 — Milestone 10: Public Artists Directory & Catalogue Integration (`2026-12-13`)

- **Milestone 10 Status**: `COMPLETED — CLIENT DEMO READY` (Local Closeout Commit on `main`)
- **SG-ARTIST-03 Single Artist Layout Correction (`2026-12-13`)**:
  - Updated `FrontEnd/assets/css/style.css` (`.artists-grid--single` Editorial Horizontal Layout: `240×320px` `3:4` portrait on left, artist details + `VIEW PROFILE →` CTA on right above the fold at `1366×768`; vertical stack on mobile `<= 600px`; 3-col grid preserved for `>= 2` artists).
  - Verified `getBoundingClientRect()` at `1366×768` (`scroll = 0`): `innerWidth=1366`, `innerHeight=768`, `scrollWidth=1351`, all card elements `bottom <= 683.30 < 768` (`0` overlap, `0` overflow, `0` console errors).
  - Review Package: `Review/SG-ARTIST-03/` (`4` PNGs + `REVIEW-SUMMARY.md` + `SCREENSHOT-INDEX.md` + `MANUAL-ACCEPTANCE-CHECKLIST.md`) & `Review/SG-ARTIST-03-REVIEW.zip`.
- **Manual Acceptance Pending**:
  - Milestone 10 (`TC-AF01`–`TC-AF04` Portrait Integration): `PENDING MANUAL ACCEPTANCE`
  - Milestone 06 (`TC-P04` Multi-image Gallery Upload): `PENDING MANUAL ACCEPTANCE`
- **SG-ARTIST-04 Manual Evidence Review & Corrective Actions (`2026-12-13`)**:
  - **Manual Evidence Confirmed** (Owner 10 screenshots): Portrait Upload & Preview, Save, Thai Metadata, Draft/Published Profile, Portrait in Directory & Profile, Single Gallery Upload & Caption, Website/IG Links, Adaptive Selector, Dynamic Shop Heading, Artist Filtering & All Artists View.
  - **Corrective Action A03 (`FrontEnd/shop.html`, `FrontEnd/assets/js/main.js`)**: Multi-Artist Copyright Attribution (`Images © Narongchai Pratummat.` shown only when all displayed artworks share that confirmed credit; neutral `Image credits are provided where available.` otherwise; Product Modal `#pmArtist` & Fullscreen `fsCaption` use actual `w.artistName`) — `PASS`.
  - **Corrective Action A04 (`BackEnd/artist-form.html`)**: Fixed `const isNew` -> `let isNew` and dynamically updated `#form-page-heading` (`Edit Profile — [Name]`) + `document.title` after successful save (supports Thai/Unicode, preserves `id` & `slug`, no update on save failure) — `PASS`.
  - **Corrective Action A05 (`BackEnd/artist-form.html`, `THE_SPACE_VIDEO_SERVICE`)**: Added unsaved video input warning when clicking `Save Artist Profile` without clicking `+ Add / Update Video Link`; verified `parseVideoUrl()` for `youtube.com/watch`, `youtu.be`, `youtube.com/shorts`, `vimeo.com` (7/7 Unit Test `PASS`) and click-to-load embed rendering on `1366×768` & `390×844` — `PASS`.
  - **Remaining Manual Acceptance (`PENDING`)**: `TC-AF02` (Portrait Replacement & Reload Persistence), `TC-AF03` (Invalid Media ID), `TC-AF04` (Unpublish & Media Retention), `TC-P04` (Multi-image Gallery Upload 3+), Actual YouTube Shorts Playback.
  - **Review Package**: `Review/SG-ARTIST-04/` (`7` PNGs + `4` MDs) & `Review/SG-ARTIST-04-REVIEW.zip`.
- **SG-ARTIST-05 Manual Acceptance Failure Recovery (`2026-12-13`)**:
  - **Artist Photo Gallery (`BackEnd/artist-form.html`, `FrontEnd/artist.html`)**: Fixed `galleryRenderSeq` async race, per-file upload error handling, immediate `displayOrder` sort/render, `Draft / Hidden` badge, Draft Preview unpublished indicator, and `Unavailable` image fallback. Browser `DataTransfer` + IndexedDB tests: `TC-FIX-01`, `02`, `03`, `04`, `05`, `07`, and `390×844` Mobile **PASS**; `TC-FIX-06` (Replace) & `TC-FIX-08` (Invalid ID) **BLOCKED** by MCP `evaluate_script` timeout.
  - **Artwork Image Management (`BackEnd/manage-arts.html`, `FrontEnd/assets/js/main.js`)**: Wired `#art-main-file` & `#art-extra-files` to `THE_SPACE_MEDIA_DB`, removed `I.dusk` building fallback (using neutral artwork SVG), added `#pmExtraImages` hydration on `shop.html`/`#pm`, and added `resetArtForm()` to prevent duplicate records on edit (`TC-FIX-10` **PASS**; `TC-FIX-09`, `TC-FIX-11` **BLOCKED** by MCP file upload restriction).
  - **Exhibition Consistency**: Verified `getActiveExhibitingIds(cat)` union & unpublish behavior in Unit Test and Chrome Runtime (`TC-FIX-12`, `TC-FIX-13` **PASS**); logged Exhibition Edit/Remove/Reorder/Archive Gap Analysis in `docs/CLIENT-REQUIREMENTS-BACKLOG.md`.
  - **Review Package**: `Review/SG-ARTIST-05/` (`12` PNGs + `5` MDs; `08`, `10` missing due to blocker) & `Review/SG-ARTIST-05-REVIEW.zip`.
  - **Status**: Milestone 06 & Milestone 10 remain `PENDING ACCEPTANCE` (uncommitted on `052c964`).
- **SG-ARTIST-06 Gallery Order Integrity & Shared Back Office Save Feedback (`2026-12-13`)**:
  - **Corrective Action A06 — Shared Back Office Dialog Service (`window.THE_SPACE_ADMIN_UI`)**: Implemented `showSuccess`, `showError`, `showWarning`, `confirm`, and `setSaving` in `BackEnd/assets/js/admin-main.js` & `BackEnd/assets/css/admin-style.css` (`role="dialog"` / `alertdialog`, focus trap, focus return, `Escape` handling, responsive `max-width: min(460px, calc(100vw - 24px))`). Integrated across `artist-form.html`, `manage-artists.html`, `manage-arts.html`, `manage-exhibitions.html`, and `website-settings.html` (`manage-customers.html` preserved as mockup-only without fake save success dialogs).
  - **Corrective Action A07 — Gallery Display Order Integrity (`window.THE_SPACE_GALLERY_UTILS`)**: Implemented `normalizeGalleryOrder`, `moveGalleryItem`, and `setGalleryItemOrder` in `FrontEnd/assets/js/main.js` and integrated into `normalizeArtistRecord()`, `BackEnd/artist-form.html`, and `FrontEnd/artist.html`. Enforces contiguous `1..N` `displayOrder` and deterministic stable sort for legacy `3,3,3` / `2,3,3` data (in-memory on load, persisted on Save).
  - **Verification**: Browser Batch A (`1366x768`, `768x1024`, `390x844`, `320x568`) **PASS** (`0` console errors, `7` screenshots `01, 03, 08–12` captured); Node.js behavioral tests for `TC-SAVE-05/06` (simulated storage failure + rollback + retry without duplicates) and `TC-ORDER-01..10` (`3,3,3 -> 1,2,3`, `2,3,3 -> 1,2,3`, `moveGalleryItem`, `setGalleryItemOrder`, remove/metadata preservation) **PASS**; interactive browser file-upload gallery screenshots (`04`–`07`) remain `BLOCKED` by Chrome DevTools MCP `upload_file` restriction (pending Owner Manual Acceptance).
  - **Review Package**: `Review/SG-ARTIST-06/` (`7` PNGs + `6` MDs) & `Review/SG-ARTIST-06-REVIEW.zip`.
  - **Status**: Milestone 06 & Milestone 10 remain `PENDING ACCEPTANCE` (uncommitted on `052c964`).
- **SG-ARTIST-07 Catalogue Data Integrity, Artist Gallery Media Linking & Artwork Image Management (`2026-12-13`)**:
  - **A08 Artist Name Synchronization**: Added `resolveCartArtistName()` & `artistId` persistence in Cart (`FrontEnd/assets/js/main.js`), dynamic artist resolution in `FrontEnd/checkout.html`, and catalog-backed artwork rendering in `FrontEnd/exhibition-detail.html` (`TC-LINK-01` **PASS** in Browser & Unit Test).
  - **A09 Artist Gallery to Artwork Linking & Shared Media Integrity**: Added `Create Artwork from Image` & `Link to Existing Artwork` (`Main Image`, `Additional Image`, `Wide View`, `Detail View`) in `BackEnd/artist-form.html`, `Select from Artist Gallery` + `?action=createFromGallery` Draft pre-fill + artist-change warning in `BackEnd/manage-arts.html`, and extended `THE_SPACE_MEDIA_DB.isMediaReferenced()` to protect `artworks[].mainMediaId` & `additionalImages` (`TC-LINK-03`, `04`, `07`, `09` **PASS**).
  - **A10 Artist-specific Series Filter**: Updated `filt()` and `initAdaptiveShop()` in `FrontEnd/assets/js/main.js` to exclude empty series and reset `#sF` to `All` when switching artists (`TC-LINK-02` **PASS** in Browser & Unit Test).
  - **A11 Artwork Image Management**: Added `MISSING_MEDIA_SVG` / `MISSING_ART_SVG` neutral placeholders, expanded `#art-theme` options (`Material & Form`, `Lanna Geometry`, `Contemporary`), and verified `manage-arts.html` save & mobile `390x844` (`TC-LINK-12`, `17`, `18` **PASS**; native file picker upload `TC-LINK-11` & linked public render `07, 08, 10, 11, 12, 14, 15` pending Owner Manual Acceptance).
  - **Review Package**: `Review/SG-ARTIST-07/` (`8` PNGs + `6` MDs) & `Review/SG-ARTIST-07-REVIEW.zip`.
  - **Status**: Milestone 06 & Milestone 10 remain `PENDING ACCEPTANCE` (uncommitted on `052c964`).
- **SG-ARTIST-08A & SG-ARTIST-08B Automated E2E Acceptance Testing (`2026-12-13`)**:
  - **Checklist Set 1 (`SG-ARTIST-08A`, `TC-E2E-01` – `TC-E2E-10`)**: **10/10 PASS** via `playwright-core@1.66.0` (`Chrome 159.0.8154.58`) with `setInputFiles()` on 3 fixtures (`Review/SG-ARTIST-08A/fixtures/`), verified SHA-256 Blob match (`1f5041a144be...`) across Gallery -> IndexedDB -> `DA2-01` Link -> Artwork Editor -> Public Shop -> Product Detail Modal -> Fullscreen Viewer -> Reload & New Tab (`14/14` PNGs + `Review/SG-ARTIST-08A-REVIEW.zip`). Fixed mobile table/grid overflow in `BackEnd/manage-arts.html`.
  - **Checklist Set 2 (`SG-ARTIST-08B`, `TC-NATIVE-01` – `TC-NATIVE-14`)**: **14/14 PASS** via `playwright-core` (`launchPersistentContext` in isolated temp profile), verifying native Main & simultaneous 2 Additional Image uploads, `Saved successfully` dialog, Metadata-only edit (`#art-description`), Main Image replacement (`52157544b056...`), Additional Image Reorder/Unpublish/Republish/Remove, Page Reload & Browser Process Restart persistence, Input Validation & Simulated Storage Failure (`__THE_SPACE_SIMULATE_STORAGE_FAIL`), Responsive `320×568`–`1366×768` (`0` overflow), and Regression (`0` Page Errors, `0` App Console Errors) (`22/22` PNGs + `Review/SG-ARTIST-08B-REVIEW.zip`). Fixed `Selected Artworks` hydration in `FrontEnd/artist.html` and `320px` wrapping in `BackEnd/manage-arts.html`.
  - **Remaining Acceptance**: Checklist Set 3 (`SG-ARTIST-08C` — Shared Media Referential Integrity live browser E2E); Milestone 06 & Milestone 10 remain `PENDING ACCEPTANCE` (not committed).
- **SG-ARTIST-08C Shared Media Referential Integrity & Lifecycle Acceptance Testing (`2026-12-13`)**:
  - **Checklist Set 3 (`TC-MEDIA-01` – `TC-MEDIA-18`)**: **18/18 PASS** via `playwright-core@1.66.0` (`Chrome 159.0.8154.58`), verifying Shared Media Setup, Gallery Unpublish Independence, Gallery Replace/Remove preserving Artwork Blobs, Artwork Main/Additional Replace/Remove, Multi-artwork Shared Reference, Draft/Hidden Reference Protection, Orphan Audit (`auditMediaReferences()`), Cancel & Storage Failure Rollback, Cross-tab Referential Safety (`loadedUpdatedAt` conflict guard), Missing Media SVG Fallback, Browser Restart Persistence, Responsive `320×568`–`1366×768`, and Regression (`22/22` PNGs + `Review/SG-ARTIST-08C-REVIEW.zip`).
  - **Combined E2E Acceptance**: Set 1 (`10/10`) + Set 2 (`14/14`) + Set 3 (`18/18`) = **42/42 PASS** (`0` Page Errors, `0` App Console Errors).
  - **Readiness**: Ready for Independent Final Acceptance & `SG-ARTIST-09` Closeout (Milestone 06 & Milestone 10 remain `PENDING ACCEPTANCE` until final sign-off; not committed).
- **SG-ARTIST-09 Final Regression, Independent Acceptance & Local Git Closeout (`2026-12-13`)**:
  - **Final Regression (Same Source State)**: Set 1 (`TC-E2E-01`–`10`: **10/10 PASS**), Set 2 (`TC-NATIVE-01`–`14`: **14/14 PASS**), Set 3 (`TC-MEDIA-01`–`18`: **18/18 PASS**), Targeted Verification (`F02`–`F06` + Existing Feature Regression: **6/6 PASS**).
  - **Final Acceptance**: Milestone 06 = `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE`; Milestone 10 = `COMPLETED — CLIENT DEMO READY`; Production Readiness = `NOT APPROVED`.
  - **Additional Requirements Registered (`RECORDED — NOT STARTED`)**: `SG-ARTIST-10` (Artist Profile Commerce Integration) & `SG-PAYMENT-01` (Configurable Payment Methods) in `docs/CLIENT-REQUIREMENTS-BACKLOG.md`.
  - **Review Package**: `Review/SG-ARTIST-09/` & `Review/SG-ARTIST-09-REVIEW.zip`.
  - **Recommended Next Task**: `SG-ARTIST-10` — Artist Profile Commerce Integration (do not start until instructed).
- **SG-ARTIST-10 Artist Profile Commerce Integration & Shared Product Detail Modal (`2026-12-13`, Uncommitted on `562244a`)**:
  - **Shared Modal & Artist Profile Integration**: Updated `FrontEnd/artist.html`, `FrontEnd/shop.html`, `FrontEnd/assets/js/main.js`, and `FrontEnd/assets/css/style.css` so clicking/activating any `Selected Artworks` card on `artist.html` opens the Shared Product Detail Modal (`#pm`, `openArt(id)`) in-place without changing URL or scroll position.
  - **Commerce Rules, Accessibility & Deduplication**: Added `isArtworkCartEligible()` (with click-time revalidation), `closeArtModal()` with focus restoration, nested `Escape` handling (`#art-fullscreen-modal` before `#pm`), keyboard `Enter`/`Space` on `.art` cards, conditional `#pmVideoBtn` (hidden when no valid video exists), deduplicated `#pmZoomHint`, top-level `MISSING_MEDIA_SVG` fallback, and responsive modal CSS (`320px`–`1920px`).
  - **Verification**: Playwright E2E (`TC-PC01` – `TC-PC20`) **20/20 PASS** + `SG-ARTIST-09` Regression (`F02`–`F06`, `REG`) **6/6 PASS** (`0` Page Errors, `0` App Console Errors); `30/30` Base64 & `3/3` Logo intact.
  - **Review Package**: `Review/SG-ARTIST-10/` (`14` PNGs + `5` MDs + `SOURCE-FINGERPRINT.json` + `e2e-artist-commerce.mjs` + `e2e-results.json` + `execution.log`) & `Review/SG-ARTIST-10-REVIEW.zip`.
  - **Status**: `PENDING INDEPENDENT ACCEPTANCE` (Not committed; `SG-PAYMENT-01` & `SG-JOURNAL-01` remain `RECORDED — NOT STARTED`; Production Readiness: `NOT APPROVED`).
- **SG-ARTIST-11 Targeted Corrective Actions, Final Commerce Acceptance & Closeout (`2026-12-13`)**:
  - **`PC-F01` Cart & Checkout Artwork Image Integrity**: Added `resolveCartItemMediaInfo()`, `addArtworkToCart()`, and `hydrateCatalogMediaImages()` in `FrontEnd/assets/js/main.js` (`upd()`) and `FrontEnd/checkout.html` (`renderCheckoutItems()`, `handleOrderSubmit()`), resolving `mainMediaId` from `THE_SPACE_CATALOG_SERVICE` by `artwork.id` without storing `blob:` URLs in `localStorage`.
  - **`PC-F05` & `PC-F06` Race & Focus Guards**: Added `pmOpenSeq` async race guard in `openArt(id)` and `Tab`/`Shift+Tab` focus trap inside `#pm`.
  - **Final Verification**: `TC-CLOSE-01`–`12` (**12/12 PASS**, 5-point image SHA-256 `fb05936f7dbd...` verified across Artist Profile, Shop, Modal, Cart Drawer, Checkout), `TC-PC01`–`20` (**20/20 PASS**), `SG-ARTIST-09` Regression (**6/6 PASS**), `SOURCE-FINGERPRINT.json` 100% unchanged, `30/30` Base64 & `3/3` Logo intact.
  - **Review Package**: `Review/SG-ARTIST-11/` & `Review/SG-ARTIST-11-REVIEW.zip`.
  - **Status**: `REQ-ARTIST-10` = `COMPLETED — CLIENT DEMO READY` (Local Closeout Commit `20cf2a4` on `main`, accepted with known test limitations on external video playback; `SG-JOURNAL-01` remains `RECORDED — NOT STARTED`; Production Readiness: `NOT APPROVED`).
- **SG-PAYMENT-01 Configurable Payment Methods & Bank Transfer Settings (`2026-12-13`, Uncommitted on `20cf2a4`)**:
  - **Commerce Preflight**: Initial preflight caught `checkout.html` checking `getShopArtworks()` instead of `isArtworkCartEligible()` (`Sold`/`Reserved` works); fixed in `FrontEnd/checkout.html` & `FrontEnd/assets/js/main.js`, re-run `PREFLIGHT-4.1`–`4.5` **5/5 PASS**.
  - **Shared Payment Settings (`THE_SPACE_SITE_SETTINGS_V1.payment`)**: Extended `THE_SPACE_SETTINGS_SERVICE` with `creditDebitCard`, `paypal`, `stripeCheckout`, `bankTransfer` (`currency: 'USD'`, `integrationEnabled: false`, default 3 ON / Bank Transfer OFF), `resetPaymentSettings()` preserving Wine & Social settings, and live `syncRuntimePaymentConfig()` + cross-tab `storage` sync.
  - **Back Office & Public UI**: Added Payment Method Settings + Bank Transfer configuration + Live Display Preview + `Configuration Incomplete` warning + `THE_SPACE_ADMIN_UI` dialogs in `BackEnd/website-settings.html`; updated `renderPaymentMethodCards()` in `FrontEnd/assets/js/main.js` & `FrontEnd/checkout.html` for 0–4 enabled methods, Contact Gallery fallback, escaped Bank Transfer preview notice, and disabled-method submit protection.
  - **Verification**: `TC-PAY-01`–`TC-PAY-24` (**24/24 PASS**), `SG-ARTIST-11` (`12/12 PASS`), `SG-ARTIST-10` (`20/20 PASS`), `0` Page Errors, `0` App Console Errors, `0` App 404s, `0` External Payment Requests, `30/30` Base64 & `3/3` Logo intact.
  - **Review Package**: `Review/SG-PAYMENT-01/` (`15` PNGs + `9` MDs + `SOURCE-FINGERPRINT.json` + scripts + JSON/logs) & `Review/SG-PAYMENT-01-REVIEW.zip`.
  - **SG-PAYMENT-02 Findings Resolution & Final Acceptance (`2026-12-13`)**:
    - Resolved `PAY-F01`–`PAY-F06`: fixed `_syncInvalidatedPm` cross-tab selection notice in `FrontEnd/assets/js/main.js`, added latest-catalogue stale-price & eligibility checks (`getLatestCatalogArtwork`, `getEffectiveCartItemPrice`, `hasPriceChanged`) and Bank Transfer prototype confirmation notice in `FrontEnd/checkout.html`, and refined `.pay-card.selected` vs `:focus-within` in `FrontEnd/assets/css/style.css`.
    - Verified `TC-PAY-F01`–`TC-PAY-F12` (**12/12 PASS**, `17` distinct screenshots), Commerce Preflight (**5/5 PASS**), `TC-PAY-01`–`24` (**24/24 PASS**), `TC-PC01`–`20` (**20/20 PASS**), `TC-CLOSE-01`–`12` (**12/12 PASS**), `0` app errors, `0` external payment requests, `30/30` Base64 & `3/3` Logo intact, Default Configuration restored.
    - Review Package: `Review/SG-PAYMENT-02/` & `Review/SG-PAYMENT-02-REVIEW.zip`.
  - **Status**: `REQ-PAYMENT-01` = `COMPLETED — CLIENT DEMO READY — PROTOTYPE` (`SG-PAYMENT-02` Commit `ba26cd9` on `main`; `SG-PAYMENT-02A` Acceptance Evidence Completed with `PF-R01`–`PF-R04` `PASS` & 0 application defects; CodeIgniter 4 Migration: `NOT STARTED`; Production Readiness: `NOT APPROVED`).
- **Milestone 11 — Journal & Social Sharing (`SG-JOURNAL-01` – `SG-JOURNAL-03`)**:
  - **Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE` (`919b83d` on `main`; Browser-local `localStorage` `THE_SPACE_JOURNAL_V1` + `IndexedDB` `THE_SPACE_MEDIA_DB` Prototype only; Production Readiness: `NOT APPROVED`).
  - **SG-JOURNAL-03 Verification & Fixes**: Fixed `moveGalleryItem(additionalImages, item.imageId, dir)` in `BackEnd/journal-form.html` and `$('homeJ')` overwrite in `FrontEnd/assets/js/main.js`; verified `TC-JR01`–`TC-JR12` (**12/12 PASS**, zero DOM injection), `SG-JOURNAL-01` (`25/25 PASS`), `SG-JOURNAL-02` (`12/12 PASS`), `SG-ARTIST-08C` (`18/18 PASS`), `SG-ARTIST-11` (`12/12 PASS`), `SG-PAYMENT-02` (`12/12 PASS`), `30/30` Base64 & `3/3` Logo intact.
  - **Review Packages**: `Review/SG-JOURNAL-01-REVIEW.zip`, `Review/SG-JOURNAL-02-REVIEW.zip`, `Review/SG-JOURNAL-03-REVIEW.zip`.
- **Milestone 12 — Artwork Embedded Video Integration (`SG-PRODUCT-01`, `SG-PRODUCT-02`, `SG-PRODUCT-02A`)**:
  - **Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE` (`2d5ea84` on `main`; Production Readiness: `NOT APPROVED`; CI4 Migration: `NOT STARTED`).
- **SG-PRODUCT-03, SG-PRODUCT-04 & SG-PRODUCT-04A — Artwork Data, Media Integrity & Conditional Content Rendering**:
  - **Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE` (`Production Readiness: NOT APPROVED`; CI4 Migration: `NOT STARTED`).
  - **Fixes**:
    - `AC-F01` (`FrontEnd/enquiry.html`, `FrontEnd/assets/js/main.js`): Removed hardcoded `nvzstBoLmDU` video fallback, switched to click-to-load `THE_SPACE_VIDEO_SERVICE.parseVideoUrl()`, hid empty optional metadata rows/descriptions, blocked invalid/draft/unpublished fallback to `NP-01`, and removed dangling `' · '` separators in artwork cards (`ac`).
    - `AC-F02` (`BackEnd/artist-form.html`, `FrontEnd/enquiry.html`): Added computed `Not linked to artwork` / `Linked as Main Image` / `Linked as Additional Image` badges per gallery item, added `mainMediaId` + `additionalImages` IndexedDB hydration on `enquiry.html`, and verified 7-surface image SHA-256 identity.
  - **SG-PRODUCT-04 (`AC-R01`–`AC-R10`)**: Removed truthiness defaults (`'Mixed media'`, `'60 × 80 cm'`, `'2026'`, `'Contemporary'`) in `BackEnd/manage-arts.html`, added `#art-theme` empty option and `resetArtForm()`/`populateEditForm()` explicit-clear handling, omitted empty `w.s` `<br><small>` in Cart Drawer (`FrontEnd/assets/js/main.js`), and verified `TC-ACR01`–`TC-ACR14` (`14/14 PASS`, `17` PNGs, `24/24` 8-checkpoint SHA-256 matches, `0` app errors) + **13/13** Regression Suites `EXIT 0` (`SOURCE-FINGERPRINT-COMPARISON.json`: `49/49` identical; `e2e-product-closeout.mjs` serves as corrected equivalent for `SG-PRODUCT-03`).
  - **SG-PRODUCT-04A (`AC-F01`–`AC-F06`)**: **6/6 PASS** (`0` source edits, `SOURCE-FINGERPRINT-COMPARISON.json`: `49/49` match, `0` mismatches vs `SG-PRODUCT-04`), verifying combined image+video+metadata (`DA2-01` Fixture A), video removal & whitespace-only conditional rendering, representative legacy catalog compatibility, media replacement save failure & retry without duplicates, `NP-01`–`NP-13` isolation, TBC/USD/Wine/Payment defaults, `30/30` Base64 & `3/3` Logo intact, and `0` app/network/payment errors.
  - **Known Limitations**: Owner Browser Data Verification: `OWNER DATA VERIFICATION PENDING` (diagnostic in `Review/SG-PRODUCT-04/OWNER-BROWSER-DIAGNOSTIC.md`); External Video Playback: `NOT VERIFIED — EXTERNAL PROVIDER`; Production Readiness: `NOT APPROVED`.
  - **Review Packages**: `Review/SG-PRODUCT-03-REVIEW.zip`, `Review/SG-PRODUCT-04-REVIEW.zip`, `Review/SG-PRODUCT-04A-REVIEW.zip`.
  - **Implementation**: Inline expandable `#pmVideoSection` inside Shared Product Detail Modal (`#pm`) in `FrontEnd/assets/js/main.js` & `FrontEnd/assets/css/style.css` (shared across `shop.html`, `artist.html`, and all pages using `#pm`), strict `THE_SPACE_VIDEO_SERVICE.parseVideoUrl()` validation (YouTube Watch, `youtu.be`, YouTube Shorts, Vimeo; 16:9 Landscape & 9:16 Vertical Shorts, click-to-load, no autoplay, `Hide Video`, cleanup on artwork switch & modal close), immediate scroll alignment (`scrollIntoView({ behavior: 'auto', block: 'start' })`) and mobile-landscape frame sizing (`max-height: 56vh`), and `BackEnd/manage-arts.html` Video URL / Title / Preview / Remove controls.
  - **SG-PRODUCT-02 Verification (`PV-F01`–`PV-F08`)**: `13/13` targeted cases & `19/19` distinct SHA-256 screenshots **PASS** (Desktop `1366x768`, Mobile `390x844`, Mobile Landscape `844x390`, YouTube Shorts, Artist Profile, Vimeo E2E workflow, Cart Drawer slide-in + Checkout USD, Complete lifecycle + `Tab`/`Shift+Tab` focus trap, `Sold`/`Non-Shop`/`Draft`/`2-Artist` isolation, full before/after metadata snapshot, `0` page errors, `0` non-favicon HTTP errors).
  - **Final Regression (Same Source State — `SOURCE-FINGERPRINT.json` 49/49 match)**: `SG-PRODUCT-01` (`20/20`), `SG-PRODUCT-02` (`13/13`), `SG-ARTIST-10` (`20/20`), `SG-ARTIST-11` (`12/12`), `SG-JOURNAL-03` (`12/12`), `SG-PAYMENT-02` (`12/12`) — **6/6 Suites PASS**; `30/30` Base64 & `3/3` Logo intact; External Video Playback: `NOT VERIFIED`.
  - **Review Packages**: `Review/SG-PRODUCT-01-REVIEW.zip` and `Review/SG-PRODUCT-02/` (`19` PNGs + reports + `SOURCE-FINGERPRINT.json` + `NETWORK-ERROR-AUDIT.json` + `SCREENSHOT-SHA256-MANIFEST.json`) & `Review/SG-PRODUCT-02-REVIEW.zip`.
- **Milestone 15 — Order & Payment Management (`SG-ORDER-01`, `SG-ORDER-02`, `SG-ORDER-03`)**:
  - **Status**: `ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE` (`Production Readiness: NOT APPROVED`; CI4 Migration: `NOT STARTED`).
  - **SG-ORDER-03 Closeout (`ORD-F01`–`ORD-F08`)**: Reconciled Payment Regression (`e2e-payment-revised.mjs` `3/3` PASS), updated `FrontEnd/checkout.html` to `Print Purchase Request` + prototype disclaimer, added disabled action explanations & `#ord-detail-modal` keyboard focus trap in `BackEnd/manage-orders.html`, clarified `BackEnd/dashboard.html` Customer card (`Demo Sample Data (18) + Live Subscribers`), verified `manage-arts.html` manual reservation bypass rejection, verified integer-cent financial rules & multi-key rollback (`50/50` source fingerprint match), and delivered `RELEASE-DEPENDENCY-HANDOVER.md` + `Review/SG-ORDER-03-REVIEW.zip`.
- **Approved Roadmap (`Prototype First, CI4 Later`)**:
  1. `SG-MEDIA-01A-R1` — Architecture Corrections (`COMPLETED`, [`docs/SG-MEDIA-01A-ARCHITECTURE-PROPOSAL.md`](SG-MEDIA-01A-ARCHITECTURE-PROPOSAL.md))
  2. `SG-MEDIA-01A.1` — Customer Management Implementation & Integration (`COMPLETED`, [`docs/SG-MEDIA-01A-IMPLEMENTATION-REPORT.md`](SG-MEDIA-01A-IMPLEMENTATION-REPORT.md))
  3. `SG-MEDIA-01A.1A` — Targeted Integrity Verification, Test Coverage Correction & Regression Closure (`COMPLETED`, `Review/SG-MEDIA-01A.1A-REVIEW.zip`)
  4. `SG-MEDIA-01A.1B` — Critical Transaction Integrity Hotfix & Acceptance Closure (`COMPLETED`, `Review/SG-MEDIA-01A.1B-REVIEW.zip`)
  5. `SG-MEDIA-01A.1C` — Prototype Data Safety Simplification & Final Integrity Closure (`COMPLETED`, `Review/SG-MEDIA-01A.1C-REVIEW.zip`)
  6. `SG-MEDIA-01A.1D` — Bounded Catalogue Writer Enforcement & Final Evidence Correction (`COMPLETED`, `Review/SG-MEDIA-01A.1D-REVIEW.zip`, `14/14` regression PASS, `47` active + `4` excluded fingerprint, `30/30` Base64 & `3/3` Logo intact)
  7. `SG-MEDIA-01A.2` — Independent Acceptance & Closeout (`COMPLETED` @ `2691d58`, [`docs/SG-MEDIA-01A-FINAL-ACCEPTANCE.md`](SG-MEDIA-01A-FINAL-ACCEPTANCE.md), [`docs/SG-MEDIA-01A-KNOWN-LIMITATIONS.md`](SG-MEDIA-01A-KNOWN-LIMITATIONS.md))
  8. `SG-CMS-01` — Milestone 13: Content & Spaces Management (`IMPLEMENTED — PENDING INDEPENDENT ACCEPTANCE`, [`docs/SG-CMS-01-IMPLEMENTATION-REPORT.md`](SG-CMS-01-IMPLEMENTATION-REPORT.md), `Review/SG-CMS-01-REVIEW.zip`, `15/15` CMS checks PASS, `3/3` affected regression suites `EXIT 0`)
  9. `SG-PROD-01` — Production Architecture and CI4 Foundation *(immediate next task; target MVP deployment: Sunday, 20 December 2026; [`docs/PRODUCTION-MVP-ROADMAP.md`](PRODUCTION-MVP-ROADMAP.md))*
  10. `SG-PROD-02` — MySQL Schema, Migration and Data Access Services
  11. `SG-PROD-03` — FrontEnd and Back Office Integration
  12. `SG-PROD-04` — Production MVP Acceptance and Deployment Preparation
  13. Initial Production MVP Deployment (`2026-12-20`)
  14. Deferred: `SG-MEDIA-01B` (Milestone 16B: Central Media Library, includes `PA-01`), `SG-EVENT-01` (Milestone 14), `SG-NFC-01` (Milestone 17)
- **Gallery Owner UAT V1 Approval & Release Baseline (`2026-12-16`)**:
  - **Gallery Owner Approval**: `APPROVED` (`Client UAT V1: OWNER APPROVED`, Owner Approval Date: `2026-12-16`, Accepted Release Baseline: `50ca0b2`)
  - **Deployment Authorization**: `APPROVED BY GALLERY OWNER` (`Release/UAT-V1-FINAL/THE-COLLECTED-SPACE-UAT-V1.zip`)
  - **Actual Hosting Deployment**: `NOT INDEPENDENTLY VERIFIED`
  - **Actual Hosting Security**: `VERIFICATION PENDING`
  - **Production Architecture**: `NOT STARTED` | **Production Technical Readiness**: `NOT APPROVED`
- **SG-MEDIA-01A-R1 — Milestone 16A Architecture Corrections (`2026-12-16`)**:
  - **Status**: `MILESTONE 16A — ARCHITECTURE CORRECTED — PENDING FINAL INDEPENDENT ARCHITECTURE ACCEPTANCE` (`CM-A01`–`CM-A12` resolved; `0` FrontEnd/BackEnd application edits).
  - **Deliverables**: [`docs/SG-MEDIA-01A-ARCHITECTURE-PROPOSAL.md`](SG-MEDIA-01A-ARCHITECTURE-PROPOSAL.md) + `Review/SG-MEDIA-01A-R1/` (`12` docs + revised proposal) + `Review/SG-MEDIA-01A-R1-REVIEW.zip`.
- **SG-RELEASE-02 & SG-RELEASE-02A — Final Data Safety Hotfix & Restricted Client UAT V1 (`2026-12-14`)**:
  - **`REL-F01`–`REL-F08` & `REL-C01`–`REL-C05` Resolved**: Dual export modes (`Client UAT Export (Default)` excluding enquiries/orders/payments/legacy/bank/transient + orphan media exclusion + conflict detection without mutating `Reserved`/`Sold`, vs `Full Private Backup`), `settings_only` safe import preserving Catalogue/Journal/Orders/Media, unsupported partial import rejection, complete effective-state referential integrity (Journal Cover/Additional/OG & Custom Artwork Additional), post-import `auditMediaReferences()` rollback enforcement, whole-site Restricted UAT `.htaccess` template, structured responsive Data Portability UI (`320×568`–`1920×1080`), `SUBMIT PURCHASE REQUEST` checkout wording, and aligned `44`-file Deploy ZIP + Docs ZIP checksums.
  - **Verification (`TC-RC01`–`TC-RC08` & Targeted Regression)**: `8/8` `TC-RC` checks `PASS`; `5/5` targeted regression suites (`SG-RELEASE-02`, `SG-RELEASE-02A`, `SG-ARTIST-08C`, `SG-JOURNAL-03`, `SG-ORDER-03`) `EXIT 0` (`APPLICATION-SOURCE-FINGERPRINT.json` `51/51` identical); historical `SG-RELEASE-01` marked `SUPERSEDED`.
  - **Release Gate**: Application Package `READY`; Data Portability `READY`; Owner Browser Verification `PENDING`; Actual Hosting Security `PENDING`; Restricted Client UAT `CONDITIONAL GO`; Production Readiness `NOT APPROVED`.
- **REQ-10-01 (Main Navigation Artists)**: Added `Artists` (`artists.html`) between `Journal` and `Events` across `FrontEnd/components/header.html`, `FrontEnd/components/footer.html` (Explore), all `19` active FrontEnd HTML pages, and Mobile Hamburger Drawer (`main.js` cloning); `FrontEnd/artist.html` sets `Artists` as active navigation item.
- **REQ-10-02 (Public Artists Directory)**: Created `FrontEnd/artists.html` and responsive `.artists-grid` CSS (`3` cols Desktop, `2` cols Tablet, `1` col Mobile, `3:4` portrait aspect ratio, neutral initials placeholder fallback, `THE_SPACE_MEDIA_DB` hydration + Object URL cleanup, safe `textContent` rendering, empty state `"Artist profiles are currently being prepared."`, and cross-tab `storage` sync).
- **REQ-10-03 (Artist Directory Management & Profile Navigation)**:
  - `FrontEnd/artist.html`: Added `← Back to Artists` alongside `← Back to Shop`.
  - `BackEnd/manage-artists.html`: Added `View Artists Directory ↗`, explanatory banner (`Published artists appear in the public Artists directory. Show in Shop controls their eligibility for the artwork shop.`), `Directory: Visible/Hidden` status derived from `a.published`, and `View Public Profile ↗` for published artists only.
- **Directory vs Shop Eligibility**: Public Artists Directory uses `artist.published === true` (`getPublishedArtists()`), independent of `showInShop`; Public Shop Adaptive Artist Selector continues using `getEligibleShopArtists()`.
- **Verification (`TC-ARTIST-01`–`14`)**: `PASS` across `320×568`, `390×844`, `768×1024`, `844×390`, `1024×768`, `1366×768`, `1920×1080` (`0` console errors; `30/30` Base64 SHA-256; `3/3` Logo SHA-256).
- **Review Package**: `Review/SG-ARTIST-01/` (`10` PNGs + `REVIEW-SUMMARY.md` + `SCREENSHOT-INDEX.md` + `TEST-RESULTS.md`) & `Review/SG-ARTIST-01-REVIEW.zip`.
- **Preserved Status**: Milestone 01–09 preserved; Manual `TC-P04` remains `PENDING`; Milestone 11–17 remain `RECORDED — NOT STARTED`; Production Readiness: `NOT APPROVED`; CI4 Migration: `NOT STARTED`.
- **Recommended Next Milestone (after Independent Acceptance)**: `SG-JOURNAL-01` — Milestone 11: Journal & Social Sharing.
