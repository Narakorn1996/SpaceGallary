# SG-MEDIA-01A — Milestone 16A: Customer Management
## Revised Architecture, Business Rules & Prototype Design Proposal (`R1`)

- **Project ID**: `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace**: `C:\Dev Projects\SpaceGallary` (`main` @ `50ca0b2`)
- **Phase**: Prototype Development — Architecture & Design ONLY (`Production Readiness: NOT APPROVED`)
- **Status**: `MILESTONE 16A — ARCHITECTURE CORRECTED — PENDING FINAL INDEPENDENT ARCHITECTURE ACCEPTANCE`
- **Gallery Owner UAT V1 Approval**: `APPROVED` (`2026-12-16`; Deployment Authorization: `APPROVED BY GALLERY OWNER`; Actual Hosting Deployment: `NOT INDEPENDENTLY VERIFIED`; Actual Hosting Security: `VERIFICATION PENDING`; Production Architecture: `NOT STARTED`; Production Technical Readiness: `NOT APPROVED`)

---

## 1. Executive Summary

`SG-MEDIA-01A` defines the authoritative Customer Master architecture (`window.THE_SPACE_CUSTOMER_SERVICE`, browser-local key `THE_SPACE_CUSTOMERS_V1`) unifying fragmented customer records currently split across `THE_SPACE_ORDERS_V1.customerRefs`, `the_space_subscribers`, `the_space_enquiries`, and static mockup rows in `BackEnd/manage-customers.html` and `BackEnd/dashboard.html`.

This **`R1` Revision** resolves independent findings `CM-A01`–`CM-A12`:
1. **`CM-A01` Stable IDs & Fail-Safe Authority**: Preserves legacy `CUS-...` IDs, generates collision-resistant immutable IDs (`CUS-<base36ts>-<cryptoRand>`) independent of contact info, and removes silent fallback to email-hashed ID creation once Customer Master is active.
2. **`CM-A02` Reconciled Identity Matrix & Shared Contact Support**: Unifies matching rules across all docs, queues ambiguous/conflicting/provisional identities into `duplicateReviewQueue[]`, and replaces global `UNIQUE(identifier_type, normalized_value)` in MySQL so shared family/organization contacts are supported.
3. **`CM-A03` & `CM-A12` Legacy Newsletter Consent & Single Authority**: Introduces `Legacy / Unverified` consent status (`Not Given | Granted | Withdrawn | Legacy / Unverified`), separates subscription status from marketing consent, never fabricates consent timestamps/versions, and turns `the_space_subscribers` into a read-once migration input + controlled compatibility projection.
4. **`CM-A04` Cross-Storage Transaction Coordination**: Extends `runMultiKeyAtomic` with cooperative browser locking (`navigator.locks` + lease fallback), `revision` concurrency checks, durable recovery journal (`THE_SPACE_TX_JOURNAL_V1`), idempotency keys, compensating rollback, and explicit `RECOVERY REQUIRED` state.
5. **`CM-A05`–`CM-A11` Merge, Portability, Metrics, Email-Only, Entities & 57 Tests**: Defines alias chain (`A->B->C`) & cycle protection, consent-preserving merge, exact `SG-RELEASE-02A` portability compatibility matrix, reconciled Order Service financial metric dictionary (`saleConfirmed === true && orderStatus !== 'Cancelled'`), email-only/phone-only customer support without fabricated names, full 11-entity model, and expanded `TC-CUS01`–`TC-CUS57` (`NOT EXECUTED`).

---

## 2. Existing System Audit

| File / Key | Category | Observed Behaviour & Fields | Gaps / Risks |
|---|---|---|---|
| `THE_SPACE_ORDERS_V1` (`FrontEnd/assets/js/main.js`) | **IMPLEMENTED AND PERSISTED** | `customerRefs[]` (`customerRefId` via `hashEmail(emailNorm)`), `enquiries[]`, `orders[]`, `paymentRecords[]`, `runMultiKeyAtomic()`. | `customerRefId` hashes email; `runMultiKeyAtomic` lacks durable recovery journal & cross-tab lock. |
| `FrontEnd/enquiry.html` | **IMPLEMENTED AND PERSISTED** | Calls `THE_SPACE_ORDER_SERVICE.createEnquiry()` + dual-writes `the_space_enquiries`. | Does not separate marketing consent. |
| `FrontEnd/checkout.html` | **IMPLEMENTED AND PERSISTED** | Calls `createCheckoutOrder()` (`Unpaid` Purchase Request + `customerRefId` + immutable `buyerSnapshot`). | No Customer Master linkage beyond email-hashed `customerRefId`. |
| `the_space_subscribers` (`FrontEnd/index.html`) | **LEGACY DATA** | `handleSplashSubmit()` pushes `{ email, date }` into `localStorage`. | Duplicate emails allowed; no consent version/withdrawal; footer newsletter buttons call `toast(...)` (**MOCKUP ONLY**). |
| `the_space_enquiries` (`main.js`) | **LEGACY DATA** | Auto-migrated non-destructively into `THE_SPACE_ORDERS_V1.enquiries`. | Read-compatibility only. |
| `BackEnd/manage-customers.html` | **MOCKUP ONLY** + **LEGACY DATA** | 3 hardcoded sample rows (`CUS-1092..1094`); unescaped `sub.email` in `innerHTML` (XSS risk); `alert(...)` stubs; legacy sidebar. | Disconnected from `THE_SPACE_ORDERS_V1`; fake UI actions. |
| `BackEnd/dashboard.html` | **MOCKUP ONLY** (Customer card) | `#dashTotalCust` displays `18 + subs.length`. | Hardcoded `18` sample offset. |
| `BackEnd/data-portability.html` | **IMPLEMENTED AND PERSISTED** | `THE_SPACE_PORTABILITY_SERVICE` (`SG-RELEASE-02A`). | Needs `THE_SPACE_CUSTOMERS_V1` + `THE_SPACE_TX_JOURNAL_V1` integration. |
| `BackEnd/api/save_customer.php` | **IMPLEMENTED BUT NOT LINKED** / **PRODUCTION DEFERRED** | PDO MySQL `INSERT ... ON DUPLICATE KEY UPDATE` with placeholder creds and `CORS *`. | Unauthenticated; excluded from UAT static ZIP. |
| Auth / RBAC / Multi-user Sync / ESP | **NOT IMPLEMENTED** / **PRODUCTION DEFERRED** | Browser-local only. | Deferred to CI4 + MySQL Production Phase. |

---

## 3. Customer Requirement Coverage

- **REQ-16-01 (Customer Management & Purchase History)**: Unified Customer Directory, 6-tab Customer Profile, Duplicate Review Queue & Merge, Newsletter Subscribers, derived Dashboard metrics, and safe Data Portability.

---

## 4. Proposed Customer Architecture (`CM-A01`, `CM-A04`)

- **Authoritative Service**: `window.THE_SPACE_CUSTOMER_SERVICE` (`FrontEnd/assets/js/main.js`)
- **Prototype Storage Key**: `THE_SPACE_CUSTOMERS_V1` (`localStorage`) + `THE_SPACE_TX_JOURNAL_V1` (durable recovery journal)
- **Top-level Envelope**:
  ```json
  {
    "version": 1,
    "revision": 1,
    "updatedAt": "2026-12-16T00:00:00.000Z",
    "migrationState": { "schemaVersion": 1, "lastMigratedAt": null, "results": [] },
    "customers": [],
    "contactIdentifiers": [],
    "newsletterSubscriptions": [],
    "consentHistory": [],
    "duplicateReviewQueue": [],
    "mergeHistory": [],
    "customerIdAliases": {}
  }
  ```
- **Deterministic Authority & Fail-Safe Rule (`CM-A01`)**:
  - Once `THE_SPACE_CUSTOMER_SERVICE` is active, `THE_SPACE_ORDER_SERVICE` **MUST NEVER** silently fall back to `hashEmail(emailNorm)` to generate new `CUS-...` IDs.
  - If `THE_SPACE_CUSTOMER_SERVICE` is unavailable or `THE_SPACE_CUSTOMERS_V1` is corrupted/unreadable: block customer-creating writes, surface a clear `Customer Master unavailable / Recovery Required` error via `THE_SPACE_ADMIN_UI` (or block Purchase Request/Enquiry persistence without inventing email-hashed IDs), and preserve existing storage untouched.
- **Stable ID Policy (`CM-A01`)**:
  - **Legacy `customerRefs[]` IDs**: Preserved verbatim as canonical `customerId` (`CUS-<hash>`), with `idOrigin: 'legacy_migrated'`. Collision check: if two legacy records share the same `CUS-...` ID with conflicting emails/identities, preserve the earliest transaction's ID and assign a new immutable `CUS-...` to the conflicting record while queueing a Duplicate Review item.
  - **New Customer IDs**: `CUS-<base36Timestamp>-<cryptoRandom6>` checked for uniqueness against `customers[]` and `customerIdAliases{}` (`idOrigin: 'generated_immutable'`). Independent of name, email, phone, classification, or subscription status.

---

## 5. Customer Data Dictionary (`CM-A09`, `CM-A10`)

### A. Customers (`customers[]`)
| Field | Type | Req | Default | Validation / Rule | Stored/Derived | Privacy | MySQL Mapping |
|---|---|---|---|---|---|---|---|
| `customerId` | `string` | Yes | `CUS-...` | Immutable PK; collision-checked | Stored | Internal ID | `customers.customer_id (PK)` |
| `idOrigin` | `enum` | Yes | `'generated_immutable'` | `'legacy_migrated' \| 'generated_immutable'` | Stored | Metadata | `customers.id_origin` |
| `displayName` | `string \| null` | Opt* | `null` | *Nullable for email-only/phone-only records; UI fallback: `displayName \|\| organizationName \|\| email \|\| phone \|\| customerId` | Stored | PII | `customers.display_name` |
| `firstName`, `lastName`, `preferredName`, `organizationName` | `string \| null` | Opt | `null` | Never invented/fabricated for email-only subscribers | Stored | PII | `customers.*` |
| `customerType` | `enum` | Yes | `'Individual'` | `'Individual' \| 'Organization' \| 'Unknown'` | Stored | Metadata | `customers.customer_type` |
| `preferredLanguage` | `enum` | Yes | `'en'` | `'en' \| 'th'` | Stored | Preference | `customers.preferred_language` |
| `primaryEmail`, `normalizedEmail` | `string \| null` | Opt | `null` | `trim().toLowerCase()`; RFC-like check | Stored | PII | `customer_identifiers` |
| `primaryPhone`, `normalizedPhone`, `countryCode` | `string \| null` | Opt | `null` | Strip spaces/dashes; keep leading `+` if provided; **never invent missing country code** | Stored | PII | `customer_identifiers` |
| `manualTags` | `string[]` | Yes | `[]` | Manual tags only (e.g. `VIP`, `Collector`) | Stored | Internal | `customer_tag_assignments` |
| `derivedIndicators` | `object` | Yes | `{}` | Derived read-only (`isSubscriber`, `isProspect`, `isCustomer`, `isRepeatCustomer`, `hasCompletedPurchase`) | Derived | Internal | Views / Queries |
| `status` | `enum` | Yes | `'Active'` | `'Active' \| 'Archived' \| 'Merged' \| 'Provisional'` | Stored | Operational | `customers.status` |
| `mergedIntoCustomerId` | `string \| null` | Opt | `null` | Set only when `status === 'Merged'` | Stored | Operational | `customers.merged_into_id` |
| `marketingConsentStatus` | `enum` | Yes | `'Not Given'` | `'Not Given' \| 'Granted' \| 'Withdrawn' \| 'Legacy / Unverified'` | Stored | PDPA | `customer_consents` |
| `revision`, `updatedAt`, `createdAt` | `int/ISO` | Yes | `1` / ISO | `revision` monotonically incremented on write | Stored | Audit | `customers.*` |

### B. Complete Supporting Entities (`CM-A10`)
1. **`contactIdentifiers[]`**: `identifierId (PK)`, `customerId (FK)`, `identifierType ('email'|'phone')`, `rawValue`, `normalizedValue`, `verificationStatus ('Unverified'|'Operational'|'Verified')`, `provenance ('newsletter'|'enquiry'|'checkout'|'admin'|'legacy_migration')`, `isPrimary`, `createdAt`.
2. **`newsletterSubscriptions[]`**: `subscriptionId (PK)`, `customerId (FK)`, `emailNormalized`, `subscriptionStatus ('Subscribed'|'Unsubscribed'|'Legacy')`, `consentStatus`, `consentAt (null if Legacy)`, `consentSource`, `consentVersion (null if Legacy)`, `withdrawnAt`, `migrationDate`, `updatedAt`.
3. **`consentHistory[]`**: `consentEventId (PK)`, `customerId (FK)`, `channel ('email_newsletter')`, `fromStatus`, `toStatus`, `evidenceType ('explicit_form'|'admin_withdrawal'|'legacy_import_no_evidence')`, `consentVersion`, `source`, `recordedAt`.
4. **`duplicateReviewQueue[]`**: `reviewId (PK)`, `incomingSource ('enquiry'|'checkout'|'newsletter'|'admin'|'migration')`, `provisionalCustomerId`, `candidateCustomerIds[]`, `matchReasons[]`, `conflictingIdentifiers[]`, `sourceRecordRef`, `resolutionStatus ('Pending'|'Merged'|'KeepSeparate'|'Dismissed')`, `decisionBy`, `decisionNotes`, `createdAt`, `resolvedAt`.
5. **`customerIdAliases{}`**: `{ [oldOrMergedId]: canonicalCustomerId }` (resolves multi-hop chains `A -> B -> C` to root `C`, with cycle rejection).
6. **`mergeHistory[]`**: `mergeId (PK)`, `sourceCustomerId`, `targetCustomerId`, `beforeCounts`, `afterCounts`, `conflictingFields`, `consentPreserved`, `mergedBy`, `mergedAt`.
7. **`migrationState`**: `{ schemaVersion, lastMigratedAt, idempotentRuns, results[] }` (tracks `created`, `linked`, `skippedDuplicate`, `flaggedConflict`, `errors`).
8. **`THE_SPACE_TX_JOURNAL_V1` (Operation / Recovery Journal)**: `opId (PK)`, `idempotencyKey`, `operationType`, `status ('Pending'|'Committed'|'RolledBack'|'RecoveryRequired')`, `expectedRevisions{}`, `beforeSnapshots{}`, `error`, `createdAt`, `completedAt`.

---

## 6. Conceptual & Logical ER Diagram (`CM-A10`)

```mermaid
erDiagram
  CUSTOMERS ||--o{ CONTACT_IDENTIFIERS : "owns (shared values allowed)"
  CUSTOMERS ||--o{ CONSENT_HISTORY : "append-only PDPA log"
  CUSTOMERS ||--o{ NEWSLETTER_SUBSCRIPTIONS : "subscribes"
  CUSTOMERS ||--o{ DUPLICATE_REVIEW_QUEUE : "provisional / candidate"
  CUSTOMERS ||--o{ CUSTOMER_MERGE_HISTORY : "source / target"
  CUSTOMERS ||--o{ ENQUIRIES : "via canonical customerRefId"
  CUSTOMERS ||--o{ ORDERS : "via canonical customerRefId"
  ORDERS ||--|{ ORDER_ITEMS : "immutable snapshots"
  ORDERS ||--o{ PAYMENT_RECORDS : "manual USD payment/refund"
  TX_RECOVERY_JOURNAL ||--o{ CUSTOMERS : "coordinates multi-key write"
```

---

## 7. Customer Identity Resolution & Deduplication Rules (`CM-A02`, `CM-A09`)

### Unified Identity Matching Matrix (Prototype Policy)
| Incoming Evidence | Action |
|---|---|
| Trusted internal `customerRefId` | Resolve canonical `customerId` via `customerIdAliases` (`Active` target). |
| Exact `normalizedEmail` matching **1 Active** customer with **no conflicting phone/name evidence** | Operational auto-link allowed (not treated as auth/verified ownership). |
| Exact `normalizedEmail` with **conflicting phone, name, or shared family/org indicator** | Create/link `Provisional` or separate record + queue **Manual Review** (`duplicateReviewQueue[]`). |
| Exact `normalizedPhone` with missing or different email | **Manual Review** (never auto-merge). |
| Shared family / organization email or multiple matching customers | **Manual Review** (never randomly assign to A or B). |
| Email matches Customer A & Phone matches Customer B | **Manual Review** (never auto-merge). |
| Name-only match | **Never** auto-merge. |
| Archived customer | Do not auto-reactivate silently; surface to Admin or create new operational link with review note. |
| Merged customer (`status === 'Merged'`) | Resolve transparently to canonical `targetCustomerId` via alias chain. |
| Unverified `customerId` supplied directly by public browser | **Untrusted** — ignore and resolve via contact evidence rules above. |

- **Email-Only & Phone-Only Support (`CM-A09`)**:
  - *Newsletter*: Email required; `displayName = null` (never fabricate `firstName`/`lastName`).
  - *Enquiry / Checkout*: Workflow validation requires contact name + email/phone per form; historical incomplete records remain valid with UI fallback (`displayName || email || phone || customerId`).
- **MySQL Constraint Fix (`CM-A02`)**: Do **NOT** use global `UNIQUE(identifier_type, normalized_value)` on `customer_identifiers`. Use non-unique index `INDEX idx_ident_norm (identifier_type, normalized_value)` + `UNIQUE (customer_id, identifier_type, normalized_value)` so shared family/organization emails and shared phones across distinct natural persons are valid.

---

## 8. Newsletter Integration & Legacy Dual-Write Safety (`CM-A03`, `CM-A12`)

- **4 Consent States**: `Not Given`, `Granted`, `Withdrawn`, `Legacy / Unverified`.
- **Subscription vs Consent**: `subscriptionStatus` (`Subscribed | Unsubscribed | Legacy`) tracks list intent; `marketingConsentStatus` gates marketing eligibility. **`Legacy / Unverified` records are NOT eligible for marketing communications.**
- **Legacy `{ email, date }` Handling (`CM-A03`)**: Preserve `email`, `originalDate`, `originalSource: 'legacy_the_space_subscribers'`, and `migrationDate` separately. Never fabricate `consentTimestamp`, `consentVersion`, or privacy notice acceptance.
- **Single Authority (`CM-A12`)**:
  - `THE_SPACE_CUSTOMERS_V1` is the **sole authoritative source** of newsletter & consent state.
  - `the_space_subscribers` is **read-once migration input** (tracked in `migrationState`) + **controlled compatibility projection** containing only active `Subscribed && Granted` emails for legacy UI reads.
  - Repeated startup hydration checks `migrationState` and **never** re-imports or reactivates a `Withdrawn` consent record.
  - Resubscribing after `Withdrawn` requires explicit affirmative checkbox/action and records fresh `consentVersion` + `marketingConsentAt`.

---

## 9. Enquiry, Order & Cross-Storage Transaction Design (`CM-A04`)

- **No Native Multi-Key ACID Claim**: Browser `localStorage` cannot execute native cross-key ACID transactions.
- **Cooperative Coordination Protocol (`runCoordinatedTransaction`)**:
  1. Generate unique `opId` + check `idempotencyKey` (prevents duplicate submission/retry duplication).
  2. Acquire cooperative lock (`navigator.locks.request('the_space_storage_lock', ...)` with `localStorage` lease fallback + timeout).
  3. Validate pre-operation state & expected `revision` numbers on all target keys (`THE_SPACE_CUSTOMERS_V1`, `THE_SPACE_ORDERS_V1`, `THE_SPACE_CATALOG_V1`). Abort on stale revision (cross-tab protection).
  4. Write `Pending` entry (with `beforeSnapshots` & `expectedRevisions`) to `THE_SPACE_TX_JOURNAL_V1`.
  5. Execute ordered writes (`Customers -> Catalogue -> Orders -> Legacy Projection`).
  6. Verify post-write parseability & record existence; mark journal `Committed`.
  7. **On Failure / Reload Mid-Operation**: Replay `Pending` journal on startup or catch block to execute **compensating rollback** (skipping any key whose current `revision` was legitimately bumped by another tab? Lock prevents concurrent writes; if unexpected mismatch, flag `RecoveryRequired`). If rollback fails or quota exceeds, persist `status: 'RecoveryRequired'` and show **`RECOVERY REQUIRED`** dialog (never fake Success).
- **Write-Order Matrix**:
  - *New/Existing Customer + Enquiry*: `TxJournal(Pending)` -> `Customers(create/link)` -> `Orders(createEnquiry)` -> `LegacyEnq(append)` -> `TxJournal(Committed)`.
  - *New/Existing Customer + Purchase Request*: `TxJournal(Pending)` -> `Customers(create/link)` -> `Orders(createCheckoutOrder)` -> `TxJournal(Committed)`.
  - *Customer + Artwork Reservation / Conversion*: `TxJournal(Pending)` -> `Customers(verify)` -> `Catalog(Reserved)` -> `Orders(reserve/convert)` -> `TxJournal(Committed)`.
  - *Newsletter Subscribe*: `TxJournal(Pending)` -> `Customers(upsert sub + consent)` -> `LegacySubscribers(projection)` -> `TxJournal(Committed)`.
  - *Customer Merge / Archive*: `TxJournal(Pending)` -> `Customers(merge/archive + aliases)` -> `TxJournal(Committed)`.
  - *Data Import*: Reuse `THE_SPACE_PORTABILITY_SERVICE` pre-import backup + rollback + `RECOVERY REQUIRED`.
- **Production CI4/MySQL**: Uses single InnoDB `DB::transStart()` / `SELECT ... FOR UPDATE` row locks.

---

## 10. Payment History & Financial Metric Dictionary (`CM-A07`)

Reconciled strictly with `THE_SPACE_ORDER_SERVICE` (`USD`, integer cents, `integrationEnabled: false`):
- **Ambiguity Resolved**: `Completed Purchase` is defined as **`order.saleConfirmed === true && order.orderStatus !== 'Cancelled'`** (note: `confirmOrderSale()` sets `saleConfirmed = true` while `orderStatus` is `Confirmed` or `Completed`; `Pending` Purchase Requests and `Cancelled` orders are **NOT** completed purchases).
- **Alias Deduplication**: All customer-level counts & totals resolve `resolveEffectiveCustomerId(order.customerRefId)` so merged aliases (`A -> B -> C`) are **never double-counted**.
- **Historical Snapshot Priority**: Purchase history UI displays `orderItems[].artworkTitle`, `orderItems[].artistName`, `agreedUnitPriceCents`, and `transactionTimestamp` from immutable snapshots; live Catalogue metadata may appear as secondary label only.
- **18 Dashboard & Profile Metrics**: `Total Customers`, `Active`, `Archived`, `Merged`, `Newsletter Subscribers` (`Subscribed && Granted`), `Legacy / Unverified Subscribers`, `Customers with Enquiries`, `Customers with Orders`, `Customers with Completed Purchases`, `Collectors` (tag OR `>=1` completed purchase), `VIP Customers` (manual tag), `Repeat Customers` (`>=2` completed non-cancelled orders), `Outstanding Enquiries` (`New|Contacted|Quoted`), `Gross Completed Purchase Value (USD cents)`, `Total Recorded Payments (USD cents)`, `Total Refunds (USD cents)`, `Net Paid (USD cents)`, `Outstanding Balance (USD cents)`. Exact formulas documented in `Review/SG-MEDIA-01A-R1/CUSTOMER-METRIC-DICTIONARY.md`.

---

## 11. Back Office UI Specification (`BackEnd/manage-customers.html`)

Preserves `admin-style.css`, `#admin-sidebar`, `THE_SPACE_ADMIN_UI`, XSS escaping, and `320×568`–`1920×1080` responsiveness across 4 screens: `Customer Directory`, `Customer Profile` (6 tabs), `Duplicate Review`, and `Newsletter Subscribers` (detailed in `Review/SG-MEDIA-01A/CUSTOMER-UI-SPECIFICATION.md`).

---

## 12. Customer Merge & Alias Integrity (`CM-A05`)

- **Multi-Hop Chain (`A -> B -> C`)**: `resolveEffectiveCustomerId(id)` follows `customerIdAliases` iteratively with a `visited` `Set` (rejecting cycles!).
- **Guards**: Self-merge rejected; missing target rejected; merging into `Merged` target auto-resolves or rejects unless canonical; `Archived` source/target handled explicitly.
- **Consent Protection (`CM-A05`)**: Merging never auto-broadens `Not Given` or `Withdrawn` to `Granted`. If either source or target is `Withdrawn` while the other is `Granted`, set `Withdrawn` (or `Conflict — Review Required`) until explicit fresh consent.
- **Immutable Snapshots**: `buyerSnapshot`, `contactSnapshot`, `orderItems[]`, price snapshots, `paymentRecords[]`, and historical IDs are never rewritten.

---

## 13. PDPA & Security Considerations

- Browser-local prototype storage is **not** production confidentiality; no real PII in test fixtures/Review ZIPs; HTML-escape all rendered fields. Production phase requires server-side RBAC, encrypted DB, and legal confirmation of retention & erasure-anonymization policy.

---

## 14. Data Portability Compatibility (`CM-A06`)

- **`client_uat` Export (Default)**: Excludes `THE_SPACE_CUSTOMERS_V1`, `orders`, `legacy*`, `duplicateReviewQueue`, `mergeHistory`, `migrationState`, `THE_SPACE_TX_JOURNAL_V1`, and private notes; requires Owner review for free-text/unpublished items.
- **`private_backup` Export**: Includes `THE_SPACE_CUSTOMERS_V1` + `orders` + `legacy*` with privacy warning & secret stripping.
- **`settings_only` Import**: Preserves `THE_SPACE_CUSTOMERS_V1` & `THE_SPACE_TX_JOURNAL_V1` **byte-for-byte**.
- **Legacy Bundle Compatibility**:
  - *Legacy UAT V1 bundle on destination with compatible/empty customers*: Preserves destination Customer Master if no conflicting orders; rejects if incompatible retained orders exist.
  - *Legacy Private Backup (has `orders` without `data.customers`)*: Hydrates `customerRefs` + `legacySubscribers` into staged `THE_SPACE_CUSTOMERS_V1` and validates all refs **before** committing; rejects if incompatible with retained destination customers.
- Approved `Release/UAT-V1-FINAL/` archives remain untouched.

---

## 15. Future NFC Readiness (`CM-A08`)

Preserves strict separation of `Customer`, `Purchaser`, `Collector`, `Current Verified Owner`, and `Certificate Holder`. Customer Merge/payment does not establish verified ownership.

---

## 16. CI4 & MySQL Migration Mapping (`CM-A02`, `CM-A10`)

Maps all 11 entities to normalized InnoDB tables with `INDEX (identifier_type, normalized_value)` (supporting shared emails/phones), `FK ON DELETE RESTRICT`, and InnoDB row-level transactions. (`NOT STARTED`.)

---

## 17. Acceptance Test Matrix (`TC-CUS01` – `TC-CUS57`, `CM-A11`)

All **57** planned test cases (`TC-CUS01`–`TC-CUS33` expanded + `TC-CUS34`–`TC-CUS57`) are specified in full in `Review/SG-MEDIA-01A-R1/ACCEPTANCE-TEST-MATRIX-V2.md`, all status **`NOT EXECUTED`**.

---

## 18. Explicit Prototype / Production Boundaries

- **Prototype**: Browser-local `localStorage` + cooperative `navigator.locks` + `THE_SPACE_TX_JOURNAL_V1`; UI-only Newsletter status; `USD`; `integrationEnabled: false`; `Wine Mode OFF`.
- **Production Deferred**: CI4 + MySQL, RBAC/Auth, ESP integration, Payment Gateway, and hosting security verification (`HOST SECURITY VERIFICATION PENDING`).
