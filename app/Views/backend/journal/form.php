<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Article Editor — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .jf-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin: 16px 0 20px;
      border-bottom: 1px solid #d9d0bf;
      padding-bottom: 10px;
    }

    .jf-tab-btn {
      padding: 8px 14px;
      border: 1px solid #cfc5b3;
      background: #fff;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      color: #4A2E22;
    }

    .jf-tab-btn.active {
      background: #1e1e1e;
      color: #fff;
      border-color: #1e1e1e;
    }

    .jf-panel {
      display: none;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      padding: 22px;
      min-width: 0;
      max-width: 100%;
      box-sizing: border-box;
    }

    .jf-panel.active {
      display: block;
    }

    .jf-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .jf-field {
      margin-bottom: 14px;
      min-width: 0;
    }

    .jf-field label {
      display: block;
      font-size: 12px;
      font-weight: 600;
      margin-bottom: 5px;
      color: #4A2E22;
    }

    .jf-field input[type="text"],
    .jf-field input[type="url"],
    .jf-field input[type="date"],
    .jf-field input[type="number"],
    .jf-field select,
    .jf-field textarea {
      width: 100%;
      box-sizing: border-box;
      padding: 9px 10px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      font-size: 13.5px;
      font-family: inherit;
      background: #fff;
    }

    .jf-cover-preview {
      width: 100%;
      max-width: 340px;
      aspect-ratio: 16/10;
      object-fit: cover;
      border: 1px solid #d9d0bf;
      border-radius: 4px;
      background: #FAF8F3;
      display: block;
    }

    .jf-media-list {
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px;
      margin-top: 14px;
    }

    .jf-media-card {
      display: grid;
      grid-template-columns: 120px 1fr;
      gap: 14px;
      padding: 12px;
      border: 1px solid #ddd5c6;
      border-radius: 4px;
      background: #FAF8F3;
      align-items: start;
    }

    .jf-media-card img {
      width: 120px;
      height: 90px;
      object-fit: cover;
      border: 1px solid #cfc5b3;
      border-radius: 3px;
      background: #fff;
    }

    .jf-btn-sm {
      padding: 6px 10px;
      font-size: 12px;
      border: 1px solid #cfc5b3;
      border-radius: 4px;
      background: #fff;
      color: #1e1e1e;
      cursor: pointer;
    }

    .jf-preview-modal {
      position: fixed;
      inset: 0;
      background: rgba(20, 16, 12, .7);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 2000;
    }

    .jf-preview-modal.on {
      display: flex;
    }

    .jf-preview-box {
      background: #FAF8F3;
      color: #1e1e1e;
      width: 100%;
      max-width: 820px;
      max-height: 90vh;
      overflow-y: auto;
      border-radius: 6px;
      padding: 24px;
      box-sizing: border-box;
      position: relative;
    }

    @media (max-width:720px) {
      .jf-grid-2 {
        grid-template-columns: 1fr;
      }

      .jf-media-card {
        grid-template-columns: 1fr;
      }

      .jf-panel {
        padding: 14px;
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

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:12px;flex-wrap:wrap;gap:12px;">
      <div>
        <a href="<?= site_url('backend/journal') ?>" style="font-size:12.5px;color:#9C4A24;text-decoration:underline;">← Back to Journal Management</a>
        <h3 id="jf-heading" style="margin:6px 0 0;border:none;padding:0;">Add New Journal Article</h3>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
        <span id="jf-unsaved-badge" style="display:none;padding:4px 8px;border-radius:4px;background:#FFF8E1;color:#9C4A24;font-size:11.5px;font-weight:600;">Unsaved Changes</span>
        <button type="button" id="preview-article-btn" class="jf-btn-sm" style="padding:10px 14px;">Preview Article</button>
        <button type="button" id="cancel-article-btn" class="jf-btn-sm" style="padding:10px 14px;">Cancel</button>
        <button type="button" id="save-article-btn" class="btn-primary" style="padding:10px 20px;cursor:pointer;">Save Article</button>
      </div>
    </div>

    <div id="jf-feedback" style="display:none;padding:12px 14px;border-radius:4px;font-size:13px;margin-bottom:14px;" role="status" aria-live="polite"></div>

    <div class="jf-tabs" role="tablist">
      <button type="button" class="jf-tab-btn active" data-tab="1">1. Basic Information</button>
      <button type="button" class="jf-tab-btn" data-tab="2">2. Content</button>
      <button type="button" class="jf-tab-btn" data-tab="3">3. Images</button>
      <button type="button" class="jf-tab-btn" data-tab="4">4. Videos &amp; Social Sharing</button>
      <button type="button" class="jf-tab-btn" data-tab="5">5. Publishing &amp; SEO</button>
    </div>

    <!-- Tab 1: Basic Information -->
    <div class="jf-panel active" id="jf-tab-1">
      <div class="jf-grid-2">
        <div class="jf-field">
          <label for="j-title-en">Article Title (EN) *</label>
          <input type="text" id="j-title-en" placeholder="e.g. Opening Sansai Art Space">
        </div>
        <div class="jf-field">
          <label for="j-title-th">Article Title (TH)</label>
          <input type="text" id="j-title-th" placeholder="ชื่อบทความภาษาไทย (ถ้ามี)">
        </div>
        <div class="jf-field">
          <label for="j-slug">Unique URL Slug *</label>
          <input type="text" id="j-slug" placeholder="e.g. opening-sansai-art-space">
          <small style="color:#6b625b;font-size:11.5px;">Used in <code>journal-detail?article=&lt;slug&gt;</code>. Never changes automatically on title edit.</small>
        </div>
        <div class="jf-field">
          <label for="j-category">Category *</label>
          <select id="j-category">
            <option value="Art">Art</option>
            <option value="Wine">Wine</option>
            <option value="Public Policy">Public Policy</option>
            <option value="Way of Life">Way of Life</option>
            <option value="Health">Health</option>
          </select>
        </div>
        <div class="jf-field">
          <label for="j-author">Author</label>
          <input type="text" id="j-author" placeholder="e.g. Curatorial Team">
        </div>
        <div class="jf-field">
          <label for="j-date">Publication Date</label>
          <input type="date" id="j-date">
        </div>
        <div class="jf-field">
          <label for="j-artist-id">Related Artist (Optional)</label>
          <select id="j-artist-id">
            <option value="">— None —</option>
          </select>
        </div>
        <div class="jf-field">
          <label for="j-exhibition-id">Related Exhibition (Optional)</label>
          <select id="j-exhibition-id">
            <option value="">— None —</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Tab 2: Content -->
    <div class="jf-panel" id="jf-tab-2">
      <div class="jf-grid-2">
        <div class="jf-field">
          <label for="j-summary-en">Summary (EN)</label>
          <textarea id="j-summary-en" rows="3" placeholder="Short editorial summary in English"></textarea>
        </div>
        <div class="jf-field">
          <label for="j-summary-th">Summary (TH)</label>
          <textarea id="j-summary-th" rows="3" placeholder="สรุปย่อภาษาไทย (ถ้ามี)"></textarea>
        </div>
      </div>
      <div class="jf-field">
        <label for="j-body-en">Article Body (EN) — Separate paragraphs with a blank line</label>
        <textarea id="j-body-en" rows="8" placeholder="Write plain text paragraphs..."></textarea>
      </div>
      <div class="jf-field">
        <label for="j-body-th">Article Body (TH) — เนื้อหาภาษาไทย (ถ้ามี)</label>
        <textarea id="j-body-th" rows="6" placeholder="เนื้อหาบทความภาษาไทย..."></textarea>
      </div>
    </div>

    <!-- Tab 3: Images -->
    <div class="jf-panel" id="jf-tab-3">
      <h4 style="margin-top:0;">Cover Image</h4>
      <div class="jf-grid-2" style="align-items:start;">
        <div>
          <img id="j-cover-preview" class="jf-cover-preview" src="" alt="Cover Preview" style="display:none;">
          <div id="j-cover-empty" style="padding:18px;border:1px dashed #cfc5b3;border-radius:4px;background:#FAF8F3;color:#6b625b;font-size:13px;max-width:340px;">No cover image selected</div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;">
            <input type="file" id="j-cover-file" accept="image/jpeg,image/png,image/webp" style="max-width:100%;">
            <button type="button" id="j-remove-cover-btn" class="jf-btn-sm" style="color:#8E2B26;">Remove Uploaded Cover</button>
          </div>
        </div>
        <div>
          <div class="jf-field">
            <label for="j-cover-alt">Cover Alt Text</label>
            <input type="text" id="j-cover-alt" placeholder="Describe the cover image">
          </div>
          <div class="jf-field">
            <label for="j-image-credit">Image Credit</label>
            <input type="text" id="j-image-credit" placeholder="Photographer or archive credit">
          </div>
        </div>
      </div>

      <hr style="border:0;border-top:1px solid #e2ddd2;margin:22px 0;">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <h4 style="margin:0;">Additional Article Images</h4>
        <input type="file" id="j-extra-files" accept="image/jpeg,image/png,image/webp" multiple style="max-width:100%;">
      </div>
      <input type="file" id="j-extra-replace-input" accept="image/jpeg,image/png,image/webp" style="display:none;">
      <div class="jf-media-list" id="j-extra-list"></div>
    </div>

    <!-- Tab 4: Videos & Social Sharing -->
    <div class="jf-panel" id="jf-tab-4">
      <h4 style="margin-top:0;">Video Links (YouTube, YouTube Shorts, TikTok, Vimeo)</h4>
      <div class="jf-grid-2">
        <div class="jf-field">
          <label for="j-vid-url">Video URL (HTTPS)</label>
          <input type="url" id="j-vid-url" placeholder="https://www.youtube.com/watch?v=... or https://www.tiktok.com/@user/video/1234567890123456789">
        </div>
        <div class="jf-field">
          <label for="j-vid-title">Video Title</label>
          <input type="text" id="j-vid-title" placeholder="e.g. Exhibition Walkthrough">
        </div>
      </div>
      <div class="jf-field">
        <label for="j-vid-desc">Video Description (Optional)</label>
        <input type="text" id="j-vid-desc" placeholder="Brief note about this video">
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
        <button type="button" id="j-add-video-btn" class="jf-btn-sm" style="background:#1e1e1e;color:#fff;">+ Add Video Link</button>
        <button type="button" id="j-preview-video-btn" class="jf-btn-sm">Preview Embed</button>
      </div>
      <div id="j-vid-preview-slot" style="margin-bottom:16px;"></div>
      <div id="j-video-list" style="margin-bottom:24px;"></div>

      <hr style="border:0;border-top:1px solid #e2ddd2;margin:22px 0;">
      <h4>Social Sharing &amp; Caption</h4>
      <div class="jf-field">
        <label for="j-social-caption">Social Caption (for Facebook / Instagram)</label>
        <textarea id="j-social-caption" rows="3" placeholder="Caption to copy for manual social posting..."></textarea>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" id="j-copy-link-btn" class="jf-btn-sm">Copy Article Link</button>
        <button type="button" id="j-copy-caption-btn" class="jf-btn-sm">Copy Social Caption</button>
      </div>
      <div id="j-share-admin-note" style="font-size:12px;color:#6b625b;margin-top:8px;"></div>
    </div>

    <!-- Tab 5: Publishing & SEO -->
    <div class="jf-panel" id="jf-tab-5">
      <div class="jf-grid-2">
        <div class="jf-field">
          <label for="j-status">Publication Status</label>
          <select id="j-status">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <div class="jf-field">
          <label for="j-display-order">Display Order</label>
          <input type="number" id="j-display-order" min="1" value="1">
        </div>
        <div class="jf-field" style="grid-column:1 / -1;">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" id="j-featured"> <span>Featured Article (prioritized in Homepage Recent Writing)</span>
          </label>
        </div>
        <div class="jf-field">
          <label for="j-seo-title">SEO Title</label>
          <input type="text" id="j-seo-title" placeholder="Optional override for browser title">
        </div>
        <div class="jf-field">
          <label for="j-og-title">Open Graph Title (og:title)</label>
          <input type="text" id="j-og-title" placeholder="Optional Open Graph title">
        </div>
        <div class="jf-field">
          <label for="j-meta-desc">Meta Description</label>
          <textarea id="j-meta-desc" rows="2"></textarea>
        </div>
        <div class="jf-field">
          <label for="j-og-desc">Open Graph Description (og:description)</label>
          <textarea id="j-og-desc" rows="2"></textarea>
        </div>
      </div>
    </div>
  </div>

  <!-- Draft Preview Modal -->
  <div class="jf-preview-modal" id="draft-preview-modal" role="dialog" aria-modal="true" aria-labelledby="dp-title">
    <div class="jf-preview-box">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
        <span id="dp-badge" style="padding:4px 10px;border-radius:4px;background:#FFF8E1;color:#9C4A24;font-size:12px;font-weight:600;">Preview — Not Published</span>
        <button type="button" id="dp-close-btn" class="jf-btn-sm">Close Preview ×</button>
      </div>
      <div id="dp-content"></div>
    </div>
  </div>

  <script>
    (function() {
      const svc = window.THE_SPACE_JOURNAL_SERVICE;
      const mediaDb = window.THE_SPACE_MEDIA_DB;
      const videoSvc = window.THE_SPACE_VIDEO_SERVICE;
      const galleryUtils = window.THE_SPACE_GALLERY_UTILS;
      const esc = window.escapeHtml || (s => String(s ?? ''));

      const params = new URLSearchParams(window.location.search);
      const editId = params.get('id') || '';
      const openPreviewOnLoad = params.get('preview') === '1';
      const existing = editId ? svc.getArticleById(editId) : null;
      let isNew = !existing;
      let articleId = existing ? existing.id : `j-${Date.now()}`;
      let coverMediaId = existing ? existing.coverMediaId : null;
      let coverKey = existing ? existing.coverKey : '';
      let additionalImages = existing ? JSON.parse(JSON.stringify(existing.additionalImages || [])) : [];
      let videoLinks = existing ? JSON.parse(JSON.stringify(existing.videoLinks || [])) : [];
      const tempUploadedMediaIds = new Set();
      let isSaving = false;
      let replaceTargetIdx = -1;
      let slugEditedManually = Boolean(existing);

      // Populate Artist & Exhibition selectors from Shared Catalogue
      if (window.THE_SPACE_CATALOG_SERVICE) {
        const cat = window.THE_SPACE_CATALOG_SERVICE.getCatalog();
        const artistSel = document.getElementById('j-artist-id');
        (cat.artists || []).forEach(a => {
          const opt = document.createElement('option');
          opt.value = a.id;
          opt.textContent = a.name;
          artistSel.appendChild(opt);
        });
        const exhSel = document.getElementById('j-exhibition-id');
        (cat.exhibitions || []).forEach(ex => {
          const opt = document.createElement('option');
          opt.value = ex.id;
          opt.textContent = ex.title || ex.t || ex.id;
          exhSel.appendChild(opt);
        });
      }

      // Tab switching
      document.querySelectorAll('.jf-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          const tab = btn.getAttribute('data-tab');
          document.querySelectorAll('.jf-tab-btn').forEach(b => b.classList.toggle('active', b === btn));
          document.querySelectorAll('.jf-panel').forEach(p => p.classList.toggle('active', p.id === `jf-tab-${tab}`));
        });
      });

      function showFeedback(ok, text) {
        const el = document.getElementById('jf-feedback');
        el.style.display = 'block';
        el.style.background = ok ? '#E8F5E9' : '#FFEBEE';
        el.style.color = ok ? '#2E7D32' : '#C62828';
        el.style.border = ok ? '1px solid #A5D6A7' : '1px solid #EF9A9A';
        el.textContent = text;
      }

      function markDirty(dirty) {
        document.getElementById('jf-unsaved-badge').style.display = dirty ? 'inline-block' : 'none';
      }

      async function renderCoverPreview() {
        const imgEl = document.getElementById('j-cover-preview');
        const emptyEl = document.getElementById('j-cover-empty');
        if (coverMediaId && mediaDb) {
          try {
            const res = await mediaDb.getMediaBlobUrl(coverMediaId);
            if (res && res.url) {
              imgEl.src = res.url;
              imgEl.style.display = 'block';
              if (emptyEl) emptyEl.style.display = 'none';
              return;
            }
          } catch (e) {}
          imgEl.src = window.MISSING_MEDIA_SVG;
          imgEl.style.display = 'block';
          if (emptyEl) emptyEl.style.display = 'none';
          return;
        }
        if (coverKey && typeof I !== 'undefined' && I[coverKey]) {
          imgEl.src = I[coverKey];
          imgEl.style.display = 'block';
          if (emptyEl) emptyEl.style.display = 'none';
        } else {
          imgEl.removeAttribute('src');
          imgEl.style.display = 'none';
          if (emptyEl) emptyEl.style.display = 'block';
        }
      }

      async function renderExtraImages() {
        const listEl = document.getElementById('j-extra-list');
        if (!additionalImages.length) {
          listEl.innerHTML = '<p style="font-size:13px;color:#6b625b;">No additional images added yet.</p>';
          return;
        }
        listEl.innerHTML = additionalImages.map((img, idx) => `
      <div class="jf-media-card" data-idx="${idx}">
        <img src="${window.MISSING_MEDIA_SVG}" data-art-media="${esc(img.mediaId)}" alt="${esc(img.altText || 'Article image')}">
        <div>
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
            <strong>Image #${idx + 1} (Order: ${img.displayOrder})</strong>
            <label style="font-size:12px;display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="checkbox" class="js-img-pub" data-idx="${idx}" ${img.published !== false ? 'checked' : ''}> Published
            </label>
          </div>
          <div class="jf-grid-2" style="gap:8px;margin-bottom:8px;">
            <input type="text" class="js-img-cap-en" data-idx="${idx}" value="${esc(img.captionEn || '')}" placeholder="Caption EN" style="padding:7px;border:1px solid #cfc5b3;border-radius:4px;">
            <input type="text" class="js-img-cap-th" data-idx="${idx}" value="${esc(img.captionTh || '')}" placeholder="Caption TH" style="padding:7px;border:1px solid #cfc5b3;border-radius:4px;">
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <button type="button" class="jf-btn-sm js-img-up" data-idx="${idx}" ${idx === 0 ? 'disabled' : ''}>↑ Up</button>
            <button type="button" class="jf-btn-sm js-img-down" data-idx="${idx}" ${idx === additionalImages.length - 1 ? 'disabled' : ''}>↓ Down</button>
            <button type="button" class="jf-btn-sm js-img-replace" data-idx="${idx}">Replace</button>
            <button type="button" class="jf-btn-sm js-img-remove" data-idx="${idx}" style="color:#8E2B26;">Remove</button>
          </div>
        </div>
      </div>
    `).join('');

        if (typeof window.hydrateCatalogMediaImages === 'function') {
          await window.hydrateCatalogMediaImages(listEl);
        }

        listEl.querySelectorAll('.js-img-pub').forEach(cb => cb.addEventListener('change', e => {
          additionalImages[Number(e.target.dataset.idx)].published = e.target.checked;
          markDirty(true);
        }));
        listEl.querySelectorAll('.js-img-cap-en').forEach(inp => inp.addEventListener('input', e => {
          additionalImages[Number(e.target.dataset.idx)].captionEn = e.target.value;
          markDirty(true);
        }));
        listEl.querySelectorAll('.js-img-cap-th').forEach(inp => inp.addEventListener('input', e => {
          additionalImages[Number(e.target.dataset.idx)].captionTh = e.target.value;
          markDirty(true);
        }));
        listEl.querySelectorAll('.js-img-up').forEach(btn => btn.addEventListener('click', () => {
          const i = Number(btn.dataset.idx);
          const item = additionalImages[i];
          if (!item) return;
          if (galleryUtils && galleryUtils.moveGalleryItem) {
            additionalImages = galleryUtils.moveGalleryItem(additionalImages, item.imageId, -1);
          } else if (i > 0) {
            [additionalImages[i - 1], additionalImages[i]] = [additionalImages[i], additionalImages[i - 1]];
          }
          markDirty(true);
          renderExtraImages();
        }));
        listEl.querySelectorAll('.js-img-down').forEach(btn => btn.addEventListener('click', () => {
          const i = Number(btn.dataset.idx);
          const item = additionalImages[i];
          if (!item) return;
          if (galleryUtils && galleryUtils.moveGalleryItem) {
            additionalImages = galleryUtils.moveGalleryItem(additionalImages, item.imageId, 1);
          } else if (i < additionalImages.length - 1) {
            [additionalImages[i], additionalImages[i + 1]] = [additionalImages[i + 1], additionalImages[i]];
          }
          markDirty(true);
          renderExtraImages();
        }));
        listEl.querySelectorAll('.js-img-replace').forEach(btn => btn.addEventListener('click', () => {
          replaceTargetIdx = Number(btn.dataset.idx);
          document.getElementById('j-extra-replace-input').click();
        }));
        listEl.querySelectorAll('.js-img-remove').forEach(btn => btn.addEventListener('click', async () => {
          const i = Number(btn.dataset.idx);
          const removed = additionalImages.splice(i, 1)[0];
          additionalImages = additionalImages.map((x, idx) => ({
            ...x,
            displayOrder: idx + 1
          }));
          if (removed && removed.mediaId && tempUploadedMediaIds.has(removed.mediaId) && mediaDb) {
            await mediaDb.deleteMedia(removed.mediaId).catch(() => {});
          }
          markDirty(true);
          renderExtraImages();
        }));
      }

      function renderVideos() {
        const vList = document.getElementById('j-video-list');
        if (!videoLinks.length) {
          vList.innerHTML = '<p style="font-size:13px;color:#6b625b;">No videos added yet.</p>';
          return;
        }
        vList.innerHTML = videoLinks.map((v, idx) => `
      <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;padding:10px 12px;border:1px solid #ddd5c6;border-radius:4px;margin-bottom:8px;background:#FAF8F3;flex-wrap:wrap;">
        <div>
          <strong>${esc(v.title)}</strong> <span style="font-size:11px;text-transform:uppercase;color:#9C4A24;">[${esc(v.provider)}]</span>
          <div style="font-size:12px;color:#6b625b;"><code>${esc(v.url)}</code></div>
        </div>
        <div style="display:flex;gap:6px;align-items:center;">
          <label style="font-size:12px;"><input type="checkbox" class="js-vid-pub" data-idx="${idx}" ${v.published !== false ? 'checked' : ''}> Published</label>
          <button type="button" class="jf-btn-sm js-vid-remove" data-idx="${idx}" style="color:#8E2B26;">Remove</button>
        </div>
      </div>
    `).join('');
        vList.querySelectorAll('.js-vid-pub').forEach(cb => cb.addEventListener('change', e => {
          videoLinks[Number(e.target.dataset.idx)].published = e.target.checked;
          markDirty(true);
        }));
        vList.querySelectorAll('.js-vid-remove').forEach(btn => btn.addEventListener('click', () => {
          videoLinks.splice(Number(btn.dataset.idx), 1);
          markDirty(true);
          renderVideos();
        }));
      }

      function loadForm() {
        if (existing) {
          document.getElementById('jf-heading').textContent = `Edit Article — ${existing.titleEn}`;
          document.title = `Edit ${existing.titleEn} — The Space Admin`;
        }
        document.getElementById('j-title-en').value = existing ? existing.titleEn : '';
        document.getElementById('j-title-th').value = existing ? existing.titleTh : '';
        document.getElementById('j-slug').value = existing ? existing.slug : '';
        document.getElementById('j-category').value = existing ? existing.category : 'Art';
        document.getElementById('j-author').value = existing ? existing.author : '';
        document.getElementById('j-date').value = existing ? existing.publishedAt : '';
        document.getElementById('j-artist-id').value = existing ? existing.artistId : '';
        document.getElementById('j-exhibition-id').value = existing ? existing.exhibitionId : '';
        document.getElementById('j-summary-en').value = existing ? existing.summaryEn : '';
        document.getElementById('j-summary-th').value = existing ? existing.summaryTh : '';
        document.getElementById('j-body-en').value = existing ? existing.bodyEn : '';
        document.getElementById('j-body-th').value = existing ? existing.bodyTh : '';
        document.getElementById('j-cover-alt').value = existing ? existing.coverAlt : '';
        document.getElementById('j-image-credit').value = existing ? existing.imageCredit : '';
        document.getElementById('j-social-caption').value = existing ? existing.socialCaption : '';
        document.getElementById('j-status').value = existing ? existing.status : 'draft';
        document.getElementById('j-display-order').value = existing ? existing.displayOrder : (svc.getArticles().length + 1);
        document.getElementById('j-featured').checked = existing ? existing.featured : false;
        document.getElementById('j-seo-title').value = existing ? existing.seoTitle : '';
        document.getElementById('j-meta-desc').value = existing ? existing.metaDescription : '';
        document.getElementById('j-og-title').value = existing ? existing.ogTitle : '';
        document.getElementById('j-og-desc').value = existing ? existing.ogDescription : '';
        renderCoverPreview();
        renderExtraImages();
        renderVideos();
        markDirty(false);
      }

      function collectDraftObject() {
        return {
          id: articleId,
          titleEn: document.getElementById('j-title-en').value.trim(),
          titleTh: document.getElementById('j-title-th').value.trim(),
          slug: document.getElementById('j-slug').value.trim(),
          category: document.getElementById('j-category').value,
          author: document.getElementById('j-author').value.trim(),
          publishedAt: document.getElementById('j-date').value.trim(),
          artistId: document.getElementById('j-artist-id').value,
          exhibitionId: document.getElementById('j-exhibition-id').value,
          summaryEn: document.getElementById('j-summary-en').value.trim(),
          summaryTh: document.getElementById('j-summary-th').value.trim(),
          bodyEn: document.getElementById('j-body-en').value.trim(),
          bodyTh: document.getElementById('j-body-th').value.trim(),
          coverMediaId,
          coverKey,
          coverAlt: document.getElementById('j-cover-alt').value.trim(),
          imageCredit: document.getElementById('j-image-credit').value.trim(),
          additionalImages,
          videoLinks,
          socialCaption: document.getElementById('j-social-caption').value.trim(),
          status: document.getElementById('j-status').value,
          displayOrder: Number(document.getElementById('j-display-order').value) || 1,
          featured: document.getElementById('j-featured').checked,
          seoTitle: document.getElementById('j-seo-title').value.trim(),
          metaDescription: document.getElementById('j-meta-desc').value.trim(),
          ogTitle: document.getElementById('j-og-title').value.trim(),
          ogDescription: document.getElementById('j-og-desc').value.trim(),
          ogImageMediaId: coverMediaId
        };
      }

      document.getElementById('j-title-en').addEventListener('input', (e) => {
        if (isNew && !slugEditedManually) {
          document.getElementById('j-slug').value = svc.slugifyTitle(e.target.value);
        }
        markDirty(true);
      });
      document.getElementById('j-slug').addEventListener('input', () => {
        slugEditedManually = true;
        markDirty(true);
      });
      document.querySelectorAll('.jf-panel input, .jf-panel select, .jf-panel textarea').forEach(el => {
        el.addEventListener('change', () => markDirty(true));
      });

      // Native Cover upload
      document.getElementById('j-cover-file').addEventListener('change', async (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file || !mediaDb) return;
        try {
          const rec = await mediaDb.saveMedia(articleId, file);
          if (coverMediaId && tempUploadedMediaIds.has(coverMediaId)) {
            await mediaDb.deleteMedia(coverMediaId).catch(() => {});
          }
          coverMediaId = rec.mediaId;
          tempUploadedMediaIds.add(rec.mediaId);
          await renderCoverPreview();
          markDirty(true);
        } catch (err) {
          showFeedback(false, err.message || 'Cover upload failed.');
        }
      });

      document.getElementById('j-remove-cover-btn').addEventListener('click', async () => {
        if (coverMediaId && tempUploadedMediaIds.has(coverMediaId) && mediaDb) {
          await mediaDb.deleteMedia(coverMediaId).catch(() => {});
        }
        coverMediaId = null;
        await renderCoverPreview();
        markDirty(true);
      });

      // Additional Images upload
      document.getElementById('j-extra-files').addEventListener('change', async (e) => {
        const files = [...(e.target.files || [])];
        if (!files.length || !mediaDb) return;
        for (const f of files) {
          try {
            const rec = await mediaDb.saveMedia(articleId, f);
            tempUploadedMediaIds.add(rec.mediaId);
            additionalImages.push({
              imageId: `jimg-${Date.now()}-${Math.random().toString(36).slice(2, 6)}`,
              mediaId: rec.mediaId,
              captionEn: '',
              captionTh: '',
              altText: '',
              credit: '',
              displayOrder: additionalImages.length + 1,
              published: true
            });
          } catch (err) {
            showFeedback(false, err.message || 'Image upload failed.');
          }
        }
        e.target.value = '';
        markDirty(true);
        renderExtraImages();
      });

      document.getElementById('j-extra-replace-input').addEventListener('change', async (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file || replaceTargetIdx < 0 || !mediaDb) return;
        try {
          const rec = await mediaDb.saveMedia(articleId, file);
          tempUploadedMediaIds.add(rec.mediaId);
          const oldId = additionalImages[replaceTargetIdx].mediaId;
          additionalImages[replaceTargetIdx].mediaId = rec.mediaId;
          if (oldId && tempUploadedMediaIds.has(oldId)) {
            await mediaDb.deleteMedia(oldId).catch(() => {});
          }
          markDirty(true);
          await renderExtraImages();
        } catch (err) {
          showFeedback(false, err.message || 'Replace failed.');
        } finally {
          replaceTargetIdx = -1;
          e.target.value = '';
        }
      });

      // Add & Preview Video
      document.getElementById('j-add-video-btn').addEventListener('click', () => {
        const rawUrl = document.getElementById('j-vid-url').value.trim();
        const parsed = videoSvc.parseVideoUrl(rawUrl);
        if (!parsed.valid) {
          showFeedback(false, parsed.error);
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
            title: 'Invalid Video URL',
            message: parsed.error
          });
          return;
        }
        videoLinks.push({
          videoId: `jvid-${Date.now()}`,
          title: document.getElementById('j-vid-title').value.trim() || 'Article Video',
          url: rawUrl,
          provider: parsed.provider,
          isVertical: Boolean(parsed.isVertical),
          externalVideoId: parsed.externalVideoId,
          embedUrl: parsed.embedUrl,
          watchUrl: parsed.watchUrl,
          description: document.getElementById('j-vid-desc').value.trim(),
          displayOrder: videoLinks.length + 1,
          published: true
        });
        document.getElementById('j-vid-url').value = '';
        document.getElementById('j-vid-title').value = '';
        document.getElementById('j-vid-desc').value = '';
        document.getElementById('j-vid-preview-slot').innerHTML = '';
        markDirty(true);
        renderVideos();
        showFeedback(true, 'Video link added to article.');
      });

      document.getElementById('j-preview-video-btn').addEventListener('click', () => {
        const rawUrl = document.getElementById('j-vid-url').value.trim();
        const parsed = videoSvc.parseVideoUrl(rawUrl);
        const slot = document.getElementById('j-vid-preview-slot');
        if (!parsed.valid) {
          showFeedback(false, parsed.error);
          slot.innerHTML = '';
          return;
        }
        const cls = parsed.isVertical ? 'width:260px;aspect-ratio:9/16;' : 'width:100%;max-width:480px;aspect-ratio:16/9;';
        slot.innerHTML = `<div style="${cls}background:#1e1e1e;"><iframe src="${esc(parsed.embedUrl)}" style="width:100%;height:100%;border:0;" allowfullscreen></iframe></div>`;
      });

      // Copy Link & Caption (guard Draft status)
      async function copyAdminText(text, successMsg) {
        try {
          await navigator.clipboard.writeText(text);
          document.getElementById('j-share-admin-note').textContent = successMsg;
        } catch (e) {
          document.getElementById('j-share-admin-note').textContent = text;
        }
      }
      document.getElementById('j-copy-link-btn').addEventListener('click', () => {
        const d = collectDraftObject();
        if (d.status !== 'published') {
          document.getElementById('j-share-admin-note').textContent = 'Article is currently Draft/Archived — publish it before sharing a public URL.';
          return;
        }
        copyAdminText(svc.getPublicShareUrl(d.slug).demoUrl, 'Article link copied.');
      });
      document.getElementById('j-copy-caption-btn').addEventListener('click', () => {
        const d = collectDraftObject();
        const cap = d.socialCaption || `${d.titleEn}\n${d.summaryEn}`;
        copyAdminText(d.status === 'published' ? `${cap}\n\n${svc.getPublicShareUrl(d.slug).demoUrl}` : cap, 'Social caption copied.');
      });

      // Draft Preview Modal
      async function openDraftPreview() {
        const d = collectDraftObject();
        const modal = document.getElementById('draft-preview-modal');
        const badge = document.getElementById('dp-badge');
        badge.textContent = d.status === 'published' ? 'Preview — Published Content' : 'Preview — Not Published';
        const hasCover = Boolean(d.coverMediaId || (typeof I !== 'undefined' && d.coverKey && I[d.coverKey]));
        const fallbackImg = (typeof I !== 'undefined' && d.coverKey && I[d.coverKey]) ? I[d.coverKey] : window.MISSING_MEDIA_SVG;
        const coverHtml = hasCover ?
          `<img id="dp-cover-img" src="${fallbackImg}" ${d.coverMediaId ? `data-art-media="${esc(d.coverMediaId)}"` : ''} style="width:100%;max-height:360px;object-fit:cover;border:1px solid #d9d0bf;margin:12px 0;">` :
          `<div id="dp-no-cover" style="padding:14px 16px;border:1px dashed #cfc5b3;background:#fff;color:#6b625b;font-size:13px;margin:12px 0;">No cover image selected</div>`;
        const bodyHtml = String(d.bodyEn || '').split(/\n{2,}/).filter(Boolean).map(p => `<p>${esc(p).replace(/\n/g, '<br>')}</p>`).join('');
        document.getElementById('dp-content').innerHTML = `
      <div style="font-size:11px;letter-spacing:.14em;text-transform:uppercase;color:#9C4A24;">${esc(d.category)} · ${esc(d.status)}</div>
      <h2 id="dp-title" style="margin:6px 0 10px;font-family:'Cormorant Garamond','IBM Plex Sans Thai',serif;font-weight:400;font-size:34px;">${esc(d.titleEn || '(Untitled Draft)')}</h2>
      ${d.summaryEn ? `<p style="font-size:16px;color:#4A2E22;">${esc(d.summaryEn)}</p>` : ''}
      ${coverHtml}
      <div>${bodyHtml}</div>
    `;
        if (typeof window.hydrateCatalogMediaImages === 'function') {
          await window.hydrateCatalogMediaImages(document.getElementById('dp-content'));
        }
        modal.classList.add('on');
      }
      document.getElementById('preview-article-btn').addEventListener('click', openDraftPreview);
      document.getElementById('dp-close-btn').addEventListener('click', () => {
        document.getElementById('draft-preview-modal').classList.remove('on');
      });

      // Save Article
      document.getElementById('save-article-btn').addEventListener('click', async () => {
        if (isSaving) return;
        const pendingVideoUrl = document.getElementById('j-vid-url').value.trim();
        if (pendingVideoUrl) {
          const proceed = window.THE_SPACE_ADMIN_UI ?
            await window.THE_SPACE_ADMIN_UI.confirm({
              title: 'Unsaved Video Link',
              message: 'You entered a video URL without clicking "+ Add Video Link". Save article without adding that video?',
              confirmLabel: 'Save Anyway',
              cancelLabel: 'Go Back & Add'
            }) :
            true;
          if (!proceed) return;
        }

        isSaving = true;
        const btn = document.getElementById('save-article-btn');
        if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.setSaving(btn, true, 'Saving...');
        try {
          const candidate = collectDraftObject();
          const res = svc.saveArticle(candidate);
          if (!res.ok) {
            showFeedback(false, res.error);
            if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
              title: 'Save failed',
              message: res.error
            });
            return;
          }
          isNew = false;
          articleId = res.article.id;
          try {
            window.history.replaceState(null, '', `<?= site_url('backend/journal/form') ?>?id=${encodeURIComponent(res.article.id)}`);
          } catch (e) {}
          document.getElementById('jf-heading').textContent = `Edit Article — ${res.article.titleEn}`;
          document.getElementById('j-slug').value = res.article.slug;
          tempUploadedMediaIds.clear();
          markDirty(false);
          showFeedback(true, `Article "${res.article.titleEn}" saved (${res.article.status}).`);
          if (window.THE_SPACE_ADMIN_UI) {
            await window.THE_SPACE_ADMIN_UI.showSuccess({
              title: 'Saved successfully',
              message: 'Journal article has been saved and verified.',
              details: [{
                  label: 'Title',
                  value: res.article.titleEn
                },
                {
                  label: 'Slug',
                  value: res.article.slug
                },
                {
                  label: 'Status',
                  value: res.article.status
                }
              ]
            });
          }
        } finally {
          isSaving = false;
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.setSaving(btn, false);
        }
      });

      document.getElementById('cancel-article-btn').addEventListener('click', async () => {
        for (const mid of tempUploadedMediaIds) {
          if (mediaDb) await mediaDb.deleteMedia(mid).catch(() => {});
        }
        window.location.href = '<?= site_url('backend/journal') ?>';
      });

      loadForm();
      if (openPreviewOnLoad) openDraftPreview();
    })();
  </script>
<?= $this->endSection() ?>
