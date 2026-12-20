<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Shop — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<style>
  .shop-card { background:var(--white); border:1px solid #d9d0bf; padding:16px; display:flex; flex-direction:column; justify-content:space-between; }
  .shop-card-img { width:100%; aspect-ratio:4/5; background:var(--paper); overflow:hidden; display:flex; align-items:center; justify-content:center; margin-bottom:12px; cursor:pointer; }
  .shop-card-img img { width:100%; height:100%; object-fit:cover; display:block; }
  .shop-badge { display:inline-block; font-size:10.5px; text-transform:uppercase; letter-spacing:.08em; padding:3px 7px; border-radius:3px; border:1px solid #cfc5b3; color:#4A2E22; background:#FAF8F3; margin-bottom:6px; }
  .shop-badge-sold { background:#FDF2F2; color:#8E2B26; border-color:#F5C2C2; }
  .shop-badge-reserved { background:#FFF8E1; color:#9C4A24; border-color:#FFE082; }
  .shop-badge-avail { background:#E8F5E9; color:#2E7D32; border-color:#A5D6A7; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
  $artworks     = $dbArtworks ?? [];
  $artists      = array_values(array_filter($dbArtists ?? [], static fn ($a) => ! empty($a['show_in_shop'])));
  $activeArtist = trim((string) ($filterArtist ?? ''));
  $selectedObj  = null;
  foreach ($artists as $a) {
      if (($a['slug'] ?? '') === $activeArtist) {
          $selectedObj = $a;
          break;
      }
  }
?>
<section class="page on" id="shop" data-db-authoritative="1">
<div class="wrap">
 <div class="eyebrow">Shop · The Collected Space</div>
 <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:12px;">
  <h2 id="shop-heading" style="margin:0;"><?= $selectedObj ? 'Works by ' . esc((string) $selectedObj['name_en']) : 'Original Works' ?></h2>
  <?php if ($selectedObj): ?>
    <a id="shop-artist-about-link" href="<?= site_url('artists/' . rawurlencode((string) $selectedObj['slug'])) ?>" style="font-size:13px;color:var(--teak);text-decoration:underline;font-weight:500;">About <?= esc((string) $selectedObj['name_en']) ?> →</a>
  <?php endif; ?>
 </div>
 <p class="lead" style="font-size:16px">Original works on display at The Collected Space. Each work comes with a certificate of authenticity. Collect from the gallery or choose insured delivery.</p><br>

 <?php if ($artists !== []): ?>
   <div class="filters" id="shop-artist-selector" style="margin-bottom:16px;display:flex;gap:8px;flex-wrap:wrap;">
     <a href="<?= site_url('shop') ?>" class="btn <?= $activeArtist === '' ? '' : 'ghost' ?>" style="padding:7px 14px;font-size:11px;text-decoration:none;">All Artists</a>
     <?php foreach ($artists as $a): ?>
       <a href="<?= site_url('shop?artist=' . rawurlencode((string) $a['slug'])) ?>" class="btn <?= $activeArtist === ($a['slug'] ?? '') ? '' : 'ghost' ?>" style="padding:7px 14px;font-size:11px;text-decoration:none;"><?= esc((string) $a['name_en']) ?></a>
     <?php endforeach; ?>
   </div>
 <?php endif; ?>

 <div class="g3" id="sList" data-db-authoritative="1">
  <?php if ($artworks === []): ?>
    <div style="grid-column:1 / -1;background:var(--white);border:1px solid #d9d0bf;padding:32px;text-align:center;">
      <p class="note" style="margin:0;">No published artworks are currently available in this selection.</p>
    </div>
  <?php else: ?>
    <?php foreach ($artworks as $aw):
      $isTbc   = ! empty($aw['is_price_tbc']) || $aw['price_usd'] === null || $aw['price_usd'] === '';
      $priceLabel = $isTbc ? 'Price on request' : ('$' . number_format((float) $aw['price_usd'], 2) . ' USD');
      $stRaw   = strtolower((string) ($aw['status'] ?? 'available'));
      $stLabel = match ($stRaw) {
          'sold'        => 'Sold',
          'reserved'    => 'Reserved',
          'inquire'     => 'Enquire',
          'not_for_sale'=> 'Not for sale',
          default       => 'Available',
      };
      $stClass = match ($stRaw) {
          'sold'     => 'shop-badge-sold',
          'reserved' => 'shop-badge-reserved',
          default    => 'shop-badge-avail',
      };
      $imgSrc = ! empty($aw['main_media_uid']) ? site_url('media/' . rawurlencode((string) $aw['main_media_uid'])) : '';
    ?>
      <article class="shop-card"
        data-aw-id="<?= (int) $aw['id'] ?>"
        data-aw-code="<?= esc((string) ($aw['artwork_code'] ?? ''), 'attr') ?>"
        data-aw-title="<?= esc((string) $aw['title_en'], 'attr') ?>"
        data-aw-artist="<?= esc((string) ($aw['artist_name_en'] ?? ''), 'attr') ?>"
        data-aw-price="<?= esc($priceLabel, 'attr') ?>"
        data-aw-status="<?= esc($stLabel, 'attr') ?>"
        data-aw-medium="<?= esc((string) ($aw['medium_tech'] ?? ''), 'attr') ?>"
        data-aw-dimensions="<?= esc((string) ($aw['dimensions'] ?? ''), 'attr') ?>"
        data-aw-year="<?= esc((string) ($aw['year_label'] ?? ''), 'attr') ?>"
        data-aw-img="<?= esc($imgSrc, 'attr') ?>">
        <div>
          <div class="shop-card-img js-open-artwork">
            <?php if ($imgSrc !== ''): ?>
              <img src="<?= esc($imgSrc) ?>" alt="<?= esc((string) $aw['title_en']) ?>" loading="lazy">
            <?php else: ?>
              <span style="font-size:12px;color:#8C8A85;">Artwork Image</span>
            <?php endif; ?>
          </div>
          <span class="shop-badge <?= $stClass ?>"><?= esc($stLabel) ?></span>
          <?php if (! empty($aw['artist_name_en'])): ?>
            <div class="eyebrow" style="margin:2px 0;">
              <a href="<?= site_url('artists/' . rawurlencode((string) ($aw['artist_slug'] ?? ''))) ?>" style="color:inherit;text-decoration:none;"><?= esc((string) $aw['artist_name_en']) ?></a>
            </div>
          <?php endif; ?>
          <h3 style="margin:4px 0 6px;font-size:22px;font-weight:400;font-family:'Cormorant Garamond',serif;"><?= esc((string) $aw['title_en']) ?></h3>
          <?php if (! empty($aw['medium_tech']) || ! empty($aw['dimensions'])): ?>
            <div style="font-size:12.5px;color:#6b625b;margin-bottom:8px;"><?= esc(implode(' · ', array_filter([$aw['medium_tech'] ?? '', $aw['dimensions'] ?? '']))) ?></div>
          <?php endif; ?>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:10px;border-top:1px solid #eee8dc;padding-top:10px;">
          <strong style="font-size:14px;color:var(--teak);"><?= esc($priceLabel) ?></strong>
          <button type="button" class="btn ghost js-open-artwork" style="padding:6px 12px;font-size:11px;">Details</button>
        </div>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
 </div>
 <p class="note" id="shop-footer-note">Prices on request where marked; confirm availability with the gallery.</p>
</div>
</section>

<!-- product modal -->
<div class="modal" id="pm" role="dialog" aria-modal="true" aria-labelledby="pmT" onclick="if(event.target===this)this.classList.remove('on')"><div class="box">
 <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img id="pmC" style="max-width:100%;max-height:70vh;box-shadow:0 14px 30px rgba(40,25,15,.3);" alt="Artwork">
 </div>
 <div class="r"><span class="x" role="button" tabindex="0" aria-label="Close artwork details" onclick="document.getElementById('pm').classList.remove('on')">×</span>
  <div class="eyebrow" id="pmArtist">Artist</div><h2 id="pmT" style="font-size:34px;margin-bottom:8px"></h2><div class="price" id="pmP" style="font-size:20px;margin-bottom:12px;"></div>
  <table id="pmTb" style="width:100%;font-size:13.5px;margin-bottom:16px;"></table>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
    <a class="btn" id="pmEnquireBtn" href="<?= site_url('enquiry') ?>">Enquire</a>
  </div>
  <p class="note">Shown at Sansai Art Space. View in person by appointment.</p></div></div></div>

<!-- cart -->
<div class="drawer" id="cart"><span class="x" onclick="toggleCart(false)">×</span><h3>Your cart</h3>
 <div id="lines"></div>
 <p style="margin:16px 0 4px;display:flex;justify-content:space-between"><span>Total (USD)</span><b id="tot">$0.00</b></p>
 <p id="cart-usd-note" class="pay-currency-note">All prices in USD</p>
 <div id="co">
  <div class="eyebrow" style="margin-top:14px">Delivery</div>
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote upon confirmation</option><option value="quote">International shipping — Quote upon confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <?= $this->include('frontend/layouts/payment_methods') ?>
  <button class="btn" style="width:100%" onclick="window.location.href='<?= site_url('checkout') ?>'">Proceed to Checkout</button>
 </div></div>

<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>

<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<script>
(function () {
  var pm = document.getElementById('pm');
  document.querySelectorAll('.js-open-artwork').forEach(function (el) {
    el.addEventListener('click', function () {
      var card = el.closest('.shop-card');
      if (!card || !pm) return;
      document.getElementById('pmArtist').textContent = card.dataset.awArtist || 'Artist';
      document.getElementById('pmT').textContent = card.dataset.awTitle || '';
      document.getElementById('pmP').textContent = card.dataset.awPrice || '';
      var img = document.getElementById('pmC');
      if (card.dataset.awImg) { img.src = card.dataset.awImg; img.style.display = 'block'; } else { img.style.display = 'none'; }
      var rows = [
        ['Code', card.dataset.awCode],
        ['Status', card.dataset.awStatus],
        ['Year', card.dataset.awYear],
        ['Medium', card.dataset.awMedium],
        ['Dimensions', card.dataset.awDimensions]
      ].filter(function (r) { return Boolean(r[1]); });
      document.getElementById('pmTb').innerHTML = rows.map(function (r) {
        return '<tr><td style="color:#6b625b;padding:4px 0;">' + r[0] + '</td><td style="padding:4px 0;">' + String(r[1]).replace(/</g, '&lt;') + '</td></tr>';
      }).join('');
      document.getElementById('pmEnquireBtn').href = <?= json_encode(site_url('enquiry?id=')) ?> + encodeURIComponent(card.dataset.awCode || card.dataset.awId || '');
      pm.classList.add('on');
    });
  });
})();
</script>
<?= $this->endSection() ?>
