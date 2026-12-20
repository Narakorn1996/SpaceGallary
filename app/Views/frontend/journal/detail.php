<?= $this->extend('frontend/layouts/main') ?>
<?php
  $art      = $dbArticle ?? null;
  $labels   = $pillarLabels ?? ['art' => 'Art', 'wine' => 'Wine', 'policy' => 'Public Policy', 'way_of_life' => 'Way of Life', 'health' => 'Health'];
  $seoTitle = $art ? (string) ($art['seo_title'] ?: ($art['og_title'] ?: $art['title_en'])) : 'Journal Story';
  $ogTitle  = $art ? (string) ($art['og_title'] ?: $seoTitle) : 'Journal Story — The Collected Space';
  $metaDesc = $art ? (string) ($art['meta_description'] ?: ($art['excerpt_en'] ?? 'Editorial stories from The Collected Space.')) : 'Editorial stories from The Collected Space — Art and Way of Life.';
  $ogDesc   = $art ? (string) ($art['og_description'] ?: $metaDesc) : $metaDesc;
  $canonUrl = $art ? site_url('journal/' . rawurlencode((string) $art['slug'])) : site_url('journal');
  $coverUrl = ($art && ! empty($art['cover_media_uid'])) ? site_url('media/' . rawurlencode((string) $art['cover_media_uid'])) : '';
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($seoTitle) ?> — The Collected Space</title>
<meta name="description" content="<?= esc($metaDesc, 'attr') ?>">
<meta property="og:type" content="article">
<meta property="og:title" content="<?= esc($ogTitle, 'attr') ?>">
<meta property="og:description" content="<?= esc($ogDesc, 'attr') ?>">
<meta property="og:url" content="<?= esc($canonUrl, 'attr') ?>">
<?php if ($coverUrl !== ''): ?><meta property="og:image" content="<?= esc($coverUrl, 'attr') ?>"><?php endif; ?>
<link rel="canonical" href="<?= esc($canonUrl, 'attr') ?>">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="journal-detail-page" data-db-authoritative="1">
  <div class="wrap journal-detail-wrap" id="journal-detail-root" style="max-width:860px;">
    <div style="margin-bottom:20px;"><a href="<?= site_url('journal') ?>" style="color:var(--teak);text-decoration:underline;font-size:13px;">← Back to Journal</a></div>

    <?php if (! $art): ?>
      <div id="article-unavailable" style="padding:36px 24px;background:var(--white);border:1px solid #d9d0bf;border-radius:4px;">
        <div class="eyebrow">Journal Notice</div>
        <h2 style="margin-bottom:10px;">Article unavailable</h2>
        <p style="font-size:15px;color:#5a524c;margin-bottom:20px;">The requested article is not published or could not be found.</p>
        <a href="<?= site_url('journal') ?>" class="btn ghost">Browse Journal</a>
      </div>
    <?php else:
      $pKey = (string) ($art['pillar'] ?? 'art');
      $images = $art['images'] ?? [];
      $videoEmbed = null;
      if (! empty($art['video_url'])) {
          try {
              $videoEmbed = \App\Services\JournalService::parseVideoUrl((string) $art['video_url']);
          } catch (\Throwable $e) {
              $videoEmbed = null;
          }
      }
    ?>
      <div class="eyebrow"><?= esc($labels[$pKey] ?? ucfirst(str_replace('_', ' ', $pKey))) ?></div>
      <h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(34px,5vw,52px);font-weight:400;line-height:1.12;margin:6px 0 8px;"><?= esc((string) $art['title_en']) ?></h1>
      <?php if (! empty($art['title_th'])): ?>
        <div style="font-size:18px;color:#6b625b;margin-bottom:12px;"><?= esc((string) $art['title_th']) ?></div>
      <?php endif; ?>
      <?php if (! empty($art['author_name']) || ! empty($art['published_at'])): ?>
        <div style="font-size:13px;color:#6b625b;margin-bottom:20px;">
          <?= esc(implode(' · ', array_filter([$art['author_name'] ?? '', ! empty($art['published_at']) ? substr((string) $art['published_at'], 0, 10) : '']))) ?>
        </div>
      <?php endif; ?>

      <?php if ($coverUrl !== ''): ?>
        <figure style="margin:0 0 24px;">
          <img src="<?= esc($coverUrl) ?>" alt="<?= esc((string) ($art['cover_alt'] ?: $art['title_en'])) ?>" style="width:100%;max-height:520px;object-fit:cover;display:block;border:1px solid #d9d0bf;">
          <?php if (! empty($art['image_credit'])): ?>
            <figcaption style="font-size:12px;color:#6b625b;margin-top:6px;">Credit: <?= esc((string) $art['image_credit']) ?></figcaption>
          <?php endif; ?>
        </figure>
      <?php endif; ?>

      <?php if (! empty($art['excerpt_en'])): ?>
        <p class="lead" style="font-size:18px;font-style:italic;border-left:3px solid var(--teak);padding-left:14px;margin-bottom:20px;"><?= esc((string) $art['excerpt_en']) ?></p>
      <?php endif; ?>
      <?php if (! empty($art['excerpt_th'])): ?>
        <p style="font-size:15px;color:#4A2E22;margin-bottom:20px;"><?= esc((string) $art['excerpt_th']) ?></p>
      <?php endif; ?>

      <?php if (! empty($art['content_en'])): ?>
        <div class="journal-body" style="font-size:16px;line-height:1.78;color:#3a332d;margin-bottom:24px;"><?= nl2br(esc((string) $art['content_en'])) ?></div>
      <?php endif; ?>
      <?php if (! empty($art['content_th'])): ?>
        <div class="journal-body" style="font-size:15.5px;line-height:1.78;color:#4A2E22;margin-bottom:24px;"><?= nl2br(esc((string) $art['content_th'])) ?></div>
      <?php endif; ?>

      <?php if ($images !== []): ?>
        <div style="border-top:1px solid #ddd5c6;padding-top:24px;margin-top:24px;">
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:400;margin:0 0 14px;">Gallery</h3>
          <div class="g2" style="gap:16px;">
            <?php foreach ($images as $img): if (empty($img['is_published'])) continue; ?>
              <figure style="margin:0;">
                <img src="<?= site_url('media/' . rawurlencode((string) $img['media_uid'])) ?>" alt="<?= esc((string) ($img['caption_en'] ?: $art['title_en'])) ?>" style="width:100%;aspect-ratio:4/3;object-fit:cover;display:block;border:1px solid #d9d0bf;" loading="lazy">
                <?php if (! empty($img['caption_en'])): ?>
                  <figcaption style="font-size:12.5px;color:#6b625b;margin-top:6px;"><?= esc((string) $img['caption_en']) ?></figcaption>
                <?php endif; ?>
              </figure>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if (! empty($art['video_url'])): ?>
        <div style="border-top:1px solid #ddd5c6;padding-top:24px;margin-top:24px;">
          <h3 style="font-family:'Cormorant Garamond',serif;font-size:26px;font-weight:400;margin:0 0 8px;"><?= esc((string) ($art['video_title'] ?: 'Featured Video')) ?></h3>
          <?php if (! empty($art['video_desc'])): ?><p style="font-size:14px;color:#6b625b;margin:0 0 12px;"><?= esc((string) $art['video_desc']) ?></p><?php endif; ?>
          <?php if ($videoEmbed && ! empty($videoEmbed['embed_url'])): ?>
            <div style="position:relative;aspect-ratio:16/9;background:#000;border:1px solid #d9d0bf;">
              <iframe src="<?= esc((string) $videoEmbed['embed_url'], 'attr') ?>" style="width:100%;height:100%;border:0;" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe>
            </div>
          <?php else: ?>
            <a href="<?= esc((string) $art['video_url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn ghost">Watch Video ↗</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>

<!-- cart -->
<div class="drawer" id="cart"><span class="x" onclick="toggleCart(false)">×</span><h3>Your cart</h3>
 <div id="lines"></div>
 <p style="margin:16px 0 4px;display:flex;justify-content:space-between"><span>Total (USD)</span><b id="tot">$0.00</b></p>
 <p id="cart-usd-note" class="pay-currency-note">All prices in USD</p>
 <div id="co">
  <div class="eyebrow" style="margin-top:14px">Delivery</div>
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote on confirmation</option><option value="quote">International shipping — Quote on confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <?= $this->include('frontend/layouts/payment_methods') ?>
  <button class="btn" style="width:100%" onclick="window.location.href='<?= site_url('checkout') ?>'">Proceed to Checkout</button>
 </div></div>

<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
