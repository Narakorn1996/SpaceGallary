<?php
  $cfg       = is_array($siteSettings ?? null) ? $siteSettings : [];
  $payCfg    = is_array($cfg['payment'] ?? null) ? $cfg['payment'] : [];
  $methods   = is_array($payCfg['methods'] ?? null) ? $payCfg['methods'] : [];
  $btDetails = is_array($payCfg['bankTransferDetails'] ?? null) ? $payCfg['bankTransferDetails'] : [];
  $currency  = esc((string) ($cfg['currency'] ?? 'USD'));
  $intOn     = ! empty($cfg['integrationEnabled']);

  $labels = [
      'card'         => 'Credit / Debit Card',
      'paypal'       => 'PayPal',
      'stripe'       => 'Stripe',
      'bankTransfer' => 'Bank Transfer',
  ];
  $enabled = [];
  foreach ($labels as $mKey => $mLabel) {
      if (! empty($methods[$mKey])) {
          $enabled[$mKey] = $mLabel;
      }
  }
  $radioName = isset($paymentRadioName) ? (string) $paymentRadioName : 'pm';
?>
<div class="pay-cards" data-db-payment-authoritative="1" role="radiogroup" aria-label="Payment method">
  <?php if ($enabled === []): ?>
    <div class="pay-notice pay-empty-notice" data-pay-empty="1" role="status">
      <div style="font-weight:500;margin-bottom:4px;">Online payment methods are currently unavailable</div>
      <div>Please contact the gallery or submit an enquiry to arrange your acquisition.</div>
      <div style="margin-top:8px;"><a href="<?= site_url('enquiry') ?>" style="color:var(--teak);text-decoration:underline;font-weight:500;">Contact Gallery / Enquire →</a></div>
    </div>
  <?php else: ?>
    <?php if (! $intOn): ?>
      <div class="pay-notice" style="font-size:12px;color:#6b625b;margin-bottom:8px;">
        Currency: <strong><?= $currency ?></strong> · Payment gateway integration pending (manual confirmation via gallery).
      </div>
    <?php endif; ?>
    <?php $first = true; foreach ($enabled as $mKey => $mLabel): ?>
      <label class="pay-card" style="display:flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid #d9d0bf;border-radius:4px;margin-bottom:6px;background:var(--white);cursor:pointer;">
        <input type="radio" name="<?= esc($radioName, 'attr') ?>" value="<?= esc($mKey, 'attr') ?>" <?= $first ? 'checked' : '' ?> style="width:auto;">
        <span><?= esc($mLabel) ?></span>
      </label>
      <?php $first = false; endforeach; ?>
    <?php if (! empty($enabled['bankTransfer']) && (! empty($btDetails['bankName']) || ! empty($btDetails['accountNumber']))): ?>
      <div class="pay-bank-details" style="font-size:12px;color:#4a433e;background:#FAF8F3;border:1px solid #ddd5c6;padding:10px;border-radius:4px;margin-top:6px;">
        <?php if (! empty($btDetails['bankName'])): ?><div><strong>Bank:</strong> <?= esc((string) $btDetails['bankName']) ?></div><?php endif; ?>
        <?php if (! empty($btDetails['accountHolder'])): ?><div><strong>Account Holder:</strong> <?= esc((string) $btDetails['accountHolder']) ?></div><?php endif; ?>
        <?php if (! empty($btDetails['accountNumber'])): ?><div><strong>Account Number:</strong> <?= esc((string) $btDetails['accountNumber']) ?></div><?php endif; ?>
        <?php if (! empty($btDetails['branch'])): ?><div><strong>Branch:</strong> <?= esc((string) $btDetails['branch']) ?></div><?php endif; ?>
        <?php if (! empty($btDetails['swift'])): ?><div><strong>SWIFT:</strong> <?= esc((string) $btDetails['swift']) ?></div><?php endif; ?>
        <?php if (! empty($btDetails['instructions'])): ?><div style="margin-top:4px;"><?= nl2br(esc((string) $btDetails['instructions'])) ?></div><?php endif; ?>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div>
