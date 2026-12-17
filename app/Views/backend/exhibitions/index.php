<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Exhibitions — The Space Admin</title>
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

    .art-check-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      max-height: 180px;
      overflow-y: auto;
      border: 1px solid #ddd5c6;
      padding: 10px;
      border-radius: 4px;
      background: #FAF8F3;
    }

    @media (max-width: 900px) {
      .art-check-grid {
        grid-template-columns: 1fr;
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

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">Exhibitions Management (Multi-Artist)</h3>
        <span style="font-size:13px;color:#8C8A85;">Manage exhibitions, multi-artist artwork selections, and Currently Exhibiting status</span>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Exhibition Title</th>
          <th>Participating Artists</th>
          <th>Artworks</th>
          <th>Venue &amp; Dates</th>
          <th>Published</th>
          <th>Currently Exhibiting</th>
        </tr>
      </thead>
      <tbody id="exhibitions-table-body"></tbody>
    </table>

    <div class="form-container" style="margin-top:32px;">
      <h4 style="margin-top:0;">Create Demo Exhibition (Multi-Artist Selection)</h4>
      <form id="add-exhibition-form">
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;margin-bottom:14px;">
          <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Exhibition Title</label>
            <input type="text" id="exh-title" required placeholder="e.g. Dialogue in Chiang Mai" style="width:100%;padding:8px;border:1px solid #cfc5b3;border-radius:4px;box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Venue</label>
            <input type="text" id="exh-venue" value="Space No. 01: Sansai Art Space" style="width:100%;padding:8px;border:1px solid #cfc5b3;border-radius:4px;box-sizing:border-box;">
          </div>
          <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Space Reference (Optional)</label>
            <select id="exh-space-id" style="width:100%;padding:8px;border:1px solid #cfc5b3;border-radius:4px;box-sizing:border-box;background:#fff;"></select>
          </div>
          <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;">Dates / Programme</label>
            <input type="text" id="exh-dates" value="Current Exhibition" style="width:100%;padding:8px;border:1px solid #cfc5b3;border-radius:4px;box-sizing:border-box;">
          </div>
        </div>

        <label style="display:block;font-size:12px;margin-bottom:6px;">Select Participating Artworks (supports multiple artists):</label>
        <div id="exh-artwork-checks" class="art-check-grid"></div>

        <div style="display:flex;gap:18px;align-items:center;margin-top:14px;flex-wrap:wrap;">
          <label style="display:flex;align-items:center;gap:6px;margin:0;cursor:pointer;font-size:13px;">
            <input type="checkbox" id="exh-published" checked style="width:auto;margin:0;"> Published
          </label>
          <label style="display:flex;align-items:center;gap:6px;margin:0;cursor:pointer;font-size:13px;">
            <input type="checkbox" id="exh-current" checked style="width:auto;margin:0;"> Currently Exhibiting
          </label>
          <button type="submit" class="btn" style="padding:10px 20px;cursor:pointer;margin-left:auto;">+ Create Exhibition</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const tbody = document.getElementById('exhibitions-table-body');
      const checksEl = document.getElementById('exh-artwork-checks');
      const svc = window.THE_SPACE_CATALOG_SERVICE;
      const esc = window.escapeHtml || (s => String(s ?? ''));

      function renderArtworkChoices() {
        if (!svc || !checksEl) return;
        const worksList = svc.getArtworks();
        checksEl.innerHTML = worksList.map(w => `
      <label style="display:flex;align-items:flex-start;gap:6px;font-size:12px;margin:0;cursor:pointer;">
        <input type="checkbox" name="exh-art-id" value="${esc(w.id)}" style="width:auto;margin:2px 0 0;">
        <span><strong>${esc(w.id)}</strong> · ${esc(w.t)}<br><small style="color:#8C8A85;">${esc(w.artistName || '')}</small></span>
      </label>
    `).join('');
      }

      function render() {
        if (!svc) return;
        const cat = svc.getCatalog();
        const list = cat.exhibitions || [];
        const workMap = new Map(cat.artworks.map(w => [w.id, w]));

        tbody.innerHTML = list.map(ex => {
          const ids = Array.isArray(ex.artworkIds) ? ex.artworkIds : [];
          const artistsSet = new Set(ids.map(id => (workMap.get(id) || {}).artistName).filter(Boolean));
          const artistSummary = artistsSet.size > 0 ? [...artistsSet].join(', ') : (ex.artistName || '—');
          return `
        <tr>
          <td style="font-weight:600;">${esc(ex.id)}</td>
          <td><strong>${esc(ex.title)}</strong><br><small style="color:#8C8A85;">${esc(ex.titleTh || '')}</small></td>
          <td>${esc(artistSummary)}</td>
          <td>${ids.length} works</td>
          <td>${esc(ex.venue || '')}<br><small style="color:#8C8A85;">${esc(ex.dates || '')}</small></td>
          <td>
            <label style="cursor:pointer;display:flex;align-items:center;gap:6px;">
              <input type="checkbox" data-field="published" data-id="${esc(ex.id)}" ${ex.published ? 'checked' : ''}>
              <span class="pill ${ex.published ? 'pill-on' : 'pill-off'}">${ex.published ? 'Published' : 'Draft'}</span>
            </label>
          </td>
          <td>
            <label style="cursor:pointer;display:flex;align-items:center;gap:6px;">
              <input type="checkbox" data-field="currentlyExhibiting" data-id="${esc(ex.id)}" ${ex.currentlyExhibiting ? 'checked' : ''}>
              <span>${ex.currentlyExhibiting ? 'Yes' : 'No'}</span>
            </label>
          </td>
        </tr>
      `;
        }).join('');

        tbody.querySelectorAll('input[type="checkbox"]').forEach(cb => {
          cb.addEventListener('change', async () => {
            const id = cb.getAttribute('data-id');
            const field = cb.getAttribute('data-field');
            const prevVal = !cb.checked;
            try {
              const next = svc.getExhibitions().map(ex => ex.id === id ? {
                ...ex,
                [field]: cb.checked
              } : ex);
              await svc.saveExhibitions(next);
              render();
              if (window.THE_SPACE_ADMIN_UI) {
                await window.THE_SPACE_ADMIN_UI.showSuccess({
                  title: 'Saved successfully',
                  message: 'Exhibition status has been updated.',
                  details: [{
                    label: 'Exhibition ID',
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
                  message: err.message || 'Unable to update exhibition status.'
                });
              }
            }
          });
        });
      }

      document.getElementById('add-exhibition-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!svc) return;
        const title = document.getElementById('exh-title').value.trim();
        if (!title) {
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
            title: 'Validation error',
            message: 'Exhibition title is required.'
          });
          return;
        }
        const venue = document.getElementById('exh-venue').value.trim();
        const spaceEl = document.getElementById('exh-space-id');
        const spaceId = spaceEl ? spaceEl.value : '';
        const dates = document.getElementById('exh-dates').value.trim();
        const published = document.getElementById('exh-published').checked;
        const currentlyExhibiting = document.getElementById('exh-current').checked;
        const selectedIds = [...document.querySelectorAll('input[name="exh-art-id"]:checked')].map(c => c.value);

        const newEx = {
          id: 'EXH-' + String(Date.now()).slice(-4),
          title,
          titleTh: '',
          artistId: 'multi',
          artistName: 'Curated Group',
          venue,
          spaceId: spaceId || undefined,
          dates,
          artworkIds: selectedIds,
          published,
          currentlyExhibiting
        };
        try {
          await svc.saveExhibitions([...svc.getExhibitions(), newEx]);
          e.target.reset();
          render();
          if (window.THE_SPACE_ADMIN_UI) {
            window.THE_SPACE_ADMIN_UI.showSuccess({
              title: 'Saved successfully',
              message: 'Exhibition has been created and saved.',
              details: [{
                  label: 'Exhibition ID',
                  value: newEx.id
                },
                {
                  label: 'Title',
                  value: newEx.title
                },
                {
                  label: 'Artworks',
                  value: selectedIds.length
                }
              ]
            });
          }
        } catch (err) {
          if (window.THE_SPACE_ADMIN_UI) {
            window.THE_SPACE_ADMIN_UI.showError({
              title: 'Save failed',
              message: err.message || 'Unable to save exhibition.'
            });
          }
        }
      });

      const spaceSel = document.getElementById('exh-space-id');
      if (spaceSel && window.THE_SPACE_CMS_SERVICE) {
        const spacesList = window.THE_SPACE_CMS_SERVICE.getSpaces({
          includeDrafts: true
        });
        spaceSel.innerHTML = '<option value="">— None —</option>' + spacesList.map(sp => `<option value="${esc(sp.id)}">Space ${esc(sp.spaceNo)}: ${esc(sp.name)}</option>`).join('');
      }
      renderArtworkChoices();
      render();
    });
  </script>
<?= $this->endSection() ?>
