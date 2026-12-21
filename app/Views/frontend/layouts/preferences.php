<div class="vnm-topbar" style="background:#111111;color:#FAF8F3;padding:8px 32px;font-family:'Inter',sans-serif;font-size:11px;letter-spacing:.06em;display:flex;justify-content:space-between;align-items:center;position:relative;z-index:10000;border-bottom:1px solid rgba(255,255,255,0.1);">
      <div style="display:flex;align-items:center;gap:12px;">
        <span>A CULTURAL NETWORK · CHIANG MAI</span>
        <span style="opacity:0.3;">|</span>
        <a href="<?= site_url('shipping-returns') ?>" style="color:#FAF8F3;text-decoration:none;">DELIVERY FEES & SHIPPING</a>
      </div>

      <div style="position:relative;">
        <button id="prefDropdownBtn" type="button" aria-controls="prefDropdownModal" aria-expanded="false" style="background:transparent;border:none;color:#ffffff;font-size:11px;font-family:'Inter',sans-serif;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;padding:4px 0;">
          <span style="font-size:13px;">🚚</span>
          <span id="topPrefDisplay">🇫🇷 FRANCE / INC-VAT / EUR €</span>
          <span id="topPrefArrow" style="font-size:9px;">▲</span>
        </button>

        <!-- Language & Currency Selection Dropdown Box (Matching user image) -->
        <div class="pref-dropdown" id="prefDropdownModal" style="position:absolute;top:100%;right:0;width:min(320px,90vw);max-height:75vh;overflow:auto;box-sizing:border-box;background:#ffffff;color:#111111;box-shadow:0 18px 45px rgba(0,0,0,0.3);border:1px solid #E5E5E5;border-radius:3px;padding:24px;display:none;flex-direction:column;z-index:10001;text-align:left;">

          <div style="margin-bottom:18px;">
            <label style="font-family:'Inter',sans-serif;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#111111;margin-bottom:6px;display:flex;align-items:center;gap:8px;">
              <span>🚚</span> MY DELIVERY COUNTRY
            </label>
            <select id="prefCountrySelect" style="width:100%;border:1px solid #D0D0D0;border-radius:4px;padding:10px 14px;font-size:13px;font-weight:500;font-family:'Inter',sans-serif;background:#ffffff;color:#111111;outline:none;cursor:pointer;">
              <option value="FR" data-flag="🇫🇷" data-currency="EUR">🇫🇷 FRANCE</option>
              <option value="TH" data-flag="🇹🇭" data-currency="THB" selected>🇹🇭 THAILAND</option>
              <option value="US" data-flag="🇺🇸" data-currency="USD">🇺🇸 UNITED STATES</option>
              <option value="GB" data-flag="🇬🇧" data-currency="GBP">🇬🇧 UNITED KINGDOM</option>
              <option value="JP" data-flag="🇯🇵" data-currency="EUR">🇯🇵 JAPAN</option>
              <option value="SG" data-flag="🇸🇬" data-currency="USD">🇸🇬 SINGAPORE</option>
            </select>
          </div>

          <div style="margin-bottom:18px;">
            <label style="font-family:'Inter',sans-serif;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#111111;margin-bottom:6px;display:flex;align-items:center;gap:8px;">
              <span>💬</span> MY LANGUAGE
            </label>
            <select id="prefLangSelect" style="width:100%;border:1px solid #D0D0D0;border-radius:4px;padding:10px 14px;font-size:13px;font-weight:500;font-family:'Inter',sans-serif;background:#ffffff;color:#111111;outline:none;cursor:pointer;">
              <option value="en">🇬🇧 ENGLISH (ENGLISH)</option>
              <option value="th">🇹🇭 ภาษาไทย (THAI)</option>
            </select>
          </div>

          <div style="margin-bottom:18px;">
            <label style="font-family:'Inter',sans-serif;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#111111;margin-bottom:6px;display:flex;align-items:center;gap:8px;">
              <span>👤</span> I AM
            </label>
            <select id="prefBuyerSelect" style="width:100%;border:1px solid #D0D0D0;border-radius:4px;padding:10px 14px;font-size:13px;font-weight:500;font-family:'Inter',sans-serif;background:#ffffff;color:#111111;outline:none;cursor:pointer;">
              <option value="private" selected>PRIVATE</option>
              <option value="professional">PROFESSIONAL (TRADE / B2B)</option>
            </select>
          </div>

          <div style="margin-bottom:18px;">
            <label style="font-family:'Inter',sans-serif;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:#111111;margin-bottom:6px;display:flex;align-items:center;gap:8px;">
              <span>💵</span> MY CURRENCY
            </label>
            <select id="prefCurrencySelect" style="width:100%;border:1px solid #D0D0D0;border-radius:4px;padding:10px 14px;font-size:13px;font-weight:500;font-family:'Inter',sans-serif;background:#ffffff;color:#111111;outline:none;cursor:pointer;">
              <option value="EUR">🇪🇺 EUR €</option>
              <option value="THB" selected>🇹🇭 THB ฿</option>
              <option value="USD">🇺🇸 USD $</option>
              <option value="GBP">🇬🇧 GBP £</option>
            </select>
          </div>

          <button type="button" id="savePreferences" style="width:100%;background:#000000;color:#ffffff;border:none;font-family:'Inter',sans-serif;font-size:13px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;padding:14px;cursor:pointer;border-radius:0;margin-top:10px;transition:background .2s ease;">CONFIRM</button>
        </div>
      </div>
    </div>
<script>
(() => {
  const byId = id => document.getElementById(id);
  const button = byId('prefDropdownBtn');
  const panel = byId('prefDropdownModal');
  const fields = {
    country: byId('prefCountrySelect'), language: byId('prefLangSelect'),
    buyerType: byId('prefBuyerSelect'), currency: byId('prefCurrencySelect')
  };
  const key = 'the_space_user_pref';
  let saved = {country:'FR', language:'en', buyerType:'private', currency:'EUR'};
  try { Object.assign(saved, JSON.parse(localStorage.getItem(key))); } catch {}
  function restore() {
    for (const [name, field] of Object.entries(fields)) {
      if ([...field.options].some(option => option.value === saved[name])) field.value = saved[name];
    }
    const vat = fields.buyerType.value === 'professional' ? 'EX-VAT' : 'INC-VAT';
    const currency = fields.currency.selectedOptions[0].text.replace(/^\S+\s+/, '');
    byId('topPrefDisplay').textContent = fields.country.selectedOptions[0].text + ' / ' + vat + ' / ' + currency;
  }
  function toggle(open) {
    panel.style.display = open ? 'flex' : 'none';
    button.setAttribute('aria-expanded', String(open));
    byId('topPrefArrow').textContent = open ? '▲' : '▼';
    if (open) restore();
  }
  restore();
  button.addEventListener('click', () => toggle(panel.style.display === 'none'));
  byId('savePreferences').addEventListener('click', () => {
    saved = Object.fromEntries(Object.entries(fields).map(([name, field]) => [name, field.value]));
    const country = fields.country.selectedOptions[0];
    saved.countryName = country.text.replace(/^\S+\s+/, '');
    saved.countryFlag = country.dataset.flag;
    try { localStorage.setItem(key, JSON.stringify(saved)); } catch {}
    restore();
    toggle(false);
    button.focus();
  });
  document.addEventListener('click', e => {
    if (!panel.contains(e.target) && !button.contains(e.target)) toggle(false);
  });
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && panel.style.display === 'flex') {
      toggle(false);
      button.focus();
    }
  });
})();
</script>
