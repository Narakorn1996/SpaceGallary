# SG-MEDIA-01A — Known Prototype Limitations Register

**Project**: `THE-SPACE-GALLERY` (*The Collected Space*)  
**Milestone**: 16A — Customer Management  
**Status**: `MILESTONE 16A — CUSTOMER MANAGEMENT — ACCEPTED AND CLOSED WITH KNOWN PROTOTYPE LIMITATIONS`  
**Production Readiness**: `NOT APPROVED`

---

## 1. Storage Architecture
- Structured prototype data (Customers, Orders, Catalogue, Settings, Journal, Transaction Journal) is stored in browser-local `localStorage`.
- Binary media blobs are stored in browser-local IndexedDB (`THE_SPACE_MEDIA_DB`).
- There is no central production database (MySQL/InnoDB).
- Subject to browser storage quotas, private/incognito eviction, and manual site-data clearing.
- No automatic synchronization exists between different devices, browsers, or origins.

## 2. Single Authoritative Writer
- Reliable Web Locks (`navigator.locks.request`) are required for protected multi-key mutations and Catalogue writes; unsupported environments fail closed.
- Competing writer tabs may be rejected under `SINGLE-WRITER POLICY` (`WRITER_LEASE_LOCK`).
- Explicit writer ownership release, tab reload, or tab navigation may be required to transfer authorship.
- Browser-local coordination is a Prototype safeguard and is **not** native database ACID.
- Universal multi-user concurrency guarantees are **not** claimed.

## 3. Recovery
- Tested partial-write recovery scenarios (`DS07`, `DS08`, `CUS-C03`) are supported via `THE_SPACE_TX_JOURNAL_V1`.
- Unknown, corrupted, or newer-revision states fail closed and enter `RecoveryRequired`.
- `RecoveryRequired` may require administrator intervention or restoration from a verified backup (`Full Private Backup`).
- Unresolved recovery records are never cleared automatically.

## 4. Payment and Refund
- Payment and refund records in `BackEnd/manage-orders.html` are manual prototype records only.
- No real payment processing or payment gateway integration is active (`Payment Integration: Disabled`).
- Idempotency is verified within tested operation and retry scope (`CW10`, `CUS-C04`).
- UI attempt keys (`payAttemptKey`, `rfdAttemptKey`) do not establish universal duplicate protection across every browser restart or new modal session.

## 5. Customer Privacy
- No production-grade authentication or role-based access control (RBAC) exists in the static Prototype.
- No production-grade confidentiality or encryption at rest exists for `localStorage` or exported JSON backups.
- Actual customer PII must **not** be stored in any public Prototype deployment.
- Marketing email delivery remains disabled.
- Final privacy notice and data retention policy remain pending formal approval.

## 6. Acceptance Evidence
- Authoritative `TC-CUS01`–`TC-CUS65` statuses are recorded truthfully: **64 `PASS — Actual Runtime`** and **1 `PASS — Static Verification`** (`TC-CUS33`: `30/30` Base64 + `3/3` Brand Logos vs `50ca0b2`).
- `Owner Browser Verification` remains `PENDING` (`PA-03`).
- `Actual Hosting Security` remains `VERIFICATION PENDING` (`PA-04`).
- Universal production-grade acceptance is **not** claimed.

## 7. Production Migration Requirements (CI4 / MySQL)
The following must be implemented during Future Phase CodeIgniter 4 / MySQL development:
1. Server-side authentication and authorization (RBAC).
2. Relational data model and foreign-key constraints.
3. MySQL/InnoDB ACID transaction boundaries.
4. Server-side concurrency and row/record locking.
5. Durable server-side idempotency keys.
6. Automated database backup and point-in-time recovery.
7. Personal data protection (encryption, access audit, PDPA/GDPR compliance).
8. Tamper-evident audit and activity logging.
9. Multi-user synchronization across devices and sessions.
10. Real payment gateway and newsletter/ESP integration, if approved.
