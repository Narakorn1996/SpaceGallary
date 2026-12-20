<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Artists — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="artists-directory-page">
  <div class="wrap">
    <div class="eyebrow">THE COLLECTED SPACE</div>
    <h2>Artists</h2>
    <p class="lead">Discover the artists, their practices, and the stories behind their work.</p>

    <?php $artists = $dbArtists ?? []; ?>
    <?php if ($artists === []): ?>
      <div id="artists-empty-state" class="artist-empty-state">
        <p class="lead" style="font-size:17px;margin:0;">Artist profiles are currently being prepared.</p>
      </div>
    <?php else: ?>
      <div id="artists-directory-grid" class="artists-grid" aria-live="polite">
        <?php foreach ($artists as $artist): ?>
          <?php
            $parts = preg_split('/\s+/', trim((string) ($artist['name_en'] ?? 'A'))) ?: ['A'];
            $initials = strtoupper(implode('', array_map(static fn ($p) => substr($p, 0, 1), array_slice($parts, 0, 2)))) ?: 'A';
          ?>
          <article class="artist-card">
            <a href="<?= site_url('artists/' . rawurlencode((string) $artist['slug'])) ?>" class="artist-card-link">
              <div class="artist-card-portrait">
                <?php if (! empty($artist['portrait_media_uid'])): ?>
                  <img src="<?= site_url('media/' . rawurlencode((string) $artist['portrait_media_uid'])) ?>"
                       alt="<?= esc((string) ($artist['portrait_alt_en'] ?: $artist['name_en'])) ?>"
                       loading="lazy">
                <?php else: ?>
                  <div class="artist-card-placeholder">
                    <div class="artist-card-initials"><?= esc($initials) ?></div>
                    <div class="artist-card-placeholder-label">Artist Portrait</div>
                  </div>
                <?php endif; ?>
              </div>
              <div class="artist-card-body">
                <h3><?= esc((string) $artist['name_en']) ?></h3>
                <?php if (! empty($artist['name_th'])): ?>
                  <div class="artist-card-th"><?= esc((string) $artist['name_th']) ?></div>
                <?php endif; ?>
                <?php if (! empty($artist['specialty'])): ?>
                  <div class="artist-card-meta"><?= esc((string) $artist['specialty']) ?></div>
                <?php endif; ?>
                <?php if (! empty($artist['short_bio_en'])): ?>
                  <p class="artist-card-bio"><?= esc((string) $artist['short_bio_en']) ?></p>
                <?php endif; ?>
                <span class="artist-card-cta">View Profile →</span>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>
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
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote upon confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <?= $this->include('frontend/layouts/payment_methods') ?>
  <button class="btn" style="width:100%" onclick="window.location.href='<?= site_url('checkout') ?>'">Proceed to Checkout</button>
 </div></div>

<?= $this->include('frontend/layouts/footer') ?>

<div class="toast" id="toast"></div>

<script src="<?= base_url('assets/js/data.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<?= $this->endSection() ?>
