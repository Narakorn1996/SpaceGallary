<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Artworks Management — The Space Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:20px; margin-bottom:20px; }
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
  .field input, .field select, .field textarea { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
  @media (max-width: 900px) { .grid-2 { grid-template-columns:1fr; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $ed = $editArtwork ?? []; $isEdit = ! empty($ed['id']); ?>
<main class="main-content">
  <div class="topbar">
    <h1>จัดการผลงานศิลปะ (Artworks — MariaDB)</h1>
    <?php if ($isEdit): ?><a href="<?= site_url('backend/artworks') ?>" class="btn btn-secondary" style="text-decoration:none;">+ New Artwork</a><?php endif; ?>
  </div>
  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('backend/artworks/save') ?>" class="card">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? '')) ?>">
      <h3 style="margin-top:0;"><?= $isEdit ? 'Edit Artwork: ' . esc((string) $ed['artwork_code']) : 'Add Artwork' ?></h3>
      <div class="grid-2">
        <div class="field"><label>Title (EN) *</label><input type="text" name="title_en" required value="<?= esc((string) ($ed['title_en'] ?? '')) ?>"></div>
        <div class="field"><label>Title (TH)</label><input type="text" name="title_th" value="<?= esc((string) ($ed['title_th'] ?? '')) ?>"></div>
        <div class="field">
          <label>Artist *</label>
          <select name="artist_id" required>
            <?php foreach (($dbArtists ?? []) as $ar): ?>
              <option value="<?= (int) $ar['id'] ?>" <?= (int) ($ed['artist_id'] ?? 0) === (int) $ar['id'] ? 'selected' : '' ?>><?= esc((string) $ar['name_en']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label>Medium / Technique</label><input type="text" name="medium_tech" value="<?= esc((string) ($ed['medium_tech'] ?? '')) ?>"></div>
        <div class="field"><label>Dimensions</label><input type="text" name="dimensions" value="<?= esc((string) ($ed['dimensions'] ?? '')) ?>"></div>
        <div class="field"><label>Year</label><input type="text" name="year_label" value="<?= esc((string) ($ed['year_label'] ?? '')) ?>"></div>
        <div class="field"><label>Price (USD)</label><input type="number" step="0.01" min="0" name="price_usd" value="<?= esc((string) ($ed['price_usd'] ?? '')) ?>"></div>
        <div class="field">
          <label>Sale Status</label>
          <select name="status">
            <?php foreach (['available', 'reserved', 'sold'] as $st): ?>
              <option value="<?= $st ?>" <?= ($ed['status'] ?? 'available') === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="margin-top:12px;display:flex;gap:18px;flex-wrap:wrap;">
        <input type="hidden" name="is_price_tbc" value="0">
        <label><input type="checkbox" name="is_price_tbc" value="1" <?= ! empty($ed['is_price_tbc'] ?? 1) ? 'checked' : '' ?>> Price on Request (TBC)</label>
        <input type="hidden" name="show_in_shop" value="0">
        <label><input type="checkbox" name="show_in_shop" value="1" <?= ! empty($ed['show_in_shop'] ?? 1) ? 'checked' : '' ?>> Show in Shop</label>
      </div>
      <div style="margin-top:14px;"><button type="submit" class="btn">Save Artwork</button></div>
    </form>

    <div class="card">
      <table class="data-table" style="width:100%;border-collapse:collapse;">
        <thead><tr><th>Code</th><th>Title</th><th>Artist</th><th>Price (USD)</th><th>Status</th><th>Published</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach (($dbArtworks ?? []) as $aw): ?>
            <tr>
              <td><code><?= esc((string) $aw['artwork_code']) ?></code></td>
              <td><?= esc((string) $aw['title_en']) ?></td>
              <td><?= esc((string) ($aw['artist_name_en'] ?? '')) ?></td>
              <td><?= ! empty($aw['is_price_tbc']) ? 'Price on request (TBC)' : '$' . esc((string) $aw['price_usd']) ?></td>
              <td><?= esc((string) $aw['status']) ?></td>
              <td><?= ! empty($aw['is_published']) ? 'Published' : 'Draft' ?></td>
              <td>
                <a href="<?= site_url('backend/artworks?edit=' . (int) $aw['id']) ?>" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;text-decoration:none;">Edit</a>
                <form method="post" action="<?= site_url('backend/artworks/' . (int) $aw['id'] . '/publish') ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="publish" value="<?= ! empty($aw['is_published']) ? '0' : '1' ?>">
                  <button type="submit" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;"><?= ! empty($aw['is_published']) ? 'Unpublish' : 'Publish' ?></button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?= $this->endSection() ?>
