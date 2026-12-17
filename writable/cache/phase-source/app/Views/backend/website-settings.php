<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Settings — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/admin/css/admin-style.css">
  <style>
    .brand-mark {
      width: 28px;
      height: 28px;
      border: 1.5px solid #fff;
      border-radius: 50% 50% 0 0;
      position: relative;
      display: inline-block;
      margin-right: 10px;
    }

    .brand-mark:after {
      content: "";
      position: absolute;
      left: 6px;
      right: 6px;
      bottom: -1.5px;
      height: 10px;
      border: 1.5px solid #fff;
      border-bottom: 0;
    }

    .settings-grid {
      display: grid;
      grid-template-columns: 1.4fr 1fr;
      gap: 24px;
      margin-top: 20px;
    }

    .settings-grid>* {
      min-width: 0;
      max-width: 100%;
      box-sizing: border-box;
    }

    @media (max-width: 1000px) {
      .settings-grid {
        grid-template-columns: 1fr;
      }
    }

    .panel {
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 6px;
      padding: 24px;
      min-width: 0;
      max-width: 100%;
      box-sizing: border-box;
      overflow-wrap: anywhere;
    }

    .panel code {
      overflow-wrap: anywhere;
      word-break: break-word;
    }

    .setting-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      flex-wrap: wrap;
      gap: 16px;
      padding: 16px 0;
      border-bottom: 1px solid #eee8dc;
    }

    .setting-row>div {
      min-width: 0;
      max-width: 100%;
    }

    @media (max-width: 600px) {
      .panel {
        padding: 16px;
      }
    }

    @media (max-width: 640px) {
      .bank-fields-grid {
        grid-template-columns: 1fr !important;
      }
    }

    .setting-row:last-child {
      border-bottom: none;
    }

    .setting-title {
      font-weight: 600;
      font-size: 15px;
      margin-bottom: 4px;
    }

    .setting-desc {
      font-size: 13px;
      color: #6b625b;
      line-height: 1.5;
    }

    .badge-lock {
      display: inline-block;
      font-size: 11px;
      padding: 3px 8px;
      border-radius: 4px;
      background: #FFEBEE;
      color: #8E2B26;
      font-weight: 600;
    }

    .badge-req {
      display: inline-block;
      font-size: 11px;
      padding: 3px 8px;
      border-radius: 4px;
      background: #FFF8E1;
      color: #9C4A24;
      font-weight: 600;
    }

    .status-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 8px;
    }

    .status-table td {
      padding: 10px 0;
      border-bottom: 1px solid #eee8dc;
      font-size: 13.5px;
    }

    .status-table td:first-child {
      color: #6b625b;
    }

    .status-table td:last-child {
      font-weight: 600;
      text-align: right;
    }

    .alert-box {
      padding: 12px 14px;
      border-radius: 4px;
      font-size: 13px;
      margin-top: 16px;
      display: none;
    }

    .alert-ok {
      background: #E8F5E9;
      color: #2E7D32;
      border: 1px solid #A5D6A7;
    }

    .alert-err {
      background: #FFEBEE;
      color: #C62828;
      border: 1px solid #EF9A9A;
    }
  </style>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/admin/js/admin-main.js" defer></script>
</head>

<body>
  <div class="sidebar">
    <div style="display:flex;align-items:center;margin-bottom:28px;">
      <div class="brand-mark"></div>
      <h2 style="margin:0;font-family:'Cormorant Garamond',serif;font-size:22px;letter-spacing:0.12em;">THE SPACE<br><small style="font-family:'Inter',sans-serif;font-size:10px;color:#8C8A85;letter-spacing:0.15em;">ADMIN PANEL</small></h2>
    </div>
    <a href="dashboard.html">ภาพรวม (Dashboard)</a>
    <a href="manage-arts.html">จัดการงานศิลปะ (Arts)</a>
    <a href="manage-customers.html">ข้อมูลลูกค้า &amp; นักสะสม (Customers)</a>
    <a href="website-settings.html" class="active">ตั้งค่าเว็บไซต์ (Website Settings)</a>
    <a href="../wine.html" target="_blank">พอร์ตโฟลิโอไวน์ (Wine Cellar) ↗</a>
    <a href="../index.html" class="back-link">← กลับไปหน้าร้านค้า (FrontEnd)</a>
  </div>

  <div class="content">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:16px;flex-wrap:wrap;gap:12px;">
      <h3 style="margin:0;border:none;padding:0;">Website Settings — Wine Mode Configuration</h3>
      <span class="badge-req">Development Prototype (localStorage Persistence)</span>
    </div>

    <div class="settings-grid">
      <div class="panel">
        <h4 style="margin-top:0;margin-bottom:8px;">Wine Mode &amp; Compliance Controls</h4>
        <p class="setting-desc" style="margin-bottom:16px;">Configure temporary Wine visibility and Age Gate rules. Changes apply to FrontEnd pages sharing this browser origin.</p>

        <div class="setting-row">
          <div>
            <div class="setting-title">Wine Mode</div>
            <div class="setting-desc">Master toggle for Wine content across navigation, homepage threads, spaces, and journal. Default: OFF.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;">
            <input type="checkbox" id="cfg-wine-enabled"> <span id="lbl-wine-enabled">OFF</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Wine Events</div>
            <div class="setting-desc">Controls Wine tasting event previews (e.g., EV-02). Can only be enabled when Wine Mode is ON.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;">
            <input type="checkbox" id="cfg-wine-events"> <span id="lbl-wine-events">OFF</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Age Gate <span class="badge-req" id="badge-age-req">Required</span></div>
            <div class="setting-desc">Mandatory self-declaration gate when Wine Mode is ON. Cannot be disabled while Wine Mode is active.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;font-weight:600;">
            <input type="checkbox" id="cfg-age-gate" checked disabled> <span>Required</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Minimum Visitor Age</div>
            <div class="setting-desc">Must be 20 years or older per Thailand Alcoholic Beverage Control Act, Section 29.</div>
          </div>
          <div style="display:flex;align-items:center;gap:8px;">
            <input type="number" id="cfg-min-age" value="20" min="20" max="120" style="width:84px;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
            <span>years</span>
          </div>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Wine Online Sales <span class="badge-lock">Disabled / Locked</span></div>
            <div class="setting-desc">Online wine sales are disabled pending legal and commercial approval.</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;color:#8C8A85;font-weight:600;">
            <input type="checkbox" id="cfg-online-sales" disabled> <span>Locked OFF</span>
          </label>
        </div>

        <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
          <button type="button" id="save-settings-btn" class="btn-primary" style="padding:12px 24px;cursor:pointer;">Save Settings</button>
          <button type="button" id="reset-settings-btn" style="padding:12px 18px;background:#fff;border:1px solid #cfc5b3;border-radius:4px;cursor:pointer;">Reset to Defaults</button>
        </div>

        <div id="settings-feedback" class="alert-box" role="status" aria-live="polite"></div>
      </div>

      <div class="panel">
        <h4 style="margin-top:0;margin-bottom:12px;">Current Website Status</h4>
        <table class="status-table">
          <tr>
            <td>Wine Content Visibility</td>
            <td id="st-wine-vis">Hidden</td>
          </tr>
          <tr>
            <td>Wine Events Visibility</td>
            <td id="st-events-vis">Hidden</td>
          </tr>
          <tr>
            <td>Age Gate Status</td>
            <td id="st-age-gate">Required (Standby)</td>
          </tr>
          <tr>
            <td>Minimum Age</td>
            <td id="st-min-age">20 years</td>
          </tr>
          <tr>
            <td>Wine Online Sales Status</td>
            <td id="st-online-sales">Disabled / Locked</td>
          </tr>
          <tr>
            <td>Number of Cultural Pillars</td>
            <td id="st-pillars">4</td>
          </tr>
          <tr>
            <td>Last Updated</td>
            <td id="st-updated">Default (Not Saved)</td>
          </tr>
        </table>
        <p class="setting-desc" style="margin-top:16px;">
          Note: If running the local static demo, use <code>/backend/website-settings.html</code> on the same origin (<code>127.0.0.1:8765</code>) to share <code>localStorage</code> with the public Demo site.
        </p>
      </div>
    </div>

    <!-- Social Media Settings (SG-SOCIAL-01) -->
    <div class="settings-grid" style="margin-top:24px;">
      <div class="panel">
        <h4 style="margin-top:0;margin-bottom:8px;">Social Media Settings (Newsletter Popup)</h4>
        <p class="setting-desc" style="margin-bottom:16px;">Configure optional Facebook &amp; Instagram links displayed in the homepage Newsletter Popup (<code>STAY CONNECTED</code>). Only valid HTTPS platform URLs are accepted.</p>

        <div class="setting-row">
          <div style="flex:1 1 220px;min-width:0;">
            <div class="setting-title">Facebook Configuration</div>
            <div class="setting-desc">Official Facebook Page URL (e.g. <code>https://www.facebook.com/yourpage</code>).</div>
            <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;max-width:100%;">
              <input type="url" id="cfg-fb-url" placeholder="https://www.facebook.com/yourpage" style="flex:1 1 180px;min-width:0;width:100%;max-width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
              <a id="btn-test-fb" href="#" target="_blank" rel="noopener noreferrer" style="padding:8px 12px;border:1px solid #cfc5b3;border-radius:4px;text-decoration:none;color:#1e1e1e;font-size:12.5px;background:#FAF8F3;pointer-events:none;opacity:0.5;max-width:100%;box-sizing:border-box;">Open Link / Test Link ↗</a>
            </div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-fb-enabled"> <span id="lbl-fb-enabled">OFF</span>
          </label>
        </div>

        <div class="setting-row">
          <div style="flex:1 1 220px;min-width:0;">
            <div class="setting-title">Instagram Configuration</div>
            <div class="setting-desc">Official Instagram Profile URL (e.g. <code>https://www.instagram.com/yourprofile</code>).</div>
            <div style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;max-width:100%;">
              <input type="url" id="cfg-ig-url" placeholder="https://www.instagram.com/yourprofile" style="flex:1 1 180px;min-width:0;width:100%;max-width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
              <a id="btn-test-ig" href="#" target="_blank" rel="noopener noreferrer" style="padding:8px 12px;border:1px solid #cfc5b3;border-radius:4px;text-decoration:none;color:#1e1e1e;font-size:12.5px;background:#FAF8F3;pointer-events:none;opacity:0.5;max-width:100%;box-sizing:border-box;">Open Link / Test Link ↗</a>
            </div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-ig-enabled"> <span id="lbl-ig-enabled">OFF</span>
          </label>
        </div>

        <div class="setting-row">
          <div>
            <div class="setting-title">Display Configuration</div>
            <div class="setting-desc">Show social links in Newsletter Popup (<code>STAY CONNECTED</code>).</div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-social-show" checked> <span id="lbl-social-show">ON</span>
          </label>
        </div>

        <div style="display:flex;gap:12px;margin-top:20px;flex-wrap:wrap;">
          <button type="button" id="save-social-btn" class="btn-primary" style="padding:12px 24px;cursor:pointer;">Save Social Media Settings</button>
        </div>

        <div id="social-feedback" class="alert-box" role="status" aria-live="polite"></div>
      </div>

      <div class="panel">
        <h4 style="margin-top:0;margin-bottom:8px;">Live Display Preview (Newsletter Popup)</h4>
        <p class="setting-desc" style="margin-bottom:14px;">Preview reflects current unsaved inputs. Channels with disabled toggles or invalid URLs are hidden.</p>
        <div id="social-live-preview" style="border:1px solid #e2ddd2;background:#ffffff;padding:22px 16px;text-align:center;"></div>
      </div>
    </div>

    <!-- Payment Method Settings (SG-PAYMENT-01) -->
    <div class="settings-grid" id="payment-settings-section" style="margin-top:24px;">
      <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
          <h4 style="margin:0;">Payment Method Settings</h4>
          <span id="payment-unsaved-badge" class="badge-req" style="display:none;">Unsaved Changes</span>
        </div>
        <p class="setting-desc" style="margin-bottom:14px;">Configure which payment options (0–4) appear in the Public Cart Drawer and Checkout. Currency remains <strong>USD</strong> and live gateway integration stays disabled in Prototype mode.</p>

        <div class="setting-row">
          <div style="display:flex;align-items:flex-start;gap:10px;flex:1 1 220px;">
            <span id="pm-icon-card" style="margin-top:2px;color:#1e1e1e;flex-shrink:0;" aria-hidden="true"></span>
            <div>
              <div class="setting-title">Credit / Debit Card <span id="st-pm-card" class="badge-req" style="margin-left:6px;">Displayed</span></div>
              <div class="setting-desc">Pay using your credit or debit card.</div>
            </div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-pm-card"> <span id="lbl-pm-card">ON</span>
          </label>
        </div>

        <div class="setting-row">
          <div style="display:flex;align-items:flex-start;gap:10px;flex:1 1 220px;">
            <span id="pm-icon-paypal" style="margin-top:2px;color:#1e1e1e;flex-shrink:0;" aria-hidden="true"></span>
            <div>
              <div class="setting-title">PayPal <span id="st-pm-paypal" class="badge-req" style="margin-left:6px;">Displayed</span></div>
              <div class="setting-desc">Continue to PayPal to complete your payment.</div>
            </div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-pm-paypal"> <span id="lbl-pm-paypal">ON</span>
          </label>
        </div>

        <div class="setting-row">
          <div style="display:flex;align-items:flex-start;gap:10px;flex:1 1 220px;">
            <span id="pm-icon-stripe" style="margin-top:2px;color:#1e1e1e;flex-shrink:0;" aria-hidden="true"></span>
            <div>
              <div class="setting-title">Stripe Checkout <span id="st-pm-stripe" class="badge-req" style="margin-left:6px;">Displayed</span></div>
              <div class="setting-desc">Continue to Stripe's hosted checkout.</div>
            </div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-pm-stripe"> <span id="lbl-pm-stripe">ON</span>
          </label>
        </div>

        <div class="setting-row">
          <div style="display:flex;align-items:flex-start;gap:10px;flex:1 1 220px;">
            <span id="pm-icon-bank" style="margin-top:2px;color:#1e1e1e;flex-shrink:0;" aria-hidden="true"></span>
            <div>
              <div class="setting-title">Bank Transfer <span id="st-pm-bank" class="badge-lock" style="margin-left:6px;">Hidden</span> <span id="badge-bank-incomplete" class="badge-req" style="display:none;margin-left:4px;">Configuration Incomplete</span></div>
              <div class="setting-desc">Direct gallery bank transfer. Saving while OFF preserves entered bank coordinates without exposing them publicly.</div>
            </div>
          </div>
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-weight:600;white-space:nowrap;">
            <input type="checkbox" id="cfg-pm-bank"> <span id="lbl-pm-bank">OFF</span>
          </label>
        </div>

        <div id="bank-transfer-fields-box" style="margin-top:12px;padding:16px;background:#FAF8F3;border:1px solid #e2ddd2;border-radius:4px;">
          <div style="font-weight:600;font-size:14px;margin-bottom:6px;">Bank Transfer Details</div>
          <p class="setting-desc" style="margin-top:0;margin-bottom:12px;">Enter Bank Name, Account Holder Name, and Account Number when enabling Bank Transfer. Leading zeros in Account Number are preserved.</p>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;" class="bank-fields-grid">
            <div>
              <label for="cfg-bt-bank-name" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Bank Name *</label>
              <input type="text" id="cfg-bt-bank-name" placeholder="e.g. Kasikornbank / Bangkok Bank" style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
            </div>
            <div>
              <label for="cfg-bt-account-holder" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Account Holder Name *</label>
              <input type="text" id="cfg-bt-account-holder" placeholder="e.g. The Collected Space Co., Ltd." style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
            </div>
            <div>
              <label for="cfg-bt-account-number" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Account Number *</label>
              <input type="text" id="cfg-bt-account-number" placeholder="e.g. 001-2-34567-8" style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
            </div>
            <div>
              <label for="cfg-bt-branch" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Branch (Optional)</label>
              <input type="text" id="cfg-bt-branch" placeholder="e.g. Chiang Mai Branch" style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
            </div>
            <div>
              <label for="cfg-bt-swift" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">SWIFT / BIC (Optional)</label>
              <input type="text" id="cfg-bt-swift" placeholder="e.g. KASITHBK" style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;">
            </div>
          </div>
          <div style="margin-top:12px;">
            <label for="cfg-bt-instructions" style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">Transfer Instructions (EN / TH)</label>
            <textarea id="cfg-bt-instructions" rows="3" placeholder="e.g. Please include your Order Reference Number and contact the gallery." style="width:100%;box-sizing:border-box;padding:8px;border:1px solid #cfc5b3;border-radius:4px;resize:vertical;font-family:inherit;"></textarea>
          </div>
        </div>

        <div class="setting-row" style="margin-top:8px;">
          <div>
            <div class="setting-title">Currency &amp; Gateway Integration <span class="badge-lock">USD · Disabled / Locked</span></div>
            <div class="setting-desc">All prices remain in USD. Online payment gateway integration is locked OFF in Prototype mode.</div>
          </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:16px;flex-wrap:wrap;">
          <button type="button" id="save-payment-btn" class="btn-primary" style="padding:12px 24px;cursor:pointer;">Save Payment Settings</button>
          <button type="button" id="reset-payment-btn" style="padding:12px 18px;background:#fff;border:1px solid #cfc5b3;border-radius:4px;cursor:pointer;">Reset Payment Settings to Defaults</button>
        </div>

        <div id="payment-feedback" class="alert-box" role="status" aria-live="polite"></div>
      </div>

      <div class="panel">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
          <h4 style="margin:0;">Live Display Preview (Public Checkout)</h4>
          <span id="payment-preview-count" class="badge-req">3 of 4 payment methods enabled</span>
        </div>
        <p class="setting-desc" style="margin-bottom:14px;">Preview reflects current unsaved controls. Published Cart &amp; Checkout only update after clicking <strong>Save Payment Settings</strong>.</p>
        <div id="payment-live-preview" style="border:1px solid #e2ddd2;background:#ffffff;padding:16px;"></div>
        <table class="status-table" style="margin-top:14px;">
          <tr>
            <td>Currency</td>
            <td id="st-pay-currency">USD</td>
          </tr>
          <tr>
            <td>Gateway Integration</td>
            <td id="st-pay-integration">Disabled / Locked</td>
          </tr>
          <tr>
            <td>Payment Last Updated</td>
            <td id="st-pay-updated">Default (Not Saved)</td>
          </tr>
        </table>
      </div>
    </div>
  </div>

  <script>
    (function() {
      const svc = window.THE_SPACE_SETTINGS_SERVICE;
      const elWine = document.getElementById('cfg-wine-enabled');
      const elEvents = document.getElementById('cfg-wine-events');
      const elAgeGate = document.getElementById('cfg-age-gate');
      const elMinAge = document.getElementById('cfg-min-age');
      const elFeedback = document.getElementById('settings-feedback');

      const elFbEnabled = document.getElementById('cfg-fb-enabled');
      const elFbUrl = document.getElementById('cfg-fb-url');
      const elFbTest = document.getElementById('btn-test-fb');
      const elIgEnabled = document.getElementById('cfg-ig-enabled');
      const elIgUrl = document.getElementById('cfg-ig-url');
      const elIgTest = document.getElementById('btn-test-ig');
      const elSocialShow = document.getElementById('cfg-social-show');
      const elSocialPreview = document.getElementById('social-live-preview');
      const elSocialFeedback = document.getElementById('social-feedback');

      const elPmCard = document.getElementById('cfg-pm-card');
      const elPmPaypal = document.getElementById('cfg-pm-paypal');
      const elPmStripe = document.getElementById('cfg-pm-stripe');
      const elPmBank = document.getElementById('cfg-pm-bank');
      const elBtBankName = document.getElementById('cfg-bt-bank-name');
      const elBtHolder = document.getElementById('cfg-bt-account-holder');
      const elBtNumber = document.getElementById('cfg-bt-account-number');
      const elBtBranch = document.getElementById('cfg-bt-branch');
      const elBtSwift = document.getElementById('cfg-bt-swift');
      const elBtInstructions = document.getElementById('cfg-bt-instructions');
      const elPayPreview = document.getElementById('payment-live-preview');
      const elPayCount = document.getElementById('payment-preview-count');
      const elPayFeedback = document.getElementById('payment-feedback');
      const elPayUnsaved = document.getElementById('payment-unsaved-badge');
      const elBadgeBankIncomplete = document.getElementById('badge-bank-incomplete');
      let savedPaymentSnapshot = '';

      const esc = window.escapeHtml || (s => String(s ?? '').replace(/[&<>"']/g, c => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
      } [c])));

      if (svc.PAYMENT_METHOD_DEFS) {
        const iconMap = {
          card: 'pm-icon-card',
          paypal: 'pm-icon-paypal',
          stripe: 'pm-icon-stripe',
          bank_transfer: 'pm-icon-bank'
        };
        svc.PAYMENT_METHOD_DEFS.forEach(def => {
          const slot = document.getElementById(iconMap[def.id]);
          if (slot && def.iconSvg) slot.innerHTML = def.iconSvg;
        });
      }

      function getPaymentDraft() {
        return {
          currency: 'USD',
          integrationEnabled: false,
          methods: {
            creditDebitCard: {
              enabled: elPmCard.checked
            },
            paypal: {
              enabled: elPmPaypal.checked
            },
            stripeCheckout: {
              enabled: elPmStripe.checked
            },
            bankTransfer: {
              enabled: elPmBank.checked
            }
          },
          bankTransfer: {
            bankName: elBtBankName.value.trim(),
            accountHolder: elBtHolder.value.trim(),
            accountNumber: elBtNumber.value.trim(),
            branch: elBtBranch.value.trim(),
            swiftCode: elBtSwift.value.trim(),
            instructions: elBtInstructions.value.trim()
          }
        };
      }

      function showPayMsg(ok, text) {
        elPayFeedback.className = 'alert-box ' + (ok ? 'alert-ok' : 'alert-err');
        elPayFeedback.textContent = text;
        elPayFeedback.style.display = 'block';
      }

      function renderPaymentPreview() {
        const draft = getPaymentDraft();
        const pairs = [
          [elPmCard, 'lbl-pm-card', 'st-pm-card'],
          [elPmPaypal, 'lbl-pm-paypal', 'st-pm-paypal'],
          [elPmStripe, 'lbl-pm-stripe', 'st-pm-stripe'],
          [elPmBank, 'lbl-pm-bank', 'st-pm-bank']
        ];
        pairs.forEach(([chk, lblId, stId]) => {
          document.getElementById(lblId).textContent = chk.checked ? 'ON' : 'OFF';
          const stEl = document.getElementById(stId);
          stEl.textContent = chk.checked ? 'Displayed' : 'Hidden';
          stEl.className = chk.checked ? 'badge-req' : 'badge-lock';
        });

        const btConfigured = svc.isBankTransferConfigured(draft.bankTransfer);
        elBadgeBankIncomplete.style.display = (draft.methods.bankTransfer.enabled && !btConfigured) ? 'inline-block' : 'none';

        const dirty = savedPaymentSnapshot !== '' && JSON.stringify(draft) !== savedPaymentSnapshot;
        elPayUnsaved.style.display = dirty ? 'inline-block' : 'none';

        const defs = svc.PAYMENT_METHOD_DEFS || [];
        const enabledDefs = defs.filter(d => draft.methods[d.settingKey] && draft.methods[d.settingKey].enabled);
        elPayCount.textContent = `${enabledDefs.length} of ${defs.length} payment methods enabled`;

        if (!enabledDefs.length) {
          elPayPreview.innerHTML = '<div style="padding:12px;border:1px solid #9C4A24;background:#F3EFE6;color:#4A2E22;font-size:13px;"><strong>Online payment methods are currently unavailable.</strong><br>Visitors will see a message to contact the gallery or submit an enquiry.</div>';
          return;
        }

        elPayPreview.innerHTML = enabledDefs.map(d => {
          let extra = '';
          if (d.id === 'bank_transfer') {
            if (btConfigured) {
              extra = `<div style="margin-top:8px;padding:10px;background:#FAF8F3;border:1px solid #e2ddd2;font-size:12px;color:#4A2E22;">
            <div style="font-weight:600;margin-bottom:4px;color:#9C4A24;">Bank transfer details will be confirmed by the gallery. Please do not transfer funds based on this preview.</div>
            <div><strong>Bank:</strong> ${esc(draft.bankTransfer.bankName)} · <strong>Holder:</strong> ${esc(draft.bankTransfer.accountHolder)}</div>
            <div><strong>Account:</strong> <code>${esc(draft.bankTransfer.accountNumber)}</code>${draft.bankTransfer.branch ? ` · <strong>Branch:</strong> ${esc(draft.bankTransfer.branch)}` : ''}${draft.bankTransfer.swiftCode ? ` · <strong>SWIFT:</strong> <code>${esc(draft.bankTransfer.swiftCode)}</code>` : ''}</div>
            ${draft.bankTransfer.instructions ? `<div style="margin-top:4px;">${esc(draft.bankTransfer.instructions)}</div>` : ''}
          </div>`;
            } else {
              extra = '<div style="margin-top:8px;padding:10px;background:#FFF8E1;border:1px solid #E9B872;font-size:12px;color:#4A2E22;">Bank transfer details will be confirmed by the gallery. Please do not transfer funds based on this preview. (Account fields incomplete — hidden on public UI)</div>';
            }
          }
          return `<div style="border:1px solid #cfc5b3;border-radius:4px;padding:10px 12px;margin-bottom:8px;background:#fff;">
        <div style="display:flex;align-items:center;gap:8px;font-weight:600;font-size:13.5px;color:#1e1e1e;">
          <span style="display:inline-flex;color:#1e1e1e;">${d.iconSvg || ''}</span>
          <span>${esc(d.label)}</span>
        </div>
        <div style="font-size:12px;color:#6b625b;margin-top:2px;">${esc(d.description)}</div>
        ${extra}
      </div>`;
        }).join('');
      }

      function updateTestLink(anchor, platform, rawUrl) {
        const check = svc.validateSocialUrl(platform, rawUrl);
        if (check.valid) {
          anchor.href = check.url;
          anchor.style.pointerEvents = 'auto';
          anchor.style.opacity = '1';
        } else {
          anchor.href = '#';
          anchor.style.pointerEvents = 'none';
          anchor.style.opacity = '0.5';
        }
        return check;
      }

      function renderSocialPreview() {
        const fbCheck = updateTestLink(elFbTest, 'facebook', elFbUrl.value);
        const igCheck = updateTestLink(elIgTest, 'instagram', elIgUrl.value);
        document.getElementById('lbl-fb-enabled').textContent = elFbEnabled.checked ? 'ON' : 'OFF';
        document.getElementById('lbl-ig-enabled').textContent = elIgEnabled.checked ? 'ON' : 'OFF';
        document.getElementById('lbl-social-show').textContent = elSocialShow.checked ? 'ON' : 'OFF';

        const items = [];
        if (elSocialShow.checked) {
          if (elFbEnabled.checked && fbCheck.valid) items.push('Facebook');
          if (elIgEnabled.checked && igCheck.valid) items.push('Instagram');
        }
        if (!items.length) {
          elSocialPreview.innerHTML = '<div style="font-size:13px;color:#8C8A85;">Social media section is hidden.</div>';
          return;
        }
        elSocialPreview.innerHTML = `
      <div style="font-size:11px;letter-spacing:0.18em;text-transform:uppercase;color:#6e6a64;margin-bottom:12px;">STAY CONNECTED</div>
      <div style="display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
        ${items.map(name => `<span style="display:inline-flex;align-items:center;justify-content:center;min-width:128px;padding:8px 14px;border:1px solid #d0cac0;background:#fff;color:#1e1e1e;font-size:13px;">${name}</span>`).join('')}
      </div>
    `;
      }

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

        const sm = s.socialMedia || {
          facebook: {
            enabled: false,
            url: ''
          },
          instagram: {
            enabled: false,
            url: ''
          },
          showInNewsletter: true
        };
        elFbEnabled.checked = Boolean(sm.facebook && sm.facebook.enabled);
        elFbUrl.value = (sm.facebook && sm.facebook.url) || '';
        elIgEnabled.checked = Boolean(sm.instagram && sm.instagram.enabled);
        elIgUrl.value = (sm.instagram && sm.instagram.url) || '';
        elSocialShow.checked = sm.showInNewsletter !== false;
        renderSocialPreview();

        const pay = s.payment || svc.DEFAULT_PAYMENT_SETTINGS;
        const pm = pay.methods || {};
        const bt = pay.bankTransfer || {};
        elPmCard.checked = pm.creditDebitCard ? pm.creditDebitCard.enabled !== false : true;
        elPmPaypal.checked = pm.paypal ? pm.paypal.enabled !== false : true;
        elPmStripe.checked = pm.stripeCheckout ? pm.stripeCheckout.enabled !== false : true;
        elPmBank.checked = Boolean(pm.bankTransfer && pm.bankTransfer.enabled);
        elBtBankName.value = bt.bankName || '';
        elBtHolder.value = bt.accountHolder || '';
        elBtNumber.value = bt.accountNumber || '';
        elBtBranch.value = bt.branch || '';
        elBtSwift.value = bt.swiftCode || '';
        elBtInstructions.value = bt.instructions || '';
        document.getElementById('st-pay-currency').textContent = pay.currency || 'USD';
        document.getElementById('st-pay-integration').textContent = 'Disabled / Locked';
        document.getElementById('st-pay-updated').textContent = pay.updatedAt ? new Date(pay.updatedAt).toLocaleString() : 'Default (Not Saved)';
        savedPaymentSnapshot = JSON.stringify(getPaymentDraft());
        renderPaymentPreview();
      }

      function showSocialMsg(ok, text) {
        elSocialFeedback.className = 'alert-box ' + (ok ? 'alert-ok' : 'alert-err');
        elSocialFeedback.textContent = text;
        elSocialFeedback.style.display = 'block';
      }

      function showMsg(ok, text) {
        elFeedback.className = 'alert-box ' + (ok ? 'alert-ok' : 'alert-err');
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
        const candidate = {
          wineEnabled: elWine.checked,
          wineEventsEnabled: elWine.checked && elEvents.checked,
          wineAgeGateEnabled: true,
          wineMinimumAge: Number(elMinAge.value),
          wineOnlineSalesEnabled: false
        };
        const res = svc.saveSiteSettings(candidate);
        if (!res.ok) {
          showMsg(false, 'Save rejected: ' + res.error);
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
            title: 'Save rejected',
            message: res.error
          });
          return;
        }
        renderUI(res.settings);
        showMsg(true, 'Settings saved and verified successfully.');
        if (window.THE_SPACE_ADMIN_UI) {
          window.THE_SPACE_ADMIN_UI.showSuccess({
            title: 'Saved successfully',
            message: 'Website settings have been saved and verified.',
            details: [{
                label: 'Wine Mode',
                value: res.settings.wineEnabled ? 'ON' : 'OFF'
              },
              {
                label: 'Wine Events',
                value: res.settings.wineEventsEnabled ? 'ON' : 'OFF'
              },
              {
                label: 'Minimum Age',
                value: res.settings.wineMinimumAge
              }
            ]
          });
        }
      });

      document.getElementById('reset-settings-btn').addEventListener('click', async () => {
        const ok = window.THE_SPACE_ADMIN_UI ?
          await window.THE_SPACE_ADMIN_UI.confirm({
            title: 'Reset Website Settings?',
            message: 'Reset Wine Mode and Social Media settings to fail-closed defaults?',
            confirmLabel: 'Reset Defaults',
            cancelLabel: 'Cancel',
            danger: true
          }) :
          true;
        if (!ok) return;
        const def = svc.resetSiteSettings();
        renderUI(def);
        showMsg(true, 'Settings reset to fail-closed defaults.');
        if (window.THE_SPACE_ADMIN_UI) {
          window.THE_SPACE_ADMIN_UI.showSuccess({
            title: 'Settings reset',
            message: 'Settings have been restored to fail-closed defaults.'
          });
        }
      });

      [elFbEnabled, elIgEnabled, elSocialShow].forEach(el => el.addEventListener('change', renderSocialPreview));
      [elFbUrl, elIgUrl].forEach(el => el.addEventListener('input', renderSocialPreview));

      document.getElementById('save-social-btn').addEventListener('click', () => {
        const cur = svc.loadSiteSettings();
        const candidate = {
          ...cur,
          socialMedia: {
            facebook: {
              enabled: elFbEnabled.checked,
              url: elFbUrl.value.trim()
            },
            instagram: {
              enabled: elIgEnabled.checked,
              url: elIgUrl.value.trim()
            },
            showInNewsletter: elSocialShow.checked
          }
        };
        const res = svc.saveSiteSettings(candidate);
        if (!res.ok) {
          showSocialMsg(false, 'Validation error: ' + res.error);
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
            title: 'Validation error',
            message: res.error
          });
          return;
        }
        renderUI(res.settings);
        showSocialMsg(true, 'Social media settings saved and verified successfully.');
        if (window.THE_SPACE_ADMIN_UI) {
          window.THE_SPACE_ADMIN_UI.showSuccess({
            title: 'Saved successfully',
            message: 'Social media settings have been saved and verified.',
            details: [{
                label: 'Facebook',
                value: res.settings.socialMedia.facebook.enabled ? 'ON' : 'OFF'
              },
              {
                label: 'Instagram',
                value: res.settings.socialMedia.instagram.enabled ? 'ON' : 'OFF'
              },
              {
                label: 'Show in Newsletter',
                value: res.settings.socialMedia.showInNewsletter ? 'ON' : 'OFF'
              }
            ]
          });
        }
      });

      [elPmCard, elPmPaypal, elPmStripe, elPmBank].forEach(el => el.addEventListener('change', renderPaymentPreview));
      [elBtBankName, elBtHolder, elBtNumber, elBtBranch, elBtSwift, elBtInstructions].forEach(el => el.addEventListener('input', renderPaymentPreview));

      window.addEventListener('beforeunload', (e) => {
        if (savedPaymentSnapshot && JSON.stringify(getPaymentDraft()) !== savedPaymentSnapshot) {
          e.preventDefault();
          e.returnValue = '';
        }
      });

      document.getElementById('save-payment-btn').addEventListener('click', async () => {
        const saveBtn = document.getElementById('save-payment-btn');
        const draft = getPaymentDraft();
        if (draft.methods.bankTransfer.enabled && !svc.isBankTransferConfigured(draft.bankTransfer)) {
          const proceed = window.THE_SPACE_ADMIN_UI ?
            await window.THE_SPACE_ADMIN_UI.confirm({
              title: 'Bank Transfer Configuration Incomplete',
              message: 'Bank Transfer is enabled, but Bank Name, Account Holder Name, or Account Number is missing. Public checkout will NOT display incomplete bank coordinates and will instruct visitors to await gallery confirmation. Save anyway?',
              confirmLabel: 'Save Anyway',
              cancelLabel: 'Go Back & Complete',
              danger: false
            }) :
            true;
          if (!proceed) {
            showPayMsg(false, 'Configuration Incomplete: Enter Bank Name, Account Holder Name, and Account Number or confirm saving as contact-only.');
            return;
          }
        }

        if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.setSaving(saveBtn, true, 'Saving...');
        try {
          const cur = svc.loadSiteSettings();
          const res = svc.saveSiteSettings({
            ...cur,
            payment: draft
          });
          if (!res.ok) {
            showPayMsg(false, 'Save failed: ' + res.error);
            if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
              title: 'Save failed',
              message: res.error
            });
            return;
          }
          renderUI(res.settings);
          const enabledCount = svc.PAYMENT_METHOD_DEFS.filter(d => res.settings.payment.methods[d.settingKey].enabled).length;
          showPayMsg(true, `Payment settings saved and verified (${enabledCount} of 4 enabled).`);
          if (window.THE_SPACE_ADMIN_UI) {
            window.THE_SPACE_ADMIN_UI.showSuccess({
              title: 'Saved successfully',
              message: 'Payment method settings have been saved and verified.',
              details: [{
                  label: 'Enabled Methods',
                  value: `${enabledCount} of 4`
                },
                {
                  label: 'Currency',
                  value: res.settings.payment.currency
                },
                {
                  label: 'Gateway Integration',
                  value: 'Disabled / Locked'
                },
                {
                  label: 'Bank Transfer',
                  value: res.settings.payment.methods.bankTransfer.enabled ? (svc.isBankTransferConfigured(res.settings.payment.bankTransfer) ? 'ON (Configured)' : 'ON (Pending Details)') : 'OFF'
                }
              ]
            });
          }
        } finally {
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.setSaving(saveBtn, false);
        }
      });

      document.getElementById('reset-payment-btn').addEventListener('click', async () => {
        const ok = window.THE_SPACE_ADMIN_UI ?
          await window.THE_SPACE_ADMIN_UI.confirm({
            title: 'Reset Payment Settings?',
            message: 'Restore default 3 payment methods (Card, PayPal, Stripe ON; Bank Transfer OFF) and clear bank account fields? Wine Mode and Social Media settings will be preserved.',
            confirmLabel: 'Reset Payment Defaults',
            cancelLabel: 'Cancel',
            danger: true
          }) :
          true;
        if (!ok) return;
        const res = svc.resetPaymentSettings();
        if (!res.ok) {
          showPayMsg(false, 'Reset failed: ' + res.error);
          if (window.THE_SPACE_ADMIN_UI) window.THE_SPACE_ADMIN_UI.showError({
            title: 'Reset failed',
            message: res.error
          });
          return;
        }
        renderUI(res.settings);
        showPayMsg(true, 'Payment settings reset to defaults (Wine and Social Media settings preserved).');
        if (window.THE_SPACE_ADMIN_UI) {
          window.THE_SPACE_ADMIN_UI.showSuccess({
            title: 'Payment settings reset',
            message: 'Payment methods restored to defaults. Wine Mode and Social Media settings were preserved.'
          });
        }
      });

      renderUI(svc.loadSiteSettings());
    })();
  </script>
  <?php echo view('logout'); ?>
</body>

</html>
