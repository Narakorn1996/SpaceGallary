<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= ! empty($dbExhibition['title_en']) ? esc((string) $dbExhibition['title_en']) . ' — ' : '' ?>Exhibition — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $ex = $dbExhibition ?? null; ?>
<section class="page on" id="exhibition-detail" data-db-authoritative="1">
  <div class="wrap" style="padding-top: 50px;">
    <div style="margin-bottom: 28px; font-size: 12px; letter-spacing: .1em; text-transform: uppercase;">
      <a href="<?= site_url('events') ?>" style="color: var(--stone); text-decoration: underline;">Events &amp; Exhibitions</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;"><?= esc((string) ($ex['title_en'] ?? 'Exhibition Detail')) ?></span>
    </div>

    <?php if (! $ex): ?>
      <div style="background:var(--white);border:1px solid #d9d0bf;padding:36px;max-width:680px;">
        <div class="eyebrow">Exhibition</div>
        <h2 style="margin-bottom:10px;">Select an exhibition</h2>
        <p class="lead" style="font-size:16px;">Browse our published exhibitions from the Events &amp; Exhibitions directory.</p>
        <a href="<?= site_url('events') ?>" class="btn" style="margin-top:12px;">View Exhibitions</a>
      </div>
    <?php else:
      $cover = ! empty($ex['cover_media_uid']) ? site_url('media/' . rawurlencode((string) $ex['cover_media_uid'])) : '';
      $artworks = $ex['artworks'] ?? [];
      $venueText = (string) ($ex['space_name_en'] ?: ($ex['venue'] ?? ''));
    ?>
      <div style="max-width: 960px; margin-bottom: 34px;">
        <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 12px; flex-wrap: wrap;">
          <?php if (! empty($ex['currently_exhibiting'])): ?>
            <span class="pill" style="border-color: var(--leaf); color: var(--leaf);">Currently Exhibiting</span>
          <?php endif; ?>
          <?php if ($venueText !== ''): ?>
            <span class="pill" style="color: var(--stone);"><?= esc($venueText) ?></span>
          <?php endif; ?>
        </div>

        <h1 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(36px, 5vw, 60px); font-weight: 400; line-height: 1.08; margin-bottom: 12px;"><?= esc((string) $ex['title_en']) ?></h1>
        <?php if (! empty($ex['title_th'])): ?>
          <div style="font-size:18px;color:#6b625b;margin-bottom:18px;"><?= esc((string) $ex['title_th']) ?></div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; padding: 20px 0; border-top: 1px solid #ddd5c6; border-bottom: 1px solid #ddd5c6; font-size: 14px;">
          <div>
            <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Exhibition Period</span>
            <strong style="font-size: 15px; color: var(--teak);"><?= esc((string) ($ex['date_range_label'] ?: trim(($ex['start_date'] ?? '') . ' – ' . ($ex['end_date'] ?? ''), ' –') ?: 'By announcement')) ?></strong>
          </div>
          <?php if (! empty($ex['lead_artist_name'])): ?>
            <div>
              <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Lead Artist</span>
              <strong style="font-size: 15px;">
                <?php if (! empty($ex['lead_artist_slug'])): ?>
                  <a href="<?= site_url('artists/' . rawurlencode((string) $ex['lead_artist_slug'])) ?>" style="color:inherit;text-decoration:underline;"><?= esc((string) $ex['lead_artist_name']) ?></a>
                <?php else: ?>
                  <?= esc((string) $ex['lead_artist_name']) ?>
                <?php endif; ?>
              </strong>
            </div>
          <?php endif; ?>
          <?php if ($venueText !== ''): ?>
            <div>
              <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Venue</span>
              <span><?= esc($venueText) ?></span>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <?php if ($cover !== ''): ?>
        <div style="margin-bottom: 30px;">
          <img src="<?= esc($cover) ?>" alt="<?= esc((string) $ex['title_en']) ?>" style="width:100%;max-height:520px;object-fit:cover;display:block;border-radius:2px;border:1px solid #d9d0bf;">
        </div>
      <?php endif; ?>

      <?php if (! empty($ex['description_en']) || ! empty($ex['description_th'])): ?>
        <div style="max-width:820px;line-height:1.75;font-size:16px;color:#3a332d;margin-bottom:40px;">
          <?php if (! empty($ex['description_en'])): ?><p><?= nl2br(esc((string) $ex['description_en'])) ?></p><?php endif; ?>
          <?php if (! empty($ex['description_th'])): ?><p style="color:#4A2E22;"><?= nl2br(esc((string) $ex['description_th'])) ?></p><?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($artworks !== []): ?>
        <div style="border-top:1px solid #ddd5c6;padding-top:32px;margin-top:20px;">
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:30px;font-weight:400;margin:0 0 16px;">Selected Artworks</h3>
          <div class="g3">
            <?php foreach ($artworks as $aw):
              $awImg = ! empty($aw['main_media_uid']) ? site_url('media/' . rawurlencode((string) $aw['main_media_uid'])) : '';
              $awPrice = (! empty($aw['is_price_tbc']) || $aw['price_usd'] === null || $aw['price_usd'] === '')
                  ? 'Price on request'
                  : ('$' . number_format((float) $aw['price_usd'], 2) . ' USD');
            ?>
              <article style="background:var(--white);border:1px solid #d9d0bf;padding:14px;">
                <?php if ($awImg !== ''): ?>
                  <img src="<?= esc($awImg) ?>" alt="<?= esc((string) $aw['title_en']) ?>" style="width:100%;aspect-ratio:4/5;object-fit:cover;display:block;margin-bottom:10px;" loading="lazy">
                <?php endif; ?>
                <div style="font-size:11px;color:#6b625b;"><code><?= esc((string) ($aw['artwork_code'] ?? '')) ?></code></div>
                <h4 style="margin:4px 0 6px;font-size:18px;font-weight:400;font-family:'Cormorant Garamond',serif;"><?= esc((string) $aw['title_en']) ?></h4>
                <div style="font-size:13px;color:var(--teak);"><?= esc($awPrice) ?></div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
