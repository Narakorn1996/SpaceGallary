<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Journal Article — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:20px; margin-bottom:20px; }
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
  .field input, .field select, .field textarea { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $ed = $dbArticle ?? []; ?>
<main class="main-content">
  <div class="topbar">
    <h1><?= ! empty($ed['id']) ? 'Edit Article: ' . esc((string) $ed['title_en']) : 'New Journal Article' ?></h1>
    <a href="<?= site_url('backend/journal') ?>" class="btn btn-secondary" style="text-decoration:none;">← Back to Journal</a>
  </div>
  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('backend/journal/save') ?>" class="card">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? '')) ?>">
      <div class="grid-2">
        <div class="field"><label>Title (EN) *</label><input type="text" name="title_en" required value="<?= esc((string) ($ed['title_en'] ?? '')) ?>"></div>
        <div class="field"><label>Slug *</label><input type="text" name="slug" value="<?= esc((string) ($ed['slug'] ?? '')) ?>"></div>
        <div class="field">
          <label>Pillar</label>
          <select name="pillar">
            <?php foreach (['art', 'wine', 'policy', 'way_of_life', 'health'] as $pl): ?>
              <option value="<?= $pl ?>" <?= ($ed['pillar'] ?? 'art') === $pl ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $pl)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Status</label>
          <select name="status">
            <?php foreach (['draft', 'published', 'archived'] as $st): ?>
              <option value="<?= $st ?>" <?= ($ed['status'] ?? 'draft') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field" style="grid-column:1 / -1;"><label>Content (EN)</label><textarea name="content_en" rows="6"><?= esc((string) ($ed['content_en'] ?? '')) ?></textarea></div>
      </div>
      <div style="margin-top:14px;"><button type="submit" class="btn">Save Article</button></div>
    </form>
  </div>
</main>
<?= $this->endSection() ?>
