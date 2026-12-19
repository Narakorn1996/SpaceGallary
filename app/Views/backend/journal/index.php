<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Journal Management — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content">
  <div class="topbar">
    <h1>จัดการบทความและเรื่องราว (Journal — MariaDB)</h1>
    <a href="<?= site_url('backend/journal/form') ?>" class="btn" style="text-decoration:none;">+ New Article</a>
  </div>
  <div class="content">
    <div style="background:#fff;border:1px solid var(--border-color);border-radius:8px;padding:20px;">
      <table class="data-table" style="width:100%;border-collapse:collapse;">
        <thead><tr><th>Code</th><th>Title</th><th>Pillar</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach (($dbArticles ?? []) as $art): ?>
            <tr>
              <td><code><?= esc((string) $art['article_code']) ?></code></td>
              <td><?= esc((string) $art['title_en']) ?></td>
              <td><?= esc((string) $art['pillar']) ?></td>
              <td><?= esc((string) $art['status']) ?></td>
              <td><a href="<?= site_url('backend/journal/form?id=' . (int) $art['id']) ?>" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;text-decoration:none;">Edit</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?= $this->endSection() ?>
