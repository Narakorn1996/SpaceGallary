#!/usr/bin/env python3
"""
Repeatable Client UAT V1 Release Packager (SG-RELEASE-01)
- Explicit allowlist only (no project-root zip)
- Exports static CI4 storefront and backend views
- Rejects dynamic templates and omits the CI4 logout form
- Excludes .git, .env, Review, Release, All Document, legacy dirs, PHP APIs, node_modules, fixtures
"""

import argparse
import re
import subprocess
import hashlib
import json
import os
import shutil
import zipfile
from datetime import datetime, timezone

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), "..", ".."))
OUT_DIR = os.path.join(ROOT, "Release", "UAT-V1-FINAL")
STAGE_DIR = os.path.join(OUT_DIR, "_staged_webroot")
ZIP_PATH = os.path.join(OUT_DIR, "THE-COLLECTED-SPACE-UAT-V1.zip")

FRONTEND_JS_ALLOW = {"data.js", "main.js"}
FRONTEND_CSS_ALLOW = {"style.css"}
FRONTEND_HTML_EXCLUDE = {"demo-settings.html"}

HTACCESS_TEMPLATE = """# Apache Whole-Site Restricted Client UAT Template
# Rename to .htaccess in the UAT web root AFTER configuring AuthUserFile outside public_html.
Options -Indexes

# Block direct HTTP access to hidden / sensitive files
<FilesMatch "^\\.(htaccess|htpasswd|env|git)">
  Require all denied
</FilesMatch>

# Enforce HTTPS on Actual Hosting
RewriteEngine On
RewriteCond %{HTTPS} !=on
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Security Headers & Search Engine Noindex (Whole UAT Site)
<IfModule mod_headers.c>
  Header always set X-Robots-Tag "noindex, nofollow"
  Header always set X-Content-Type-Options "nosniff"
  Header always set X-Frame-Options "SAMEORIGIN"
  Header always set Referrer-Policy "strict-origin-when-cross-origin"
  Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com data:; img-src 'self' data: blob: https:; frame-src 'self' https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com https://maps.google.com https://www.google.com; connect-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'self';"
</IfModule>

# Whole-Site Server-Side Basic Authentication
# Covers /, /index.html, /backend/*, Back Office direct URLs, JS/CSS, static assets, and data-portability.html
# IMPORTANT: Store .htpasswd OUTSIDE public_html (no default password embedded).
AuthType Basic
AuthName "The Collected Space - Restricted Client UAT"
AuthUserFile /path/outside/public_html/.htpasswd-thespace-uat
Require valid-user
"""


def sha256_bytes(data: bytes) -> str:
    return hashlib.sha256(data).hexdigest()


def build(use_export=False):
    if not use_export:
        command = (["powershell.exe", "-NoProfile", "-ExecutionPolicy", "Bypass", "-File", "tools/demo/export-static.ps1"]
                   if os.name == "nt" else ["php", "tools/ci4/export.php"])
        subprocess.run(command, cwd=ROOT, check=True)
    site = os.path.join(ROOT, "tools", "demo", ".runtime", "site")
    if os.path.exists(STAGE_DIR):
        shutil.rmtree(STAGE_DIR)
    os.makedirs(STAGE_DIR, exist_ok=True)
    manifest_files = []

    def add_file(rel, data):
        target = os.path.join(STAGE_DIR, rel)
        os.makedirs(os.path.dirname(target), exist_ok=True)
        with open(target, "wb") as f:
            f.write(data)
        manifest_files.append({"path": rel, "size": len(data), "sha256": sha256_bytes(data)})

    with open(os.path.join(ROOT, "tools", "demo", ".runtime", "pages.json"), encoding="utf-8") as f:
        pages = json.load(f)
    for rel in pages:
        if not re.fullmatch(r"(backend/)?[a-z-]+\.html", rel):
            raise ValueError(f"Invalid static page {rel}")
        if rel in FRONTEND_HTML_EXCLUDE:
            continue
        with open(os.path.join(site, rel), "rb") as f:
            data = f.read()
        if b"<?" in data or b"csrf_test_name" in data:
            raise ValueError(f"Dynamic data in {rel}")
        add_file(rel, data)

    for sub, files in [("css", FRONTEND_CSS_ALLOW), ("js", FRONTEND_JS_ALLOW),
                       ("brand", {"mainlogo-light.png", "mainlogo-web.png"}),
                       ("admin/css", {"admin-style.css"}), ("admin/js", {"admin-main.js"})]:
        for fn in sorted(files):
            rel = f"assets/{sub}/{fn}"
            with open(os.path.join(ROOT, "public", rel), "rb") as f:
                add_file(rel, f.read())

    # 3. Apache restricted UAT template (placeholder AuthUserFile, no default password)
    ht_bytes = HTACCESS_TEMPLATE.encode("utf-8")
    with open(os.path.join(STAGE_DIR, "htaccess-uat-template.txt"), "wb") as f:
        f.write(ht_bytes)
    manifest_files.append({"path": "htaccess-uat-template.txt", "size": len(ht_bytes), "sha256": sha256_bytes(ht_bytes)})

    # 4. Validate Archive Safety (No duplicates, no unsafe paths, no secrets/PHP)
    seen_paths = set()
    forbidden_patterns = ["sk_live_", "pk_live_", "BEGIN PRIVATE KEY", "save_customer.php"]
    for item in manifest_files:
        p = item["path"]
        assert p not in seen_paths, f"Duplicate archive path: {p}"
        assert not p.startswith("/") and ".." not in p and "\\" not in p, f"Unsafe archive path: {p}"
        seen_paths.add(p)
        if p.endswith((".html", ".js")):
            txt = open(os.path.join(STAGE_DIR, p), "r", encoding="utf-8").read()
            for pat in forbidden_patterns:
                assert pat not in txt, f"Forbidden secret/API pattern {pat!r} found in {p}"

    # 5. Create Deployable ZIP
    if os.path.exists(ZIP_PATH):
        os.remove(ZIP_PATH)
    with zipfile.ZipFile(ZIP_PATH, "w", zipfile.ZIP_DEFLATED) as z:
        for item in manifest_files:
            z.write(os.path.join(STAGE_DIR, item["path"]), item["path"])

    with zipfile.ZipFile(ZIP_PATH, "r") as z:
        assert z.testzip() is None, "Corrupted ZIP entry detected"

    with open(ZIP_PATH, "rb") as f:
        zip_sha = sha256_bytes(f.read())

    # 5. Write Manifest & Checksums
    manifest = {
        "package": "THE-COLLECTED-SPACE-UAT-V1.zip",
        "releaseType": "Early Client UAT Prototype (NOT PRODUCTION)",
        "generatedAt": datetime.now(timezone.utc).isoformat(),
        "zipSha256": zip_sha,
        "zipSizeBytes": os.path.getsize(ZIP_PATH),
        "fileCount": len(manifest_files),
        "files": manifest_files,
    }
    with open(os.path.join(OUT_DIR, "RELEASE-MANIFEST.json"), "w", encoding="utf-8") as f:
        json.dump(manifest, f, indent=2)

    with open(os.path.join(OUT_DIR, "RELEASE-CHECKSUMS.sha256"), "w", encoding="utf-8") as f:
        f.write(f"{zip_sha}  THE-COLLECTED-SPACE-UAT-V1.zip\n")
        for item in manifest_files:
            f.write(f"{item['sha256']}  {item['path']}\n")

    shutil.rmtree(STAGE_DIR)
    print(f"BUILT: {ZIP_PATH} ({len(manifest_files)} files, {os.path.getsize(ZIP_PATH)} bytes, sha256={zip_sha})")


if __name__ == "__main__":
    parser = argparse.ArgumentParser()
    parser.add_argument("--use-export", action="store_true", help="Use a freshly rendered CI4 export")
    build(parser.parse_args().use_export)
