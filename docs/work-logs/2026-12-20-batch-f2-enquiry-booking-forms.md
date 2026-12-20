# Work Log — Batch F2: Wire 4 Public Enquiry & Booking Forms to MariaDB `enquiries`

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Reference:** `FRONTEND_PARITY_AUDIT.md` (Batch F2 — Items `#10`, `#11`, `#15`, `#16`)

## Summary of Changes

### Services & Controllers
- `app/Services/ArtworkService.php`: Added `getPublishedForEnquiry()` to return published artworks belonging to published, non-archived artists with joined artist metadata and `main_media_uid`.
- `app/Controllers/Frontend/Contact.php`:
  - `enquiry()`: Reads `?id=` query parameter (matching numeric `id` or `artwork_code`), loads published artworks and selected artwork's published additional images from MariaDB.
  - `registerInterest()`: Loads primary published space and `?project=` pre-selection with `$siteSettings`.
  - `submitEnquiry()`: Added allowlists for `contact_channel` (`website_contact`, `artwork_enquiry`, `register_interest`, `event_booking`, `visit_booking`) and `return_to` (`contact`, `enquiry`, `register-interest`, `book-event`, `book-visit`, preserving `?id=` on `enquiry`). Validates optional `artwork_id` against published `artworks` and stores `artwork_title_snapshot`. Builds structured `message` text from specialized form fields, inserts into `enquiries`, records `audit_logs` (`public_submit`), and redirects back with `contact_success` / `contact_ref` / `contact_error` flash messages.
- `app/Controllers/Frontend/Events.php`: Updated `book()` to load published exhibitions (filtering Wine when `wineEnabled` is false) and pre-select via `?event=` or `?id=`.
- `app/Controllers/Frontend/Spaces.php`: Updated `bookVisit()` to load `sansai` (or first published space) and `$siteSettings`.

### Views
- `app/Views/frontend/contact/enquiry.php` (`contact_channel = artwork_enquiry`)
- `app/Views/frontend/contact/registerInterest.php` (`contact_channel = register_interest`)
- `app/Views/frontend/events/book.php` (`contact_channel = event_booking`)
- `app/Views/frontend/spaces/bookVisit.php` (`contact_channel = visit_booking`)
- All 4 views now set `data-db-authoritative="1"`, remove `data.js`, `localStorage`, `THE_SPACE_ORDER_SERVICE`, and client-side fake submit handlers, submit via CSRF-protected `POST /contact/submit`, and render server-side flash success/reference/error banners with `old()` input preservation.

### Audit Updated
- `FRONTEND_PARITY_AUDIT.md`: Marked Items `#10`, `#11`, `#15`, and `#16` as `[x] Done`.

## Verification
- `php -l` passed on all 8 modified PHP files (exit code `0`).
- `Select-String` confirmed zero remaining references to `data.js`, `localStorage`, `THE_SPACE_ORDER_SERVICE`, `THE_SPACE_CATALOG_SERVICE`, `THE_SPACE_MEDIA_DB`, `handleEnquirySubmit`, `handleInterestSubmit`, `handleBookingSubmit`, or `handleVisitSubmit` in all 4 views.
- `php tests/smoke.php` (confirmed by Owner): `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout`.
- **Note:** Automated live DB POST-and-cleanup check for the 4 specialized channels was not executed in this turn (smoke test verified HTTP/GET/CSRF/login/admin routes).
