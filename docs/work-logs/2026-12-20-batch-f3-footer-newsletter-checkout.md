# Work Log — Batch F3: Global Footer Newsletter & Server-Side Checkout Persistence

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Reference:** `FRONTEND_PARITY_AUDIT.md` (Batch F3 — Item `#7` `checkout.html` & `layouts/footer.php`)

## Summary of Changes

### 1. Global Footer Newsletter
- `app/Views/frontend/layouts/footer.php`: Replaced the `toast('Connect to newsletter service')` stub with a CSRF-protected `<form id="footerNewsletterForm">` posting to `POST /newsletter/subscribe` with email input, required PDPA consent checkbox, inline status message, and progressive-enhancement `fetch()` handler matching the Home Newsletter modal. Preserved Wine Mode link gating.

### 2. Server-Side Checkout Persistence (Fail-Closed)
- `app/Config/Routes.php`: Added `POST /checkout/submit` → `Shop::submitCheckout`.
- `app/Services/OrderService.php`: Added `createPublicCheckoutOrder(array $input): array`:
  - Checks runtime `orders` grant availability before writing.
  - Validates buyer name, email, phone, and selected `artwork_ids`.
  - Queries live MariaDB `artworks` joined with `artists` to verify `is_published = 1`, `show_in_shop = 1`, `artist.is_published = 1`, `artist.is_archived = 0`, `status = 'available'`, `is_price_tbc = 0`, and non-null USD price.
  - Computes `total_cents` strictly server-side from MariaDB (never trusting client prices).
  - Enforces fail-closed state: `currency = 'USD'`, `order_status = 'Pending'`, `payment_status = 'Unpaid'`, `fulfillment_status = 'Not Started'`, `sale_confirmed = 0`, `paid_cents = 0`, `refunded_cents = 0`.
  - Inserts into `orders`, `order_items`, `order_status_history`, and records an `audit_logs` entry (`public_checkout_submit`) inside a transaction.
- `app/Controllers/Frontend/Shop.php`:
  - Updated `checkout()` to pass `$dbArtworks` (`ArtworkService::getPublishedShopList()`), `$preselectId` (`?id=`), and `$siteSettings`.
  - Added `submitCheckout()` verifying enabled payment methods from `$this->siteSettings['payment']['methods']`, calling `OrderService::createPublicCheckoutOrder()`, and redirecting back with flash confirmation/error.
- `app/Views/frontend/shop/checkout.php`:
  - Removed `data.js`, `THE_SPACE_ORDER_SERVICE`, `THE_SPACE_SETTINGS_SERVICE`, `THE_SPACE_CATALOG_SERVICE`, and `localStorage` submission (`handleOrderSubmit()`).
  - Renders live MariaDB `$dbArtworks` selection with client-side subtotal preview and preserves the DB-authoritative `frontend/layouts/payment_methods` partial (`$paymentRadioName = 'payment_method'`).
  - Posts via CSRF-protected `<form method="post" action="/checkout/submit">` and displays the server-issued `Pending / Unpaid` confirmation reference and bank transfer notice.

### 3. Audit Updated
- `FRONTEND_PARITY_AUDIT.md`: Marked Item `#7` (`checkout.html`) and `layouts/footer.php` as `[x] Done`.

## Verification
- `php -l` passed on all 5 modified PHP files (`Routes.php`, `OrderService.php`, `Shop.php`, `footer.php`, `checkout.php`) with exit code `0`.
- `Select-String` confirmed zero remaining references to `data.js`, `localStorage`, `THE_SPACE_ORDER_SERVICE`, `THE_SPACE_SETTINGS_SERVICE`, `THE_SPACE_CATALOG_SERVICE`, `Connect to newsletter service`, or `handleOrderSubmit` in `footer.php` and `checkout.php`.
- **Note:** Run `php tests/smoke.php` directly in your terminal if you'd like to confirm live HTTP/route smoke checks against your local server & MariaDB.
