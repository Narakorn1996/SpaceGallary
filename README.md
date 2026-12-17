# The Space (`THE-SPACE-GALLERY`)

## CodeIgniter 4

**รับช่วงงานต่อ** — [แผนพัฒนา CI4 ทั้ง 9 Phase และเกณฑ์ตรวจรับ](docs/CI4-DEVELOPMENT-ROADMAP.md)

The active PHP entry point is `public/index.php`. Follow [CI4 setup](docs/CI4-SETUP.md) for Docker, Composer, Back Office credentials and HTTP tests. Edit the CI4 views and public assets directly. The separate demo exports static copies.

## Project Overview

**The Space** is a cultural network and gallery web platform based in Chiang Mai, Thailand (*Art · Wine · Policy · Way of Life · Health*, Space No. 01: San Sai Art Space). The storefront and Back Office run through CodeIgniter 4.7.7 on PHP 8.3.

> For current implementation status, verification state, known issues, and open questions, see [`docs/PROJECT-STATUS.md`](docs/PROJECT-STATUS.md).
> For full architectural and onboarding details, see [`docs/PROJECT-CONTEXT.md`](docs/PROJECT-CONTEXT.md).
> For upcoming client requirements and Milestone 09–17 roadmap, see [`docs/CLIENT-REQUIREMENTS-BACKLOG.md`](docs/CLIENT-REQUIREMENTS-BACKLOG.md).

---

## Technology Stack

- **FrontEnd & Admin UI**: HTML5, CSS3, Vanilla JavaScript, Google Fonts (`Inter`, `Cormorant Garamond`, `IBM Plex Sans Thai`)
- **Runtime**: PHP 8.3, CodeIgniter 4.7.7, Composer 2
- **Persistence**: browser localStorage and IndexedDB pending MySQL integration

## Directory Structure

- `app/Views/frontend/` and `app/Views/backend/` contain the editable PHP page sources.
- Each section has a `layouts/` folder. Login and logout are in `app/Views/backend/auth/`.
- `app/Controllers/`, `app/Filters/` and `app/Config/` handle HTTP requests, access and routes.
- `public/` is the only web root. Use `public/assets/` for storefront assets and `public/assets/admin/` for admin assets.
- `tools/prototype/` preserves the inactive PHP customer endpoint, Shopify client and old stylesheet outside the web root.
- `FrontEnd/first Version/` and `BackEnd/FirstVersion/` remain reference-only.

## Main Application Pages

### Storefront URLs relative to the application root
- `/` — Main landing page
- `spaces`, `sansai` — Spaces overview and San Sai Art Space microsite
- `shop`, `checkout` — Artwork shop and checkout flow
- `wine`, `wine-detail` — Wine cellar portfolio and details
- `events`, `exhibition-detail`, `journal` — Events, exhibitions, and editorial journal
- `book-visit`, `book-event`, `enquiry`, `register-interest`, `contact` — Booking and enquiry forms
- `privacy-pdpa`, `terms-of-sale`, `shipping-returns` — Legal, PDPA, and shipping policies
- `artists`, `artists/{slug}`, `journal/{slug}` — Directory and details

### Back Office URLs
- `/backend` — Admin overview dashboard
- `/backend/artworks` — Artworks inventory UI (reads `public/assets/js/data.js`)
- `/backend/customers` — Customers, orders, and newsletter subscribers UI

---

## Client Demo Launcher (Windows Local Preview)

To preview the FrontEnd prototype without opening an IDE or typing terminal commands, double-click the batch launchers in the workspace root:

- `START-DEMO.bat` — Starts the shared local HTTP server (`127.0.0.1:8765`) and opens Public Demo URL: `http://127.0.0.1:8765/index.html`.
- `START-ADMIN.bat` — Starts (or reuses) the same local HTTP server and opens Admin Demo URL: `http://127.0.0.1:8765/backend/adminsetting.html`.
- `CHECK-DEMO.bat` — Displays Demo Server status, runtime, PID, port, Public URL, Admin URL, and HTTP response check.
- `STOP-DEMO.bat` — Stops only the SpaceGallary Demo Server and cleans up its PID file.
- See [`DEMO-GUIDE.md`](DEMO-GUIDE.md) for the Thai presentation guide and demo limitations (browser-local `localStorage` persistence; no production authentication).

---

## Documentation Index

- [`docs/PROJECT-STATUS.md`](docs/PROJECT-STATUS.md) — Current milestone status (Milestone 16A closed @ `2691d58`; `SG-CMS-01` Content & Spaces Management implemented; Accelerated Production MVP target: `2026-12-20`; Production Technical Readiness `NOT APPROVED`).
- [`docs/SG-MEDIA-01A-ARCHITECTURE-PROPOSAL.md`](docs/SG-MEDIA-01A-ARCHITECTURE-PROPOSAL.md) — Milestone 16A Customer Management Architecture, Business Rules & Prototype Design Proposal.
- [`docs/CLIENT-REQUIREMENTS-BACKLOG.md`](docs/CLIENT-REQUIREMENTS-BACKLOG.md) — Full requirement backlog and Authoritative Approved Roadmap (`Prototype First, CI4 Later`).
- `Release/UAT-V1-FINAL/` — Final Restricted Client UAT V1 static hosting package (`THE-COLLECTED-SPACE-UAT-V1.zip` via `tools/release/build-uat-release.py`) and separate documentation archive (`THE-COLLECTED-SPACE-UAT-V1-DOCS.zip`) covering `/backend/data-portability.html`, whole-site `.htaccess` Basic Auth template, and UAT checklists (excluded from Git via `.gitignore`).

1. [`AGENTS.md`](AGENTS.md) — AI Context Entry Point
2. [`.ai-rules.md`](.ai-rules.md) — AI Governance Rules
3. [`docs/PROJECT-CONTEXT.md`](docs/PROJECT-CONTEXT.md) — Architecture & System Context
4. [`docs/PROJECT-STATUS.md`](docs/PROJECT-STATUS.md) — Current Status & Findings
