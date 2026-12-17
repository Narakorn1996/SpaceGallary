<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Checkout & Order Placement — The Space</title>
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

<section class="page on" id="checkout">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="shop.html" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Continue Shopping</a>
    </div>

    <!-- Empty Cart Notice -->
    <div id="checkout-empty" style="display: none; background: var(--white); padding: 50px; text-align: center; border: 1px solid #d9d0bf;">
      <h2 style="font-size: 32px; margin-bottom: 12px;">Your cart is currently empty.</h2>
      <p style="font-size: 16px; color: #5a524c; margin-bottom: 24px;">Please browse our available works and add pieces to your cart to proceed with checkout.</p>
      <a href="shop.html" class="btn">View Available Works</a>
    </div>

    <!-- Main Checkout Grid -->
    <div class="g2" id="checkout-grid" style="align-items: flex-start; gap: 50px;">
      
      <!-- Left: Order Review -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow">Order Summary</div>
        <h2 style="font-size: 34px; margin-bottom: 20px;">Review your selection</h2>
        
        <!-- Cart Items List -->
        <div id="checkout-items" style="margin-bottom: 24px;">
          <!-- Items dynamically populated -->
        </div>

        <!-- Delivery Option -->
        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px; margin-bottom: 20px;">
          <label for="checkout-delivery" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 8px; font-weight: 500;">Delivery &amp; Handover</label>
          <select class="f" id="checkout-delivery" onchange="calculateTotals()">
            <option value="0" selected>Collect at Sansai Art Space (Chiang Mai) — $0.00</option>
            <option value="quote">Insured Fine Art Delivery — Quote on confirmation</option>
            <option value="quote">International Crating &amp; Shipping — Quote on confirmation</option>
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
              <td style="padding: 6px 0; text-align: right; font-weight: 500;" id="co-shipping">$0.00</td>
            </tr>
            <tr>
              <td style="padding: 6px 0; color: var(--stone);">Discount</td>
              <td style="padding: 6px 0; text-align: right; font-weight: 500;" id="co-discount">$0.00</td>
            </tr>
            <tr>
              <td style="padding: 6px 0; color: var(--stone);">Estimated Tax</td>
              <td style="padding: 6px 0; text-align: right; font-weight: 500;" id="co-tax">$0.00</td>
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
          <strong>Fine Art Handling Guarantee:</strong> All pieces are packed in custom museum-grade wooden crating with foam lining. Full transit insurance is provided.
        </div>
      </div>

      <!-- Right: Collector Info & Payment Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="checkout-form-container">
        <div class="eyebrow">Collector Details & Payment</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Complete acquisition</h2>
        <p class="note" style="margin-bottom: 24px;">Please provide the collector and delivery information.</p>

        <form id="order-form" onsubmit="handleOrderSubmit(event)">
          
          <h3 style="font-size: 16px; text-transform: uppercase; letter-spacing: .1em; margin-bottom: 12px; color: var(--teak);">1. Collector Information</h3>
          
          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Full Name (for Certificate of Authenticity)</label>
            <input type="text" class="f" id="order-name" placeholder="First and last name" required>
          </div>

          <div class="form-grid-2" style="margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Email Address</label>
              <input type="email" class="f" id="order-email" placeholder="name@example.com" required>
            </div>
            <div>
              <label style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Phone Number</label>
              <input type="tel" class="f" id="order-phone" placeholder="08x-xxx-xxxx" required>
            </div>
          </div>

          <div id="shipping-address-block" style="margin-bottom: 24px;">
            <label style="display: block; font-size: 11px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 4px; font-weight: 500;">Delivery / Invoicing Address</label>
            <input type="text" class="f" id="order-address" placeholder="Street address, building, unit" required>
            <div class="form-grid-2" style="margin-bottom: 0;">
              <input type="text" class="f" id="order-city" placeholder="City / Province" required>
              <input type="text" class="f" id="order-postcode" placeholder="Postal Code" required>
            </div>
          </div>

          <h3 style="font-size: 16px; text-transform: uppercase; letter-spacing: .1em; margin-bottom: 4px; color: var(--teak);">2. Payment Method</h3>
          <p class="pay-currency-note" style="margin-bottom: 10px;">All prices in USD · Hosted gateway integration pending</p>

          <div class="pay-cards" id="checkout-payment-methods" style="margin-bottom: 16px;"></div>

          <div id="checkout-integration-notice" class="pay-notice" role="status" aria-live="polite" style="display: none; margin-bottom: 16px;">
            Payment integration is not yet enabled.
          </div>

          <div id="checkout-pending-notice" class="pay-notice" role="status" aria-live="polite" style="display: none; margin-bottom: 16px;">
            One or more artworks in your cart are priced on request (pending USD confirmation). Online payment is unavailable for unpriced works.
            <div style="margin-top: 8px;"><a href="enquiry.html" style="color: var(--teak); text-decoration: underline; font-weight: 500;">Enquire about this work →</a></div>
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" checked required style="margin-top: 3px;">
              <span>I agree to the Terms of Sale, Authenticity Protocol, and Privacy Policy (PDPA).</span>
            </label>
          </div>

          <button type="submit" class="btn" id="place-order-btn" style="width: 100%; padding: 15px; font-size: 14px;">SUBMIT PURCHASE REQUEST</button>
        </form>

        <!-- Order Success State -->
        <div id="order-success" style="display: none; padding-top: 10px;">
          <span class="pill" style="border-color: var(--leaf); color: var(--leaf); margin-bottom: 16px;">Purchase Request Recorded</span>
          <h3 style="font-size: 28px; margin-bottom: 12px;">Purchase Request Recorded</h3>
          <p id="order-success-message" style="font-size: 15px; color: #5a524c; margin-bottom: 12px;">Your purchase request has been recorded in this prototype. No payment has been processed.</p>
          <p id="order-prototype-disclaimer" style="font-size: 12px; color: #8E2B26; background: #FFF8E1; border: 1px solid #FFE082; padding: 8px 12px; border-radius: 4px; margin-bottom: 18px;">Prototype Purchase Request — Not an invoice, receipt or proof of payment.</p>
          <div style="background: var(--white); padding: 24px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
            <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Purchase Request Reference</div>
            <div id="res-ord-ref" style="font-family: 'Cormorant Garamond', serif; font-size: 32px; font-weight: 600; color: var(--teak);">ORD-2026-9042</div>
            <div id="res-ord-summary" style="margin-top: 14px; font-size: 14px; line-height: 1.8;"></div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="shop.html" class="btn ghost">Return to Gallery Shop</a>
            <button type="button" class="btn" id="print-purchase-request-btn" onclick="window.print()">Print Purchase Request</button>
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
let currentSubtotal = 0;
let currentShipping = 0;
let grandTotal = 0;

function refreshCheckoutPaymentMethods() {
  const pmContainer = $('checkout-payment-methods');
  if (window.THE_SPACE_SETTINGS_SERVICE) {
    window.THE_SPACE_SETTINGS_SERVICE.syncRuntimePaymentConfig();
  }
  if (pmContainer && typeof renderPaymentMethodCards === 'function') {
    const selectedId = renderPaymentMethodCards(pmContainer, 'order-pm', updatePaymentActionButton);
    updatePaymentActionButton(selectedId);
  } else {
    updatePaymentActionButton(typeof getSelectedPaymentMethod === 'function' ? getSelectedPaymentMethod() : null);
  }
  calculateTotals();
}

document.addEventListener("DOMContentLoaded", () => {
  try {
    const params = new URLSearchParams(window.location.search);
    const pmParam = params.get('pm') || params.get('payment');
    if (pmParam && window.THE_SPACE_PAYMENT_CONFIG) {
      const match = (window.THE_SPACE_PAYMENT_CONFIG.methods || []).find(m => m.enabled && m.id === pmParam);
      if (match && typeof setSelectedPaymentMethod === 'function') {
        setSelectedPaymentMethod(match.id);
      }
    }
  } catch (e) {}
  renderCheckoutItems();
  refreshCheckoutPaymentMethods();
});

window.addEventListener('thespace:settings-updated', () => {
  refreshCheckoutPaymentMethods();
});

function updatePaymentActionButton(methodId) {
  const btn = $('place-order-btn');
  const notice = $('checkout-integration-notice');
  const cfg = window.THE_SPACE_PAYMENT_CONFIG || {};
  const method = (cfg.methods || []).find(m => m.enabled && m.id === methodId);
  if (btn) {
    if (!cfg.integrationEnabled) {
      btn.textContent = method ? 'SUBMIT PURCHASE REQUEST' : 'Payment Unavailable — Contact Gallery';
    } else {
      btn.textContent = method ? method.buttonLabel : 'Payment Unavailable — Contact Gallery';
    }
  }
  if (notice) {
    if (!cfg.integrationEnabled) {
      notice.style.display = 'block';
      if (method) {
        notice.textContent = `Selected preferred payment method: ${method.label}. Prototype mode: submitting records a Purchase Request only — no online payment is processed.`;
      } else {
        notice.textContent = 'Payment integration is not yet enabled. Please contact the gallery to arrange acquisition.';
      }
    } else {
      notice.style.display = 'none';
    }
  }
}

function renderCheckoutItems() {
  const container = $('checkout-items');
  const emptyBox = $('checkout-empty');
  const grid = $('checkout-grid');

  if (!cart || cart.length === 0) {
    if (grid) grid.style.display = 'none';
    if (emptyBox) emptyBox.style.display = 'block';
    return;
  }

  if (grid) grid.style.display = 'grid';
  if (emptyBox) emptyBox.style.display = 'none';

  const catalog = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
  container.innerHTML = cart.map((item, idx) => {
    const artistLabel = (typeof window.resolveCartArtistName === 'function' ? window.resolveCartArtistName(item) : '') || item.artistName || 'Narongchai Pratummat';
    const media = typeof window.resolveCartItemMediaInfo === 'function'
      ? window.resolveCartItemMediaInfo(item)
      : { img: item.img, mainMediaId: null };
    const latestPrice = getEffectiveCartItemPrice(item, catalog);
    const esc = window.escapeHtml || (s => String(s ?? ''));
    return `
    <div style="display: grid; grid-template-columns: 80px 1fr auto; gap: 16px; align-items: center; padding: 14px 0; border-bottom: 1px solid #ddd5c6;">
      <img src="${media.img}" ${media.mainMediaId ? `data-art-media="${esc(media.mainMediaId)}"` : ''} alt="${esc(item.t)}" style="width: 80px; height: 80px; object-fit: contain; background: #fff; border: 1px solid #cfc5b3; padding: 4px;">
      <div>
        <h4 style="font-size: 16px; margin: 0 0 4px; font-weight: 500;">${esc(item.t)}</h4>
        <div style="font-size: 12px; color: var(--stone);">${esc(item.s)}</div>
        <div style="font-size: 11px; color: var(--teak); margin-top: 2px;">Artist: ${esc(artistLabel)}</div>
      </div>
      <div style="text-align: right;">
        <div style="font-weight: 500; font-size: 15px;">${fmtCartItem({ ...item, p: latestPrice })}</div>
        <a style="font-size: 11px; color: #8E2B26; cursor: pointer; text-decoration: underline;" onclick="removeCheckoutItem(${idx})">Remove</a>
      </div>
    </div>
  `;
  }).join('');

  if (typeof window.hydrateCatalogMediaImages === 'function') {
    window.hydrateCatalogMediaImages(container);
  }
  calculateTotals();
}

function removeCheckoutItem(idx) {
  removeFromCart(idx);
  renderCheckoutItems();
}

function getLatestCatalogArtwork(item, catalog) {
  if (!item || !item.id || !catalog || !Array.isArray(catalog.artworks)) return null;
  return catalog.artworks.find(w => w.id === item.id) || null;
}

function getEffectiveCartItemPrice(item, catalog) {
  const art = getLatestCatalogArtwork(item, catalog);
  return art ? art.p : item.p;
}

function getCartAvailabilityState() {
  const catalog = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
  const hasWineInCart = cart.some(i => typeof isWineCartItem === 'function' && isWineCartItem(i));
  const hasUnavailableItem = (catalog && typeof window.isArtworkCartEligible === 'function')
    ? cart.some(i => {
        if (!i.id) return false;
        const art = getLatestCatalogArtwork(i, catalog);
        return !window.isArtworkCartEligible(art, catalog);
      })
    : false;
  const hasPriceChanged = catalog
    ? cart.some(i => {
        const art = getLatestCatalogArtwork(i, catalog);
        return Boolean(art && String(art.p) !== String(i.p));
      })
    : false;
  const effectiveItems = cart.map(i => ({ ...i, p: getEffectiveCartItemPrice(i, catalog) }));
  const hasUnconfirmed = hasUnconfirmedCartPrices(effectiveItems);
  const hasTBC = effectiveItems.some(i => i.p === 'TBC' || i.p === null || i.p === undefined || i.p === '');
  const hasEnabledPaymentMethods = (window.THE_SPACE_PAYMENT_CONFIG?.methods || []).some(m => m.enabled);
  const isShippingQuote = $('checkout-delivery') && $('checkout-delivery').value === 'quote';
  const hasIncompletePrice = hasWineInCart || hasUnavailableItem || hasUnconfirmed || hasTBC;

  let blockReason = 'integration_disabled';
  if (hasUnavailableItem) blockReason = 'artwork_ineligible';
  else if (hasUnconfirmed || hasTBC) blockReason = 'pending_pricing';
  else if (hasPriceChanged) blockReason = 'price_changed';
  else if (isShippingQuote) blockReason = 'shipping_quote';
  else if (!hasEnabledPaymentMethods) blockReason = 'no_payment_methods';

  return {
    catalog,
    effectiveItems,
    hasWineInCart,
    hasUnavailableItem,
    hasPriceChanged,
    hasUnconfirmed,
    hasTBC,
    hasEnabledPaymentMethods,
    isShippingQuote,
    hasIncompletePrice,
    blockReason
  };
}
window.getCartAvailabilityState = getCartAvailabilityState;
window.handleOrderSubmit = handleOrderSubmit;

function calculateTotals() {
  const {
    effectiveItems,
    hasUnavailableItem,
    hasPriceChanged,
    hasUnconfirmed,
    hasTBC,
    hasEnabledPaymentMethods,
    isShippingQuote,
    hasIncompletePrice
  } = getCartAvailabilityState();

  currentSubtotal = !hasIncompletePrice
    ? effectiveItems.reduce((acc, item) => acc + Number(item.p), 0)
    : 0;

  const deliveryVal = $('checkout-delivery').value;
  if (isShippingQuote) {
    currentShipping = 0;
    $('co-shipping').textContent = 'Quote on confirmation';
  } else {
    currentShipping = parseFloat(deliveryVal) || 0;
    $('co-shipping').textContent = currentShipping === 0 ? formatUSD(0) + ' (Complimentary)' : formatUSD(currentShipping);
  }

  if ($('co-discount')) $('co-discount').textContent = formatUSD(0);
  if ($('co-tax')) $('co-tax').textContent = formatUSD(0);

  grandTotal = currentSubtotal + currentShipping;
  const priceLabel = hasUnconfirmed ? 'Pending Pricing' : (hasTBC ? 'Price on request' : null);
  $('co-subtotal').textContent = priceLabel || formatUSD(currentSubtotal);
  if (priceLabel) {
    $('co-total').textContent = priceLabel;
  } else if (isShippingQuote) {
    $('co-total').textContent = formatUSD(currentSubtotal) + ' + Shipping (Quote)';
  } else {
    $('co-total').textContent = formatUSD(grandTotal);
  }

  const isPaymentBlocked = hasIncompletePrice || isShippingQuote || !hasEnabledPaymentMethods;
  const pendingNotice = $('checkout-pending-notice');
  const submitBtn = $('place-order-btn');
  if (pendingNotice) {
    if (hasUnavailableItem) {
      pendingNotice.innerHTML = 'One or more artworks in your cart are no longer available for online acquisition (e.g. Sold, Reserved, or Unpublished). Please remove unavailable items or enquire with the gallery.<div style="margin-top: 8px;"><a href="enquiry.html" style="color: var(--teak); text-decoration: underline; font-weight: 500;">Enquire about this work →</a></div>';
      pendingNotice.style.display = 'block';
    } else if (hasIncompletePrice) {
      pendingNotice.innerHTML = (hasPriceChanged
        ? 'Artwork pricing in the gallery catalogue has been updated to Price on request (TBC). Online payment is unavailable for unpriced works.'
        : 'One or more artworks in your cart are priced on request (pending USD confirmation). Online payment is unavailable for unpriced works.') +
        '<div style="margin-top: 8px;"><a href="enquiry.html" style="color: var(--teak); text-decoration: underline; font-weight: 500;">Enquire about this work →</a></div>';
      pendingNotice.style.display = 'block';
    } else if (hasPriceChanged) {
      pendingNotice.innerHTML = 'Artwork pricing has been updated in the gallery catalogue. Please review the updated USD total below before continuing.';
      pendingNotice.style.display = 'block';
    } else if (isShippingQuote) {
      pendingNotice.innerHTML = 'Shipping and insurance charges are quoted separately in USD prior to order confirmation. Online payment is paused for quote-based delivery.<div style="margin-top: 8px;"><a href="enquiry.html" style="color: var(--teak); text-decoration: underline; font-weight: 500;">Request shipping quote via Enquiry →</a></div>';
      pendingNotice.style.display = 'block';
    } else {
      pendingNotice.style.display = 'none';
    }
  }
  if (submitBtn) {
    submitBtn.disabled = isPaymentBlocked;
    submitBtn.style.opacity = isPaymentBlocked ? '0.55' : '1';
    submitBtn.style.cursor = isPaymentBlocked ? 'not-allowed' : 'pointer';
  }
}

let checkoutIdempotencyKey = 'CHK-' + Date.now().toString(36).toUpperCase() + '-' + Math.random().toString(36).slice(2, 6).toUpperCase();

async function handleOrderSubmit(e) {
  if (e && typeof e.preventDefault === 'function') e.preventDefault();
  if (!cart || cart.length === 0) return { allowed: false, reason: 'empty_cart' };

  const state = getCartAvailabilityState();
  const { catalog, hasIncompletePrice, hasPriceChanged, isShippingQuote, blockReason } = state;

  if (hasPriceChanged && catalog) {
    cart = cart.map(item => {
      const art = getLatestCatalogArtwork(item, catalog);
      return art ? { ...item, p: art.p, currency: art.p === 'TBC' ? 'USD' : (art.currency || item.currency) } : item;
    });
    saveCart();
    renderCheckoutItems();
    const notice = $('checkout-integration-notice');
    const msg = hasIncompletePrice
      ? 'Artwork pricing was updated to Price on request (TBC) in the latest catalogue. Online payment is unavailable.'
      : 'Artwork pricing has changed in the latest catalogue. Please review the updated USD total before continuing.';
    if (notice) {
      notice.textContent = msg;
      notice.style.display = 'block';
    }
    if (typeof toast === 'function') toast(msg);
    return { allowed: false, reason: hasIncompletePrice ? blockReason : 'price_changed' };
  }

  if (hasIncompletePrice || isShippingQuote) {
    calculateTotals();
    const msg = 'Online payment is unavailable until artwork availability, pricing, and shipping are confirmed.';
    const notice = $('checkout-integration-notice');
    if (notice) {
      notice.textContent = msg;
      notice.style.display = 'block';
    }
    if (typeof toast === 'function') toast(msg);
    return { allowed: false, reason: blockReason };
  }

  if (window.THE_SPACE_SETTINGS_SERVICE) {
    window.THE_SPACE_SETTINGS_SERVICE.syncRuntimePaymentConfig();
  }
  const enabledMethods = (window.THE_SPACE_PAYMENT_CONFIG?.methods || []).filter(m => m.enabled);
  const selectedRadio = document.querySelector('input[name="order-pm"]:checked');
  const selectedId = selectedRadio ? selectedRadio.value : null;
  const notice = $('checkout-integration-notice');
  if (!enabledMethods.length || !selectedId || !enabledMethods.some(m => m.id === selectedId)) {
    refreshCheckoutPaymentMethods();
    if (notice) {
      notice.textContent = 'The selected payment method is no longer available. Please select an enabled payment option or contact the gallery.';
      notice.style.display = 'block';
    }
    if (typeof toast === 'function') toast('Selected payment method is unavailable.');
    return { allowed: false, reason: !enabledMethods.length ? 'no_payment_methods' : 'method_disabled' };
  }

  if (window.THE_SPACE_ORDER_SERVICE) {
    const shipVal = $('checkout-delivery') ? $('checkout-delivery').value : '0';
    const shippingMode = shipVal === 'quote' ? 'quote' : 'collect';
    try {
      const res = await window.THE_SPACE_ORDER_SERVICE.createCheckoutOrder({
        idempotencyKey: checkoutIdempotencyKey,
        items: cart,
        paymentMethod: selectedId,
        shippingMode,
        shippingUsd: shippingMode === 'quote' ? 0 : 0,
        buyer: {
          name: $('order-name')?.value || '',
          email: $('order-email')?.value || '',
          phone: $('order-phone')?.value || '',
          address: $('order-address')?.value || '',
          city: $('order-city')?.value || '',
          postcode: $('order-postcode')?.value || ''
        }
      });
      if (!res || !res.ok) {
        const dupMsg = (res && res.error) ? res.error : 'Duplicate purchase request blocked.';
        if (notice) { notice.textContent = dupMsg; notice.style.display = 'block'; }
        if (typeof toast === 'function') toast(dupMsg);
        return { allowed: false, reason: 'duplicate_order' };
      }
      const ord = res.order;
      const orderedIds = new Set(cart.map(c => c.id));
      cart = cart.filter(c => !orderedIds.has(c.id));
      saveCart();
      upd();
      if ($('res-ord-ref')) $('res-ord-ref').textContent = ord.orderId;
      if ($('res-ord-summary')) {
        const esc = window.escapeHtml || (s => String(s ?? ''));
        const bankNote = selectedId === 'bank_transfer'
          ? '<br><span style="color:var(--teak);">Prototype Mode: Bank transfer details will be confirmed by the gallery. Please do not transfer funds based on this preview.</span>'
          : '';
        $('res-ord-summary').innerHTML = `
          <strong>Order Reference:</strong> ${esc(ord.orderId)}<br>
          <strong>Status:</strong> ${esc(ord.orderStatus)} · <strong>Payment Status:</strong> ${esc(ord.paymentStatus)} (No payment processed)<br>
          <strong>Preferred Method:</strong> ${esc(selectedId)} · <strong>Total:</strong> ${window.THE_SPACE_ORDER_SERVICE.formatCents(ord.totalCents)}${bankNote}
        `;
      }
      if ($('order-form')) $('order-form').style.display = 'none';
      if ($('order-success')) $('order-success').style.display = 'block';
      return { allowed: true, prototypeOrderRecorded: true, orderId: ord.orderId };
    } catch (err) {
      const errMsg = err.message || 'Unable to record purchase request. Cart and form details were preserved.';
      if (notice) { notice.textContent = errMsg; notice.style.display = 'block'; }
      if (typeof toast === 'function') toast(errMsg);
      return { allowed: false, reason: 'save_failed' };
    }
  }

  if (!window.THE_SPACE_PAYMENT_CONFIG?.integrationEnabled) {
    const msg = selectedId === 'bank_transfer'
      ? 'Prototype Mode: Bank transfer details will be confirmed by the gallery. Please do not transfer funds based on this preview.'
      : 'Payment integration is not yet enabled.';
    if (notice) {
      notice.textContent = msg;
      notice.style.display = 'block';
    }
    if (typeof toast === 'function') toast(msg);
    return { allowed: false, reason: 'integration_disabled' };
  }
  return { allowed: false, reason: 'integration_disabled' };
}
</script>
</body>
</html>
