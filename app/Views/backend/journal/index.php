<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Journal Management — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .j-toolbar {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
      margin: 16px 0;
    }

    .j-toolbar input,
    .j-toolbar select {
      padding: 9px 11px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      font-size: 13.5px;
      background: #fff;
      min-width: 0;
      max-width: 100%;
      box-sizing: border-box;
    }

    .j-toolbar input {
      flex: 1 1 200px;
    }

    .j-table-wrap {
      width: 100%;
      overflow-x: auto;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 6px;
    }

    .j-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 640px;
    }

    .j-table th,
    .j-table td {
      padding: 12px 14px;
      border-bottom: 1px solid #eee8dc;
      text-align: left;
      font-size: 13.5px;
      vertical-align: middle;
    }

    .j-table th {
      font-size: 11.5px;
      text-transform: uppercase;
      letter-spacing: .08em;
      color: #6b625b;
      background: #FAF8F3;
    }

    .j-thumb {
      width: 56px;
      height: 42px;
      object-fit: cover;
      border: 1px solid #d9d0bf;
      border-radius: 3px;
      background: #FAF8F3;
      display: block;
    }

    .j-badge {
      display: inline-block;
      padding: 3px 8px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .j-badge-published {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .j-badge-draft {
      background: #FFF8E1;
      color: #9C4A24;
    }

    .j-badge-archived {
      background: #EFECE6;
      color: #6b625b;
    }

    .j-actions {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
    }

    .j-btn-sm {
      padding: 6px 10px;
      font-size: 12px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      background: #fff;
      color: #1e1e1e;
      text-decoration: none;
      cursor: pointer;
    }

    .j-btn-sm:hover {
      background: #FAF8F3;
    }

    .j-pagination {
      display: flex;
      gap: 8px;
      align-items: center;
      justify-content: flex-end;
      margin-top: 14px;
      font-size: 13px;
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
      <h3 style="margin:0;border:none;padding:0;">Journal Management (Articles &amp; Stories)</h3>
      <a href="<?= site_url('backend/journal/form') ?>" id="btn-add-article" class="btn-primary" style="padding:10px 18px;text-decoration:none;border-radius:4px;">+ Add Article</a>
    </div>

    <div class="j-toolbar">
      <input type="search" id="j-search" placeholder="Search by article title or slug...">
      <select id="j-cat-filter">
        <option value="all">All Categories</option>
        <option value="Art">Art</option>
        <option value="Wine">Wine</option>
        <option value="Public Policy">Public Policy</option>
        <option value="Way of Life">Way of Life</option>
        <option value="Health">Health</option>
      </select>
      <select id="j-status-filter">
        <option value="all">All Statuses</option>
        <option value="published">Published</option>
        <option value="draft">Draft</option>
        <option value="archived">Archived</option>
      </select>
    </div>

    <div class="j-table-wrap">
      <table class="j-table">
        <thead>
          <tr>
            <th>Cover</th>
            <th>Title &amp; Slug</th>
            <th>Category</th>
            <th>Status</th>
            <th>Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="j-tbody"></tbody>
      </table>
    </div>
    <div class="j-pagination" id="j-pagination"></div>
  </div>

  <script>
    (function() {
      const svc = window.THE_SPACE_JOURNAL_SERVICE;
      const esc = window.escapeHtml || (s => String(s ?? ''));
      const PAGE_SIZE = 8;
      let currentPage = 1;

      function renderTable() {
        const q = (document.getElementById('j-search').value || '').trim().toLowerCase();
        const cat = document.getElementById('j-cat-filter').value;
        const st = document.getElementById('j-status-filter').value;

        const all = svc.getArticles();
        const filtered = all.filter(a => {
          if (cat !== 'all' && a.category !== cat) return false;
          if (st !== 'all' && a.status !== st) return false;
          if (q && !a.titleEn.toLowerCase().includes(q) && !a.titleTh.toLowerCase().includes(q) && !a.slug.toLowerCase().includes(q)) return false;
          return true;
        });

        const totalPages = Math.max(1, Math.ceil(filtered.length / PAGE_SIZE));
        if (currentPage > totalPages) currentPage = totalPages;
        const start = (currentPage - 1) * PAGE_SIZE;
        const slice = filtered.slice(start, start + PAGE_SIZE);

        const tbody = document.getElementById('j-tbody');
        if (!slice.length) {
          tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:#6b625b;padding:24px;">No journal articles match the current filter.</td></tr>';
        } else {
          tbody.innerHTML = slice.map(a => {
            const fallbackImg = (typeof I !== 'undefined' && a.coverKey && I[a.coverKey]) ? I[a.coverKey] : window.MISSING_MEDIA_SVG;
            const imgTag = a.coverMediaId ?
              `<img class="j-thumb" src="${fallbackImg}" data-art-media="${esc(a.coverMediaId)}" alt="${esc(a.coverAlt || a.titleEn)}">` :
              `<img class="j-thumb" src="${fallbackImg}" alt="${esc(a.coverAlt || a.titleEn)}">`;
            const badgeCls = a.status === 'published' ? 'j-badge-published' : (a.status === 'archived' ? 'j-badge-archived' : 'j-badge-draft');
            const viewBtn = a.status === 'published' ?
              `<a class="j-btn-sm" href="${galleryDetailUrl('journal-detail', a.slug)}" target="_blank" rel="noopener noreferrer">View Public ↗</a>` :
              '';
            const archiveBtn = a.status !== 'archived' ?
              `<button type="button" class="j-btn-sm js-archive-article" data-id="${esc(a.id)}" style="color:#8E2B26;">Archive</button>` :
              '';
            return `
          <tr data-article-id="${esc(a.id)}">
            <td>${imgTag}</td>
            <td>
              <div style="font-weight:600;">${esc(a.titleEn)}${a.featured ? ' <span class="j-badge" style="background:#FAF8F3;border:1px solid #cfc5b3;color:#4A2E22;">Featured</span>' : ''}</div>
              <div style="font-size:12px;color:#6b625b;"><code>${esc(a.slug)}</code></div>
            </td>
            <td>${esc(a.category)}</td>
            <td><span class="j-badge ${badgeCls}">${esc(a.status)}</span></td>
            <td>${a.displayOrder}</td>
            <td>
              <div class="j-actions">
                <a class="j-btn-sm" href="<?= site_url('backend/journal/form') ?>?id=${encodeURIComponent(a.id)}">Edit</a>
                <a class="j-btn-sm" href="<?= site_url('backend/journal/form') ?>?id=${encodeURIComponent(a.id)}&amp;preview=1">Preview</a>
                ${viewBtn}
                ${archiveBtn}
              </div>
            </td>
          </tr>
        `;
          }).join('');
        }

        if (typeof window.hydrateCatalogMediaImages === 'function') {
          window.hydrateCatalogMediaImages(tbody);
        }

        tbody.querySelectorAll('.js-archive-article').forEach(btn => {
          btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-id');
            const art = svc.getArticleById(id);
            if (!art) return;
            const ok = window.THE_SPACE_ADMIN_UI ?
              await window.THE_SPACE_ADMIN_UI.confirm({
                title: 'Archive Article?',
                message: `Archive "${art.titleEn}"? It will be hidden from the public Journal while preserving its media references.`,
                confirmLabel: 'Archive',
                cancelLabel: 'Cancel',
                danger: true
              }) :
              true;
            if (!ok) return;
            const res = svc.archiveArticle(id);
            if (!res.ok) {
              if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
                title: 'Archive failed',
                message: res.error
              });
              return;
            }
            renderTable();
            if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showSuccess({
              title: 'Archived',
              message: `"${art.titleEn}" has been archived.`
            });
          });
        });

        const pag = document.getElementById('j-pagination');
        pag.innerHTML = totalPages > 1 ?
          `<button type="button" class="j-btn-sm" id="j-prev" ${currentPage <= 1 ? 'disabled' : ''}>← Prev</button>
         <span>Page ${currentPage} of ${totalPages} (${filtered.length} articles)</span>
         <button type="button" class="j-btn-sm" id="j-next" ${currentPage >= totalPages ? 'disabled' : ''}>Next →</button>` :
          `<span>${filtered.length} article(s)</span>`;
        document.getElementById('j-prev')?.addEventListener('click', () => {
          currentPage--;
          renderTable();
        });
        document.getElementById('j-next')?.addEventListener('click', () => {
          currentPage++;
          renderTable();
        });
      }

      document.getElementById('j-search').addEventListener('input', () => {
        currentPage = 1;
        renderTable();
      });
      document.getElementById('j-cat-filter').addEventListener('change', () => {
        currentPage = 1;
        renderTable();
      });
      document.getElementById('j-status-filter').addEventListener('change', () => {
        currentPage = 1;
        renderTable();
      });
      window.addEventListener('storage', (e) => {
        if (e.key === svc.STORAGE_KEY) renderTable();
      });
      renderTable();
    })();
  </script>
<?= $this->endSection() ?>
