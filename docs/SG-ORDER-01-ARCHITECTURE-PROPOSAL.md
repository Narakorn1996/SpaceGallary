# SG-ORDER-01 — Milestone 15: Order & Payment Management
## Architecture, Business Rules & Prototype Design Proposal

- **Project**: `THE-SPACE-GALLERY` (`The Collected Space`)
- **Baseline**: `main` @ `b6d6908` (`SG-PRODUCT-03/04/04A` accepted with known limitations)
- **Phase**: Prototype Development (`Production Readiness: NOT APPROVED`)
- **Scope**: Architecture, Business Rules, Data Model, State Transitions, UI Plan, Dependency Mapping & Test Matrix (**Approved with Mandatory Revisions in `SG-ORDER-02`**)

---

## 1. Current-State Audit

| Component | Current Implementation Observed | Gap for Milestone 15 (`SG-ORDER-01`) |
|---|---|---|
| `FrontEnd/enquiry.html` | Saves prototype enquiries to `localStorage` key `the_space_enquiries` (`ref`, `artwork_id`, `artist_id`, `artist_name`, `artwork_title`, `type`, `name`, `email`, `phone`, `channel`, `city`, `created_at`). | No Back Office screen reads `the_space_enquiries`; no `enquiryStatus`, quotation, or enquiry-to-order conversion workflow. |
| `FrontEnd/checkout.html` | Renders USD cart items, configurable payment methods (`THE_SPACE_PAYMENT_CONFIG`, `integrationEnabled: false`), TBC & eligibility guards, and `#order-success` view. | Does not persist an Order record, immutable line-item snapshots, or `pending_payment` / off-website order state. |
| `BackEnd/dashboard.html` | Displays hardcoded `฿125,000` (line 99) alongside dynamic subscriber count (`the_space_subscribers`). | Mixes THB demo KPI with USD catalogue (`REQ-15-04`); no separation of Demo Sales vs Verified Back Office Orders. |
| `BackEnd/manage-customers.html` | Displays `the_space_subscribers` and static sample rows. | No unified Customer Master (`SG-MEDIA-01A`) or Order/Payment Management (`SG-ORDER-01`). |
| `BackEnd/manage-arts.html` | Manages artwork `st` (`Available`, `Reserved`, `Sold`), `p` (`USD` / `TBC`), `published`, `showInShop`. | Artwork availability changes manually only; not linked to Order reservation/release or duplicate-sale guards. |

---

## 2. Mandatory Commerce Architecture & Proposed Data Model

Browser-local Prototype Storage Key: `THE_SPACE_ORDERS_V1` (managed by a new `window.THE_SPACE_ORDER_SERVICE` in `FrontEnd/assets/js/main.js`, reused by both `FrontEnd/` and `BackEnd/`).

### Separated Business Entities (No Combined Status Field; Precision-Safe Integer Cents)

1. **Enquiry (`enquiries[]`)**: `enquiryId`, `customerRefId`, `contactSnapshot`, `artworkId`, `artistId`, `artworkTitleSnapshot`, `enquiryType`, `message`, `enquiryStatus` (`New` | `Contacted` | `Quoted` | `Converted` | `Closed`), `internalNotes[]`, `contactHistory[]`, `quotationId`, `convertedOrderId`, `createdAt`, `updatedAt`.
2. **Quotation (`quotations[]`)**: `quotationId`, `enquiryId`, `artworkId`, `quotedAmountCents`, `currency` (`'USD'`), `notes`, `status` (`Issued` | `Accepted` | `Superseded`), `createdAt`.
3. **Order (`orders[]`)**: `orderId`, `idempotencyKey`, `sourceType` (`enquiry_conversion` | `checkout_request` | `manual_backoffice`), `sourceEnquiryId`, `customerRefId`, `buyerSnapshot`, `orderStatus` (`Pending` | `Confirmed` | `Completed` | `Cancelled`), `paymentStatus` (`Unpaid` | `Pending Verification` | `Partially Paid` | `Paid` | `Partially Refunded` | `Refunded`), `fulfillmentStatus` (`Not Started` | `Preparing` | `Ready for Collection` | `Shipped` | `Delivered` | `Collected`), `preferredPaymentMethod`, `currency` (`'USD'`), `subtotalCents`, `shippingCents`, `shippingMode`, `totalCents`, `saleConfirmed` (boolean), `notes`, `createdAt`, `updatedAt`.
4. **Order Item (`orderItems[]`)**: `orderItemId`, `orderId`, `artworkId`, `artworkRef`, `artistId`, `artistName`, `artworkTitle`, `agreedUnitPriceCents`, `quantity` (`1` for unique originals), `currency` (`'USD'`), `shippingCents`, `transactionTimestamp`.
5. **Payment Record (`paymentRecords[]`)** — *Back Office Manual Record Only*: `paymentId`, `orderId`, `paymentMethod`, `amountCents`, `currency` (`'USD'`), `paymentDate`, `referenceNo`, `verificationStatus` (`manual_backoffice_recorded` — never `externally_verified`), `verificationSource` (`'Back Office Manual Entry'`), `recordType` (`payment` | `refund`), `relatedPaymentId` (for refunds), `internalNotes`, `recordedAt`.
6. **Customer Reference (`customerRefs[]`)**: `customerRefId` (`CUS-...` matched by normalized email; never merged solely by name/phone), `emailNormalized`, `contactSnapshot`, `createdAt`.
7. **Artwork Reservation (`artworkReservations[]`)**: `reservationId`, `artworkId`, `controllingOrderId`, `status` (`Active` | `Released` | `ConvertedToSold`), `createdAt`, `releasedAt`.
8. **Order Status History (`statusHistory[]`)**: `historyId`, `orderId`, `entity` (`order` | `payment` | `artwork` | `fulfillment`), `fromStatus`, `toStatus`, `reason`, `actor`, `timestamp`.
9. **Fulfillment Record (`fulfillmentRecords[]`)**: `fulfillmentId`, `orderId`, `status`, `method`, `trackingRef`, `notes`, `updatedAt`.

---

## 3. Core Business Rules

1. **Unique Original Artwork Duplicate-Sale Guard**:
   - Prototype safeguard: Before creating an Order or transitioning an Order to `reserved` / `awaiting_payment` / `payment_confirmed`, check `THE_SPACE_CATALOG_SERVICE` (`w.st === 'Available'`, `w.published !== false`, artist published/unarchived) AND scan active non-cancelled/non-completed Orders for `artworkId`. Block if another active Order already holds that `artworkId` (`Reserved` / `Awaiting Payment` / `Payment Confirmed`).
   - Production guarantee (CI4 + MySQL): Enforce DB-level transaction + `SELECT ... FOR UPDATE` row lock + partial unique active-reservation constraint on `order_items(artwork_id)`.
2. **TBC / Price on Request & Quotation**:
   - Checkout (`checkout.html`) continues blocking direct online submission for `TBC` works (`REQ-15-01`/`PAY`).
   - Enquiry (`enquiry.html`) allows `TBC` works; Back Office can set a `quotedPriceUsd > 0` on Enquiry (`quoted`) or Order (`quotation`) before converting/advancing to `awaiting_payment`.
3. **Artwork Reservation & Explicit Sale Confirmation (Mandatory Revision)**:
   - Viewing, enquiring, adding to Cart, or submitting a Checkout purchase request (`Pending` Order) does **NOT** automatically reserve or mark an artwork `Sold`.
   - Confirming an order (`Pending -> Confirmed`) does **NOT** automatically mark an artwork `Sold`.
   - Explicit Back Office reservation (`reserveOrderArtworks(orderId)`) changes `Available -> Reserved` and records `controllingOrderId` in `artworkReservations`.
   - Partial payment keeps the artwork `Reserved`.
   - Full manually confirmed payment (`paymentStatus === 'Paid'`) **plus explicit Back Office sale confirmation** (`confirmOrderSale(orderId)`) changes `Reserved -> Sold`.
   - Cancelling an unpaid reservation releases only artworks controlled by that order; cancellation with payment records requires financial reconciliation (`Refunded` or explicit reconciliation). Refund alone does **NOT** make a `Sold` artwork `Available` (explicit authorized review required).
4. **Manual Payment, Partial Payment & Refunds (`REQ-15-03`)**:
   - Public `checkout.html` preserves `USD`, `integrationEnabled: false`, 3 default payment methods ON (`Credit / Debit Card`, `PayPal`, `Stripe Checkout`), and `Bank Transfer` OFF by default. No gateway API calls or bank auto-verification.
   - Back Office calculates `totalPaidUsd = sum(payments) - sum(refunds)`:
     - `0` -> `unpaid`
     - `0 < totalPaidUsd < order.totalUsd` -> `partially_paid`
     - `totalPaidUsd >= order.totalUsd` -> `paid_manual_verified` (triggers `orderStatus -> payment_confirmed` with audit trail).
   - Refunds are recorded as `recordType: 'refund'` (never deleting historical payment rows).

---

## 4. State Transition Matrix (9 Order Statuses)

| From `orderStatus` | Allowed `toStatus` | Preconditions & Side Effects |
|---|---|---|
| `enquiry` | `quotation`, `pending_confirmation`, `cancelled` | Initial state when converted from Enquiry; no artwork lock yet. |
| `quotation` | `pending_confirmation`, `reserved`, `cancelled` | Requires `totalUsd > 0` (explicitly quoted if artwork was `TBC`). |
| `pending_confirmation` | `reserved`, `awaiting_payment`, `cancelled` | Verifies unique artwork is still `Available` & unheld. |
| `reserved` | `awaiting_payment`, `payment_confirmed`, `cancelled` | Locks `artwork.st = 'Reserved'`. `cancelled` releases to `'Available'`. |
| `awaiting_payment` | `payment_confirmed`, `reserved`, `cancelled` | Keeps `artwork.st = 'Reserved'`. |
| `payment_confirmed` | `delivery_collection`, `completed`, `cancelled` | Requires `paymentStatus === 'paid_manual_verified'`; sets `artwork.st = 'Sold'`. |
| `delivery_collection` | `completed`, `cancelled` | Shipping/collection tracking note recorded in `statusHistory`. |
| `completed` | *(terminal)* | Immutable; refunds recorded in `paymentRecords` only if post-sale adjustment needed. |
| `cancelled` | *(terminal)* | Releases artwork `st = 'Available'` if reserved by this order. |

---

## 5. UI Design Plan

1. **New Back Office Page — `BackEnd/manage-orders.html`**:
   - Unified sidebar item (`Orders & Payments`) via `BackEnd/assets/js/admin-main.js`.
   - **Tab 1: Enquiries Inbox** — lists `the_space_enquiries` / `THE_SPACE_ORDERS_V1.enquiries`, status filter, Quote USD modal, and **Convert to Order** action.
   - **Tab 2: Orders & Fulfillment** — 9-status workflow filter, Order Detail drawer/panel showing immutable `buyerSnapshot`, `orderItems` (with hydrated artwork thumbnail), `statusHistory` timeline, and status transition buttons using `THE_SPACE_ADMIN_UI`.
   - **Tab 3: Manual Payment Records** — add manual payment/refund (`amountUsd`, channel, reference, date, notes) labeled clearly as **Off-Website Manual Record (Prototype)**.
2. **Updated `BackEnd/dashboard.html` (`REQ-15-04`)**:
   - Replace bare `฿125,000` with explicit **Demo Placeholder (`THB 125,000 — Legacy Mockup`)** separated cleanly from **Prototype Verified USD Orders** (`sum of paid_manual_verified orders in USD` from `THE_SPACE_ORDER_SERVICE`), plus live Enquiries & Active Reservations counts.
3. **Updated `FrontEnd/checkout.html` & `FrontEnd/enquiry.html`**:
   - `checkout.html`: on prototype submit, create an Order (`sourceType: 'checkout_request'`, `orderStatus: 'pending_confirmation'`, `paymentStatus: 'unpaid'`) in `THE_SPACE_ORDER_SERVICE` (respecting duplicate-order guard) and display the real generated `ORD-2026-XXXX`.
   - `enquiry.html`: persist enquiry via `THE_SPACE_ORDER_SERVICE.createEnquiry()` (dual-maintaining compatibility with `the_space_enquiries`).

---

## 6. Dependency Mapping & Client UAT Hosting Strategy

- **Customer Management (`SG-MEDIA-01A`)**: Consumes `customerRefId` (`CUS-...`) and reads Order/Enquiry history by `customerRefId` without mutating `buyerSnapshot` on existing orders. No competing Customer Master Data service is created in `SG-ORDER-01`.
- **Central Media Library (`SG-MEDIA-01B`)**: Resolves `PA-01` (`await auditMediaReferences()`).
- **Client UAT Hosting Release (`SG-RELEASE-01`, Target `14 December 2026`)**:
  - Explicitly a **Prototype / UAT** package, **not** Production.
  - **Data & Media Portability Strategy**: Static file deployment alone does **not** transfer `localStorage` or IndexedDB from the Owner's local browser (`127.0.0.1:8765`) to a Hosting origin. `SG-RELEASE-01` must provide a **JSON + Media Export/Import Bundle** tool in Back Office (`THE_SPACE_CATALOG_V1`, `THE_SPACE_SITE_SETTINGS_V1`, `THE_SPACE_JOURNAL_V1`, `THE_SPACE_ORDERS_V1`, plus Base64-encoded `THE_SPACE_MEDIA_DB` blobs) and resolve or formally accept `PA-03` (`OWNER DATA VERIFICATION PENDING`) and `PA-05` (network audit gate).

---

## 7. Implementation Plan (Post-Approval)

1. Implement `THE_SPACE_ORDER_SERVICE` (`THE_SPACE_ORDERS_V1`) + duplicate-order guard + `createEnquiry()` in `FrontEnd/assets/js/main.js`.
2. Wire `FrontEnd/enquiry.html` and `FrontEnd/checkout.html` to `THE_SPACE_ORDER_SERVICE` (preserving all existing payment & TBC guards).
3. Build `BackEnd/manage-orders.html`, update `BackEnd/assets/js/admin-main.js` navigation, and update `BackEnd/dashboard.html` (`REQ-15-04`).
4. Run Playwright E2E acceptance suite (`TC-ORD01`–`TC-ORD16`) + full regression + source fingerprint gate.

---

## 8. Acceptance Test Matrix (`TC-ORD01` – `TC-ORD16`)

| ID | Test Case | Expected Result |
|---|---|---|
| `TC-ORD01` | Enquiry creation (`enquiry.html`) | Creates Enquiry with `enquiryStatus: 'new'`, `customerRefId`, and contact snapshot; visible in `manage-orders.html`. |
| `TC-ORD02` | TBC Enquiry quotation & conversion | Admin enters `quotedPriceUsd > 0`, converts to Order (`quotation` -> `pending_confirmation`) with immutable price snapshot. |
| `TC-ORD03` | Checkout prototype order creation | `checkout.html` persists Order (`pending_confirmation`, `unpaid`, USD) without calling external payment gateways. |
| `TC-ORD04` | Unique artwork duplicate-order guard | Second checkout/order for an already `reserved`/`awaiting_payment` artwork is blocked. |
| `TC-ORD05` | Artwork reservation & release | `reserved`/`awaiting_payment` sets artwork `st = 'Reserved'`; `cancelled` releases back to `'Available'`. |
| `TC-ORD06` | Partial & full manual payment | Recording partial USD payment sets `partially_paid`; reaching `totalUsd` sets `paid_manual_verified` & `payment_confirmed` & `artwork.st = 'Sold'`. |
| `TC-ORD07` | Refund recording & audit history | Recording refund updates `paymentStatus` without deleting historical payment rows; `statusHistory[]` logs every change. |
| `TC-ORD08` | Snapshot immutability | Changing artwork price/title in `manage-arts.html` does not alter existing Order item snapshots. |
| `TC-ORD09` | 9-status workflow transitions | Invalid state jumps are blocked; all 9 valid statuses work with `THE_SPACE_ADMIN_UI`. |
| `TC-ORD10` | Dashboard currency separation (`REQ-15-04`) | `฿125,000` labeled as Demo Mockup; verified USD orders summed separately in USD. |
| `TC-ORD11`–`16` | Payment policy, TBC guard, Wine OFF, 30/30 Base64, 3/3 Logo, Responsive & Network Audit | All existing protected baselines and 0-error network gates preserved. |
