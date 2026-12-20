<?= $this->extend('frontend/layouts/main') ?>
<?php
  $artworks    = is_array($dbArtworks ?? null) ? $dbArtworks : [];
  $preselectId = trim((string) ($preselectId ?? ''));
  $oldIds      = old('artwork_ids');
  $selectedIds = is_array($oldIds) ? array_map('intval', $oldIds) : [];

  if ($selectedIds === [] && $preselectId !== '') {
      foreach ($artworks as $aw) {
          if ((string) $aw['id'] === $preselectId || strcasecmp((string) ($aw['artwork_code'] ?? ''), $preselectId) === 0) {
              $selectedIds[] = (int) $aw['id'];
              break;
          }
      }
  }

  $payCfg         = is_array($siteSettings['payment'] ?? null) ? $siteSettings['payment'] : [];
  $payMethods     = is_array($payCfg['methods'] ?? null) ? $payCfg['methods'] : [];
  $enabledMethods = array_filter($payMethods, static fn ($v) => ! empty($v));
  $orderSuccess   = session()->getFlashdata('checkout_order');
  $paymentRadioName = 'payment_method';
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Checkout &amp; Order Placement — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="checkout" data-db-authoritative="1">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('shop') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Continue Shopping</a>
    </div>

    <?php if (is_array($orderSuccess)): ?>
      <div style="background: var(--white); padding: 40px; border: 1px solid #d9d0bf; max-width: 720px; margin: 0 auto;" role="status">
        <span class="pill" style="border-color: var(--leaf); color: var(--leaf); margin-bottom: 16px;">Purchase Request Recorded</span>
        <h2 style="font-size: 32px; margin-bottom: 10px;">Thank you for your purchase request.</h2>
        <p style="font-size: 15px; color: #5a524c; margin-bottom: 14px;"><?= esc((string) session()->getFlashdata('checkout_success')) ?></p>
        <p style="font-size: 12px; color: #8E2B26; background: #FFF8E1; border: 1px solid #FFE082; padding: 8px 12px; border-radius: 4px; margin-bottom: 20px;">
          Pending Purchase Request — Not an invoice, receipt, or proof of payment. No online payment has been charged.
        </p>
        <div style="background: var(--paper); padding: 20px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
          <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Order Reference</div>
          <div style="font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 600; color: var(--teak);"><?= esc((string) ($orderSuccess['order_code'] ?? '')) ?></div>
          <div style="margin-top: 12px; font-size: 14px; line-height: 1.8;">
            <strong>Status:</strong> <?= esc((string) ($orderSuccess['order_status'] ?? 'Pending')) ?> ·
            <strong>Payment Status:</strong> <?= esc((string) ($orderSuccess['payment_status'] ?? 'Unpaid')) ?><br>
            <strong>Preferred Method:</strong> <?= esc((string) ($orderSuccess['payment_method'] ?? '')) ?><br>
            <strong>Total (USD):</strong> $<?= number_format(((int) ($orderSuccess['total_cents'] ?? 0)) / 100, 2) ?> USD
          </div>
          <?php if (($orderSuccess['payment_method'] ?? '') === 'bankTransfer'): ?>
            <div style="margin-top:10px;font-size:12.5px;color:var(--teak);">
              Bank transfer instructions will be confirmed by the gallery prior to transferring funds.
            </div>
          <?php endif; ?>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <a href="<?= site_url('shop') ?>" class="btn ghost">Return to Gallery Shop</a>
          <button type="button" class="btn" onclick="window.print()">Print Purchase Request</button>
        </div>
      </div>
    <?php else: ?>
      <?php if (session()->getFlashdata('checkout_error')): ?>
        <div style="background:#FDF2F2;border:1px solid #F5C2C2;color:#8E2B26;padding:12px 16px;border-radius:4px;margin-bottom:24px;" role="alert">
          <?= esc((string) session()->getFlashdata('checkout_error')) ?>
        </div>
      <?php endif; ?>

      <form id="order-form" method="post" action="<?= site_url('checkout/submit') ?>">
        <?= csrf_field() ?>

        <div class="g2" id="checkout-grid" style="align-items: flex-start; gap: 50px;">

          <!-- Left: Artwork Selection & Order Summary -->
          <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
            <div class="eyebrow">Order Summary</div>
            <h2 style="font-size: 34px; margin-bottom: 10px;">Select works &amp; review</h2>
            <p class="note" style="margin-bottom: 20px;">Available published artworks with confirmed USD pricing are loaded directly from the gallery catalogue. Prices are verified server-side on submission.</p>

            <div id="checkout-items" style="margin-bottom: 24px;">
              <?php if ($artworks === []): ?>
                <div style="padding:20px;background:var(--paper);border:1px solid #ddd5c6;font-size:14px;color:var(--stone);">
                  No artworks are currently published for checkout. Please <a href="<?= site_url('enquiry') ?>" style="color:var(--teak);text-decoration:underline;">submit an enquiry</a>.
                </div>
              <?php else: ?>
                <?php foreach ($artworks as $aw):
                  $awId      = (int) $aw['id'];
                  $isTbc     = (int) ($aw['is_price_tbc'] ?? 0) === 1 || $aw['price_usd'] === null || $aw['price_usd'] === '';
                  $stRaw     = strtolower((string) ($aw['status'] ?? 'available'));
                  $isAvail   = $stRaw === 'available';
                  $eligible  = $isAvail && ! $isTbc;
                  $priceVal  = $eligible ? (float) $aw['price_usd'] : 0;
                  $priceText = $isTbc ? 'Price on request' : ('$' . number_format((float) $aw['price_usd'], 2) . ' USD');
                  $imgSrc    = ! empty($aw['main_media_uid']) ? site_url('media/' . rawurlencode((string) $aw['main_media_uid'])) : '';
                  $checked   = $eligible && in_array($awId, $selectedIds, true);
                ?>
                  <label style="display: grid; grid-template-columns: 22px 72px 1fr auto; gap: 14px; align-items: center; padding: 12px 0; border-bottom: 1px solid #ddd5c6; opacity: <?= $eligible ? '1' : '0.6' ?>; cursor: <?= $eligible ? 'pointer' : 'not-allowed' ?>;">
                    <input type="checkbox" class="co-item-cb" name="artwork_ids[]" value="<?= $awId ?>" data-price="<?= esc(number_format($priceVal, 2, '.', ''), 'attr') ?>" <?= $checked ? 'checked' : '' ?> <?= $eligible ? '' : 'disabled' ?> style="width:auto;">
                    <?php if ($imgSrc !== ''): ?>
                      <img src="<?= esc($imgSrc, 'attr') ?>" alt="<?= esc((string) $aw['title_en'], 'attr') ?>" style="width: 72px; height: 72px; object-fit: contain; background: #fff; border: 1px solid #cfc5b3; padding: 4px;">
                    <?php else: ?>
                      <div style="width:72px;height:72px;background:var(--paper);border:1px solid #cfc5b3;display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--stone);">No image</div>
                    <?php endif; ?>
                    <div>
                      <div style="font-size: 16px; font-weight: 500; margin-bottom: 2px;"><?= esc((string) $aw['title_en']) ?></div>
                      <?php if (! empty($aw['dimensions'])): ?>
                        <div style="font-size: 12px; color: var(--stone);"><?= esc((string) $aw['dimensions']) ?></div>
                      <?php endif; ?>
                      <div style="font-size: 11px; color: var(--teak); margin-top: 2px;">Artist: <?= esc((string) ($aw['artist_name_en'] ?? 'The Space Artist')) ?></div>
                      <?php if (! $isAvail): ?>
                        <div style="font-size:11px;color:#8E2B26;margin-top:2px;"><?= esc(ucfirst($stRaw)) ?> — unavailable for checkout</div>
                      <?php elseif ($isTbc): ?>
                        <div style="font-size:11px;color:#9C4A24;margin-top:2px;">Price TBC — <a href="<?= site_url('enquiry?id=' . $awId) ?>" style="color:var(--teak);text-decoration:underline;">Enquire →</a></div>
                      <?php endif; ?>
                    </div>
                    <div style="text-align: right; font-weight: 500; font-size: 14px;"><?= esc($priceText) ?></div>
                  </label>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>

            <!-- Delivery Option -->
            <div style="border-top: 1px solid #ddd5c6; padding-top: 20px; margin-bottom: 20px;">
              <label for="checkout-delivery" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 8px; font-weight: 500;">Delivery &amp; Handover</label>
              <select class="f" id="checkout-delivery" name="delivery_mode">
                <option value="collect" <?= old('delivery_mode', 'collect') === 'collect' ? 'selected' : '' ?>>Collect at Sansai Art Space (Chiang Mai) — $0.00</option>
                <option value="quote" <?= old('delivery_mode') === 'quote' ? 'selected' : '' ?>>Insured Fine Art Delivery / International Crating — Quote on confirmation</option>
              </select>
            </div>

            <!-- Price Breakdown -->
            <div style="background: var(--paper); padding: 20px; border: 1px solid #ddd5c6; margin-bottom: 24px;">
              <div class="pay-currency-note" style="margin-bottom: 10px;">All prices in USD</div>
              <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
                <tr>
                  <td style="padding: 6px 0; color: var(--stone);">Artworks Subtotal</td>
                  <td style="padding: 6px 0; text-align: right; font-weight: 500;" id="co-subtotal">$0.00</td>
                </tr>
                <tr>
                  <td style="padding: 6px 0; color: var(--stone);">Transit &amp; Insurance</td>
                  <td style="padding: 6px 0; text-align: right; font-weight: 500;" id="co-shipping">$0.00 (Complimentary)</td>
                </tr>
                <tr>
                  <td style="padding: 6px 0; color: var(--stone);">Certificate of Authenticity (COA)</td>
                  <td style="padding: 6px 0; text-align: right; color: var(--leaf);">Complimentary</td>
                </tr>
                <tr style="border-top: 1px solid #ddd5c6;">
                  <td style="padding: 14px 0 0; font-size: 16px; font-weight: 600;">Total (USD)</td>
                  <td style="padding: 14px 0 0; text-align: right; font-size: 20px; font-weight: 600; color: var(--teak);" id="co-total">$0.00</td>
                </tr>
              </table>
            </div>

            <div style="font-size: 12px; color: var(--stone); line-height: 1.6;">
              <strong>Fine Art Handling Guarantee:</strong> All pieces are packed in custom museum-grade wooden crating with foam lining. Full transit insurance is provided upon quote confirmation.
            </div>
          </div>

          <!-- Right: Collector Info & Payment Form -->
          <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="checkout-form-container">
            <div class="eyebrow">Collector Details &amp; Payment</div>
            <h2 style="font-size: 32px; margin-bottom: 8px;">Complete purchase request</h2>
            <p class="note" style="margin-bottom: 24px;">Submitting creates a <strong>Pending / Unpaid</strong> purchase request. Live payment gateway integration is currently disabled (fail-closed).</p>

            <h3 style="font-size: 16px; text-transform: uppercase; letter-spacing: .1em; margin-bottom: 12px; color: var(--teak);">1. Collector Information</h3>

            <div style="margin-bottom: 14px;">
              <label for="order-name" style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Full Name (for Certificate of Authenticity) *</label>
              <input type="text" class="f" id="order-name" name="buyer_name" placeholder="First and last name" required value="<?= esc((string) old('buyer_name')) ?>">
            </div>

            <div class="form-grid-2" style="margin-bottom: 14px;">
              <div>
                <label for="order-email" style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Email Address *</label>
                <input type="email" class="f" id="order-email" name="buyer_email" placeholder="name@example.com" required value="<?= esc((string) old('buyer_email')) ?>">
              </div>
              <div>
                <label for="order-phone" style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Phone Number *</label>
                <input type="tel" class="f" id="order-phone" name="buyer_phone" placeholder="08x-xxx-xxxx" required value="<?= esc((string) old('buyer_phone')) ?>">
              </div>
            </div>

            <div id="shipping-address-block" style="margin-bottom: 24px;">
              <label for="order-address" style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Delivery / Invoicing Address</label>
              <input type="text" class="f" id="order-address" name="address" placeholder="Street address, building, unit" value="<?= esc((string) old('address')) ?>">
              <div class="form-grid-2" style="margin-bottom: 0;">
                <input type="text" class="f" id="order-city" name="city" placeholder="City / Province" value="<?= esc((string) old('city')) ?>">
                <input type="text" class="f" id="order-postcode" name="postcode" placeholder="Postal Code" value="<?= esc((string) old('postcode')) ?>">
              </div>
            </div>

            <h3 style="font-size: 16px; text-transform: uppercase; letter-spacing: .1em; margin-bottom: 4px; color: var(--teak);">2. Preferred Payment Method</h3>
            <p class="pay-currency-note" style="margin-bottom: 10px;">All prices in USD · Hosted gateway integration pending</p>

            <?= $this->include('frontend/layouts/payment_methods') ?>

            <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
              <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="consent" value="1" required style="margin-top: 3px;">
                <span>I agree to the <a href="<?= site_url('terms-of-sale') ?>" style="color:var(--teak);text-decoration:underline;">Terms of Sale</a> and <a href="<?= site_url('privacy-pdpa') ?>" style="color:var(--teak);text-decoration:underline;">Privacy Policy (PDPA)</a>.</span>
              </label>
            </div>

            <button type="submit" class="btn" id="place-order-btn" style="width: 100%; padding: 15px; font-size: 14px;" <?= $enabledMethods === [] ? 'disabled' : '' ?>>
              <?= $enabledMethods === [] ? 'Payment Unavailable — Contact Gallery' : 'SUBMIT PURCHASE REQUEST' ?>
            </button>
          </div>

        </div>
      </form>
    <?php endif; ?>
  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>

<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<script>
(function () {
  function fmtUsd(v) {
    return '$' + Number(v || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }
  function updateTotals() {
    var total = 0;
    document.querySelectorAll('.co-item-cb:checked').forEach(function (cb) {
      total += parseFloat(cb.dataset.price || '0') || 0;
    });
    var del = document.getElementById('checkout-delivery');
    var isQuote = del && del.value === 'quote';
    var subEl = document.getElementById('co-subtotal');
    var shipEl = document.getElementById('co-shipping');
    var totEl = document.getElementById('co-total');
    if (subEl) subEl.textContent = fmtUsd(total);
    if (shipEl) shipEl.textContent = isQuote ? 'Quote on confirmation' : '$0.00 (Complimentary)';
    if (totEl) totEl.textContent = isQuote ? (fmtUsd(total) + ' + Shipping (Quote)') : fmtUsd(total);
  }
  document.querySelectorAll('.co-item-cb').forEach(function (cb) {
    cb.addEventListener('change', updateTotals);
  });
  var delSel = document.getElementById('checkout-delivery');
  if (delSel) delSel.addEventListener('change', updateTotals);
  updateTotals();
})();
</script>
<?= $this->endSection() ?>
