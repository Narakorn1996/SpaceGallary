# ARTIST-ARTWORK-DATA-MODEL.md — Shared Catalogue & Artist Profile Data Model

- **Project ID**: `THE-SPACE-GALLERY` (`The Space`)
- **Local Demo Catalogue Storage**: `THE_SPACE_CATALOG_V1` (`localStorage`)
- **Local Demo Media Storage**: `THE_SPACE_MEDIA_DB` (`IndexedDB`, Object Store: `artist_media`)
- **Service API**: `window.THE_SPACE_CATALOG_SERVICE`, `window.THE_SPACE_MEDIA_DB`, `window.THE_SPACE_VIDEO_SERVICE` in [`FrontEnd/assets/js/main.js`](../FrontEnd/assets/js/main.js)
- **Base Static Dataset**: [`FrontEnd/assets/js/data.js`](../FrontEnd/assets/js/data.js) (`works` `NP-01`–`NP-13` and Base64 `I` image payloads remain immutable in source)

---

## 1. Local Demo Entities (`THE_SPACE_CATALOG_V1`)

### Artist Profile (`artists[]`)
| Field | Type | Notes |
| :--- | :--- | :--- |
| `id` | `string` | Stable primary key (`art-narongchai`, `art-demo-02`, `art-demo-03`, `art-*`) |
| `slug` | `string` | Unique URL slug (`narongchai-pratummat`, `demo-artist-02`, `demo-artist-03`) |
| `name`, `artistNameTh`, `artistAlias` | `string` | Bilingual display name & professional alias |
| `specialty`, `nationality`, `basedIn`, `artisticStyle` | `string` | Practice metadata |
| `shortBiographyEn`, `shortBiographyTh` | `string` | Recommended max 600 chars per language |
| `biographyEn`, `biographyTh` | `string` | Multi-paragraph plain-text biography (HTML-escaped on render) |
| `artistStatementEn`, `artistStatementTh` | `string` | Multi-paragraph artist statement |
| `portraitMediaId`, `portraitAltEn`, `portraitAltTh`, `portraitCredit` | `string \| null` | References `artist_media.mediaId` in `THE_SPACE_MEDIA_DB` |
| `photoGallery` | `Array<GalleryItem>` | Max 10 items (`imageId`, `mediaId`, `captionEn`, `captionTh`, `altText`, `credit`, `displayOrder`, `published`) |
| `videoLinks` | `Array<VideoItem>` | Validated HTTPS YouTube/Vimeo (`videoId`, `titleEn`, `titleTh`, `url`, `provider`, `externalVideoId`, `embedUrl`, `descriptionEn`, `descriptionTh`, `displayOrder`, `published`) |
| `educationHistory` | `Array<EduItem>` | `id`, `yearPeriod`, `degree`, `institution`, `country`, `description` |
| `exhibitionHistory` | `Array<ExhHistItem>` | Past curatorial records (`id`, `year`, `name`, `type`, `venue`, `cityCountry`, `description`, `url`) |
| `awards` | `Array<AwardItem>` | `id`, `year`, `name`, `organization`, `description` |
| `socialLinks` | `object` | `{ website, instagram, facebook }` (HTTP/HTTPS validated) |
| `published`, `showInShop`, `featured`, `archived` | `boolean` | Visibility & shop eligibility controls |
| `currentlyExhibiting` | `boolean` | **Derived read-only** from published active `exhibitions[]` |
| `displayOrder`, `updatedAt` | `number`, `string` | Ordering & ISO timestamp |

### IndexedDB Artist Media (`THE_SPACE_MEDIA_DB` / `artist_media`)
| Field | Type | Notes |
| :--- | :--- | :--- |
| `mediaId` | `string` | Primary key (`med-*`) |
| `artistId` | `string` | Indexed foreign key to `Artist.id` |
| `fileName`, `mimeType`, `fileSize` | `string`, `number` | Sanitized filename; JPEG/PNG/WebP only; `<= 5 MB` |
| `imageBlob` | `Blob` | Binary image file (never stored as Base64 in `localStorage`) |
| `createdAt` | `string` | ISO timestamp |

### Artwork, Exhibition & Enquiry
- **Artwork**: `id`, `artistId`, `artistName`, `t`, `th`, `ser`, `tech`, `s`, `y`, `p` (`"TBC"` or positive USD), `st`, `published`, `showInShop`, `isDemoSample`, `video` (optional validated HTTPS YouTube/Vimeo URL), `videoTitle` (optional).
- **Exhibition**: `id`, `title`, `titleTh`, `venue`, `dates`, `artworkIds[]`, `published`, `currentlyExhibiting`.
- **Enquiry (`the_space_enquiries`)**: `ref`, `artwork_id`, `artist_id`, `artist_name`, `artwork_title`.

---

## 2. Production Data Model Proposal (Future MySQL & Object Storage)

> Note: Client Demo uses browser-local persistence only. No MySQL tables or production APIs are implemented in Milestone 06.

1. **`artist_profiles`**: `id (PK)`, `slug (UNIQUE)`, `name_en`, `name_th`, `alias`, `specialty`, `nationality`, `based_in`, `artistic_style`, `short_bio_en`, `short_bio_th`, `bio_en`, `bio_th`, `statement_en`, `statement_th`, `portrait_media_id (FK)`, `published`, `show_in_shop`, `featured`, `archived`, `display_order`, `updated_at`.
2. **`artist_media`**: `id (PK)`, `artist_id (FK)`, `role ('portrait' | 'gallery')`, `storage_key` (S3/R2/Object Storage path), `mime_type`, `file_size`, `caption_en`, `caption_th`, `alt_text_en`, `alt_text_th`, `credit`, `display_order`, `published`, `created_at`.
3. **`artist_videos`**: `id (PK)`, `artist_id (FK)`, `provider ('youtube' | 'vimeo')`, `external_video_id`, `source_url`, `title_en`, `title_th`, `description_en`, `description_th`, `display_order`, `published`.
4. **`artist_career_entries`**: `id (PK)`, `artist_id (FK)`, `entry_type ('education' | 'exhibition_history' | 'award')`, `year_period`, `title`, `organization_or_venue`, `type_label`, `location`, `description`, `external_url`, `display_order`.
5. **`artist_social_links`**: `id (PK)`, `artist_id (FK)`, `platform ('website' | 'instagram' | 'facebook')`, `url`.

### Migration Strategy (Local Demo -> Production)
- Export `THE_SPACE_CATALOG_V1` JSON + `artist_media` Blobs -> upload media Blobs to authenticated Object Storage -> insert normalized rows into `artist_profiles`, `artist_media`, `artist_videos`, `artist_career_entries`, and `artist_social_links` inside a single DB transaction, keeping `artist.id` and `artist.slug` stable.

## 5. Public Artists Directory vs Shop Eligibility (Milestone 10)

- **Artists Directory (`FrontEnd/artists.html`)**: Uses `THE_SPACE_CATALOG_SERVICE.getPublishedArtists()` (`artist.published === true`), independent of `showInShop` or shop artwork count. Reuses `artist.portraitMediaId` from `THE_SPACE_MEDIA_DB` with neutral initials fallback and `artist.currentlyExhibiting` derived from published active exhibitions.
- **Public Shop (`FrontEnd/shop.html`)**: Continues using `THE_SPACE_CATALOG_SERVICE.getEligibleShopArtists()` (`artist.published === true && artist.showInShop === true` with >= 1 eligible shop artwork).

## 6. Shared Media Reference Integrity (`SG-ARTIST-07`)

- **Artwork Media References**: `artworks[]` supports `mainMediaId` and `additionalImages[]` (`{ imageId, mediaId, role, displayOrder, published }`), linked either via upload in `BackEnd/manage-arts.html` or by reusing an Artist Gallery `mediaId` (`Create Artwork from Image` / `Link to Existing Artwork` / `Select from Artist Gallery`).
- **Deletion Protection**: `THE_SPACE_MEDIA_DB.isMediaReferenced(mediaId, catalog)` checks `artists[].portraitMediaId`, `artists[].photoGallery[].mediaId`, `artworks[].mainMediaId`, `artworks[].additionalMediaIds[]`, and `artworks[].additionalImages[].mediaId`. Removing an image from an Artist Gallery unlinks it from the gallery without deleting any Blob still referenced by an Artwork.
- **Artist Name Resolution**: Public and Back Office views resolve current display name dynamically from `artistId` (`THE_SPACE_CATALOG_SERVICE`), while keeping `artist.id`, `artist.slug`, and `mediaId` stable.
- **Media Lifecycle Rules (`SG-ARTIST-08C`, for CI4 & MySQL Design)**:
  1. **Stable Media Identity**: `mediaId` never changes on Caption, Role, Publication, or Order edits.
  2. **Reference-level Publication**: Gallery and Artwork publication flags remain independent.
  3. **Safe Replacement & Removal**: Replacing creates a new `mediaId` and updates only the target reference; `deleteMedia(mediaId, catalog)` (and `auditMediaReferences()`) refuses physical Blob deletion while any Published, Draft, or Hidden reference exists.
  4. **Save Failure & Cross-tab Safety**: Metadata (`localStorage` / future MySQL transaction) commits *before* unreferenced Blob pruning; `artist-form.html` checks `updatedAt` before overwriting concurrent tab edits.
- **Closeout Status (`SG-ARTIST-09`)**: Milestone 06 (`ACCEPTED WITH KNOWN LIMITATIONS — PROTOTYPE`) and Milestone 10 (`COMPLETED — CLIENT DEMO READY`) verified across Sets 1–3 (`42/42 PASS`).
- **Shared Product Detail Modal (`SG-ARTIST-10` & Future CI4 Migration)**: `openArt(id)` / `closeArtModal()` / `isArtworkCartEligible()` / `addArtworkToCart()` / `resolveCartItemMediaInfo()` in `FrontEnd/assets/js/main.js` serve as the single shared Product Modal & Cart resolution layer for `FrontEnd/shop.html`, `FrontEnd/artist.html`, and `FrontEnd/checkout.html`. Never persist `blob:` URLs in `localStorage` (`the_space_cart`); hydrate dynamically from `THE_SPACE_MEDIA_DB` by `mainMediaId`. For CI4 migration, extract `#pm` and `#cart` into shared View partials (`app/Views/partials/product_modal.php`, `cart_drawer.php`).
- **Journal & Shared Media References (`SG-JOURNAL-01` – `SG-JOURNAL-03`)**: `THE_SPACE_JOURNAL_SERVICE` (`THE_SPACE_JOURNAL_V1` in `localStorage`) stores Journal articles (`id`, `slug`, `coverMediaId`, `ogImageMediaId`, `additionalImages[]`, `videoLinks[]`, `status`, `featured`, `displayOrder`). `THE_SPACE_MEDIA_DB.isMediaReferenced()` & `auditMediaReferences()` protect `journalCover`, `journalOg`, and `journalAdditional` references (including `draft` and `archived` articles) alongside Artist and Artwork references. Note: `BackEnd/journal-form.html` defaults `ogImageMediaId` to `coverMediaId` in the Prototype UI.
