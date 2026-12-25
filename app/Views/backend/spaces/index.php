<?= $this->extend('backend/layouts/main') ?>
<?php
$ed      = $editSpace ?? [];
$isEdit  = ! empty($ed['id']);
$media   = is_array($ed['media'] ?? null) ? $ed['media'] : [];
$heroUid = (string) ($ed['hero_media_uid'] ?? '');
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Spaces Management — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .sp-card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:22px; margin-bottom:22px; }
    .sp-card h4 { margin:0 0 14px; font-size:15px; color:#4A2E22; border-bottom:1px solid #EAE4D9; padding-bottom:8px; }
    .sp-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .sp-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
    @media (max-width: 1000px) { .sp-grid-2, .sp-grid-3 { grid-template-columns:1fr; } }
    .sp-field { margin-bottom:12px; }
    .sp-field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
    .sp-field input, .sp-field select, .sp-field textarea {
      width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit;
    }
    .sp-btn-secondary { background:#fff; color:#4A2E22; border:1px solid #cfc5b3; padding:8px 14px; border-radius:4px; cursor:pointer; font:inherit; font-size:13px; text-decoration:none; display:inline-block; }
    .sp-btn-danger { background:#FDECEA; color:#8E2B26; border:1px solid #F5C6C3; padding:5px 10px; border-radius:4px; cursor:pointer; font-size:12px; }
    .sp-hero-box { display:flex; align-items:center; gap:16px; flex-wrap:wrap; padding:12px; background:#FAF8F3; border:1px solid #DDD5C6; border-radius:6px; margin-bottom:12px; }
    .sp-hero-preview { width:160px; height:100px; object-fit:cover; border-radius:4px; border:1px solid #DDD5C6; background:#fff; }
    .sp-gallery-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(150px, 1fr)); gap:12px; margin-top:12px; }
    .sp-gallery-item { border:1px solid #DDD5C6; border-radius:6px; padding:8px; background:#FAF8F3; text-align:center; }
    .sp-gallery-item img { width:100%; height:96px; object-fit:cover; border-radius:4px; border:1px solid #DDD5C6; }
    .sp-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600; }
    .sp-badge--pub { background:#E8F5E9; color:#2E7D32; }
    .sp-badge--draft { background:#FFF8E1; color:#F57F17; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

  <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:8px;">
    <div>
      <h3 style="margin:0;border:none;padding:0;">Gallery Spaces Management</h3>
      <span style="font-size:12px;color:#8C8A85;">Authoritative MariaDB (<code>spaces</code> &amp; <code>space_media</code>)</span>
    </div>
    <a href="<?= site_url('backend/spaces') ?>" class="sp-btn-secondary" id="btn-new-space">+ New Space</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <!-- Edit / Create Space Form (All 19 Prototype Inputs) -->
  <form method="post" action="<?= site_url('backend/spaces/save') ?>" class="sp-card" id="space-form">
    <?= csrf_field() ?>
    <input type="hidden" id="sp-id" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
    <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
    <input type="hidden" id="sp-hero-media-id" name="hero_media_id" value="<?= esc((string) ($ed['hero_media_id'] ?? ''), 'attr') ?>">
    <input type="hidden" id="sp-clear-hero" name="clear_hero_media_id" value="0">

    <h4><?= $isEdit ? 'Edit Space: ' . esc((string) ($ed['name_en'] ?? '')) : 'Create New Space' ?></h4>

    <div class="sp-grid-3">
      <div class="sp-field"><label for="sp-no">Space No. (e.g., 01)</label><input type="text" id="sp-no" name="space_no" value="<?= esc((string) ($ed['space_no'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-name">Space Name (EN) *</label><input type="text" id="sp-name" name="name_en" required value="<?= esc((string) ($ed['name_en'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-name-th">Space Name (TH)</label><input type="text" id="sp-name-th" name="name_th" value="<?= esc((string) ($ed['name_th'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="sp-grid-3">
      <div class="sp-field"><label for="sp-slug">Slug *</label><input type="text" id="sp-slug" name="slug" required value="<?= esc((string) ($ed['slug'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-theme">Theme / Subtitle</label><input type="text" id="sp-theme" name="theme" value="<?= esc((string) ($ed['theme'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-location">Location (Short)</label><input type="text" id="sp-location" name="location" value="<?= esc((string) ($ed['location'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="sp-grid-2">
      <div class="sp-field"><label for="sp-address">Full Address</label><input type="text" id="sp-address" name="address" value="<?= esc((string) ($ed['address'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-hours">Opening Hours</label><input type="text" id="sp-hours" name="opening_hours" value="<?= esc((string) ($ed['opening_hours'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="sp-grid-3">
      <div class="sp-field"><label for="sp-phone">Contact Phone</label><input type="text" id="sp-phone" name="contact_phone" value="<?= esc((string) ($ed['contact_phone'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-email">Contact Email</label><input type="email" id="sp-email" name="contact_email" value="<?= esc((string) ($ed['contact_email'] ?? ''), 'attr') ?>"></div>
      <div class="sp-field"><label for="sp-line">LINE Handle</label><input type="text" id="sp-line" name="line_handle" value="<?= esc((string) ($ed['line_handle'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="sp-grid-2">
      <div class="sp-field"><label for="sp-short-desc">Short Description (EN)</label><textarea id="sp-short-desc" name="short_desc_en" rows="2"><?= esc((string) ($ed['short_desc_en'] ?? '')) ?></textarea></div>
      <div class="sp-field"><label for="sp-short-desc-th">Short Description (TH)</label><textarea id="sp-short-desc-th" name="short_desc_th" rows="2"><?= esc((string) ($ed['short_desc_th'] ?? '')) ?></textarea></div>
    </div>

    <div class="sp-grid-2">
      <div class="sp-field"><label for="sp-full-desc">Full Description (EN)</label><textarea id="sp-full-desc" name="full_desc_en" rows="4"><?= esc((string) ($ed['full_desc_en'] ?? '')) ?></textarea></div>
      <div class="sp-field"><label for="sp-full-desc-th">Full Description (TH)</label><textarea id="sp-full-desc-th" name="full_desc_th" rows="4"><?= esc((string) ($ed['full_desc_th'] ?? '')) ?></textarea></div>
    </div>

    <div class="sp-grid-3" style="align-items:end;">
      <div class="sp-field"><label for="sp-order">Display Order</label><input type="number" id="sp-order" name="display_order" min="1" value="<?= esc((string) ($ed['display_order'] ?? 1), 'attr') ?>"></div>
      <div class="sp-field">
        <label for="sp-status">Status</label>
        <select id="sp-status" name="status">
          <?php foreach (['draft', 'published'] as $st): ?>
            <option value="<?= $st ?>"<?= ($ed['status'] ?? 'draft') === $st ? ' selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="sp-field" style="padding-bottom:8px;">
        <label style="display:flex;align-items:center;gap:8px;font-weight:600;margin:0;cursor:pointer;">
          <input type="checkbox" id="sp-open" name="is_open" value="1"<?= ! isset($ed['is_open']) || ! empty($ed['is_open']) ? ' checked' : '' ?> style="width:auto;">
          Currently Open to Visitors
        </label>
      </div>
    </div>

    <div style="display:flex;gap:10px;margin-top:14px;">
      <button type="submit" class="btn">Save Space</button>
      <a href="<?= site_url('backend/spaces') ?>" class="sp-btn-secondary">Cancel</a>
    </div>
  </form>

  <!-- Media Management Panels (Available after Space is saved) -->
  <?php if ($isEdit): ?>
    <div class="sp-card">
      <h4>Hero Image</h4>
      <div class="sp-hero-box">
        <?php if ($heroUid !== ''): ?>
          <img id="sp-hero-preview" class="sp-hero-preview" src="<?= esc(site_url('media/' . $heroUid), 'attr') ?>" alt="Space Hero">
        <?php else: ?>
          <img id="sp-hero-preview" class="sp-hero-preview" src="" alt="No Hero" style="display:none;">
          <span id="sp-hero-empty" style="font-size:12px;color:#8C8A85;">No hero image uploaded.</span>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/spaces/' . (int) $ed['id'] . '/media') ?>" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
          <input type="file" id="sp-hero-file" name="media_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" required>
          <div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
          <button type="submit" class="btn">Upload Hero</button>
        </form>
        <?php if ($heroUid !== ''): ?>
          <button type="button" class="sp-btn-danger" id="btn-clear-hero">Clear Hero</button>
        <?php endif; ?>
      </div>

      <h4 style="margin-top:20px;">Additional Gallery Images (<code>space_media</code>)</h4>
      <form method="post" action="<?= site_url('backend/spaces/' . (int) $ed['id'] . '/gallery') ?>" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:10px;">
        <?= csrf_field() ?>
        <input type="file" id="sp-add-files" name="gallery_files[]" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" multiple required>
        <div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
        <button type="submit" class="sp-btn-secondary">Upload Gallery Images</button>
      </form>

      <?php if (! empty($media)): ?>
        <div class="sp-gallery-grid" id="sp-gallery-grid">
          <?php foreach ($media as $idx => $item): ?>
            <div class="sp-gallery-item" data-sm-id="<?= (int) $item['id'] ?>">
              <img src="<?= esc(site_url('media/' . $item['media_uid']), 'attr') ?>" alt="Gallery Image">
              <div style="font-size:11px;color:#8C8A85;margin:6px 0;">Order #<?= (int) ($item['display_order'] ?? ($idx + 1)) ?></div>
              <div style="display:flex;justify-content:center;gap:6px;">
                <button type="button" class="sp-btn-secondary" style="padding:3px 7px;font-size:11px;" onclick="moveGalleryItem(<?= $idx ?>, -1)">↑</button>
                <button type="button" class="sp-btn-secondary" style="padding:3px 7px;font-size:11px;" onclick="moveGalleryItem(<?= $idx ?>, 1)">↓</button>
                <form method="post" action="<?= site_url('backend/spaces/' . (int) $ed['id'] . '/gallery/' . (int) $item['id'] . '/delete') ?>" onsubmit="return confirm('Remove this gallery image?');" style="display:inline;">
                  <?= csrf_field() ?>
                  <button type="submit" class="sp-btn-danger" style="padding:3px 7px;font-size:11px;">Remove</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <form method="post" action="<?= site_url('backend/spaces/' . (int) $ed['id'] . '/gallery/reorder') ?>" id="sp-reorder-form" style="display:none;">
          <?= csrf_field() ?>
          <input type="hidden" name="ordered_ids" id="sp-ordered-ids" value="">
        </form>
      <?php else: ?>
        <p style="font-size:12px;color:#8C8A85;">No additional gallery images yet.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- Spaces Directory Table -->
  <div class="sp-card">
    <h4>All Spaces</h4>
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr>
          <th>No.</th>
          <th>Code</th>
          <th>Name (EN / TH)</th>
          <th>Location</th>
          <th>Open</th>
          <th>Status</th>
          <th>Order</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($dbSpaces ?? []) as $sp): ?>
          <tr>
            <td><?= esc((string) ($sp['space_no'] ?? '—')) ?></td>
            <td><code><?= esc((string) $sp['space_code']) ?></code></td>
            <td>
              <strong><?= esc((string) $sp['name_en']) ?></strong>
              <?php if (! empty($sp['name_th'])): ?><br><small style="color:#777;"><?= esc((string) $sp['name_th']) ?></small><?php endif; ?>
            </td>
            <td><?= esc((string) ($sp['location'] ?? '—')) ?></td>
            <td><?= ! empty($sp['is_open']) ? 'Open' : 'Planned' ?></td>
            <td><span class="sp-badge <?= ($sp['status'] ?? '') === 'published' ? 'sp-badge--pub' : 'sp-badge--draft' ?>"><?= esc(ucfirst((string) ($sp['status'] ?? 'draft'))) ?></span></td>
            <td><?= (int) ($sp['display_order'] ?? 1) ?></td>
            <td><a href="<?= site_url('backend/spaces?edit=' . (int) $sp['id']) ?>" class="sp-btn-secondary" style="padding:4px 10px;font-size:12px;">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  // Auto-generate slug from Name (EN) when creating a new Space
  const isEdit = <?= $isEdit ? 'true' : 'false' ?>;
  const nameEl = document.getElementById('sp-name');
  const slugEl = document.getElementById('sp-slug');
  let slugDirty = isEdit || (slugEl && slugEl.value.trim() !== '');
  if (slugEl) slugEl.addEventListener('input', () => { slugDirty = true; });
  if (nameEl && slugEl && !isEdit) {
    nameEl.addEventListener('input', () => {
      if (slugDirty) return;
      slugEl.value = nameEl.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
  }

  // Live preview for Hero Image file selection
  const heroFile = document.getElementById('sp-hero-file');
  if (heroFile) {
    heroFile.addEventListener('change', () => {
      const f = heroFile.files && heroFile.files[0];
      if (!f) return;
      const img = document.getElementById('sp-hero-preview');
      const empty = document.getElementById('sp-hero-empty');
      if (img) {
        img.src = URL.createObjectURL(f);
        img.style.display = 'block';
      }
      if (empty) empty.style.display = 'none';
    });
  }

  // Clear Hero button
  const btnClear = document.getElementById('btn-clear-hero');
  if (btnClear) {
    btnClear.addEventListener('click', () => {
      if (!confirm('Clear the hero image from this space?')) return;
      document.getElementById('sp-clear-hero').value = '1';
      document.getElementById('sp-hero-media-id').value = '';
      document.getElementById('space-form').submit();
    });
  }

  // Reorder gallery images
  window.moveGalleryItem = function (idx, delta) {
    const grid = document.getElementById('sp-gallery-grid');
    if (!grid) return;
    const items = Array.from(grid.querySelectorAll('.sp-gallery-item'));
    const target = idx + delta;
    if (target < 0 || target >= items.length) return;
    const tmp = items[idx];
    items[idx] = items[target];
    items[target] = tmp;
    document.getElementById('sp-ordered-ids').value = items.map(el => el.dataset.smId).join(',');
    document.getElementById('sp-reorder-form').submit();
  };
})();
</script>
<?= $this->endSection() ?>
