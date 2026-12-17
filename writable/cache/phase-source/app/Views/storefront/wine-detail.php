<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Wine Technical Details — The Space Cellar</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* Vins et Millésimes Inspired Product Page Styling */
.vnm-topbar {
  background: #111111;
  color: #FAF8F3;
  padding: 8px 32px;
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  letter-spacing: .06em;
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: relative;
  z-index: 10000;
  border-bottom: 1px solid rgba(255,255,255,0.1);
}
.vnm-topbar a {
  color: #FAF8F3;
  text-decoration: none;
}
.vnm-topbar a:hover {
  text-decoration: underline;
}

/* Preference Dropdown Modal (Matching Screenshot) */
.pref-dropdown {
  position: absolute;
  top: 100%;
  right: 24px;
  width: 320px;
  background: #ffffff;
  color: #111111;
  box-shadow: 0 18px 45px rgba(0,0,0,0.3);
  border: 1px solid #E5E5E5;
  border-radius: 3px;
  padding: 24px;
  display: none;
  flex-direction: column;
  z-index: 10001;
  text-align: left;
}
.pref-field {
  margin-bottom: 18px;
}
.pref-label {
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: #111111;
  margin-bottom: 6px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.pref-select {
  width: 100%;
  border: 1px solid #D0D0D0;
  border-radius: 4px;
  padding: 10px 14px;
  font-size: 13px;
  font-weight: 500;
  font-family: 'Inter', sans-serif;
  background: #ffffff;
  color: #111111;
  outline: none;
  transition: border-color .2s;
  cursor: pointer;
}
.pref-select:focus {
  border-color: #111111;
}
.pref-confirm-btn {
  width: 100%;
  background: #000000;
  color: #ffffff;
  border: none;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: .12em;
  text-transform: uppercase;
  padding: 14px;
  cursor: pointer;
  border-radius: 0;
  margin-top: 10px;
  transition: background .2s ease;
}
.pref-confirm-btn:hover {
  background: #2a2a2a;
}

/* Breadcrumb */
.vnm-breadcrumb {
  padding: 16px 0;
  font-size: 12px;
  color: var(--stone);
  border-bottom: 1px solid var(--border);
  margin-bottom: 32px;
}
.vnm-breadcrumb a {
  color: var(--stone);
  text-decoration: none;
}
.vnm-breadcrumb a:hover {
  color: var(--teak);
}

/* Product Main Container */
.vnm-product-stage {
  display: grid;
  grid-template-columns: 460px 1fr;
  gap: 48px;
  margin-bottom: 64px;
}
@media (max-width: 992px) {
  .vnm-product-stage { grid-template-columns: 1fr; gap: 32px; }
}

/* Left Column: Visuals & Provenance */
.vnm-bottle-gallery {
  background: #FAF8F3;
  border: 1px solid var(--border);
  padding: 36px 24px;
  display: flex;
  flex-direction: column;
  align-items: center;
  position: relative;
}
.vnm-main-bottle-view {
  width: 100%;
  height: 480px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: zoom-in;
  transition: transform .2s ease;
}
.vnm-thumb-strip {
  display: flex;
  gap: 12px;
  margin-top: 24px;
}
.vnm-thumb {
  width: 58px;
  height: 58px;
  border: 1px solid #dcd5c7;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  font-size: 11px;
  color: #777;
  border-radius: 2px;
  transition: border-color .2s;
}
.vnm-thumb.on {
  border-color: #111;
  border-width: 2px;
}

/* Physical Condition Box */
.vnm-condition-box {
  width: 100%;
  background: #ffffff;
  border: 1px solid #e2ddd4;
  padding: 16px;
  margin-top: 20px;
  font-size: 12px;
  line-height: 1.6;
}
.vnm-condition-box b {
  color: var(--ink);
}

/* Right Column: Pricing & Purchase */
.vnm-ref-badge {
  display: inline-block;
  background: #EDE8DF;
  color: #444;
  padding: 3px 8px;
  font-size: 11px;
  letter-spacing: .06em;
  font-weight: 600;
  margin-bottom: 10px;
  border-radius: 2px;
}
.vnm-producer {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  letter-spacing: .15em;
  text-transform: uppercase;
  color: var(--stone);
  font-weight: 700;
  margin-bottom: 6px;
}
.vnm-wine-name {
  font-family: 'Cormorant Garamond', serif;
  font-size: 40px;
  font-weight: 600;
  color: var(--ink);
  line-height: 1.15;
  margin: 0 0 4px 0;
}
.vnm-th-title {
  font-family: 'IBM Plex Sans Thai', sans-serif;
  font-size: 15px;
  color: #666;
  margin-bottom: 18px;
}

/* Critic Scores Strip */
.vnm-critic-scores {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 24px;
}
.vnm-score-badge {
  background: #F4EFE6;
  border: 1px solid #D5C9B8;
  padding: 6px 12px;
  font-size: 12px;
  color: #5A2A1A;
  font-weight: 600;
  border-radius: 2px;
}

/* Pricing Card */
.vnm-pricing-card {
  background: #FAF8F3;
  border: 1px solid #E2DDD4;
  padding: 24px;
  margin-bottom: 24px;
}
.vnm-price-row {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 8px;
}
.vnm-main-price {
  font-family: 'Cormorant Garamond', serif;
  font-size: 38px;
  font-weight: 700;
  color: var(--ink);
  line-height: 1;
}
.vnm-vat-tag {
  font-size: 12px;
  color: var(--stone);
  letter-spacing: .05em;
  margin-left: 6px;
}
.vnm-ex-vat {
  font-size: 13px;
  color: #777;
}
.vnm-stock-status {
  font-size: 12.5px;
  color: #2E7D32;
  font-weight: 600;
  margin: 12px 0 18px 0;
  display: flex;
  align-items: center;
  gap: 6px;
}

/* Quantity & Action Row */
.vnm-action-row {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
}
.vnm-qty-ctrl {
  display: flex;
  border: 1px solid #CCC;
  background: #fff;
}
.vnm-qty-btn {
  width: 38px;
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #333;
}
.vnm-qty-input {
  width: 48px;
  border: none;
  text-align: center;
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  font-weight: 600;
}
.vnm-add-btn {
  flex: 1;
  background: #111111;
  color: #ffffff;
  border: 1px solid #111111;
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  font-weight: 700;
  letter-spacing: .08em;
  text-transform: uppercase;
  padding: 14px 24px;
  cursor: pointer;
  transition: all .2s;
}
.vnm-add-btn:hover {
  background: #8E2B26;
  border-color: #8E2B26;
}

/* Key Attributes Matrix */
.vnm-attributes-matrix {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
  padding-top: 16px;
  border-top: 1px solid #E2DDD4;
}
@media (max-width: 500px) {
  .vnm-attributes-matrix { grid-template-columns: repeat(2, 1fr); }
}
.vnm-attr-pill {
  background: #ffffff;
  border: 1px solid #E2DDD4;
  padding: 8px 10px;
  font-size: 11.5px;
  color: #444;
}
.vnm-attr-pill span {
  display: block;
  font-size: 10px;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: var(--stone);
  margin-bottom: 2px;
}

/* Tabs Navigation */
.vnm-tabs-nav {
  display: flex;
  border-bottom: 2px solid #E2DDD4;
  gap: 32px;
  margin-bottom: 32px;
  overflow-x: auto;
}
.vnm-tab-btn {
  background: transparent;
  border: none;
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
  font-weight: 600;
  color: var(--stone);
  padding: 12px 4px;
  cursor: pointer;
  border-bottom: 3px solid transparent;
  margin-bottom: -2px;
  white-space: nowrap;
  transition: all .2s;
}
.vnm-tab-btn.on {
  color: var(--ink);
  border-bottom-color: var(--teak);
}
.vnm-tab-pane {
  display: none;
}
.vnm-tab-pane.on {
  display: block;
}

/* Tech Table */
.vnm-spec-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13.5px;
  margin-bottom: 32px;
}
.vnm-spec-table tr:nth-child(even) {
  background: #FAF8F3;
}
.vnm-spec-table td {
  padding: 12px 16px;
  border-bottom: 1px solid #E8E2D7;
  vertical-align: top;
}
.vnm-spec-table td:first-child {
  width: 30%;
  font-weight: 600;
  color: #444;
}
.vnm-spec-table td:last-child {
  color: #111;
}

/* Related Wines */
.vnm-related-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  margin-top: 24px;
}
@media (max-width: 800px) {
  .vnm-related-grid { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<!-- Top Bar with Currency & Delivery Switcher (Matching vinsetmillesimes.com screenshot) -->
<div class="vnm-topbar">
  <div style="display:flex;align-items:center;gap:12px;">
    <span>TEMPERATURE-CONTROLLED CELLAR · 14°C</span>
    <span style="opacity:0.3;">|</span>
    <a href="shipping-returns.html">DELIVERY FEES & SECURE SHIPPING</a>
  </div>

  <div style="position:relative;">
    <button id="prefDropdownBtn" onclick="togglePrefDropdown()" style="background:transparent;border:none;color:#ffffff;font-size:11px;font-family:'Inter',sans-serif;font-weight:600;display:inline-flex;align-items:center;gap:6px;cursor:pointer;padding:4px 0;">
      <span style="font-size:13px;">🚚</span> 
      <span id="topPrefDisplay">🇫🇷 FRANCE / INC-VAT / EUR €</span> 
      <span id="topPrefArrow" style="font-size:9px;">▲</span>
    </button>

    <!-- Language & Currency Selection Dropdown Box -->
    <div class="pref-dropdown" id="prefDropdownModal">
      
      <div class="pref-field">
        <label class="pref-label">
          <span>🚚</span> MY DELIVERY COUNTRY
        </label>
        <select class="pref-select" id="prefCountrySelect">
          <option value="FR" data-flag="🇫🇷" data-currency="EUR">🇫🇷 FRANCE</option>
          <option value="TH" data-flag="🇹🇭" data-currency="THB" selected>🇹🇭 THAILAND</option>
          <option value="US" data-flag="🇺🇸" data-currency="USD">🇺🇸 UNITED STATES</option>
          <option value="GB" data-flag="🇬🇧" data-currency="GBP">🇬🇧 UNITED KINGDOM</option>
          <option value="JP" data-flag="🇯🇵" data-currency="EUR">🇯🇵 JAPAN</option>
          <option value="SG" data-flag="🇸🇬" data-currency="USD">🇸🇬 SINGAPORE</option>
        </select>
      </div>

      <div class="pref-field">
        <label class="pref-label">
          <span>💬</span> MY LANGUAGE
        </label>
        <select class="pref-select" id="prefLangSelect">
          <option value="en">🇬🇧 ENGLISH (ENGLISH)</option>
          <option value="th">🇹🇭 ภาษาไทย (THAI)</option>
        </select>
      </div>

      <div class="pref-field">
        <label class="pref-label">
          <span>👤</span> I AM
        </label>
        <select class="pref-select" id="prefBuyerSelect">
          <option value="private" selected>PRIVATE</option>
          <option value="professional">PROFESSIONAL (TRADE / B2B)</option>
        </select>
      </div>

      <div class="pref-field">
        <label class="pref-label">
          <span>💵</span> MY CURRENCY
        </label>
        <select class="pref-select" id="prefCurrencySelect">
          <option value="EUR">🇪🇺 EUR €</option>
          <option value="THB" selected>🇹🇭 THB ฿</option>
          <option value="USD">🇺🇸 USD $</option>
          <option value="GBP">🇬🇧 GBP £</option>
        </select>
      </div>

      <button type="button" class="pref-confirm-btn" onclick="saveUserPreferences()">CONFIRM</button>
    </div>
  </div>
</div>

<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html" class="">The Space</a>
   <a href="spaces.html" class="">Spaces</a>
   <a href="wine.html" class="on">Wine</a>
   <a href="journal.html" class="">Journal</a>
   <a href="artists.html">Artists</a>
   <a href="events.html" class="">Events</a>
   <a href="shop.html" class="">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" style="padding-top:0;">
<div class="wrap">
  
  <!-- Breadcrumb (Vins & Millésimes) -->
  <div class="vnm-breadcrumb" id="wineBreadcrumb">
    <a href="index.html">Home</a> &gt; <a href="wine.html">Wine Cellar</a> &gt; <span id="bcRegion">Region</span> &gt; <span id="bcProducer">Producer</span> &gt; <strong id="bcTitle" style="color:var(--ink);">Wine Title</strong>
  </div>

  <!-- Main Product Stage (2 Columns) -->
  <div class="vnm-product-stage">
    
    <!-- Left Column: Visuals & Provenance Verification -->
    <div>
      <div class="vnm-bottle-gallery">
        <div class="vnm-main-bottle-view" id="mainBottleSvg" onclick="openWineFullscreenZoom()"></div>
        <div style="font-size:11px;color:var(--stone);margin-top:10px;cursor:pointer;" onclick="openWineFullscreenZoom()">
          🔍 Click bottle to inspect label & fill level full screen
        </div>

        <div class="vnm-thumb-strip">
          <div class="vnm-thumb on" onclick="switchBottleView('main', this)">Front</div>
          <div class="vnm-thumb" onclick="switchBottleView('label', this)">Label</div>
          <div class="vnm-thumb" onclick="switchBottleView('cellar', this)">Cellar</div>
        </div>
      </div>

      <!-- Provenance & Physical Condition (Vins & Millésimes Standard) -->
      <div class="vnm-condition-box">
        <div style="font-weight:700;letter-spacing:.05em;color:var(--teak);text-transform:uppercase;margin-bottom:6px;font-size:11px;">
          ✓ Verified Cellar Provenance (การันตีแหล่งกำเนิดและสภาพขวด)
        </div>
        <table style="width:100%;font-size:12px;">
          <tr><td style="color:#777;padding:3px 0;">Level:</td><td><b id="condLevel">In Neck / High Fill (สมบูรณ์แบบ)</b></td></tr>
          <tr><td style="color:#777;padding:3px 0;">Label:</td><td><b id="condLabel">Original Pristine Condition</b></td></tr>
          <tr><td style="color:#777;padding:3px 0;">Capsule:</td><td><b id="condCapsule">Intact Wax / Foil Seal</b></td></tr>
          <tr><td style="color:#777;padding:3px 0;">Cellar:</td><td><b>Constant 15°C, 70% hygrometry, dark cellar</b></td></tr>
        </table>
      </div>
    </div>

    <!-- Right Column: Specs, Critic Scores, Pricing & Purchasing -->
    <div>
      <span class="vnm-ref-badge" id="wineRef">Ref: WN-133342</span>
      <div class="vnm-producer" id="wineProducer">DOMAINE PIERRE GIRARDIN</div>
      <h1 class="vnm-wine-name" id="wineName">Pierre Girardin Chardonnay "Les Saugettes" 2024</h1>
      <div class="vnm-th-title" id="wineThName">ปิแอร์ ชิราร์แดง ชาร์ดอนเนย์ "เล โซแฌตส์" 2024</div>

      <!-- Critic Scores -->
      <div class="vnm-critic-scores" id="wineScores"></div>

      <!-- Pricing Box -->
      <div class="vnm-pricing-card">
        <div class="vnm-price-row">
          <div>
            <span class="vnm-main-price" id="priceIncVat">€58.00</span>
            <span class="vnm-vat-tag" id="vatStatusLabel">INC-VAT</span>
          </div>
          <div class="vnm-ex-vat" id="priceExVat">ex-VAT: €54.20</div>
        </div>
        
        <div class="vnm-stock-status">
          <span style="font-size:14px;">●</span> 
          <span id="stockStatusText">In stock (Ready for immediate dispatch from Sansai Cellar)</span>
        </div>

        <!-- Quantity & Add to Cart -->
        <div class="vnm-action-row">
          <div class="vnm-qty-ctrl">
            <button type="button" class="vnm-qty-btn" onclick="adjustQty(-1)">−</button>
            <input type="text" class="vnm-qty-input" id="buyQty" value="1" readonly>
            <button type="button" class="vnm-qty-btn" onclick="adjustQty(1)">+</button>
          </div>
          <button type="button" class="vnm-add-btn" id="addToCartBtn" onclick="handleAddWineToCart()">Add to Cart</button>
        </div>

        <div style="display:flex;gap:12px;font-size:12px;">
          <a href="javascript:void(0)" onclick="handleWineEnquiry()" style="color:var(--teak);text-decoration:none;font-weight:600;">✉ Enquire about this bottle</a>
          <span style="color:#ccc;">|</span>
          <a href="javascript:void(0)" onclick="toast('Added to your cellar wishlist')" style="color:#777;text-decoration:none;">♡ Add to wishlist</a>
        </div>
      </div>

      <!-- Quick Specifications Matrix -->
      <div class="vnm-attributes-matrix">
        <div class="vnm-attr-pill">
          <span>Format / Volume</span>
          <b id="attrVolume">75 cl</b>
        </div>
        <div class="vnm-attr-pill">
          <span>Color / Style</span>
          <b id="attrColor">White Wine</b>
        </div>
        <div class="vnm-attr-pill">
          <span>Country</span>
          <b id="attrCountry">France</b>
        </div>
        <div class="vnm-attr-pill">
          <span>Vintage</span>
          <b id="attrVintage">2024</b>
        </div>
        <div class="vnm-attr-pill">
          <span>Alcohol</span>
          <b id="attrAlcohol">13.0% Vol.</b>
        </div>
        <div class="vnm-attr-pill">
          <span>Closure</span>
          <b id="attrClosure">Natural Cork</b>
        </div>
      </div>

    </div>
  </div>

  <!-- Detailed Tabbed Information Section (Vins & Millésimes) -->
  <div style="margin-top:20px;">
    
    <div class="vnm-tabs-nav">
      <button class="vnm-tab-btn on" onclick="switchTab(0, this)">Technical Specifications</button>
      <button class="vnm-tab-btn" onclick="switchTab(1, this)">Domaine & Terroir Story</button>
      <button class="vnm-tab-btn" onclick="switchTab(2, this)">Tasting Notes & Gastronomy</button>
      <button class="vnm-tab-btn" onclick="switchTab(3, this)">Cellar Storage & Delivery</button>
    </div>

    <!-- Tab 1: Specs -->
    <div class="vnm-tab-pane on" id="tab0">
      <table class="vnm-spec-table" id="techSpecTable"></table>
    </div>

    <!-- Tab 2: Domaine -->
    <div class="vnm-tab-pane" id="tab1">
      <div style="background:#FAF8F3;padding:32px;border:1px solid #E2DDD4;line-height:1.75;font-size:15px;color:#333;" id="domaineStory"></div>
    </div>

    <!-- Tab 3: Tasting Notes -->
    <div class="vnm-tab-pane" id="tab2">
      <div class="form-grid-2" style="gap:32px;margin-bottom:0;">
        <div style="background:#fff;border:1px solid #E2DDD4;padding:28px;">
          <h4 style="font-family:'Cormorant Garamond',serif;font-size:22px;margin-bottom:12px;color:var(--teak);">Sensory Analysis (การวิเคราะห์รสสัมผัส)</h4>
          <p id="tastingFull" style="font-size:14.5px;line-height:1.7;color:#444;"></p>
        </div>
        <div style="background:#FAF8F3;border:1px solid #E2DDD4;padding:28px;">
          <h4 style="font-family:'Cormorant Garamond',serif;font-size:22px;margin-bottom:12px;color:var(--teak);">Gastronomy & Pairings (การจับคู่อาหาร)</h4>
          <p id="pairingFull" style="font-size:14.5px;line-height:1.7;color:#444;margin-bottom:16px;"></p>
          <div style="font-size:13px;color:#777;">
            <strong>Serving Advice:</strong> Serve chilled between 11°C – 13°C. Decant 20 minutes prior to tasting in Burgundy Grand Cru stemware.
          </div>
        </div>
      </div>
    </div>

    <!-- Tab 4: Cellar Storage -->
    <div class="vnm-tab-pane" id="tab3">
      <div style="background:#FAF8F3;padding:32px;border:1px solid #E2DDD4;line-height:1.75;font-size:14.5px;color:#444;">
        <h4 style="font-family:'Cormorant Garamond',serif;font-size:24px;margin-bottom:12px;">Cellaring & Preservation Guarantee</h4>
        <p>Every bottle in The Space Cellar is stored under optimal conditions: maintained strictly between 14°C and 16°C with 70% controlled humidity, vibration-free, in total darkness.</p>
        <p style="margin-top:12px;"><strong>Refrigerated Shipping in Thailand:</strong> Orders dispatched to Chiang Mai addresses are hand-delivered in temperature-controlled cool bags. For Bangkok and nationwide shipments, bottles are packed in reinforced, insulated packaging with thermal ice packs and full transit insurance.</p>
      </div>
    </div>

  </div>

  <!-- Related Vintages / Cellar Recommendations -->
  <div style="margin:64px 0 32px 0;border-top:1px solid var(--border);padding-top:40px;">
    <div class="eyebrow">Cellar Recommendations</div>
    <h3 style="font-family:'Cormorant Garamond',serif;font-size:32px;">Other Rare Vintages & Terroirs</h3>
    <div class="vnm-related-grid" id="relatedWinesGrid"></div>
  </div>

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
  <div class="pay-cards"></div>
  <button class="btn" style="width:100%" onclick="window.location.href='checkout.html'">Proceed to Checkout</button>
 </div></div>

<!-- Fullscreen zoom modal for bottle inspection -->
<div id="wineZoomModal" style="position:fixed;inset:0;background:rgba(12,12,12,0.95);z-index:999999;display:none;align-items:center;justify-content:center;cursor:zoom-out;backdrop-filter:blur(4px);" onclick="closeWineFullscreenZoom()">
  <span style="position:fixed;top:20px;right:28px;color:#fff;font-size:36px;cursor:pointer;">&times;</span>
  <div id="zoomSvgContainer" style="max-height:85vh;width:auto;"></div>
  <div style="position:fixed;bottom:24px;color:#aaa;font-size:12px;">Click anywhere to exit high-resolution view</div>
</div>

<!-- footer -->
<footer><div class="wrap">
 <div><div class="brand brand-logo-footer"><img class="site-logo site-logo-footer" src="assets/brand/mainlogo-light.png" alt="The Collected Space — Art and Way of Life"></div><p style="margin-top:16px">A cultural project from Thailand. Space No. 01: Sansai Art Space, Chiang Mai.</p></div>
 <div><h4>Explore</h4><a onclick="go('spaces')">Spaces</a><br><a href="wine.html">Wine</a><br><a onclick="go('journal')">Journal</a><br><a href="artists.html">Artists</a><br><a onclick="go('events')">Events</a><br><a onclick="go('shop')">Shop</a></div>
 <div><h4>Help</h4><a href="terms-of-sale.html">Terms of sale</a><br><a href="shipping-returns.html">Shipping & returns</a><br><a href="privacy-pdpa.html">Privacy (PDPA)</a><br><a href="contact.html">Contact</a></div>
 <div><h4>Newsletter</h4><input class="f" placeholder="Email" style="background:transparent;color:#fff;border-color:#555"><button class="btn ghost" style="color:#fff" onclick="toast('Connect to newsletter service')">Subscribe</button></div>
</div></footer>

<!-- toast -->
<div class="toast" id="toast"></div>

<script src="assets/js/data.js"></script>
<script src="assets/js/main.js"></script>
<script>
// Exchange Rates vs THB Base
const CURRENCIES = {
  EUR: { symbol: '€', rate: 0.0263, label: 'EUR €' },
  THB: { symbol: '฿', rate: 1.0, label: 'THB ฿' },
  USD: { symbol: '$', rate: 0.0286, label: 'USD $' },
  GBP: { symbol: '£', rate: 0.0225, label: 'GBP £' }
};

let userPref = {
  country: 'FR',
  countryName: 'FRANCE',
  countryFlag: '🇫🇷',
  language: 'en',
  buyerType: 'private',
  currency: 'EUR'
};

// Load saved preferences
try {
  const saved = localStorage.getItem('the_space_user_pref');
  if (saved) {
    userPref = Object.assign(userPref, JSON.parse(saved));
  }
} catch (e) {}

function togglePrefDropdown() {
  const modal = document.getElementById('prefDropdownModal');
  const arrow = document.getElementById('topPrefArrow');
  if (!modal) return;
  const isShown = modal.style.display === 'flex';
  modal.style.display = isShown ? 'none' : 'flex';
  if (arrow) arrow.textContent = isShown ? '▼' : '▲';
}

function updateTopPrefDisplay() {
  const display = document.getElementById('topPrefDisplay');
  const vatMode = userPref.buyerType === 'professional' ? 'EX-VAT' : 'INC-VAT';
  if (display) {
    display.textContent = `${userPref.countryFlag} ${userPref.countryName} / ${vatMode} / ${userPref.currency} ${CURRENCIES[userPref.currency]?.symbol || ''}`;
  }
  
  // Set dropdown form values
  if (document.getElementById('prefCountrySelect')) document.getElementById('prefCountrySelect').value = userPref.country;
  if (document.getElementById('prefLangSelect')) document.getElementById('prefLangSelect').value = userPref.language;
  if (document.getElementById('prefBuyerSelect')) document.getElementById('prefBuyerSelect').value = userPref.buyerType;
  if (document.getElementById('prefCurrencySelect')) document.getElementById('prefCurrencySelect').value = userPref.currency;
}

function saveUserPreferences() {
  const countrySel = document.getElementById('prefCountrySelect');
  const selectedOpt = countrySel.options[countrySel.selectedIndex];
  
  userPref.country = countrySel.value;
  userPref.countryName = selectedOpt.text.replace(/^[^\s]+\s*/, '');
  userPref.countryFlag = selectedOpt.getAttribute('data-flag') || '🏳️';
  userPref.language = document.getElementById('prefLangSelect').value;
  userPref.buyerType = document.getElementById('prefBuyerSelect').value;
  userPref.currency = document.getElementById('prefCurrencySelect').value;

  try {
    localStorage.setItem('the_space_user_pref', JSON.stringify(userPref));
  } catch (e) {}

  updateTopPrefDisplay();
  togglePrefDropdown();
  renderWineDetail();
  toast(`Preferences updated: ${userPref.countryName} (${userPref.currency})`);
}

// Close preference dropdown when clicking outside
document.addEventListener('click', function(e) {
  const modal = document.getElementById('prefDropdownModal');
  const btn = document.getElementById('prefDropdownBtn');
  if (modal && btn && !modal.contains(e.target) && !btn.contains(e.target)) {
    modal.style.display = 'none';
    const arrow = document.getElementById('topPrefArrow');
    if (arrow) arrow.textContent = '▼';
  }
});

// SVG Bottle Generator
function getWineSvg(w, heightPx = 420) {
  return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 540" style="height:${heightPx}px;width:auto;display:block;">
  <defs>
    <linearGradient id="glass-${w.id}" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="${w.glassColor1 || '#181210'}" stop-opacity="0.95"/>
      <stop offset="25%" stop-color="${w.glassColor2 || '#38161A'}" stop-opacity="0.88"/>
      <stop offset="50%" stop-color="${w.liquidColor || '#55151D'}" stop-opacity="0.75"/>
      <stop offset="75%" stop-color="${w.glassColor2 || '#38161A'}" stop-opacity="0.88"/>
      <stop offset="100%" stop-color="${w.glassColor1 || '#181210'}" stop-opacity="0.95"/>
    </linearGradient>
    <linearGradient id="sheen-${w.id}" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#ffffff" stop-opacity="0.32"/>
      <stop offset="30%" stop-color="#ffffff" stop-opacity="0.05"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
    </linearGradient>
    <linearGradient id="capsule-${w.id}" x1="0%" y1="0%" x2="100%" y2="0%">
      <stop offset="0%" stop-color="#111111" stop-opacity="0.6"/>
      <stop offset="50%" stop-color="${w.capsuleColor || '#8E2B26'}" stop-opacity="1"/>
      <stop offset="100%" stop-color="#111111" stop-opacity="0.7"/>
    </linearGradient>
    <filter id="shadow-${w.id}" x="-20%" y="-10%" width="140%" height="130%">
      <feDropShadow dx="0" dy="16" stdDeviation="12" flood-color="#2a2018" flood-opacity="0.25"/>
    </filter>
  </defs>

  <g filter="url(#shadow-${w.id})">
    <path d="M 68 478 Q 120 484 172 478 L 172 230 Q 172 170 134 140 L 134 68 L 106 68 L 106 140 Q 68 170 68 230 Z" fill="url(#glass-${w.id})" stroke="#1a1512" stroke-width="1.2"/>
    <path d="M 74 230 L 74 468 Q 78 472 84 472 L 84 230 Q 84 185 106 150 L 106 142 Q 74 180 74 230 Z" fill="url(#sheen-${w.id})"/>
    <path d="M 104 60 L 136 60 L 134 136 L 106 136 Z" fill="url(#capsule-${w.id})" stroke="#222" stroke-width="0.8"/>
    <rect x="102" y="54" width="36" height="8" rx="3" fill="${w.capsuleColor || '#8E2B26'}" stroke="#111" stroke-width="0.8"/>
    
    <rect x="76" y="240" width="88" height="152" rx="2" fill="${w.labelBg || '#F8F4EC'}" stroke="${w.labelBorder || '#C0B3A0'}" stroke-width="1"/>
    <rect x="80" y="244" width="80" height="144" rx="1" fill="none" stroke="${w.labelBorder || '#C0B3A0'}" stroke-width="0.5" stroke-dasharray="3,2"/>
    
    <circle cx="120" cy="262" r="6" fill="none" stroke="#8E2B26" stroke-width="0.7"/>
    <text x="120" y="264.5" font-family="'Cormorant Garamond', serif" font-size="7" font-weight="bold" fill="#8E2B26" text-anchor="middle">S</text>
    <text x="120" y="278" font-family="'Inter', sans-serif" font-size="5.2" font-weight="700" letter-spacing="1" fill="#333" text-anchor="middle">${w.producer.toUpperCase()}</text>
    <line x1="94" y1="284" x2="146" y2="284" stroke="#8E2B26" stroke-width="0.5"/>
    <text x="120" y="299" font-family="'Cormorant Garamond', serif" font-size="8" font-style="italic" font-weight="bold" fill="#1A1816" text-anchor="middle">${w.name.substring(0, 22)}</text>
    ${w.name.length > 22 ? `<text x="120" y="309" font-family="'Cormorant Garamond', serif" font-size="7.2" font-style="italic" fill="#1A1816" text-anchor="middle">${w.name.substring(22, 45)}</text>` : ''}
    <text x="120" y="${w.name.length > 22 ? 324 : 316}" font-family="'Cormorant Garamond', serif" font-size="8.8" font-weight="bold" fill="#8E2B26" text-anchor="middle">${w.vintage}</text>
    <text x="120" y="${w.name.length > 22 ? 337 : 329}" font-family="'Inter', sans-serif" font-size="4" letter-spacing="0.4" fill="#555" text-anchor="middle">${w.regionSummary || 'AUTHENTIC TERROIR'}</text>
    <text x="120" y="${w.name.length > 22 ? 346 : 338}" font-family="'Inter', sans-serif" font-size="3.6" fill="#777" text-anchor="middle">ESTATE BOTTLED · THE SPACE</text>
    <text x="86" y="378" font-family="'Inter', sans-serif" font-size="3.8" fill="#888">750 ML</text>
    <text x="154" y="378" font-family="'Inter', sans-serif" font-size="3.8" fill="#888" text-anchor="end">${w.alcohol || '13.0% Vol.'}</text>
  </g>
</svg>`;
}

// Current active wine object
let currentWine = null;

function getCurrentWine() {
  const urlParams = new URLSearchParams(window.location.search);
  const wineId = urlParams.get('id') || 'PG-01'; // Default to Pierre Girardin as requested
  return wines.find(x => x.id === wineId) || wines[0];
}

function formatPriceByPref(thbPrice) {
  const curr = CURRENCIES[userPref.currency] || CURRENCIES.EUR;
  const rate = curr.rate;
  const sym = curr.symbol;
  
  const incVatConverted = thbPrice * rate;
  const exVatConverted = (thbPrice / 1.07) * rate;

  if (userPref.currency === 'THB') {
    return {
      incVatStr: '฿' + Math.round(incVatConverted).toLocaleString(),
      exVatStr: 'ex-VAT: ฿' + Math.round(exVatConverted).toLocaleString()
    };
  } else {
    return {
      incVatStr: sym + incVatConverted.toFixed(2),
      exVatStr: 'ex-VAT: ' + sym + exVatConverted.toFixed(2)
    };
  }
}

function renderWineDetail() {
  currentWine = getCurrentWine();
  if (!currentWine) return;

  const w = currentWine;

  // Breadcrumbs
  $('bcRegion').textContent = w.regionSummary || w.region;
  $('bcProducer').textContent = w.producer;
  $('bcTitle').textContent = w.name;

  // Main visual
  $('mainBottleSvg').innerHTML = getWineSvg(w, 440);

  // Provenance metrics
  $('condLevel').textContent = w.fillLevel || 'High Fill / In Neck (Parfait)';
  $('condLabel').textContent = w.labelCondition || 'Original Pristine Condition';
  $('condCapsule').textContent = w.capsuleCondition || 'Intact Wax / Foil Seal';

  // Titles & Ref
  $('wineRef').textContent = `Ref: ${w.ref || w.id}`;
  $('wineProducer').textContent = w.producer.toUpperCase();
  $('wineName').textContent = w.name;
  $('wineThName').textContent = w.th;

  // Critic scores
  const scores = (w.criticScore || '93 pts Jasper Morris MW · 92 pts Burghound · 94 pts Asian Wine Review').split('·');
  $('wineScores').innerHTML = scores.map(s => `<span class="vnm-score-badge">★ ${s.trim()}</span>`).join('');

  // Pricing
  const priceObj = formatPriceByPref(w.price);
  $('priceIncVat').textContent = priceObj.incVatStr;
  $('priceExVat').textContent = priceObj.exVatStr;

  // Stock
  const inStockQty = w.inStock || 6;
  $('stockStatusText').textContent = `In stock (${inStockQty} bottles remaining in Sansai cellar)`;

  // Quick matrix
  $('attrVolume').textContent = '75 cl';
  $('attrColor').textContent = w.type;
  $('attrCountry').textContent = w.regionKey?.includes('france') ? 'France' : 'Thailand';
  $('attrVintage').textContent = w.vintage;
  $('attrAlcohol').textContent = w.alcohol;
  $('attrClosure').textContent = 'Natural Cork';

  // Technical Specs Table (Vins & Millésimes Standard)
  $('techSpecTable').innerHTML = [
    ['Product Reference', w.ref || w.id],
    ['Estate / Producer', w.producer],
    ['Appellation / Region', w.region],
    ['Vintage Year', w.vintage],
    ['Color / Wine Type', w.type],
    ['Grape Varieties / Blend', w.grapes],
    ['Terroir, Geology & Elevation', w.terroir],
    ['Viticulture & Farming', w.farming],
    ['Harvest Method', '100% Manual Hand-Harvest in small crates at dawn'],
    ['Vinification & Yeasts', w.winemaking],
    ['Alcohol by Volume', w.alcohol],
    ['Optimal Drinking Window', `${parseInt(w.vintage) + 1} – ${parseInt(w.vintage) + 12}`],
    ['Recommended Glassware', w.glassware || 'Burgundy Grand Cru glass']
  ].map(r => `<tr><td>${r[0]}</td><td>${r[1]}</td></tr>`).join('');

  // Domaine Story
  $('domaineStory').innerHTML = `
    <h3 style="font-family:'Cormorant Garamond',serif;font-size:26px;margin-bottom:12px;">About ${w.producer}</h3>
    <p><strong>${w.producer}</strong> represents a benchmark of purity, artisanal precision, and uncompromising terroir expression. Located in ${w.region}, every parcel is farmed with the utmost respect for living soils and natural biodiversity.</p>
    <p style="margin-top:14px;"><em>“Our objective is not to impose a winemaking signature, but rather to translate the geological tension, climate, and purity of each parcel directly into the glass.”</em></p>
    <p style="margin-top:14px;">Grapes are rigorously sorted by hand, vinified with native indigenous yeasts without synthetic additions, and aged in bespoke temperature-controlled cellars before bottling without fining.</p>
  `;

  // Tasting & Pairings
  $('tastingFull').textContent = w.tastingNotes;
  $('pairingFull').innerHTML = `<strong>Northern Gastronomy Pairing:</strong> ${w.pairing}`;

  // Related Wines
  renderRelatedWines(w.id);
}

function renderRelatedWines(currentId) {
  const container = $('relatedWinesGrid');
  if (!container) return;

  const others = wines.filter(x => x.id !== currentId).slice(0, 3);
  container.innerHTML = others.map(w => {
    const p = formatPriceByPref(w.price);
    return `
      <div style="background:#fff;border:1px solid #E2DDD4;padding:20px;display:flex;flex-direction:column;cursor:pointer;" onclick="window.location.href='wine-detail.html?id=${w.id}'">
        <div style="background:#FAF8F3;height:200px;display:flex;align-items:center;justify-content:center;margin-bottom:14px;">
          ${getWineSvg(w, 180)}
        </div>
        <div style="font-size:11px;text-transform:uppercase;letter-spacing:.08em;color:var(--stone);margin-bottom:4px;">${w.producer}</div>
        <h4 style="font-family:'Cormorant Garamond',serif;font-size:20px;margin:0 0 6px 0;line-height:1.2;">${w.name}</h4>
        <div style="font-size:12px;color:#777;margin-bottom:12px;">${w.type} · ${w.vintage}</div>
        <div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;border-top:1px solid #eee;padding-top:10px;">
          <b style="font-family:'Cormorant Garamond',serif;font-size:20px;">${p.incVatStr}</b>
          <span style="font-size:12px;color:var(--teak);font-weight:600;">View Sheet →</span>
        </div>
      </div>
    `;
  }).join('');
}

function switchTab(index, btn) {
  document.querySelectorAll('.vnm-tab-btn').forEach(b => b.classList.remove('on'));
  document.querySelectorAll('.vnm-tab-pane').forEach(p => p.classList.remove('on'));
  btn.classList.add('on');
  $('tab' + index).classList.add('on');
}

function switchBottleView(view, thumb) {
  document.querySelectorAll('.vnm-thumb').forEach(t => t.classList.remove('on'));
  thumb.classList.add('on');
  if (view === 'main') {
    $('mainBottleSvg').innerHTML = getWineSvg(currentWine, 440);
  } else if (view === 'label') {
    $('mainBottleSvg').innerHTML = `
      <div style="background:${currentWine.labelBg || '#FAF6EE'};border:2px solid ${currentWine.labelBorder || '#C5B8A5'};padding:36px;width:240px;box-shadow:0 12px 28px rgba(0,0,0,0.15);text-align:center;">
        <div style="font-family:'Inter',sans-serif;font-size:11px;letter-spacing:2px;font-weight:700;color:#333;margin-bottom:10px;">${currentWine.producer.toUpperCase()}</div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:24px;font-style:italic;font-weight:700;line-height:1.2;margin-bottom:8px;">${currentWine.name}</div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:700;color:#8E2B26;margin-bottom:8px;">${currentWine.vintage}</div>
        <div style="font-family:'Inter',sans-serif;font-size:9px;letter-spacing:1px;color:#555;">${currentWine.regionSummary || 'TERROIR SELECTION'}</div>
        <div style="margin-top:16px;font-size:9px;color:#888;">750 ML · ${currentWine.alcohol}</div>
      </div>
    `;
  } else if (view === 'cellar') {
    $('mainBottleSvg').innerHTML = `
      <div style="background:#1C1917;color:#FAF8F3;padding:28px;border-radius:2px;width:260px;text-align:center;box-shadow:0 12px 28px rgba(0,0,0,0.3);">
        <div style="font-size:28px;margin-bottom:8px;">🍷</div>
        <div style="font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;margin-bottom:6px;">Sansai Art Space Cellar</div>
        <div style="font-size:12px;color:#A8A29E;line-height:1.5;">Stored at 15.2°C · 72% Humidity<br>Cellar Rack: B-04 / Private Reserve</div>
      </div>
    `;
  }
}

function adjustQty(delta) {
  const input = $('buyQty');
  let val = parseInt(input.value) || 1;
  val = Math.max(1, Math.min(12, val + delta));
  input.value = val;
}

function handleAddWineToCart() {
  if (!currentWine) return;
  const qty = parseInt($('buyQty').value) || 1;

  for (let i = 0; i < qty; i++) {
    cart.push({
      id: `${currentWine.id}-${Date.now()}-${i}`,
      t: `${currentWine.producer} - ${currentWine.name}`,
      s: `${currentWine.type} · 750ml · ${currentWine.vintage}`,
      p: currentWine.price,
      img: 'data:image/svg+xml;utf8,' + encodeURIComponent(getWineSvg(currentWine, 160))
    });
  }

  saveCart();
  upd();
  toggleCart(true);
  toast(`Added ${qty} bottle(s) of ${currentWine.name} to cart`);
}

function handleWineEnquiry() {
  if (!currentWine) return;
  window.location.href = `enquiry.html?id=${encodeURIComponent(currentWine.id)}&topic=${encodeURIComponent('Allocation: ' + currentWine.name + ' (' + currentWine.producer + ')')}`;
}

// Fullscreen Zoom View
function openWineFullscreenZoom() {
  if (!currentWine) return;
  const modal = $('wineZoomModal');
  $('zoomSvgContainer').innerHTML = getWineSvg(currentWine, 580);
  modal.style.display = 'flex';
}

function closeWineFullscreenZoom() {
  $('wineZoomModal').style.display = 'none';
}

// Keydown ESC
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeWineFullscreenZoom();
    const modal = document.getElementById('prefDropdownModal');
    if (modal) modal.style.display = 'none';
  }
});

// Initialize on Load
updateTopPrefDisplay();
renderWineDetail();
</script>
</body>
</html>
