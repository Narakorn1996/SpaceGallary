<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Arts - The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/admin/css/admin-style.css">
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

    .status-pill {
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
      display: inline-block;
    }

    .status-avail {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .status-sold {
      background: #FFEBEE;
      color: #C62828;
    }

    .status-reserved {
      background: #FFF8E1;
      color: #F57F17;
    }

    @media (max-width: 768px) {
      .content {
        padding: 12px !important;
      }

      .form-container {
        padding: 14px !important;
      }

      .content,
      .form-container,
      .form-container .grid-2>*,
      #art-editor-form div {
        min-width: 0 !important;
        max-width: 100%;
        box-sizing: border-box;
      }

      #art-editor-form div[style*="grid-template-columns"] {
        grid-template-columns: 1fr !important;
      }

      #art-editor-form input,
      #art-editor-form select,
      #art-editor-form textarea,
      #art-editor-form label,
      #art-editor-form label span {
        max-width: 100%;
        min-width: 0 !important;
        box-sizing: border-box;
        overflow-wrap: anywhere;
      }

      #art-editor-form input[type="file"] {
        width: 100% !important;
        flex: 1 1 100% !important;
      }
    }
  </style>
  <script src="../assets/js/data.js"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/admin/js/admin-main.js" defer></script>
</head>

<body>
  <div class="sidebar">
    <div style="display:flex;align-items:center;margin-bottom:28px;">
      <div class="brand-mark"></div>
      <h2 style="margin:0;font-family:'Cormorant Garamond',serif;font-size:22px;letter-spacing:0.12em;">THE SPACE<br><small style="font-family:'Inter',sans-serif;font-size:10px;color:#8C8A85;letter-spacing:0.15em;">ADMIN PANEL</small></h2>
    </div>
    <a href="dashboard.html">ภาพรวม (Dashboard)</a>
    <a href="manage-arts.html" class="active">จัดการงานศิลปะ (Arts)</a>
    <a href="manage-customers.html">ข้อมูลลูกค้า & นักสะสม (Customers)</a>
    <a href="website-settings.html">ตั้งค่าเว็บไซต์ (Website Settings)</a>
    <a href="../wine.html" target="_blank">พอร์ตโฟลิโอไวน์ (Wine Cellar) ↗</a>
    <a href="../index.html" class="back-link">← กลับไปหน้าร้านค้า (FrontEnd)</a>
  </div>

  <div class="content">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:24px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">รายการผลงานศิลปะทั้งหมด (Artworks Inventory)</h3>
        <span style="font-size:13px;color:#8C8A85;">ศิลปินหลัก: นรงค์ชัย ประทุมมาตย์ (Narongchai Pratummat)</span>
      </div>
      <a href="#art-form-section" class="btn" style="text-decoration:none;">+ เพิ่มผลงานใหม่</a>
    </div>

    <!-- Artworks Inventory Table (Loaded dynamically from data.js) -->
    <div style="overflow-x:auto;max-width:100%;">
      <table>
        <thead>
          <tr>
            <th>ภาพ</th>
            <th>รหัส</th>
            <th>ชื่อภาพ (อังกฤษ / ไทย)</th>
            <th>ศิลปิน (Artist)</th>
            <th>ซีรีส์ (Theme)</th>
            <th>เทคนิค & ขนาด</th>
            <th>ปีสร้าง</th>
            <th>ราคา (USD)</th>
            <th>สถานะ / เผยแพร่</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody id="artsInventoryBody"></tbody>
      </table>
    </div>

    <!-- Art Editor Form Section -->
    <div id="art-form-section" style="margin-top: 48px;">
      <h3 style="border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;">เพิ่ม / แก้ไข ข้อมูลงานศิลปะ (Art Editor)</h3>
      <div class="form-container">
        <form id="art-editor-form">
          <div class="grid-2">
            <!-- Left Column -->
            <div>
              <input type="hidden" id="art-edit-id" value="">
              <label>ศิลปินเจ้าของผลงาน (Artist):</label>
              <select id="art-artist"></select>

              <label>ชื่องานศิลปะ (ภาษาอังกฤษ):</label>
              <input type="text" id="art-title" placeholder="เช่น Silence in Red">

              <label>ชื่องานศิลปะ (ภาษาไทย):</label>
              <input type="text" id="art-title-th" placeholder="เช่น ความเงียบในสีแดง">

              <label>เทคนิค & สื่อ (Medium):</label>
              <input type="text" id="art-medium" placeholder="เช่น Acrylic on canvas">

              <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div>
                  <label>ขนาด (Dimensions):</label>
                  <input type="text" id="art-size" placeholder="เช่น 130 × 150 cm">
                </div>
                <div>
                  <label>ปีที่สร้าง (Year):</label>
                  <input type="text" id="art-year" placeholder="เช่น 2567 BE (2024)">
                </div>
              </div>

              <label>รายละเอียดผลงาน (Description & Curatorial Notes):</label>
              <textarea id="art-description" rows="4" placeholder="เล่าเรื่องราว ปรัชญา และเทคนิคการสร้างสรรค์ของภาพ"></textarea>

              <label>ภาพหลักของผลงาน (Main Artwork Image):</label>
              <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:6px;">
                <div id="art-main-preview-box" style="width:96px;height:96px;border:2px dashed #ddd5c6;border-radius:4px;background:#FAF8F3;display:flex;align-items:center;justify-content:center;font-size:11.5px;color:#8C8A85;overflow:hidden;flex-shrink:0;">ภาพหลัก</div>
                <div style="flex:1;min-width:180px;">
                  <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:6px;">
                    <input type="file" id="art-main-file" accept="image/jpeg,image/png,image/webp" style="margin-bottom:0;flex:1;min-width:160px;">
                    <button type="button" id="art-main-select-gallery-btn" class="btn btn-small" style="background:#4A2E22;">Select from Artist Gallery</button>
                  </div>
                  <div><button type="button" id="art-main-remove-btn" class="btn btn-small btn-dark" style="display:none;">ลบภาพหลัก</button></div>
                  <div style="font-size:11.5px;color:#8C8A85;margin-top:4px;">รองรับ JPEG, PNG, WebP (ไม่เกิน 5 MB) หรือเลือกจาก Artist Photo Gallery</div>
                </div>
              </div>

              <label style="margin-top:14px;">ภาพเพิ่มเติม (มุมกว้าง / ซูมดีเทล):</label>
              <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                <input type="file" id="art-extra-files" multiple accept="image/jpeg,image/png,image/webp" style="margin-bottom:0;flex:1;min-width:160px;">
                <button type="button" id="art-extra-select-gallery-btn" class="btn btn-small" style="background:#4A2E22;">Select from Artist Gallery</button>
              </div>
              <div id="art-extra-list" style="display:flex;flex-direction:column;gap:8px;margin-top:8px;"></div>
            </div>

            <!-- Right Column -->
            <div>
              <label>ลิงก์ YouTube (วิดีโอเล่าเรื่องราวของศิลปิน):</label>
              <input type="url" placeholder="https://www.youtube.com/watch?v=nvzstBoLmDU">

              <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                <div>
                  <label>กลุ่มผลงาน (Series / Theme):</label>
                  <select id="art-theme">
                    <option value="">— ไม่ระบุ (None) —</option>
                    <option>Nightfall</option>
                    <option>Forest of Lotuses</option>
                    <option>Wetland of Love</option>
                    <option>Golden Forest</option>
                    <option>Silent Mountain</option>
                    <option>Material &amp; Form</option>
                    <option>Lanna Geometry</option>
                    <option>Contemporary</option>
                  </select>
                </div>
                <div>
                  <label>สถานะงาน:</label>
                  <select id="art-status">
                    <option value="Available">Available (พร้อมขาย)</option>
                    <option value="Reserved">Reserved (ติดจอง)</option>
                    <option value="Sold">Sold (ขายแล้ว)</option>
                  </select>
                </div>
              </div>

              <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 15px;">
                <div>
                  <label>ราคาจำหน่าย (USD หรือ TBC):</label>
                  <input type="text" id="art-price" placeholder="เช่น 2500 หรือ TBC (Price on request)">
                </div>
                <div>
                  <label>เผยแพร่ / แสดงใน Shop:</label>
                  <div style="display:flex;gap:14px;padding-top:10px;font-size:13px;">
                    <label style="display:flex;align-items:center;gap:6px;margin:0;cursor:pointer;"><input type="checkbox" id="art-published" checked style="width:auto;margin:0;"> Published</label>
                    <label style="display:flex;align-items:center;gap:6px;margin:0;cursor:pointer;"><input type="checkbox" id="art-show-in-shop" checked style="width:auto;margin:0;"> Show in Shop</label>
                  </div>
                </div>
              </div>
              <div id="art-form-feedback" style="margin-top:10px;font-size:13px;display:none;padding:10px 12px;border-radius:4px;"></div>

              <label>คำค้นหา (Hashtags):</label>
              <input type="text" placeholder="#สัตว์ป่า, #กวาง, #บัว, #ค่ำคืน, #อะคริลิก">

              <div style="background: #FAF8F3; padding: 15px; border: 1px solid #ddd5c6; border-radius: 4px; margin-top: 16px;" id="art-video-settings-box">
                <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 6px; color: #4A2E22;">Artwork Video (YouTube Watch, youtu.be, YouTube Shorts, Vimeo)</div>
                <div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 12px;">
                  <div>
                    <label for="art-video-url">Video URL (HTTPS):</label>
                    <input type="url" id="art-video-url" placeholder="https://www.youtube.com/watch?v=... หรือ https://www.youtube.com/shorts/...">
                  </div>
                  <div>
                    <label for="art-video-title">Video Title (Optional):</label>
                    <input type="text" id="art-video-title" placeholder="เช่น Artist Studio Story">
                  </div>
                </div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:8px;">
                  <button type="button" id="art-preview-video-btn" class="btn btn-dark" style="padding:7px 12px;font-size:12px;">Preview Video</button>
                  <button type="button" id="art-clear-video-btn" class="btn btn-dark" style="padding:7px 12px;font-size:12px;background:#fff;color:#8E2B26;border:1px solid #cfc5b3;">Remove Video</button>
                </div>
                <div id="art-video-feedback" style="margin-top:8px;font-size:12.5px;display:none;"></div>
                <div id="art-video-preview-box" style="margin-top:10px;display:none;"></div>
              </div>

              <div style="background: #FAF8F3; padding: 15px; border: 1px solid #ddd5c6; border-radius: 4px; margin-top: 24px;">
                <label style="margin: 0; color: #9C4A24; display: flex; align-items: center; gap: 10px; cursor: pointer;">
                  <input type="checkbox" id="send-email-checkbox" checked style="width: 18px; height: 18px; margin: 0;">
                  <span>ส่งอีเมลแนะนำผลงานชิ้นนี้ให้ "ลูกค้าและนักสะสม VIP" ทันทีที่เผยแพร่</span>
                </label>
              </div>
            </div>
          </div>

          <div style="margin-top: 30px; border-top: 1px solid #ddd5c6; padding-top: 20px; text-align: right; display:flex; gap:12px; justify-content:flex-end; flex-wrap:wrap;">
            <button type="button" id="reset-art-form-btn" class="btn btn-dark">+ ล้างฟอร์ม / เพิ่มผลงานใหม่</button>
            <button type="button" id="save-art-catalog-btn" class="btn">บันทึก &amp; เผยแพร่</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Artist Gallery Picker Modal -->
  <div id="art-gallery-picker-modal" style="display:none;position:fixed;inset:0;background:rgba(30,30,30,0.55);z-index:9990;align-items:center;justify-content:center;padding:16px;" role="dialog" aria-modal="true" aria-labelledby="art-gallery-picker-title">
    <div style="background:#FAF8F3;border:1px solid #cfc5b3;border-radius:6px;max-width:640px;width:100%;max-height:calc(100vh - 32px);overflow-y:auto;padding:22px;box-shadow:0 18px 42px rgba(0,0,0,0.22);">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;gap:10px;">
        <h3 id="art-gallery-picker-title" style="margin:0;font-size:18px;color:#4A2E22;">Select from Artist Gallery</h3>
        <button type="button" id="art-gallery-picker-close" style="background:none;border:none;font-size:20px;cursor:pointer;color:#6b625b;">×</button>
      </div>
      <div id="art-gallery-picker-subtitle" style="font-size:12.5px;color:#6b625b;margin-bottom:14px;"></div>
      <div id="art-gallery-picker-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:12px;"></div>
      <div style="text-align:right;margin-top:16px;">
        <button type="button" id="art-gallery-picker-cancel" class="btn btn-dark btn-small">Close</button>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const svc = window.THE_SPACE_CATALOG_SERVICE;
      const esc = window.escapeHtml || (s => String(s ?? ''));
      const tbody = document.getElementById('artsInventoryBody');
      const artistSel = document.getElementById('art-artist');
      const feedbackEl = document.getElementById('art-form-feedback');

      function populateArtistSelect() {
        if (!svc || !artistSel) return;
        const artists = svc.getArtists();
        artistSel.innerHTML = artists.map(a => `<option value="${esc(a.id)}">${esc(a.name)}</option>`).join('');
      }

      function formatAdminPrice(p) {
        if (p === 'TBC' || p === null || p === undefined || p === '') return 'Price on request';
        if (typeof window.formatUSD === 'function') return window.formatUSD(p);
        const n = Number(p);
        return Number.isFinite(n) && n > 0 ? '$' + n.toLocaleString('en-US', {
          minimumFractionDigits: 2,
          maximumFractionDigits: 2
        }) : 'Price on request';
      }

      const mediaDb = window.THE_SPACE_MEDIA_DB;
      const adminUi = window.THE_SPACE_ADMIN_UI;
      const loadedArtUrls = [];
      const MISSING_ART_SVG = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"><rect width="120" height="120" fill="#FAF8F3"/><rect x="6" y="6" width="108" height="108" fill="none" stroke="#DDD5C6" stroke-width="2"/><text x="60" y="56" text-anchor="middle" font-family="Inter,sans-serif" font-size="10" fill="#8C8A85">Image</text><text x="60" y="70" text-anchor="middle" font-family="Inter,sans-serif" font-size="10" fill="#8C8A85">unavailable</text></svg>'
      );
      let draftMainMediaId = null;
      let draftAdditionalImages = [];
      let draftCurrentImgFallback = '';
      let lastSelectedArtistId = artistSel ? artistSel.value : 'art-narongchai';
      let isArtDirty = false;
      let isSavingArt = false;
      const pendingNewArtMediaIds = new Set();
      const pendingDeleteArtMediaIds = new Set();

      window.addEventListener('beforeunload', (e) => {
        if (isArtDirty) {
          e.preventDefault();
          e.returnValue = '';
        }
      });
      ['art-title', 'art-title-th', 'art-medium', 'art-size', 'art-year', 'art-description', 'art-theme', 'art-status', 'art-price', 'art-artist', 'art-published', 'art-show-in-shop', 'art-video-url', 'art-video-title'].forEach(fid => {
        const el = document.getElementById(fid);
        if (el) el.addEventListener('change', () => {
          isArtDirty = true;
        });
      });

      if (artistSel) {
        artistSel.addEventListener('change', async () => {
          const newArtistId = artistSel.value;
          const prevArtistId = lastSelectedArtistId;
          lastSelectedArtistId = newArtistId;
          if (!prevArtistId || prevArtistId === newArtistId || !svc) return;
          const prevArtist = svc.getArtists().find(a => a.id === prevArtistId);
          const prevMediaSet = new Set(
            ((prevArtist && prevArtist.photoGallery) || []).map(g => g.mediaId).filter(Boolean)
          );
          const hasMainFromPrev = draftMainMediaId && prevMediaSet.has(draftMainMediaId);
          const hasExtraFromPrev = (draftAdditionalImages || []).some(ex => ex && ex.mediaId && prevMediaSet.has(ex.mediaId));
          if (hasMainFromPrev || hasExtraFromPrev) {
            const clearPrev = adminUi ?
              await adminUi.confirm({
                title: 'Artist changed — gallery media from previous artist',
                message: `Selected image(s) belong to ${prevArtist ? prevArtist.name : 'the previous artist'}'s gallery. Clear those media references for the new artist?`,
                confirmLabel: 'Clear previous media',
                cancelLabel: 'Keep selected',
                danger: true
              }) :
              window.confirm('Selected image(s) belong to the previous artist. Clear them?');
            if (clearPrev) {
              if (hasMainFromPrev) draftMainMediaId = null;
              if (hasExtraFromPrev) draftAdditionalImages = draftAdditionalImages.filter(ex => !prevMediaSet.has(ex.mediaId));
              await renderMainPreview();
              await renderExtraImages();
            }
          }
        });
      }

      function revokeArtUrls() {
        while (loadedArtUrls.length) {
          const u = loadedArtUrls.pop();
          if (mediaDb && typeof mediaDb.revokeUrl === 'function') mediaDb.revokeUrl(u);
          else try {
            URL.revokeObjectURL(u);
          } catch (e) {}
        }
      }

      async function renderMainPreview() {
        const box = document.getElementById('art-main-preview-box');
        const rmBtn = document.getElementById('art-main-remove-btn');
        if (!box) return;
        box.innerHTML = '';
        if (draftMainMediaId && mediaDb) {
          try {
            const res = await mediaDb.getMediaBlobUrl(draftMainMediaId);
            if (res && res.url) {
              loadedArtUrls.push(res.url);
              const img = document.createElement('img');
              img.src = res.url;
              img.alt = 'Main artwork preview';
              img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
              box.appendChild(img);
              if (rmBtn) rmBtn.style.display = 'inline-block';
              return;
            }
          } catch (e) {}
          const missImg = document.createElement('img');
          missImg.src = MISSING_ART_SVG;
          missImg.alt = 'Image unavailable';
          missImg.style.cssText = 'width:100%;height:100%;object-fit:contain;display:block;';
          box.appendChild(missImg);
          if (rmBtn) rmBtn.style.display = 'inline-block';
          return;
        }
        if (draftCurrentImgFallback) {
          const img = document.createElement('img');
          img.src = draftCurrentImgFallback;
          img.alt = 'Existing artwork preview';
          img.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
          box.appendChild(img);
          if (rmBtn) rmBtn.style.display = 'none';
          return;
        }
        box.textContent = 'ภาพหลัก';
        if (rmBtn) rmBtn.style.display = 'none';
      }

      async function renderExtraImages() {
        const listEl = document.getElementById('art-extra-list');
        if (!listEl) return;
        const items = (draftAdditionalImages || []).slice().sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
        if (!items.length) {
          listEl.innerHTML = '';
          return;
        }
        listEl.innerHTML = items.map((ex, idx) => `
          <div style="display:flex;gap:10px;align-items:center;border:1px solid #e2ddd2;background:#FAF8F3;padding:8px;border-radius:4px;flex-wrap:wrap;">
            <img data-ex-media="${esc(ex.mediaId)}" alt="${esc(ex.role || '')}" style="width:54px;height:54px;object-fit:cover;border-radius:3px;border:1px solid #ddd;background:#fff;">
            <select data-ex-role="${esc(ex.imageId)}" style="padding:5px;border:1px solid #cfc5b3;border-radius:4px;font-size:12px;">
              <option value="ภาพมุมกว้าง" ${ex.role === 'ภาพมุมกว้าง' ? 'selected' : ''}>ภาพมุมกว้าง</option>
              <option value="ซูมดีเทล" ${ex.role === 'ซูมดีเทล' ? 'selected' : ''}>ซูมดีเทล</option>
              <option value="รายละเอียดเพิ่มเติม" ${ex.role === 'รายละเอียดเพิ่มเติม' ? 'selected' : ''}>รายละเอียดเพิ่มเติม</option>
            </select>
            <input type="number" min="1" value="${Number(ex.displayOrder || idx + 1)}" data-ex-order="${esc(ex.imageId)}" style="width:56px;padding:5px;border:1px solid #cfc5b3;border-radius:4px;font-size:12px;" title="Display Order">
            <label style="font-size:12px;display:flex;align-items:center;gap:4px;"><input type="checkbox" data-ex-pub="${esc(ex.imageId)}" ${ex.published !== false ? 'checked' : ''} style="width:auto;margin:0;"> Published</label>
            <label class="btn btn-small" style="margin:0;cursor:pointer;background:#4E6B3A;">Replace<input type="file" accept="image/jpeg,image/png,image/webp" data-ex-rep="${esc(ex.imageId)}" style="display:none;"></label>
            <button type="button" class="btn btn-small btn-dark" data-ex-del="${esc(ex.imageId)}">Remove</button>
          </div>
        `).join('');

        await Promise.all(items.map(async (ex) => {
          const img = listEl.querySelector(`img[data-ex-media="${ex.mediaId}"]`);
          if (!img || !ex.mediaId || !mediaDb) return;
          try {
            const res = await mediaDb.getMediaBlobUrl(ex.mediaId);
            if (res && res.url && img.isConnected) {
              loadedArtUrls.push(res.url);
              img.src = res.url;
            } else if (img.isConnected) {
              img.src = MISSING_ART_SVG;
            }
          } catch (e) {
            if (img.isConnected) img.src = MISSING_ART_SVG;
          }
        }));

        listEl.querySelectorAll('[data-ex-role]').forEach(sel => {
          sel.addEventListener('change', () => {
            const item = draftAdditionalImages.find(x => x.imageId === sel.getAttribute('data-ex-role'));
            if (item) item.role = sel.value;
          });
        });
        listEl.querySelectorAll('[data-ex-order]').forEach(inp => {
          inp.addEventListener('change', () => {
            const id = inp.getAttribute('data-ex-order');
            const val = Math.max(1, Number(inp.value || 1));
            const utils = window.THE_SPACE_GALLERY_UTILS;
            if (utils && typeof utils.setGalleryItemOrder === 'function') {
              draftAdditionalImages = utils.setGalleryItemOrder(draftAdditionalImages, id, val);
            } else {
              const item = draftAdditionalImages.find(x => x.imageId === id);
              if (item) item.displayOrder = val;
            }
            isArtDirty = true;
            renderExtraImages();
          });
        });
        listEl.querySelectorAll('[data-ex-pub]').forEach(cb => {
          cb.addEventListener('change', () => {
            const item = draftAdditionalImages.find(x => x.imageId === cb.getAttribute('data-ex-pub'));
            if (item) item.published = cb.checked;
          });
        });
        listEl.querySelectorAll('[data-ex-del]').forEach(btn => {
          btn.addEventListener('click', async () => {
            const id = btn.getAttribute('data-ex-del');
            const ok = adminUi ?
              await adminUi.confirm({
                title: 'ลบภาพเพิ่มเติม?',
                message: 'ยืนยันการลบภาพเพิ่มเติมรายการนี้ออกจากแบบร่างผลงาน?',
                confirmLabel: 'ลบภาพ',
                cancelLabel: 'ยกเลิก',
                danger: true
              }) :
              window.confirm('ยืนยันการลบภาพเพิ่มเติมนี้?');
            if (!ok) return;
            const targetItem = draftAdditionalImages.find(x => x.imageId === id);
            if (targetItem && targetItem.mediaId && !pendingNewArtMediaIds.has(targetItem.mediaId)) {
              pendingDeleteArtMediaIds.add(targetItem.mediaId);
            }
            draftAdditionalImages = draftAdditionalImages.filter(x => x.imageId !== id);
            const utils = window.THE_SPACE_GALLERY_UTILS;
            if (utils && typeof utils.normalizeGalleryOrder === 'function') {
              draftAdditionalImages = utils.normalizeGalleryOrder(draftAdditionalImages);
            }
            isArtDirty = true;
            renderExtraImages();
          });
        });
        listEl.querySelectorAll('[data-ex-rep]').forEach(inp => {
          inp.addEventListener('change', async (e) => {
            const file = e.target.files && e.target.files[0];
            const item = draftAdditionalImages.find(x => x.imageId === inp.getAttribute('data-ex-rep'));
            if (!file || !item || !mediaDb) return;
            const oldMid = item.mediaId;
            try {
              const saved = await mediaDb.saveMedia(artistSel ? artistSel.value : 'art-custom', file);
              pendingNewArtMediaIds.add(saved.mediaId);
              if (oldMid && oldMid !== saved.mediaId && !pendingNewArtMediaIds.has(oldMid)) {
                pendingDeleteArtMediaIds.add(oldMid);
              }
              item.mediaId = saved.mediaId;
              await renderExtraImages();
            } catch (err) {
              showArtFeedback(err.message || 'ไม่สามารถอัปโหลดภาพทดแทนได้', true);
            } finally {
              e.target.value = '';
            }
          });
        });
      }

      document.getElementById('art-main-file').addEventListener('change', async (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file || !mediaDb) return;
        try {
          const aid = (document.getElementById('art-edit-id').value.trim()) || (artistSel ? artistSel.value : 'art-custom');
          const oldMain = draftMainMediaId;
          const saved = await mediaDb.saveMedia(aid, file);
          pendingNewArtMediaIds.add(saved.mediaId);
          if (oldMain && oldMain !== saved.mediaId && !pendingNewArtMediaIds.has(oldMain)) {
            pendingDeleteArtMediaIds.add(oldMain);
          }
          draftMainMediaId = saved.mediaId;
          await renderMainPreview();
          showArtFeedback(`อัปโหลดภาพหลัก "${saved.fileName}" แล้ว กด "บันทึก & เผยแพร่" เพื่อจัดเก็บ`, false);
        } catch (err) {
          showArtFeedback(err.message || 'ไม่สามารถอัปโหลดภาพหลักได้', true);
          if (adminUi) await adminUi.showError({
            title: 'Upload failed',
            message: err.message || 'ไม่สามารถอัปโหลดภาพหลักได้'
          });
        } finally {
          e.target.value = '';
        }
      });

      document.getElementById('art-main-remove-btn').addEventListener('click', async () => {
        if (!draftMainMediaId) return;
        const ok = adminUi ?
          await adminUi.confirm({
            title: 'ลบภาพหลัก?',
            message: 'ยืนยันการลบภาพหลักออกจากแบบร่างผลงาน?',
            confirmLabel: 'ลบภาพหลัก',
            cancelLabel: 'ยกเลิก',
            danger: true
          }) :
          window.confirm('ยืนยันการลบภาพหลัก?');
        if (!ok) return;
        if (!pendingNewArtMediaIds.has(draftMainMediaId)) {
          pendingDeleteArtMediaIds.add(draftMainMediaId);
        }
        draftMainMediaId = null;
        isArtDirty = true;
        await renderMainPreview();
      });

      document.getElementById('art-extra-files').addEventListener('change', async (e) => {
        const files = [...(e.target.files || [])];
        if (!files.length || !mediaDb) return;
        const aid = (document.getElementById('art-edit-id').value.trim()) || (artistSel ? artistSel.value : 'art-custom');
        const roles = ['ภาพมุมกว้าง', 'ซูมดีเทล', 'รายละเอียดเพิ่มเติม'];
        const errs = [];
        let added = 0;
        for (const f of files) {
          try {
            const saved = await mediaDb.saveMedia(aid, f);
            pendingNewArtMediaIds.add(saved.mediaId);
            const idx = draftAdditionalImages.length;
            draftAdditionalImages.push({
              imageId: 'artx-' + Date.now() + '-' + Math.random().toString(36).slice(2, 5),
              mediaId: saved.mediaId,
              role: roles[Math.min(idx, roles.length - 1)],
              displayOrder: idx + 1,
              published: true
            });
            added++;
          } catch (err) {
            errs.push(`${f.name}: ${err.message}`);
          }
        }
        await renderExtraImages();
        if (errs.length) {
          showArtFeedback(errs.join(' | '), true);
          if (adminUi) await adminUi.showError({
            title: 'Upload failed',
            message: errs.join(' | ')
          });
        } else if (added) showArtFeedback(`เพิ่มภาพเพิ่มเติม ${added} ภาพแล้ว กด "บันทึก & เผยแพร่" เพื่อจัดเก็บ`, false);
        e.target.value = '';
      });

      function resetArtForm() {
        document.getElementById('art-edit-id').value = '';
        document.getElementById('art-title').value = '';
        document.getElementById('art-title-th').value = '';
        document.getElementById('art-medium').value = '';
        document.getElementById('art-size').value = '';
        document.getElementById('art-year').value = '';
        if (document.getElementById('art-theme')) document.getElementById('art-theme').value = '';
        if (document.getElementById('art-description')) document.getElementById('art-description').value = '';
        document.getElementById('art-status').value = 'Available';
        document.getElementById('art-price').value = 'TBC';
        document.getElementById('art-published').checked = true;
        document.getElementById('art-show-in-shop').checked = true;
        if (document.getElementById('art-video-url')) document.getElementById('art-video-url').value = '';
        if (document.getElementById('art-video-title')) document.getElementById('art-video-title').value = '';
        if (document.getElementById('art-video-preview-box')) {
          document.getElementById('art-video-preview-box').innerHTML = '';
          document.getElementById('art-video-preview-box').style.display = 'none';
        }
        if (document.getElementById('art-video-feedback')) document.getElementById('art-video-feedback').style.display = 'none';
        draftMainMediaId = null;
        draftAdditionalImages = [];
        draftCurrentImgFallback = '';
        isArtDirty = false;
        renderMainPreview();
        renderExtraImages();
      }
      document.getElementById('reset-art-form-btn').addEventListener('click', async () => {
        if (isArtDirty && adminUi) {
          const ok = await adminUi.confirm({
            title: 'ล้างข้อมูลที่ยังไม่บันทึก?',
            message: 'คุณมีข้อมูลที่แก้ไขค้างไว้ ยืนยันการล้างฟอร์มหรือไม่?',
            confirmLabel: 'ล้างฟอร์ม',
            cancelLabel: 'ยกเลิก',
            danger: true
          });
          if (!ok) return;
        }
        if (mediaDb && svc) {
          const curCat = svc.getCatalog();
          for (const mid of [...pendingNewArtMediaIds]) {
            try {
              await mediaDb.deleteMedia(mid, curCat);
            } catch (e) {}
            pendingNewArtMediaIds.delete(mid);
          }
        }
        pendingDeleteArtMediaIds.clear();
        resetArtForm();
      });

      function renderArtsTable() {
        revokeArtUrls();
        const list = svc ? svc.getArtworks() : (typeof works !== 'undefined' ? works : []);
        tbody.innerHTML = list.map(w => `
          <tr>
            <td style="width:50px;"><img src="${w.img}" ${w.mainMediaId ? `data-art-media="${esc(w.mainMediaId)}"` : ''} style="width:48px;height:48px;object-fit:cover;border-radius:3px;border:1px solid #ddd;"></td>
            <td style="font-weight:600;">${esc(w.id)}</td>
            <td><strong>${esc(w.t)}</strong><br><small style="color:#777;">${esc(w.th || '')}</small></td>
            <td>${esc(w.artistName || 'Narongchai Pratummat')}</td>
            <td>${esc(w.ser || '')}</td>
            <td><small>${esc(w.tech || '')}<br>${esc(w.s || '')}</small></td>
            <td>${esc(w.y || '')}</td>
            <td style="font-weight:600;">${esc(formatAdminPrice(w.p))}</td>
            <td>
              <span class="status-pill ${w.st === 'Available' ? 'status-avail' : (w.st === 'Sold' ? 'status-sold' : 'status-reserved')}">${esc(w.st)}</span>
              <div style="font-size:11px;color:#6b625b;margin-top:4px;">${w.published === false ? 'Draft' : 'Published'} · ${w.showInShop === false ? 'Hidden' : 'Shop'}</div>
            </td>
            <td>
              <button type="button" class="btn btn-small" onclick="populateEditForm('${esc(w.id)}')">แก้ไข</button>
              <a href="/shop.html" target="_blank" class="btn btn-small btn-dark" style="text-decoration:none;">ดูบนเว็บ</a>
            </td>
          </tr>
        `).join('');
        if (mediaDb) {
          tbody.querySelectorAll('img[data-art-media]').forEach(async (img) => {
            try {
              const res = await mediaDb.getMediaBlobUrl(img.getAttribute('data-art-media'));
              if (!img.isConnected) return;
              if (res && res.url) {
                loadedArtUrls.push(res.url);
                img.src = res.url;
              } else {
                img.src = MISSING_ART_SVG;
              }
            } catch (e) {
              if (img.isConnected) img.src = MISSING_ART_SVG;
            }
          });
        }
      }

      window.populateEditForm = function(id) {
        const list = svc ? svc.getArtworks() : (typeof works !== 'undefined' ? works : []);
        const w = list.find(x => x.id === id);
        if (!w) return;
        document.getElementById('art-edit-id').value = w.id;
        if (artistSel && w.artistId) {
          artistSel.value = w.artistId;
          lastSelectedArtistId = w.artistId;
        }
        document.getElementById('art-title').value = w.t || '';
        document.getElementById('art-title-th').value = w.th || '';
        document.getElementById('art-medium').value = w.tech || '';
        document.getElementById('art-size').value = w.s || '';
        document.getElementById('art-year').value = w.y || '';
        if (document.getElementById('art-description')) document.getElementById('art-description').value = w.desc || '';
        const themeSel = document.getElementById('art-theme');
        if (themeSel) {
          if (w.ser) {
            if (![...themeSel.options].some(o => o.value === w.ser || o.text === w.ser)) {
              const opt = document.createElement('option');
              opt.value = w.ser;
              opt.textContent = w.ser;
              themeSel.appendChild(opt);
            }
            themeSel.value = w.ser;
          } else {
            themeSel.value = '';
          }
        }
        isArtDirty = false;
        document.getElementById('art-status').value = w.st || 'Available';
        document.getElementById('art-price').value = w.p === 'TBC' ? 'TBC' : String(w.p ?? 'TBC');
        document.getElementById('art-published').checked = w.published !== false;
        document.getElementById('art-show-in-shop').checked = w.showInShop !== false;
        if (document.getElementById('art-video-url')) document.getElementById('art-video-url').value = w.video || '';
        if (document.getElementById('art-video-title')) document.getElementById('art-video-title').value = w.videoTitle || '';
        if (document.getElementById('art-video-preview-box')) {
          document.getElementById('art-video-preview-box').innerHTML = '';
          document.getElementById('art-video-preview-box').style.display = 'none';
        }
        if (document.getElementById('art-video-feedback')) document.getElementById('art-video-feedback').style.display = 'none';
        draftMainMediaId = w.mainMediaId || null;
        draftAdditionalImages = Array.isArray(w.additionalImages) ? JSON.parse(JSON.stringify(w.additionalImages)) : [];
        draftCurrentImgFallback = w.img || '';
        renderMainPreview();
        renderExtraImages();
        document.getElementById('art-form-section').scrollIntoView({
          behavior: 'smooth'
        });
      };

      function showArtFeedback(msg, isError) {
        if (!feedbackEl) return;
        feedbackEl.textContent = msg;
        feedbackEl.style.display = 'block';
        feedbackEl.style.background = isError ? '#FFEBEE' : '#E8F5E9';
        feedbackEl.style.color = isError ? '#C62828' : '#2E7D32';
        feedbackEl.style.border = isError ? '1px solid #EF9A9A' : '1px solid #A5D6A7';
      }

      const saveArtBtn = document.getElementById('save-art-catalog-btn');
      const videoSvc = window.THE_SPACE_VIDEO_SERVICE;
      const vidUrlEl = document.getElementById('art-video-url');
      const vidTitleEl = document.getElementById('art-video-title');
      const vidFbEl = document.getElementById('art-video-feedback');
      const vidPreviewEl = document.getElementById('art-video-preview-box');

      function showVideoMsg(msg, isError) {
        if (!vidFbEl) return;
        vidFbEl.textContent = msg;
        vidFbEl.style.display = 'block';
        vidFbEl.style.color = isError ? '#C62828' : '#2E7D32';
      }

      document.getElementById('art-preview-video-btn')?.addEventListener('click', () => {
        const raw = vidUrlEl ? vidUrlEl.value.trim() : '';
        if (!raw) {
          showVideoMsg('Please enter an HTTPS YouTube or Vimeo URL first.', true);
          if (vidPreviewEl) {
            vidPreviewEl.innerHTML = '';
            vidPreviewEl.style.display = 'none';
          }
          return;
        }
        const parsed = videoSvc ? videoSvc.parseVideoUrl(raw) : {
          valid: false,
          error: 'Video service unavailable.'
        };
        if (!parsed.valid) {
          showVideoMsg(parsed.error, true);
          if (vidPreviewEl) {
            vidPreviewEl.innerHTML = '';
            vidPreviewEl.style.display = 'none';
          }
          if (adminUi) adminUi.showError({
            title: 'Invalid Video URL',
            message: parsed.error
          });
          return;
        }
        showVideoMsg(`Valid ${parsed.provider.toUpperCase()} video (${parsed.externalVideoId}). Preview opened below.`, false);
        if (vidPreviewEl) {
          const boxStyle = parsed.isVertical ?
            'width:240px;aspect-ratio:9/16;background:#1e1e1e;border-radius:4px;overflow:hidden;' :
            'width:100%;max-width:460px;aspect-ratio:16/9;background:#1e1e1e;border-radius:4px;overflow:hidden;';
          const safeEmbed = (window.escapeHtml || (s => s))(parsed.embedUrl);
          vidPreviewEl.innerHTML = `<div style="${boxStyle}"><iframe src="${safeEmbed}" style="width:100%;height:100%;border:0;" allowfullscreen></iframe></div>`;
          vidPreviewEl.style.display = 'block';
        }
      });

      document.getElementById('art-clear-video-btn')?.addEventListener('click', () => {
        if (vidUrlEl) vidUrlEl.value = '';
        if (vidTitleEl) vidTitleEl.value = '';
        if (vidPreviewEl) {
          vidPreviewEl.innerHTML = '';
          vidPreviewEl.style.display = 'none';
        }
        if (vidFbEl) {
          showVideoMsg('Video cleared. Click "บันทึก & เผยแพร่" to save removal.', false);
        }
        isArtDirty = true;
      });

      saveArtBtn.addEventListener('click', async () => {
        if (!svc || isSavingArt) return;
        if (feedbackEl) feedbackEl.style.display = 'none';

        const editId = document.getElementById('art-edit-id').value.trim();
        const artistId = artistSel ? artistSel.value : 'art-narongchai';
        const title = document.getElementById('art-title').value.trim();
        const titleTh = document.getElementById('art-title-th').value.trim();
        const medium = document.getElementById('art-medium').value.trim();
        const size = document.getElementById('art-size').value.trim();
        const year = document.getElementById('art-year').value.trim();
        const description = document.getElementById('art-description') ? document.getElementById('art-description').value.trim() : '';
        const ser = document.getElementById('art-theme') ? document.getElementById('art-theme').value.trim() : '';
        const st = document.getElementById('art-status').value || 'Available';
        const priceRaw = document.getElementById('art-price').value.trim();
        const published = document.getElementById('art-published').checked;
        const showInShop = document.getElementById('art-show-in-shop').checked;

        if (!title) {
          showArtFeedback('กรุณากรอกชื่องานศิลปะ (ภาษาอังกฤษ) ก่อนบันทึก', true);
          if (adminUi) await adminUi.showError({
            title: 'Validation error',
            message: 'กรุณากรอกชื่องานศิลปะ (ภาษาอังกฤษ) ก่อนบันทึก'
          });
          return;
        }

        let parsedPrice = 'TBC';
        if (priceRaw && priceRaw.toUpperCase() !== 'TBC' && priceRaw.toLowerCase() !== 'price on request') {
          const num = Number(priceRaw);
          if (!Number.isFinite(num) || num <= 0) {
            const msg = 'Invalid price: USD price must be a positive number (> 0) or TBC.';
            showArtFeedback(msg, true);
            if (adminUi) await adminUi.showError({
              title: 'Invalid price',
              message: msg
            });
            return;
          }
          parsedPrice = num;
        }

        const videoUrlRaw = vidUrlEl ? vidUrlEl.value.trim() : '';
        const videoTitleRaw = vidTitleEl ? vidTitleEl.value.trim() : '';
        if (videoUrlRaw) {
          const parsedVid = videoSvc ? videoSvc.parseVideoUrl(videoUrlRaw) : {
            valid: false,
            error: 'Video service unavailable.'
          };
          if (!parsedVid.valid) {
            showVideoMsg(parsedVid.error, true);
            showArtFeedback(parsedVid.error, true);
            if (adminUi) await adminUi.showError({
              title: 'Invalid Video URL',
              message: parsedVid.error
            });
            return;
          }
        }

        if (editId && window.THE_SPACE_ORDER_SERVICE) {
          const activeRes = window.THE_SPACE_ORDER_SERVICE.getActiveReservationForArtwork(editId);
          if (activeRes && st !== 'Reserved') {
            const msg = `Artwork ${editId} has an active reservation controlled by Order ${activeRes.controllingOrderId}. Manage reservation/cancellation in Orders & Payments.`;
            showArtFeedback(msg, true);
            if (adminUi) await adminUi.showError({
              title: 'Active order reservation',
              message: msg
            });
            return;
          }
        }

        isSavingArt = true;
        if (adminUi) adminUi.setSaving(saveArtBtn, true, 'Saving...');

        try {
          let targetId = editId;
          let savedCat;
          if (editId) {
            savedCat = await svc.updateArtworkMeta(editId, {
              artistId,
              t: title,
              th: titleTh,
              tech: medium,
              s: size,
              y: year,
              desc: description,
              ser,
              st,
              p: parsedPrice,
              published,
              showInShop,
              video: videoUrlRaw,
              videoTitle: videoTitleRaw,
              mainMediaId: draftMainMediaId || null,
              additionalImages: draftAdditionalImages
            });
            showArtFeedback(`อัปเดตผลงาน ${editId} (${title}) เรียบร้อยแล้ว`, false);
          } else {
            targetId = 'ART-' + String(Date.now()).slice(-4);
            savedCat = await svc.addCustomArtwork({
              id: targetId,
              artistId,
              t: title,
              th: titleTh,
              tech: medium,
              s: size,
              y: year,
              desc: description,
              ser,
              st,
              p: parsedPrice,
              published,
              showInShop,
              video: videoUrlRaw,
              videoTitle: videoTitleRaw,
              mainMediaId: draftMainMediaId || null,
              additionalImages: draftAdditionalImages
            });
            showArtFeedback(`เพิ่มผลงานใหม่ ${targetId} (${title}) เรียบร้อยแล้ว`, false);
          }

          pendingNewArtMediaIds.clear();
          if (mediaDb) {
            for (const oldId of [...pendingDeleteArtMediaIds]) {
              try {
                await mediaDb.deleteMedia(oldId, savedCat);
              } catch (err) {}
              pendingDeleteArtMediaIds.delete(oldId);
            }
          }

          resetArtForm();
          renderArtsTable();
          if (adminUi) {
            await adminUi.showSuccess({
              title: 'Saved successfully',
              message: editId ? 'Artwork changes have been saved successfully.' : 'New artwork has been saved successfully.',
              details: [{
                  label: 'Artwork ID',
                  value: targetId
                },
                {
                  label: 'Title',
                  value: title
                },
                {
                  label: 'Published',
                  value: published ? 'Yes' : 'Draft'
                },
                {
                  label: 'Show in Shop',
                  value: showInShop ? 'Yes' : 'No'
                }
              ]
            });
          }
        } catch (err) {
          const errMsg = `Save failed: ${err.message || 'Storage error'}. Existing artwork data was preserved.`;
          showArtFeedback(errMsg, true);
          if (adminUi) await adminUi.showError({
            title: 'Save failed',
            message: errMsg
          });
        } finally {
          isSavingArt = false;
          if (adminUi) adminUi.setSaving(saveArtBtn, false);
        }
      });

      const galleryPickerModal = document.getElementById('art-gallery-picker-modal');
      let galleryPickerTarget = 'main';
      const closeGalleryPicker = () => {
        if (galleryPickerModal) galleryPickerModal.style.display = 'none';
      };
      document.getElementById('art-gallery-picker-close')?.addEventListener('click', closeGalleryPicker);
      document.getElementById('art-gallery-picker-cancel')?.addEventListener('click', closeGalleryPicker);
      galleryPickerModal?.addEventListener('click', (e) => {
        if (e.target === galleryPickerModal) closeGalleryPicker();
      });

      async function openGalleryPicker(targetMode) {
        if (!svc) return;
        galleryPickerTarget = targetMode;
        const selectedAid = artistSel ? artistSel.value : 'art-narongchai';
        const artist = svc.getArtists().find(a => a.id === selectedAid);
        const subEl = document.getElementById('art-gallery-picker-subtitle');
        const gridEl = document.getElementById('art-gallery-picker-grid');
        if (subEl) subEl.textContent = `Showing Photo Gallery images for: ${artist ? artist.name : selectedAid} (${targetMode === 'main' ? 'Main Image' : 'Additional Image'})`;
        const items = (artist && Array.isArray(artist.photoGallery) ? artist.photoGallery : [])
          .filter(g => g && g.mediaId)
          .slice()
          .sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
        if (!items.length) {
          gridEl.innerHTML = '<p style="grid-column:1 / -1;font-size:13px;color:#8C8A85;margin:0;">This artist has no images in their Photo Gallery yet.</p>';
          if (galleryPickerModal) galleryPickerModal.style.display = 'flex';
          return;
        }
        gridEl.innerHTML = items.map(g => `
          <div style="border:1px solid #d9d0bf;background:#fff;border-radius:4px;padding:10px;display:flex;flex-direction:column;gap:6px;">
            <img data-gp-media="${esc(g.mediaId)}" alt="${esc(g.altText || g.captionEn || '')}" style="width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:3px;background:#FAF8F3;border:1px solid #eee;">
            <div style="font-size:12px;font-weight:600;color:#1E1E1E;">${esc(g.captionEn || g.captionTh || 'Untitled gallery image')}</div>
            <div style="font-size:11px;color:#8C8A85;"><code>${esc(g.mediaId)}</code></div>
            <div><span class="pill ${g.published !== false ? 'pill-on' : 'pill-off'}" style="font-size:10px;">${g.published !== false ? 'Published' : 'Draft / Hidden'}</span></div>
            <button type="button" class="btn btn-small" data-gp-pick="${esc(g.mediaId)}" data-gp-pub="${g.published !== false ? '1' : '0'}">Select</button>
          </div>
        `).join('');

        if (mediaDb) {
          await Promise.all(items.map(async (g) => {
            const img = gridEl.querySelector(`img[data-gp-media="${g.mediaId}"]`);
            if (!img) return;
            try {
              const res = await mediaDb.getMediaBlobUrl(g.mediaId);
              if (res && res.url && img.isConnected) {
                loadedArtUrls.push(res.url);
                img.src = res.url;
              } else if (img.isConnected) {
                img.src = MISSING_ART_SVG;
              }
            } catch (e) {
              if (img.isConnected) img.src = MISSING_ART_SVG;
            }
          }));
        }

        gridEl.querySelectorAll('[data-gp-pick]').forEach(btn => {
          btn.addEventListener('click', async () => {
            const pickedMid = btn.getAttribute('data-gp-pick');
            const isPub = btn.getAttribute('data-gp-pub') === '1';
            const artPubChecked = document.getElementById('art-published')?.checked;
            if (!isPub && artPubChecked) {
              const okUnpub = adminUi ?
                await adminUi.confirm({
                  title: 'Draft gallery image',
                  message: 'This gallery image is currently Draft / Hidden, while this artwork is set to Published. Confirm using this image?',
                  confirmLabel: 'Use Image',
                  cancelLabel: 'Cancel'
                }) :
                window.confirm('Gallery image is Draft / Hidden. Confirm using it?');
              if (!okUnpub) return;
            }
            if (galleryPickerTarget === 'main') {
              draftMainMediaId = pickedMid;
              isArtDirty = true;
              await renderMainPreview();
              showArtFeedback(`เลือกภาพหลักจาก Artist Gallery (${pickedMid}) แล้ว กด "บันทึก & เผยแพร่" เพื่อจัดเก็บ`, false);
            } else {
              const roles = ['ภาพมุมกว้าง', 'ซูมดีเทล', 'รายละเอียดเพิ่มเติม'];
              const idx = draftAdditionalImages.length;
              draftAdditionalImages.push({
                imageId: 'artx-' + Date.now() + '-' + Math.random().toString(36).slice(2, 5),
                mediaId: pickedMid,
                role: roles[Math.min(idx, roles.length - 1)],
                displayOrder: idx + 1,
                published: true
              });
              isArtDirty = true;
              await renderExtraImages();
              showArtFeedback(`เพิ่มภาพเพิ่มเติมจาก Artist Gallery (${pickedMid}) แล้ว กด "บันทึก & เผยแพร่" เพื่อจัดเก็บ`, false);
            }
            closeGalleryPicker();
          });
        });

        if (galleryPickerModal) galleryPickerModal.style.display = 'flex';
      }

      document.getElementById('art-main-select-gallery-btn')?.addEventListener('click', () => openGalleryPicker('main'));
      document.getElementById('art-extra-select-gallery-btn')?.addEventListener('click', () => openGalleryPicker('extra'));

      populateArtistSelect();
      renderArtsTable();

      // Pre-fill Artwork Editor when launched via "Create Artwork from Image" (no record created until Save)
      const urlParams = new URLSearchParams(window.location.search);
      if (urlParams.get('action') === 'createFromGallery') {
        const preArtistId = urlParams.get('artistId');
        const preMediaId = urlParams.get('mediaId');
        const preCaption = urlParams.get('caption') || '';
        resetArtForm();
        if (artistSel && preArtistId && [...artistSel.options].some(o => o.value === preArtistId)) {
          artistSel.value = preArtistId;
          lastSelectedArtistId = preArtistId;
        }
        if (preMediaId) {
          draftMainMediaId = preMediaId;
        }
        if (preCaption) {
          document.getElementById('art-title').value = preCaption;
        }
        document.getElementById('art-published').checked = false;
        document.getElementById('art-show-in-shop').checked = false;
        isArtDirty = Boolean(preMediaId);
        renderMainPreview();
        showArtFeedback('โหลดภาพจาก Artist Gallery เป็นภาพหลักแล้ว (สถานะเริ่มต้น: Draft / Show in Shop = false) กรอกรายละเอียดและกด "บันทึก & เผยแพร่" เพื่อสร้างผลงาน', false);
        document.getElementById('art-form-section')?.scrollIntoView({
          behavior: 'smooth'
        });
      }
    });
  </script>
  <?php echo view('logout'); ?>
</body>

</html>
