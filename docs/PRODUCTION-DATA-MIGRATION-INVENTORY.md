# Production Data Migration Inventory (HTML5 Prototype -> MySQL)

**Target Engine**: MySQL 8.0 / MariaDB (InnoDB, `utf8mb4_unicode_ci`)  
**Rule**: Do **not** migrate Browser Writer Locks (`WRITER_LEASE_LOCK`), `THE_SPACE_TX_JOURNAL_V1`, `RecoveryRequired` flags, or temporary `blob:` URLs into Production business tables.

---

## 1. Domain Inventory & Classification

| Domain | Prototype Source (`localStorage` / IndexedDB) | Classification | Target MySQL Table(s) |
| :--- | :--- | :--- | :--- |
| **Artists** | `THE_SPACE_CATALOG_V1.artists` + `data.js` | Authoritative | `artists`, `artist_education`, `artist_exhibitions` |
| **Artist Galleries** | `artists[].photoGallery` | Authoritative | `artist_gallery_images` |
| **Artworks** | `THE_SPACE_CATALOG_V1.customArtworks` + `artworkOverrides` + `data.js` | Authoritative | `artworks`, `artwork_images` |
| **Exhibitions** | `THE_SPACE_CATALOG_V1.exhibitions` | Authoritative | `exhibitions`, `exhibition_artworks` |
| **Spaces** | `THE_SPACE_SPACES_V1.spaces` | Authoritative | `spaces`, `space_media` |
| **Website Content** | `THE_SPACE_CONTENT_V1.sections` | Authoritative | `website_content_sections` |
| **Journal** | `THE_SPACE_JOURNAL_V1.articles` | Authoritative | `journal_articles`, `journal_images` |
| **Media** | `THE_SPACE_MEDIA_DB` (IndexedDB `media` store) | Authoritative (Binary -> Disk/S3 + Metadata -> DB) | `media_assets` |
| **Customers** | `THE_SPACE_CUSTOMERS_V1.customers` & `customerIdAliases` | Authoritative | `customers`, `customer_aliases`, `customer_notes` |
| **Contact Identifiers** | `THE_SPACE_CUSTOMERS_V1.contactIdentifiers` | Authoritative | `customer_contact_identifiers` |
| **Newsletter & Consent** | `THE_SPACE_CUSTOMERS_V1.newsletterSubscriptions` & `consentHistory` | Authoritative (`the_space_subscribers` is projection only — do not migrate as authoritative) | `newsletter_subscriptions`, `consent_events` |
| **Enquiries** | `THE_SPACE_ORDERS_V1.enquiries` | Authoritative | `enquiries` |
| **Orders & Order Items** | `THE_SPACE_ORDERS_V1.orders` & `orderItems` | Authoritative (derived totals recalculated/verified server-side) | `orders`, `order_items` |
| **Payments & Refunds** | `THE_SPACE_ORDERS_V1.paymentRecords` | Authoritative | `payment_records` |
| **Reservations** | `THE_SPACE_ORDERS_V1.artworkReservations` | Authoritative | `artwork_reservations` |
| **Application Settings** | `THE_SPACE_SITE_SETTINGS_V1` | Authoritative | `website_settings` |
| **Prototype-Only State** | `THE_SPACE_TX_JOURNAL_V1`, `the_space_cart`, `THE_SPACE_AGE_GATE_V1`, `the_space_lang` | **Excluded / Transient** | *Do not migrate to MySQL* |

---

## 2. Proposed MySQL Tables for Content, Spaces & Settings

- **`website_content_sections`**: `id` (PK `VARCHAR(64)`), `section_key` (UNIQUE `VARCHAR(64)`), `page_key` (`VARCHAR(32)`), `label` (`VARCHAR(128)`), `eyebrow` (`VARCHAR(160)`), `title` (`VARCHAR(255)` NOT NULL), `body` (`TEXT`), `hero_media_id` (`VARCHAR(64)` FK -> `media_assets.media_id` NULL), `display_order` (`INT UNSIGNED` DEFAULT 0), `status` (`ENUM('draft','published')`), `is_default` (`TINYINT(1)`), `created_at` (`DATETIME`), `updated_at` (`DATETIME`).
- **`spaces`**: `id` (PK `VARCHAR(64)`), `space_no` (`VARCHAR(16)`), `name` (`VARCHAR(160)` NOT NULL), `slug` (UNIQUE `VARCHAR(80)` NOT NULL), `theme` (`VARCHAR(160)`), `short_description` (`TEXT`), `full_description` (`MEDIUMTEXT`), `location` (`VARCHAR(160)`), `address` (`VARCHAR(255)`), `opening_hours` (`VARCHAR(255)`), `contact_phone` (`VARCHAR(64)`), `contact_email` (`VARCHAR(160)`), `line_handle` (`VARCHAR(64)`), `hero_media_id` (`VARCHAR(64)` FK -> `media_assets.media_id` NULL), `display_order` (`INT UNSIGNED`), `is_open` (`TINYINT(1)`), `status` (`ENUM('draft','published')`), `is_default` (`TINYINT(1)`), `created_at` (`DATETIME`), `updated_at` (`DATETIME`).
- **`space_media`**: `id` (PK `BIGINT UNSIGNED AUTO_INCREMENT`), `space_id` (`VARCHAR(64)` FK -> `spaces.id` ON DELETE CASCADE), `media_id` (`VARCHAR(64)` FK -> `media_assets.media_id`), `sort_order` (`INT UNSIGNED`), `created_at` (`DATETIME`).
- **`website_settings`**: `setting_key` (PK `VARCHAR(64)`), `setting_json` (`JSON` NOT NULL), `updated_at` (`DATETIME`).
