<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Portability (UAT Export / Import) — The Space Back Office</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .dp-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .dp-grid > * { min-width: 0; max-width: 100%; }
  @media (max-width: 860px) { .dp-grid { grid-template-columns: 1fr; } }
  .dp-card { background: #FFF; border: 1px solid #DDD5C6; border-radius: 6px; padding: 18px; min-width: 0; max-width: 100%; overflow-wrap: anywhere; }
  .dp-box { background: #FAF8F3; border: 1px solid #E2DDD2; border-radius: 4px; padding: 12px; font-size: 13px; margin-top: 12px; min-width: 0; max-width: 100%; overflow-wrap: anywhere; }
  .dp-mode-group { display: grid; grid-template-columns: 1fr; gap: 8px; margin: 12px 0; }
  .dp-mode-opt { display: flex; align-items: flex-start; gap: 10px; padding: 10px 12px; border: 1px solid #DDD5C6; border-radius: 4px; background: #FAF8F3; cursor: pointer; }
  .dp-mode-opt.active { border-color: #9C4A24; background: #FFF9F3; }
  .dp-mode-opt input { width: auto; margin-top: 3px; flex-shrink: 0; }
  .dp-cat-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 13px; margin: 12px 0; }
  .dp-warn { background: #FFF8E1; border: 1px solid #FFE082; color: #7C3D12; padding: 10px 12px; border-radius: 4px; font-size: 12px; margin-top: 10px; line-height: 1.5; }
  .dp-danger-box { background: #FDF2F2; border: 1px solid #F5C2C2; color: #8E2B26; padding: 10px 12px; border-radius: 4px; font-size: 12px; margin-top: 10px; line-height: 1.5; }
  .dp-ok-box { background: #E8F5E9; border: 1px solid #A5D6A7; color: #2E7D32; padding: 10px 12px; border-radius: 4px; font-size: 12.5px; margin-top: 10px; line-height: 1.5; }
  .dp-kv { display: grid; grid-template-columns: minmax(110px, 160px) 1fr; gap: 6px 12px; font-size: 12.5px; margin-top: 8px; }
  .dp-kv-label { color: #6E6A63; font-weight: 500; }
  .dp-kv-val { color: #1E1E1E; min-width: 0; overflow-wrap: anywhere; }
  .dp-counts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 8px; margin-top: 10px; }
  .dp-count-tile { background: #FFF; border: 1px solid #E2DDD2; border-radius: 4px; padding: 8px 10px; min-width: 0; }
  .dp-count-tile b { display: block; font-size: 15px; color: #1E1E1E; }
  .dp-count-tile span { font-size: 11px; color: #6E6A63; }
  .dp-pill { display: inline-block; font-size: 11px; padding: 2px 8px; border-radius: 999px; background: #EDE6D8; color: #4A2E22; margin: 2px 4px 2px 0; }
  #dp-import-file { width: 100%; max-width: 100%; box-sizing: border-box; font-size: 13px; }
  .dp-actions { display: flex; gap: 8px; flex-wrap: wrap; }
  @media (max-width: 560px) {
    .dp-cat-grid { grid-template-columns: 1fr; }
    .dp-kv { grid-template-columns: 1fr; gap: 2px; }
    .dp-actions .btn { width: 100%; text-align: center; }
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content" data-mode="ci4">
  <div class="content">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:18px;">
      <div style="min-width:0;">
        <h3 style="margin:0;border:none;padding:0;">Client UAT Data Portability (Export / Import)</h3>
        <div style="font-size:12px;color:#8C8A85;margin-top:4px;">Server-side MariaDB JSON Snapshot · SHA-256 Media Audit · RBAC <code>super_admin</code> Only · CSRF Protected</div>
      </div>
    </div>

    <div id="dp-status-banner" style="display:none;margin-bottom:14px;"></div>

    <div class="dp-grid">
      <!-- Export -->
      <div class="dp-card">
        <h4 style="margin-top:0;">1. Export Data Snapshot Bundle</h4>
        <p style="font-size:13px;color:#5a524c;">Choose <strong>Client UAT Export (Default)</strong> for safe sharing without bank details or credentials, or <strong>Full Private Backup</strong> for private admin recovery.</p>

        <div class="dp-mode-group" id="dp-mode-group">
          <label class="dp-mode-opt active" for="mode-client-uat">
            <input type="radio" name="dp-export-mode" id="mode-client-uat" value="client_uat" checked>
            <div>
              <strong>Client UAT Export (Default — Safe)</strong><br>
              <span style="font-size:12px;color:#5a524c;">Catalogue, Artists, Artworks, Exhibitions, Spaces, Content, Journal, Media Manifest &amp; Safe Settings. Redacts bank details and excludes credentials/P1 tables.</span>
            </div>
          </label>
          <label class="dp-mode-opt" for="mode-private-backup">
            <input type="radio" name="dp-export-mode" id="mode-private-backup" value="private_backup">
            <div>
              <strong>Full Private Backup (Admin Recovery)</strong><br>
              <span style="font-size:12px;color:#5a524c;">Includes full P0 configuration and bank details (never exports users, password hashes, sessions, or audit_logs). P1 Customers/Orders remain deferred.</span>
            </div>
          </label>
        </div>

        <div id="dp-private-warning" class="dp-danger-box" style="display:none;">
          <strong>Privacy &amp; Storage Warning:</strong> Full Private Backup may include sensitive configuration data. Store this file in a private folder — <strong>never</strong> place it inside a Public Web Root or deploy package.
        </div>

        <div class="dp-cat-grid" id="dp-cat-grid">
          <label><input type="checkbox" class="dp-cat" value="catalog" checked disabled style="width:auto;"> Artists, Artworks &amp; Spaces</label>
          <label><input type="checkbox" class="dp-cat" value="journal" checked disabled style="width:auto;"> Journal Articles</label>
          <label><input type="checkbox" class="dp-cat" value="settings" checked disabled style="width:auto;"> Safe Website Settings</label>
          <label><input type="checkbox" class="dp-cat" value="media" checked disabled style="width:auto;"> Media Manifest (SHA-256)</label>
          <label class="dp-private-only" style="display:none;"><input type="checkbox" class="dp-cat" value="customers" disabled style="width:auto;"> Customer Master &amp; Consent (P1 Deferred)</label>
          <label class="dp-private-only" style="display:none;"><input type="checkbox" class="dp-cat" value="orders" disabled style="width:auto;"> Enquiries, Orders &amp; Payments (P1 Deferred)</label>
          <label class="dp-private-only" style="display:none;"><input type="checkbox" class="dp-cat" value="legacy" disabled style="width:auto;"> Legacy Compat Keys (CLI Tool)</label>
        </div>
        <label id="dp-settings-only-wrap" style="display:flex;align-items:center;gap:8px;font-size:12.5px;margin-bottom:12px;">
          <input type="checkbox" id="dp-settings-only" style="width:auto;"> Settings-only Export (keeps Catalogue, Journal &amp; Media untouched on Import)
        </label>

        <div class="dp-actions">
          <button type="button" class="btn" id="dp-export-btn">Export Client UAT Data</button>
          <button type="button" class="btn btn-dark" id="dp-audit-btn">Run Media Audit</button>
        </div>
        <div class="dp-box" id="dp-export-summary" style="display:none;"></div>
      </div>

      <!-- Import -->
      <div class="dp-card">
        <h4 style="margin-top:0;">2. Validate &amp; Import Snapshot Bundle</h4>
        <p style="font-size:13px;color:#5a524c;">Runs strict server-side JSON schema validation, prototype-pollution checks, SHA-256 checksum checks, and a live MariaDB dry-run diff preview before transactional commit.</p>
        <input type="file" id="dp-import-file" accept=".json,application/json" aria-label="Select JSON snapshot bundle file">
        <div class="dp-box" id="dp-import-preview" style="display:none;"></div>
        <div class="dp-actions" style="margin-top:12px;">
          <button type="button" class="btn" id="dp-import-btn" disabled style="background:#4E6B3A;">Import Snapshot (Transactional Commit)</button>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
(function initPortabilityUI() {
  var csrfName = <?= json_encode(csrf_token()) ?>;
  var csrfHash = <?= json_encode(csrf_hash()) ?>;
  var urls = {
    export: <?= json_encode(site_url('backend/data-portability/export')) ?>,
    validate: <?= json_encode(site_url('backend/data-portability/validate')) ?>,
    import: <?= json_encode(site_url('backend/data-portability/import')) ?>,
    audit: <?= json_encode(site_url('backend/data-portability/media-audit')) ?>
  };
  var pendingRawJson = null;

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
    });
  }

  function fmtBytes(b) {
    var n = Number(b || 0);
    if (n < 1024) return n + ' B';
    if (n < 1024 * 1024) return (n / 1024).toFixed(1) + ' KB';
    return (n / (1024 * 1024)).toFixed(2) + ' MB';
  }

  function showBanner(type, text) {
    var el = document.getElementById('dp-status-banner');
    if (!el) return;
    el.style.display = 'block';
    el.className = type === 'error' ? 'dp-danger-box' : (type === 'warn' ? 'dp-warn' : 'dp-ok-box');
    el.textContent = text;
  }

  function syncCsrf(data) {
    if (data && data.csrfToken && data.csrfHash) {
      csrfName = data.csrfToken;
      csrfHash = data.csrfHash;
    }
  }

  async function postForm(url, formData) {
    formData.set(csrfName, csrfHash);
    var res = await fetch(url, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: formData
    });
    var data = await res.json().catch(function () { return { ok: false, error: { message: 'Unexpected server response (' + res.status + ')' } }; });
    syncCsrf(data);
    if (!res.ok || data.ok === false) {
      var msg = (data.error && data.error.message) ? data.error.message : ('Request failed with HTTP ' + res.status);
      throw new Error(msg);
    }
    return data;
  }

  function getSelectedMode() {
    var r = document.querySelector('input[name="dp-export-mode"]:checked');
    return r ? r.value : 'client_uat';
  }

  function syncExportModeUI() {
    var mode = getSelectedMode();
    var isPrivate = mode === 'private_backup';
    var settingsOnlyWrap = document.getElementById('dp-settings-only-wrap');
    var settingsOnlyCb = document.getElementById('dp-settings-only');
    if (isPrivate && settingsOnlyCb) settingsOnlyCb.checked = false;
    if (settingsOnlyWrap) settingsOnlyWrap.style.display = isPrivate ? 'none' : 'flex';
    var isSettingsOnly = !isPrivate && settingsOnlyCb && settingsOnlyCb.checked;

    document.querySelectorAll('.dp-mode-opt').forEach(function (el) {
      var inp = el.querySelector('input');
      el.classList.toggle('active', Boolean(inp && inp.checked));
    });
    document.getElementById('dp-private-warning').style.display = isPrivate ? 'block' : 'none';
    document.querySelectorAll('.dp-cat').forEach(function (cb) {
      if (cb.value === 'settings') cb.checked = true;
      else if (cb.value === 'orders' || cb.value === 'customers' || cb.value === 'legacy') cb.checked = false;
      else cb.checked = !isSettingsOnly;
    });
    document.querySelectorAll('.dp-private-only').forEach(function (el) {
      el.style.display = isPrivate ? 'block' : 'none';
    });
    document.getElementById('dp-export-btn').textContent = isPrivate
      ? 'Export Full Private Backup'
      : (isSettingsOnly ? 'Export Settings Only' : 'Export Client UAT Data');
  }

  document.querySelectorAll('input[name="dp-export-mode"], #dp-settings-only').forEach(function (el) {
    el.addEventListener('change', syncExportModeUI);
  });
  syncExportModeUI();

  // Export
  document.getElementById('dp-export-btn').addEventListener('click', async function () {
    var exportMode = getSelectedMode();
    var settingsOnly = Boolean(document.getElementById('dp-settings-only').checked);
    var cats = Array.prototype.slice.call(document.querySelectorAll('.dp-cat:checked')).map(function (el) { return el.value; });
    var promptMsg = exportMode === 'private_backup'
      ? 'Confirm Full Private Backup? Store outside Public Web Root only.'
      : 'Export safe Client UAT snapshot from MariaDB?';
    if (!window.confirm(promptMsg)) return;

    var btn = document.getElementById('dp-export-btn');
    var box = document.getElementById('dp-export-summary');
    btn.disabled = true;
    try {
      var fd = new FormData();
      fd.append('export_mode', exportMode);
      fd.append('settings_only', settingsOnly ? '1' : '0');
      cats.forEach(function (c) { fd.append('categories[]', c); });
      var res = await postForm(urls.export, fd);
      var bundle = res.bundle;

      box.style.display = 'block';
      box.innerHTML =
        '<strong>Export Ready (' + esc(bundle.exportMode === 'private_backup' ? 'Full Private Backup' : 'Client UAT Default') + ')</strong>' +
        '<div class="dp-kv">' +
          '<div class="dp-kv-label">Schema / Version</div><div class="dp-kv-val">' + esc(bundle.schema) + ' v' + esc(bundle.schemaVersion) + '</div>' +
          '<div class="dp-kv-label">Exported At</div><div class="dp-kv-val">' + esc(bundle.exportedAt) + '</div>' +
          '<div class="dp-kv-label">Categories</div><div class="dp-kv-val">' + bundle.categories.map(function (c) { return '<span class="dp-pill">' + esc(c) + '</span>'; }).join('') + '</div>' +
          '<div class="dp-kv-label">Media Manifest</div><div class="dp-kv-val">' + bundle.mediaSummary.count + ' file(s) · ' + fmtBytes(bundle.mediaSummary.totalBytes) + '</div>' +
          '<div class="dp-kv-label">Excluded</div><div class="dp-kv-val">' + esc((bundle.sensitiveDataExcluded || []).join(', ')) + '</div>' +
        '</div>' +
        ((bundle.warnings && bundle.warnings.length) ? '<div class="dp-warn">' + bundle.warnings.map(esc).join('<br>') + '</div>' : '');

      var blob = new Blob([JSON.stringify(bundle, null, 2)], { type: 'application/json' });
      var dlUrl = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = dlUrl;
      a.download = exportMode === 'private_backup'
        ? 'the-collected-space-private-backup-' + new Date().toISOString().slice(0, 10) + '.json'
        : 'the-collected-space-client-uat-' + new Date().toISOString().slice(0, 10) + '.json';
      a.click();
      setTimeout(function () { URL.revokeObjectURL(dlUrl); }, 1000);
      showBanner('ok', 'Snapshot JSON exported from MariaDB and downloaded.');
    } catch (err) {
      showBanner('error', 'Export failed: ' + err.message);
    } finally {
      btn.disabled = false;
    }
  });

  // Server-side SHA-256 Media Audit
  document.getElementById('dp-audit-btn').addEventListener('click', async function () {
    var btn = document.getElementById('dp-audit-btn');
    var box = document.getElementById('dp-export-summary');
    btn.disabled = true;
    try {
      var res = await postForm(urls.audit, new FormData());
      var a = res.audit;
      var hasIssue = (a.missingFilesCount > 0 || a.sha256MismatchCount > 0);
      box.style.display = 'block';
      box.innerHTML =
        '<strong>Server-Side SHA-256 Media Integrity Audit</strong>' +
        '<div class="dp-kv">' +
          '<div class="dp-kv-label">Media Records</div><div class="dp-kv-val">' + a.totalMediaRecords + '</div>' +
          '<div class="dp-kv-label">SHA-256 Verified</div><div class="dp-kv-val" style="color:#2E7D32;font-weight:600;">' + a.verifiedSha256Count + '</div>' +
          '<div class="dp-kv-label">Missing Files</div><div class="dp-kv-val" style="color:' + (a.missingFilesCount ? '#C62828' : '#2E7D32') + ';font-weight:600;">' + a.missingFilesCount + '</div>' +
          '<div class="dp-kv-label">SHA-256 Mismatches</div><div class="dp-kv-val" style="color:' + (a.sha256MismatchCount ? '#C62828' : '#2E7D32') + ';font-weight:600;">' + a.sha256MismatchCount + '</div>' +
          '<div class="dp-kv-label">Active References</div><div class="dp-kv-val">' + a.totalReferences + '</div>' +
          '<div class="dp-kv-label">Shared Media IDs</div><div class="dp-kv-val">' + (a.sharedMediaIds || []).length + '</div>' +
          '<div class="dp-kv-label">Unreferenced Blobs</div><div class="dp-kv-val">' + (a.unreferencedMediaIds || []).length + '</div>' +
        '</div>' +
        ((a.issues && a.issues.length) ? '<div class="dp-danger-box"><strong>Issues (first ' + a.issues.length + '):</strong><ul style="margin:4px 0 0 18px;padding:0;">' + a.issues.map(function (it) { return '<li><code>' + esc(it.type) + '</code> ' + esc(it.media_uid) + ' (' + esc(it.detail) + ')</li>'; }).join('') + '</ul></div>' : '');
      showBanner(hasIssue ? 'warn' : 'ok', hasIssue ? 'Media audit completed with missing/mismatched files.' : 'Media audit passed: all physical files verified against SHA-256.');
    } catch (err) {
      showBanner('error', 'Media audit failed: ' + err.message);
    } finally {
      btn.disabled = false;
    }
  });

  // Dry-run Validation
  document.getElementById('dp-import-file').addEventListener('change', async function (e) {
    var file = e.target.files && e.target.files[0];
    var prevBox = document.getElementById('dp-import-preview');
    var impBtn = document.getElementById('dp-import-btn');
    pendingRawJson = null;
    impBtn.disabled = true;
    if (!file) { prevBox.style.display = 'none'; return; }

    try {
      var text = await file.text();
      var fd = new FormData();
      fd.append('snapshot_json', text);
      var check = await postForm(urls.validate, fd);
      prevBox.style.display = 'block';
      if (!check.valid) {
        prevBox.innerHTML = '<strong style="color:#C62828;">Validation Failed</strong><ul style="margin:6px 0 0 18px;padding:0;">' + (check.errors || []).map(function (er) { return '<li>' + esc(er) + '</li>'; }).join('') + '</ul>';
        showBanner('error', 'Snapshot validation failed: ' + ((check.errors && check.errors[0]) || 'Invalid JSON bundle.'));
        return;
      }
      pendingRawJson = text;
      impBtn.disabled = false;
      var p = check.preview;
      var rc = p.recordCounts || {};
      var diff = p.diff || {};
      var diffLines = Object.keys(diff).map(function (k) {
        return '<div class="dp-count-tile"><b>' + diff[k].total + '</b><span>' + esc(k) + ' (+' + diff[k].create + ' / ~' + diff[k].update + ')</span></div>';
      }).join('');
      prevBox.innerHTML =
        '<strong style="color:#2E7D32;">Dry-Run Validation Passed</strong>' +
        '<div class="dp-kv">' +
          '<div class="dp-kv-label">Schema / Version</div><div class="dp-kv-val">' + esc(p.schema) + ' v' + esc(p.schemaVersion) + '</div>' +
          '<div class="dp-kv-label">Export Date</div><div class="dp-kv-val">' + esc(p.exportedAt) + '</div>' +
          '<div class="dp-kv-label">Export Mode</div><div class="dp-kv-val">' + esc(p.exportMode === 'private_backup' ? 'Full Private Backup' : 'Client UAT Bundle') + '</div>' +
          '<div class="dp-kv-label">Import Scope</div><div class="dp-kv-val">' + esc(p.importScope === 'settings_only' ? 'Settings Only' : 'Full Snapshot Upsert') + '</div>' +
          '<div class="dp-kv-label">Media Checksums</div><div class="dp-kv-val">' + p.checksumVerifiedCount + '/' + p.mediaSummary.count + ' verified (' + fmtBytes(p.mediaSummary.totalBytes) + ')</div>' +
          '<div class="dp-kv-label">Provenance Table</div><div class="dp-kv-val">' + (p.provenanceTableReady ? 'Writable (migration_provenance)' : 'Logged to audit_logs (runtime grant read-restricted)') + '</div>' +
        '</div>' +
        '<div class="dp-counts-grid">' + diffLines + '</div>' +
        ((check.existingConflicts && check.existingConflicts.length) ? '<div class="dp-warn"><strong>Diff Summary:</strong> ' + esc(check.existingConflicts.join('; ')) + '</div>' : '');
      showBanner('ok', 'Dry-run validation passed. Review the diff summary before committing.');
    } catch (err) {
      prevBox.style.display = 'block';
      prevBox.innerHTML = '<strong style="color:#C62828;">Validation Error</strong><div>' + esc(err.message) + '</div>';
      showBanner('error', err.message);
    }
  });

  // Transactional Import
  document.getElementById('dp-import-btn').addEventListener('click', async function () {
    if (!pendingRawJson) return;
    if (!window.confirm('Commit this validated snapshot bundle to MariaDB inside a single transaction? Any error rolls back automatically.')) return;
    var impBtn = document.getElementById('dp-import-btn');
    impBtn.disabled = true;
    try {
      var fd = new FormData();
      fd.append('snapshot_json', pendingRawJson);
      var res = await postForm(urls.import, fd);
      var st = res.stats || {};
      showBanner('ok', 'Import succeeded (Batch ' + res.batchUid + '): created=' + (st.created || 0) + ', updated=' + (st.updated || 0) + ', skipped=' + (st.skipped || 0) + ', provenance=' + (st.provenance || 0) + '.');
      pendingRawJson = null;
      document.getElementById('dp-import-file').value = '';
    } catch (err) {
      showBanner('error', 'Import failed (transaction rolled back): ' + err.message);
      impBtn.disabled = false;
    }
  });
})();
</script>
<?= $this->endSection() ?>
