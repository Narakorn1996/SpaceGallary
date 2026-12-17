<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Portability (UAT Export / Import) — The Space Back Office</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .dp-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .dp-grid>* {
      min-width: 0;
      max-width: 100%;
    }

    @media (max-width: 860px) {
      .dp-grid {
        grid-template-columns: 1fr;
      }
    }

    .dp-card {
      background: #FFF;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
      padding: 18px;
      min-width: 0;
      max-width: 100%;
      overflow-wrap: anywhere;
    }

    .dp-box {
      background: #FAF8F3;
      border: 1px solid #E2DDD2;
      border-radius: 4px;
      padding: 12px;
      font-size: 13px;
      margin-top: 12px;
      min-width: 0;
      max-width: 100%;
      overflow-wrap: anywhere;
    }

    .dp-mode-group {
      display: grid;
      grid-template-columns: 1fr;
      gap: 8px;
      margin: 12px 0;
    }

    .dp-mode-opt {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 10px 12px;
      border: 1px solid #DDD5C6;
      border-radius: 4px;
      background: #FAF8F3;
      cursor: pointer;
    }

    .dp-mode-opt.active {
      border-color: #9C4A24;
      background: #FFF9F3;
    }

    .dp-mode-opt input {
      width: auto;
      margin-top: 3px;
      flex-shrink: 0;
    }

    .dp-cat-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
      font-size: 13px;
      margin: 12px 0;
    }

    .dp-warn {
      background: #FFF8E1;
      border: 1px solid #FFE082;
      color: #7C3D12;
      padding: 10px 12px;
      border-radius: 4px;
      font-size: 12px;
      margin-top: 10px;
      line-height: 1.5;
    }

    .dp-danger-box {
      background: #FDF2F2;
      border: 1px solid #F5C2C2;
      color: #8E2B26;
      padding: 10px 12px;
      border-radius: 4px;
      font-size: 12px;
      margin-top: 10px;
      line-height: 1.5;
    }

    .dp-kv {
      display: grid;
      grid-template-columns: minmax(110px, 150px) 1fr;
      gap: 6px 12px;
      font-size: 12.5px;
      margin-top: 8px;
    }

    .dp-kv-label {
      color: #6E6A63;
      font-weight: 500;
    }

    .dp-kv-val {
      color: #1E1E1E;
      min-width: 0;
      overflow-wrap: anywhere;
    }

    .dp-counts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 8px;
      margin-top: 10px;
    }

    .dp-count-tile {
      background: #FFF;
      border: 1px solid #E2DDD2;
      border-radius: 4px;
      padding: 8px 10px;
      min-width: 0;
    }

    .dp-count-tile b {
      display: block;
      font-size: 15px;
      color: #1E1E1E;
    }

    .dp-count-tile span {
      font-size: 11px;
      color: #6E6A63;
    }

    .dp-pill {
      display: inline-block;
      font-size: 11px;
      padding: 2px 8px;
      border-radius: 999px;
      background: #EDE6D8;
      color: #4A2E22;
      margin: 2px 4px 2px 0;
    }

    #dp-import-file {
      width: 100%;
      max-width: 100%;
      box-sizing: border-box;
      font-size: 13px;
    }

    .dp-actions {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    @media (max-width: 560px) {
      .dp-cat-grid {
        grid-template-columns: 1fr;
      }

      .dp-kv {
        grid-template-columns: 1fr;
        gap: 2px;
      }

      .dp-actions .btn {
        width: 100%;
        text-align: center;
      }
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:18px;">
      <div style="min-width:0;">
        <h3 style="margin:0;border:none;padding:0;">Client UAT Data Portability (Export / Import)</h3>
        <div style="font-size:12px;color:#8C8A85;margin-top:4px;">Portable JSON + SHA-256 Media Snapshot · Pre-import backup &amp; compensating rollback protected (browser-local storage)</div>
      </div>
    </div>

    <div class="dp-grid">
      <!-- Export -->
      <div class="dp-card">
        <h4 style="margin-top:0;">1. Export Data Snapshot Bundle</h4>
        <p style="font-size:13px;color:#5a524c;">Choose <strong>Client UAT Export (Default)</strong> for safe public UAT sharing without personal or transaction data, or <strong>Full Private Backup</strong> for private admin recovery.</p>

        <div class="dp-mode-group" id="dp-mode-group">
          <label class="dp-mode-opt active" for="mode-client-uat">
            <input type="radio" name="dp-export-mode" id="mode-client-uat" value="client_uat" checked>
            <div>
              <strong>Client UAT Export (Default — Safe)</strong><br>
              <span style="font-size:12px;color:#5a524c;">Catalogue, Artists, Artworks, Exhibitions, Journal, Approved Media &amp; Safe Settings. Excludes enquiries, buyer info, orders, payments, legacy PII, bank details &amp; cart.</span>
            </div>
          </label>
          <label class="dp-mode-opt" for="mode-private-backup">
            <input type="radio" name="dp-export-mode" id="mode-private-backup" value="private_backup">
            <div>
              <strong>Full Private Backup (Admin Recovery)</strong><br>
              <span style="font-size:12px;color:#5a524c;">Includes all persistent categories (enquiries, orders, payments, refunds, reservations, legacy compat keys) + media. Never exports credentials/tokens.</span>
            </div>
          </label>
        </div>

        <div id="dp-private-warning" class="dp-danger-box" style="display:none;">
          <strong>Privacy &amp; Storage Warning:</strong> Full Private Backup may contain personal customer contact details and transaction history. Store this file in a private folder — <strong>never</strong> place it inside a Public Web Root or deploy package.
        </div>

        <div class="dp-cat-grid" id="dp-cat-grid">
          <label><input type="checkbox" class="dp-cat" value="catalog" checked disabled style="width:auto;"> Artists &amp; Artworks</label>
          <label><input type="checkbox" class="dp-cat" value="journal" checked disabled style="width:auto;"> Journal Articles</label>
          <label><input type="checkbox" class="dp-cat" value="settings" checked disabled style="width:auto;"> Safe Website Settings</label>
          <label><input type="checkbox" class="dp-cat" value="media" checked disabled style="width:auto;"> Approved Media (IndexedDB)</label>
          <label class="dp-private-only" style="display:none;"><input type="checkbox" class="dp-cat" value="customers" disabled style="width:auto;"> Customer Master &amp; Consent</label>
          <label class="dp-private-only" style="display:none;"><input type="checkbox" class="dp-cat" value="orders" disabled style="width:auto;"> Enquiries, Orders &amp; Payments</label>
          <label class="dp-private-only" style="display:none;"><input type="checkbox" class="dp-cat" value="legacy" disabled style="width:auto;"> Legacy Compat Keys</label>
        </div>
        <label id="dp-settings-only-wrap" style="display:flex;align-items:center;gap:8px;font-size:12.5px;margin-bottom:12px;">
          <input type="checkbox" id="dp-settings-only" style="width:auto;"> Settings-only Export (keeps Catalogue, Journal, Orders &amp; Media untouched on Import)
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
        <p style="font-size:13px;color:#5a524c;">Runs schema validation, prototype-pollution checks, SHA-256 media checksum verification, and referential integrity checks before replacing browser data.</p>
        <input type="file" id="dp-import-file" accept=".json,application/json" aria-label="Select JSON snapshot bundle file">
        <div class="dp-box" id="dp-import-preview" style="display:none;"></div>
        <div class="dp-actions" style="margin-top:12px;">
          <button type="button" class="btn" id="dp-import-btn" disabled style="background:#4E6B3A;">Import Snapshot (Replace Current Data)</button>
        </div>
      </div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/data.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>"></script>
  <script>
    (function initPortabilityUI() {
      const svc = window.THE_SPACE_PORTABILITY_SERVICE;
      const adminUi = window.THE_SPACE_ADMIN_UI;
      if (!svc) return;
      const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
      } [m]));
      const fmtBytes = (b) => {
        const n = Number(b || 0);
        if (n < 1024) return `${n} B`;
        if (n < 1024 * 1024) return `${(n / 1024).toFixed(1)} KB`;
        return `${(n / (1024 * 1024)).toFixed(2)} MB`;
      };
      let pendingRawJson = null;

      function getSelectedMode() {
        const r = document.querySelector('input[name="dp-export-mode"]:checked');
        return r ? r.value : 'client_uat';
      }

      function syncExportModeUI() {
        const mode = getSelectedMode();
        const isPrivate = mode === 'private_backup';
        const settingsOnlyWrap = document.getElementById('dp-settings-only-wrap');
        const settingsOnlyCb = document.getElementById('dp-settings-only');
        if (isPrivate && settingsOnlyCb) settingsOnlyCb.checked = false;
        if (settingsOnlyWrap) settingsOnlyWrap.style.display = isPrivate ? 'none' : 'flex';
        const isSettingsOnly = !isPrivate && settingsOnlyCb && settingsOnlyCb.checked;
        document.querySelectorAll('.dp-mode-opt').forEach(el => {
          const inp = el.querySelector('input');
          el.classList.toggle('active', Boolean(inp && inp.checked));
        });
        document.getElementById('dp-private-warning').style.display = isPrivate ? 'block' : 'none';
        document.querySelectorAll('.dp-cat').forEach(cb => {
          if (cb.value === 'settings') cb.checked = true;
          else if (cb.value === 'orders' || cb.value === 'customers' || cb.value === 'legacy') cb.checked = isPrivate;
          else cb.checked = !isSettingsOnly;
        });
        document.querySelectorAll('.dp-private-only').forEach(el => {
          el.style.display = isPrivate ? 'block' : 'none';
        });
        document.getElementById('dp-export-btn').textContent = isPrivate ?
          'Export Full Private Backup' :
          (isSettingsOnly ? 'Export Settings Only' : 'Export Client UAT Data');
      }

      document.querySelectorAll('input[name="dp-export-mode"], #dp-settings-only').forEach(el => {
        el.addEventListener('change', syncExportModeUI);
      });
      syncExportModeUI();

      document.getElementById('dp-export-btn').addEventListener('click', async () => {
        const exportMode = getSelectedMode();
        const cats = [...document.querySelectorAll('.dp-cat:checked')].map(el => el.value);
        const depCheck = svc.inspectExportDependencies ? svc.inspectExportDependencies({
          exportMode
        }) : {
          conflicts: []
        };
        const box = document.getElementById('dp-export-summary');

        let acknowledgeConflicts = false;
        if (exportMode === 'client_uat' && depCheck.conflicts.length > 0) {
          box.style.display = 'block';
          box.innerHTML = `
          <strong style="color:#8E2B26;">Dependency Conflicts Detected (${depCheck.conflicts.length})</strong>
          <div class="dp-warn">Transactional Orders &amp; Reservations are excluded from Client UAT Export. Reserved/Sold artwork statuses are <strong>not</strong> auto-mutated:
            <ul style="margin:6px 0 0 18px;padding:0;">${depCheck.conflicts.map(c => `<li>${esc(c.message)}</li>`).join('')}</ul>
          </div>
        `;
          if (adminUi) {
            const ok = await adminUi.confirm({
              title: 'Dependency Conflicts Detected',
              message: `${depCheck.conflicts.length} artwork(s) have Reserved/Sold status or active reservations while Orders are excluded in Client UAT Export. Proceed anyway without altering artwork status?`,
              confirmLabel: 'Acknowledge & Export UAT',
              cancelLabel: 'Cancel',
              danger: true
            });
            if (!ok) return;
          }
          acknowledgeConflicts = true;
        }

        if (exportMode === 'private_backup' && adminUi) {
          const ok = await adminUi.confirm({
            title: 'Confirm Full Private Backup?',
            message: 'WARNING: Full Private Backup contains personal customer data and transaction history. Store outside Public Web Root only.',
            confirmLabel: 'Confirm Private Backup',
            cancelLabel: 'Cancel',
            danger: true
          });
          if (!ok) return;
        } else if (exportMode === 'client_uat' && !acknowledgeConflicts && adminUi) {
          const ok = await adminUi.confirm({
            title: 'Confirm Client UAT Export?',
            message: `Export ${cats.length} safe UAT category(ies) with all enquiries, buyer info, orders, payments, legacy PII, and bank details excluded?`,
            confirmLabel: 'Export Client UAT',
            cancelLabel: 'Cancel'
          });
          if (!ok) return;
        }

        try {
          const bundle = await svc.exportBundle({
            exportMode,
            categories: cats,
            confirmedPrivate: exportMode === 'private_backup',
            acknowledgeConflicts
          });
          box.style.display = 'block';
          box.innerHTML = `
          <strong>Export Ready (${esc(bundle.exportMode === 'private_backup' ? 'Full Private Backup' : 'Client UAT Default')})</strong>
          <div class="dp-kv">
            <div class="dp-kv-label">Schema / Version</div><div class="dp-kv-val">${esc(bundle.schema)} v${esc(bundle.schemaVersion)}</div>
            <div class="dp-kv-label">Exported At</div><div class="dp-kv-val">${esc(bundle.exportedAt)}</div>
            <div class="dp-kv-label">Categories</div><div class="dp-kv-val">${bundle.categories.map(c => `<span class="dp-pill">${esc(c)}</span>`).join('')}</div>
            <div class="dp-kv-label">Media</div><div class="dp-kv-val">${bundle.mediaSummary.count} file(s) · ${fmtBytes(bundle.mediaSummary.totalBytes)}${bundle.excludedOrphanMediaCount ? ` (${bundle.excludedOrphanMediaCount} orphan blob(s) excluded)` : ''}</div>
            <div class="dp-kv-label">Excluded</div><div class="dp-kv-val">${esc(bundle.sensitiveDataExcluded.join(', '))}</div>
          </div>
          ${Array.isArray(bundle.warnings) && bundle.warnings.length ? `<div class="dp-warn"><strong>Export Warnings:</strong><ul style="margin:4px 0 0 18px;padding:0;">${bundle.warnings.map(w => `<li>${esc(w)}</li>`).join('')}</ul></div>` : ''}
        `;
          const blob = new Blob([JSON.stringify(bundle, null, 2)], {
            type: 'application/json'
          });
          const url = URL.createObjectURL(blob);
          const a = document.createElement('a');
          a.href = url;
          a.download = exportMode === 'private_backup' ?
            `the-collected-space-private-backup-${new Date().toISOString().slice(0,10)}.json` :
            `the-collected-space-client-uat-${new Date().toISOString().slice(0,10)}.json`;
          a.click();
          setTimeout(() => URL.revokeObjectURL(url), 1000);
          if (adminUi) await adminUi.showSuccess({
            title: 'Export complete',
            message: 'Snapshot JSON bundle generated and downloaded.'
          });
        } catch (err) {
          if (adminUi) await adminUi.showError({
            title: 'Export failed',
            message: err.message
          });
        }
      });

      document.getElementById('dp-audit-btn').addEventListener('click', async () => {
        if (!window.THE_SPACE_MEDIA_DB) return;
        const audit = await window.THE_SPACE_MEDIA_DB.auditMediaReferences();
        const box = document.getElementById('dp-export-summary');
        box.style.display = 'block';
        box.innerHTML = `
        <strong>Async Media Reference Audit</strong>
        <div class="dp-kv">
          <div class="dp-kv-label">Media Blobs</div><div class="dp-kv-val">${audit.totalMediaRecords}</div>
          <div class="dp-kv-label">Active References</div><div class="dp-kv-val">${audit.totalReferences}</div>
          <div class="dp-kv-label">Shared Media IDs</div><div class="dp-kv-val">${audit.sharedMediaIds.length}</div>
          <div class="dp-kv-label">Missing References</div><div class="dp-kv-val">${audit.missingMediaRecords.length}</div>
          <div class="dp-kv-label">Unreferenced Blobs</div><div class="dp-kv-val">${audit.unreferencedMediaIds.length}</div>
        </div>
      `;
      });

      document.getElementById('dp-import-file').addEventListener('change', async (e) => {
        const file = e.target.files && e.target.files[0];
        const prevBox = document.getElementById('dp-import-preview');
        const impBtn = document.getElementById('dp-import-btn');
        pendingRawJson = null;
        impBtn.disabled = true;
        if (!file) {
          prevBox.style.display = 'none';
          return;
        }
        const text = await file.text();
        const check = await svc.validateImportBundle(text);
        prevBox.style.display = 'block';
        if (!check.valid) {
          prevBox.innerHTML = `<strong style="color:#C62828;">Validation Failed</strong><ul style="margin:6px 0 0 18px;padding:0;">${check.errors.map(er => `<li>${esc(er)}</li>`).join('')}</ul>`;
          if (adminUi) await adminUi.showError({
            title: 'Invalid Import Bundle',
            message: check.errors[0]
          });
          return;
        }
        pendingRawJson = text;
        impBtn.disabled = false;
        const p = check.preview;
        const rc = p.recordCounts || {};
        const isPrivate = p.exportMode === 'private_backup' || (rc.orders || 0) > 0 || (rc.enquiries || 0) > 0;
        prevBox.innerHTML = `
        <strong style="color:#2E7D32;">Dry-Run Validation Passed</strong>
        <div class="dp-kv">
          <div class="dp-kv-label">Export Date</div><div class="dp-kv-val">${esc(p.exportedAt || 'Unknown')}</div>
          <div class="dp-kv-label">Schema Version</div><div class="dp-kv-val">${esc(check.bundle.schema)} v${esc(p.schemaVersion || '1.0.0')}</div>
          <div class="dp-kv-label">App Version</div><div class="dp-kv-val">${esc(p.appVersion || 'Prototype-UAT-V1')}</div>
          <div class="dp-kv-label">Export Mode</div><div class="dp-kv-val">${isPrivate ? 'Full Private Backup' : 'Client UAT Bundle'}</div>
          <div class="dp-kv-label">Import Scope</div><div class="dp-kv-val">${p.importScope === 'settings_only' ? 'Settings Only (Preserves Catalogue, Journal, Orders &amp; Media)' : 'Full Snapshot Replacement'}</div>
          <div class="dp-kv-label">Data Categories</div><div class="dp-kv-val">${(p.categories || []).map(c => `<span class="dp-pill">${esc(c)}</span>`).join('') || 'N/A'}</div>
          <div class="dp-kv-label">Media &amp; Size</div><div class="dp-kv-val">${p.mediaSummary.count} file(s) · ${fmtBytes(p.mediaSummary.totalBytes)}</div>
          <div class="dp-kv-label">Checksum Check</div><div class="dp-kv-val" style="color:#2E7D32;font-weight:600;">Verified ${p.checksumVerifiedCount}/${p.mediaSummary.count} SHA-256</div>
        </div>
        <div class="dp-counts-grid">
          <div class="dp-count-tile"><b>${rc.artists ?? 0}</b><span>Artists</span></div>
          <div class="dp-count-tile"><b>${rc.customArtworks ?? 0}</b><span>Custom Artworks</span></div>
          <div class="dp-count-tile"><b>${rc.exhibitions ?? 0}</b><span>Exhibitions</span></div>
          <div class="dp-count-tile"><b>${rc.journalArticles ?? 0}</b><span>Journal Articles</span></div>
          <div class="dp-count-tile"><b>${rc.customers ?? 0}</b><span>Customers</span></div>
          <div class="dp-count-tile"><b>${rc.orders ?? 0}</b><span>Orders</span></div>
          <div class="dp-count-tile"><b>${rc.enquiries ?? 0}</b><span>Enquiries</span></div>
          <div class="dp-count-tile"><b>${rc.paymentRecords ?? 0}</b><span>Payments</span></div>
          <div class="dp-count-tile"><b>${rc.artworkReservations ?? 0}</b><span>Reservations</span></div>
        </div>
        <div class="dp-warn"><strong>Snapshot Replacement Warning:</strong> Importing replaces current browser-local data for the included categories (a pre-import backup is taken first for compensating rollback).</div>
        ${check.existingConflicts.length ? `<div class="dp-warn"><strong>Existing Data Conflicts:</strong> ${esc(check.existingConflicts.join('; '))}</div>` : ''}
        ${isPrivate ? `<div class="dp-danger-box"><strong>Sensitive Data Warning:</strong> This bundle includes transactional/private records. Only import into a restricted admin browser profile.</div>` : ''}
      `;
      });

      document.getElementById('dp-import-btn').addEventListener('click', async () => {
        if (!pendingRawJson) return;
        if (adminUi) {
          const ok = await adminUi.confirm({
            title: 'Confirm Snapshot Import?',
            message: 'This creates a pre-import backup and replaces current browser UAT data with the validated bundle.',
            confirmLabel: 'Replace Snapshot',
            cancelLabel: 'Cancel',
            danger: true
          });
          if (!ok) return;
        }
        try {
          const res = await svc.importBundle(pendingRawJson, {
            confirmed: true
          });
          if (adminUi) await adminUi.showSuccess({
            title: 'Import succeeded',
            message: `Imported ${res.importedMediaCount} media file(s) and restored snapshot cleanly.`
          });
        } catch (err) {
          const title = err.recoveryRequired ? 'RECOVERY REQUIRED' : 'Import failed (Rolled back)';
          if (adminUi) await adminUi.showError({
            title,
            message: err.message
          });
        }
      });
    })();
  </script>
<?= $this->endSection() ?>
