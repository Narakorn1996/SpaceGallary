<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Events &amp; Exhibitions — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<style>
  .exh-card { background:var(--white); border:1px solid #d9d0bf; padding:20px; display:grid; grid-template-columns:220px 1fr; gap:20px; margin-bottom:18px; align-items:center; }
  .exh-card img { width:100%; aspect-ratio:16/10; object-fit:cover; display:block; border:1px solid #e6dfd2; }
  .exh-card-empty { width:100%; aspect-ratio:16/10; background:var(--paper); border:1px solid #e6dfd2; display:flex; align-items:center; justify-content:center; font-size:12px; color:#8C8A85; }
  @media (max-width:720px) { .exh-card { grid-template-columns:1fr; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $exhibitions = $dbExhibitions ?? []; ?>
<section class="page on" id="events" data-db-authoritative="1">
<div class="wrap">
 <div class="eyebrow">Programme</div>
 <h2>Exhibitions &amp; Events across the Spaces</h2>
 <div id="eList" data-db-authoritative="1" style="margin-top:24px;">
  <?php if ($exhibitions === []): ?>
    <div style="background:var(--white);border:1px solid #d9d0bf;padding:32px;text-align:center;">
      <p class="note" style="margin:0;">No published exhibitions or events are currently scheduled.</p>
    </div>
  <?php else: ?>
    <?php foreach ($exhibitions as $ex):
      $cover = ! empty($ex['cover_media_uid']) ? site_url('media/' . rawurlencode((string) $ex['cover_media_uid'])) : '';
    ?>
      <article class="exh-card">
        <div>
          <?php if ($cover !== ''): ?>
            <img src="<?= esc($cover) ?>" alt="<?= esc((string) $ex['title_en']) ?>" loading="lazy">
          <?php else: ?>
            <div class="exh-card-empty">Exhibition View</div>
          <?php endif; ?>
        </div>
        <div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
            <?php if (! empty($ex['currently_exhibiting'])): ?>
              <span class="pill" style="border-color:var(--leaf);color:var(--leaf);">Currently Exhibiting</span>
            <?php endif; ?>
            <?php if (! empty($ex['date_range_label'])): ?>
              <span class="pill"><?= esc((string) $ex['date_range_label']) ?></span>
            <?php endif; ?>
          </div>
          <h3 style="margin:0 0 6px;font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:400;">
            <a href="<?= site_url('exhibition-detail?id=' . (int) $ex['id']) ?>" style="color:inherit;text-decoration:none;"><?= esc((string) $ex['title_en']) ?></a>
          </h3>
          <?php if (! empty($ex['lead_artist_name']) || ! empty($ex['venue'])): ?>
            <div style="font-size:13.5px;color:#6b625b;margin-bottom:10px;"><?= esc(implode(' · ', array_filter([$ex['lead_artist_name'] ?? '', $ex['venue'] ?? '']))) ?></div>
          <?php endif; ?>
          <?php if (! empty($ex['description_en'])): ?>
            <p style="font-size:14.5px;line-height:1.6;color:#3a332d;margin:0 0 12px;"><?= esc(mb_strimwidth(strip_tags((string) $ex['description_en']), 0, 220, '…')) ?></p>
          <?php endif; ?>
          <a href="<?= site_url('exhibition-detail?id=' . (int) $ex['id']) ?>" class="btn ghost" style="padding:7px 14px;font-size:11px;text-decoration:none;">View Exhibition →</a>
        </div>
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
