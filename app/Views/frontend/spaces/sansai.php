<?= $this->extend('frontend/layouts/main') ?>
<?php
  $sp       = $dbSpace ?? [];
  $sections = $dbSections ?? [];
  $heroSec  = $sections['sansai_hero'] ?? null;
  $heroImg  = ! empty($sp['hero_media_uid'])
      ? site_url('media/' . rawurlencode((string) $sp['hero_media_uid']))
      : (($heroSec && ! empty($heroSec['hero_media_uid'])) ? site_url('media/' . rawurlencode((string) $heroSec['hero_media_uid'])) : '');
  $gallery  = $sp['media'] ?? $sp['gallery'] ?? [];
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?> — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="sansai" data-db-authoritative="1">
  <div class="hero" id="cms-sansai-hero-bg" style="<?= $heroImg !== '' ? "background-image:url('" . esc($heroImg, 'attr') . "');background-size:cover;background-position:center;" : 'background:linear-gradient(135deg,#2e2119,#4a2e22);' ?>min-height:56vh;display:flex;align-items:center;">
    <div class="wrap" style="padding:64px 24px;color:#fff;">
      <span class="pill" style="border-color:rgba(255,255,255,.5);color:#fff;">Space No. <?= esc((string) ($sp['space_no'] ?? '01')) ?><?= ! empty($sp['is_open']) ? ' · Open' : '' ?></span>
      <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(40px,6vw,68px);font-weight:400;line-height:1.06;margin:14px 0;"><?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?></h1>
      <?php if (! empty($sp['name_th'])): ?><div style="font-size:20px;color:#f5efe6;margin-bottom:12px;"><?= esc((string) $sp['name_th']) ?></div><?php endif; ?>
      <?php if (! empty($sp['short_desc_en'])): ?><p style="max-width:640px;font-size:16.5px;line-height:1.65;color:#f5efe6;"><?= esc((string) $sp['short_desc_en']) ?></p><?php endif; ?>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px;">
        <a href="<?= site_url('events') ?>" class="btn">Exhibitions</a>
        <a href="<?= site_url('shop') ?>" class="btn ghost" style="color:#fff;border-color:#fff;">Shop Works</a>
        <a href="<?= site_url('contact') ?>" class="btn ghost" style="color:#fff;border-color:#fff;">Visit / Contact</a>
      </div>
    </div>
  </div>

  <div class="wrap" style="padding:52px 24px;">
    <div class="g2" style="gap:40px;align-items:start;">
      <div>
        <div class="eyebrow">About the Space</div>
        <?php
          $aboutHeading = trim((string) ($heroSec['title_en'] ?? ''));
          if ($aboutHeading === '') {
              $aboutHeading = trim((string) ($sp['theme'] ?? ''));
          }
          if ($aboutHeading === '') {
              $aboutHeading = trim((string) ($sp['name_en'] ?? ''));
          }
          if ($aboutHeading === '') {
              $aboutHeading = 'Sansai Art Space';
          }
        ?>
        <h2><?= esc($aboutHeading) ?></h2>
        <?php if (! empty($sp['full_desc_en'])): ?><p style="font-size:16px;line-height:1.75;color:#3a332d;"><?= nl2br(esc((string) $sp['full_desc_en'])) ?></p><?php endif; ?>
        <?php if (! empty($sp['full_desc_th'])): ?><p style="font-size:15px;line-height:1.75;color:#4A2E22;"><?= nl2br(esc((string) $sp['full_desc_th'])) ?></p><?php endif; ?>
      </div>

      <div style="background:var(--white);border:1px solid #d9d0bf;padding:28px;">
        <div class="eyebrow">Visit Information</div>
        <table style="width:100%;font-size:14px;border-collapse:collapse;margin-top:10px;">
          <?php if (! empty($sp['address'])): ?>
            <tr><td style="padding:10px 0;border-bottom:1px solid #eee8dc;color:var(--stone);width:34%;">Address</td><td style="padding:10px 0;border-bottom:1px solid #eee8dc;"><?= esc((string) $sp['address']) ?></td></tr>
          <?php endif; ?>
          <?php if (! empty($sp['opening_hours'])): ?>
            <tr><td style="padding:10px 0;border-bottom:1px solid #eee8dc;color:var(--stone);">Opening Hours</td><td style="padding:10px 0;border-bottom:1px solid #eee8dc;"><?= nl2br(esc((string) $sp['opening_hours'])) ?></td></tr>
          <?php endif; ?>
          <?php if (! empty($sp['contact_phone'])): ?>
            <tr><td style="padding:10px 0;border-bottom:1px solid #eee8dc;color:var(--stone);">Telephone</td><td style="padding:10px 0;border-bottom:1px solid #eee8dc;"><a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', (string) $sp['contact_phone']), 'attr') ?>" style="color:var(--frame);"><?= esc((string) $sp['contact_phone']) ?></a></td></tr>
          <?php endif; ?>
          <?php if (! empty($sp['contact_email'])): ?>
            <tr><td style="padding:10px 0;border-bottom:1px solid #eee8dc;color:var(--stone);">Email</td><td style="padding:10px 0;border-bottom:1px solid #eee8dc;"><a href="mailto:<?= esc((string) $sp['contact_email'], 'attr') ?>" style="color:var(--teak);"><?= esc((string) $sp['contact_email']) ?></a></td></tr>
          <?php endif; ?>
          <?php if (! empty($sp['line_handle'])): ?>
            <tr><td style="padding:10px 0;color:var(--stone);">LINE Official</td><td style="padding:10px 0;color:#4E6B3A;font-weight:500;"><?= esc((string) $sp['line_handle']) ?></td></tr>
          <?php endif; ?>
        </table>
      </div>
    </div>

    <?php if ($gallery !== []): ?>
      <div style="border-top:1px solid #ddd5c6;padding-top:32px;margin-top:42px;">
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:400;margin:0 0 16px;">Gallery</h3>
        <div class="g3">
          <?php foreach ($gallery as $g): ?>
            <figure style="margin:0;background:var(--white);border:1px solid #d9d0bf;padding:10px;">
              <img src="<?= site_url('media/' . rawurlencode((string) $g['media_uid'])) ?>" alt="<?= esc((string) (($g['caption_en'] ?? '') ?: ($sp['name_en'] ?? 'Space'))) ?>" style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block;" loading="lazy">
              <?php if (! empty($g['caption_en'])): ?><figcaption style="font-size:12.5px;color:#6b625b;margin-top:6px;"><?= esc((string) $g['caption_en']) ?></figcaption><?php endif; ?>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
