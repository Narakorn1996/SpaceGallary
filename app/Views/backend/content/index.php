<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Content Management — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:20px; margin-bottom:20px; }
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
  .field input, .field select, .field textarea { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $ed = $editSection ?? []; ?>
<main class="main-content">
  <div class="topbar"><h1>จัดการเนื้อหาเว็บไซต์ (Content Sections — MariaDB)</h1></div>
  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('backend/content/save') ?>" class="card">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? '')) ?>">
      <div class="grid-2">
        <div class="field"><label>Page Key *</label><input type="text" name="page_key" required value="<?= esc((string) ($ed['page_key'] ?? 'home')) ?>"></div>
        <div class="field"><label>Section Key *</label><input type="text" name="section_key" required value="<?= esc((string) ($ed['section_key'] ?? '')) ?>"></div>
        <div class="field"><label>Label *</label><input type="text" name="label" required value="<?= esc((string) ($ed['label'] ?? '')) ?>"></div>
        <div class="field">
          <label>Status</label>
          <select name="status">
            <?php foreach (['draft', 'published'] as $st): ?>
              <option value="<?= $st ?>" <?= ($ed['status'] ?? 'draft') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label>Title (EN)</label><input type="text" name="title_en" value="<?= esc((string) ($ed['title_en'] ?? '')) ?>"></div>
        <div class="field"><label>Title (TH)</label><input type="text" name="title_th" value="<?= esc((string) ($ed['title_th'] ?? '')) ?>"></div>
      </div>
      <div style="margin-top:14px;"><button type="submit" class="btn">Save Content Section</button></div>
    </form>

    <div class="card">
      <table class="data-table" style="width:100%;border-collapse:collapse;">
        <thead><tr><th>Page</th><th>Key</th><th>Label</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach (($dbSections ?? []) as $sec): ?>
            <tr>
              <td><?= esc((string) $sec['page_key']) ?></td>
              <td><code><?= esc((string) $sec['section_key']) ?></code></td>
              <td><?= esc((string) $sec['label']) ?></td>
              <td><?= esc((string) $sec['status']) ?></td>
              <td><a href="<?= site_url('backend/content?edit=' . (int) $sec['id']) ?>" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;text-decoration:none;">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?= $this->endSection() ?>
