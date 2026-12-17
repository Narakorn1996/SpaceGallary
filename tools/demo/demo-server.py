#!/usr/bin/env python3
"""
Local Demo HTTP Server for The Space (THE-SPACE-GALLERY).
Serves the static demo export and maps /backend/* to exported admin UI files
on the same origin (127.0.0.1), while blocking protected paths and directory listings.
"""

import argparse
import mimetypes
import os
import posixpath
import urllib.parse
from http.server import BaseHTTPRequestHandler, ThreadingHTTPServer

ALLOWED_EXTENSIONS = {
    ".html", ".htm", ".css", ".js", ".json", ".svg",
    ".png", ".jpg", ".jpeg", ".gif", ".webp", ".ico",
    ".woff", ".woff2", ".ttf", ".otf", ".map"
}

BLOCKED_SEGMENTS = {
    ".git", ".runtime", "api", "firstversion", "first version",
    "all document", "docs", "tools"
}


def is_safe_subpath(parts):
    for part in parts:
        lower = part.lower().strip()
        if not lower or lower in (".", ".."):
            return False
        if lower in BLOCKED_SEGMENTS or lower.startswith("."):
            return False
    return True


def resolve_under_root(root_dir, rel_parts):
    if not rel_parts:
        return None
    candidate = os.path.abspath(os.path.join(root_dir, *rel_parts))
    root_abs = os.path.abspath(root_dir)
    try:
        if os.path.commonpath([root_abs, candidate]) != root_abs:
            return None
    except ValueError:
        return None
    if not os.path.isfile(candidate):
        return None
    _, ext = os.path.splitext(candidate)
    if ext.lower() not in ALLOWED_EXTENSIONS:
        return None
    return candidate


class SpaceDemoHandler(BaseHTTPRequestHandler):
    server_version = "SpaceDemoServer/1.0"

    def log_message(self, format, *args):
        # Keep stdout/stderr clean
        pass

    def _send_404(self):
        body = b"404 Not Found"
        self.send_response(404)
        self.send_header("Content-Type", "text/plain; charset=utf-8")
        self.send_header("Content-Length", str(len(body)))
        self.send_header("Cache-Control", "no-store")
        self.end_headers()
        if self.command != "HEAD":
            self.wfile.write(body)

    def _send_redirect(self, location):
        self.send_response(302)
        self.send_header("Location", location)
        self.send_header("Content-Length", "0")
        self.send_header("Cache-Control", "no-store")
        self.end_headers()

    def _serve_file(self, file_path):
        ctype, _ = mimetypes.guess_type(file_path)
        if not ctype:
            ctype = "application/octet-stream"
        if ctype.startswith("text/") or ctype in ("application/javascript", "application/json", "image/svg+xml"):
            ctype = f"{ctype}; charset=utf-8"
        with open(file_path, "rb") as f:
            data = f.read()
        self.send_response(200)
        self.send_header("Content-Type", ctype)
        self.send_header("Content-Length", str(len(data)))
        self.send_header("X-Content-Type-Options", "nosniff")
        self.send_header("Cache-Control", "no-store, no-cache, must-revalidate")
        self.end_headers()
        if self.command != "HEAD":
            self.wfile.write(data)

    def _handle_request(self):
        parsed = urllib.parse.urlsplit(self.path)
        raw_path = urllib.parse.unquote(parsed.path)
        norm_path = posixpath.normpath(raw_path)
        if raw_path.endswith("/") and not norm_path.endswith("/"):
            norm_path += "/"

        # Normalize backslashes or traversal attempts
        if "\\" in raw_path or ".." in raw_path or ".." in raw_path.split("/"):
            self._send_404()
            return

        stripped = norm_path.lstrip("/")
        if stripped == "" or stripped == ".":
            target = resolve_under_root(self.server.frontend_dir, ["index.html"])
            if target:
                self._serve_file(target)
            else:
                self._send_404()
            return

        parts = [p for p in stripped.split("/") if p]
        if not parts:
            self._send_404()
            return

        first_lower = parts[0].lower()

        # Route /backend and /backend/* -> BackEnd/* (excluding api & FirstVersion)
        if first_lower == "backend":
            if len(parts) == 1:
                self._send_redirect("/backend/adminsetting.html")
                return
            sub_parts = parts[1:]
            if not is_safe_subpath(sub_parts):
                self._send_404()
                return
            target = resolve_under_root(self.server.backend_dir, sub_parts)
            if target:
                self._serve_file(target)
            else:
                self._send_404()
            return

        # Route /FrontEnd/* -> FrontEnd/* (so relative ../FrontEnd/... links from /backend/* work on same origin)
        if first_lower == "frontend":
            if len(parts) == 1:
                self._send_redirect("/index.html")
                return
            sub_parts = parts[1:]
            if not is_safe_subpath(sub_parts):
                self._send_404()
                return
            target = resolve_under_root(self.server.frontend_dir, sub_parts)
            if target:
                self._serve_file(target)
            else:
                self._send_404()
            return

        # Default: serve from FrontEnd/
        if not is_safe_subpath(parts):
            self._send_404()
            return
        target = resolve_under_root(self.server.frontend_dir, parts)
        if target:
            self._serve_file(target)
        else:
            self._send_404()

    def do_GET(self):
        self._handle_request()

    def do_HEAD(self):
        self._handle_request()


def main():
    parser = argparse.ArgumentParser(description="The Space Local Demo HTTP Server")
    parser.add_argument("--host", default="127.0.0.1")
    parser.add_argument("--port", type=int, default=8765)
    parser.add_argument("--project-root", required=True)
    args = parser.parse_args()

    project_root = os.path.abspath(args.project_root)
    frontend_dir = project_root
    backend_dir = os.path.join(project_root, "backend")

    httpd = ThreadingHTTPServer((args.host, args.port), SpaceDemoHandler)
    httpd.frontend_dir = frontend_dir
    httpd.backend_dir = backend_dir
    try:
        httpd.serve_forever()
    except KeyboardInterrupt:
        pass
    finally:
        httpd.server_close()


if __name__ == "__main__":
    main()
