<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Demo Preview — Website Settings — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
.demo-banner { background: #4A2E22; color: #FAF8F3; padding: 12px 20px; font-size: 12px; letter-spacing: .06em; text-align: center; }
.settings-wrap { display: grid; grid-template-columns: 1.35fr 1fr; gap: 32px; margin-top: 28px; }
@media(max-width:900px){ .settings-wrap { grid-template-columns: 1fr; } }
.settings-card { background: var(--white); border: 1px solid #d9d0bf; padding: 28px; }
.setting-row { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 16px 0; border-bottom: 1px solid #ddd5c6; }
.setting-row:last-child { border-bottom: none; }
.setting-title { font-weight: 600; font-size: 15px; margin-bottom: 4px; }
.setting-desc { font-size: 13px; color: #5a524c; line-height: 1.5; }
.badge-lock { display: inline-block; font-size: 10px; letter-spacing: .1em; text-transform: uppercase; padding: 3px 8px; background: #FFEBEE; color: #8E2B26; font-weight: 600; }
.badge-req { display: inline-block; font-size: 10px; letter-spacing: .1em; text-transform: uppercase; padding: 3px 8px; background: #FFF8E1; color: #9C4A24; font-weight: 600; }
.status-tbl { width: 100%; border-collapse: collapse; margin-top: 10px; }
.status-tbl td { padding: 10px 0; border-bottom: 1px solid #ddd5c6; font-size: 13.5px; }
.status-tbl td:first-child { color: var(--stone); }
.status-tbl td:last-child { text-align: right; font-weight: 600; }
</style>
</head>
<body>
<div class="demo-banner">
  ADMIN DEMO PREVIEW — NOT AUTHENTICATED PRODUCTION ADMIN · Do not expose this page in Production Deployment
</div>
<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html">The Space</a>
   <a href="spaces.html">Spaces</a>
   <a href="wine.html">Wine</a>
   <a href="journal.html">Journal</a>
   <a href="events.html">Events</a>
   <a href="shop.html">Shop</a>
 </nav>
 <div class="icons">
   <a href="index.html" style="text-decoration:none;"><span>FrontEnd</span></a>
 </div>
</div></header>

<section class="page on">
  <div class="wrap" style="padding-top:48px;">
    <div class="eyebrow">Demo Environment · Feature Management</div>
    <h2>Website Settings — Wine Mode</h2>
    <p class="lead" style="font-size:16px;">Control Wine Mode, Wine Events, and Age Gate settings for this local Client Demo (stored in browser <code>localStorage</code> under <code>THE_SPACE_SITE_SETTINGS_V1</code>).</p>

    <div class="settings-wrap">
      <div class="settings-card">
        <div class="setting-row">
          <div>
            <div class="setting-title">Wine Mode</div>
            <div class="setting-desc">Master toggle for Wine content across navigation, homepage threads, spaces, and journal. Default: OFF.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;min-height:44px;">
            <input type="checkbox" id="cfg-wine-enabled"> <span id="lbl-wine-enabled">OFF</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Wine Events</div>
            <div class="setting-desc">Controls Wine tasting event previews (EV-02). Available only when Wine Mode is ON.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;min-height:44px;">
            <input type="checkbox" id="cfg-wine-events"> <span id="lbl-wine-events">OFF</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Age Gate <span class="badge-req">Required</span></div>
            <div class="setting-desc">Mandatory age verification before viewing Wine content. Cannot be disabled while Wine Mode is ON.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;font-weight:600;min-height:44px;">
            <input type="checkbox" id="cfg-age-gate" checked disabled> <span>Required</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Minimum Visitor Age</div>
            <div class="setting-desc">Minimum 20 years required (Thailand Alcoholic Beverage Control Act, Section 29).</div>
          </div>
          <div style="display:flex;align-items:center;gap:8px;">
            <input type="number" class="f" id="cfg-min-age" value="20" min="20" max="120" style="width:84px;margin:0;">
            <span>years</span>
          </div>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Wine Online Sales <span class="badge-lock">Disabled / Locked</span></div>
            <div class="setting-desc">Online wine sales are disabled pending legal and commercial approval.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;color:var(--stone);font-weight:600;min-height:44px;">
            <input type="checkbox" id="cfg-online-sales" disabled> <span>Locked OFF</span>
          </label>
        </div>

        <div style="display:flex;gap:12px;margin-top:24px;flex-wrap:wrap;">
          <button type="button" id="save-settings-btn" class="btn">Save Settings</button>
          <button type="button" id="reset-settings-btn" class="btn ghost">Reset to Defaults</button>
          <a href="index.html" class="btn ghost">Open Homepage ↗</a>
        </div>

        <div id="settings-feedback" class="pay-notice" role="status" aria-live="polite" style="display:none;margin-top:16px;"></div>
      </div>

      <div class="settings-card">
        <div class="eyebrow">Live Snapshot</div>
        <h3 style="margin-bottom:12px;">Current Website Status</h3>
        <table class="status-tbl">
          <tr><td>Wine Content Visibility</td><td id="st-wine-vis">Hidden</td></tr>
          <tr><td>Wine Events Visibility</td><td id="st-events-vis">Hidden</td></tr>
          <tr><td>Age Gate Status</td><td id="st-age-gate">Required (Standby)</td></tr>
          <tr><td>Minimum Age</td><td id="st-min-age">20 years</td></tr>
          <tr><td>Wine Online Sales Status</td><td id="st-online-sales">Disabled / Locked</td></tr>
          <tr><td>Number of Cultural Pillars</td><td id="st-pillars">4</td></tr>
          <tr><td>Last Updated</td><td id="st-updated">Default (Not Saved)</td></tr>
        </table>
      </div>
    </div>
  </div>
</section>

<div class="toast" id="toast"></div>
<script src="assets/js/data.js"></script>
<script src="assets/js/main.js"></script>
<script>
(function () {
  const svc = window.THE_SPACE_SETTINGS_SERVICE;
  const elWine = document.getElementById('cfg-wine-enabled');
  const elEvents = document.getElementById('cfg-wine-events');
  const elAgeGate = document.getElementById('cfg-age-gate');
  const elMinAge = document.getElementById('cfg-min-age');
  const elFeedback = document.getElementById('settings-feedback');

  function renderUI(s) {
    elWine.checked = s.wineEnabled === true;
    document.getElementById('lbl-wine-enabled').textContent = elWine.checked ? 'ON' : 'OFF';

    elEvents.disabled = !elWine.checked;
    elEvents.checked = elWine.checked && s.wineEventsEnabled === true;
    document.getElementById('lbl-wine-events').textContent = elEvents.checked ? 'ON' : 'OFF';

    elAgeGate.checked = true;
    elAgeGate.disabled = true;
    elMinAge.value = s.wineMinimumAge || 20;

    document.getElementById('st-wine-vis').textContent = s.wineEnabled ? 'Visible (Age-Gated)' : 'Hidden';
    document.getElementById('st-events-vis').textContent = (s.wineEnabled && s.wineEventsEnabled) ? 'Preview (Age-Gated)' : 'Hidden';
    document.getElementById('st-age-gate').textContent = s.wineEnabled ? 'Required (Active)' : 'Required (Standby)';
    document.getElementById('st-min-age').textContent = `${s.wineMinimumAge || 20} years`;
    document.getElementById('st-online-sales').textContent = 'Disabled / Locked';
    document.getElementById('st-pillars').textContent = s.wineEnabled ? '5 (after Age Gate)' : '4';
    document.getElementById('st-updated').textContent = s.updatedAt ? new Date(s.updatedAt).toLocaleString() : 'Default (Not Saved)';
  }

  function showMsg(ok, text) {
    elFeedback.style.borderColor = ok ? 'var(--leaf)' : 'var(--roof)';
    elFeedback.style.color = ok ? 'var(--leaf)' : 'var(--roof)';
    elFeedback.textContent = text;
    elFeedback.style.display = 'block';
  }

  elWine.addEventListener('change', () => {
    document.getElementById('lbl-wine-enabled').textContent = elWine.checked ? 'ON' : 'OFF';
    elEvents.disabled = !elWine.checked;
    if (!elWine.checked) {
      elEvents.checked = false;
      document.getElementById('lbl-wine-events').textContent = 'OFF';
    }
  });

  elEvents.addEventListener('change', () => {
    document.getElementById('lbl-wine-events').textContent = elEvents.checked ? 'ON' : 'OFF';
  });

  document.getElementById('save-settings-btn').addEventListener('click', () => {
    const res = svc.saveSiteSettings({
      wineEnabled: elWine.checked,
      wineEventsEnabled: elWine.checked && elEvents.checked,
      wineAgeGateEnabled: true,
      wineMinimumAge: Number(elMinAge.value),
      wineOnlineSalesEnabled: false
    });
    if (!res.ok) {
      showMsg(false, 'Save rejected: ' + res.error);
      return;
    }
    renderUI(res.settings);
    showMsg(true, 'Settings saved and verified successfully.');
  });

  document.getElementById('reset-settings-btn').addEventListener('click', () => {
    const def = svc.resetSiteSettings();
    renderUI(def);
    showMsg(true, 'Settings reset to fail-closed defaults.');
  });

  renderUI(svc.loadSiteSettings());
})();
</script>
</body>
</html>
