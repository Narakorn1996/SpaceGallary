<!DOCTYPE html>
<html lang="<?= in_array($page, ['privacy-pdpa'], true) ? 'th' : 'en' ?>" data-page="<?= esc($page) ?>" data-root="<?= base_url() ?>" data-mode="<?= !empty($staticExport) ? 'static' : 'ci4' ?>">
<head>
<?= $this->renderSection('head') ?>
</head>
<body data-slug="<?= esc($slug ?? '', 'attr') ?>">
<?= $this->include('frontend/layouts/header') ?>
<?= $this->renderSection('content') ?>
</body>
</html>
