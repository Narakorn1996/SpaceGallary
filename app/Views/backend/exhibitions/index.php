<?= $this->extend('backend/layouts/main') ?>
<?php
$ed       = $editExhibition ?? [];
$isEdit   = ! empty($ed['id']);
$coverUid = (string) ($ed['cover_media_uid'] ?? '');
$linkedIds = array_map(static fn ($r) => (int) $r['artwork_id'], (array) ($ed['artworks'] ?? []));
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Exhibitions — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .ex-card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:22px; margin-bottom:22px; }
    .ex-card h4 { margin:0 0 14px; font-size:15px; color:#4A2E22; border-bottom:1px solid #EAE4D9; padding-bottom:8px; }
    .ex-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .ex-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
    @media (max-width: 1000px) { .ex-grid-2, .ex-grid-3 { grid-template-columns:1fr; } }
    .ex-field { margin-bottom:12px; }
    .ex-field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
    .ex-field input, .ex-field select, .ex-field textarea { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
    .ex-btn-secondary { background:#fff; color:#4A2E22; border:1px solid #cfc5b3; padding:7px 12px; border-radius:4px; cursor:pointer; font:inherit; font-size:13px; text-decoration:none; display:inline-block; }
    .ex-btn-danger { background:#FDECEA; color:#8E2B26; border:1px solid #F5C6C3; padding:5px 10px; border-radius:4px; cursor:pointer; font-size:12px; }
    .ex-cover-box { display:flex; align-items:center; gap:14px; flex-wrap:wrap; padding:12px; background:#FAF8F3; border:1px solid #DDD5C6; border-radius:6px; margin-bottom:12px; }
    .ex-cover-preview { width:160px; height:100px; object-fit:cover; border-radius:4px; border:1px solid #DDD5C6; background:#fff; }
    .ex-art-picker { border:1px solid #DDD5C6; border-radius:6px; padding:12px; background:#FAF8F3; margin-top:12px; }
    .ex-art-list { display:grid; grid-template-columns:repeat(auto-fill, minmax(230px, 1fr)); gap:8px; max-height:220px; overflow:auto; margin-top:10px; }
    .ex-art-item { display:flex; align-items:center; gap:8px; background:#fff; border:1px solid #EAE4D9; border-radius:4px; padding:6px 8px; font-size:12px; }
    .ex-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600; }
    .ex-badge--pub { background:#E8F5E9; color:#2E7D32; }
    .ex-badge--draft { background:#FFF8E1; color:#F57F17; }
    .ex-badge--live { background:#E3F2FD; color:#1565C0; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

  <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:8px;">
    <div>
      <h3 style="margin:0;border:none;padding:0;">Exhibitions Management (Multi-Artist)</h3>
      <span style="font-size:12px;color:#8C8A85;">Authoritative MariaDB (<code>exhibitions</code> &amp; <code>exhibition_artworks</code>)</span>
    </div>
    <a href="<?= site_url('backend/exhibitions') ?>" class="ex-btn-secondary">+ Create Exhibition</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <!-- Create / Edit Exhibition Form -->
  <form method="post" action="<?= site_url('backend/exhibitions/save') ?>" class="ex-card" id="exhibition-form">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
    <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
    <input type="hidden" name="sync_artworks_present" value="1">
    <input type="hidden" id="exh-clear-cover" name="clear_cover_media_id" value="0">

    <h4><?= $isEdit ? 'Edit Exhibition: ' . esc((string) $ed['exhibition_code']) : 'Create Exhibition (Multi-Artist Selection)' ?></h4>

    <div class="ex-grid-3">
      <div class="ex-field"><label for="exh-title">Title (EN) *</label><input type="text" id="exh-title" name="title_en" required value="<?= esc((string) ($ed['title_en'] ?? ''), 'attr') ?>"></div>
      <div class="ex-field"><label for="exh-title-th">Title (TH)</label><input type="text" id="exh-title-th" name="title_th" value="<?= esc((string) ($ed['title_th'] ?? ''), 'attr') ?>"></div>
      <div class="ex-field"><label for="exh-slug">Slug *</label><input type="text" id="exh-slug" name="slug" required value="<?= esc((string) ($ed['slug'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="ex-grid-3">
      <div class="ex-field">
        <label for="exh-space-id">Space Venue</label>
        <select id="exh-space-id" name="space_id">
          <option value="">— Select Space —</option>
          <?php foreach (($dbSpaces ?? []) as $sp): ?>
            <option value="<?= (int) $sp['id'] ?>"<?= (int) ($ed['space_id'] ?? 0) === (int) $sp['id'] ? ' selected' : '' ?>><?= esc((string) $sp['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="ex-field">
        <label for="exh-lead-artist">Lead Artist</label>
        <select id="exh-lead-artist" name="lead_artist_id">
          <option value="">— Multi-Artist / None —</option>
          <?php foreach (($dbArtists ?? []) as $ar): ?>
            <option value="<?= (int) $ar['id'] ?>"<?= (int) ($ed['lead_artist_id'] ?? 0) === (int) $ar['id'] ? ' selected' : '' ?>><?= esc((string) $ar['name_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="ex-field"><label for="exh-venue">Venue Label</label><input type="text" id="exh-venue" name="venue" value="<?= esc((string) ($ed['venue'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="ex-grid-3">
      <div class="ex-field"><label for="exh-dates">Date Range Label</label><input type="text" id="exh-dates" name="date_range_label" placeholder="e.g. Current Exhibition" value="<?= esc((string) ($ed['date_range_label'] ?? ''), 'attr') ?>"></div>
      <div class="ex-field"><label for="exh-start-date">Start Date</label><input type="date" id="exh-start-date" name="start_date" value="<?= esc((string) ($ed['start_date'] ?? ''), 'attr') ?>"></div>
      <div class="ex-field"><label for="exh-end-date">End Date</label><input type="date" id="exh-end-date" name="end_date" value="<?= esc((string) ($ed['end_date'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="ex-grid-2">
      <div class="ex-field"><label for="exh-desc-en">Description (EN)</label><textarea id="exh-desc-en" name="description_en" rows="3"><?= esc((string) ($ed['description_en'] ?? '')) ?></textarea></div>
      <div class="ex-field"><label for="exh-desc-th">Description (TH)</label><textarea id="exh-desc-th" name="description_th" rows="3"><?= esc((string) ($ed['description_th'] ?? '')) ?></textarea></div>
    </div>

    <div style="display:flex;gap:18px;align-items:center;flex-wrap:wrap;margin-top:6px;">
      <div class="ex-field" style="width:140px;margin:0;"><label for="exh-order">Display Order</label><input type="number" id="exh-order" name="display_order" min="1" value="<?= esc((string) ($ed['display_order'] ?? 1), 'attr') ?>"></div>
      <label style="padding-top:16px;"><input type="hidden" name="is_published" value="0"><input type="checkbox" id="exh-published" name="is_published" value="1"<?= ! empty($ed['is_published']) ? ' checked' : '' ?>> Published</label>
      <label style="padding-top:16px;"><input type="hidden" name="currently_exhibiting" value="0"><input type="checkbox" id="exh-current" name="currently_exhibiting" value="1"<?= ! empty($ed['currently_exhibiting']) ? ' checked' : '' ?>> Currently Exhibiting</label>
    </div>

    <!-- Integrated Multi-Artwork Selector -->
    <div class="ex-art-picker">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
        <strong style="font-size:12px;color:#4A2E22;">Included Artworks (<span id="exh-art-count"><?= count($linkedIds) ?></span> selected)</strong>
        <input type="search" id="exh-art-filter" placeholder="Filter artworks by code or title..." style="padding:5px 10px;border:1px solid #cfc5b3;border-radius:4px;font-size:12px;width:240px;">
      </div>
      <div class="ex-art-list" id="exh-art-list">
        <?php foreach (($dbArtworks ?? []) as $aw): ?>
          <?php $awId = (int) $aw['id']; ?>
          <label class="ex-art-item" data-search="<?= esc(strtolower(($aw['artwork_code'] ?? '') . ' ' . ($aw['title_en'] ?? '')), 'attr') ?>">
            <input type="checkbox" class="exh-art-cb" name="exh_art_ids[]" value="<?= $awId ?>"<?= in_array($awId, $linkedIds, true) ? ' checked' : '' ?>>
            <span><code><?= esc((string) $aw['artwork_code']) ?></code> <?= esc((string) $aw['title_en']) ?></span>
          </label>
        <?php endforeach; ?>
      </div>
    </div>

    <div style="margin-top:14px;display:flex;gap:10px;">
      <button type="submit" class="btn">Save Exhibition</button>
      <a href="<?= site_url('backend/exhibitions') ?>" class="ex-btn-secondary">Cancel</a>
    </div>
  </form>

  <!-- Cover Image Upload Panel -->
  <?php if ($isEdit): ?>
    <div class="ex-card">
      <h4>Cover Image</h4>
      <div class="ex-cover-box">
        <?php if ($coverUid !== ''): ?>
          <img id="exh-cover-preview" class="ex-cover-preview" src="<?= esc(site_url('media/' . $coverUid), 'attr') ?>" alt="Exhibition Cover">
        <?php else: ?>
          <img id="exh-cover-preview" class="ex-cover-preview" src="" alt="No Cover" style="display:none;">
          <span id="exh-cover-empty" style="font-size:12px;color:#8C8A85;">No cover image uploaded.</span>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/exhibitions/' . (int) $ed['id'] . '/media') ?>" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
          <input type="file" id="exh-cover-file" name="media_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" required>
          <div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
          <button type="submit" class="btn">Upload Cover</button>
        </form>
        <?php if ($coverUid !== ''): ?>
          <button type="button" class="ex-btn-danger" id="btn-clear-cover">Clear Cover</button>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Exhibitions Table -->
  <div class="ex-card">
    <h4>All Exhibitions</h4>
    <table style="width:100%;border-collapse:collapse;">
      <thead><tr><th>Code</th><th>Title</th><th>Space / Venue</th><th>Dates</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach (($dbExhibitions ?? []) as $ex): ?>
          <tr>
            <td><code><?= esc((string) $ex['exhibition_code']) ?></code></td>
            <td><strong><?= esc((string) $ex['title_en']) ?></strong></td>
            <td><?= esc((string) ($ex['space_name'] ?? $ex['venue'] ?? '—')) ?></td>
            <td><?= esc((string) ($ex['date_range_label'] ?? '—')) ?></td>
            <td>
              <span class="ex-badge <?= ! empty($ex['is_published']) ? 'ex-badge--pub' : 'ex-badge--draft' ?>"><?= ! empty($ex['is_published']) ? 'Published' : 'Draft' ?></span>
              <?php if (! empty($ex['currently_exhibiting'])): ?><span class="ex-badge ex-badge--live">Live</span><?php endif; ?>
            </td>
            <td style="white-space:nowrap;">
              <a href="<?= site_url('backend/exhibitions?edit=' . (int) $ex['id']) ?>" class="ex-btn-secondary" style="padding:4px 10px;font-size:12px;">Edit</a>
              <form method="post" action="<?= site_url('backend/exhibitions/' . (int) $ex['id'] . '/publish') ?>" style="display:inline;">
                <?= csrf_field() ?>
                <input type="hidden" name="publish" value="<?= ! empty($ex['is_published']) ? '0' : '1' ?>">
                <button type="submit" class="ex-btn-secondary" style="padding:4px 10px;font-size:12px;"><?= ! empty($ex['is_published']) ? 'Unpublish' : 'Publish' ?></button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  // Auto-slug generation
  const isEdit = <?= $isEdit ? 'true' : 'false' ?>;
  const titleEl = document.getElementById('exh-title');
  const slugEl  = document.getElementById('exh-slug');
  let slugDirty = isEdit || (slugEl && slugEl.value.trim() !== '');
  slugEl?.addEventListener('input', () => { slugDirty = true; });
  if (titleEl && slugEl && !isEdit) {
    titleEl.addEventListener('input', () => {
      if (slugDirty) return;
      slugEl.value = titleEl.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    });
  }

  // Live artwork filter & selection counter
  const filterEl = document.getElementById('exh-art-filter');
  const countEl  = document.getElementById('exh-art-count');
  function updateCount() {
    if (countEl) countEl.textContent = String(document.querySelectorAll('.exh-art-cb:checked').length);
  }
  document.querySelectorAll('.exh-art-cb').forEach(cb => cb.addEventListener('change', updateCount));
  filterEl?.addEventListener('input', () => {
    const q = filterEl.value.trim().toLowerCase();
    document.querySelectorAll('#exh-art-list .ex-art-item').forEach(item => {
      item.style.display = (!q || (item.dataset.search || '').includes(q)) ? 'flex' : 'none';
    });
  });

  // Cover preview & Clear Cover
  document.getElementById('exh-cover-file')?.addEventListener('change', function () {
    const f = this.files && this.files[0];
    if (!f) return;
    const img = document.getElementById('exh-cover-preview');
    const empty = document.getElementById('exh-cover-empty');
    if (img) { img.src = URL.createObjectURL(f); img.style.display = 'block'; }
    if (empty) empty.style.display = 'none';
  });
  document.getElementById('btn-clear-cover')?.addEventListener('click', () => {
    if (!confirm('Clear the cover image from this exhibition?')) return;
    document.getElementById('exh-clear-cover').value = '1';
    document.getElementById('exhibition-form').submit();
  });
})();
</script>
<?= $this->endSection() ?>
