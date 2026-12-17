<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Content Management — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .cms-toolbar {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
      margin: 16px 0;
    }

    .cms-toolbar input,
    .cms-toolbar select {
      padding: 9px 11px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      font-size: 13.5px;
      background: #fff;
      min-width: 0;
      max-width: 100%;
      box-sizing: border-box;
    }

    .cms-toolbar input {
      flex: 1 1 220px;
    }

    .cms-table-wrap {
      width: 100%;
      overflow-x: auto;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 6px;
    }

    .cms-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 640px;
    }

    .cms-table th,
    .cms-table td {
      padding: 12px 14px;
      border-bottom: 1px solid #eee8dc;
      text-align: left;
      font-size: 13.5px;
      vertical-align: middle;
    }

    .cms-table th {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #6b625b;
      background: #FAF8F3;
    }

    .cms-badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .cms-badge-published {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .cms-badge-draft {
      background: #FFF8E1;
      color: #9C4A24;
    }

    .cms-btn-sm {
      padding: 6px 10px;
      font-size: 12px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      background: #fff;
      color: #1e1e1e;
      cursor: pointer;
    }

    .cms-btn-sm:hover {
      background: #FAF8F3;
    }

    .cms-form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 720px) {
      .cms-form-grid {
        grid-template-columns: 1fr;
      }
    }

    .cms-field {
      margin-bottom: 12px;
    }

    .cms-field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 4px;
      color: #4A2E22;
    }

    .cms-field input,
    .cms-field select,
    .cms-field textarea {
      width: 100%;
      padding: 9px 10px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      font-size: 13.5px;
      box-sizing: border-box;
      font-family: inherit;
    }

    .cms-preview-box {
      background: #FAF8F3;
      border: 1px solid #d9d0bf;
      border-radius: 6px;
      padding: 16px;
      margin-top: 14px;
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
      <h3 style="margin:0;border:none;padding:0;">Website Content Management</h3>
      <button type="button" id="cms-new-btn" class="btn-primary" style="padding:10px 18px;border:none;border-radius:4px;cursor:pointer;">+ New Content Section</button>
    </div>

    <div class="cms-toolbar">
      <input type="search" id="cms-search" placeholder="Search by section key, label, or title...">
      <select id="cms-page-filter">
        <option value="all">All Pages</option>
        <option value="home">Homepage</option>
        <option value="sansai">Sansai</option>
        <option value="spaces">Spaces</option>
      </select>
      <select id="cms-status-filter">
        <option value="all">All Statuses</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
      </select>
    </div>

    <div class="cms-table-wrap">
      <table class="cms-table">
        <thead>
          <tr>
            <th>Order</th>
            <th>Page</th>
            <th>Section Key</th>
            <th>Title</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="cms-tbody"></tbody>
      </table>
    </div>

    <div class="form-container" id="cms-editor-card" style="margin-top:24px;display:none;">
      <h4 id="cms-editor-heading" style="margin-top:0;">Edit Content Section</h4>
      <form id="cms-form">
        <div class="cms-form-grid">
          <div class="cms-field">
            <label for="cms-section-key">Section Key *</label>
            <input type="text" id="cms-section-key" required placeholder="e.g. home_hero">
          </div>
          <div class="cms-field">
            <label for="cms-page-key">Page *</label>
            <select id="cms-page-key">
              <option value="home">Homepage</option>
              <option value="sansai">Sansai</option>
              <option value="spaces">Spaces</option>
            </select>
          </div>
          <div class="cms-field">
            <label for="cms-label">Admin Label</label>
            <input type="text" id="cms-label" placeholder="e.g. Homepage Hero">
          </div>
          <div class="cms-field">
            <label for="cms-eyebrow">Eyebrow / Pill</label>
            <input type="text" id="cms-eyebrow" placeholder="e.g. A cultural project from Thailand">
          </div>
        </div>

        <div class="cms-field">
          <label for="cms-title">Headline / Title *</label>
          <input type="text" id="cms-title" required placeholder="Section headline">
        </div>

        <div class="cms-field">
          <label for="cms-body">Description / Body</label>
          <textarea id="cms-body" rows="4" placeholder="Section copy..."></textarea>
        </div>

        <div class="cms-form-grid">
          <div class="cms-field">
            <label for="cms-display-order">Display Order</label>
            <input type="number" id="cms-display-order" min="0" value="1">
          </div>
          <div class="cms-field">
            <label for="cms-status">Publication Status</label>
            <select id="cms-status">
              <option value="published">Published</option>
              <option value="draft">Draft</option>
            </select>
          </div>
        </div>

        <div class="cms-field">
          <label for="cms-hero-file">Hero / Section Image (Optional — stored in THE_SPACE_MEDIA_DB)</label>
          <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
            <input type="file" id="cms-hero-file" accept="image/jpeg,image/png,image/webp" style="width:auto;flex:1;">
            <input type="hidden" id="cms-hero-media-id">
            <button type="button" id="cms-clear-img-btn" class="cms-btn-sm">Clear Image</button>
          </div>
          <div id="cms-hero-preview" style="margin-top:8px;"></div>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
          <button type="submit" id="cms-save-btn" class="btn-primary" style="padding:10px 20px;border:none;border-radius:4px;cursor:pointer;">Save Content</button>
          <button type="button" id="cms-preview-btn" class="cms-btn-sm" style="padding:10px 16px;">Preview</button>
          <button type="button" id="cms-cancel-btn" class="cms-btn-sm" style="padding:10px 16px;">Cancel</button>
        </div>
      </form>

      <div class="cms-preview-box" id="cms-preview-box" style="display:none;">
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.1em;color:#8C8A85;margin-bottom:6px;">Content Preview (<span id="pv-status"></span>)</div>
        <div id="pv-eyebrow" style="font-size:12px;text-transform:uppercase;letter-spacing:.12em;color:#9C4A24;"></div>
        <h3 id="pv-title" style="margin:4px 0 8px 0;font-family:'Cormorant Garamond',serif;font-size:28px;"></h3>
        <p id="pv-body" style="margin:0;font-size:14px;color:#333;"></p>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const cmsSvc = window.THE_SPACE_CMS_SERVICE;
      const ui = window.THE_SPACE_ADMIN_UI;
      const mediaDb = window.THE_SPACE_MEDIA_DB;

      const tbody = document.getElementById('cms-tbody');
      const searchEl = document.getElementById('cms-search');
      const pageFilterEl = document.getElementById('cms-page-filter');
      const statusFilterEl = document.getElementById('cms-status-filter');
      const editorCard = document.getElementById('cms-editor-card');
      const form = document.getElementById('cms-form');

      const keyInput = document.getElementById('cms-section-key');
      const pageInput = document.getElementById('cms-page-key');
      const labelInput = document.getElementById('cms-label');
      const eyebrowInput = document.getElementById('cms-eyebrow');
      const titleInput = document.getElementById('cms-title');
      const bodyInput = document.getElementById('cms-body');
      const orderInput = document.getElementById('cms-display-order');
      const statusInput = document.getElementById('cms-status');
      const mediaIdInput = document.getElementById('cms-hero-media-id');
      const fileInput = document.getElementById('cms-hero-file');
      const imgPreview = document.getElementById('cms-hero-preview');
      const previewBox = document.getElementById('cms-preview-box');

      let editingDefault = false;

      async function renderMediaPreview(mediaId) {
        imgPreview.textContent = '';
        if (!mediaId) return;
        const span = document.createElement('span');
        span.style.cssText = 'font-size:12px;color:#6b625b;display:block;margin-bottom:4px;';
        span.textContent = `Media ID: ${mediaId}`;
        imgPreview.appendChild(span);
        if (mediaDb) {
          const url = await mediaDb.getMediaBlobUrl(mediaId);
          if (url) {
            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Preview';
            img.style.cssText = 'max-width:200px;max-height:110px;border-radius:4px;border:1px solid #d9d0bf;';
            imgPreview.appendChild(img);
          }
        }
      }

      function renderTable() {
        const q = (searchEl.value || '').trim().toLowerCase();
        const pf = pageFilterEl.value;
        const sf = statusFilterEl.value;
        const rows = cmsSvc.getContentSections({
          includeDrafts: true
        }).filter(sec => {
          if (pf !== 'all' && sec.pageKey !== pf) return false;
          if (sf !== 'all' && sec.status !== sf) return false;
          if (q && !(`${sec.sectionKey} ${sec.label} ${sec.title}`.toLowerCase().includes(q))) return false;
          return true;
        });

        tbody.textContent = '';
        rows.forEach(sec => {
          const tr = document.createElement('tr');
          const tdOrder = document.createElement('td');
          tdOrder.textContent = String(sec.displayOrder);
          const tdPage = document.createElement('td');
          tdPage.textContent = sec.pageKey;
          const tdKey = document.createElement('td');
          tdKey.textContent = sec.sectionKey;
          const tdTitle = document.createElement('td');
          tdTitle.textContent = sec.title;
          const tdStatus = document.createElement('td');
          const badge = document.createElement('span');
          badge.className = `cms-badge ${sec.status === 'published' ? 'cms-badge-published' : 'cms-badge-draft'}`;
          badge.textContent = sec.status;
          tdStatus.appendChild(badge);

          const tdAct = document.createElement('td');
          const editBtn = document.createElement('button');
          editBtn.type = 'button';
          editBtn.className = 'cms-btn-sm';
          editBtn.textContent = 'Edit';
          editBtn.dataset.editKey = sec.sectionKey;
          editBtn.addEventListener('click', () => openEditor(sec));
          tdAct.appendChild(editBtn);

          if (!sec.isDefault) {
            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'cms-btn-sm';
            delBtn.style.marginLeft = '6px';
            delBtn.textContent = 'Delete';
            delBtn.addEventListener('click', async () => {
              const ok = await ui.confirm({
                title: 'Delete Content Section',
                message: `Delete "${sec.sectionKey}"?`,
                confirmText: 'Delete'
              });
              if (!ok) return;
              try {
                await cmsSvc.deleteContentSection(sec.sectionKey);
                renderTable();
                await ui.showSuccess({
                  title: 'Deleted',
                  message: `Section "${sec.sectionKey}" deleted.`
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

          tr.append(tdOrder, tdPage, tdKey, tdTitle, tdStatus, tdAct);
          tbody.appendChild(tr);
        });
      }

      function openEditor(sec) {
        editingDefault = !!(sec && sec.isDefault);
        document.getElementById('cms-editor-heading').textContent = sec ? `Edit Content: ${sec.sectionKey}` : 'New Content Section';
        keyInput.value = sec ? sec.sectionKey : '';
        keyInput.readOnly = !!sec;
        pageInput.value = sec ? sec.pageKey : 'home';
        labelInput.value = sec ? sec.label : '';
        eyebrowInput.value = sec ? sec.eyebrow : '';
        titleInput.value = sec ? sec.title : '';
        bodyInput.value = sec ? sec.body : '';
        orderInput.value = sec ? String(sec.displayOrder) : '10';
        statusInput.value = sec ? sec.status : 'published';
        mediaIdInput.value = (sec && sec.heroMediaId) || '';
        fileInput.value = '';
        previewBox.style.display = 'none';
        renderMediaPreview(mediaIdInput.value);
        editorCard.style.display = 'block';
        editorCard.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }

      fileInput.addEventListener('change', async () => {
        const file = fileInput.files && fileInput.files[0];
        if (!file || !mediaDb) return;
        try {
          const saved = await mediaDb.saveMedia('cms', file);
          mediaIdInput.value = saved.mediaId;
          await renderMediaPreview(saved.mediaId);
        } catch (err) {
          await ui.showError({
            title: 'Image Upload Failed',
            message: err.message
          });
        }
      });

      document.getElementById('cms-clear-img-btn').addEventListener('click', () => {
        mediaIdInput.value = '';
        fileInput.value = '';
        renderMediaPreview('');
      });

      document.getElementById('cms-new-btn').addEventListener('click', () => openEditor(null));
      document.getElementById('cms-cancel-btn').addEventListener('click', () => {
        editorCard.style.display = 'none';
      });

      document.getElementById('cms-preview-btn').addEventListener('click', () => {
        document.getElementById('pv-status').textContent = statusInput.value.toUpperCase();
        document.getElementById('pv-eyebrow').textContent = eyebrowInput.value.trim();
        document.getElementById('pv-title').textContent = titleInput.value.trim();
        document.getElementById('pv-body').textContent = bodyInput.value.trim();
        previewBox.style.display = 'block';
      });

      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('cms-save-btn');
        btn.disabled = true;
        try {
          await cmsSvc.saveContentSection({
            sectionKey: keyInput.value,
            pageKey: pageInput.value,
            label: labelInput.value,
            eyebrow: eyebrowInput.value,
            title: titleInput.value,
            body: bodyInput.value,
            displayOrder: Number(orderInput.value),
            status: statusInput.value,
            heroMediaId: mediaIdInput.value || null
          });
          renderTable();
          editorCard.style.display = 'none';
          await ui.showSuccess({
            title: 'Saved successfully',
            message: `Content section "${keyInput.value.trim()}" saved.`
          });
        } catch (err) {
          await ui.showError({
            title: 'Save failed',
            message: err.message || 'Unable to save content section.'
          });
        } finally {
          btn.disabled = false;
        }
      });

      [searchEl, pageFilterEl, statusFilterEl].forEach(el => el.addEventListener('input', renderTable));
      renderTable();
    });
  </script>
<?= $this->endSection() ?>
