<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Journal — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
  $articles    = $dbArticles ?? [];
  $labels      = $pillarLabels ?? ['art' => 'Art', 'wine' => 'Wine', 'policy' => 'Public Policy', 'way_of_life' => 'Way of Life', 'health' => 'Health'];
  $wineOn      = ! empty($siteSettings['wineEnabled']);
  $curPillar   = (string) ($activePillar ?? '');
?>
<section class="page on" id="journal" data-db-authoritative="1">
<div class="wrap">
 <div class="eyebrow">Journal</div>
 <h2>Art and way of life</h2>
 <div class="filters" id="jF" style="margin:16px 0 24px;display:flex;gap:8px;flex-wrap:wrap;">
   <a href="<?= site_url('journal') ?>" class="btn <?= $curPillar === '' ? '' : 'ghost' ?>" style="padding:7px 14px;font-size:11px;text-decoration:none;">All</a>
   <?php foreach ($labels as $pKey => $pLabel): if ($pKey === 'wine' && ! $wineOn) continue; ?>
     <a href="<?= site_url('journal?cat=' . rawurlencode($pKey)) ?>" class="btn <?= $curPillar === $pKey ? '' : 'ghost' ?>" style="padding:7px 14px;font-size:11px;text-decoration:none;"><?= esc($pLabel) ?></a>
   <?php endforeach; ?>
 </div>
 <div class="g3" id="jList" data-db-authoritative="1">
  <?php if ($articles === []): ?>
    <div style="grid-column:1 / -1;background:var(--white);border:1px solid #d9d0bf;padding:32px;text-align:center;">
      <p class="note" style="margin:0;">No published journal articles found.</p>
    </div>
  <?php else: ?>
    <?php foreach ($articles as $art):
      $cover = ! empty($art['cover_media_uid']) ? site_url('media/' . rawurlencode((string) $art['cover_media_uid'])) : '';
      $pKey  = (string) ($art['pillar'] ?? 'art');
    ?>
      <article style="background:var(--white);border:1px solid #d9d0bf;padding:18px;display:flex;flex-direction:column;">
        <?php if ($cover !== ''): ?>
          <a href="<?= site_url('journal/' . rawurlencode((string) $art['slug'])) ?>" style="display:block;margin-bottom:12px;">
            <img src="<?= esc($cover) ?>" alt="<?= esc((string) ($art['cover_alt'] ?: $art['title_en'])) ?>" style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block;" loading="lazy">
          </a>
        <?php endif; ?>
        <div class="eyebrow" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
          <span><?= esc($labels[$pKey] ?? ucfirst(str_replace('_', ' ', $pKey))) ?></span>
          <?php if (! empty($art['is_featured'])): ?><span class="pill" style="padding:2px 6px;font-size:10px;">Featured</span><?php endif; ?>
        </div>
        <h3 style="margin:6px 0 8px;font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:400;">
          <a href="<?= site_url('journal/' . rawurlencode((string) $art['slug'])) ?>" style="text-decoration:none;color:inherit;"><?= esc((string) $art['title_en']) ?></a>
        </h3>
        <?php if (! empty($art['author_name']) || ! empty($art['published_at'])): ?>
          <div style="font-size:12px;color:#6b625b;margin-bottom:8px;">
            <?= esc(implode(' · ', array_filter([$art['author_name'] ?? '', ! empty($art['published_at']) ? substr((string) $art['published_at'], 0, 10) : '']))) ?>
          </div>
        <?php endif; ?>
        <?php if (! empty($art['excerpt_en'])): ?>
          <p style="font-size:14px;line-height:1.6;color:#3a332d;margin:0;"><?= esc((string) $art['excerpt_en']) ?></p>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
 </div>
</div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
