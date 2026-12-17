<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Artwork Enquiry — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html">The Space</a>
   <a href="spaces.html">Spaces</a>
   <a href="wine.html" class="">Wine</a>
   <a href="journal.html">Journal</a>
   <a href="artists.html">Artists</a>
   <a href="events.html">Events</a>
   <a href="shop.html" class="on">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="artwork-enquiry">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="shop.html" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Shop</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">
      
      <!-- Artwork Details Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow" id="enq-art-eyebrow">Original Artwork</div>
        <h2 id="enq-art-title" style="font-size: 38px; margin-bottom: 6px; line-height: 1.15;">Select an artwork</h2>
        <div id="enq-art-th" style="font-size: 16px; color: #6b625b; margin-bottom: 14px;"></div>
        <div id="enq-art-price" style="font-size: 24px; font-weight: 500; color: var(--teak); margin-bottom: 20px;"></div>
        
        <div style="background: var(--paper); padding: 20px; border: 1px solid #ddd5c6; margin-bottom: 24px; text-align: center;" id="enq-art-img-wrap">
          <img id="enq-art-img" style="max-width: 100%; max-height: 420px; object-fit: contain; filter: drop-shadow(0 12px 20px rgba(40,25,15,.25));">
          <div id="enq-art-extra-strip" style="display:none;gap:8px;flex-wrap:wrap;justify-content:center;margin-top:12px;"></div>
        </div>
        
        <div id="enq-art-table-wrap" style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <table style="width: 100%; font-size: 14px; border-collapse: collapse;" id="enq-art-table">
            <!-- Table details filled dynamically -->
          </table>
        </div>

        <div id="enq-art-desc-wrap" style="display:none;border-top: 1px solid #ddd5c6; padding-top: 18px; margin-top: 18px;">
          <div class="eyebrow" style="margin-bottom: 6px;">Artwork Notes</div>
          <p id="enq-art-desc" style="font-size: 14px; color: #5a524c; line-height: 1.6; margin: 0;"></p>
        </div>

        <!-- Artwork Video (Rendered strictly when Artwork Record has a valid video URL) -->
        <div style="display: none; border-top: 1px solid #ddd5c6; padding-top: 24px; margin-top: 24px;" id="enq-video-section">
          <div class="pm-video-header" style="margin-bottom: 12px;">
            <div>
              <div class="eyebrow" id="enq-video-provider" style="margin-bottom: 4px;">Artwork Video</div>
              <h3 id="enq-video-title" style="font-size: 20px; margin: 0; font-weight: 500; display: none;"></h3>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <button type="button" class="btn ghost" id="enq-video-toggle-btn" style="padding: 8px 14px; font-size: 11px;" aria-expanded="false">▶ Watch Video</button>
              <a id="enq-video-link" href="#" target="_blank" rel="noopener noreferrer" class="btn ghost" style="padding: 8px 14px; font-size: 11px;">Open Video ↗</a>
            </div>
          </div>
          <div id="enq-video-slot" style="display: none;"></div>
        </div>

        <div id="enq-guarantee-box" style="background: var(--paper); padding: 18px; border: 1px solid #ddd5c6; margin-top: 24px; font-size: 13px; color: #5a524c; line-height: 1.7;">
          <strong>Gallery Guarantee:</strong> Every original work comes with an official Certificate of Authenticity signed by the artist. Physical viewing available at Sansai Art Space by appointment.
        </div>
      </div>

      <!-- Enquiry Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="enquiry-form-container">
        <div class="eyebrow">Acquisition & Consultation</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Artwork Enquiry</h2>
        <p class="note" style="margin-bottom: 24px;">Please complete the form below. A gallery representative will respond within 24 hours.</p>

        <form id="art-enquiry-form" onsubmit="handleEnquirySubmit(event)">
          <input type="hidden" id="enq-artwork-id" value="">
          <input type="hidden" id="enq-artist-id" value="">
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Selected Artwork</label>
            <select class="f" id="enq-select" onchange="syncArtSelection(this.value)" required>
              <!-- Options populated by JS -->
            </select>
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Nature of Enquiry</label>
            <select class="f" id="enq-type" required>
              <option value="Price & Purchase Terms" selected>Price & Purchase Terms</option>
              <option value="Certificate of Authenticity & Provenance">Certificate of Authenticity & Provenance</option>
              <option value="Insured Shipping & Custom Crating Quote">Insured Shipping & Custom Crating Quote</option>
              <option value="Framing & Conservation Options">Framing & Conservation Options</option>
              <option value="Schedule a Private Gallery Viewing">Schedule a Private Viewing at Sansai Art Space</option>
            </select>
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Collector / Inquirer Full Name</label>
            <input type="text" class="f" id="enq-name" placeholder="First and last name" required>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address</label>
              <input type="email" class="f" id="enq-email" placeholder="name@example.com" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone / LINE ID / WhatsApp</label>
              <input type="tel" class="f" id="enq-phone" placeholder="08x-xxx-xxxx" required>
            </div>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Destination / City</label>
              <input type="text" class="f" id="enq-city" placeholder="e.g. Bangkok, Chiang Mai, Overseas" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Contact Channel</label>
              <select class="f" id="enq-channel">
                <option value="Email" selected>Email</option>
                <option value="LINE">LINE</option>
                <option value="Phone Call">Phone Call</option>
                <option value="WhatsApp">WhatsApp</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Specific Questions or Message (Optional)</label>
            <textarea class="f" id="enq-message" rows="3" style="resize: vertical;" placeholder="Inquire about delivery timeline, custom framing, or payment installments..."></textarea>
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" checked required style="margin-top: 3px;">
              <span>I consent to the processing of my contact details for this inquiry in accordance with the gallery privacy policy.</span>
            </label>
          </div>

          <div style="display: flex; gap: 12px;">
            <button type="submit" class="btn" style="flex: 1; padding: 14px; font-size: 13px;">Submit Enquiry</button>
            <button type="button" class="btn ghost" id="enq-addcart-btn" onclick="addCurrentToCart()">Add to Cart</button>
          </div>
        </form>

        <!-- Confirmation State View -->
        <div id="enquiry-success" style="display: none; padding-top: 10px;">
          <span class="pill" style="border-color: var(--leaf); color: var(--leaf); margin-bottom: 16px;">Enquiry Received</span>
          <h3 style="font-size: 26px; margin-bottom: 12px;">Thank you for your inquiry.</h3>
          <p style="font-size: 15px; color: #5a524c; margin-bottom: 24px;">
            A dedicated gallery curator will review your inquiry and contact you via your preferred channel with full provenance details and acquisition terms.
          </p>
          <div style="background: var(--white); padding: 20px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
            <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Inquiry Reference</div>
            <div id="res-enq-ref" style="font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; color: var(--teak);">ENQ-2026-7731</div>
            <div id="res-enq-summary" style="margin-top: 10px; font-size: 14px;"></div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="shop.html" class="btn ghost">Browse More Works</a>
            <a href="javascript:void(0)" onclick="toggleCart(true)" class="btn">View My Cart</a>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- product modal -->
<div class="modal" id="pm" onclick="if(event.target===this)this.classList.remove('on')"><div class="box">
 <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img id="pmC" style="max-width:100%;max-height:70vh;box-shadow:0 14px 30px rgba(40,25,15,.3);cursor:zoom-in;" onclick="openFullscreenArt()" title="Click to view full screen">
  <div style="font-size:11px;color:var(--stone);margin-top:10px;cursor:pointer;" onclick="openFullscreenArt()">🔍 Click image to view full screen</div>
 </div>
 <div class="r"><span class="x" onclick="pm.classList.remove('on')">×</span>
  <div class="eyebrow">Narongchai Pratummat</div><h2 id="pmT" style="font-size:38px;margin-bottom:8px"></h2><div class="price" id="pmP" style="font-size:20px"></div>
  <table id="pmTb"></table>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
    <button class="btn" id="pmB">Add to cart</button>
    <button class="btn ghost" id="pmEnquireBtn" onclick="if(window.currentOpenArtId){window.location.href='enquiry.html?id='+window.currentOpenArtId;}else{window.location.href='enquiry.html';}">Enquire</button>
    <button class="btn ghost" id="pmVideoBtn" onclick="openCurrentArtVideo()">▶ Watch Video</button>
  </div>
  <p class="note">Shown at Sansai Art Space. View in person by appointment.</p></div></div></div>

<!-- account modal -->
<div class="modal" id="am" onclick="if(event.target===this)this.classList.remove('on')"><div class="box" style="grid-template-columns:1fr;max-width:460px">
 <div class="r"><span class="x" onclick="am.classList.remove('on')">×</span><h3>Your account</h3>
  <div class="tabs"><b class="on" onclick="atab(0,this)">Sign in</b><b onclick="atab(1,this)">Create account</b><b onclick="atab(2,this)">My orders</b></div>
  <div class="at"><input class="f" placeholder="Email"><input class="f" type="password" placeholder="Password"><button class="btn" style="width:100%" onclick="toast('Connect to Shopify customer accounts or Supabase Auth')">Sign in</button><p class="note">Or continue with Google / LINE login.</p></div>
  <div class="at" style="display:none"><input class="f" placeholder="Full name"><input class="f" placeholder="Email"><input class="f" placeholder="Phone"><input class="f" type="password" placeholder="Password"><label style="font-size:13px"><input type="checkbox"> I agree to the Privacy Policy (PDPA) and Terms of Sale</label><br><label style="font-size:13px"><input type="checkbox"> Send me news from The Space (optional)</label><br><br><button class="btn" style="width:100%" onclick="toast('Account creation: backend required')">Create account</button></div>
  <div class="at" style="display:none"><p class="note">Order history, saved addresses, certificates of authenticity and event tickets appear here once signed in.</p></div>
 </div></div></div>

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
 <div><h4>Explore</h4><a href="spaces.html">Spaces</a><br><a href="wine.html">Wine</a><br><a href="journal.html">Journal</a><br><a href="artists.html">Artists</a><br><a href="events.html">Events</a><br><a href="shop.html">Shop</a></div>
 <div><h4>Help</h4><a href="terms-of-sale.html">Terms of sale</a><br><a href="shipping-returns.html">Shipping & returns</a><br><a href="privacy-pdpa.html">Privacy (PDPA)</a><br><a href="contact.html">Contact</a></div>
 <div><h4>Newsletter</h4><input class="f" placeholder="Email" style="background:transparent;color:#fff;border-color:#555"><button class="btn ghost" style="color:#fff" onclick="toast('Connect to newsletter service')">Subscribe</button></div>
</div></footer>

<!-- toast -->
<div class="toast" id="toast"></div>

<script src="assets/js/data.js"></script>
<script src="assets/js/main.js"></script>
<script>
let currentWork = null;
let enqImgSeq = 0;
let activeEnqParsedVideo = null;

function getPublicEnquiryArtworks() {
  const cat = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
  if (!cat) return (typeof works !== 'undefined' ? works : []);
  const artistMap = new Map((cat.artists || []).map(a => [a.id, a]));
  return (cat.artworks || []).filter(w => {
    if (!w || w.published === false) return false;
    const artist = artistMap.get(w.artistId);
    return Boolean(artist && artist.published !== false && !artist.archived);
  });
}

function closeEnquiryVideo() {
  const slot = $('enq-video-slot');
  if (slot) {
    slot.innerHTML = '';
    slot.style.display = 'none';
  }
  const btn = $('enq-video-toggle-btn');
  if (btn) {
    btn.textContent = '▶ Watch Video';
    btn.setAttribute('aria-expanded', 'false');
  }
}

function openEnquiryVideo(parsed, titleText) {
  if (!parsed || !parsed.valid) return;
  const slot = $('enq-video-slot');
  const btn = $('enq-video-toggle-btn');
  if (!slot) return;
  const esc = window.escapeHtml || (s => String(s ?? ''));
  const frameCls = parsed.isVertical ? 'pm-video-frame-vertical' : 'pm-video-frame-16x9';
  slot.innerHTML = `
    <div class="${frameCls}">
      <iframe src="${esc(parsed.embedUrl)}" title="${esc(titleText || 'Artwork Video')}" allow="encrypted-media; picture-in-picture" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
    <div class="note" style="margin-top:8px;">Player opened. If playback is restricted by the provider or offline environment, use the external link above.</div>
  `;
  slot.style.display = 'block';
  if (btn) {
    btn.textContent = 'Hide Video';
    btn.setAttribute('aria-expanded', 'true');
  }
}

function renderUnavailableEnquiryState(requestedId) {
  currentWork = null;
  closeEnquiryVideo();
  if ($('enq-artwork-id')) $('enq-artwork-id').value = '';
  if ($('enq-artist-id')) $('enq-artist-id').value = '';
  $('enq-art-eyebrow').textContent = 'Artwork Unavailable';
  $('enq-art-title').textContent = 'Requested artwork is unavailable';
  if ($('enq-art-th')) { $('enq-art-th').textContent = ''; $('enq-art-th').style.display = 'none'; }
  if ($('enq-art-price')) { $('enq-art-price').textContent = ''; $('enq-art-price').style.display = 'none'; }
  if ($('enq-art-img-wrap')) $('enq-art-img-wrap').style.display = 'none';
  if ($('enq-art-table-wrap')) $('enq-art-table-wrap').style.display = 'none';
  if ($('enq-art-desc-wrap')) $('enq-art-desc-wrap').style.display = 'none';
  if ($('enq-video-section')) $('enq-video-section').style.display = 'none';
  if ($('enq-guarantee-box')) $('enq-guarantee-box').style.display = 'none';
  if ($('enq-addcart-btn')) $('enq-addcart-btn').style.display = 'none';
  if ($('art-enquiry-form')) $('art-enquiry-form').style.display = 'none';

  const card = $('enq-art-eyebrow')?.parentNode;
  if (card && !$('enq-unavailable-notice')) {
    const n = document.createElement('div');
    n.id = 'enq-unavailable-notice';
    n.style.cssText = 'background:#FFEBEE;border:1px solid #EF9A9A;color:#8E2B26;padding:12px 14px;border-radius:4px;font-size:13px;margin-bottom:14px;';
    n.textContent = requestedId
      ? `Artwork "${requestedId}" is currently unavailable or not found.`
      : 'No artworks are currently available for enquiry.';
    const cta = document.createElement('div');
    cta.style.marginTop = '10px';
    cta.innerHTML = '<a href="shop.html" class="btn ghost" style="padding:8px 14px;font-size:11px;">Browse Available Works</a>';
    n.appendChild(cta);
    card.insertBefore(n, card.firstChild);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const select = $('enq-select');
  if (!select) return;

  const catalogWorks = getPublicEnquiryArtworks();
  const esc = window.escapeHtml || (s => String(s ?? ''));

  select.innerHTML = catalogWorks.map(w => `
    <option value="${esc(w.id)}">${esc(w.t)}${w.th ? ' (' + esc(w.th) + ')' : ''} — ${esc(w.artistName || 'The Space Artist')} — ${w.st === 'Available' ? fmt(w.p) : esc(w.st || 'Unavailable')}</option>
  `).join('');

  const params = new URLSearchParams(window.location.search);
  const workId = params.get('id');

  if (workId !== null) {
    const trimmedId = String(workId).trim();
    const found = trimmedId ? catalogWorks.find(w => w.id === trimmedId) : null;
    if (!found) {
      renderUnavailableEnquiryState(trimmedId);
      return;
    }
    select.value = found.id;
    syncArtSelection(found.id);
    return;
  }

  if (!catalogWorks.length) {
    renderUnavailableEnquiryState('');
    return;
  }

  select.value = catalogWorks[0].id;
  syncArtSelection(catalogWorks[0].id);
});

function syncArtSelection(id) {
  const seq = ++enqImgSeq;
  closeEnquiryVideo();
  const catalogWorks = getPublicEnquiryArtworks();
  const w = catalogWorks.find(x => x.id === id);
  if (!w) {
    renderUnavailableEnquiryState(id || '');
    return;
  }
  currentWork = w;
  const catalog = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
  const artistObj = catalog ? (catalog.artists || []).find(a => a.id === w.artistId) : null;
  const artistName = (artistObj && artistObj.name) || w.artistName || 'The Space Artist';
  const artistId = w.artistId || '';
  const esc = window.escapeHtml || (s => String(s ?? ''));

  if ($('enq-artwork-id')) $('enq-artwork-id').value = w.id;
  if ($('enq-artist-id')) $('enq-artist-id').value = artistId;
  if ($('enq-art-img-wrap')) $('enq-art-img-wrap').style.display = '';
  if ($('enq-art-table-wrap')) $('enq-art-table-wrap').style.display = '';
  if ($('enq-guarantee-box')) $('enq-guarantee-box').style.display = '';

  const serStr = String(w.ser || '').trim();
  $('enq-art-eyebrow').textContent = serStr ? `${artistName} · ${serStr}` : artistName;
  $('enq-art-title').textContent = w.t || w.id;

  const thEl = $('enq-art-th');
  const thStr = String(w.th || '').trim();
  if (thEl) {
    thEl.textContent = thStr;
    thEl.style.display = thStr ? '' : 'none';
  }

  const priceEl = $('enq-art-price');
  if (priceEl) {
    priceEl.style.display = '';
    priceEl.innerHTML = w.st === 'Available' ? fmt(w.p) : `<span class="st">${esc(w.st || 'Unavailable')}</span>`;
  }

  const imgEl = $('enq-art-img');
  if (imgEl) {
    const fallbackImg = (w.img && !String(w.img).startsWith('blob:')) ? w.img : (window.MISSING_MEDIA_SVG || '');
    imgEl.src = fallbackImg;
    imgEl.alt = w.t || w.id;
    imgEl.dataset.artId = w.id;
    if (w.mainMediaId && window.THE_SPACE_MEDIA_DB) {
      window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(w.mainMediaId).then(res => {
        if (seq !== enqImgSeq || imgEl.dataset.artId !== w.id) return;
        imgEl.src = (res && res.url) ? res.url : (window.MISSING_MEDIA_SVG || fallbackImg);
      }).catch(() => {
        if (seq === enqImgSeq && imgEl.dataset.artId === w.id) {
          imgEl.src = window.MISSING_MEDIA_SVG || fallbackImg;
        }
      });
    }
  }

  const extraStrip = $('enq-art-extra-strip');
  if (extraStrip) {
    extraStrip.innerHTML = '';
    const pubExtra = (Array.isArray(w.additionalImages) ? w.additionalImages : [])
      .filter(ex => ex && ex.published !== false && ex.mediaId)
      .sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
    if (pubExtra.length && window.THE_SPACE_MEDIA_DB && imgEl) {
      extraStrip.style.display = 'flex';
      const addThumb = (label, srcUrl, mediaId) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.title = label || 'View image';
        btn.style.cssText = 'width:52px;height:52px;padding:2px;border:1px solid #cfc5b3;background:#fff;border-radius:3px;cursor:pointer;';
        const th = document.createElement('img');
        th.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
        th.alt = label || w.t;
        if (srcUrl) th.src = srcUrl;
        btn.appendChild(th);
        btn.onclick = () => { if (th.src) imgEl.src = th.src; };
        extraStrip.appendChild(btn);
        if (mediaId) {
          window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(mediaId).then(r => {
            if (seq !== enqImgSeq || !th.isConnected) return;
            th.src = (r && r.url) ? r.url : (window.MISSING_MEDIA_SVG || '');
          }).catch(() => {
            if (seq === enqImgSeq && th.isConnected) th.src = window.MISSING_MEDIA_SVG || '';
          });
        }
      };
      addThumb('Main image', imgEl.src, w.mainMediaId || null);
      pubExtra.forEach(ex => addThumb(ex.role || 'Additional image', '', ex.mediaId));
    } else {
      extraStrip.style.display = 'none';
    }
  }

  const rows = [
    ['Artist', artistName],
    ['Original Title', w.th],
    ['Series', w.ser],
    ['Medium', w.tech],
    ['Dimensions', w.s],
    ['Year', w.y],
    ['Status', w.st],
    ['Location', 'Sansai Art Space, Chiang Mai'],
    ['Reference No.', w.id]
  ].filter(r => r[1] !== undefined && r[1] !== null && String(r[1]).trim() !== '');
  $('enq-art-table').innerHTML = rows.map(r => `<tr><td style="padding: 7px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone); width: 38%;">${esc(r[0])}</td><td style="padding: 7px 0; border-bottom: 1px solid #ddd5c6; font-weight: 500;">${esc(r[1])}</td></tr>`).join('');

  const descWrap = $('enq-art-desc-wrap');
  const descEl = $('enq-art-desc');
  const descStr = String(w.desc || '').trim();
  if (descWrap && descEl) {
    if (descStr) {
      descEl.textContent = descStr;
      descWrap.style.display = 'block';
    } else {
      descEl.textContent = '';
      descWrap.style.display = 'none';
    }
  }

  const videoSec = $('enq-video-section');
  const rawVideo = w.video ? String(w.video).trim() : '';
  const parsedVideo = (rawVideo && window.THE_SPACE_VIDEO_SERVICE)
    ? window.THE_SPACE_VIDEO_SERVICE.parseVideoUrl(rawVideo)
    : { valid: false };
  activeEnqParsedVideo = (parsedVideo && parsedVideo.valid) ? parsedVideo : null;

  if (videoSec) {
    if (activeEnqParsedVideo) {
      const vTitle = String(w.videoTitle || '').trim();
      if ($('enq-video-provider')) $('enq-video-provider').textContent = `Artwork Video · ${activeEnqParsedVideo.provider.toUpperCase()}`;
      if ($('enq-video-title')) {
        $('enq-video-title').textContent = vTitle;
        $('enq-video-title').style.display = vTitle ? 'block' : 'none';
      }
      if ($('enq-video-link')) {
        $('enq-video-link').href = activeEnqParsedVideo.watchUrl;
        $('enq-video-link').textContent = `Open on ${activeEnqParsedVideo.provider} ↗`;
      }
      const toggleBtn = $('enq-video-toggle-btn');
      if (toggleBtn) {
        toggleBtn.onclick = () => {
          const slot = $('enq-video-slot');
          if (slot && slot.style.display !== 'none' && slot.querySelector('iframe')) {
            closeEnquiryVideo();
          } else {
            openEnquiryVideo(activeEnqParsedVideo, vTitle || `${w.t || 'Artwork'} — Video`);
          }
        };
      }
      videoSec.style.display = 'block';
    } else {
      videoSec.style.display = 'none';
    }
  }

  const addBtn = $('enq-addcart-btn');
  if (addBtn) {
    const canBuy = typeof window.isArtworkCartEligible === 'function'
      ? window.isArtworkCartEligible(w, catalog)
      : (w.st === 'Available' && w.showInShop !== false && w.published !== false);
    addBtn.style.display = canBuy ? 'inline-block' : 'none';
    addBtn.disabled = !canBuy;
  }
}

function addCurrentToCart() {
  if (!currentWork) return;
  if (typeof window.addArtworkToCart === 'function') {
    if (!window.addArtworkToCart(currentWork.id)) return;
    toggleCart(true);
  }
}

async function handleEnquirySubmit(e) {
  e.preventDefault();
  if (!currentWork) return;

  const enqType = $('enq-type').value;
  const name = $('enq-name').value;
  const email = $('enq-email').value;
  const phone = $('enq-phone').value;
  const channel = $('enq-channel').value;
  const city = $('enq-city').value;
  const message = $('enq-message') ? $('enq-message').value : '';

  const esc = window.escapeHtml || (s => String(s ?? ''));
  const artistName = currentWork.artistName || 'The Space Artist';
  const artistId = currentWork.artistId || '';
  let refCode = 'ENQ-' + String(Date.now()).slice(-6);

  if (window.THE_SPACE_ORDER_SERVICE) {
    try {
      const saved = await window.THE_SPACE_ORDER_SERVICE.createEnquiry({
        artworkId: currentWork.id,
        artistId,
        artistName,
        artworkTitle: currentWork.t,
        type: enqType,
        name, email, phone, channel, city, message
      });
      if (saved && saved.enquiryId) refCode = saved.enquiryId;
    } catch (err) {
      if (typeof toast === 'function') toast(err.message || 'Unable to save enquiry.');
      return;
    }
  }

  $('res-enq-ref').textContent = refCode;
  $('res-enq-summary').innerHTML = `
    <strong>${esc(currentWork.t)}</strong> (${esc(currentWork.id)}) · Artist: <strong>${esc(artistName)}</strong> (${esc(artistId)})<br>
    Inquiry: ${esc(enqType)}<br>
    Collector: ${esc(name)} (${esc(city)})<br>
    Contact: ${esc(email)} · ${esc(phone)} via <strong>${esc(channel)}</strong>
  `;

  $('art-enquiry-form').style.display = 'none';
  $('enquiry-success').style.display = 'block';
  window.scrollTo({ top: $('enquiry-form-container').offsetTop - 80, behavior: 'smooth' });
}
</script>
</body>
</html>
