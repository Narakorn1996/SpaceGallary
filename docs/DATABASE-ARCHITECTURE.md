# DATABASE-ARCHITECTURE.md — Developer Reference (`THE-SPACE-GALLERY`)

- **Project**: `THE-SPACE-GALLERY` (*The Collected Space*)
- **Engine & Charset**: `InnoDB`, `utf8mb4`, `utf8mb4_unicode_ci`
- **Development Engine**: MariaDB `11.4.14` (`127.0.0.1:3307`)
- **Minimum Deployment Compatibility Target**: MariaDB `10.6.28`
- **Mandatory Audit Standard**: [`docs/DATABASE-AUDIT-STANDARD.md`](DATABASE-AUDIT-STANDARD.md)
- **Full Field Dictionary**: [`docs/DATABASE-DICTIONARY.csv`](DATABASE-DICTIONARY.csv)

---

## 1. Implementation Status Summary (`24` Business Tables + `1` `migrations` Table, `333` Columns, `70` FKs, `5` Applied Migrations)

| Group | Tables | Count | Status |
| :--- | :--- | :--- | :--- |
| **Shared Foundation (`000001`, `000003`, `000005`)** | `users`, `roles`, `permissions`, `role_permissions`, `user_roles`, `media_assets`, `audit_logs`, `migration_provenance` | `8` | **MIGRATED AND VERIFIED** *(`space_gallery_test` & `space_gallery_dev`; `54/70` FKs `RESTRICT/RESTRICT`)* |
| **Artists First Slice (`000002`, `000005`)** | `artists`, `artist_education`, `artist_exhibitions`, `artist_gallery_images` | `4` | **MIGRATED AND VERIFIED + E2E VERTICAL SLICE (`SG-CI4-P06A`)** |
| **Phase 05B P0 Tables (`000004`, `000005`)** | `artworks`, `artwork_images`, `exhibitions`, `exhibition_artworks`, `journal_articles`, `journal_images`, `spaces`, `space_media`, `website_content_sections`, `website_settings`, `artist_videos`, `artist_social_links` | `12` | **MIGRATED AND VERIFIED** *(Models/Services pending Phase 06B+)* |
| **P1 Designed-Only (Phase 05C)** | `customers`, `newsletter_subscriptions`, `consent_events`, `enquiries`, `orders`, `payment_records` *(deferred)* | `6` anchor | **DEFERRED TO PHASE 05C** |

---

## 2. Database Principals (Least Privilege)

| Principal | Scope | Target Privileges (`OWNER-LEAST-PRIVILEGE-GRANTS-V2.sql`) | Current Status |
| :--- | :--- | :--- | :--- |
| `sg_migrator` | `space_gallery_dev.*` | DDL & Migration (`ALL PRIVILEGES` on `space_gallery_dev.*` only) | **ACTIVE** |
| `sg_app` | `space_gallery_dev.*` | Table-level `SELECT`/`INSERT`/`UPDATE`/`DELETE` per matrix (no DB-wide `INSERT`; no `UPDATE`/`DELETE` on `audit_logs`/`migration_provenance`; no `DROP`/`ALTER`) | **OWNER PRIVILEGE CONFIGURATION PENDING** *(currently `SELECT, INSERT` on `space_gallery_dev.*`)* |
| `sg_test_migrator` | `space_gallery_test.*` | DDL & Migration (`ALL PRIVILEGES` on `space_gallery_test.*` only) | **ACTIVE** |
| `sg_test_app` | `space_gallery_test.*` | Table-level `SELECT`/`INSERT`/`UPDATE`/`DELETE` per matrix | **OWNER PRIVILEGE CONFIGURATION PENDING** *(currently `SELECT, INSERT` on `space_gallery_test.*`)* |
