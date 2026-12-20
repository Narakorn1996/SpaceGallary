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

## 2. Current Verified Project Status (2026-12-20)

- **Back Office Parity (`BACKEND_PARITY_AUDIT.md`)**: **`14/14` modules `[x] Done`** — Batches A #1–#5 (Dashboard, Settings, Spaces, Content M13, Artworks), B #6–#8 (Exhibitions `space_id` migration, Artists `artist_awards` migration, Journal parity columns migration), and C #9–#11 (Server-side Data Portability + Phase 05C P1 Customer Master 7-table & Orders/Payments 6-table migrations).
- **E2E Backend-to-Frontend Integration (`E2E_INTEGRATION_AUDIT.md`)**: **`14/14` items `[x] Wired & Verified`** — Global `$siteSettings`, fail-closed Wine Mode gate, server-rendered payment methods, Shop, Events/Exhibitions, Journal (with SEO/OG meta), Home, Newsletter Popup, Sansai, Contact (`POST /contact/submit` → `enquiries`), and Artist Profile extras (`current_exhibitions`, `awards`).
- **Database Migrations**: **10 forward-only migrations** (`000001`–`000010`, `batch=8`) applied on both `space_gallery_test` and `space_gallery_dev` (MariaDB `11.4.14` on `127.0.0.1:3307`; target compatibility MariaDB `10.6.28+`).
- **Verification**:
  - `php tests\p06a1_acceptance.php`: `PASS=35 FAIL=0`
  - `php tests\p06b_acceptance.php`: `PASS=14 FAIL=0`
  - `php tests\smoke.php`: `PASS` (including HTTP `404` checks on `/wine` and `/wine-detail`)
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
- `writable/` logs, sessions, or cache files
- Local one-off dev helper scripts such as `tools/ci4/reset_dev_admin_password.ps1` / `tools/ci4/reset_dev_admin_password.php`

---

## 4. Mandatory Context Reading Order

1. `AGENTS.md` (this file — entry point & verified commands)
2. `.ai-rules.md` (governance, MariaDB single-source-of-truth & security invariants)
3. `BACKEND_PARITY_AUDIT.md` & `E2E_INTEGRATION_AUDIT.md` (module & integration status)
4. `docs/PROJECT-CONTEXT.md` (architecture, stack, inventory, and data flow)
5. `docs/PROJECT-STATUS.md` (implementation status, risks, and open questions)
6. `README.md` (overview, setup, and deployment checklist)

### Mandatory AI Work Log

Before reporting the outcome of each project task, create or update its Markdown work log in `docs/work-logs/` following section 6 of `.ai-rules.md`. Include the log path in the final response.
