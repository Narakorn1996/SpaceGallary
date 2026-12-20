<?= $this->extend('backend/layouts/main') ?>
<?php
$cfg      = $dbConfig ?? [];
$s        = $cfg['settings'] ?? [];
$social   = is_array($s['socialMedia'] ?? null) ? $s['socialMedia'] : [];
$fb       = is_array($social['facebook'] ?? null) ? $social['facebook'] : [];
$ig       = is_array($social['instagram'] ?? null) ? $social['instagram'] : [];
$pay      = is_array($s['payment'] ?? null) ? $s['payment'] : [];
$methods  = is_array($pay['methods'] ?? null) ? $pay['methods'] : [];
$bt       = is_array($pay['bankTransferDetails'] ?? null) ? $pay['bankTransferDetails'] : [];
$verToken = (string) ($cfg['version_token'] ?? '');
$canWrite = in_array('super_admin', (array) (session('admin_roles') ?? []), true)
    || in_array('settings.write', (array) (session('admin_permissions') ?? []), true);
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Settings — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .ws-card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:22px; margin-bottom:22px; }
    .ws-card h4 { margin:0 0 12px; font-size:16px; color:#4A2E22; border-bottom:1px solid #EAE4D9; padding-bottom:8px; }
    .ws-grid { display:grid; grid-template-columns:1.3fr 1fr; gap:20px; align-items:start; }
    @media (max-width: 1000px) { .ws-grid { grid-template-columns:1fr; } }
    .ws-field { margin-bottom:14px; }
    .ws-field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
    .ws-field input[type="text"], .ws-field input[type="url"], .ws-field input[type="number"], .ws-field textarea {
      width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit;
    }
    .ws-toggle { display:flex; align-items:flex-start; gap:10px; padding:10px 12px; border:1px solid #EAE4D9; border-radius:6px; margin-bottom:10px; background:#FAF8F3; }
    .ws-toggle--locked { opacity:0.75; }
    .ws-badge-lock { display:inline-block; background:#FDECEA; color:#8E2B26; font-size:10px; font-weight:700; padding:2px 6px; border-radius:3px; margin-left:6px; text-transform:uppercase; }
    .ws-status-box { background:#FAF8F3; border:1px solid #DDD5C6; border-radius:6px; padding:16px; }
    .ws-status-row { display:flex; justify-content:space-between; padding:7px 0; border-bottom:1px dashed #DDD5C6; font-size:13px; }
    .ws-status-row:last-child { border-bottom:none; }
    .ws-preview { background:#FAF8F3; border:1px dashed #BFB49F; border-radius:6px; padding:16px; }
    .ws-preview-title { font-size:11px; text-transform:uppercase; letter-spacing:.08em; color:#8C8A85; margin:0 0 10px; font-weight:700; }
    .ws-btn-row { display:flex; gap:10px; flex-wrap:wrap; margin-top:14px; }
    .ws-btn-secondary { background:#fff; color:#4A2E22; border:1px solid #cfc5b3; padding:9px 16px; border-radius:4px; cursor:pointer; font:inherit; font-size:13px; }
    .ws-pill { display:inline-block; padding:4px 10px; border-radius:4px; font-size:12px; font-weight:600; background:#fff; border:1px solid #DDD5C6; margin:4px 6px 0 0; }
    .ws-pill--off { opacity:0.5; text-decoration:line-through; }
    .ws-bt-panel { border:1px solid #EAE4D9; border-radius:6px; padding:14px; margin-top:12px; background:#FCFBF8; }
    .ws-err { color:#8E2B26; font-size:12px; margin-top:4px; display:none; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

  <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:8px;">
    <div>
      <h3 style="margin:0;border:none;padding:0;">Website Settings — Wine Mode Configuration</h3>
      <span style="font-size:12px;color:#8C8A85;">Canonical Key: <code>site_config_v1</code> · Config Version: <?= (int) ($cfg['config_version'] ?? 1) ?> · Currency: USD</span>
    </div>
  </div>

  <?php if (session()->getFlashdata('success')): ?>
    <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
  <?php endif; ?>

  <!-- CARD 1: Wine Mode & Compliance Controls + Current Website Status -->
  <div class="ws-card">
    <div class="ws-grid">
      <form method="post" action="<?= site_url('backend/settings/save') ?>" id="form-wine">
        <?= csrf_field() ?>
        <input type="hidden" name="expected_version_token" value="<?= esc($verToken, 'attr') ?>">
        <input type="hidden" name="settings_section" id="wine-section-action" value="wine">
        <h4>Wine Mode &amp; Compliance Controls</h4>

        <div class="ws-toggle ws-toggle--locked">
          <input type="checkbox" id="cfg-wine-enabled" name="cfg-wine-enabled" value="1" disabled>
          <label for="cfg-wine-enabled" style="margin:0;font-weight:500;">
            Enable Wine Mode <span class="ws-badge-lock">Fail-Closed Locked</span>
            <div style="font-size:12px;color:#6b625b;">Server-side compliance policy forces Wine Mode OFF in P0 staging/production.</div>
          </label>
        </div>

        <div class="ws-toggle ws-toggle--locked">
          <input type="checkbox" id="cfg-wine-events" name="cfg-wine-events" value="1" disabled>
          <label for="cfg-wine-events" style="margin:0;font-weight:500;">
            Enable Wine Events <span class="ws-badge-lock">Fail-Closed Locked</span>
            <div style="font-size:12px;color:#6b625b;">Disabled until legal/commercial authorization and Wine Mode activation.</div>
          </label>
        </div>

        <div class="ws-toggle ws-toggle--locked">
          <input type="checkbox" id="cfg-age-gate" name="cfg-age-gate" value="1" checked disabled>
          <label for="cfg-age-gate" style="margin:0;font-weight:500;">
            Age Gate (20+ Standby) <span class="ws-badge-lock">Always Required</span>
            <div style="font-size:12px;color:#6b625b;">Age Gate enforcement cannot be turned off.</div>
          </label>
        </div>

        <div class="ws-field" style="max-width:220px;">
          <label for="cfg-min-age">Minimum Legal Age</label>
          <input type="number" id="cfg-min-age" name="wineMinimumAge" min="20" max="99" value="<?= esc((string) ($s['wineMinimumAge'] ?? 20), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>>
        </div>

        <div class="ws-toggle ws-toggle--locked">
          <input type="checkbox" id="cfg-online-sales" name="cfg-online-sales" value="1" disabled>
          <label for="cfg-online-sales" style="margin:0;font-weight:500;">
            Online Wine Sales <span class="ws-badge-lock">Locked OFF</span>
            <div style="font-size:12px;color:#6b625b;">Online wine sales remain disabled pending legal and commercial approval.</div>
          </label>
        </div>

        <?php if ($canWrite): ?>
        <div class="ws-btn-row">
          <button type="submit" class="btn" onclick="document.getElementById('wine-section-action').value='wine';">Save Settings</button>
          <button type="button" class="ws-btn-secondary" id="btn-reset-wine">Reset to Defaults</button>
        </div>
        <?php endif; ?>
      </form>

      <div class="ws-status-box">
        <h4 style="margin-top:0;">Current Website Status</h4>
        <div class="ws-status-row"><span>Currency</span><strong>USD (Enforced)</strong></div>
        <div class="ws-status-row"><span>Wine Mode</span><strong style="color:#8E2B26;">OFF (Fail-Closed)</strong></div>
        <div class="ws-status-row"><span>Wine Events</span><strong style="color:#8E2B26;">OFF (Fail-Closed)</strong></div>
        <div class="ws-status-row"><span>Age Gate</span><strong>Active Standby (<?= esc((string) ($s['wineMinimumAge'] ?? 20)) ?>+)</strong></div>
        <div class="ws-status-row"><span>Online Wine Sales</span><strong style="color:#8E2B26;">Locked OFF</strong></div>
        <div class="ws-status-row"><span>Live Payment Gateway</span><strong style="color:#8E2B26;">OFF (P1 Deferred)</strong></div>
        <div class="ws-status-row"><span>Bank Transfer</span><strong style="color:#8E2B26;">OFF (Fail-Closed)</strong></div>
        <div class="ws-status-row"><span>Config Version</span><strong>v<?= (int) ($cfg['config_version'] ?? 1) ?></strong></div>
      </div>
    </div>
  </div>

  <!-- CARD 2: Social Media Settings (Newsletter Popup) + Live Display Preview -->
  <div class="ws-card">
    <div class="ws-grid">
      <form method="post" action="<?= site_url('backend/settings/save') ?>" id="form-social">
        <?= csrf_field() ?>
        <input type="hidden" name="expected_version_token" value="<?= esc($verToken, 'attr') ?>">
        <input type="hidden" name="settings_section" value="social">
        <input type="hidden" name="social_submitted" value="1">
        <h4>Social Media Settings (Newsletter Popup)</h4>

        <div class="ws-toggle">
          <input type="checkbox" id="cfg-fb-enabled" name="cfg-fb-enabled" value="1"<?= ! empty($fb['enabled']) ? ' checked' : '' ?><?= $canWrite ? '' : ' disabled' ?>>
          <label for="cfg-fb-enabled" style="margin:0;font-weight:600;">Show Facebook in Newsletter Popup</label>
        </div>
        <div class="ws-field">
          <label for="cfg-fb-url">Facebook Page URL (HTTPS only)</label>
          <input type="url" id="cfg-fb-url" name="cfg-fb-url" placeholder="https://www.facebook.com/..." value="<?= esc((string) ($fb['url'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>>
          <div class="ws-err" id="err-fb-url">Please enter a valid https:// URL for Facebook.</div>
        </div>

        <div class="ws-toggle">
          <input type="checkbox" id="cfg-ig-enabled" name="cfg-ig-enabled" value="1"<?= ! empty($ig['enabled']) ? ' checked' : '' ?><?= $canWrite ? '' : ' disabled' ?>>
          <label for="cfg-ig-enabled" style="margin:0;font-weight:600;">Show Instagram in Newsletter Popup</label>
        </div>
        <div class="ws-field">
          <label for="cfg-ig-url">Instagram Profile URL (HTTPS only)</label>
          <input type="url" id="cfg-ig-url" name="cfg-ig-url" placeholder="https://www.instagram.com/..." value="<?= esc((string) ($ig['url'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>>
          <div class="ws-err" id="err-ig-url">Please enter a valid https:// URL for Instagram.</div>
        </div>

        <div class="ws-toggle">
          <input type="checkbox" id="cfg-social-show" name="cfg-social-show" value="1"<?= ! isset($social['showInNewsletter']) || ! empty($social['showInNewsletter']) ? ' checked' : '' ?><?= $canWrite ? '' : ' disabled' ?>>
          <label for="cfg-social-show" style="margin:0;font-weight:600;">Display Social Media Links Row in Newsletter Popup</label>
        </div>

        <?php if ($canWrite): ?>
        <div class="ws-btn-row">
          <button type="submit" class="btn">Save Social Media Settings</button>
        </div>
        <?php endif; ?>
      </form>

      <div class="ws-preview">
        <div class="ws-preview-title">Live Display Preview (Newsletter Popup)</div>
        <div style="background:#fff;border:1px solid #DDD5C6;border-radius:6px;padding:18px;text-align:center;">
          <div style="font-family:'Cormorant Garamond',serif;font-size:20px;color:#4A2E22;margin-bottom:4px;">The Collected Space</div>
          <div style="font-size:12px;color:#8C8A85;margin-bottom:12px;">Receive exhibition openings &amp; collector notes.</div>
          <div id="preview-social-row" style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;min-height:28px;"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- CARD 3: Payment Method Settings + Live Display Preview -->
  <div class="ws-card">
    <div class="ws-grid">
      <form method="post" action="<?= site_url('backend/settings/save') ?>" id="form-payment">
        <?= csrf_field() ?>
        <input type="hidden" name="expected_version_token" value="<?= esc($verToken, 'attr') ?>">
        <input type="hidden" name="settings_section" id="payment-section-action" value="payment">
        <input type="hidden" name="payment_submitted" value="1">
        <h4>Payment Method Settings</h4>
        <p style="font-size:12px;color:#8E2B26;margin:0 0 12px;">
          Live payment gateway integration remains <strong>OFF (fail-closed)</strong>. Toggles below configure display preferences for future P1 activation.
        </p>

        <div class="ws-toggle">
          <input type="checkbox" id="cfg-pm-card" name="cfg-pm-card" value="1"<?= ! empty($methods['card']) ? ' checked' : '' ?><?= $canWrite ? '' : ' disabled' ?>>
          <label for="cfg-pm-card" style="margin:0;font-weight:600;">Credit / Debit Card</label>
        </div>
        <div class="ws-toggle">
          <input type="checkbox" id="cfg-pm-paypal" name="cfg-pm-paypal" value="1"<?= ! empty($methods['paypal']) ? ' checked' : '' ?><?= $canWrite ? '' : ' disabled' ?>>
          <label for="cfg-pm-paypal" style="margin:0;font-weight:600;">PayPal</label>
        </div>
        <div class="ws-toggle">
          <input type="checkbox" id="cfg-pm-stripe" name="cfg-pm-stripe" value="1"<?= ! empty($methods['stripe']) ? ' checked' : '' ?><?= $canWrite ? '' : ' disabled' ?>>
          <label for="cfg-pm-stripe" style="margin:0;font-weight:600;">Stripe Checkout</label>
        </div>
        <div class="ws-toggle ws-toggle--locked">
          <input type="checkbox" id="cfg-pm-bank" name="cfg-pm-bank" value="1" disabled>
          <label for="cfg-pm-bank" style="margin:0;font-weight:500;">
            Bank Transfer <span class="ws-badge-lock">Fail-Closed Locked</span>
            <div style="font-size:12px;color:#6b625b;">Disabled in P0 release policy (`bankTransferEnabled=false`).</div>
          </label>
        </div>

        <div class="ws-bt-panel">
          <div style="font-size:12px;font-weight:700;color:#4A2E22;margin-bottom:10px;">Bank Transfer Reference Details (Stored Inactive)</div>
          <div class="ws-field"><label for="cfg-bt-bank-name">Bank Name</label><input type="text" id="cfg-bt-bank-name" name="cfg-bt-bank-name" value="<?= esc((string) ($bt['bankName'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>></div>
          <div class="ws-field"><label for="cfg-bt-account-holder">Account Holder</label><input type="text" id="cfg-bt-account-holder" name="cfg-bt-account-holder" value="<?= esc((string) ($bt['accountHolder'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>></div>
          <div class="ws-field"><label for="cfg-bt-account-number">Account Number</label><input type="text" id="cfg-bt-account-number" name="cfg-bt-account-number" value="<?= esc((string) ($bt['accountNumber'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>></div>
          <div class="ws-field"><label for="cfg-bt-branch">Branch</label><input type="text" id="cfg-bt-branch" name="cfg-bt-branch" value="<?= esc((string) ($bt['branch'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>></div>
          <div class="ws-field"><label for="cfg-bt-swift">SWIFT Code</label><input type="text" id="cfg-bt-swift" name="cfg-bt-swift" value="<?= esc((string) ($bt['swift'] ?? ''), 'attr') ?>"<?= $canWrite ? '' : ' disabled' ?>></div>
          <div class="ws-field"><label for="cfg-bt-instructions">Instructions</label><textarea id="cfg-bt-instructions" name="cfg-bt-instructions" rows="2"<?= $canWrite ? '' : ' disabled' ?>><?= esc((string) ($bt['instructions'] ?? '')) ?></textarea></div>
        </div>

        <?php if ($canWrite): ?>
        <div class="ws-btn-row">
          <button type="submit" class="btn" onclick="document.getElementById('payment-section-action').value='payment';">Save Payment Settings</button>
          <button type="button" class="ws-btn-secondary" id="btn-reset-payment">Reset Payment Settings to Defaults</button>
        </div>
        <?php endif; ?>
      </form>

      <div class="ws-preview">
        <div class="ws-preview-title">Live Display Preview (Public Checkout)</div>
        <div style="background:#fff;border:1px solid #DDD5C6;border-radius:6px;padding:18px;">
          <div style="font-size:13px;font-weight:700;color:#4A2E22;margin-bottom:8px;">Payment Methods (Currency: USD)</div>
          <div id="preview-payment-methods"></div>
          <div id="preview-bt-note" style="margin-top:12px;font-size:12px;color:#8C8A85;border-top:1px solid #EAE4D9;padding-top:10px;">
            Live checkout integration is currently <strong>disabled</strong> (enquiry / request-to-purchase mode).
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  function isValidHttps(url) {
    if (!url) return false;
    try {
      const u = new URL(url.trim());
      return u.protocol === 'https:';
    } catch (e) {
      return false;
    }
  }

  function renderSocialPreview() {
    const row = document.getElementById('preview-social-row');
    if (!row) return;
    const show = document.getElementById('cfg-social-show')?.checked;
    const fbOn = document.getElementById('cfg-fb-enabled')?.checked;
    const fbUrl = (document.getElementById('cfg-fb-url')?.value || '').trim();
    const igOn = document.getElementById('cfg-ig-enabled')?.checked;
    const igUrl = (document.getElementById('cfg-ig-url')?.value || '').trim();

    if (!show) {
      row.innerHTML = '<span style="font-size:12px;color:#8C8A85;">Social links row hidden</span>';
      return;
    }
    const items = [];
    if (fbOn && isValidHttps(fbUrl)) items.push('<span class="ws-pill">Facebook</span>');
    if (igOn && isValidHttps(igUrl)) items.push('<span class="ws-pill">Instagram</span>');
    row.innerHTML = items.length ? items.join('') : '<span style="font-size:12px;color:#8C8A85;">No active social links configured</span>';
  }

  function renderPaymentPreview() {
    const box = document.getElementById('preview-payment-methods');
    if (!box) return;
    const list = [
      { id: 'cfg-pm-card', label: 'Credit / Debit Card' },
      { id: 'cfg-pm-paypal', label: 'PayPal' },
      { id: 'cfg-pm-stripe', label: 'Stripe Checkout' },
      { id: 'cfg-pm-bank', label: 'Bank Transfer (Locked OFF)' }
    ];
    box.innerHTML = list.map(m => {
      const on = Boolean(document.getElementById(m.id)?.checked);
      return `<span class="ws-pill${on ? '' : ' ws-pill--off'}">${m.label}</span>`;
    }).join('');
  }

  const formSocial = document.getElementById('form-social');
  if (formSocial) {
    formSocial.addEventListener('submit', function (e) {
      let ok = true;
      const fbUrl = (document.getElementById('cfg-fb-url')?.value || '').trim();
      const fbOn = Boolean(document.getElementById('cfg-fb-enabled')?.checked);
      const igUrl = (document.getElementById('cfg-ig-url')?.value || '').trim();
      const igOn = Boolean(document.getElementById('cfg-ig-enabled')?.checked);

      const errFb = document.getElementById('err-fb-url');
      const errIg = document.getElementById('err-ig-url');
      const fbBad = (fbUrl !== '' && !isValidHttps(fbUrl)) || (fbOn && !isValidHttps(fbUrl));
      const igBad = (igUrl !== '' && !isValidHttps(igUrl)) || (igOn && !isValidHttps(igUrl));
      if (errFb) errFb.style.display = fbBad ? 'block' : 'none';
      if (errIg) errIg.style.display = igBad ? 'block' : 'none';
      if (fbBad || igBad) ok = false;
      if (!ok) e.preventDefault();
    });
  }

  document.getElementById('btn-reset-wine')?.addEventListener('click', function () {
    if (confirm('Reset Wine Mode & Compliance settings to fail-closed defaults (OFF, Minimum Age 20+)?')) {
      document.getElementById('wine-section-action').value = 'reset_wine';
      document.getElementById('form-wine').submit();
    }
  });

  document.getElementById('btn-reset-payment')?.addEventListener('click', function () {
    if (confirm('Reset Payment Method settings to defaults (Card/PayPal/Stripe display ON, Bank Transfer OFF)?')) {
      document.getElementById('payment-section-action').value = 'reset_payment';
      document.getElementById('form-payment').submit();
    }
  });

  ['cfg-fb-enabled', 'cfg-fb-url', 'cfg-ig-enabled', 'cfg-ig-url', 'cfg-social-show'].forEach(id => {
    const el = document.getElementById(id);
    if (el) { el.addEventListener('input', renderSocialPreview); el.addEventListener('change', renderSocialPreview); }
  });
  ['cfg-pm-card', 'cfg-pm-paypal', 'cfg-pm-stripe', 'cfg-pm-bank'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', renderPaymentPreview);
  });

  renderSocialPreview();
  renderPaymentPreview();
})();
</script>
<?= $this->endSection() ?>
