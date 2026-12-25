<!DOCTYPE html>
<html lang="<?= in_array($page, ['dashboard', 'manage-arts', 'website-settings'], true) ? 'th' : 'en' ?>" data-page="<?= esc($page) ?>" data-root="<?= base_url() ?>" data-mode="<?= !empty($staticExport) ? 'static' : 'ci4' ?>">
<head>
<?= $this->renderSection('head') ?>
</head>
<body>
<?= $this->include('backend/layouts/sidebar') ?>
<?= $this->renderSection('content') ?>
<?php if (empty($staticExport)): ?>
<?= $this->include('backend/auth/logout') ?>
<?php endif ?>
<script src="<?= base_url('assets/admin/js/upload-guard.js') ?>?v=<?= @filemtime(FCPATH . 'assets/admin/js/upload-guard.js') ?: '1' ?>"></script>
</body>
</html>
