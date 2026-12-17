<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Artists — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .brand-mark {
      width: 28px;
      height: 28px;
      border: 1.5px solid #fff;
      border-radius: 50% 50% 0 0;
      position: relative;
      display: inline-block;
      margin-right: 10px;
    }

    .brand-mark:after {
      content: "";
      position: absolute;
      left: 6px;
      right: 6px;
      bottom: -1.5px;
      height: 10px;
      border: 1.5px solid #fff;
      border-bottom: 0;
    }

    .pill {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
    }

    .pill-on {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .pill-off {
      background: #EDE6D8;
      color: #6b625b;
    }

    .mode-banner {
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      padding: 14px 18px;
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    .artist-cell {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .artist-thumb {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 1px solid #cfc5b3;
      background: #FAF8F3;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Cormorant Garamond', serif;
      font-size: 16px;
      font-weight: 600;
      color: #4A2E22;
    }

    @media (max-width: 900px) {
      .table-wrap {
        overflow-x: auto;
      }
    }
  </style>
  <script src="<?= base_url('assets/js/data.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>" defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:16px;flex-wrap:wrap;gap:12px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">Artists Management — Profiles &amp; Adaptive Selection</h3>
        <span style="font-size:13px;color:#8C8A85;">Changes sync via Shared Catalogue Data Service (<code>THE_SPACE_CATALOG_V1</code> &amp; <code>THE_SPACE_MEDIA_DB</code>)</span>
      </div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= site_url('backend/artists/form') ?>" id="add-new-artist-btn" class="btn" style="text-decoration:none;display:inline-block;">+ Add New Artist</a>
        <a href="<?= site_url('artists') ?>" id="view-artists-directory-btn" target="_blank" rel="noopener noreferrer" style="padding:10px 16px;background:#fff;border:1px solid #cfc5b3;border-radius:4px;text-decoration:none;color:#1e1e1e;font-size:13px;display:inline-flex;align-items:center;">View Artists Directory ↗</a>
        <button type="button" id="reset-artists-btn" style="padding:10px 16px;background:#fff;border:1px solid #cfc5b3;border-radius:4px;cursor:pointer;">Reset Demo Defaults</button>
      </div>
    </div>

    <div class="mode-banner">
      <div>
        <strong>Public Shop Mode:</strong> <span id="shop-mode-indicator">Calculating...</span>
        <div style="font-size:12.5px;color:#6b625b;margin-top:2px;">Published artists appear in the public Artists directory. Show in Shop controls their eligibility for the artwork shop. Artist Selector on Public Shop is hidden when ≤ 1 eligible artist has Shop works, and shown automatically when ≥ 2 eligible artists have Shop works.</div>
      </div>
      <span class="pill pill-on" id="eligible-count-pill">1 Eligible</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Artist</th>
            <th>Specialty</th>
            <th>Published</th>
            <th>Show in Shop</th>
            <th>Currently Exhibiting</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="artists-table-body"></tbody>
      </table>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const tbody = document.getElementById('artists-table-body');
      const modeEl = document.getElementById('shop-mode-indicator');
      const pillEl = document.getElementById('eligible-count-pill');
      const loadedUrls = [];

      function revokeLoadedUrls() {
        while (loadedUrls.length) {
          const u = loadedUrls.pop();
          if (window.THE_SPACE_MEDIA_DB) window.THE_SPACE_MEDIA_DB.revokeUrl(u);
        }
      }

      function initials(name) {
        return String(name || 'A').split(/\s+/).filter(Boolean).slice(0, 2).map(p => p[0].toUpperCase()).join('');
      }

      async function hydrateThumbnails(artists) {
        if (!window.THE_SPACE_MEDIA_DB) return;
        for (const a of artists) {
          if (!a.portraitMediaId) continue;
          const box = tbody.querySelector(`[data-thumb-id="${a.id}"]`);
          if (!box) continue;
          try {
            const res = await window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(a.portraitMediaId);
            if (res && res.url) {
              loadedUrls.push(res.url);
              const img = document.createElement('img');
              img.src = res.url;
              img.alt = a.name;
              img.className = 'artist-thumb';
              box.replaceWith(img);
            }
          } catch (e) {}
        }
      }

      function render() {
        if (!window.THE_SPACE_CATALOG_SERVICE) return;
        revokeLoadedUrls();
        const svc = window.THE_SPACE_CATALOG_SERVICE;
        const esc = window.escapeHtml || (s => String(s ?? ''));
        const artists = svc.getArtists();
        const eligible = svc.getEligibleShopArtists();

        pillEl.textContent = `${eligible.length} Eligible`;
        pillEl.className = 'pill ' + (eligible.length >= 2 ? 'pill-on' : 'pill-off');
        modeEl.textContent = eligible.length <= 1 ?
          'Single Artist Mode (Artist Selector Hidden on Shop)' :
          `Multi-Artist Mode (${eligible.length} Artists · Artist Selector Shown on Shop)`;

        tbody.innerHTML = artists.map(a => `
      <tr data-artist-row="${esc(a.id)}">
        <td>
          <div class="artist-cell">
            <div class="artist-thumb" data-thumb-id="${esc(a.id)}">${esc(initials(a.name))}</div>
            <div>
              <strong class="artist-name-display">${esc(a.name)}</strong>
              ${a.isDemoSample ? '<span class="pill pill-off" style="margin-left:6px;font-size:10px;padding:2px 6px;">Sample</span>' : ''}<br>
              <small style="color:#8C8A85;">${esc(a.artistNameTh || a.nameTh || '')}</small>
            </div>
          </div>
        </td>
        <td>${esc(a.specialty || '')}</td>
        <td>
          <label style="cursor:pointer;display:flex;align-items:center;gap:6px;">
            <input type="checkbox" data-field="published" data-id="${esc(a.id)}" ${a.published ? 'checked' : ''}>
            <span class="pill ${a.published ? 'pill-on' : 'pill-off'}">${a.published ? 'Published' : 'Draft'}</span>
          </label>
          <div style="font-size:11px;color:#6b625b;margin-top:4px;">Directory: <strong>${a.published ? 'Visible' : 'Hidden'}</strong></div>
        </td>
        <td>
          <label style="cursor:pointer;display:flex;align-items:center;gap:6px;">
            <input type="checkbox" data-field="showInShop" data-id="${esc(a.id)}" ${a.showInShop ? 'checked' : ''}>
            <span>${a.showInShop ? 'Yes' : 'No'}</span>
          </label>
        </td>
        <td>
          <span class="pill ${a.currentlyExhibiting ? 'pill-on' : 'pill-off'}" title="Derived from published Exhibitions">${a.currentlyExhibiting ? 'Exhibiting' : 'No'}</span>
        </td>
        <td>
          <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
            <a href="<?= site_url('backend/artists/form') ?>?id=${encodeURIComponent(a.id)}" class="btn btn-small" style="text-decoration:none;display:inline-block;">Edit Profile</a>
            ${a.published
              ? `<a href="${galleryDetailUrl('artist', a.slug || a.id)}" target="_blank" rel="noopener noreferrer" style="padding:5px 10px;border:1px solid #cfc5b3;border-radius:4px;text-decoration:none;color:#1e1e1e;font-size:12px;background:#FAF8F3;white-space:nowrap;">View Public Profile ↗</a>`
              : `<span style="font-size:11.5px;color:#8C8A85;">Draft (Hidden)</span>`}
          </div>
        </td>
      </tr>
    `).join('');

        tbody.querySelectorAll('input[type="checkbox"]').forEach(cb => {
          cb.addEventListener('change', async () => {
            const id = cb.getAttribute('data-id');
            const field = cb.getAttribute('data-field');
            const prevVal = !cb.checked;
            try {
              const next = svc.getArtists().map(a => a.id === id ? {
                ...a,
                [field]: cb.checked
              } : a);
              await svc.saveArtists(next);
              render();
              if (window.THE_SPACE_ADMIN_UI) {
                await window.THE_SPACE_ADMIN_UI.showSuccess({
                  title: 'Saved successfully',
                  message: 'Artist visibility status has been updated.',
                  details: [{
                    label: 'Artist ID',
                    value: id
                  }, {
                    label: field,
                    value: cb.checked ? 'Enabled' : 'Disabled'
                  }]
                });
              }
            } catch (err) {
              cb.checked = prevVal;
              if (window.THE_SPACE_ADMIN_UI) {
                await window.THE_SPACE_ADMIN_UI.showError({
                  title: 'Save failed',
                  message: err.message || 'Unable to save artist visibility status. Previous state restored.'
                });
              }
            }
          });
        });

        hydrateThumbnails(artists);
      }

      document.getElementById('reset-artists-btn').addEventListener('click', async () => {
        const ok = window.THE_SPACE_ADMIN_UI ?
          await window.THE_SPACE_ADMIN_UI.confirm({
            title: 'Reset Demo Defaults?',
            message: 'Reset Catalogue & Artist Media to Demo Defaults? (Wine Settings, Cart, and Enquiries will NOT be cleared.)',
            confirmLabel: 'Reset Defaults',
            cancelLabel: 'Cancel',
            danger: true
          }) :
          window.confirm('Reset Catalogue & Artist Media to Demo Defaults?');
        if (!ok) return;
        try {
          if (window.THE_SPACE_CATALOG_SERVICE) {
            await window.THE_SPACE_CATALOG_SERVICE.resetCatalog();
          }
          if (window.THE_SPACE_MEDIA_DB) {
            try {
              await window.THE_SPACE_MEDIA_DB.clearAllMedia();
            } catch (e) {}
          }
          render();
          if (window.THE_SPACE_ADMIN_UI) {
            await window.THE_SPACE_ADMIN_UI.showSuccess({
              title: 'Reset complete',
              message: 'Catalogue and Artist Media have been restored to demo defaults.'
            });
          }
        } catch (err) {
          if (window.THE_SPACE_ADMIN_UI) {
            await window.THE_SPACE_ADMIN_UI.showError({
              title: 'Reset failed',
              message: err.message || 'Unable to reset Catalogue.'
            });
          }
        }
      });

      render();
    });
  </script>
<?= $this->endSection() ?>
