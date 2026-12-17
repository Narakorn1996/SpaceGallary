<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artist Profile Editor — The Space Admin</title>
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

    .tab-bar {
      display: flex;
      gap: 6px;
      flex-wrap: wrap;
      border-bottom: 2px solid var(--border-color);
      margin-bottom: 20px;
    }

    .tab-btn {
      background: #FAF8F3;
      border: 1px solid var(--border-color);
      border-bottom: none;
      padding: 10px 16px;
      cursor: pointer;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--text-main);
      border-radius: 6px 6px 0 0;
    }

    .tab-btn.active {
      background: #fff;
      color: var(--primary-btn);
      border-color: var(--primary-btn);
      font-weight: 600;
    }

    .tab-panel {
      display: none;
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      padding: 24px;
    }

    .tab-panel.active {
      display: block;
    }

    .grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .grid-3 {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }

    @media (max-width: 900px) {
      .content {
        padding: 12px;
        min-width: 0;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
      }

      .tab-panel {
        padding: 12px;
      }

      .media-box {
        padding: 12px;
      }

      .grid-2,
      .grid-3 {
        grid-template-columns: 1fr;
      }

      .grid-2>*,
      .grid-3>*,
      .media-box,
      .tab-panel {
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
        overflow-wrap: anywhere;
        word-break: break-word;
      }

      input[type="file"] {
        width: 100%;
        max-width: 100%;
        min-width: 0;
      }

      #tab-media .media-box>div {
        flex-direction: column !important;
        align-items: stretch !important;
      }

      #tab-media div[style*="min-width"] {
        min-width: 0 !important;
        width: 100% !important;
        flex: none !important;
      }
    }

    .draft-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(30, 30, 30, 0.65);
      z-index: 999;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .draft-modal-backdrop.open {
      display: flex;
    }

    .draft-modal-card {
      background: #FAF8F3;
      color: #1E1E1E;
      width: 100%;
      max-width: 880px;
      max-height: 90vh;
      overflow-y: auto;
      border-radius: 8px;
      padding: 28px;
      box-sizing: border-box;
      border: 1px solid #d9d0bf;
    }

    .char-counter {
      font-size: 11.5px;
      color: #8C8A85;
      text-align: right;
      margin-top: 4px;
    }

    .char-counter.warn {
      color: #8E2B26;
      font-weight: 600;
    }

    .media-box {
      border: 1px solid #ddd5c6;
      background: #FAF8F3;
      border-radius: 6px;
      padding: 16px;
      margin-bottom: 20px;
    }

    .portrait-preview {
      width: 140px;
      height: 140px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid #cfc5b3;
      background: #fff;
      display: block;
    }

    .gallery-item-card,
    .repeat-card {
      border: 1px solid #ddd5c6;
      background: #fff;
      border-radius: 6px;
      padding: 14px;
      margin-bottom: 12px;
    }

    .gallery-thumb {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: 4px;
      border: 1px solid #cfc5b3;
    }

    .feedback-banner {
      padding: 12px 14px;
      border-radius: 4px;
      font-size: 13.5px;
      margin: 16px 0;
      display: none;
    }

    .feedback-ok {
      background: #E8F5E9;
      color: #2E7D32;
      border: 1px solid #A5D6A7;
    }

    .feedback-err {
      background: #FFEBEE;
      color: #C62828;
      border: 1px solid #EF9A9A;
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

    .video-preview-frame {
      position: relative;
      width: 100%;
      max-width: 480px;
      aspect-ratio: 16/9;
      background: #000;
      border-radius: 4px;
      overflow: hidden;
      margin-top: 10px;
    }

    .video-preview-frame iframe {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      border: 0;
    }
  </style>
  <script src="<?= base_url('assets/js/data.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>" defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
      <div>
        <h3 id="form-page-heading" style="margin:0;border:none;padding:0;">Artist Profile Editor</h3>
        <span style="font-size:13px;color:#8C8A85;">Manage multilingual biography, IndexedDB media, video links, career history, and publishing</span>
      </div>
      <a href="<?= site_url('backend/artists') ?>" id="back-to-artists-link" style="color:var(--primary-btn);font-weight:600;text-decoration:underline;font-size:13.5px;">← Back to Artists List</a>
    </div>

    <div id="form-feedback" class="feedback-banner" role="status" aria-live="polite"></div>

    <div class="tab-bar" role="tablist">
      <button type="button" class="tab-btn active" data-tab="tab-basic" role="tab">1. Basic Information</button>
      <button type="button" class="tab-btn" data-tab="tab-bio" role="tab">2. Biography &amp; Statement</button>
      <button type="button" class="tab-btn" data-tab="tab-media" role="tab">3. Photos &amp; Videos</button>
      <button type="button" class="tab-btn" data-tab="tab-career" role="tab">4. Career &amp; Exhibitions</button>
      <button type="button" class="tab-btn" data-tab="tab-publish" role="tab">5. Publishing &amp; Presence</button>
    </div>

    <!-- TAB 1: Basic Information -->
    <div id="tab-basic" class="tab-panel active">
      <div class="grid-2">
        <div>
          <label>Artist ID (Stable · Read-only)</label>
          <input type="text" id="f-id" readonly style="background:#FAF8F3;color:#6b625b;">
          <label>Artist Name (EN) *</label>
          <input type="text" id="f-name" required placeholder="e.g. Narongchai Pratummat">
          <label>Artist Name (TH)</label>
          <input type="text" id="f-name-th" placeholder="เช่น นรงค์ชัย ประทุมมาตย์">
          <label>Artist Alias / Professional Name</label>
          <input type="text" id="f-alias" placeholder="Optional studio or professional alias">
        </div>
        <div>
          <label>Artist Slug (Unique URL Identifier)</label>
          <input type="text" id="f-slug" placeholder="e.g. narongchai-pratummat">
          <label>Specialty</label>
          <input type="text" id="f-specialty" placeholder="e.g. Contemporary Painting · Oil & Mixed Media">
          <div class="grid-2">
            <div>
              <label>Nationality</label>
              <input type="text" id="f-nationality" placeholder="e.g. Thai">
            </div>
            <div>
              <label>Based in (City / Country)</label>
              <input type="text" id="f-based-in" placeholder="e.g. Chiang Mai, Thailand">
            </div>
          </div>
          <label>Artistic Style</label>
          <input type="text" id="f-style" placeholder="e.g. Atmospheric Realism & Symbolic Nature">
        </div>
      </div>
    </div>

    <!-- TAB 2: Biography & Statement -->
    <div id="tab-bio" class="tab-panel">
      <div class="grid-2">
        <div>
          <label>Short Biography (EN) — Recommended max 600 chars</label>
          <textarea id="f-short-bio-en" rows="4" placeholder="Concise introduction in English"></textarea>
          <div class="char-counter" id="cnt-short-en">0 / 600</div>

          <label>Full Biography (EN)</label>
          <textarea id="f-bio-en" rows="7" placeholder="Multi-paragraph biography in English (rendered safely as plain text paragraphs)"></textarea>

          <label>Artist Statement (EN)</label>
          <textarea id="f-stmt-en" rows="5" placeholder="Creative philosophy and statement in English"></textarea>
        </div>
        <div>
          <label>Short Biography (TH) — แนะนำไม่เกิน 600 ตัวอักษร</label>
          <textarea id="f-short-bio-th" rows="4" placeholder="คำแนะนำตัวศิลปินแบบย่อภาษาไทย"></textarea>
          <div class="char-counter" id="cnt-short-th">0 / 600</div>

          <label>Full Biography (TH)</label>
          <textarea id="f-bio-th" rows="7" placeholder="ประวัติศิลปินฉบับเต็มภาษาไทย (รองรับหลายย่อหน้า)"></textarea>

          <label>Artist Statement (TH)</label>
          <textarea id="f-stmt-th" rows="5" placeholder="แนวคิดการสร้างสรรค์ภาษาไทย"></textarea>
        </div>
      </div>
    </div>

    <!-- TAB 3: Photos & Videos -->
    <div id="tab-media" class="tab-panel">
      <div class="media-box">
        <h4 style="margin-top:0;">Artist Portrait (IndexedDB · JPEG/PNG/WebP · Max 5 MB)</h4>
        <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap;">
          <div>
            <img id="portrait-preview-img" class="portrait-preview" alt="Artist Portrait Preview" style="display:none;">
            <div id="portrait-empty-box" class="portrait-preview" style="display:flex;align-items:center;justify-content:center;color:#8C8A85;font-size:12px;">No Portrait</div>
          </div>
          <div style="flex:1;min-width:240px;">
            <input type="file" id="portrait-file-input" accept="image/jpeg,image/png,image/webp">
            <div style="display:flex;gap:10px;margin-top:10px;flex-wrap:wrap;">
              <button type="button" id="portrait-remove-btn" class="btn btn-small btn-dark">Remove Portrait</button>
            </div>
            <div class="grid-3" style="margin-top:10px;">
              <div><label>Alt Text (EN)</label><input type="text" id="f-portrait-alt-en"></div>
              <div><label>Alt Text (TH)</label><input type="text" id="f-portrait-alt-th"></div>
              <div><label>Image Credit</label><input type="text" id="f-portrait-credit"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="media-box">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
          <h4 style="margin:0;">Artist Photo Gallery (Studio / Process / Archive · Max 10 images)</h4>
          <input type="file" id="gallery-file-input" accept="image/jpeg,image/png,image/webp" multiple>
        </div>
        <div id="gallery-list" style="margin-top:14px;"></div>
      </div>

      <div class="media-box">
        <h4 style="margin-top:0;">Video Links (HTTPS YouTube / Vimeo only — No raw iframe HTML)</h4>
        <div class="grid-2" style="margin-bottom:12px;">
          <div>
            <label>Video Title (EN) *</label>
            <input type="text" id="v-title-en" placeholder="e.g. Studio Interview">
            <label>Video Title (TH)</label>
            <input type="text" id="v-title-th" placeholder="เช่น บทสัมภาษณ์ในสตูดิโอ">
            <label>Video URL (HTTPS youtube.com, youtu.be, or vimeo.com) *</label>
            <input type="url" id="v-url" placeholder="https://www.youtube.com/watch?v=...">
          </div>
          <div>
            <label>Description (EN)</label>
            <textarea id="v-desc-en" rows="2"></textarea>
            <label>Description (TH)</label>
            <textarea id="v-desc-th" rows="2"></textarea>
            <div class="grid-2">
              <div><label>Display Order</label><input type="number" id="v-order" value="1" min="1"></div>
              <div style="padding-top:34px;">
                <label style="display:flex;align-items:center;gap:6px;margin:0;cursor:pointer;">
                  <input type="checkbox" id="v-published" checked style="width:auto;"> Published
                </label>
              </div>
            </div>
          </div>
        </div>
        <button type="button" id="add-video-btn" class="btn btn-small">+ Add / Update Video Link</button>
        <input type="hidden" id="v-edit-idx" value="">
        <div id="video-list" style="margin-top:14px;"></div>
      </div>
    </div>

    <!-- TAB 4: Career & Exhibitions -->
    <div id="tab-career" class="tab-panel">
      <div class="media-box">
        <h4 style="margin-top:0;">Current Exhibitions (Read-only from Exhibition Management)</h4>
        <p style="font-size:12.5px;color:#6b625b;margin:0 0 8px;">Derived automatically from Published Active Exhibitions linked to this artist's artworks. Edit in <a href="<?= site_url('backend/exhibitions') ?>">Exhibitions Management</a>.</p>
        <div id="readonly-current-exh"></div>
      </div>

      <div class="media-box">
        <h4 style="margin-top:0;">Education History</h4>
        <div class="grid-3">
          <div><label>Year / Period</label><input type="text" id="edu-year" placeholder="2012–2016"></div>
          <div><label>Degree / Programme</label><input type="text" id="edu-degree" placeholder="B.F.A. Painting"></div>
          <div><label>Institution</label><input type="text" id="edu-inst" placeholder="Chiang Mai University"></div>
        </div>
        <div class="grid-2">
          <div><label>Country</label><input type="text" id="edu-country" placeholder="Thailand"></div>
          <div><label>Description</label><input type="text" id="edu-desc"></div>
        </div>
        <button type="button" id="add-edu-btn" class="btn btn-small" style="margin-top:10px;">+ Add Education</button>
        <div id="edu-list" style="margin-top:12px;"></div>
      </div>

      <div class="media-box">
        <h4 style="margin-top:0;">Past Exhibition History (Curatorial Career Record)</h4>
        <div class="grid-3">
          <div><label>Year</label><input type="text" id="exh-year" placeholder="2024"></div>
          <div><label>Exhibition Name</label><input type="text" id="exh-name"></div>
          <div><label>Type</label><select id="exh-type">
              <option value="Solo">Solo</option>
              <option value="Group">Group</option>
              <option value="Other">Other</option>
            </select></div>
        </div>
        <div class="grid-3">
          <div><label>Venue</label><input type="text" id="exh-venue"></div>
          <div><label>City / Country</label><input type="text" id="exh-city"></div>
          <div><label>External URL (Optional)</label><input type="url" id="exh-url" placeholder="https://..."></div>
        </div>
        <label>Description</label><input type="text" id="exh-desc">
        <button type="button" id="add-exh-btn" class="btn btn-small" style="margin-top:10px;">+ Add Exhibition History</button>
        <div id="exh-list" style="margin-top:12px;"></div>
      </div>

      <div class="media-box">
        <h4 style="margin-top:0;">Awards &amp; Recognition</h4>
        <div class="grid-3">
          <div><label>Year</label><input type="text" id="aw-year" placeholder="2023"></div>
          <div><label>Award Name</label><input type="text" id="aw-name"></div>
          <div><label>Organization</label><input type="text" id="aw-org"></div>
        </div>
        <label>Description</label><input type="text" id="aw-desc">
        <button type="button" id="add-aw-btn" class="btn btn-small" style="margin-top:10px;">+ Add Award</button>
        <div id="aw-list" style="margin-top:12px;"></div>
      </div>
    </div>

    <!-- TAB 5: Publishing & Online Presence -->
    <div id="tab-publish" class="tab-panel">
      <div class="grid-2">
        <div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" id="f-published" style="width:auto;margin:0;"> Published (Visible on Public Artist Profile)
          </label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" id="f-show-in-shop" style="width:auto;margin:0;"> Show in Shop (Eligible for Shop &amp; Artist Selector)
          </label>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
            <input type="checkbox" id="f-featured" style="width:auto;margin:0;"> Featured Artist
          </label>
          <label>Display Order</label>
          <input type="number" id="f-display-order" value="1" min="1">
          <div style="margin-top:16px;">
            <strong>Currently Exhibiting (Read-only Derived Status):</strong>
            <span id="f-derived-exhibiting" class="pill pill-off" style="margin-left:8px;">No</span>
          </div>
          <div style="margin-top:10px;font-size:13px;color:#6b625b;">
            Last Updated: <span id="f-updated-at">—</span>
          </div>
        </div>
        <div>
          <label>Website URL</label>
          <input type="url" id="f-web-url" placeholder="https://...">
          <label>Instagram URL</label>
          <input type="url" id="f-ig-url" placeholder="https://instagram.com/...">
          <label>Facebook URL</label>
          <input type="url" id="f-fb-url" placeholder="https://facebook.com/...">
        </div>
      </div>
    </div>

    <!-- Link Gallery Image to Existing Artwork Modal -->
    <div id="gallery-link-modal" style="display:none;position:fixed;inset:0;background:rgba(30,30,30,0.55);z-index:9990;align-items:center;justify-content:center;padding:16px;" role="dialog" aria-modal="true" aria-labelledby="gallery-link-title">
      <div style="background:#FAF8F3;border:1px solid #cfc5b3;border-radius:6px;max-width:480px;width:100%;max-height:calc(100vh - 32px);overflow-y:auto;padding:22px;box-shadow:0 18px 42px rgba(0,0,0,0.22);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
          <h3 id="gallery-link-title" style="margin:0;font-size:18px;color:#4A2E22;">Link Gallery Image to Existing Artwork</h3>
          <button type="button" id="gallery-link-close-x" style="background:none;border:none;font-size:20px;cursor:pointer;color:#6b625b;">×</button>
        </div>
        <div style="display:flex;gap:12px;align-items:center;padding:10px;background:#F3EFE6;border:1px solid #ddd5c6;border-radius:4px;margin-bottom:14px;">
          <img id="gallery-link-preview" alt="Selected gallery preview" style="width:64px;height:64px;object-fit:cover;border-radius:4px;border:1px solid #ccc;background:#fff;">
          <div style="font-size:12px;color:#5a524c;">
            <div><strong>Media ID:</strong> <code id="gallery-link-media-id">—</code></div>
            <div id="gallery-link-caption" style="margin-top:2px;"></div>
            <div id="gallery-link-status" style="margin-top:2px;"></div>
          </div>
        </div>
        <label style="margin-top:0;">Select Artwork (Same Artist Only)</label>
        <select id="gallery-link-artwork-select"></select>
        <label>Target Image Role</label>
        <select id="gallery-link-role-select">
          <option value="main">Main Image</option>
          <option value="additional">Additional Image (รายละเอียดเพิ่มเติม)</option>
          <option value="wide">Wide View (ภาพมุมกว้าง)</option>
          <option value="detail">Detail View (ซูมดีเทล)</option>
        </select>
        <p style="font-size:12px;color:#6b625b;margin:10px 0 0;">Linking updates only the selected artwork's image reference. Artwork ID, Artist ID, Price, Availability, and Publication Status remain unchanged.</p>
        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:16px;flex-wrap:wrap;">
          <button type="button" id="gallery-link-cancel-btn" class="btn btn-dark">Cancel</button>
          <button type="button" id="gallery-link-confirm-btn" class="btn">Confirm Link</button>
        </div>
      </div>
    </div>

    <div style="display:flex;gap:12px;justify-content:flex-end;margin-top:24px;flex-wrap:wrap;">
      <button type="button" id="cancel-artist-btn" class="btn btn-dark">Cancel</button>
      <button type="button" id="preview-profile-btn" class="btn" style="background:#4E6B3A;">Preview Profile</button>
      <button type="button" id="save-artist-btn" class="btn">Save Artist Profile</button>
    </div>
  </div>

  <!-- Back Office Draft Profile Preview Modal -->
  <div id="draft-preview-modal" class="draft-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="draft-preview-heading">
    <div class="draft-modal-card">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;border-bottom:1px solid #ddd5c6;padding-bottom:12px;margin-bottom:16px;flex-wrap:wrap;">
        <div>
          <span id="draft-preview-badge" class="pill pill-off" style="background:#FFF8E1;color:#8E2B26;border:1px solid #E9B872;">Preview — Not Published</span>
          <h3 id="draft-preview-heading" style="margin:6px 0 0;border:none;padding:0;font-family:'Cormorant Garamond',serif;font-size:28px;">Artist Draft Preview</h3>
        </div>
        <button type="button" id="close-draft-preview-btn" class="btn btn-small btn-dark">Close Preview ×</button>
      </div>
      <div id="draft-preview-body"></div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', async () => {
      const svc = window.THE_SPACE_CATALOG_SERVICE;
      const mediaDb = window.THE_SPACE_MEDIA_DB;
      const videoSvc = window.THE_SPACE_VIDEO_SERVICE;
      const adminUi = window.THE_SPACE_ADMIN_UI;
      const galleryUtils = window.THE_SPACE_GALLERY_UTILS;
      const esc = window.escapeHtml || (s => String(s ?? ''));
      if (!svc) return;

      const params = new URLSearchParams(window.location.search);
      const editIdParam = params.get('id');
      const existing = editIdParam ? svc.getArtists().find(a => a.id === editIdParam) : null;
      let isNew = !existing;

      let draft = existing ?
        JSON.parse(JSON.stringify(existing)) :
        {
          id: 'art-' + Date.now(),
          slug: '',
          name: '',
          nameTh: '',
          artistNameTh: '',
          artistAlias: '',
          specialty: '',
          nationality: '',
          basedIn: '',
          artisticStyle: '',
          bio: '',
          shortBiographyEn: '',
          shortBiographyTh: '',
          biographyEn: '',
          biographyTh: '',
          artistStatementEn: '',
          artistStatementTh: '',
          portraitMediaId: null,
          portraitAltEn: '',
          portraitAltTh: '',
          portraitCredit: '',
          photoGallery: [],
          videoLinks: [],
          educationHistory: [],
          exhibitionHistory: [],
          awards: [],
          socialLinks: {
            website: '',
            instagram: '',
            facebook: ''
          },
          featured: false,
          displayOrder: svc.getArtists().length + 1,
          updatedAt: '',
          archived: false,
          isDemoSample: true,
          published: false,
          showInShop: false,
          currentlyExhibiting: false
        };

      if (galleryUtils && Array.isArray(draft.photoGallery)) {
        draft.photoGallery = galleryUtils.normalizeGalleryOrder(draft.photoGallery);
      }

      let isDirty = false;
      let isSavingProfile = false;
      let loadedUpdatedAt = draft.updatedAt || null;
      const markDirty = () => {
        isDirty = true;
      };
      const feedbackEl = document.getElementById('form-feedback');
      const loadedUrls = [];
      const pendingNewMediaIds = new Set();
      const pendingDeleteMediaIds = new Set();
      let lastCommittedMedia = {
        portraitMediaId: draft.portraitMediaId || null,
        photoGallery: JSON.parse(JSON.stringify(draft.photoGallery || []))
      };

      async function cleanupPendingNewMedia() {
        if (!mediaDb) return;
        const cat = svc.getCatalog();
        for (const mid of [...pendingNewMediaIds]) {
          try {
            await mediaDb.deleteMedia(mid, cat);
          } catch (e) {}
          pendingNewMediaIds.delete(mid);
        }
      }

      function showFeedback(msg, isErr) {
        feedbackEl.textContent = msg;
        feedbackEl.className = 'feedback-banner ' + (isErr ? 'feedback-err' : 'feedback-ok');
        feedbackEl.style.display = 'block';
      }

      // Tabs
      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
          document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
          btn.classList.add('active');
          document.getElementById(btn.getAttribute('data-tab')).classList.add('active');
        });
      });

      // Unsaved warning
      window.addEventListener('beforeunload', (e) => {
        if (isDirty) {
          e.preventDefault();
          e.returnValue = '';
        }
      });
      document.getElementById('back-to-artists-link').addEventListener('click', async (e) => {
        if (!isDirty) return;
        e.preventDefault();
        const ok = adminUi ?
          await adminUi.confirm({
            title: 'Discard unsaved changes?',
            message: 'You have unsaved changes. Leave without saving?',
            confirmLabel: 'Leave',
            cancelLabel: 'Stay',
            danger: true
          }) :
          window.confirm('You have unsaved changes. Leave without saving?');
        if (ok) {
          isDirty = false;
          window.location.href = e.currentTarget.href;
        }
      });
      document.getElementById('cancel-artist-btn').addEventListener('click', async () => {
        if (isDirty) {
          const ok = adminUi ?
            await adminUi.confirm({
              title: 'Discard unsaved changes?',
              message: 'Discard unsaved changes and return to Artists Management?',
              confirmLabel: 'Discard',
              cancelLabel: 'Stay',
              danger: true
            }) :
            window.confirm('Discard unsaved changes?');
          if (!ok) return;
        }
        isDirty = false;
        await cleanupPendingNewMedia();
        window.location.href = '<?= site_url('backend/artists') ?>';
      });

      // Populate fields
      document.getElementById('form-page-heading').textContent = isNew ? 'Add New Artist Profile' : `Edit Profile — ${draft.name}`;
      document.getElementById('f-id').value = draft.id;
      document.getElementById('f-name').value = draft.name;
      document.getElementById('f-name-th').value = draft.artistNameTh || draft.nameTh || '';
      document.getElementById('f-alias').value = draft.artistAlias || '';
      document.getElementById('f-slug').value = draft.slug || '';
      document.getElementById('f-specialty').value = draft.specialty || '';
      document.getElementById('f-nationality').value = draft.nationality || '';
      document.getElementById('f-based-in').value = draft.basedIn || '';
      document.getElementById('f-style').value = draft.artisticStyle || '';

      document.getElementById('f-short-bio-en').value = draft.shortBiographyEn || '';
      document.getElementById('f-short-bio-th').value = draft.shortBiographyTh || '';
      document.getElementById('f-bio-en').value = draft.biographyEn || '';
      document.getElementById('f-bio-th').value = draft.biographyTh || '';
      document.getElementById('f-stmt-en').value = draft.artistStatementEn || '';
      document.getElementById('f-stmt-th').value = draft.artistStatementTh || '';

      document.getElementById('f-portrait-alt-en').value = draft.portraitAltEn || '';
      document.getElementById('f-portrait-alt-th').value = draft.portraitAltTh || '';
      document.getElementById('f-portrait-credit').value = draft.portraitCredit || '';

      document.getElementById('f-published').checked = Boolean(draft.published);
      document.getElementById('f-show-in-shop').checked = Boolean(draft.showInShop);
      document.getElementById('f-featured').checked = Boolean(draft.featured);
      document.getElementById('f-display-order').value = draft.displayOrder || 1;
      document.getElementById('f-web-url').value = (draft.socialLinks && draft.socialLinks.website) || '';
      document.getElementById('f-ig-url').value = (draft.socialLinks && draft.socialLinks.instagram) || '';
      document.getElementById('f-fb-url').value = (draft.socialLinks && draft.socialLinks.facebook) || '';
      document.getElementById('f-updated-at').textContent = draft.updatedAt || 'Not saved yet';

      const exhBadge = document.getElementById('f-derived-exhibiting');
      exhBadge.textContent = draft.currentlyExhibiting ? 'Exhibiting (Active Exhibition)' : 'No';
      exhBadge.className = 'pill ' + (draft.currentlyExhibiting ? 'pill-on' : 'pill-off');

      const previewBtn = document.getElementById('preview-profile-btn');
      const draftModal = document.getElementById('draft-preview-modal');
      const draftModalBody = document.getElementById('draft-preview-body');
      const draftPreviewBadge = document.getElementById('draft-preview-badge');
      const updatePreviewHref = () => {};

      function collectUnsavedPreviewState() {
        return {
          ...draft,
          name: document.getElementById('f-name').value.trim() || draft.name || 'Untitled Artist',
          artistNameTh: document.getElementById('f-name-th').value.trim(),
          artistAlias: document.getElementById('f-alias').value.trim(),
          specialty: document.getElementById('f-specialty').value.trim(),
          nationality: document.getElementById('f-nationality').value.trim(),
          basedIn: document.getElementById('f-based-in').value.trim(),
          artisticStyle: document.getElementById('f-style').value.trim(),
          shortBiographyEn: document.getElementById('f-short-bio-en').value.trim(),
          shortBiographyTh: document.getElementById('f-short-bio-th').value.trim(),
          biographyEn: document.getElementById('f-bio-en').value.trim(),
          biographyTh: document.getElementById('f-bio-th').value.trim(),
          artistStatementEn: document.getElementById('f-stmt-en').value.trim(),
          artistStatementTh: document.getElementById('f-stmt-th').value.trim(),
          published: document.getElementById('f-published').checked,
          showInShop: document.getElementById('f-show-in-shop').checked
        };
      }

      async function openDraftPreviewModal() {
        const state = collectUnsavedPreviewState();
        draftPreviewBadge.textContent = state.published ? 'Preview — Published (Unsaved Changes)' : 'Preview — Not Published';
        document.getElementById('draft-preview-heading').textContent = state.name;

        const renderParas = (txt) => String(txt || '').split(/\n+/).map(l => l.trim()).filter(Boolean).map(l => `<p style="margin:0 0 10px;line-height:1.6;">${esc(l)}</p>`).join('');
        const pubGallery = (state.photoGallery || []).filter(g => g.published !== false && g.mediaId);
        const pubVideos = (state.videoLinks || []).filter(v => v.published !== false && videoSvc && videoSvc.parseVideoUrl(v.url).valid);

        let html = '<div style="display:grid;grid-template-columns:160px 1fr;gap:20px;align-items:start;margin-bottom:20px;">';
        html += state.portraitMediaId ?
          `<div id="dp-portrait-slot" style="width:160px;height:160px;border:1px solid #cfc5b3;background:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;color:#8C8A85;">Loading…</div>` :
          `<div style="width:160px;height:160px;border:1px solid #cfc5b3;background:#F3EFE6;display:flex;align-items:center;justify-content:center;font-size:12px;color:#8C8A85;">No Portrait</div>`;
        html += `<div>
      ${state.artistNameTh ? `<div style="font-size:16px;color:#6b625b;margin-bottom:6px;">${esc(state.artistNameTh)}</div>` : ''}
      ${state.artistAlias ? `<div style="font-size:13px;color:#8C8A85;margin-bottom:6px;">Alias: ${esc(state.artistAlias)}</div>` : ''}
      <div style="font-size:13.5px;color:#9C4A24;margin-bottom:10px;">${[state.specialty, state.artisticStyle, state.basedIn, state.nationality].filter(Boolean).map(esc).join(' · ')}</div>
      ${state.shortBiographyEn ? `<p style="margin:0 0 8px;">${esc(state.shortBiographyEn)}</p>` : ''}
      ${state.shortBiographyTh ? `<p style="margin:0;color:#5a524c;">${esc(state.shortBiographyTh)}</p>` : ''}
    </div></div>`;

        if (state.biographyEn || state.biographyTh) {
          html += `<div style="border-top:1px solid #ddd5c6;padding-top:14px;margin-top:14px;"><h4 style="margin:0 0 8px;">About the Artist</h4>${renderParas(state.biographyEn)}${renderParas(state.biographyTh)}</div>`;
        }
        if (state.artistStatementEn || state.artistStatementTh) {
          html += `<div style="border-top:1px solid #ddd5c6;padding-top:14px;margin-top:14px;"><h4 style="margin:0 0 8px;">Artist Statement</h4>${renderParas(state.artistStatementEn)}${renderParas(state.artistStatementTh)}</div>`;
        }
        const allGallery = (state.photoGallery || []).slice().sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
        if (allGallery.length) {
          html += `<div style="border-top:1px solid #ddd5c6;padding-top:14px;margin-top:14px;"><h4 style="margin:0 0 10px;">Photo Gallery (${allGallery.length})</h4><div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px;">` +
            allGallery.map(g => `<div style="background:#fff;border:1px solid #ddd5c6;padding:8px;"><img data-dp-media="${esc(g.mediaId)}" style="width:100%;height:110px;object-fit:contain;display:block;">${g.published === false ? '<div style="font-size:10px;text-transform:uppercase;color:#8E2B26;font-weight:600;margin-top:4px;">Draft / Unpublished</div>' : ''}<div style="font-size:12px;margin-top:6px;">${esc(g.captionEn || g.altText || '')}</div></div>`).join('') +
            `</div></div>`;
        }
        if (pubVideos.length) {
          html += `<div style="border-top:1px solid #ddd5c6;padding-top:14px;margin-top:14px;"><h4 style="margin:0 0 10px;">Videos (${pubVideos.length})</h4>` +
            pubVideos.map((v, i) => `<div style="background:#fff;border:1px solid #ddd5c6;padding:12px;margin-bottom:10px;"><strong>${esc(v.titleEn)}</strong> (${esc(v.provider)}) <button type="button" class="btn btn-small" data-dp-vid="${i}" style="margin-left:8px;">▶ Load Preview</button><div id="dp-vid-slot-${i}" style="margin-top:8px;"></div></div>`).join('') +
            `</div>`;
        }
        if ((state.educationHistory || []).length || (state.exhibitionHistory || []).length || (state.awards || []).length) {
          html += `<div style="border-top:1px solid #ddd5c6;padding-top:14px;margin-top:14px;"><h4 style="margin:0 0 8px;">Career &amp; Exhibitions</h4>`;
          (state.educationHistory || []).forEach(e => {
            html += `<div style="font-size:13px;margin-bottom:4px;"><strong>Education:</strong> ${esc(e.yearPeriod)} · ${esc(e.degree)} — ${esc(e.institution)}</div>`;
          });
          (state.exhibitionHistory || []).forEach(e => {
            html += `<div style="font-size:13px;margin-bottom:4px;"><strong>Exhibition:</strong> ${esc(e.year)} · ${esc(e.name)}</div>`;
          });
          (state.awards || []).forEach(a => {
            html += `<div style="font-size:13px;margin-bottom:4px;"><strong>Award:</strong> ${esc(a.year)} · ${esc(a.name)}</div>`;
          });
          html += `</div>`;
        }

        draftModalBody.innerHTML = html;
        draftModal.classList.add('open');

        if (state.portraitMediaId && mediaDb) {
          try {
            const res = await mediaDb.getMediaBlobUrl(state.portraitMediaId);
            const slot = document.getElementById('dp-portrait-slot');
            if (res && res.url && slot) {
              loadedUrls.push(res.url);
              slot.innerHTML = '';
              const img = document.createElement('img');
              img.src = res.url;
              img.style.cssText = 'width:100%;height:100%;object-fit:contain;';
              slot.appendChild(img);
            }
          } catch (e) {}
        }
        if (mediaDb) {
          for (const img of draftModalBody.querySelectorAll('img[data-dp-media]')) {
            try {
              const res = await mediaDb.getMediaBlobUrl(img.getAttribute('data-dp-media'));
              if (res && res.url) {
                loadedUrls.push(res.url);
                img.src = res.url;
              }
            } catch (e) {}
          }
        }
        draftModalBody.querySelectorAll('button[data-dp-vid]').forEach(btn => {
          btn.addEventListener('click', () => {
            const idx = Number(btn.getAttribute('data-dp-vid'));
            const v = pubVideos[idx];
            const slot = document.getElementById(`dp-vid-slot-${idx}`);
            if (!v || !slot) return;
            const parsed = videoSvc.parseVideoUrl(v.url);
            if (parsed.valid) {
              slot.innerHTML = `<div class="video-preview-frame"><iframe src="${esc(parsed.embedUrl)}" title="${esc(v.titleEn)}" allowfullscreen loading="lazy"></iframe></div>`;
            }
          });
        });
      }

      previewBtn.addEventListener('click', openDraftPreviewModal);
      document.getElementById('close-draft-preview-btn').addEventListener('click', () => {
        draftModal.classList.remove('open');
      });
      draftModal.addEventListener('click', (e) => {
        if (e.target === draftModal) draftModal.classList.remove('open');
      });

      // Character counters
      function bindCounter(inputId, counterId) {
        const inp = document.getElementById(inputId);
        const cnt = document.getElementById(counterId);
        const updCnt = () => {
          const len = inp.value.length;
          cnt.textContent = `${len} / 600`;
          cnt.className = 'char-counter' + (len > 600 ? ' warn' : '');
        };
        inp.addEventListener('input', () => {
          markDirty();
          updCnt();
        });
        updCnt();
      }
      bindCounter('f-short-bio-en', 'cnt-short-en');
      bindCounter('f-short-bio-th', 'cnt-short-th');

      // Auto-slug on new artist
      document.getElementById('f-name').addEventListener('input', () => {
        markDirty();
        if (isNew && !document.getElementById('f-slug').dataset.manual) {
          document.getElementById('f-slug').value = svc.slugifyArtist(document.getElementById('f-name').value, draft.id);
          updatePreviewHref();
        }
      });
      document.getElementById('f-slug').addEventListener('input', () => {
        document.getElementById('f-slug').dataset.manual = '1';
        markDirty();
        updatePreviewHref();
      });

      document.querySelectorAll('input, textarea, select').forEach(el => {
        el.addEventListener('change', markDirty);
      });

      // Portrait hydration & upload
      async function renderPortrait() {
        const imgEl = document.getElementById('portrait-preview-img');
        const emptyEl = document.getElementById('portrait-empty-box');
        if (draft.portraitMediaId && mediaDb) {
          try {
            const res = await mediaDb.getMediaBlobUrl(draft.portraitMediaId);
            if (res && res.url) {
              loadedUrls.push(res.url);
              imgEl.src = res.url;
              imgEl.style.display = 'block';
              emptyEl.style.display = 'none';
              return;
            }
          } catch (e) {}
        }
        imgEl.style.display = 'none';
        imgEl.removeAttribute('src');
        emptyEl.style.display = 'flex';
      }

      document.getElementById('portrait-file-input').addEventListener('change', async (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file || !mediaDb) return;
        const oldMediaId = draft.portraitMediaId;
        try {
          const saved = await mediaDb.saveMedia(draft.id, file);
          pendingNewMediaIds.add(saved.mediaId);
          if (oldMediaId && oldMediaId !== saved.mediaId && !pendingNewMediaIds.has(oldMediaId)) {
            pendingDeleteMediaIds.add(oldMediaId);
          }
          draft.portraitMediaId = saved.mediaId;
          markDirty();
          await renderPortrait();
          showFeedback(`Portrait uploaded (${saved.fileName}). Click "Save Artist Profile" to persist profile changes.`, false);
        } catch (err) {
          // Keep old portrait intact!
          draft.portraitMediaId = oldMediaId;
          showFeedback(err.message || 'Failed to upload portrait.', true);
        } finally {
          e.target.value = '';
        }
      });

      document.getElementById('portrait-remove-btn').addEventListener('click', async () => {
        if (!draft.portraitMediaId) return;
        const ok = adminUi ?
          await adminUi.confirm({
            title: 'Remove portrait?',
            message: 'Remove this artist portrait from the draft? The existing committed portrait will not be deleted until you Save Artist Profile.',
            confirmLabel: 'Remove Portrait',
            cancelLabel: 'Cancel',
            danger: true
          }) :
          window.confirm('Remove this artist portrait?');
        if (!ok) return;
        if (draft.portraitMediaId && !pendingNewMediaIds.has(draft.portraitMediaId)) {
          pendingDeleteMediaIds.add(draft.portraitMediaId);
        }
        draft.portraitMediaId = null;
        markDirty();
        renderPortrait();
      });

      // Gallery rendering & upload
      let galleryRenderSeq = 0;
      async function renderGallery() {
        const seq = ++galleryRenderSeq;
        const listEl = document.getElementById('gallery-list');
        const items = (draft.photoGallery || []).slice().sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
        if (!items.length) {
          listEl.innerHTML = '<p style="font-size:13px;color:#8C8A85;margin:0;">No gallery photos uploaded yet.</p>';
          return;
        }
        const allArtworks = svc ? svc.getArtworks() : [];
        const renderLinkStatusHtml = (mediaId) => {
          if (!mediaId) return '<span class="pill pill-off" style="font-size:10px;">Not linked to artwork</span>';
          const links = [];
          allArtworks.forEach(w => {
            if (w.mainMediaId === mediaId) {
              links.push(`<span class="pill pill-on" style="font-size:10px;">Linked as Main Image: ${esc(w.id)} — ${esc(w.t || '')}</span>`);
            }
            if (Array.isArray(w.additionalImages) && w.additionalImages.some(ex => ex && ex.mediaId === mediaId)) {
              links.push(`<span class="pill" style="font-size:10px;background:#EDE6D8;color:#4A2E22;border-color:#d9d0bf;">Linked as Additional Image: ${esc(w.id)} — ${esc(w.t || '')}</span>`);
            }
          });
          return links.length ? links.join(' ') : '<span class="pill pill-off" style="font-size:10px;">Not linked to artwork</span>';
        };
        listEl.innerHTML = items.map((g, idx) => `
      <div class="gallery-item-card" data-g-idx="${idx}" data-g-image-id="${esc(g.imageId)}">
        <div style="display:flex;gap:14px;align-items:flex-start;flex-wrap:wrap;">
          <div class="gallery-thumb-wrap" data-g-thumb-wrap="${esc(g.imageId)}" style="width:88px;height:88px;flex-shrink:0;border:1px solid #ddd5c6;border-radius:4px;background:#FAF8F3;display:flex;align-items:center;justify-content:center;overflow:hidden;">
            <img class="gallery-thumb" data-g-media="${esc(g.mediaId)}" data-g-img-id="${esc(g.imageId)}" alt="${esc(g.altText || '')}" style="width:100%;height:100%;object-fit:cover;display:none;">
            <span class="gallery-thumb-fallback" style="font-size:11px;color:#8C8A85;text-align:center;padding:4px;">Loading…</span>
          </div>
          <div style="flex:1;min-width:220px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;gap:8px;flex-wrap:wrap;">
              <span style="font-size:11px;color:#8C8A85;">Media ID: <code>${esc(g.mediaId || 'missing')}</code></span>
              <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                ${renderLinkStatusHtml(g.mediaId)}
                <span class="pill ${g.published !== false ? 'pill-on' : 'pill-off'}" data-g-pub-pill="${esc(g.imageId)}">${g.published !== false ? 'Published' : 'Draft / Hidden'}</span>
              </div>
            </div>
            <div class="grid-3">
              <div><label style="margin-top:0;">Caption (EN)</label><input type="text" data-g-field="captionEn" data-g-id="${esc(g.imageId)}" value="${esc(g.captionEn || '')}"></div>
              <div><label style="margin-top:0;">Caption (TH)</label><input type="text" data-g-field="captionTh" data-g-id="${esc(g.imageId)}" value="${esc(g.captionTh || '')}"></div>
              <div><label style="margin-top:0;">Alt Text</label><input type="text" data-g-field="altText" data-g-id="${esc(g.imageId)}" value="${esc(g.altText || '')}"></div>
            </div>
            <div class="grid-3" style="margin-top:8px;">
              <div><label style="margin-top:0;">Credit</label><input type="text" data-g-field="credit" data-g-id="${esc(g.imageId)}" value="${esc(g.credit || '')}"></div>
              <div><label style="margin-top:0;">Order</label><input type="number" data-g-field="displayOrder" data-g-id="${esc(g.imageId)}" value="${Number(g.displayOrder || idx + 1)}" min="1"></div>
              <div style="padding-top:22px;display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                <label style="margin:0;display:flex;align-items:center;gap:4px;font-size:12px;"><input type="checkbox" data-g-field="published" data-g-id="${esc(g.imageId)}" ${g.published !== false ? 'checked' : ''} style="width:auto;margin:0;"> Published</label>
                <button type="button" class="btn btn-small" data-g-up="${esc(g.imageId)}" ${idx === 0 ? 'disabled' : ''}>↑</button>
                <button type="button" class="btn btn-small" data-g-down="${esc(g.imageId)}" ${idx === items.length - 1 ? 'disabled' : ''}>↓</button>
                <label class="btn btn-small" style="margin:0;cursor:pointer;background:#4E6B3A;">Replace<input type="file" accept="image/jpeg,image/png,image/webp" data-g-replace="${esc(g.imageId)}" style="display:none;"></label>
                <button type="button" class="btn btn-small btn-dark" data-g-del="${esc(g.imageId)}">Remove</button>
              </div>
              <div style="grid-column:1 / -1;display:flex;gap:8px;flex-wrap:wrap;padding-top:6px;border-top:1px dashed #e2ddd2;margin-top:4px;">
                <button type="button" class="btn btn-small" style="background:#4A2E22;" data-g-create-art="${esc(g.imageId)}">Create Artwork from Image</button>
                <button type="button" class="btn btn-small" style="background:#9C4A24;" data-g-link-art="${esc(g.imageId)}">Link to Existing Artwork</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    `).join('');

        listEl.querySelectorAll('[data-g-field]').forEach(el => {
          el.addEventListener('change', async () => {
            const gid = el.getAttribute('data-g-id');
            const field = el.getAttribute('data-g-field');
            const item = draft.photoGallery.find(x => x.imageId === gid);
            if (!item) return;
            if (el.type === 'checkbox') {
              item[field] = el.checked;
              const pill = listEl.querySelector(`[data-g-pub-pill="${gid}"]`);
              if (pill) {
                pill.className = 'pill ' + (el.checked ? 'pill-on' : 'pill-off');
                pill.textContent = el.checked ? 'Published' : 'Draft / Hidden';
              }
              markDirty();
            } else if (field === 'displayOrder') {
              const val = Math.max(1, Number(el.value || 1));
              draft.photoGallery = galleryUtils ?
                galleryUtils.setGalleryItemOrder(draft.photoGallery, gid, val) :
                draft.photoGallery.map(x => x.imageId === gid ? {
                  ...x,
                  displayOrder: val
                } : x);
              markDirty();
              await renderGallery();
            } else {
              item[field] = el.value;
              markDirty();
            }
          });
        });

        listEl.querySelectorAll('[data-g-del]').forEach(btn => {
          btn.addEventListener('click', async () => {
            const gid = btn.getAttribute('data-g-del');
            const targetItem = (draft.photoGallery || []).find(x => x.imageId === gid);
            if (!targetItem) return;
            const ok = adminUi ?
              await adminUi.confirm({
                title: 'Remove gallery image?',
                message: `Remove "${targetItem.captionEn || targetItem.altText || 'this image'}" from the gallery? Committed media will only be removed after you Save Artist Profile.`,
                confirmLabel: 'Remove',
                cancelLabel: 'Cancel',
                danger: true
              }) :
              window.confirm('Remove this gallery image?');
            if (!ok) return;
            if (targetItem.mediaId && !pendingNewMediaIds.has(targetItem.mediaId)) {
              pendingDeleteMediaIds.add(targetItem.mediaId);
            }
            const remaining = draft.photoGallery.filter(x => x.imageId !== gid);
            draft.photoGallery = galleryUtils ? galleryUtils.normalizeGalleryOrder(remaining) : remaining;
            markDirty();
            await renderGallery();
          });
        });

        listEl.querySelectorAll('[data-g-replace]').forEach(inp => {
          inp.addEventListener('change', async (e) => {
            const file = e.target.files && e.target.files[0];
            const gid = inp.getAttribute('data-g-replace');
            const item = (draft.photoGallery || []).find(x => x.imageId === gid);
            if (!file || !item || !mediaDb) return;
            const oldMid = item.mediaId;
            try {
              const saved = await mediaDb.saveMedia(draft.id, file);
              pendingNewMediaIds.add(saved.mediaId);
              if (oldMid && oldMid !== saved.mediaId && !pendingNewMediaIds.has(oldMid)) {
                pendingDeleteMediaIds.add(oldMid);
              }
              item.mediaId = saved.mediaId;
              markDirty();
              await renderGallery();
              showFeedback(`Gallery image replaced (${saved.fileName}). Click "Save Artist Profile" to persist.`, false);
            } catch (err) {
              item.mediaId = oldMid;
              showFeedback(err.message || 'Failed to replace gallery image.', true);
            } finally {
              e.target.value = '';
            }
          });
        });

        const moveItem = async (gid, dir) => {
          draft.photoGallery = galleryUtils ?
            galleryUtils.moveGalleryItem(draft.photoGallery, gid, dir) :
            draft.photoGallery;
          markDirty();
          await renderGallery();
        };
        listEl.querySelectorAll('[data-g-up]').forEach(b => b.addEventListener('click', () => moveItem(b.getAttribute('data-g-up'), -1)));
        listEl.querySelectorAll('[data-g-down]').forEach(b => b.addEventListener('click', () => moveItem(b.getAttribute('data-g-down'), 1)));

        listEl.querySelectorAll('[data-g-create-art]').forEach(btn => {
          btn.addEventListener('click', async () => {
            const gid = btn.getAttribute('data-g-create-art');
            const item = (draft.photoGallery || []).find(x => x.imageId === gid);
            if (!item || !item.mediaId) {
              if (adminUi) await adminUi.showError({
                title: 'Media unavailable',
                message: 'This gallery item does not have a valid Media ID.'
              });
              return;
            }
            if (item.published === false) {
              const okDraft = adminUi ?
                await adminUi.confirm({
                  title: 'Draft gallery image',
                  message: 'This gallery image is currently Draft / Hidden. Continue opening the Artwork Editor in Draft mode with this image?',
                  confirmLabel: 'Continue',
                  cancelLabel: 'Cancel'
                }) :
                window.confirm('This gallery image is Draft / Hidden. Continue?');
              if (!okDraft) return;
            }
            if (isDirty) {
              const okLeave = adminUi ?
                await adminUi.confirm({
                  title: 'Open Artwork Editor?',
                  message: 'You have unsaved changes on this artist profile. Open the Artwork Editor now? (New artwork will only be created when you save it there.)',
                  confirmLabel: 'Open Artwork Editor',
                  cancelLabel: 'Stay'
                }) :
                window.confirm('Open Artwork Editor? Unsaved changes on this page will not be saved.');
              if (!okLeave) return;
              isDirty = false;
            }
            const params = new URLSearchParams({
              action: 'createFromGallery',
              artistId: draft.id,
              mediaId: item.mediaId
            });
            if (item.captionEn) params.set('caption', item.captionEn);
            window.location.href = '<?= site_url('backend/artworks') ?>?' + params.toString();
          });
        });

        listEl.querySelectorAll('[data-g-link-art]').forEach(btn => {
          btn.addEventListener('click', () => openLinkArtworkModal(btn.getAttribute('data-g-link-art')));
        });

        await Promise.all(items.map(async (g) => {
          if (seq !== galleryRenderSeq) return;
          const wrap = listEl.querySelector(`[data-g-thumb-wrap="${g.imageId}"]`);
          const img = wrap ? wrap.querySelector('img') : null;
          const fb = wrap ? wrap.querySelector('.gallery-thumb-fallback') : null;
          if (!img || !wrap) return;
          if (!g.mediaId || !mediaDb) {
            if (fb) fb.textContent = 'Unavailable';
            return;
          }
          try {
            const res = await mediaDb.getMediaBlobUrl(g.mediaId);
            if (seq !== galleryRenderSeq || !img.isConnected) return;
            if (res && res.url) {
              loadedUrls.push(res.url);
              img.onerror = () => {
                img.style.display = 'none';
                if (fb) {
                  fb.style.display = 'block';
                  fb.textContent = 'Unavailable';
                }
              };
              img.src = res.url;
              img.style.display = 'block';
              if (fb) fb.style.display = 'none';
            } else {
              if (fb) fb.textContent = 'Unavailable';
            }
          } catch (e) {
            if (fb) fb.textContent = 'Unavailable';
          }
        }));
      }

      let activeLinkGalleryItem = null;
      const linkModal = document.getElementById('gallery-link-modal');
      const closeLinkModal = () => {
        if (linkModal) linkModal.style.display = 'none';
        activeLinkGalleryItem = null;
      };
      document.getElementById('gallery-link-close-x')?.addEventListener('click', closeLinkModal);
      document.getElementById('gallery-link-cancel-btn')?.addEventListener('click', closeLinkModal);
      linkModal?.addEventListener('click', (e) => {
        if (e.target === linkModal) closeLinkModal();
      });

      async function openLinkArtworkModal(gid) {
        const item = (draft.photoGallery || []).find(x => x.imageId === gid);
        if (!item || !item.mediaId || !svc) {
          if (adminUi) await adminUi.showError({
            title: 'Media unavailable',
            message: 'This gallery item has no valid Media ID to link.'
          });
          return;
        }
        const artistWorks = svc.getArtworks().filter(w => w.artistId === draft.id);
        if (!artistWorks.length) {
          if (adminUi) await adminUi.showWarning({
            title: 'No artworks for this artist',
            message: 'This artist does not have any artworks yet. Use "Create Artwork from Image" first.'
          });
          return;
        }
        activeLinkGalleryItem = item;
        document.getElementById('gallery-link-media-id').textContent = item.mediaId;
        document.getElementById('gallery-link-caption').textContent = item.captionEn || item.captionTh || 'No caption';
        document.getElementById('gallery-link-status').textContent = item.published !== false ? 'Status: Published' : 'Status: Draft / Hidden';
        const prevImg = document.getElementById('gallery-link-preview');
        prevImg.src = '';
        if (mediaDb) {
          try {
            const res = await mediaDb.getMediaBlobUrl(item.mediaId);
            if (res && res.url) {
              loadedUrls.push(res.url);
              prevImg.src = res.url;
            }
          } catch (e) {}
        }
        const artSel = document.getElementById('gallery-link-artwork-select');
        artSel.innerHTML = artistWorks.map(w => `<option value="${esc(w.id)}">${esc(w.id)} — ${esc(w.t)}${w.published === false ? ' [Draft]' : ''}</option>`).join('');
        if (linkModal) linkModal.style.display = 'flex';
      }

      document.getElementById('gallery-link-confirm-btn')?.addEventListener('click', async () => {
        if (!activeLinkGalleryItem || !svc) return;
        const artworkId = document.getElementById('gallery-link-artwork-select').value;
        const roleChoice = document.getElementById('gallery-link-role-select').value;
        const targetWork = svc.getArtworks().find(w => w.id === artworkId && w.artistId === draft.id);
        if (!targetWork) return;

        if (activeLinkGalleryItem.published === false && targetWork.published !== false) {
          const okUnpub = adminUi ?
            await adminUi.confirm({
              title: 'Draft gallery image',
              message: `This gallery image is Draft / Hidden, while "${targetWork.t}" is Published. Confirm linking it to this artwork?`,
              confirmLabel: 'Confirm Link',
              cancelLabel: 'Cancel'
            }) :
            window.confirm('Gallery image is Draft / Hidden. Confirm linking?');
          if (!okUnpub) return;
        }

        if (roleChoice === 'main' && (targetWork.mainMediaId || targetWork.img)) {
          const okMain = adminUi ?
            await adminUi.confirm({
              title: 'Replace existing Main Image?',
              message: `Replace the current Main Image for "${targetWork.t}" (${targetWork.id})? Artwork ID, Artist ID, Price, Availability, and Publication Status will remain unchanged.`,
              confirmLabel: 'Replace Main Image',
              cancelLabel: 'Cancel'
            }) :
            window.confirm(`Replace Main Image for ${targetWork.t}?`);
          if (!okMain) return;
        }

        try {
          const patch = {};
          if (roleChoice === 'main') {
            patch.mainMediaId = activeLinkGalleryItem.mediaId;
          } else {
            const roleLabel = roleChoice === 'wide' ? 'ภาพมุมกว้าง' : (roleChoice === 'detail' ? 'ซูมดีเทล' : 'รายละเอียดเพิ่มเติม');
            const existingExtra = Array.isArray(targetWork.additionalImages) ? targetWork.additionalImages.slice() : [];
            existingExtra.push({
              imageId: 'artx-' + Date.now() + '-' + Math.random().toString(36).slice(2, 5),
              mediaId: activeLinkGalleryItem.mediaId,
              role: roleLabel,
              displayOrder: existingExtra.length + 1,
              published: true
            });
            patch.additionalImages = existingExtra;
          }
          await svc.updateArtworkMeta(targetWork.id, patch);
          const linkedMediaId = activeLinkGalleryItem.mediaId;
          closeLinkModal();
          await renderGallery();
          if (adminUi) {
            await adminUi.showSuccess({
              title: 'Linked successfully',
              message: 'Gallery image has been linked to the existing artwork.',
              details: [{
                  label: 'Artwork',
                  value: `${targetWork.id} — ${targetWork.t}`
                },
                {
                  label: 'Media ID',
                  value: linkedMediaId
                },
                {
                  label: 'Target Role',
                  value: roleChoice === 'main' ? 'Main Image' : roleChoice
                }
              ]
            });
          }
        } catch (err) {
          if (adminUi) await adminUi.showError({
            title: 'Link failed',
            message: err.message || 'Unable to update artwork media reference.'
          });
        }
      });

      document.getElementById('gallery-file-input').addEventListener('change', async (e) => {
        const files = [...(e.target.files || [])];
        if (!files.length || !mediaDb) return;
        draft.photoGallery = draft.photoGallery || [];
        let added = 0;
        const errors = [];
        for (const file of files) {
          if (draft.photoGallery.length >= mediaDb.MAX_GALLERY_IMAGES) {
            errors.push(`Maximum ${mediaDb.MAX_GALLERY_IMAGES} gallery images per artist allowed.`);
            break;
          }
          try {
            const saved = await mediaDb.saveMedia(draft.id, file);
            pendingNewMediaIds.add(saved.mediaId);
            const maxOrder = draft.photoGallery.reduce((m, x) => Math.max(m, Number(x.displayOrder || 0)), 0);
            draft.photoGallery.push({
              imageId: 'g-' + Date.now() + '-' + Math.random().toString(36).slice(2, 6),
              mediaId: saved.mediaId,
              captionEn: '',
              captionTh: '',
              altText: saved.fileName,
              credit: '',
              displayOrder: maxOrder + 1,
              published: true
            });
            added++;
          } catch (err) {
            errors.push(`${file.name}: ${err.message || 'Upload failed'}`);
          }
        }
        if (added > 0) {
          markDirty();
          await renderGallery();
        }
        if (errors.length && added > 0) {
          showFeedback(`Added ${added} image(s), with errors: ${errors.join(' | ')}`, true);
        } else if (errors.length) {
          showFeedback(errors.join(' | '), true);
        } else if (added > 0) {
          showFeedback(`Added ${added} gallery image(s). Click "Save Artist Profile" to persist.`, false);
        }
        e.target.value = '';
      });

      // Video Links
      function renderVideos() {
        const listEl = document.getElementById('video-list');
        const vids = (draft.videoLinks || []).slice().sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
        if (!vids.length) {
          listEl.innerHTML = '<p style="font-size:13px;color:#8C8A85;margin:0;">No videos added yet.</p>';
          return;
        }
        listEl.innerHTML = vids.map((v, idx) => `
      <div class="repeat-card">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;">
          <div>
            <strong>${esc(v.titleEn || 'Untitled Video')}</strong> <span class="pill pill-off">${esc(v.provider)}</span>
            <span class="pill ${v.published !== false ? 'pill-on' : 'pill-off'}">${v.published !== false ? 'Published' : 'Draft'}</span>
            <div style="font-size:12px;color:#6b625b;margin-top:4px;">${esc(v.url)}</div>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <button type="button" class="btn btn-small" data-v-edit="${esc(v.videoId)}">Edit</button>
            <button type="button" class="btn btn-small" data-v-toggle="${esc(v.videoId)}">${v.published !== false ? 'Unpublish' : 'Publish'}</button>
            <button type="button" class="btn btn-small" data-v-preview="${idx}">Preview</button>
            <button type="button" class="btn btn-small btn-dark" data-v-del="${esc(v.videoId)}">Remove</button>
          </div>
        </div>
        <div class="v-preview-slot" data-v-slot="${idx}"></div>
      </div>
    `).join('');

        listEl.querySelectorAll('[data-v-edit]').forEach(b => {
          b.addEventListener('click', () => {
            const vid = b.getAttribute('data-v-edit');
            const target = (draft.videoLinks || []).find(v => v.videoId === vid);
            if (!target) return;
            document.getElementById('v-edit-idx').value = target.videoId;
            document.getElementById('v-title-en').value = target.titleEn || '';
            document.getElementById('v-title-th').value = target.titleTh || '';
            document.getElementById('v-url').value = target.url || '';
            document.getElementById('v-desc-en').value = target.descriptionEn || '';
            document.getElementById('v-desc-th').value = target.descriptionTh || '';
            document.getElementById('v-order').value = target.displayOrder || 1;
            document.getElementById('v-published').checked = target.published !== false;
          });
        });

        listEl.querySelectorAll('[data-v-toggle]').forEach(b => {
          b.addEventListener('click', () => {
            const vid = b.getAttribute('data-v-toggle');
            const target = (draft.videoLinks || []).find(v => v.videoId === vid);
            if (!target) return;
            target.published = target.published === false;
            markDirty();
            renderVideos();
          });
        });

        listEl.querySelectorAll('[data-v-del]').forEach(b => {
          b.addEventListener('click', () => {
            draft.videoLinks = draft.videoLinks.filter(v => v.videoId !== b.getAttribute('data-v-del'));
            markDirty();
            renderVideos();
          });
        });

        listEl.querySelectorAll('[data-v-preview]').forEach(b => {
          b.addEventListener('click', () => {
            const idx = Number(b.getAttribute('data-v-preview'));
            const v = vids[idx];
            const slot = listEl.querySelector(`[data-v-slot="${idx}"]`);
            if (!v || !slot) return;
            const parsed = videoSvc.parseVideoUrl(v.url);
            if (!parsed.valid) {
              slot.textContent = parsed.error;
              return;
            }
            slot.innerHTML = `<div class="video-preview-frame"><iframe src="${esc(parsed.embedUrl)}" title="${esc(v.titleEn || 'Video')}" allowfullscreen loading="lazy"></iframe></div>`;
          });
        });
      }

      document.getElementById('add-video-btn').addEventListener('click', () => {
        const titleEn = document.getElementById('v-title-en').value.trim();
        const titleTh = document.getElementById('v-title-th').value.trim();
        const rawUrl = document.getElementById('v-url').value.trim();
        const descEn = document.getElementById('v-desc-en').value.trim();
        const descTh = document.getElementById('v-desc-th').value.trim();
        const order = Number(document.getElementById('v-order').value || 1);
        const published = document.getElementById('v-published').checked;

        if (!titleEn) {
          showFeedback('Video Title (EN) is required.', true);
          return;
        }
        const parsed = videoSvc.parseVideoUrl(rawUrl);
        if (!parsed.valid) {
          showFeedback(parsed.error, true);
          return;
        }

        const editVid = document.getElementById('v-edit-idx').value.trim();
        draft.videoLinks = draft.videoLinks || [];
        const videoRecord = {
          videoId: editVid || ('vid-' + Date.now()),
          titleEn,
          titleTh,
          url: parsed.watchUrl,
          provider: parsed.provider,
          externalVideoId: parsed.externalVideoId,
          embedUrl: parsed.embedUrl,
          descriptionEn: descEn,
          descriptionTh: descTh,
          displayOrder: order,
          published
        };
        if (editVid) {
          draft.videoLinks = draft.videoLinks.map(v => v.videoId === editVid ? videoRecord : v);
        } else {
          draft.videoLinks.push(videoRecord);
        }
        document.getElementById('v-edit-idx').value = '';
        document.getElementById('v-title-en').value = '';
        document.getElementById('v-title-th').value = '';
        document.getElementById('v-url').value = '';
        document.getElementById('v-desc-en').value = '';
        document.getElementById('v-desc-th').value = '';
        markDirty();
        renderVideos();
        showFeedback(`Video "${titleEn}" (${parsed.provider}) validated and added.`, false);
      });

      // Career: Current Exhibitions (read-only) + Education + Exhibition History + Awards
      function renderReadonlyExhibitions() {
        const box = document.getElementById('readonly-current-exh');
        const cat = svc.getCatalog();
        const artistWorkIds = new Set(cat.artworks.filter(w => w.artistId === draft.id).map(w => w.id));
        const matched = (cat.exhibitions || []).filter(ex =>
          ex.published && ex.currentlyExhibiting &&
          (ex.artistId === draft.id || (Array.isArray(ex.artworkIds) && ex.artworkIds.some(id => artistWorkIds.has(id))))
        );
        box.innerHTML = matched.length ?
          matched.map(ex => `<div style="padding:6px 0;font-size:13px;"><strong>${esc(ex.title)}</strong> · ${esc(ex.venue)} (${esc(ex.dates)})</div>`).join('') :
          '<div style="font-size:13px;color:#8C8A85;">No currently active published exhibitions linked to this artist.</div>';
      }

      function renderCareerLists() {
        const eduEl = document.getElementById('edu-list');
        eduEl.innerHTML = (draft.educationHistory || []).map(item => `
      <div class="repeat-card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <div><strong>${esc(item.yearPeriod)}</strong> · ${esc(item.degree)} — ${esc(item.institution)} (${esc(item.country)})</div>
        <button type="button" class="btn btn-small btn-dark" data-del-edu="${esc(item.id)}">Remove</button>
      </div>
    `).join('') || '<p style="font-size:12.5px;color:#8C8A85;margin:0;">No education records added.</p>';
        eduEl.querySelectorAll('[data-del-edu]').forEach(b => b.addEventListener('click', () => {
          draft.educationHistory = draft.educationHistory.filter(x => x.id !== b.getAttribute('data-del-edu'));
          markDirty();
          renderCareerLists();
        }));

        const exhEl = document.getElementById('exh-list');
        exhEl.innerHTML = (draft.exhibitionHistory || []).map(item => `
      <div class="repeat-card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <div><strong>${esc(item.year)}</strong> · ${esc(item.name)} [${esc(item.type)}] — ${esc(item.venue)} (${esc(item.cityCountry)})</div>
        <button type="button" class="btn btn-small btn-dark" data-del-exh="${esc(item.id)}">Remove</button>
      </div>
    `).join('') || '<p style="font-size:12.5px;color:#8C8A85;margin:0;">No past exhibition records added.</p>';
        exhEl.querySelectorAll('[data-del-exh]').forEach(b => b.addEventListener('click', () => {
          draft.exhibitionHistory = draft.exhibitionHistory.filter(x => x.id !== b.getAttribute('data-del-exh'));
          markDirty();
          renderCareerLists();
        }));

        const awEl = document.getElementById('aw-list');
        awEl.innerHTML = (draft.awards || []).map(item => `
      <div class="repeat-card" style="display:flex;justify-content:space-between;align-items:center;gap:12px;">
        <div><strong>${esc(item.year)}</strong> · ${esc(item.name)} — ${esc(item.organization)}</div>
        <button type="button" class="btn btn-small btn-dark" data-del-aw="${esc(item.id)}">Remove</button>
      </div>
    `).join('') || '<p style="font-size:12.5px;color:#8C8A85;margin:0;">No awards added.</p>';
        awEl.querySelectorAll('[data-del-aw]').forEach(b => b.addEventListener('click', () => {
          draft.awards = draft.awards.filter(x => x.id !== b.getAttribute('data-del-aw'));
          markDirty();
          renderCareerLists();
        }));
      }

      document.getElementById('add-edu-btn').addEventListener('click', () => {
        const degree = document.getElementById('edu-degree').value.trim();
        const institution = document.getElementById('edu-inst').value.trim();
        if (!degree && !institution) {
          showFeedback('Degree or Institution is required.', true);
          return;
        }
        draft.educationHistory = draft.educationHistory || [];
        draft.educationHistory.push({
          id: 'edu-' + Date.now(),
          yearPeriod: document.getElementById('edu-year').value.trim(),
          degree,
          institution,
          country: document.getElementById('edu-country').value.trim(),
          description: document.getElementById('edu-desc').value.trim()
        });
        ['edu-year', 'edu-degree', 'edu-inst', 'edu-country', 'edu-desc'].forEach(id => {
          document.getElementById(id).value = '';
        });
        markDirty();
        renderCareerLists();
      });

      document.getElementById('add-exh-btn').addEventListener('click', () => {
        const name = document.getElementById('exh-name').value.trim();
        if (!name) {
          showFeedback('Exhibition Name is required.', true);
          return;
        }
        const rawUrl = document.getElementById('exh-url').value.trim();
        const safeUrl = rawUrl ? window.sanitizeExternalUrl(rawUrl) : '';
        if (rawUrl && !safeUrl) {
          showFeedback('Invalid Exhibition External URL (HTTP/HTTPS only).', true);
          return;
        }
        draft.exhibitionHistory = draft.exhibitionHistory || [];
        draft.exhibitionHistory.push({
          id: 'exhist-' + Date.now(),
          year: document.getElementById('exh-year').value.trim(),
          name,
          type: document.getElementById('exh-type').value,
          venue: document.getElementById('exh-venue').value.trim(),
          cityCountry: document.getElementById('exh-city').value.trim(),
          description: document.getElementById('exh-desc').value.trim(),
          url: safeUrl
        });
        ['exh-year', 'exh-name', 'exh-venue', 'exh-city', 'exh-url', 'exh-desc'].forEach(id => {
          document.getElementById(id).value = '';
        });
        markDirty();
        renderCareerLists();
      });

      document.getElementById('add-aw-btn').addEventListener('click', () => {
        const name = document.getElementById('aw-name').value.trim();
        if (!name) {
          showFeedback('Award Name is required.', true);
          return;
        }
        draft.awards = draft.awards || [];
        draft.awards.push({
          id: 'aw-' + Date.now(),
          year: document.getElementById('aw-year').value.trim(),
          name,
          organization: document.getElementById('aw-org').value.trim(),
          description: document.getElementById('aw-desc').value.trim()
        });
        ['aw-year', 'aw-name', 'aw-org', 'aw-desc'].forEach(id => {
          document.getElementById(id).value = '';
        });
        markDirty();
        renderCareerLists();
      });

      // Save Artist Profile
      const saveArtistBtn = document.getElementById('save-artist-btn');
      saveArtistBtn.addEventListener('click', async () => {
        if (isSavingProfile) return;
        feedbackEl.style.display = 'none';

        const pendingVideoTitle = document.getElementById('v-title-en').value.trim();
        const pendingVideoUrl = document.getElementById('v-url').value.trim();
        const pendingVideoTitleTh = document.getElementById('v-title-th').value.trim();
        const pendingVideoDescEn = document.getElementById('v-desc-en').value.trim();
        const pendingVideoDescTh = document.getElementById('v-desc-th').value.trim();
        if (pendingVideoTitle || pendingVideoUrl || pendingVideoTitleTh || pendingVideoDescEn || pendingVideoDescTh) {
          const pvTabBtn = document.querySelector('.tab-btn[data-tab="photos-videos"]');
          if (pvTabBtn) pvTabBtn.click();
          const warnMsg = 'You have unsaved video details in the Video form. Please click "+ Add / Update Video Link" to add the video (or clear the video fields) before saving the Artist Profile.';
          showFeedback(warnMsg, true);
          if (adminUi) await adminUi.showWarning({
            title: 'Unsaved video form',
            message: warnMsg
          });
          const focusTarget = pendingVideoUrl ? document.getElementById('v-url') : document.getElementById('v-title-en');
          if (focusTarget) focusTarget.focus();
          return;
        }

        const name = document.getElementById('f-name').value.trim();
        if (!name) {
          showFeedback('Artist Name (EN) is required.', true);
          if (adminUi) await adminUi.showError({
            title: 'Validation error',
            message: 'Artist Name (EN) is required.'
          });
          return;
        }
        let slug = svc.slugifyArtist(document.getElementById('f-slug').value.trim() || name, draft.id);
        const allArtists = svc.getArtists();
        const latestInStorage = allArtists.find(a => a.id === draft.id);
        if (!isNew && latestInStorage && latestInStorage.updatedAt && loadedUpdatedAt && latestInStorage.updatedAt !== loadedUpdatedAt) {
          const proceedOverwrite = adminUi ?
            await adminUi.confirm({
              title: 'Profile updated in another tab',
              message: 'This artist profile was modified in another tab since you opened it. Save and overwrite with your current changes, or cancel to reload?',
              confirmLabel: 'Overwrite & Save',
              cancelLabel: 'Cancel',
              danger: true
            }) :
            window.confirm('This artist profile was modified in another tab. Overwrite with your changes?');
          if (!proceedOverwrite) return;
        }
        const conflict = allArtists.find(a => a.id !== draft.id && (a.slug || '').toLowerCase() === slug.toLowerCase());
        if (conflict) {
          const msg = `Artist Slug "${slug}" is already in use by "${conflict.name}". Please choose a unique slug.`;
          showFeedback(msg, true);
          if (adminUi) await adminUi.showError({
            title: 'Duplicate artist slug',
            message: msg
          });
          return;
        }

        const webRaw = document.getElementById('f-web-url').value.trim();
        const igRaw = document.getElementById('f-ig-url').value.trim();
        const fbRaw = document.getElementById('f-fb-url').value.trim();
        const webUrl = webRaw ? window.sanitizeExternalUrl(webRaw) : '';
        const igUrl = igRaw ? window.sanitizeExternalUrl(igRaw) : '';
        const fbUrl = fbRaw ? window.sanitizeExternalUrl(fbRaw) : '';
        if ((webRaw && !webUrl) || (igRaw && !igUrl) || (fbRaw && !fbUrl)) {
          const msg = 'Invalid social/website URL. Only valid HTTP/HTTPS URLs are allowed.';
          showFeedback(msg, true);
          if (adminUi) await adminUi.showError({
            title: 'Invalid URL',
            message: msg
          });
          return;
        }

        isSavingProfile = true;
        if (adminUi) adminUi.setSaving(saveArtistBtn, true, 'Saving...');

        const normalizedGallery = galleryUtils ?
          galleryUtils.normalizeGalleryOrder(draft.photoGallery || []) :
          (draft.photoGallery || []);
        draft.photoGallery = normalizedGallery;

        const updatedRecord = {
          ...draft,
          name,
          nameTh: document.getElementById('f-name-th').value.trim(),
          artistNameTh: document.getElementById('f-name-th').value.trim(),
          artistAlias: document.getElementById('f-alias').value.trim(),
          slug,
          specialty: document.getElementById('f-specialty').value.trim(),
          nationality: document.getElementById('f-nationality').value.trim(),
          basedIn: document.getElementById('f-based-in').value.trim(),
          artisticStyle: document.getElementById('f-style').value.trim(),
          shortBiographyEn: document.getElementById('f-short-bio-en').value.trim(),
          shortBiographyTh: document.getElementById('f-short-bio-th').value.trim(),
          biographyEn: document.getElementById('f-bio-en').value.trim(),
          biographyTh: document.getElementById('f-bio-th').value.trim(),
          artistStatementEn: document.getElementById('f-stmt-en').value.trim(),
          artistStatementTh: document.getElementById('f-stmt-th').value.trim(),
          portraitAltEn: document.getElementById('f-portrait-alt-en').value.trim(),
          portraitAltTh: document.getElementById('f-portrait-alt-th').value.trim(),
          portraitCredit: document.getElementById('f-portrait-credit').value.trim(),
          photoGallery: normalizedGallery,
          socialLinks: {
            website: webUrl,
            instagram: igUrl,
            facebook: fbUrl
          },
          published: document.getElementById('f-published').checked,
          showInShop: document.getElementById('f-show-in-shop').checked,
          featured: document.getElementById('f-featured').checked,
          displayOrder: Number(document.getElementById('f-display-order').value || 1),
          updatedAt: new Date().toISOString()
        };

        try {
          const nextList = isNew ?
            [...allArtists, updatedRecord] :
            allArtists.map(a => a.id === draft.id ? updatedRecord : a);
          const savedCat = await svc.saveArtists(nextList);
          draft = updatedRecord;
          loadedUpdatedAt = updatedRecord.updatedAt;
          lastCommittedMedia = {
            portraitMediaId: draft.portraitMediaId || null,
            photoGallery: JSON.parse(JSON.stringify(draft.photoGallery || []))
          };
          isDirty = false;
          pendingNewMediaIds.clear();
          if (mediaDb) {
            for (const oldId of [...pendingDeleteMediaIds]) {
              try {
                await mediaDb.deleteMedia(oldId, savedCat);
              } catch (err) {}
              pendingDeleteMediaIds.delete(oldId);
            }
          }
          document.getElementById('f-slug').value = slug;
          document.getElementById('f-updated-at').textContent = updatedRecord.updatedAt;
          isNew = false;
          document.getElementById('form-page-heading').textContent = `Edit Profile — ${updatedRecord.name}`;
          document.title = `Edit Profile — ${updatedRecord.name} — The Space Admin`;
          updatePreviewHref();
          await renderGallery();
          const totalGal = normalizedGallery.length;
          const pubGal = normalizedGallery.filter(g => g.published !== false).length;
          const hiddenGal = totalGal - pubGal;
          showFeedback(`Artist Profile "${updatedRecord.name}" saved successfully.`, false);
          if (adminUi) {
            await adminUi.showSuccess({
              title: 'Saved successfully',
              message: 'Artist profile and media have been saved successfully.',
              details: [{
                  label: 'Artist Name',
                  value: updatedRecord.name
                },
                {
                  label: 'Gallery Images',
                  value: totalGal
                },
                {
                  label: 'Published Images',
                  value: pubGal
                },
                {
                  label: 'Hidden Images',
                  value: hiddenGal
                }
              ]
            });
          }
        } catch (err) {
          const hadPendingNew = pendingNewMediaIds.size > 0;
          await cleanupPendingNewMedia();
          pendingDeleteMediaIds.clear();
          draft.portraitMediaId = lastCommittedMedia.portraitMediaId;
          draft.photoGallery = JSON.parse(JSON.stringify(lastCommittedMedia.photoGallery));
          await renderPortrait();
          await renderGallery();
          const errMsg = `Save failed: ${err.message || 'Storage error'}. Existing data and previous images were preserved.`;
          showFeedback(errMsg, true);
          if (adminUi) {
            await adminUi.showError({
              title: 'Save failed',
              message: errMsg,
              details: hadPendingNew ? 'Unsaved newly uploaded media were rolled back. Please re-select new images if you retry.' : undefined
            });
          }
        } finally {
          isSavingProfile = false;
          if (adminUi) adminUi.setSaving(saveArtistBtn, false);
        }
      });

      window.addEventListener('beforeunload', () => {
        while (loadedUrls.length && mediaDb) {
          mediaDb.revokeUrl(loadedUrls.pop());
        }
      });

      await renderPortrait();
      await renderGallery();
      renderVideos();
      renderReadonlyExhibitions();
      renderCareerLists();
    });
  </script>
<?= $this->endSection() ?>
