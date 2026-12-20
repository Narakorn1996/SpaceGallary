# Work Log — Upload Paths Audit & Production Directory Preparation

- **Date:** 2026-12-20
- **Project:** `THE-SPACE-GALLERY` (`The Collected Space`)
- **Workspace:** `C:\Dev Projects\SpaceGallary-Production-CI4`

## Audit Findings

- **No upload directories under `public/`** — all uploaded media are stored privately outside the web root and served via `app/Controllers/Media.php` (`GET /media/{media_uid}`).
- **Centralized upload storage path:**
  - `writable/uploads/media/YYYY/MM/` (`WRITEPATH . 'uploads/media/' . gmdate('Y/m')`)
  - Called via `mkdir($storageDir, 0750, true)` in:
    - `app/Services/MediaStorageService.php` (lines 59–60 — used by Artists, Artworks, Exhibitions, Spaces, Content, and Journal)
    - `tools/ci4/import_owner_media.php` (lines 109–110 — CLI owner media import)
- **Root cause of production `mkdir(): Permission denied`:**
  - `.gitignore` previously ignored `/writable/*/*` (keeping only `!/writable/*/index.html`), so `writable/uploads/media/` was omitted from Git deployments and could not be created if the web server user lacked write ownership on `writable/uploads/`.

## Changes Completed

1. Created placeholders:
   - `writable/uploads/.gitkeep`
   - `writable/uploads/media/.gitkeep`
   - `writable/uploads/media/index.html`
2. Updated `.gitignore` to track `writable/uploads/.gitkeep`, `writable/uploads/media/.gitkeep`, and `writable/uploads/media/index.html` while ignoring all uploaded files inside `writable/uploads/media/*`.

## Verification

- Verified `git check-ignore` tracks placeholders and ignores `writable/uploads/media/2026/12/sample.jpg`.
- No application code or database changes were made. No Git commit, push, or deployment was performed.
