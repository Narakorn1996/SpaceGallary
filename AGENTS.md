# AGENTS.md — AI Context Entry Point

## 1. Project Identity & Workspace Boundary

- **Project ID**: `THE-SPACE-GALLERY`
- **Project Name**: `The Space` (`The Collected Space`)
- **Expected Workspace Root**: `C:\Dev Projects\SpaceGallary-Production-CI4`
- **Git Repository**: Initialized locally (verify current Git repository root, active branch, `HEAD`, and working tree dynamically before starting work).

### Mandatory Pre-Work Verification

Before performing any analysis, file edit, or command execution, every AI agent MUST verify:

1. **Workspace Root & Working Directory**: Confirm the active working directory is `C:\Dev Projects\SpaceGallary-Production-CI4`. If it does not match, **stop immediately** and report the mismatch.
2. **Project ID Match**: Confirm the task belongs to `THE-SPACE-GALLERY` (`The Space`).
3. **Git Status Verification**: Verify dynamically from live Git state that `git rev-parse --show-toplevel` matches `C:\Dev Projects\SpaceGallary-Production-CI4`, and confirm the active branch, current `HEAD`, and working tree status before making changes.
4. **Workspace Isolation**: Do NOT access, read, or reference source code, AI rules, or conversation context from any other project outside `C:\Dev Projects\SpaceGallary-Production-CI4`.
5. **Path Convention**: Use workspace-relative paths (e.g., `app/Views/frontend/home/index.php`, `app/Controllers/Backend/Auth.php`) as the primary reference format.

---

## 2. Current Verified Project Status (2026-12-23)

- **Back Office Parity (`BACKEND_PARITY_AUDIT.md`)**: **`14/14` modules `[x] Done`** — Batches A #1–#5 (Dashboard, Settings, Spaces, Content M13, Artworks), B #6–#8 (Exhibitions `space_id` migration, Artists `artist_awards` migration, Journal parity columns migration), and C #9–#11 (Server-side Data Portability + Phase 05C P1 Customer Master 7-table & Orders/Payments 6-table migrations).
- **E2E Backend-to-Frontend Integration (`E2E_INTEGRATION_AUDIT.md`)**: **`14/14` items `[x] Wired & Verified`** — Global `$siteSettings`, fail-closed Wine Mode gate, server-rendered payment methods, Shop, Events/Exhibitions, Journal (with SEO/OG meta), Home, Newsletter Popup, Sansai, Contact (`POST /contact/submit` → `enquiries`), and Artist Profile extras (`current_exhibitions`, `awards`).
- **Frontend Parity (`FRONTEND_PARITY_AUDIT.md`)**: **Batches F1–F4 `[x] Done` (`19/19` active public pages)** — F1 (`data.js` cleanup across 6 views), F2 (4 public enquiry/booking forms → CSRF `POST /contact/submit` → `enquiries`), F3 (`layouts/footer.php` → `POST /newsletter/subscribe`; `shop/checkout.php` → CSRF `POST /checkout/submit` → `Pending / Unpaid` `orders` / `order_items`, gateway fail-closed), F4 (shared `layouts/seo_meta.php` across 10 core public pages; `journal/detail.php` inline SEO preserved).
- **Artist Linked Artworks**: `ArtistService`, `ArtworkService`, `Frontend/Artists`, `app/Views/frontend/artists/detail.php`, and `app/Views/backend/artists/form.php` load and display artworks linked via `artworks.artist_id` (published-only on public profile; read-only list with edit links in Back Office editor).
- **`public/assets/js/main.js` Hardening & Cleanup**:
  - `<html data-mode="<?= !empty($staticExport) ? 'static' : 'ci4' ?>">` in `app/Views/frontend/layouts/main.php`.
  - `renderNewsletterSocialSection()` guards against `data-mode="ci4"` and `data-db-social-authoritative="1"` on `#splashSocialSection`.
  - Dead prototype IIFEs/services removed (`7,411` lines / `321,585` bytes → **`1,936` lines / `80,299` bytes**, `-75.0%`, `DEAD_REF_HITS=0`).
  - Preserved: production UI helpers, cart drawer (`the_space_cart`), `renderPaymentMethodCards()` (`data-db-payment-authoritative`), `renderNewsletterSocialSection()` (guarded), `applyGlobalWineVisibility()` (fail-closed), and `THE_SPACE_SETTINGS_SERVICE` (kept for admin-gated `demo/settings.php`).
  - Cache-busting `?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>` added across all `22` frontend views loading `assets/js/main.js`.
- **Upload Storage**: Zero upload directories under `public/`. All uploads go privately to `writable/uploads/media/YYYY/MM/` and are served via `GET /media/{media_uid}` (`app/Controllers/Media.php`). Placeholders tracked: `writable/uploads/.gitkeep`, `writable/uploads/media/.gitkeep`, `writable/uploads/media/index.html` (actual uploaded media ignored by `.gitignore`).
- **Deferred / Unchanged Items**: `wine/index.php` & `wine/detail.php` (HTTP `404`-gated while `wineEnabled = false`), `demo/settings.php` (admin-gated, uses `THE_SPACE_SETTINGS_SERVICE`), `#am` account modal placeholder toast in `layouts/cart.php`, `shop/index.php` modal (`Enquire` button only; no `Add to cart`), and live payment gateway integration (fail-closed).
- **Database Migrations**: **10 forward-only migrations** (`000001`–`000010`, `batch=8`) applied on both `space_gallery_test` and `space_gallery_dev` (MariaDB `11.4.14` on `127.0.0.1:3307`; target compatibility MariaDB `10.6.28+`).
- **Git Status**: Active branch `ci4-production`; HEAD `ba46451` (`ba46451375b95dbb75f709fb5545b244e575bbf2`).
- **Git Remote Parity**: Verified `origin/ci4-production` matches local HEAD at `ba46451375b95dbb75f709fb5545b244e575bbf2`; ahead/behind `0/0`.
- **Immediate Follow-up**: Add permanent `tests/media_visibility_regression.php` for published/draft/unpublished media visibility. No source fix or commit is to be assumed until the regression evidence identifies one.
- **Verification**:
  - `node --check public/assets/js/main.js`: `PASS` (`exit code: 0`)
  - `php -l` on modified PHP controllers/views/services: `PASS`
  - `php tests/smoke.php`: `PASS` (`public pages, assets, 404, CSRF, login, 14 admin pages, logout`)
  - `php tests/newsletter_regression.php`: `PASS` (`15/15`)
  - `php tests/p06a1_acceptance.php`: `PASS` (`35/35`)
  - `php tests/p06b_acceptance.php`: `FAIL=1 PASS=13` — `WP01_v4_privilege_matrix_match` remains open (`entries=104 schema_privs=0`)
  - 5-point Incognito E2E Smoke Test (`http://localhost:8080`): **`5/5 PASS`** (including live CSRF+DB persistence for `enquiries`, `newsletter_subscriptions`, and `consent_events`, zero log errors).

---

## 3. Verified CLI Commands for Agents

- **Check migration status (DEV — uses `sg_migrator`, never `spark migrate`):**
  ```powershell
  php tools\ci4\migrate.php --group=migration_dev --confirm-db=space_gallery_dev --action=status
  ```
- **Apply pending migrations (TEST / DEV):**
  ```powershell
  php tools\ci4\migrate.php --group=migration_test --confirm-db=space_gallery_test --action=up
  php tools\ci4\migrate.php --group=migration_dev --confirm-db=space_gallery_dev --action=up
  ```
- **Start local development server:**
  ```powershell
  php spark serve --port=8080
  ```
- **Run acceptance & smoke suites:**
  ```powershell
  php tests\p06b_acceptance.php
  php tests\smoke.php
  ```

### Git Hygiene Reminder

**NEVER** commit or stage:
- `.env` (contains local credentials)
- `writable/` logs, sessions, cache files, or uploaded media
- `.sql` database dumps or `.docx` source documents
- Local one-off dev helper scripts such as `tools/ci4/reset_dev_admin_password.ps1` / `tools/ci4/reset_dev_admin_password.php`

---

## 4. Mandatory Context Reading Order

1. `AGENTS.md` (this file — entry point & verified commands)
2. `.ai-rules.md` (governance, MariaDB single-source-of-truth & security invariants)
3. `BACKEND_PARITY_AUDIT.md`, `E2E_INTEGRATION_AUDIT.md`, & `FRONTEND_PARITY_AUDIT.md` (module, integration & storefront parity status)
4. `docs/PROJECT-CONTEXT.md` (architecture, stack, inventory, and data flow)
5. `docs/PROJECT-STATUS.md` (implementation status, risks, and open questions)
6. `README.md` (overview, setup, and deployment checklist)

### Mandatory AI Work Log

Before reporting the outcome of each project task, create or update its Markdown work log in `docs/work-logs/` following section 6 of `.ai-rules.md`. Include the log path in the final response.
