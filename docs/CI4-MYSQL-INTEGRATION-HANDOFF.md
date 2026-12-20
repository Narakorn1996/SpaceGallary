# CodeIgniter 4 & MySQL Integration Handoff

**Rule**: In Production, MySQL is the **single authoritative source** for all business data. Do **not** implement `localStorage` fallback writes for business records. Retain `localStorage` only for non-sensitive UI state (`the_space_cart`, `the_space_lang`, `THE_SPACE_AGE_GATE_V1`).

---

## 1. Service-to-CI4 Mapping

> **Status Note (2026-12-20):** Prototype service names in this mapping table (`THE_SPACE_CMS_SERVICE`, `THE_SPACE_MEDIA_DB`, `THE_SPACE_ORDER_SERVICE`, etc.) were already removed from `public/assets/js/main.js` on **2026-12-20** and remain here only for historical mapping reference.

| Prototype Service (`main.js`) | CI4 Server-Side Equivalent | Proposed API Endpoints |
| :--- | :--- | :--- |
| `THE_SPACE_CMS_SERVICE` | `App\Services\ContentService`, `App\Services\SpaceService` | `GET /api/content`, `PUT /api/admin/content/{key}`, `POST /api/admin/content`, `GET /api/spaces`, `POST /api/admin/spaces`, `PUT /api/admin/spaces/{id}` |
| `THE_SPACE_CATALOG_SERVICE` | `App\Services\ArtistService`, `ArtworkService`, `ExhibitionService` | `GET /api/artists`, `GET /api/artworks`, `POST/PUT /api/admin/artists`, `POST/PUT /api/admin/artworks`, `POST/PUT /api/admin/exhibitions` |
| `THE_SPACE_JOURNAL_SERVICE` | `App\Services\JournalService` | `GET /api/journal`, `GET /api/journal/{slug}`, `POST/PUT /api/admin/journal` |
| `THE_SPACE_MEDIA_DB` | `App\Services\MediaStorageService` | `POST /api/admin/media` (multipart upload -> `writable/uploads/media/YYYY/MM/` outside web root; **zero** upload directories exist under `public/` + `media_assets` row), `GET /media/{media_uid}` (`app/Controllers/Media.php`) |
| `THE_SPACE_SETTINGS_SERVICE` | `App\Services\SettingsService` | `GET /api/settings/public`, `PUT /api/admin/settings` |
| `THE_SPACE_CUSTOMER_SERVICE` *(P1)* | `App\Services\CustomerService` | `GET/POST/PUT /api/admin/customers`, `POST /api/newsletter/subscribe` |
| `THE_SPACE_ORDER_SERVICE` *(P1)* | `App\Services\OrderService` | `POST /api/enquiries`, `POST /api/orders/request`, `POST /api/admin/orders/{id}/payments` |

---

## 2. Security, Transactions & Upload Requirements
- **Authentication & RBAC**: All `/api/admin/*` and `/backend/*` routes protected by CI4 session auth + CSRF + `AdminAuthFilter`.
- **MySQL Transactions**: All multi-table mutations (Order + Reservation, Merge, Media + Entity) wrapped in `$db->transBegin()` / `$db->transCommit()` / `$db->transRollback()` with `SELECT ... FOR UPDATE` row locking.
- **File Uploads**: Server-side MIME sniffing (`finfo`), max 5 MB, randomized safe filenames, `sha256` deduplication/verification recorded in `media_assets`.
- **Error Contract**: `{ "ok": false, "error": { "code": "VALIDATION_ERROR|UNAUTHORIZED|CONFLICT|NOT_FOUND", "message": "..." } }` with standard HTTP `400/401/403/404/409/500` status codes.
