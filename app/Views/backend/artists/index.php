<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Artists — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .pill { display:inline-block; padding:4px 10px; border-radius:4px; font-size:11px; font-weight:600; }
    .pill-on { background:#E8F5E9; color:#2E7D32; }
    .pill-off { background:#EDE6D8; color:#6b625b; }
    .mode-banner { background:#fff; border:1px solid var(--border-color); border-radius:6px; padding:14px 18px; margin-bottom:20px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; }
    .ar-thumb { width:40px; height:40px; border-radius:50%; object-fit:cover; border:1px solid #DDD5C6; flex-shrink:0; }
    .ar-monogram { width:40px; height:40px; border-radius:50%; background:#FAF8F3; border:1px solid #DDD5C6; color:#4A2E22; font-family:'Cormorant Garamond',serif; font-weight:600; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0; font-size:14px; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content">
  <div class="topbar">
    <div>
      <h1>Artists Management — Profiles &amp; Adaptive Selection</h1>
      <p style="font-size:13px;color:#6b625b;margin-top:4px;">Published artists appear in the public directory. Show in Shop controls artwork shop eligibility.</p>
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
      <span style="font-size:13px;color:#6b625b;">Total: <strong><?= count($dbArtists ?? []) ?></strong> artists · Production MariaDB</span>
    </form>

    <div class="table-wrap" style="overflow-x:auto;background:#fff;border:1px solid var(--border-color);border-radius:6px;">
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr>
            <th>Artist</th>
            <th>Specialty</th>
            <th>Published</th>
            <th>Show in Shop</th>
            <th>Updated (UTC)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($dbArtists ?? []) as $a): ?>
            <?php
              $words = preg_split('/\s+/', trim((string) ($a['name_en'] ?? 'A')));
              $initials = strtoupper(substr($words[0] ?? 'A', 0, 1) . substr($words[1] ?? '', 0, 1));
              $vToken = \App\Services\ArtistService::versionToken($a);
            ?>
            <tr>
              <td>
                <div style="display:flex;align-items:center;gap:10px;">
                  <?php if (! empty($a['portrait_media_uid'])): ?>
                    <img class="ar-thumb" src="<?= esc(site_url('media/' . $a['portrait_media_uid']), 'attr') ?>" alt="<?= esc((string) $a['name_en'], 'attr') ?>">
                  <?php else: ?>
                    <span class="ar-monogram"><?= esc($initials) ?></span>
                  <?php endif; ?>
                  <div>
                    <strong><?= esc((string) $a['name_en']) ?></strong>
                    <?php if (! empty($a['is_demo_sample'])): ?><span class="pill pill-off" style="margin-left:6px;">Sample</span><?php endif; ?>
                    <?php if (! empty($a['is_archived'])): ?><span class="pill pill-off" style="margin-left:6px;">Archived</span><?php endif; ?><br>
                    <small style="color:#8C8A85;"><?= esc((string) ($a['name_th'] ?? '')) ?> · <?= esc((string) $a['artist_code']) ?></small>
                  </div>
                </div>
              </td>
              <td><?= esc((string) ($a['specialty'] ?? '')) ?></td>
              <td>
                <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/publish') ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="publish" value="<?= empty($a['is_published']) ? '1' : '0' ?>">
                  <label style="cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-size:12px;">
                    <input type="checkbox" <?= ! empty($a['is_published']) ? 'checked' : '' ?> onchange="this.form.submit()">
                    <span class="pill <?= ! empty($a['is_published']) ? 'pill-on' : 'pill-off' ?>"><?= ! empty($a['is_published']) ? 'Published' : 'Draft' ?></span>
                  </label>
                </form>
              </td>
              <td>
                <form method="post" action="<?= site_url('backend/artists/save') ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                  <input type="hidden" name="expected_version_token" value="<?= esc($vToken, 'attr') ?>">
                  <input type="hidden" name="show_in_shop" value="<?= empty($a['show_in_shop']) ? '1' : '0' ?>">
                  <label style="cursor:pointer;display:inline-flex;align-items:center;gap:6px;font-size:12px;">
                    <input type="checkbox" <?= ! empty($a['show_in_shop']) ? 'checked' : '' ?> onchange="this.form.submit()">
                    <span><?= ! empty($a['show_in_shop']) ? 'Yes' : 'No' ?></span>
                  </label>
                </form>
              </td>
              <td><small><?= esc((string) ($a['updated_at'] ?? $a['created_at'])) ?></small></td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                  <a href="<?= site_url('backend/artists/form?id=' . (int) $a['id']) ?>" class="btn btn-small" style="text-decoration:none;">Edit</a>
                  <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/archive') ?>" onsubmit="return confirm('<?= empty($a['is_archived']) ? 'Archive' : 'Restore' ?> artist <?= esc(addslashes((string) $a['name_en']), 'attr') ?>?');" style="display:inline;">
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
