<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Journal Management — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .j-toolbar { display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin:16px 0; }
  .j-toolbar input, .j-toolbar select { padding:9px 11px; border:1px solid #cfc5b3; border-radius:4px; font-size:13.5px; background:#fff; min-width:0; max-width:100%; box-sizing:border-box; }
  .j-toolbar input { flex:1 1 220px; }
  .j-table-wrap { width:100%; overflow-x:auto; background:#fff; border:1px solid var(--border-color); border-radius:6px; }
  .j-table { width:100%; border-collapse:collapse; min-width:680px; }
  .j-table th, .j-table td { padding:12px 14px; border-bottom:1px solid #eee8dc; text-align:left; font-size:13.5px; vertical-align:middle; }
  .j-table th { font-size:11.5px; text-transform:uppercase; letter-spacing:.08em; color:#6b625b; background:#FAF8F3; }
  .j-thumb { width:56px; height:42px; object-fit:cover; border:1px solid #d9d0bf; border-radius:3px; background:#FAF8F3; display:block; }
  .j-thumb-fallback { width:56px; height:42px; border:1px solid #d9d0bf; border-radius:3px; background:#FAF8F3; color:#8B7D6B; display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:600; letter-spacing:.04em; }
  .j-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600; text-transform:uppercase; }
  .j-badge-published { background:#E8F5E9; color:#2E7D32; }
  .j-badge-draft { background:#FFF8E1; color:#9C4A24; }
  .j-badge-archived { background:#EFECE6; color:#6b625b; }
  .j-actions { display:flex; gap:6px; flex-wrap:wrap; align-items:center; }
  .j-btn-sm { padding:6px 10px; font-size:12px; border:1px solid #cfc5b3; border-radius:4px; background:#fff; color:#1e1e1e; text-decoration:none; cursor:pointer; }
  .j-btn-sm:hover { background:#FAF8F3; }
  .j-btn-sm:disabled { opacity:.5; cursor:not-allowed; }
  .j-pagination { display:flex; gap:8px; align-items:center; justify-content:flex-end; margin-top:14px; font-size:13px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
  $articles     = $dbArticles ?? [];
  $labels       = $pillarLabels ?? ['art' => 'Art', 'wine' => 'Wine', 'policy' => 'Public Policy', 'way_of_life' => 'Way of Life', 'health' => 'Health'];
  $q            = (string) ($search ?? '');
  $curPillar    = (string) ($pillar ?? 'all');
  $curStatus    = (string) ($status ?? 'all');
  $pageNum      = (int) ($currentPage ?? 1);
  $totalPgs     = (int) ($totalPages ?? 1);
  $totalItems   = (int) ($totalCount ?? count($articles));
  $baseQuery    = array_filter(['q' => $q, 'pillar' => $curPillar !== 'all' ? $curPillar : '', 'status' => $curStatus !== 'all' ? $curStatus : ''], static fn ($v) => $v !== '');
?>
<main class="main-content">
  <div class="topbar" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <h1>Journal Management (Articles &amp; Stories)</h1>
    <a href="<?= site_url('backend/journal/form') ?>" id="btn-add-article" class="btn" style="text-decoration:none;">+ Add Article</a>
  </div>

  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px 14px;border-radius:6px;margin-bottom:14px;border:1px solid #A5D6A7;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px 14px;border-radius:6px;margin-bottom:14px;border:1px solid #EF9A9A;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('backend/journal') ?>" class="j-toolbar" id="j-filter-form">
      <input type="search" id="j-search" name="q" value="<?= esc($q) ?>" placeholder="Search by article title or slug...">
      <select id="j-cat-filter" name="pillar">
        <option value="all" <?= $curPillar === 'all' ? 'selected' : '' ?>>All Categories</option>
        <?php foreach ($labels as $pKey => $pLabel): ?>
          <option value="<?= esc($pKey) ?>" <?= $curPillar === $pKey ? 'selected' : '' ?>><?= esc($pLabel) ?></option>
        <?php endforeach; ?>
      </select>
      <select id="j-status-filter" name="status">
        <option value="all" <?= $curStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
        <option value="published" <?= $curStatus === 'published' ? 'selected' : '' ?>>Published</option>
        <option value="draft" <?= $curStatus === 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="archived" <?= $curStatus === 'archived' ? 'selected' : '' ?>>Archived</option>
      </select>
      <button type="submit" class="j-btn-sm" style="padding:9px 14px;">Filter</button>
      <?php if ($baseQuery !== []): ?>
        <a href="<?= site_url('backend/journal') ?>" class="j-btn-sm" style="padding:9px 12px;">Reset</a>
      <?php endif; ?>
    </form>

    <div class="j-table-wrap">
      <table class="j-table">
        <thead>
          <tr>
            <th>Cover</th>
            <th>Title &amp; Slug</th>
            <th>Category</th>
            <th>Status</th>
            <th>Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="j-tbody">
          <?php if ($articles === []): ?>
            <tr><td colspan="6" style="text-align:center;color:#6b625b;padding:24px;">No journal articles match the current filter.</td></tr>
          <?php else: ?>
            <?php foreach ($articles as $art):
              $aid     = (int) $art['id'];
              $st      = (string) ($art['status'] ?? 'draft');
              $pl      = (string) ($art['pillar'] ?? 'art');
              $badgeCl = $st === 'published' ? 'j-badge-published' : ($st === 'archived' ? 'j-badge-archived' : 'j-badge-draft');
              $uid     = trim((string) ($art['cover_media_uid'] ?? ''));
              $altText = (string) ($art['cover_alt'] ?: $art['title_en']);
            ?>
              <tr data-article-id="<?= $aid ?>">
                <td>
                  <?php if ($uid !== ''): ?>
                    <img class="j-thumb" src="<?= site_url('media/' . rawurlencode($uid)) ?>" alt="<?= esc($altText) ?>">
                  <?php else: ?>
                    <div class="j-thumb-fallback" aria-hidden="true">JRN</div>
                  <?php endif; ?>
                </td>
                <td>
                  <div style="font-weight:600;">
                    <?= esc((string) $art['title_en']) ?>
                    <?php if (! empty($art['is_featured'])): ?>
                      <span class="j-badge" style="background:#FAF8F3;border:1px solid #cfc5b3;color:#4A2E22;">Featured</span>
                    <?php endif; ?>
                  </div>
                  <div style="font-size:12px;color:#6b625b;">
                    <code><?= esc((string) $art['slug']) ?></code>
                    <span style="margin-left:6px;opacity:.75;"><?= esc((string) $art['article_code']) ?></span>
                  </div>
                </td>
                <td><?= esc($labels[$pl] ?? ucfirst(str_replace('_', ' ', $pl))) ?></td>
                <td><span class="j-badge <?= $badgeCl ?>"><?= esc($st) ?></span></td>
                <td><?= (int) ($art['display_order'] ?? 1) ?></td>
                <td>
                  <div class="j-actions">
                    <a class="j-btn-sm" href="<?= site_url('backend/journal/form?id=' . $aid) ?>">Edit</a>
                    <a class="j-btn-sm" href="<?= site_url('backend/journal/form?id=' . $aid . '&preview=1') ?>">Preview</a>
                    <?php if ($st === 'published'): ?>
                      <a class="j-btn-sm" href="<?= site_url('journal-detail?article=' . rawurlencode((string) $art['slug'])) ?>" target="_blank" rel="noopener noreferrer">View Public ↗</a>
                    <?php endif; ?>
                    <?php if ($st !== 'archived'): ?>
                      <form method="post" action="<?= site_url('backend/journal/' . $aid . '/archive') ?>" style="display:inline;" onsubmit="return confirm('Archive &quot;<?= esc((string) $art['title_en'], 'js') ?>&quot;? It will be hidden from the public Journal while preserving its media references.');">
                        <?= csrf_field() ?>
                        <button type="submit" class="j-btn-sm js-archive-article" data-id="<?= $aid ?>" style="color:#8E2B26;">Archive</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="j-pagination" id="j-pagination">
      <?php if ($totalPgs > 1):
        $prevQuery = http_build_query($baseQuery + ['page' => max(1, $pageNum - 1)]);
        $nextQuery = http_build_query($baseQuery + ['page' => min($totalPgs, $pageNum + 1)]);
      ?>
        <?php if ($pageNum > 1): ?>
          <a class="j-btn-sm" id="j-prev" href="<?= site_url('backend/journal?' . $prevQuery) ?>">← Prev</a>
        <?php else: ?>
          <button type="button" class="j-btn-sm" id="j-prev" disabled>← Prev</button>
        <?php endif; ?>
        <span>Page <?= $pageNum ?> of <?= $totalPgs ?> (<?= $totalItems ?> articles)</span>
        <?php if ($pageNum < $totalPgs): ?>
          <a class="j-btn-sm" id="j-next" href="<?= site_url('backend/journal?' . $nextQuery) ?>">Next →</a>
        <?php else: ?>
          <button type="button" class="j-btn-sm" id="j-next" disabled>Next →</button>
        <?php endif; ?>
      <?php else: ?>
        <span><?= $totalItems ?> article(s)</span>
      <?php endif; ?>
    </div>
  </div>
</main>
<script>
(function () {
  var form = document.getElementById('j-filter-form');
  ['j-cat-filter', 'j-status-filter'].forEach(function (id) {
    var el = document.getElementById(id);
    if (el && form) {
      el.addEventListener('change', function () { form.submit(); });
    }
  });
})();
</script>
<?= $this->endSection() ?>
