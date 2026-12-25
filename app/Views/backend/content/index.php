<?= $this->extend('backend/layouts/main') ?>
<?php
$ed       = $editSection ?? [];
$isEdit   = ! empty($ed['id']);
$heroUid  = (string) ($ed['hero_media_uid'] ?? '');
$pages    = $pageKeys ?? ['home' => 'Home', 'spaces' => 'Spaces', 'sansai' => 'Sansai Art Space', 'contact' => 'Contact'];
$curPage  = (string) ($ed['page_key'] ?? 'home');
if ($curPage !== '' && ! array_key_exists($curPage, $pages)) {
    $pages[$curPage] = ucfirst($curPage);
}
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Content Management — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .cms-card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:22px; margin-bottom:22px; }
    .cms-card h4 { margin:0 0 14px; font-size:15px; color:#4A2E22; border-bottom:1px solid #EAE4D9; padding-bottom:8px; }
    .cms-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .cms-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
    @media (max-width: 1000px) { .cms-grid-2, .cms-grid-3 { grid-template-columns:1fr; } }
    .cms-field { margin-bottom:12px; }
    .cms-field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
    .cms-field input, .cms-field select, .cms-field textarea {
      width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit;
    }
    .cms-btn-secondary { background:#fff; color:#4A2E22; border:1px solid #cfc5b3; padding:8px 14px; border-radius:4px; cursor:pointer; font:inherit; font-size:13px; text-decoration:none; display:inline-block; }
    .cms-btn-danger { background:#FDECEA; color:#8E2B26; border:1px solid #F5C6C3; padding:6px 12px; border-radius:4px; cursor:pointer; font-size:12px; }
    .cms-filter-bar { display:grid; grid-template-columns:2fr 1fr 1fr; gap:12px; margin-bottom:16px; }
    @media (max-width: 800px) { .cms-filter-bar { grid-template-columns:1fr; } }
    .cms-hero-box { display:flex; align-items:center; gap:16px; flex-wrap:wrap; padding:12px; background:#FAF8F3; border:1px solid #DDD5C6; border-radius:6px; margin-bottom:12px; }
    .cms-hero-preview { width:180px; height:100px; object-fit:cover; border-radius:4px; border:1px solid #DDD5C6; background:#fff; }
    .cms-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600; }
    .cms-badge--pub { background:#E8F5E9; color:#2E7D32; }
    .cms-badge--draft { background:#FFF8E1; color:#F57F17; }
    .cms-modal-backdrop { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center; padding:20px; }
    .cms-modal-backdrop.open { display:flex; }
    .cms-modal { background:#fff; border-radius:8px; max-width:680px; width:100%; padding:24px; max-height:85vh; overflow:auto; border:1px solid #DDD5C6; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

  <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:8px;">
    <div>
      <h3 style="margin:0;border:none;padding:0;">Website Content Management</h3>
      <span style="font-size:12px;color:#8C8A85;">Milestone 13 · Authoritative MariaDB (<code>website_content_sections</code>)</span>
    </div>
    <a href="<?= site_url('backend/content') ?>" class="cms-btn-secondary" id="btn-new-content">+ New Content Section</a>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <!-- Edit / Create Content Section Form -->
  <form method="post" action="<?= site_url('backend/content/save') ?>" class="cms-card" id="cms-form">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
    <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
    <input type="hidden" id="cms-hero-media-id" name="hero_media_id" value="<?= esc((string) ($ed['hero_media_id'] ?? ''), 'attr') ?>">
    <input type="hidden" id="cms-clear-hero" name="clear_hero_media_id" value="0">

    <h4><?= $isEdit ? 'Edit Content Section: ' . esc((string) ($ed['label'] ?? '')) : 'New Content Section' ?></h4>

    <div class="cms-grid-3">
      <div class="cms-field">
        <label for="cms-page-key">Page *</label>
        <select id="cms-page-key" name="page_key" required>
          <?php foreach ($pages as $pk => $plabel): ?>
            <option value="<?= esc($pk, 'attr') ?>"<?= $curPage === $pk ? ' selected' : '' ?>><?= esc($plabel) ?> (<?= esc($pk) ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="cms-field"><label for="cms-section-key">Section Key *</label><input type="text" id="cms-section-key" name="section_key" required value="<?= esc((string) ($ed['section_key'] ?? ''), 'attr') ?>"></div>
      <div class="cms-field"><label for="cms-label">Internal Label *</label><input type="text" id="cms-label" name="label" required value="<?= esc((string) ($ed['label'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="cms-grid-2">
      <div class="cms-field"><label for="cms-eyebrow">Eyebrow (EN)</label><input type="text" id="cms-eyebrow" name="eyebrow_en" value="<?= esc((string) ($ed['eyebrow_en'] ?? ''), 'attr') ?>"></div>
      <div class="cms-field"><label for="cms-eyebrow-th">Eyebrow (TH)</label><input type="text" id="cms-eyebrow-th" name="eyebrow_th" value="<?= esc((string) ($ed['eyebrow_th'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="cms-grid-2">
      <div class="cms-field"><label for="cms-title">Title (EN) *</label><input type="text" id="cms-title" name="title_en" required value="<?= esc((string) ($ed['title_en'] ?? ''), 'attr') ?>"></div>
      <div class="cms-field"><label for="cms-title-th">Title (TH)</label><input type="text" id="cms-title-th" name="title_th" value="<?= esc((string) ($ed['title_th'] ?? ''), 'attr') ?>"></div>
    </div>

    <div class="cms-grid-2">
      <div class="cms-field"><label for="cms-body">Body Copy (EN)</label><textarea id="cms-body" name="body_en" rows="4"><?= esc((string) ($ed['body_en'] ?? '')) ?></textarea></div>
      <div class="cms-field"><label for="cms-body-th">Body Copy (TH)</label><textarea id="cms-body-th" name="body_th" rows="4"><?= esc((string) ($ed['body_th'] ?? '')) ?></textarea></div>
    </div>

    <div class="cms-grid-2" style="max-width:480px;">
      <div class="cms-field"><label for="cms-display-order">Display Order</label><input type="number" id="cms-display-order" name="display_order" min="1" value="<?= esc((string) ($ed['display_order'] ?? 1), 'attr') ?>"></div>
      <div class="cms-field">
        <label for="cms-status">Status</label>
        <select id="cms-status" name="status">
          <?php foreach (['draft', 'published'] as $st): ?>
            <option value="<?= $st ?>"<?= ($ed['status'] ?? 'draft') === $st ? ' selected' : '' ?>><?= ucfirst($st) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:14px;">
      <button type="submit" class="btn">Save Content</button>
      <button type="button" class="cms-btn-secondary" id="btn-preview-content">Preview</button>
      <a href="<?= site_url('backend/content') ?>" class="cms-btn-secondary">Cancel</a>
    </div>
  </form>

  <!-- Hero Image Upload Panel -->
  <?php if ($isEdit): ?>
    <div class="cms-card">
      <h4>Section Hero Image</h4>
      <div class="cms-hero-box">
        <?php if ($heroUid !== ''): ?>
          <img id="cms-hero-preview" class="cms-hero-preview" src="<?= esc(site_url('media/' . $heroUid), 'attr') ?>" alt="Section Hero">
        <?php else: ?>
          <img id="cms-hero-preview" class="cms-hero-preview" src="" alt="No Hero" style="display:none;">
          <span id="cms-hero-empty" style="font-size:12px;color:#8C8A85;">No hero image uploaded.</span>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/content/' . (int) $ed['id'] . '/media') ?>" enctype="multipart/form-data" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
          <?= csrf_field() ?>
          <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? ''), 'attr') ?>">
          <input type="file" id="cms-hero-file" name="media_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" required>
          <div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
          <button type="submit" class="btn">Upload Image</button>
        </form>
        <?php if ($heroUid !== ''): ?>
          <button type="button" class="cms-btn-danger" id="btn-clear-image">Clear Image</button>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>

  <!-- Search & Filter Bar + Sections Table -->
  <div class="cms-card">
    <h4>All Content Sections</h4>
    <div class="cms-filter-bar">
      <div class="cms-field" style="margin:0;">
        <label for="cms-search">Search</label>
        <input type="search" id="cms-search" placeholder="Search key, label, or title...">
      </div>
      <div class="cms-field" style="margin:0;">
        <label for="cms-page-filter">Page Filter</label>
        <select id="cms-page-filter">
          <option value="">All Pages</option>
          <?php foreach ($pages as $pk => $plabel): ?>
            <option value="<?= esc($pk, 'attr') ?>"><?= esc($plabel) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="cms-field" style="margin:0;">
        <label for="cms-status-filter">Status Filter</label>
        <select id="cms-status-filter">
          <option value="">All Statuses</option>
          <option value="published">Published</option>
          <option value="draft">Draft</option>
        </select>
      </div>
    </div>

    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr><th>Page</th><th>Key</th><th>Label</th><th>Title (EN)</th><th>Order</th><th>Status</th><th>Action</th></tr>
      </thead>
      <tbody id="cms-table-body">
        <?php foreach (($dbSections ?? []) as $sec): ?>
          <tr class="cms-row"
              data-page="<?= esc(strtolower((string) $sec['page_key']), 'attr') ?>"
              data-status="<?= esc(strtolower((string) $sec['status']), 'attr') ?>"
              data-text="<?= esc(strtolower(($sec['section_key'] ?? '') . ' ' . ($sec['label'] ?? '') . ' ' . ($sec['title_en'] ?? '')), 'attr') ?>">
            <td><?= esc((string) $sec['page_key']) ?></td>
            <td><code><?= esc((string) $sec['section_key']) ?></code></td>
            <td><?= esc((string) $sec['label']) ?></td>
            <td><?= esc((string) ($sec['title_en'] ?? '')) ?></td>
            <td><?= (int) ($sec['display_order'] ?? 1) ?></td>
            <td><span class="cms-badge <?= ($sec['status'] ?? '') === 'published' ? 'cms-badge--pub' : 'cms-badge--draft' ?>"><?= esc(ucfirst((string) $sec['status'])) ?></span></td>
            <td><a href="<?= site_url('backend/content?edit=' . (int) $sec['id']) ?>" class="cms-btn-secondary" style="padding:4px 10px;font-size:12px;">Edit</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Live Preview Modal -->
<div class="cms-modal-backdrop" id="cms-preview-modal" role="dialog" aria-modal="true" aria-labelledby="cms-preview-heading">
  <div class="cms-modal">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #EAE4D9;padding-bottom:10px;margin-bottom:16px;">
      <h4 id="cms-preview-heading" style="margin:0;">Content Section Preview</h4>
      <button type="button" class="cms-btn-secondary" id="btn-close-preview" style="padding:4px 10px;">Close ×</button>
    </div>
    <div style="font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#8C8A85;margin-bottom:6px;" id="pv-eyebrow"></div>
    <h2 style="font-family:'Cormorant Garamond',serif;color:#4A2E22;margin:0 0 10px;" id="pv-title"></h2>
    <p style="font-size:14px;line-height:1.7;color:#4A2E22;white-space:pre-line;margin:0;" id="pv-body"></p>
  </div>
</div>

<script>
(function () {
  // Search & Filter bar
  const searchEl = document.getElementById('cms-search');
  const pageEl   = document.getElementById('cms-page-filter');
  const statusEl = document.getElementById('cms-status-filter');
  function applyFilters() {
    const q = (searchEl?.value || '').trim().toLowerCase();
    const pg = (pageEl?.value || '').trim().toLowerCase();
    const st = (statusEl?.value || '').trim().toLowerCase();
    document.querySelectorAll('#cms-table-body .cms-row').forEach(tr => {
      const matchQ  = !q || (tr.dataset.text || '').includes(q);
      const matchPg = !pg || tr.dataset.page === pg;
      const matchSt = !st || tr.dataset.status === st;
      tr.style.display = (matchQ && matchPg && matchSt) ? '' : 'none';
    });
  }
  searchEl?.addEventListener('input', applyFilters);
  pageEl?.addEventListener('change', applyFilters);
  statusEl?.addEventListener('change', applyFilters);

  // Live preview modal
  const modal = document.getElementById('cms-preview-modal');
  document.getElementById('btn-preview-content')?.addEventListener('click', () => {
    document.getElementById('pv-eyebrow').textContent = document.getElementById('cms-eyebrow')?.value || '';
    document.getElementById('pv-title').textContent   = document.getElementById('cms-title')?.value || '(Untitled Section)';
    document.getElementById('pv-body').textContent    = document.getElementById('cms-body')?.value || '';
    modal?.classList.add('open');
  });
  document.getElementById('btn-close-preview')?.addEventListener('click', () => modal?.classList.remove('open'));
  modal?.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('open'); });

  // Hero file live preview
  const heroFile = document.getElementById('cms-hero-file');
  heroFile?.addEventListener('change', () => {
    const f = heroFile.files && heroFile.files[0];
    if (!f) return;
    const img = document.getElementById('cms-hero-preview');
    const empty = document.getElementById('cms-hero-empty');
    if (img) { img.src = URL.createObjectURL(f); img.style.display = 'block'; }
    if (empty) empty.style.display = 'none';
  });

  // Clear Image button
  document.getElementById('btn-clear-image')?.addEventListener('click', () => {
    if (!confirm('Clear the hero image from this content section?')) return;
    document.getElementById('cms-clear-hero').value = '1';
    document.getElementById('cms-hero-media-id').value = '';
    document.getElementById('cms-form').submit();
  });
})();
</script>
<?= $this->endSection() ?>
