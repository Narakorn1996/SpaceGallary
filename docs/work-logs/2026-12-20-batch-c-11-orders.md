# Work Log — Batch C #11: Orders, Enquiries & Manual Payment Ledger (Phase 05C / P1)

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Audit Module:** #13 (`manage-orders.html`)

## Changes Completed

1. **Database Migration (6 Phase 05C Tables)**
   - Created `app/Database/Migrations/2026-12-20-000010_CreateOrdersAndPaymentsTables.php` creating:
     - `enquiries`
     - `orders`
     - `order_items`
     - `order_status_history` (append-only)
     - `artwork_reservations`
     - `payment_records` (append-only manual payment & refund ledger)
   - Applied cleanly on both `space_gallery_test` and `space_gallery_dev` (`batch=8`, 10 migrations total).
   - Prepared optional DBA least-privilege runtime grant SQL at `docs/work-logs/owner-phase05c-orders-grants.sql` (`payment_records` and `order_status_history` granted `SELECT, INSERT` only).

2. **Models, Service, Routes & Controller**
   - `app/Models/EnquiryModel.php`, `app/Models/OrderModel.php`, and `app/Models/PaymentRecordModel.php`.
   - `app/Services/OrderService.php`:
     - `isRuntimeGrantReady()` checks `information_schema.TABLE_PRIVILEGES` first so missing grants never poison transactions or break page rendering.
     - All state transitions run inside InnoDB transactions (`FOR UPDATE` row locks): `saveQuote()`, `logContact()`, `convertToOrder()`, `closeEnquiry()`, `reserveArtworks()`, `confirmSale()`, `markCompleted()`, `cancelOrder()`, `updateFulfillment()`, and append-only `recordPaymentEntry()` (`Payment` / `Refund`).
     - Appends immutable rows to `order_status_history` & `payment_records` and records `audit_logs` for every mutation.
   - `app/Config/Routes.php` & `app/Controllers/Backend/Orders.php`: Protected by RBAC (`super_admin` or `orders.*`) + CSRF protection with token refresh on JSON responses.

3. **View (`app/Views/backend/orders/index.php`)**
   - Preserved the 3-tab UI (`Enquiries Inbox`, `Orders & Fulfillment`, `Manual Payment Records`) and `#ord-detail-modal` with all workflow buttons (`Save USD Quotation`, `Log Contact`, `Convert to Order`, `Close Enquiry`, `Reserve Artwork(s)`, `Confirm Sale`, `Mark Completed`, `Cancel Order`, `Record Manual Payment`, `Update Fulfillment`, `Record Refund`) wired to CI4 endpoints (no `localStorage`/`data.js`).

4. **Audit Tracker**
   - Updated Module #13 (`manage-orders.html`) in `BACKEND_PARITY_AUDIT.md` to `[x] Done`. **All 14 Back Office modules in `BACKEND_PARITY_AUDIT.md` are now `[x] Done`!**

## Verification

- `php -l` passed on all 8 created/modified PHP files (exit code `0`).
- `php tests\p06b_acceptance.php`: **PASS** — `P06B_SUMMARY: PASS=14 FAIL=0 OWNER_ACTION_PENDING=0 ELAPSED=4.85s` (exit code `0`).
- `php tests\smoke.php`: **PASS** — `PASS: public pages, assets, 404, CSRF, login, 14 admin pages, logout` (exit code `0`).

## Notes / Follow-up

- Execute `docs/work-logs/owner-phase05c-orders-grants.sql` as DBA/root to activate live Orders/Payments CRUD at runtime (`order_status_history` and `payment_records` are append-only `SELECT, INSERT`).
- No Git commit, push, or deployment was performed.
