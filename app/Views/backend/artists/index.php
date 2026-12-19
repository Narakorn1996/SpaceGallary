<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Artists — The Space Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .pill { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 600; }
  .pill-on { background: #E8F5E9; color: #2E7D32; }
  .pill-off { background: #EDE6D8; color: #6b625b; }
  .mode-banner { background: #fff; border: 1px solid var(--border-color); border-radius: 6px; padding: 14px 18px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content">
  <div class="topbar">
    <div>
      <h1>Manage Artists (MariaDB)</h1>
      <p style="font-size:13px;color:#6b625b;margin-top:4px;">Published artists appear in the public Artists directory. Show in Shop controls artwork shop eligibility.</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <a href="<?= site_url('artists') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary" style="text-decoration:none;">View Artists Directory ↗</a>
      <a href="<?= site_url('backend/artists/form') ?>" class="btn" style="text-decoration:none;">+ Add New Artist</a>
    </div>
  </div>

  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('backend/artists') ?>" class="mode-banner">
      <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
        <input type="text" name="q" value="<?= esc((string) ($search ?? '')) ?>" placeholder="Search name, code, or slug..." style="padding:8px 12px;border:1px solid #cfc5b3;border-radius:4px;">
        <select name="status" style="padding:8px 12px;border:1px solid #cfc5b3;border-radius:4px;">
          <option value="all" <?= ($status ?? 'all') === 'all' ? 'selected' : '' ?>>All Status</option>
          <option value="published" <?= ($status ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
          <option value="draft" <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
          <option value="archived" <?= ($status ?? '') === 'archived' ? 'selected' : '' ?>>Archived</option>
        </select>
        <button type="submit" class="btn btn-small">Filter</button>
      </div>
      <span style="font-size:13px;color:#6b625b;">Total: <strong><?= count($dbArtists ?? []) ?></strong> artists</span>
    </form>

    <div class="table-wrap" style="overflow-x:auto;background:#fff;border:1px solid var(--border-color);border-radius:6px;">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr>
            <th>Artist</th>
            <th>Specialty</th>
            <th>Directory Status</th>
            <th>Shop</th>
            <th>Updated (UTC)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($dbArtists ?? []) as $a): ?>
            <tr>
              <td>
                <strong><?= esc((string) $a['name_en']) ?></strong>
                <?php if (! empty($a['is_demo_sample'])): ?><span class="pill pill-off" style="margin-left:6px;">Sample</span><?php endif; ?>
                <?php if (! empty($a['is_archived'])): ?><span class="pill pill-off" style="margin-left:6px;">Archived</span><?php endif; ?><br>
                <small style="color:#8C8A85;"><?= esc((string) ($a['name_th'] ?? '')) ?> · <?= esc((string) $a['artist_code']) ?></small>
              </td>
              <td><?= esc((string) ($a['specialty'] ?? '')) ?></td>
              <td>
                <span class="pill <?= ! empty($a['is_published']) ? 'pill-on' : 'pill-off' ?>"><?= ! empty($a['is_published']) ? 'Published' : 'Draft' ?></span>
              </td>
              <td><?= ! empty($a['show_in_shop']) ? 'Yes' : 'No' ?></td>
              <td><small><?= esc((string) ($a['updated_at'] ?? $a['created_at'])) ?></small></td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                  <a href="<?= site_url('backend/artists/form?id=' . (int) $a['id']) ?>" class="btn btn-small" style="text-decoration:none;">Edit</a>
                  <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/publish') ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="publish" value="<?= empty($a['is_published']) ? '1' : '0' ?>">
                    <button type="submit" class="btn btn-small btn-secondary"><?= empty($a['is_published']) ? 'Publish' : 'Unpublish' ?></button>
                  </form>
                  <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/archive') ?>" style="display:inline;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="archive" value="<?= empty($a['is_archived']) ? '1' : '0' ?>">
                    <button type="submit" class="btn btn-small btn-secondary"><?= empty($a['is_archived']) ? 'Archive' : 'Restore' ?></button>
                  </form>
                  <?php if (! empty($a['is_published']) && empty($a['is_archived'])): ?>
                    <a href="<?= site_url('artists/' . rawurlencode((string) $a['slug'])) ?>" target="_blank" rel="noopener noreferrer" style="font-size:12px;">View ↗</a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?= $this->endSection() ?>
