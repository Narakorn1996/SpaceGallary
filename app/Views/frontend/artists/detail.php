<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= ! empty($dbArtist['name_en']) ? esc((string) $dbArtist['name_en']) . ' — ' : '' ?>Artist Profile — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<style>
.artist-hero { display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start; margin-bottom: 42px; }
.artist-hero.no-portrait { grid-template-columns: 1fr; max-width: 820px; }
.artist-portrait-frame { background: var(--white); border: 1px solid #d9d0bf; padding: 12px; }
.artist-portrait-frame img { width: 100%; height: auto; max-height: 420px; object-fit: contain; display: block; }
.artist-section { border-top: 1px solid #ddd5c6; padding-top: 32px; margin-top: 36px; }
.artist-section h3 { font-family: 'Cormorant Garamond', serif; font-size: 30px; font-weight: 400; margin: 0 0 16px; }
.artist-prose p { font-size: 16px; line-height: 1.75; color: #3a332d; margin: 0 0 14px; }
.gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.gallery-card { background: var(--white); border: 1px solid #d9d0bf; padding: 12px; }
.gallery-card img { width: 100%; height: 240px; object-fit: contain; display: block; background: var(--paper); }
.career-item { padding: 12px 0; border-bottom: 1px solid #e6dfd2; font-size: 15px; line-height: 1.6; }
.career-item:last-child { border-bottom: none; }
@media (max-width: 900px) {
  .artist-hero { grid-template-columns: 1fr; gap: 24px; }
  .gallery-grid { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
  .gallery-grid { grid-template-columns: 1fr; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="artist-profile-page">
  <div class="wrap">
    <div style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= site_url('artists') ?>" class="btn ghost" style="padding:8px 18px;font-size:11px;">← Back to Artists</a>
        <a href="<?= site_url('shop') ?>" class="btn ghost" style="padding:8px 18px;font-size:11px;">← Back to Shop</a>
      </div>
      <?php if (! empty($dbArtist) && ! empty($dbArtist['show_in_shop'])): ?>
        <a id="artist-view-works-top" href="<?= site_url('shop') ?>?artist=<?= rawurlencode((string) $dbArtist['slug']) ?>" class="btn" style="padding:8px 18px;font-size:11px;">View All Works by This Artist →</a>
      <?php endif; ?>
    </div>

    <?php if (empty($dbArtist)): ?>
      <div id="artist-unavailable-box" style="background:var(--white);border:1px solid #d9d0bf;padding:36px;max-width:680px;">
        <div class="eyebrow">Artist Profile</div>
        <h2 style="margin-bottom:10px;">Artist profile unavailable</h2>
        <p class="lead" style="font-size:16px;">The requested artist profile is not currently published or cannot be found.</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
          <a href="<?= site_url('artists') ?>" class="btn">Back to Artists</a>
          <a href="<?= site_url('shop') ?>" class="btn ghost">Browse Published Works</a>
        </div>
      </div>
    <?php else: ?>
      <?php $hasPortrait = ! empty($dbArtist['portrait_media_uid']); ?>
      <div id="artist-profile-content">
        <div class="artist-hero <?= $hasPortrait ? '' : 'no-portrait' ?>">
          <?php if ($hasPortrait): ?>
            <div class="artist-portrait-frame">
              <img src="<?= site_url('media/' . rawurlencode((string) $dbArtist['portrait_media_uid'])) ?>"
                   alt="<?= esc((string) ($dbArtist['portrait_alt_en'] ?: $dbArtist['name_en'])) ?>">
              <?php if (! empty($dbArtist['portrait_credit'])): ?>
                <div style="font-size:12px;color:#6b625b;margin-top:8px;"><?= esc((string) $dbArtist['portrait_credit']) ?></div>
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <div>
            <div class="eyebrow">Artist Profile</div>
            <h2 style="margin-bottom:6px;"><?= esc((string) $dbArtist['name_en']) ?></h2>
            <?php if (! empty($dbArtist['name_th'])): ?>
              <div style="font-size:18px;color:#6b625b;margin-bottom:12px;"><?= esc((string) $dbArtist['name_th']) ?></div>
            <?php endif; ?>
            <?php
              $metaParts = array_filter([
                  $dbArtist['specialty'] ?? '',
                  $dbArtist['based_in'] ?? '',
                  $dbArtist['nationality'] ?? '',
              ]);
            ?>
            <?php if ($metaParts !== []): ?>
              <p style="font-size:14px;color:#6b625b;margin:0 0 16px;"><?= esc(implode(' · ', $metaParts)) ?></p>
            <?php endif; ?>
            <?php if (! empty($dbArtist['short_bio_en'])): ?>
              <p class="lead" style="font-size:18px;margin-bottom:14px;"><?= esc((string) $dbArtist['short_bio_en']) ?></p>
            <?php endif; ?>
            <?php if (! empty($dbArtist['short_bio_th'])): ?>
              <p style="font-size:15px;color:#4A2E22;line-height:1.7;"><?= esc((string) $dbArtist['short_bio_th']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <?php if (! empty($dbArtist['bio_en']) || ! empty($dbArtist['bio_th'])): ?>
          <div class="artist-section artist-prose">
            <h3>Biography</h3>
            <?php if (! empty($dbArtist['bio_en'])): ?><p><?= nl2br(esc((string) $dbArtist['bio_en'])) ?></p><?php endif; ?>
            <?php if (! empty($dbArtist['bio_th'])): ?><p><?= nl2br(esc((string) $dbArtist['bio_th'])) ?></p><?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['statement_en']) || ! empty($dbArtist['statement_th'])): ?>
          <div class="artist-section artist-prose">
            <h3>Artist Statement</h3>
            <?php if (! empty($dbArtist['statement_en'])): ?><p><?= nl2br(esc((string) $dbArtist['statement_en'])) ?></p><?php endif; ?>
            <?php if (! empty($dbArtist['statement_th'])): ?><p><?= nl2br(esc((string) $dbArtist['statement_th'])) ?></p><?php endif; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['artworks'])): ?>
          <div class="artist-section" id="artist-selected-works" data-db-authoritative="1">
            <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
              <h3 style="margin:0;">Selected Works</h3>
              <?php if (! empty($dbArtist['show_in_shop'])): ?>
                <a href="<?= site_url('shop?artist=' . rawurlencode((string) $dbArtist['slug'])) ?>" style="font-size:13px;color:var(--teak);text-decoration:underline;">View All in Shop →</a>
              <?php endif; ?>
            </div>
            <div class="gallery-grid">
              <?php foreach ($dbArtist['artworks'] as $aw):
                $awImg = ! empty($aw['main_media_uid']) ? site_url('media/' . rawurlencode((string) $aw['main_media_uid'])) : '';
                $isTbc = ! empty($aw['is_price_tbc']) || $aw['price_usd'] === null || $aw['price_usd'] === '';
                $awPrice = $isTbc ? 'Price on request' : ('$' . number_format((float) $aw['price_usd'], 2) . ' USD');
                $awStatus = ucfirst(strtolower((string) ($aw['status'] ?? 'available')));
                $meta = implode(' · ', array_filter([$aw['medium_tech'] ?? '', $aw['year_label'] ?? '']));
              ?>
                <article class="gallery-card" style="display:flex;flex-direction:column;justify-content:space-between;">
                  <div>
                    <?php if ($awImg !== ''): ?>
                      <img src="<?= esc($awImg) ?>" alt="<?= esc((string) $aw['title_en']) ?>" loading="lazy" style="margin-bottom:10px;">
                    <?php endif; ?>
                    <div style="font-size:10.5px;text-transform:uppercase;letter-spacing:.08em;color:#4A2E22;margin-bottom:4px;"><?= esc($awStatus) ?></div>
                    <h4 style="margin:0 0 4px;font-family:'Cormorant Garamond',serif;font-size:21px;font-weight:400;"><?= esc((string) $aw['title_en']) ?></h4>
                    <?php if ($meta !== ''): ?><div style="font-size:12.5px;color:#6b625b;margin-bottom:6px;"><?= esc($meta) ?></div><?php endif; ?>
                  </div>
                  <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;border-top:1px solid #e6dfd2;padding-top:8px;margin-top:8px;">
                    <strong style="font-size:13px;color:var(--teak);"><?= esc($awPrice) ?></strong>
                    <a href="<?= site_url('enquiry?id=' . rawurlencode((string) $aw['artwork_code'])) ?>" class="btn ghost" style="padding:5px 10px;font-size:11px;text-decoration:none;">Enquire</a>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['gallery'])): ?>
          <div class="artist-section">
            <h3>Studio &amp; Process Gallery</h3>
            <div class="gallery-grid">
              <?php foreach ($dbArtist['gallery'] as $img): ?>
                <div class="gallery-card">
                  <img src="<?= site_url('media/' . rawurlencode((string) $img['media_uid'])) ?>"
                       alt="<?= esc((string) ($img['alt_text'] ?: $dbArtist['name_en'])) ?>" loading="lazy">
                  <?php if (! empty($img['caption_en'])): ?>
                    <div style="font-size:13px;color:#4A2E22;margin-top:8px;"><?= esc((string) $img['caption_en']) ?></div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['education'])): ?>
          <div class="artist-section">
            <h3>Education</h3>
            <?php foreach ($dbArtist['education'] as $edu): ?>
              <div class="career-item">
                <strong><?= esc((string) ($edu['year_period'] ?? '')) ?></strong>
                <?= esc((string) ($edu['degree'] ?? '')) ?>
                <?php if (! empty($edu['institution'])): ?> — <?= esc((string) $edu['institution']) ?><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['current_exhibitions'])): ?>
          <div class="artist-section">
            <h3>Current Exhibitions</h3>
            <?php foreach ($dbArtist['current_exhibitions'] as $cex): ?>
              <div class="career-item">
                <span class="pill" style="border-color:var(--leaf);color:var(--leaf);margin-right:8px;">Currently Exhibiting</span>
                <strong><a href="<?= site_url('exhibition-detail?id=' . (int) $cex['id']) ?>" style="color:inherit;text-decoration:underline;"><?= esc((string) $cex['title_en']) ?></a></strong>
                <?php if (! empty($cex['venue'])): ?> · <?= esc((string) $cex['venue']) ?><?php endif; ?>
                <?php if (! empty($cex['date_range_label'])): ?> <span style="color:#6b625b;">(<?= esc((string) $cex['date_range_label']) ?>)</span><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['awards'])): ?>
          <div class="artist-section">
            <h3>Awards &amp; Recognition</h3>
            <?php foreach ($dbArtist['awards'] as $aw): ?>
              <div class="career-item">
                <strong><?= esc((string) ($aw['year_label'] ?? '')) ?></strong>
                <?= esc((string) ($aw['name'] ?? '')) ?>
                <?php if (! empty($aw['organization'])): ?> — <?= esc((string) $aw['organization']) ?><?php endif; ?>
                <?php if (! empty($aw['description'])): ?><div style="font-size:13.5px;color:#5a524c;margin-top:4px;"><?= esc((string) $aw['description']) ?></div><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['exhibitions'])): ?>
          <div class="artist-section">
            <h3>Selected Exhibitions</h3>
            <?php foreach ($dbArtist['exhibitions'] as $ex): ?>
              <div class="career-item">
                <strong><?= esc((string) ($ex['year_label'] ?? '')) ?></strong>
                <?= esc((string) ($ex['title'] ?? '')) ?>
                <?php if (! empty($ex['venue'])): ?> · <?= esc((string) $ex['venue']) ?><?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['videos'])): ?>
          <div class="artist-section">
            <h3>Videos</h3>
            <?php foreach ($dbArtist['videos'] as $vid): ?>
              <div class="career-item">
                <strong><?= esc((string) ($vid['title_en'] ?: ucfirst((string) $vid['provider']) . ' Video')) ?></strong>
                <span style="margin-left:8px;font-size:12px;color:#6b625b;">(<?= esc(strtoupper((string) $vid['provider'])) ?>)</span>
                <div style="margin-top:6px;">
                  <a href="<?= esc((string) $vid['source_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn ghost" style="padding:6px 14px;font-size:11px;">Watch Video ↗</a>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($dbArtist['social_links'])): ?>
          <div class="artist-section">
            <h3>Links</h3>
            <div style="display:flex;gap:12px;flex-wrap:wrap;">
              <?php foreach ($dbArtist['social_links'] as $soc): ?>
                <a href="<?= esc((string) $soc['url']) ?>" target="_blank" rel="noopener noreferrer" class="btn ghost" style="padding:8px 16px;font-size:12px;">
                  <?= esc(ucfirst((string) $soc['platform'])) ?> ↗
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- product modal -->
<div class="modal" id="pm" role="dialog" aria-modal="true" aria-labelledby="pmT" onclick="if(event.target===this && typeof closeArtModal==='function')closeArtModal()"><div class="box">
 <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img id="pmC" style="max-width:100%;max-height:70vh;box-shadow:0 14px 30px rgba(40,25,15,.3);cursor:zoom-in;" onclick="openFullscreenArt()" title="Click to view full screen">
 </div>
 <div class="r"><span class="x" role="button" tabindex="0" aria-label="Close artwork details" onclick="if(typeof closeArtModal==='function')closeArtModal()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();if(typeof closeArtModal==='function')closeArtModal();}">×</span>
  <div class="eyebrow" id="pmArtist">Artist</div><h2 id="pmT" style="font-size:38px;margin-bottom:8px"></h2><div class="price" id="pmP" style="font-size:20px"></div>
  <table id="pmTb"></table>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
    <button class="btn" id="pmB">Add to cart</button>
    <button class="btn ghost" id="pmEnquireBtn" onclick="if(window.currentOpenArtId){window.location.href='<?= site_url('enquiry') ?>?id='+window.currentOpenArtId;}else{window.location.href='<?= site_url('enquiry') ?>';}">Enquire</button>
  </div>
 </div></div></div>

<!-- cart -->
<div class="drawer" id="cart"><span class="x" onclick="toggleCart(false)">×</span><h3>Your cart</h3>
 <div id="lines"></div>
 <p style="margin:16px 0 4px;display:flex;justify-content:space-between"><span>Total (USD)</span><b id="tot">$0.00</b></p>
 <p id="cart-usd-note" class="pay-currency-note">All prices in USD</p>
 <div id="co">
  <div class="eyebrow" style="margin-top:14px">Delivery</div>
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote upon confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <?= $this->include('frontend/layouts/payment_methods') ?>
  <button class="btn" style="width:100%" onclick="window.location.href='<?= site_url('checkout') ?>'">Proceed to Checkout</button>
 </div></div>

<?= $this->include('frontend/layouts/footer') ?>

<div class="toast" id="toast"></div>

<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
