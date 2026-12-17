<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Wine Portfolio & Cellar — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
/* Kermit Lynch Wine Merchant Inspired Styling */
.wine-hero {
  padding: 64px 0 36px 0;
  border-bottom: 1px solid var(--border);
}
.kl-quote {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
  font-style: italic;
  color: var(--ink);
  line-height: 1.5;
  max-width: 820px;
  margin: 18px 0 12px 0;
}
.kl-lead {
  font-family: 'Inter', sans-serif;
  font-size: 15px;
  color: #555;
  line-height: 1.6;
  max-width: 820px;
}
.wine-toolbar {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin: 28px 0 36px 0;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--border);
}
.wine-controls {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
}
.wine-controls > * {
  min-width: 0;
  max-width: 100%;
}
.wine-controls select.f {
  max-width: 100%;
  min-width: 0;
}
.wine-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 32px;
  margin-bottom: 64px;
}
@media (max-width: 992px) {
  .wine-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
  .wine-grid { grid-template-columns: 1fr; }
  .wine-controls > div { width: 100%; flex-wrap: wrap; }
  #terroirFilter, #sortFilter { flex: 1 1 180px; width: auto !important; max-width: 100%; min-width: 0; }
}
.wine-modal-box { max-width: 880px; grid-template-columns: 360px 1fr; }
@media (max-width: 760px) {
  .wine-modal-box { grid-template-columns: 1fr; }
}

.wine-card {
  background: #ffffff;
  border: 1px solid var(--border);
  padding: 24px;
  display: flex;
  flex-direction: column;
  transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  position: relative;
}
.wine-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 16px 36px rgba(40,25,15,0.08);
  border-color: #c5b8a5;
}
.wine-card-img-wrap {
  width: 100%;
  height: 290px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #FAF8F3;
  margin-bottom: 20px;
  padding: 16px;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}
.wine-card-img-wrap svg {
  max-height: 260px;
  width: auto;
  transition: transform .3s ease;
}
.wine-card:hover .wine-card-img-wrap svg {
  transform: scale(1.05);
}
.wine-badge {
  position: absolute;
  top: 12px;
  right: 12px;
  background: rgba(255,255,255,0.92);
  border: 1px solid #dcd5c7;
  padding: 4px 8px;
  font-size: 10px;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--teak);
  font-weight: 600;
  border-radius: 2px;
}
.wine-producer {
  font-family: 'Inter', sans-serif;
  font-size: 11px;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: var(--stone);
  font-weight: 600;
  margin-bottom: 6px;
}
.wine-title {
  font-family: 'Cormorant Garamond', serif;
  font-size: 24px;
  font-weight: 600;
  color: var(--ink);
  line-height: 1.25;
  margin: 0 0 4px 0;
  cursor: pointer;
}
.wine-title:hover {
  color: var(--teak);
}
.wine-th-title {
  font-family: 'IBM Plex Sans Thai', sans-serif;
  font-size: 13px;
  color: #777;
  margin-bottom: 8px;
}
.wine-meta {
  font-family: 'Inter', sans-serif;
  font-size: 13px;
  color: #444;
  line-height: 1.45;
  margin-bottom: 12px;
}
.wine-tasting-snippet {
  font-size: 13px;
  color: #666;
  line-height: 1.5;
  margin-bottom: 18px;
  flex-grow: 1;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.wine-card-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 14px;
  border-top: 1px solid #f0eae1;
}
.wine-price {
  font-family: 'Cormorant Garamond', serif;
  font-size: 22px;
  font-weight: 600;
  color: var(--ink);
}

/* Kermit Lynch Tech Sheet Modal */
.kl-tech-table {
  width: 100%;
  border-collapse: collapse;
  margin: 16px 0 20px 0;
  font-size: 13px;
}
.kl-tech-table td {
  padding: 8px 10px;
  border-bottom: 1px solid #EDE8DF;
  vertical-align: top;
}
.kl-tech-table td:first-child {
  color: var(--stone);
  width: 32%;
  font-weight: 500;
}
.kl-tech-table td:last-child {
  color: var(--ink);
}
</style>
</head>
<body>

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

<section class="page on" id="wine-page">
<div class="wrap">
  
  <div class="wine-hero">
    <div class="eyebrow">Pillar 02 · Wine as Agriculture & Culture</div>
    <h2 style="font-size:46px;margin:8px 0 14px 0;">Wines of the North & Thai Terroir</h2>
    <div class="kl-quote">“Wine is above all else agriculture — a living reflection of climate, soil, and the people who tend the vines.”</div>
    <p class="kl-lead">
      Inspired by the pioneering philosophy of <strong>Kermit Lynch Wine Merchant</strong>, The Space cellar focuses on small growers, natural practices, and terroir expression. We present an authentic portfolio of Thai viticulture — highlighting high-elevation experimental plots in Chiang Mai and Chiang Rai, Northern micro-wineries, and artisan natural ferments, alongside Thailand’s premier estate-bottled wines.
    </p>
  </div>

  <div class="wine-toolbar">
    <!-- Style Filter Tabs -->
    <div class="filters" id="wineStyleFilters" style="margin:0;"></div>
    
    <!-- Secondary Terroir & Sort Row -->
    <div class="wine-controls">
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <span style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:var(--stone);font-weight:600;">Terroir:</span>
        <select class="f" id="terroirFilter" style="width:auto;padding:8px 14px;font-size:13px;border-color:#dcd5c7;" onchange="applyFilters()">
          <option value="all">All Terroirs (ทุกแหล่งปลูก)</option>
          <option value="chiang-mai">Chiang Mai & Mae On (เชียงใหม่ & แม่ออน)</option>
          <option value="chiang-rai">Chiang Rai & Mae Chan (เชียงราย & แม่จัน)</option>
          <option value="khao-yai">Khao Yai & Asoke Valley (เขาใหญ่)</option>
          <option value="phrae">Phrae Valley (แพร่)</option>
          <option value="france-jura">France (Burgundy & Jura · Pierre Girardin)</option>
        </select>
      </div>

      <div style="display:flex;align-items:center;gap:16px;">
        <span id="wineCount" style="font-size:13px;color:var(--stone);">8 bottles</span>
        <select class="f" id="sortFilter" style="width:auto;padding:8px 14px;font-size:13px;border-color:#dcd5c7;" onchange="applyFilters()">
          <option value="featured">Featured / Cellar Pick</option>
          <option value="price-asc">Price: Low to High</option>
          <option value="price-desc">Price: High to Low</option>
          <option value="vintage-desc">Vintage: Newest to Oldest</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Wine Cards Grid -->
  <div class="wine-grid" id="wineGrid"></div>

  <!-- Sansai Wine Salon Feature Section -->
  <div class="band" style="margin-top:20px;border-radius:4px;">
    <div class="wrap g2" style="align-items:center;">
      <div>
        <div class="eyebrow">The Space Experience</div>
        <h2>Wine in the Garden at Sansai</h2>
        <p class="lead" style="margin:16px 0;">
          Step into our midcentury garden pavilion under ancient rain trees in Sansai, Chiang Mai. Each weekend, we open selected natural and estate bottles paired with Northern artisanal bites.
        </p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:24px;">
          <a class="btn" href="book-visit.html">Book a Wine Tasting Visit</a>
          <a class="btn ghost" href="events.html?cat=Wine">View Wine Programme</a>
        </div>
      </div>
      <div style="background:#FAF8F3;padding:36px;border:1px solid #E2DDD4;border-radius:2px;">
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:26px;margin-bottom:12px;">Cellar Inquiries & Allocations</h3>
        <p style="font-size:14px;color:#555;line-height:1.6;margin-bottom:20px;">
          Are you seeking special vintage bottles, private cellar allocations, or curated tasting menus for private gatherings? Our sommelier and cellar team are pleased to assist.
        </p>
        <button class="btn ghost" style="width:100%;" onclick="window.location.href='enquiry.html?topic=Wine%20Cellar%20Allocation'">Enquire with the Cellar</button>
      </div>
    </div>
  </div>

</div>
</section>


<!-- Kermit Lynch Technical Sheet Modal -->
<div class="modal" id="wineModal" onclick="if(event.target===this)this.classList.remove('on')">
  <div class="box wine-modal-box">
    
    <!-- Left Column: Bottle Display -->
    <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;background:#FAF8F3;padding:32px;position:relative;">
      <div id="wmBottleSvg" style="width:180px;height:420px;display:flex;align-items:center;justify-content:center;"></div>
      <div id="wmBadge" class="pill" style="margin-top:16px;background:#fff;border-color:#C5B8A5;color:var(--teak);"></div>
      <div style="font-size:11px;color:var(--stone);margin-top:8px;">Terroir-Driven · Hand-Harvested</div>
    </div>

    <!-- Right Column: Tech Sheet Info -->
    <div class="r" style="padding:36px;max-height:85vh;overflow-y:auto;">
      <span class="x" onclick="$('wineModal').classList.remove('on')">×</span>
      
      <div class="eyebrow" id="wmProducer" style="letter-spacing:.12em;font-size:12px;"></div>
      <h2 id="wmTitle" style="font-size:32px;margin:4px 0 2px 0;line-height:1.2;"></h2>
      <div id="wmThTitle" style="font-family:'IBM Plex Sans Thai',sans-serif;font-size:14px;color:#777;margin-bottom:14px;"></div>
      
      <div style="display:flex;align-items:baseline;justify-content:space-between;border-bottom:1px solid #EDE8DF;padding-bottom:14px;margin-bottom:14px;">
        <div class="price" id="wmPrice" style="font-size:24px;"></div>
        <div style="font-size:12px;color:#2e7d32;font-weight:600;">● <span id="wmStatus">Available in Cellar</span></div>
      </div>

      <!-- Technical Specifications Table -->
      <h4 style="font-family:'Cormorant Garamond',serif;font-size:20px;margin-bottom:6px;">Technical Sheet (รายละเอียดทางเทคนิค)</h4>
      <table class="kl-tech-table" id="wmTable"></table>

      <!-- Sommelier Tasting Notes -->
      <h4 style="font-family:'Cormorant Garamond',serif;font-size:20px;margin:20px 0 6px 0;">Sommelier Tasting Notes</h4>
      <p id="wmNotes" style="font-size:14px;line-height:1.65;color:#444;background:#FAF8F3;padding:14px;border-left:3px solid var(--teak);margin-bottom:16px;"></p>

      <!-- Culinary Pairings -->
      <h4 style="font-family:'Cormorant Garamond',serif;font-size:20px;margin:16px 0 6px 0;">Northern Gastronomy Pairing</h4>
      <p id="wmPairing" style="font-size:13.5px;line-height:1.55;color:#555;margin-bottom:24px;"></p>

      <!-- Action Buttons -->
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button class="btn" id="wmAddBtn" style="flex:1;">Add to Cellar Cart</button>
        <button class="btn ghost" id="wmEnquireBtn" style="flex:1;">Enquire Allocation</button>
      </div>
      <p class="note" style="margin-top:12px;">Stored in temperature-controlled cellar (15°C) at Sansai Art Space. Insured refrigerated delivery available across Thailand.</p>
    </div>
  </div>
</div>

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
// SVG Bottle Generator matching Kermit Lynch visual elegance
function getWineSvg(w, heightPx = 250) {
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
      <feDropShadow dx="0" dy="14" stdDeviation="10" flood-color="#2a2018" flood-opacity="0.22"/>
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
    <text x="120" y="299" font-family="'Cormorant Garamond', serif" font-size="8.2" font-style="italic" font-weight="bold" fill="#1A1816" text-anchor="middle">${w.name.substring(0, 22)}</text>
    ${w.name.length > 22 ? `<text x="120" y="309" font-family="'Cormorant Garamond', serif" font-size="7.5" font-style="italic" fill="#1A1816" text-anchor="middle">${w.name.substring(22, 45)}</text>` : ''}
    <text x="120" y="${w.name.length > 22 ? 324 : 316}" font-family="'Cormorant Garamond', serif" font-size="8.8" font-weight="bold" fill="#8E2B26" text-anchor="middle">${w.vintage}</text>
    <text x="120" y="${w.name.length > 22 ? 337 : 329}" font-family="'Inter', sans-serif" font-size="4.2" letter-spacing="0.4" fill="#555" text-anchor="middle">${w.regionSummary || 'NORTH THAI TERROIR'}</text>
    <text x="120" y="${w.name.length > 22 ? 346 : 338}" font-family="'Inter', sans-serif" font-size="3.8" fill="#777" text-anchor="middle">ESTATE BOTTLED · THAILAND</text>
    <text x="86" y="378" font-family="'Inter', sans-serif" font-size="3.8" fill="#888">750 ML</text>
    <text x="154" y="378" font-family="'Inter', sans-serif" font-size="3.8" fill="#888" text-anchor="end">${w.alcohol || '13.5% Vol.'}</text>
  </g>
</svg>`;
}

// Convert SVG string to Data URL for Cart compatibility
function getSvgDataUrl(w) {
  const svg = getWineSvg(w, 180);
  return 'data:image/svg+xml;utf8,' + encodeURIComponent(svg);
}

const wineStyles = [
  'All Bottles',
  'Red Wine',
  'White Wine',
  'Rosé',
  'Sparkling & Pet-Nat',
  'Natural & Low-Intervention'
];

let currentStyle = 'All Bottles';

// Initialize Filter Buttons
function initFilters() {
  const container = $('wineStyleFilters');
  if (!container) return;
  container.innerHTML = wineStyles.map((s, i) => `
    <button class="${i === 0 ? 'on' : ''}" onclick="selectStyle('${s}', this)">${s}</button>
  `).join('');
}

function selectStyle(style, btn) {
  currentStyle = style;
  $('wineStyleFilters').querySelectorAll('button').forEach(b => b.classList.remove('on'));
  btn.classList.add('on');
  applyFilters();
}

function applyFilters() {
  const terroir = $('terroirFilter').value;
  const sort = $('sortFilter').value;

  let list = [...wines];

  // Filter by style
  if (currentStyle !== 'All Bottles') {
    list = list.filter(w => w.type === currentStyle);
  }

  // Filter by terroir / region
  if (terroir !== 'all') {
    list = list.filter(w => w.regionKey === terroir);
  }

  // Sort
  if (sort === 'price-asc') {
    list.sort((a, b) => a.price - b.price);
  } else if (sort === 'price-desc') {
    list.sort((a, b) => b.price - a.price);
  } else if (sort === 'vintage-desc') {
    list.sort((a, b) => parseInt(b.vintage) - parseInt(a.vintage));
  }

  renderWineGrid(list);
  $('wineCount').textContent = `${list.length} bottle${list.length === 1 ? '' : 's'}`;
}

function renderWineGrid(list) {
  const grid = $('wineGrid');
  if (!grid) return;

  if (!list.length) {
    grid.innerHTML = '<p class="note" style="grid-column:1/-1;text-align:center;padding:48px;">No wines match the selected terroir and style. Please adjust your filters.</p>';
    return;
  }

  grid.innerHTML = list.map(w => `
    <div class="wine-card">
      <div class="wine-card-img-wrap" onclick="window.location.href='wine-detail.html?id=${w.id}'">
        <span class="wine-badge">${w.badge.split('·')[0].trim()}</span>
        ${getWineSvg(w, 250)}
      </div>

      <div class="wine-producer">${w.producer}</div>
      <h3 class="wine-title" onclick="window.location.href='wine-detail.html?id=${w.id}'"><a href="wine-detail.html?id=${w.id}" style="color:inherit;text-decoration:none;">${w.name}</a></h3>
      <div class="wine-th-title">${w.th}</div>
      
      <div class="wine-meta">
        <strong>${w.type}</strong> · ${w.vintage}<br>
        <span style="color:#666;font-size:12px;">${w.grapes}</span>
      </div>

      <div class="wine-tasting-snippet">
        ${w.tastingNotes}
      </div>

      <div class="wine-card-footer">
        <div>
          <span style="font-size:11px;text-transform:uppercase;color:var(--stone);letter-spacing:.05em;display:block;">Bottle Price</span>
          <div class="wine-price">฿${w.price.toLocaleString()}</div>
        </div>
        <div style="display:flex;gap:8px;">
          <a class="btn ghost" style="padding:8px 14px;font-size:12px;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;" href="wine-detail.html?id=${w.id}">Full Details</a>
          <button class="btn" style="padding:8px 14px;font-size:12px;" onclick="addWineToCart('${w.id}')">Add to Cart</button>
        </div>
      </div>
    </div>
  `).join('');
}

// Open Kermit Lynch Technical Sheet Modal
function openWineModal(id) {
  const w = wines.find(x => x.id === id);
  if (!w || !$('wineModal')) return;

  $('wmBottleSvg').innerHTML = getWineSvg(w, 360);
  $('wmBadge').textContent = w.badge;
  $('wmProducer').textContent = w.producer.toUpperCase();
  $('wmTitle').textContent = w.name;
  $('wmThTitle').textContent = w.th;
  $('wmPrice').textContent = '฿' + w.price.toLocaleString();
  $('wmStatus').textContent = w.st;

  $('wmTable').innerHTML = [
    ['Producer / Estate', w.producer],
    ['Vintage', w.vintage],
    ['Varietal / Blend', w.grapes],
    ['Terroir & Elevation', w.terroir],
    ['Viticulture & Farming', w.farming],
    ['Vinification & Aging', w.winemaking],
    ['Alcohol by Volume', w.alcohol],
    ['Recommended Glassware', w.glassware]
  ].map(r => `<tr><td>${r[0]}</td><td>${r[1]}</td></tr>`).join('');

  $('wmNotes').textContent = w.tastingNotes;
  $('wmPairing').innerHTML = `<strong>Suggested Pairings:</strong> ${w.pairing}`;

  $('wmAddBtn').onclick = () => {
    addWineToCart(w.id);
    $('wineModal').classList.remove('on');
  };

  $('wmEnquireBtn').onclick = () => {
    window.location.href = `wine-detail.html?id=${encodeURIComponent(w.id)}`;
  };

  $('wineModal').classList.add('on');
}

// Add Wine directly into the site's unified persistent cart
function addWineToCart(id) {
  const w = wines.find(x => x.id === id);
  if (!w) return;

  const dataUrl = getSvgDataUrl(w);
  cart.push({
    id: w.id,
    t: `${w.producer} - ${w.name}`,
    s: `${w.type} · 750ml · ${w.vintage}`,
    p: w.price,
    img: dataUrl
  });

  saveCart();
  upd();
  toggleCart(true);
  toast(`Added to cellar cart: ${w.name}`);
}

// Document Ready
initFilters();
applyFilters();
</script>
</body>
</html>
