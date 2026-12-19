# DATABASE-AUDIT-STANDARD.md — Mandatory Database Audit & Data Accountability Standard

- **Project**: `THE-SPACE-GALLERY` (*The Collected Space* / *The Space*)
- **Status**: **MANDATORY ARCHITECTURAL REQUIREMENT** *(Registered in `SG-CI4-RECOVERY-01A`, 2026-12-18)*
- **Applies To**: Phase 05 (Database Schema & Migrations), Phase 06 (Models & Services), Phase 07 (Back Office CRUD), Phase 08 (Frontend DB Integration), Phase 09 (Remove Mock Data), Future Production Modules, Data Migration, API Integration, Backup & Restore, Security & Acceptance Testing.

---

## 1. Permanent Architectural Requirement

Every mutable business record in the Production database MUST record who created it, when it was created, who last updated it, and when it was last updated. This requirement is **permanent and non-optional** and cannot be deferred post-MVP.

---

## 2. Standard Audit Fields (Mutable Business Tables)

| Field | Recommended Type | Nullability | Default / Behavior | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `created_by` | `BIGINT UNSIGNED` (FK -> `users.id` or Actor Master) | `NULL` *(only for verified anonymous/system/legacy-unknown with `created_by_type`)* | Server-resolved | Actor who created the record |
| `created_at` | `DATETIME(6)` (UTC) | `NOT NULL` | Server UTC timestamp | Exact UTC creation timestamp |
| `updated_by` | `BIGINT UNSIGNED` (FK -> `users.id` or Actor Master) | `NULL` | `NULL` on INSERT | Actor who performed the latest real update |
| `updated_at` | `DATETIME(6)` (UTC) | `NULL` | `NULL` on INSERT | Exact UTC timestamp of the latest real update |

> **Compatibility Verification Note**: `DATETIME(6)` microsecond precision MUST be verified against CI4 `4.7.7` `MySQLi` driver and target hosting **MariaDB 10.6.28** in Phase 05 before finalizing migration definitions. Store all timestamps in **UTC** and convert to user/display timezone (`Asia/Bangkok`) at the presentation layer.

---

## 3. INSERT & UPDATE Rules

### 3.1 INSERT Rules
- `created_by` MUST come from the authenticated server-side context (or explicit server-side actor/system context).
- `created_at` MUST be generated server-side in UTC.
- `updated_by` MUST be `NULL` on INSERT.
- `updated_at` MUST be `NULL` on INSERT.
- Client requests MUST NOT be trusted to supply or override `created_by`, `created_at`, `updated_by`, or `updated_at`.

### 3.2 UPDATE Rules
- `created_by` and `created_at` MUST be preserved (immutable after INSERT) across Models, Controllers, APIs, Imports, and manual updates.
- `updated_by` MUST record the actual server-authenticated actor performing the change.
- `updated_at` MUST be updated only when business data actually changes (**no-op updates MUST NOT mutate `updated_at` / `updated_by` or emit false audit events**).

---

## 4. Actor Identity & Accountability

- **Supported Actor Types**:
  1. `admin_user` / Authenticated Back Office User
  2. `customer_user` / Authenticated Customer (if customer accounts are introduced)
  3. `anonymous_public` / Anonymous Public User (e.g., public enquiry or newsletter consent)
  4. `system` / System Process
  5. `cron_task` / Automated Task
  6. `import` / Data Import Process
  7. `migration` / Schema/Data Migration Process
- **Referential Integrity**: Actor foreign keys (`created_by`, `updated_by`) MUST reference a controlled User/Actor Master table (not uncontrolled polymorphic IDs). `Customer Master ID` MUST NOT be conflated with `Authenticated User ID`.
- **Anonymous / Legacy Unknown Actors**: Record explicit `actor_type` / provenance columns rather than fabricating an admin actor ID.

---

## 5. Legacy Data Migration & Original Metadata

When migrating from `localStorage`, `IndexedDB`, `data.js`, or `THE_SPACE_UAT_BUNDLE_V1`:
- Preserve stable Entity IDs (`NP-01`, `CUS-*`, `ORD-*`, slugs), artwork ownership, and media associations.
- Preserve evidenced original `created_at` / `updated_at` metadata where present; separate original record metadata from import provenance (`imported_at`, `imported_by`).
- **Never fabricate original creation timestamps** for legacy records lacking timestamp evidence; document explicit Legacy Exception & Provenance rules in the Phase 05 Database Dictionary.

---

## 6. Immutable & Append-Only Tables

Tables representing historical or financial evidence MUST be **append-only** (no destructive `UPDATE`/`DELETE` to rewrite history):
- `payment_records` (manual payments & refunds)
- `consent_events` (PDPA consent history)
- `order_status_history`
- `customer_merge_history`
- `audit_logs`

If a table (e.g., immutable append-only log or technical junction table) omits `updated_by` / `updated_at`, the Phase 05 Database Dictionary MUST document the rationale and alternative traceability mechanism.

---

## 7. Central Audit Log Architecture (`audit_logs`)

### 7.1 Core Columns
`audit_id` (PK), `actor_id`, `actor_type`, `module`, `entity_type`, `entity_id`, `action`, `event_timestamp` (`DATETIME(6)` UTC), `old_values` (redacted JSON/TEXT), `new_values` (redacted JSON/TEXT), `correlation_id`, `transaction_id`, `source_provenance`.

### 7.2 Required Module Coverage
Artists, Artworks, Exhibitions, Journal, Content, Spaces, Website Settings, Media Management, Customers, Customer Consent, Enquiries, Orders, Artwork Reservation, Sale Confirmation, Manual Payments, Refunds, User Management, Roles & Permissions, Data Import / Export.

### 7.3 Transaction Integrity
- Critical business mutations and their `audit_logs` insert MUST execute within the **same database transaction** (`$db->transBegin()` / `transCommit()` / `transRollback()`).
- A failed business mutation MUST NOT leave an `audit_logs` entry claiming success.
- Failed security/authorization attempts MUST be logged separately as security events without implying business mutation success.

### 7.4 Privacy & Security
- NEVER log passwords, secrets, tokens, or payment credentials.
- Redact sensitive PII fields; enforce strict RBAC on reading `audit_logs`; protect `audit_logs` as append-only; define retention and Owner approval rules.

---

## 8. Database Compatibility Target

- **Local Development**: MariaDB `11.4.14` (`127.0.0.1:3307`)
- **Minimum Deployment Compatibility Target**: **MariaDB `10.6.28`** (HostNeverDie / DirectAdmin)
- **Standards**: `InnoDB`, `utf8mb4`, `utf8mb4_unicode_ci`, explicit PK/FK/Unique/Index/Check constraints compatible with both `10.6.28` and `11.4.14`. Avoid `11.4`-only or MySQL `9.x`-only SQL syntax, collations, or JSON functions. Hosting compatibility testing is a mandatory release gate.

---

## 9. Phase 05 Database Dictionary Requirement

Every table and field in Phase 05 MUST be documented in a structured Database Dictionary (exportable to Excel for acceptance) with:
`Table Name`, `Field Name`, `Data Type`, `Length / Precision / Scale`, `Allow NULL`, `Default Value`, `Primary Key`, `Foreign Key`, `Unique Constraint`, `Index`, `Description / Business Purpose`, `Data Ownership`, `Data Source / Provenance`, `Audit Field Classification`, `Data Sensitivity`, `Compatibility Notes`.
