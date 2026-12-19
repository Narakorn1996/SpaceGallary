<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Spaces Management — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:20px; margin-bottom:20px; }
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
  .field input, .field select, .field textarea { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $ed = $editSpace ?? []; $isEdit = ! empty($ed['id']); ?>
<main class="main-content">
  <div class="topbar">
    <h1>จัดการพื้นที่และสาขา (Spaces — MariaDB)</h1>
    <?php if ($isEdit): ?><a href="<?= site_url('backend/spaces') ?>" class="btn btn-secondary" style="text-decoration:none;">+ New Space</a><?php endif; ?>
  </div>
  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('backend/spaces/save') ?>" class="card">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($ed['id'] ?? 0) ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? '')) ?>">
      <div class="grid-2">
        <div class="field"><label>Name (EN) *</label><input type="text" name="name_en" required value="<?= esc((string) ($ed['name_en'] ?? '')) ?>"></div>
        <div class="field"><label>Slug *</label><input type="text" name="slug" value="<?= esc((string) ($ed['slug'] ?? '')) ?>"></div>
        <div class="field"><label>Location</label><input type="text" name="location" value="<?= esc((string) ($ed['location'] ?? '')) ?>"></div>
        <div class="field">
          <label>Status</label>
          <select name="status">
            <?php foreach (['draft', 'published'] as $st): ?>
              <option value="<?= $st ?>" <?= ($ed['status'] ?? 'draft') === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div style="margin-top:14px;"><button type="submit" class="btn">Save Space</button></div>
    </form>

    <div class="card">
      <table class="data-table" style="width:100%;border-collapse:collapse;">
        <thead><tr><th>Code</th><th>Name</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach (($dbSpaces ?? []) as $sp): ?>
            <tr>
              <td><code><?= esc((string) $sp['space_code']) ?></code></td>
              <td><?= esc((string) $sp['name_en']) ?></td>
              <td><?= esc((string) ($sp['location'] ?? '')) ?></td>
              <td><?= esc((string) $sp['status']) ?></td>
              <td><a href="<?= site_url('backend/spaces?edit=' . (int) $sp['id']) ?>" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;text-decoration:none;">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?= $this->endSection() ?>
