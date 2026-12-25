<?= $this->extend('backend/layouts/main') ?>
<?php
$ed       = $editArtwork ?? [];
$isEdit   = !empty($ed['id']);
$mainUid  = (string) ($ed['main_media_uid'] ?? '');
$extra    = is_array($ed['images'] ?? null) ? $ed['images'] : [];
$themes   = $seriesThemes ?? ['Lotus & Water', 'Birds & Forest', 'Nightfall', 'Other', 'Lives in Imagination', 'Mystical Creatures'];
$curTheme = (string) ($ed['series_theme'] ?? '');
if ($curTheme !== '' && !in_array($curTheme, $themes, true)) {
  $themes[] = $curTheme;
}
$isTbc    = !array_key_exists('is_price_tbc', $ed) || !empty($ed['is_price_tbc']);
?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Arts — The Space Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .aw-card {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 22px;
    margin-bottom: 22px;
  }

  .aw-card h4 {
    margin: 0 0 14px;
    font-size: 15px;
    color: #4A2E22;
    border-bottom: 1px solid #EAE4D9;
    padding-bottom: 8px;
  }

  .aw-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
  }

  .aw-grid-3 {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 14px;
  }

  @media (max-width: 1000px) {

    .aw-grid-2,
    .aw-grid-3 {
      grid-template-columns: 1fr;
    }
  }

  .aw-field {
    margin-bottom: 12px;
  }

  .aw-field label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 4px;
    color: #4A2E22;
  }

  .aw-field input,
  .aw-field select,
  .aw-field textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #cfc5b3;
    border-radius: 4px;
    box-sizing: border-box;
    font: inherit;
  }

  .aw-btn-secondary {
    background: #fff;
    color: #4A2E22;
    border: 1px solid #cfc5b3;
    padding: 7px 12px;
    border-radius: 4px;
    cursor: pointer;
    font: inherit;
    font-size: 13px;
    text-decoration: none;
    display: inline-block;
  }

  .aw-btn-danger {
    background: #FDECEA;
    color: #8E2B26;
    border: 1px solid #F5C6C3;
    padding: 5px 10px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 12px;
  }

  .aw-media-box {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    padding: 12px;
    background: #FAF8F3;
    border: 1px solid #DDD5C6;
    border-radius: 6px;
    margin-bottom: 12px;
  }

  .aw-main-preview {
    width: 140px;
    height: 110px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #DDD5C6;
    background: #fff;
  }

  .aw-extra-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
    gap: 12px;
    margin-top: 12px;
  }

  .aw-extra-item {
    border: 1px solid #DDD5C6;
    border-radius: 6px;
    padding: 10px;
    background: #FAF8F3;
  }

  .aw-extra-item img {
    width: 100%;
    height: 110px;
    object-fit: cover;
    border-radius: 4px;
    border: 1px solid #DDD5C6;
  }

  .aw-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.45);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .aw-modal-backdrop.open {
    display: flex;
  }

  .aw-modal {
    background: #fff;
    border-radius: 8px;
    max-width: 740px;
    width: 100%;
    padding: 22px;
    max-height: 85vh;
    overflow: auto;
    border: 1px solid #DDD5C6;
  }

  .aw-picker-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 12px;
  }

  .aw-picker-item {
    border: 1px solid #DDD5C6;
    border-radius: 6px;
    padding: 8px;
    text-align: center;
    background: #FAF8F3;
  }

  .aw-picker-item img {
    width: 100%;
    height: 96px;
    object-fit: cover;
    border-radius: 4px;
  }

  .aw-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
  }

  .aw-badge--pub {
    background: #E8F5E9;
    color: #2E7D32;
  }

  .aw-badge--draft {
    background: #FFF8E1;
    color: #F57F17;
  }

  .aw-p1-lock {
    display: inline-block;
    background: #FDECEA;
    color: #8E2B26;
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 3px;
    margin-left: 6px;
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
  <?= $this->include('backend/layouts/header') ?>

  <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:8px;">
    <div>
      <h3 style="margin:0;border:none;padding:0;">เพิ่ม / แก้ไข ข้อมูลงานศิลปะ (Art Editor)</h3>
      <span style="font-size:12px;color:#8C8A85;">Authoritative MariaDB (<code>artworks</code> &amp; <code>artwork_images</code>)</span>
    </div>
    <a href="<?= site_url('backend/artworks') ?>" class="aw-btn-secondary" id="btn-reset-artwork">+ ล้างฟอร์ม / เพิ่มผลงานใหม่</a>
  </div>

  <?php if (session()->getFlashdata('success')) : ?>
    <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')) : ?>
    <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <!-- Art Editor Form -->
  <form method="post" action="<?= site_url('backend/artworks/save') ?>" class="aw-card" id="artwork-form">
    <?= csrf_field() ?>
    <input type="hidden" id="art-edit-id" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
    <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
    <input type="hidden" id="art-clear-main" name="clear_main_media_id" value="0">
    <input type="hidden" id="art-clear-video" name="clear_video" value="0">

    <h4><?= $isEdit ? 'Edit Artwork: ' . esc((string) $ed['artwork_code']) : 'Add New Artwork' ?></h4>

    <div class="aw-grid-3">
      <div class="aw-field">
        <label for="art-artist">Artist *</label>
        <select id="art-artist" name="artist_id" required>
          <?php foreach (($dbArtists ?? []) as $ar) : ?>
            <option value="<?= (int) $ar['id'] ?>" <?= (int) ($ed['artist_id'] ?? 0) === (int) $ar['id'] ? ' selected' : '' ?>><?= esc((string) $ar['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="aw-field"><label for="art-title">Title (EN) *</label><input type="text" id="art-title" name="title_en" required value="<?= esc((string) ($ed['title_en'] ?? ''), 'attr') ?>"></div>
      <div class="aw-field"><label for="art-title-th">Title (TH)</label><input type="text" id="art-title-th" name="title_th" value="<?= esc((string) ($ed['title_th'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="aw-grid-3">
      <div class="aw-field">
        <label for="art-theme">Series / Theme</label>
        <select id="art-theme" name="series_theme">
          <option value="">— Select Series —</option>
          <?php foreach ($themes as $th) : ?>
            <option value="<?= esc($th, 'attr') ?>" <?= $curTheme === $th ? ' selected' : '' ?>><?= esc($th) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="aw-field"><label for="art-medium">Medium / Technique</label><input type="text" id="art-medium" name="medium_tech" value="<?= esc((string) ($ed['medium_tech'] ?? ''), 'attr') ?>"></div>
      <div class="aw-field"><label for="art-size">Dimensions</label><input type="text" id="art-size" name="dimensions" value="<?= esc((string) ($ed['dimensions'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="aw-grid-3">
      <div class="aw-field"><label for="art-year">Year</label><input type="text" id="art-year" name="year_label" value="<?= esc((string) ($ed['year_label'] ?? ''), 'attr') ?>"></div>
      <div class="aw-field">
        <label for="art-status">Availability Status</label>
        <select id="art-status" name="status">
          <?php foreach (['available', 'reserved', 'sold'] as $st) : ?>
            <option value="<?= $st ?>" <?= ($ed['status'] ?? 'available') === $st ? ' selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="aw-field">
        <label for="art-price">Price (USD) <small id="art-price-fmt" style="color:#8C8A85;font-weight:400;"></small></label>
        <input type="number" step="0.01" min="0" id="art-price" name="price_usd" value="<?= esc((string) ($ed['price_usd'] ?? ''), 'attr') ?>" <?= $isTbc ? ' disabled' : '' ?>>
      </div>
    </div>

    <div class="aw-grid-2">
      <div class="aw-field"><label for="art-description">Description (EN)</label><textarea id="art-description" name="description_en" rows="3"><?= esc((string) ($ed['description_en'] ?? '')) ?></textarea></div>
      <div class="aw-field"><label for="art-description-th">Description (TH)</label><textarea id="art-description-th" name="description_th" rows="3"><?= esc((string) ($ed['description_th'] ?? '')) ?></textarea></div>
    </div>

    <!-- Video Panel -->
    <div style="background:#FAF8F3;border:1px solid #DDD5C6;border-radius:6px;padding:14px;margin-bottom:14px;">
      <div style="font-size:12px;font-weight:700;color:#4A2E22;margin-bottom:10px;">Video Link (YouTube / Vimeo HTTPS)</div>
      <div class="aw-grid-2">
        <div class="aw-field" style="margin:0;"><label for="art-video-url">Video URL</label><input type="url" id="art-video-url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." value="<?= esc((string) ($ed['video_url'] ?? ''), 'attr') ?>"></div>
        <div class="aw-field" style="margin:0;"><label for="art-video-title">Video Title</label><input type="text" id="art-video-title" name="video_title" value="<?= esc((string) ($ed['video_title'] ?? ''), 'attr') ?>"></div>
      </div>
      <div style="display:flex;gap:8px;margin-top:10px;">
        <button type="button" class="aw-btn-secondary" id="btn-preview-video">Preview Video</button>
        <button type="button" class="aw-btn-danger" id="btn-remove-video">Remove Video</button>
      </div>
      <div id="art-video-preview-box" style="margin-top:10px;display:none;"></div>
    </div>

    <div style="display:flex;gap:18px;flex-wrap:wrap;margin-bottom:14px;font-size:13px;">
      <input type="hidden" name="is_price_tbc" value="0">
      <label><input type="checkbox" id="art-tbc" name="is_price_tbc" value="1" <?= $isTbc ? ' checked' : '' ?>> Price on request (TBC)</label>
      <input type="hidden" name="show_in_shop" value="0">
      <label><input type="checkbox" id="art-show-in-shop" name="show_in_shop" value="1" <?= !isset($ed['show_in_shop']) || !empty($ed['show_in_shop']) ? ' checked' : '' ?>> Show in Shop</label>
      <label style="opacity:0.65;">
        <input type="checkbox" id="send-email-checkbox" disabled> Notify Subscribers via Email <span class="aw-p1-lock">P1 Deferred</span>
      </label>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button type="submit" class="btn">บันทึก &amp; จัดเก็บข้อมูล</button>
      <a href="<?= site_url('backend/artworks') ?>" class="aw-btn-secondary">+ ล้างฟอร์ม / เพิ่มผลงานใหม่</a>
    </div>
  </form>

  <!-- Image Management Panels (Available after Artwork is saved) -->
  <?php if ($isEdit) : ?>
    <div class="aw-card">
      <h4>Main Artwork Image</h4>
      <div class="aw-media-box">
        <?php if ($mainUid !== '') : ?>
          <img id="art-main-preview" class="aw-main-preview" src="<?= esc(site_url('media/' . $mainUid), 'attr') ?>" alt="Main Artwork">
        <?php else : ?>
          <img id="art-main-preview" class="aw-main-preview" src="" alt="No Main Image" style="display:none;">
          <span id="art-main-empty" style="font-size:12px;color:#8C8A85;">No main image uploaded.</span>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/artworks/' . (int) $ed['id'] . '/media') ?>" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
          <input type="hidden" name="role" value="main">
          <input type="file" id="art-main-file" name="media_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="83886080" required>
          <button type="submit" class="btn">Upload Main</button>
          <div style="width:100%;font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 80 MB ต่อไฟล์</div>
        </form>
        <button type="button" class="aw-btn-secondary" onclick="openGalleryPicker('main')">Select from Artist Gallery</button>
        <?php if ($mainUid !== '') : ?>
          <button type="button" class="aw-btn-danger" id="btn-remove-main">ลบภาพหลัก</button>
        <?php endif; ?>
      </div>

      <h4 style="margin-top:18px;">Additional Images (<code>artwork_images</code>)</h4>
      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:10px;">
        <form method="post" action="<?= site_url('backend/artworks/' . (int) $ed['id'] . '/media') ?>" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="role" value="additional">
          <input type="file" id="art-extra-files" name="extra_files[]" accept="image/jpeg,image/png,image/webp" data-max-bytes="83886080" multiple required>
          <button type="submit" class="aw-btn-secondary">Upload Additional Images</button>
          <div style="width:100%;font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 80 MB ต่อไฟล์</div>
        </form>
        <button type="button" class="aw-btn-secondary" onclick="openGalleryPicker('additional')">Select from Artist Gallery</button>
      </div>

      <?php if (!empty($extra)) : ?>
        <div class="aw-extra-grid">
          <?php foreach ($extra as $img) : ?>
            <div class="aw-extra-item">
              <img src="<?= esc(site_url('media/' . $img['media_uid']), 'attr') ?>" alt="Additional Artwork Image">
              <form method="post" action="<?= site_url('backend/artworks/' . (int) $ed['id'] . '/images/' . (int) $img['id'] . '/update') ?>" style="margin-top:8px;font-size:12px;">
                <?= csrf_field() ?>
                <div style="display:grid;grid-template-columns:1fr 64px;gap:6px;margin-bottom:6px;">
                  <select name="role" style="padding:4px;font-size:11px;">
                    <?php foreach (['additional', 'detail', 'process', 'main'] as $rl) : ?>
                      <option value="<?= $rl ?>" <?= ($img['role'] ?? 'additional') === $rl ? ' selected' : '' ?>><?= ucfirst($rl) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="number" name="display_order" min="1" value="<?= (int) ($img['display_order'] ?? 1) ?>" style="padding:4px;font-size:11px;">
                </div>
                <label style="display:flex;align-items:center;gap:4px;margin-bottom:6px;">
                  <input type="hidden" name="is_published" value="0">
                  <input type="checkbox" name="is_published" value="1" <?= !empty($img['is_published']) ? ' checked' : '' ?>> Published
                </label>
                <div style="display:flex;gap:6px;">
                  <button type="submit" class="aw-btn-secondary" style="padding:3px 8px;font-size:11px;">Save</button>
                </div>
              </form>
              <form method="post" action="<?= site_url('backend/artworks/' . (int) $ed['id'] . '/images/' . (int) $img['id'] . '/delete') ?>" onsubmit="return confirm('Remove this additional image?');" style="margin-top:6px;">
                <?= csrf_field() ?>
                <button type="submit" class="aw-btn-danger" style="padding:3px 8px;font-size:11px;">Remove</button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else : ?>
        <p style="font-size:12px;color:#8C8A85;">No additional images yet.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- Artworks Inventory Table -->
  <div class="aw-card">
    <h4>รายการผลงานศิลปะทั้งหมด (Artworks Inventory)</h4>
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr>
          <th>Code</th>
          <th>Title</th>
          <th>Series</th>
          <th>Artist</th>
          <th>Price (USD)</th>
          <th>Status</th>
          <th>Published</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($dbArtworks ?? []) as $aw) : ?>
          <tr>
            <td><code><?= esc((string) $aw['artwork_code']) ?></code></td>
            <td><strong><?= esc((string) $aw['title_en']) ?></strong></td>
            <td><?= esc((string) ($aw['series_theme'] ?? '—')) ?></td>
            <td><?= esc((string) ($aw['artist_name_en'] ?? '')) ?></td>
            <td><?= !empty($aw['is_price_tbc']) ? 'Price on request (TBC)' : '$' . number_format((float) $aw['price_usd'], 2) ?></td>
            <td><?= esc(ucfirst((string) $aw['status'])) ?></td>
            <td><span class="aw-badge <?= !empty($aw['is_published']) ? 'aw-badge--pub' : 'aw-badge--draft' ?>"><?= !empty($aw['is_published']) ? 'Published' : 'Draft' ?></span></td>
            <td style="white-space:nowrap;">
              <a href="<?= site_url('backend/artworks?edit=' . (int) $aw['id']) ?>" class="aw-btn-secondary" style="padding:4px 10px;font-size:12px;">แก้ไข</a>
              <form method="post" action="<?= site_url('backend/artworks/' . (int) $aw['id'] . '/publish') ?>" style="display:inline;">
                <?= csrf_field() ?>
                <input type="hidden" name="publish" value="<?= !empty($aw['is_published']) ? '0' : '1' ?>">
                <button type="submit" class="aw-btn-secondary" style="padding:4px 10px;font-size:12px;"><?= !empty($aw['is_published']) ? 'Unpublish' : 'Publish' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Artist Gallery Picker Modal -->
<?php if ($isEdit) : ?>
  <div class="aw-modal-backdrop" id="art-gallery-picker-modal" role="dialog" aria-modal="true">
    <div class="aw-modal">
      <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #EAE4D9;padding-bottom:10px;margin-bottom:14px;">
        <h4 style="margin:0;">Select from Artist Gallery</h4>
        <button type="button" class="aw-btn-secondary" onclick="closeGalleryPicker()" style="padding:4px 10px;">× Close</button>
      </div>
      <div id="art-picker-content" class="aw-picker-grid"></div>
      <form method="post" action="<?= site_url('backend/artworks/' . (int) $ed['id'] . '/attach-gallery') ?>" id="art-picker-form" style="display:none;">
        <?= csrf_field() ?>
        <input type="hidden" name="media_id" id="art-picker-media-id" value="">
        <input type="hidden" name="role" id="art-picker-role" value="main">
      </form>
    </div>
  </div>
<?php endif; ?>

<script>
  (function() {
    const galleries = <?= json_encode($artistGalleries ?? [], JSON_UNESCAPED_SLASHES) ?>;
    const mediaBase = <?= json_encode(site_url('media/'), JSON_UNESCAPED_SLASHES) ?>;

    // USD / TBC live price formatting toggle
    const tbcEl = document.getElementById('art-tbc');
    const priceEl = document.getElementById('art-price');
    const fmtEl = document.getElementById('art-price-fmt');

    function syncTbc() {
      if (!tbcEl || !priceEl || !fmtEl) return;
      if (tbcEl.checked) {
        priceEl.disabled = true;
        fmtEl.textContent = 'Price on request (TBC)';
      } else {
        priceEl.disabled = false;
        const v = parseFloat(priceEl.value);
        fmtEl.textContent = !isNaN(v) && v >= 0 ? '→ ' + new Intl.NumberFormat('en-US', {
          style: 'currency',
          currency: 'USD'
        }).format(v) : '';
      }
    }
    tbcEl?.addEventListener('change', syncTbc);
    priceEl?.addEventListener('input', syncTbc);
    syncTbc();

    // Main file live preview
    document.getElementById('art-main-file')?.addEventListener('change', function() {
      const f = this.files && this.files[0];
      if (!f) return;
      const img = document.getElementById('art-main-preview');
      const empty = document.getElementById('art-main-empty');
      if (img) {
        img.src = URL.createObjectURL(f);
        img.style.display = 'block';
      }
      if (empty) empty.style.display = 'none';
    });

    // Remove main image
    document.getElementById('btn-remove-main')?.addEventListener('click', function() {
      if (!confirm('Remove the main image from this artwork?')) return;
      document.getElementById('art-clear-main').value = '1';
      document.getElementById('artwork-form').submit();
    });

    // Preview Video & Remove Video
    document.getElementById('btn-preview-video')?.addEventListener('click', function() {
      const url = (document.getElementById('art-video-url')?.value || '').trim();
      const box = document.getElementById('art-video-preview-box');
      if (!box) return;
      if (!url) {
        box.style.display = 'none';
        return;
      }
      let embed = null;
      try {
        const u = new URL(url);
        if (u.hostname.includes('youtube.com') && u.searchParams.get('v')) embed = 'https://www.youtube.com/embed/' + encodeURIComponent(u.searchParams.get('v'));
        else if (u.hostname === 'youtu.be') embed = 'https://www.youtube.com/embed/' + encodeURIComponent(u.pathname.slice(1));
        else if (u.hostname.includes('vimeo.com')) embed = 'https://player.vimeo.com/video/' + encodeURIComponent(u.pathname.split('/').filter(Boolean).pop());
      } catch (e) {}
      if (embed) {
        box.innerHTML = `<iframe src="${embed}" style="width:100%;max-width:480px;height:270px;border:0;border-radius:6px;" allowfullscreen></iframe>`;
      } else {
        box.innerHTML = '<span style="font-size:12px;color:#8E2B26;">Supported embed previews: HTTPS YouTube or Vimeo URLs.</span>';
      }
      box.style.display = 'block';
    });

    document.getElementById('btn-remove-video')?.addEventListener('click', function() {
      if (!confirm('Clear video link and title from this artwork?')) return;
      document.getElementById('art-video-url').value = '';
      document.getElementById('art-video-title').value = '';
      document.getElementById('art-clear-video').value = '1';
      document.getElementById('art-video-preview-box').style.display = 'none';
    });

    // Artist Gallery Picker Modal
    window.openGalleryPicker = function(role) {
      const modal = document.getElementById('art-gallery-picker-modal');
      const content = document.getElementById('art-picker-content');
      const artistId = document.getElementById('art-artist')?.value || '';
      if (!modal || !content) return;
      document.getElementById('art-picker-role').value = role;
      const list = galleries[artistId] || [];
      if (!list.length) {
        content.innerHTML = '<p style="grid-column:1/-1;font-size:13px;color:#8C8A85;">No gallery images uploaded for this artist yet.</p>';
      } else {
        content.innerHTML = list.map(g => `
        <div class="aw-picker-item">
          <img src="${mediaBase}${g.media_uid}" alt="">
          <div style="font-size:11px;color:#6b625b;margin:4px 0;">${g.caption || 'Artist Gallery Image'}</div>
          <button type="button" class="btn" style="padding:4px 10px;font-size:11px;" onclick="selectGalleryMedia(${g.media_id})">Select</button>
        </div>
      `).join('');
      }
      modal.classList.add('open');
    };
    window.closeGalleryPicker = function() {
      document.getElementById('art-gallery-picker-modal')?.classList.remove('open');
    };
    window.selectGalleryMedia = function(mediaId) {
      document.getElementById('art-picker-media-id').value = String(mediaId);
      document.getElementById('art-picker-form').submit();
    };
  })();
</script>
<?= $this->endSection() ?>
