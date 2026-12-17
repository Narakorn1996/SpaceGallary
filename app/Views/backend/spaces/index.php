<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spaces Management — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .sp-table-wrap {
      width: 100%;
      overflow-x: auto;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      margin-top: 16px;
    }

    .sp-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 660px;
    }

    .sp-table th,
    .sp-table td {
      padding: 12px 14px;
      border-bottom: 1px solid #eee8dc;
      text-align: left;
      font-size: 13.5px;
      vertical-align: middle;
    }

    .sp-table th {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #6b625b;
      background: #FAF8F3;
    }

    .sp-badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .sp-badge-published {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .sp-badge-draft {
      background: #FFF8E1;
      color: #9C4A24;
    }

    .sp-btn-sm {
      padding: 6px 10px;
      font-size: 12px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      background: #fff;
      color: #1e1e1e;
      cursor: pointer;
    }

    .sp-btn-sm:hover {
      background: #FAF8F3;
    }

    .sp-form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 720px) {
      .sp-form-grid {
        grid-template-columns: 1fr;
      }
    }

    .sp-field {
      margin-bottom: 12px;
    }

    .sp-field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 4px;
      color: #4A2E22;
    }

    .sp-field input,
    .sp-field select,
    .sp-field textarea {
      width: 100%;
      padding: 9px 10px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      font-size: 13.5px;
      box-sizing: border-box;
      font-family: inherit;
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
      <h3 style="margin:0;border:none;padding:0;">Gallery Spaces Management</h3>
      <button type="button" id="sp-new-btn" class="btn-primary" style="padding:10px 18px;border:none;border-radius:4px;cursor:pointer;">+ New Space</button>
    </div>

    <div class="sp-table-wrap">
      <table class="sp-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Space ID</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Location</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="sp-tbody"></tbody>
      </table>
    </div>

    <div class="form-container" id="sp-editor-card" style="margin-top:24px;display:none;">
      <h4 id="sp-editor-heading" style="margin-top:0;">Edit Space</h4>
      <form id="sp-form">
        <input type="hidden" id="sp-id">
        <div class="sp-form-grid">
          <div class="sp-field">
            <label for="sp-no">Space Number</label>
            <input type="text" id="sp-no" placeholder="01">
          </div>
          <div class="sp-field">
            <label for="sp-name">Space Name *</label>
            <input type="text" id="sp-name" required placeholder="e.g. Sansai Art Space">
          </div>
          <div class="sp-field">
            <label for="sp-slug">URL Slug *</label>
            <input type="text" id="sp-slug" required placeholder="e.g. sansai">
          </div>
          <div class="sp-field">
            <label for="sp-theme">Theme / Subtitle</label>
            <input type="text" id="sp-theme" placeholder="e.g. Art · Heritage house · Garden">
          </div>
          <div class="sp-field">
            <label for="sp-location">Location</label>
            <input type="text" id="sp-location" placeholder="e.g. Sansai, Chiang Mai">
          </div>
          <div class="sp-field">
            <label for="sp-address">Full Address</label>
            <input type="text" id="sp-address" placeholder="Street / District / Province">
          </div>
          <div class="sp-field">
            <label for="sp-hours">Opening Hours</label>
            <input type="text" id="sp-hours" placeholder="e.g. Wednesday – Sunday: 10:00 AM – 6:00 PM">
          </div>
          <div class="sp-field">
            <label for="sp-phone">Contact Phone</label>
            <input type="text" id="sp-phone" placeholder="+66 ...">
          </div>
          <div class="sp-field">
            <label for="sp-email">Contact Email</label>
            <input type="email" id="sp-email" placeholder="hello@thespace.gallery">
          </div>
          <div class="sp-field">
            <label for="sp-line">LINE Official</label>
            <input type="text" id="sp-line" placeholder="@thespace">
          </div>
        </div>

        <div class="sp-field">
          <label for="sp-short-desc">Short Description</label>
          <textarea id="sp-short-desc" rows="2"></textarea>
        </div>
        <div class="sp-field">
          <label for="sp-full-desc">Full Description</label>
          <textarea id="sp-full-desc" rows="3"></textarea>
        </div>

        <div class="sp-form-grid">
          <div class="sp-field">
            <label for="sp-order">Display Order</label>
            <input type="number" id="sp-order" min="0" value="1">
          </div>
          <div class="sp-field">
            <label for="sp-status">Publication Status</label>
            <select id="sp-status">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>

        <div class="sp-field">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" id="sp-open" checked style="width:auto;"> Space is Open (checked = Open, unchecked = Coming Soon)
          </label>
        </div>

        <div class="sp-field">
          <label for="sp-hero-file">Hero Image (THE_SPACE_MEDIA_DB)</label>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="file" id="sp-hero-file" accept="image/jpeg,image/png,image/webp" style="width:auto;flex:1;">
            <input type="hidden" id="sp-hero-media-id">
            <button type="button" id="sp-clear-hero-btn" class="sp-btn-sm">Clear Hero</button>
          </div>
          <div id="sp-hero-preview" style="margin-top:8px;"></div>
        </div>

        <div class="sp-field">
          <label for="sp-add-files">Additional Space Images (THE_SPACE_MEDIA_DB)</label>
          <input type="file" id="sp-add-files" accept="image/jpeg,image/png,image/webp" multiple>
          <div id="sp-add-preview" style="margin-top:8px;display:flex;gap:8px;flex-wrap:wrap;"></div>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
          <button type="submit" id="sp-save-btn" class="btn-primary" style="padding:10px 20px;border:none;border-radius:4px;cursor:pointer;">Save Space</button>
          <button type="button" id="sp-cancel-btn" class="sp-btn-sm" style="padding:10px 16px;">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const cmsSvc = window.THE_SPACE_CMS_SERVICE;
      const ui = window.THE_SPACE_ADMIN_UI;
      const mediaDb = window.THE_SPACE_MEDIA_DB;

      const tbody = document.getElementById('sp-tbody');
      const editorCard = document.getElementById('sp-editor-card');
      const form = document.getElementById('sp-form');

      const idInput = document.getElementById('sp-id');
      const noInput = document.getElementById('sp-no');
      const nameInput = document.getElementById('sp-name');
      const slugInput = document.getElementById('sp-slug');
      const themeInput = document.getElementById('sp-theme');
      const locInput = document.getElementById('sp-location');
      const addrInput = document.getElementById('sp-address');
      const hoursInput = document.getElementById('sp-hours');
      const phoneInput = document.getElementById('sp-phone');
      const emailInput = document.getElementById('sp-email');
      const lineInput = document.getElementById('sp-line');
      const shortInput = document.getElementById('sp-short-desc');
      const fullInput = document.getElementById('sp-full-desc');
      const orderInput = document.getElementById('sp-order');
      const statusInput = document.getElementById('sp-status');
      const openInput = document.getElementById('sp-open');
      const heroMediaInput = document.getElementById('sp-hero-media-id');
      const heroFileInput = document.getElementById('sp-hero-file');
      const addFilesInput = document.getElementById('sp-add-files');
      const heroPreview = document.getElementById('sp-hero-preview');
      const addPreview = document.getElementById('sp-add-preview');

      let additionalIds = [];

      async function renderMediaPreviews() {
        heroPreview.textContent = '';
        if (heroMediaInput.value && mediaDb) {
          const url = await mediaDb.getMediaBlobUrl(heroMediaInput.value);
          if (url) {
            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Hero';
            img.style.cssText = 'max-width:180px;max-height:100px;border-radius:4px;border:1px solid #d9d0bf;';
            heroPreview.appendChild(img);
          }
        }
        addPreview.textContent = '';
        for (const mid of additionalIds) {
          const wrap = document.createElement('div');
          wrap.style.cssText = 'display:inline-flex;flex-direction:column;align-items:center;gap:4px;';
          if (mediaDb) {
            const url = await mediaDb.getMediaBlobUrl(mid);
            if (url) {
              const img = document.createElement('img');
              img.src = url;
              img.alt = mid;
              img.style.cssText = 'width:80px;height:60px;object-fit:cover;border-radius:4px;border:1px solid #d9d0bf;';
              wrap.appendChild(img);
            }
          }
          const rmBtn = document.createElement('button');
          rmBtn.type = 'button';
          rmBtn.className = 'sp-btn-sm';
          rmBtn.textContent = 'Remove';
          rmBtn.addEventListener('click', () => {
            additionalIds = additionalIds.filter(x => x !== mid);
            renderMediaPreviews();
          });
          wrap.appendChild(rmBtn);
          addPreview.appendChild(wrap);
        }
      }

      function renderTable() {
        const list = cmsSvc.getSpaces({
          includeDrafts: true
        });
        tbody.textContent = '';
        list.forEach(sp => {
          const tr = document.createElement('tr');
          const tdNo = document.createElement('td');
          tdNo.textContent = sp.spaceNo;
          const tdId = document.createElement('td');
          tdId.textContent = sp.id;
          const tdName = document.createElement('td');
          tdName.textContent = sp.name;
          const tdSlug = document.createElement('td');
          tdSlug.textContent = sp.slug;
          const tdLoc = document.createElement('td');
          tdLoc.textContent = sp.location;
          const tdStatus = document.createElement('td');
          const badge = document.createElement('span');
          badge.className = `sp-badge ${sp.status === 'published' ? 'sp-badge-published' : 'sp-badge-draft'}`;
          badge.textContent = sp.status;
          tdStatus.appendChild(badge);

          const tdAct = document.createElement('td');
          const editBtn = document.createElement('button');
          editBtn.type = 'button';
          editBtn.className = 'sp-btn-sm';
          editBtn.textContent = 'Edit';
          editBtn.dataset.editSpace = sp.id;
          editBtn.addEventListener('click', () => openEditor(sp));
          tdAct.appendChild(editBtn);

          if (!sp.isDefault) {
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'sp-btn-sm';
            delBtn.style.marginLeft = '6px';
            delBtn.textContent = 'Delete';
            delBtn.addEventListener('click', async () => {
              const ok = await ui.confirm({
                title: 'Delete Space',
                message: `Delete "${sp.name}"?`,
                confirmText: 'Delete'
              });
              if (!ok) return;
              try {
                await cmsSvc.deleteSpace(sp.id);
                renderTable();
                await ui.showSuccess({
                  title: 'Deleted',
                  message: `Space "${sp.name}" deleted.`
                });
              } catch (err) {
                await ui.showError({
                  title: 'Delete failed',
                  message: err.message
                });
              }
            });
            tdAct.appendChild(delBtn);
          }
          tr.append(tdNo, tdId, tdName, tdSlug, tdLoc, tdStatus, tdAct);
          tbody.appendChild(tr);
        });
      }

      function openEditor(sp) {
        document.getElementById('sp-editor-heading').textContent = sp ? `Edit Space: ${sp.name}` : 'New Gallery Space';
        idInput.value = sp ? sp.id : '';
        noInput.value = sp ? sp.spaceNo : '';
        nameInput.value = sp ? sp.name : '';
        slugInput.value = sp ? sp.slug : '';
        slugInput.readOnly = !!(sp && sp.id === 'space-01-sansai');
        themeInput.value = sp ? sp.theme : '';
        locInput.value = sp ? sp.location : '';
        addrInput.value = sp ? sp.address : '';
        hoursInput.value = sp ? sp.openingHours : '';
        phoneInput.value = sp ? sp.contactPhone : '';
        emailInput.value = sp ? sp.contactEmail : '';
        lineInput.value = sp ? sp.lineHandle : '';
        shortInput.value = sp ? sp.shortDescription : '';
        fullInput.value = sp ? sp.fullDescription : '';
        orderInput.value = sp ? String(sp.displayOrder) : '10';
        statusInput.value = sp ? sp.status : 'published';
        openInput.checked = sp ? !!sp.open : true;
        heroMediaInput.value = (sp && sp.heroMediaId) || '';
        additionalIds = sp && Array.isArray(sp.additionalMediaIds) ? [...sp.additionalMediaIds] : [];
        heroFileInput.value = '';
        addFilesInput.value = '';
        renderMediaPreviews();
        editorCard.style.display = 'block';
        editorCard.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }

      heroFileInput.addEventListener('change', async () => {
        const file = heroFileInput.files && heroFileInput.files[0];
        if (!file || !mediaDb) return;
        try {
          const saved = await mediaDb.saveMedia('spaces', file);
          heroMediaInput.value = saved.mediaId;
          await renderMediaPreviews();
        } catch (err) {
          await ui.showError({
            title: 'Hero Upload Failed',
            message: err.message
          });
        }
      });

      addFilesInput.addEventListener('change', async () => {
        const files = Array.from(addFilesInput.files || []);
        if (!files.length || !mediaDb) return;
        try {
          for (const file of files) {
            const saved = await mediaDb.saveMedia('spaces', file);
            additionalIds.push(saved.mediaId);
          }
          await renderMediaPreviews();
        } catch (err) {
          await ui.showError({
            title: 'Image Upload Failed',
            message: err.message
          });
        }
      });

      document.getElementById('sp-clear-hero-btn').addEventListener('click', () => {
        heroMediaInput.value = '';
        heroFileInput.value = '';
        renderMediaPreviews();
      });

      document.getElementById('sp-new-btn').addEventListener('click', () => openEditor(null));
      document.getElementById('sp-cancel-btn').addEventListener('click', () => {
        editorCard.style.display = 'none';
      });

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('sp-save-btn');
        btn.disabled = true;
        try {
          await cmsSvc.saveSpace({
            id: idInput.value || undefined,
            spaceNo: noInput.value,
            name: nameInput.value,
            slug: slugInput.value,
            theme: themeInput.value,
            location: locInput.value,
            address: addrInput.value,
            openingHours: hoursInput.value,
            contactPhone: phoneInput.value,
            contactEmail: emailInput.value,
            lineHandle: lineInput.value,
            shortDescription: shortInput.value,
            fullDescription: fullInput.value,
            displayOrder: Number(orderInput.value),
            status: statusInput.value,
            open: openInput.checked,
            heroMediaId: heroMediaInput.value || null,
            additionalMediaIds: additionalIds
          });
          renderTable();
          editorCard.style.display = 'none';
          await ui.showSuccess({
            title: 'Saved successfully',
            message: `Space "${nameInput.value.trim()}" saved.`
          });
        } catch (err) {
          await ui.showError({
            title: 'Save failed',
            message: err.message || 'Unable to save Space.'
          });
        } finally {
          btn.disabled = false;
        }
      });

      renderTable();
    });
  </script>
<?= $this->endSection() ?>
