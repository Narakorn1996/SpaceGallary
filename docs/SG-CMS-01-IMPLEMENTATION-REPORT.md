# SG-CMS-01 — Implementation Report (Content & Spaces Management)

**Project**: `THE-SPACE-GALLERY` (*The Collected Space*)  
**Git Baseline**: `2691d58` (`main`) | **Previous UAT V1**: `50ca0b2`  
**Status**: `MILESTONE 13 (SG-CMS-01) — IMPLEMENTED — PENDING INDEPENDENT ACCEPTANCE`  
**Production Readiness**: `NOT APPROVED` (Transitional HTML5 Prototype; CI4/MySQL Production MVP starts in `SG-PROD-01`)

---

## 1. Content & Spaces Service (`FrontEnd/assets/js/main.js`)
- Added `window.THE_SPACE_CMS_SERVICE` managing:
  - `THE_SPACE_CONTENT_V1`: `id`, `sectionKey`, `pageKey`, `label`, `eyebrow`, `title`, `body`, `heroMediaId`, `displayOrder`, `status` (`published` / `draft`), `isDefault`, `createdAt`, `updatedAt`.
  - `THE_SPACE_SPACES_V1`: `id`, `spaceNo`, `name`, `slug`, `theme`, `shortDescription`, `fullDescription`, `location`, `address`, `openingHours`, `contactPhone`, `contactEmail`, `lineHandle`, `heroMediaId`, `legacyImgKey`, `additionalMediaIds`, `displayOrder`, `open`, `status` (`published` / `draft`), `isDefault`, `createdAt`, `updatedAt`.
- **Single Authoritative Writer Policy**: All mutations (`saveContentSection`, `deleteContentSection`, `saveSpace`, `deleteSpace`, `resetCmsState`) run through `THE_SPACE_TX_COORDINATOR.runCoordinatedTransaction(...)`.
- **Media & Portability Integration**: `THE_SPACE_MEDIA_DB.auditMediaReferences()` and `THE_SPACE_PORTABILITY_SERVICE` (`exportBundle`, `importBundle`) include `THE_SPACE_CONTENT_V1`, `THE_SPACE_SPACES_V1`, and `cmsHero` / `spaceHero` / `spaceAdditional` media references.

## 2. Back Office UI
- [`BackEnd/manage-content.html`](../BackEnd/manage-content.html): Filterable content sections table, create/edit/preview/cancel/delete, `THE_SPACE_MEDIA_DB` image upload, Shared Admin Dialogs (`Save Success` / `Save Error`), XSS-safe `textContent` rendering.
- [`BackEnd/manage-spaces.html`](../BackEnd/manage-spaces.html): Gallery spaces CRUD, `space-01-sansai` slug locked to `sansai`, Hero + Additional images via `THE_SPACE_MEDIA_DB`, Shared Admin Dialogs.
- [`BackEnd/assets/js/admin-main.js`](../BackEnd/assets/js/admin-main.js): Added `Content` and `Spaces` sidebar links.
- [`BackEnd/manage-exhibitions.html`](../BackEnd/manage-exhibitions.html): Added optional `Space Reference` (`#exh-space-id`) without altering existing `EXH-*` IDs.

## 3. FrontEnd Integration
- [`FrontEnd/index.html`](../FrontEnd/index.html), [`FrontEnd/spaces.html`](../FrontEnd/spaces.html), [`FrontEnd/sansai.html`](../FrontEnd/sansai.html), [`FrontEnd/contact.html`](../FrontEnd/contact.html): Added `cms-*` hydration hooks; default approved copy and `30/30` Base64 + `3/3` Brand Logos remain untouched when no custom overrides exist, and Draft records never appear on public pages.

## 4. Verification Summary
- **Focused Acceptance (`CMS-01`–`CMS-15`)**: `14/14` Runtime PASS (`e2e-cms-acceptance.mjs`, `EXIT 0`) + `1/1` Static Asset PASS (`CMS-14`: `30/30` Base64 & `3/3` Logos vs `2691d58`).
- **Affected Regression**: `CW01`–`CW10` (`EXIT 0`), `12/12 TC-JR` (`EXIT 0`), `8/8 TC-RC` (`EXIT 0`).
