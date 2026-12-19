<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Website Settings — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:20px; max-width:760px; }
  .field { margin-bottom:14px; }
  .field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
  .field input { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $cfg = $dbConfig ?? []; $s = $cfg['settings'] ?? []; ?>
<main class="main-content">
  <div class="topbar"><h1>ตั้งค่าเว็บไซต์ (Website Settings — MariaDB)</h1></div>
  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px;border-radius:6px;margin-bottom:14px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('backend/settings/save') ?>" class="card">
      <?= csrf_field() ?>
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($cfg['version_token'] ?? '')) ?>">
      <div class="field"><label>Site Title</label><input type="text" name="siteTitle" value="<?= esc((string) ($s['siteTitle'] ?? 'The Space')) ?>"></div>
      <div class="field"><label>Contact Email</label><input type="email" name="contactEmail" value="<?= esc((string) ($s['contactEmail'] ?? '')) ?>"></div>
      <div class="field"><label>Contact Phone</label><input type="text" name="contactPhone" value="<?= esc((string) ($s['contactPhone'] ?? '')) ?>"></div>
      <p style="font-size:12px;color:#6b625b;">
        Fail-closed P0 invariants enforced server-side: Currency = <strong>USD</strong> · Wine Mode = <strong>OFF</strong> · Payment Integration = <strong>OFF</strong> · Bank Transfer = <strong>OFF</strong> (Config Version: <?= (int) ($cfg['config_version'] ?? 1) ?>)
      </p>
      <button type="submit" class="btn">Save Settings</button>
    </form>
  </div>
</main>
<?= $this->endSection() ?>
