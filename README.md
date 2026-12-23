# The Space (`THE-SPACE-GALLERY`)

**The Collected Space** is a cultural network and gallery web platform based in Chiang Mai, Thailand (*Art · Wine · Policy · Way of Life · Health*, Space No. 01: San Sai Art Space). Both the Public Storefront and Back Office run on **CodeIgniter 4.7.7**, **PHP 8.3**, and **MariaDB** as the sole source of truth.

## Live Status (2026-12-23)

- Branch `ci4-production`; HEAD and `origin/ci4-production`: `ba46451`
- Local/remote parity: **ahead/behind `0/0`**
- DEV and TEST migration history: `10/10`
- Smoke: PASS
- P05A/P05B database integrity: PASS
- P06A: PASS
- P06A1: `35/35 PASS`
- Newsletter permanent regression: `15/15 PASS`
- P06B: `13 PASS / 1 FAIL` (`WP01_v4_privilege_matrix_match`)
- Hosting, staging, Browser E2E, backup/restore, production UAT and production release remain pending or blocked

---

## Architecture Summary

- **Framework**: CodeIgniter 4.7.7 on PHP 8.3 (Composer 2)
- **Database**: MariaDB (`11.4.14` local dev on `127.0.0.1:3307`; compatible with `10.6.28+` hosting) via `MySQLi`
  - **Runtime principal**: `sg_app` (least-privilege DML only; append-only ledgers grant `SELECT, INSERT` only)
  - **Migration principal**: `sg_migrator` (used exclusively via `tools\ci4\migrate.php`)
- **Frontend & Admin UI**: Server-rendered CI4 PHP views (`app/Views/frontend/`, `app/Views/backend/`), Vanilla CSS/JS, Google Fonts (`Inter`, `Cormorant Garamond`, `IBM Plex Sans Thai`). All active public pages use MariaDB as the sole source of truth with dynamic SEO/OG meta (`layouts/seo_meta.php`), CSRF-protected forms (`POST /contact/submit`, `POST /newsletter/subscribe`, `POST /checkout/submit`), and stripped `public/assets/js/main.js` (`1,936` lines / `80,299` bytes, `?v=filemtime` cache-busted across 22 views).
- **Private Media Storage**: Zero upload directories under `public/`. All uploaded media are stored privately in `writable/uploads/media/YYYY/MM/` and served via `GET /media/{media_uid}` (`app/Controllers/Media.php`). Placeholders tracked: `writable/uploads/.gitkeep`, `writable/uploads/media/.gitkeep`, `writable/uploads/media/index.html`.
- **Security Invariants**: Global CSRF protection on all POST endpoints, RBAC guards (`PermissionFilter` / `RbacService`), fail-closed Wine Mode (`wineEnabled = false` hides links and returns HTTP `404` on `/wine` & `/wine-detail`), and fail-closed payment locks (`currency = USD`, `integrationEnabled = false`, `bankTransferEnabled = false`).

---

## Directory Structure

- `app/Controllers/Frontend/` & `app/Views/frontend/` — Public storefront controllers, views, and shared `layouts/`
- `app/Controllers/Backend/` & `app/Views/backend/` — Authenticated Back Office controllers, views, and `layouts/`
- `app/Services/` & `app/Models/` — Transactional domain services (audit-logged) and CI4 models
- `app/Database/Migrations/` — 10 forward-only InnoDB migrations (`000001`–`000010`)
- `public/` — Only permitted web root (`public/assets/` and `public/assets/admin/`)
- `tools/ci4/` — Guarded CLI tools (`migrate.php`, `seed.php`, `import_owner_media.php`, etc.)
- `docs/` — Architecture, audit standards, work logs, and DBA least-privilege grant scripts

---

## Local Setup Instructions

1. Install dependencies (if needed):
   ```powershell
   composer install
   ```
2. Configure local `.env` with your MariaDB host (`127.0.0.1`), port (`3307`), database (`space_gallery_dev`), runtime (`sg_app`), and migration (`sg_migrator`) credentials. *(Never commit `.env`.)*
3. Check or apply migrations via the guarded CLI runner:
   ```powershell
   php tools\ci4\migrate.php --group=migration_dev --confirm-db=space_gallery_dev --action=status
   php tools\ci4\migrate.php --group=migration_dev --confirm-db=space_gallery_dev --action=up
   ```
4. Apply any new least-privilege runtime grants as DBA/root from `docs/work-logs/` (`owner-artist-awards-grants.sql`, `owner-phase05c-customer-grants.sql`, `owner-phase05c-orders-grants.sql`).
5. Start the local server:
   ```powershell
   php spark serve --port=8080
   ```
   - Public storefront: `http://localhost:8080/`
   - Back Office login: `http://localhost:8080/backend/login`
6. Run verification tests:
   ```powershell
   php tests\p06b_acceptance.php
   php tests\smoke.php
   ```

---

## Production Deployment Checklist

- Set `CI_ENVIRONMENT = production` in hosting `.env` (disable debug toolbar/error traces).
- Set `app.baseURL` to your canonical `https://` production URL.
- Set `cookie.secure = true` (and keep `httponly = true`, `samesite = 'Lax'`).
- Point web server `DocumentRoot` **strictly to `/public`** (never expose project root, `.env`, `app/`, or `writable/`).
- Provision separate least-privilege runtime and migration MariaDB accounts (never use `root` for runtime; keep `audit_logs`, `consent_events`, `customer_merge_history`, `order_status_history`, and `payment_records` append-only).
- Confirm `writable/cache`, `writable/logs`, `writable/session`, and `writable/uploads/media/YYYY/MM` have web-server ownership and `750`/`640` permissions outside the web root (no uploads go under `public/`).
- Apply the 3 runtime least-privilege grant SQL files from `docs/work-logs/` (`owner-artist-awards-grants.sql`, `owner-phase05c-customer-grants.sql`, `owner-phase05c-orders-grants.sql`).
- Exclude `.env`, `writable/` runtime files/uploads, `tests/`, `.sql` dumps, `.docx` files, and local dev scripts (e.g., `reset_dev_admin_password.*`) from deployment packages and Git commits.

---

## Key Documentation

- [`AGENTS.md`](AGENTS.md) — AI Context Entry Point & Verified CLI Commands
- [`.ai-rules.md`](.ai-rules.md) — Governance, Security & Single-Source-of-Truth Rules
- [`BACKEND_PARITY_AUDIT.md`](BACKEND_PARITY_AUDIT.md) — Back Office Parity Audit (`14/14 Done`)
- [`E2E_INTEGRATION_AUDIT.md`](E2E_INTEGRATION_AUDIT.md) — Backend-to-Frontend Integration Audit (`14/14 Wired & Verified`)
- [`FRONTEND_PARITY_AUDIT.md`](FRONTEND_PARITY_AUDIT.md) — Public Frontend Parity Audit (Batches F1–F4 Complete)
- [`DEMO-GUIDE.md`](DEMO-GUIDE.md) — UAT & E2E Walkthrough Guide
