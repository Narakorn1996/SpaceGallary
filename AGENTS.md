# AGENTS.md — AI Context Entry Point

## 1. Project Identity & Workspace Boundary

- **Project ID**: `THE-SPACE-GALLERY`
- **Project Name**: `The Space`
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

## 2. Mandatory Context Reading Order

When starting a new conversation or switching into this workspace, read the project context documents in the following order:

1. `AGENTS.md` (this file — entry point & boundary rules)
2. `.ai-rules.md` (project-specific governance, constraints, and safety rules)
3. `docs/PROJECT-CONTEXT.md` (architecture, stack, inventory, and data flow)
4. `docs/PROJECT-STATUS.md` (single source of truth for implementation status, risks, and open questions)
5. `README.md` (project overview, structure, and runtime notes)
6. **Task-specific Documents** (e.g., `All Document/` or target files under `app/` and `public/assets/` relevant to the request)

### Mandatory AI Work Log

Before reporting the outcome of each project task, create or update its Markdown work log in `docs/work-logs/` following section 7 of `.ai-rules.md`. Include the log path in the final response. If writing is prohibited or blocked, explain the limitation instead.

---

## 3. Workspace Structure Overview

- `app/Views/frontend/` and `app/Views/backend/` — editable CI4 templates, each with a shared `layouts/` directory
- `public/assets/` and `public/assets/admin/` — storefront and Back Office assets. Serve only `public/`.
- `All Document/` — Business and menu reference documentation (read-only unless explicitly instructed)
- `docs/` — AI onboarding context (`PROJECT-CONTEXT.md`) and status tracking (`PROJECT-STATUS.md`)

> **Legacy Reference Protection**: `FrontEnd/first Version/` and `BackEnd/FirstVersion/` are **Reference-only**. Do not modify, delete, move, or promote them to active source without explicit approval.
