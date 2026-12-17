<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Shop — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html" class="">The Space</a>
   <a href="spaces.html" class="">Spaces</a>
   <a href="wine.html" class="">Wine</a>
   <a href="journal.html" class="">Journal</a>
   <a href="artists.html">Artists</a>
   <a href="events.html" class="">Events</a>
   <a href="shop.html" class="on">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="shop">
<div class="wrap">
 <div class="eyebrow">Shop · Sansai Art Space</div>
 <div style="display:flex;justify-content:space-between;align-items:baseline;flex-wrap:wrap;gap:12px;">
  <h2 id="shop-heading" style="margin:0;">Works by Narongchai Pratummat</h2>
  <a id="shop-artist-about-link" href="artist.html?artist=narongchai-pratummat" style="font-size:13px;color:var(--teak);text-decoration:underline;font-weight:500;">About Narongchai Pratummat →</a>
 </div>
 <p class="lead" style="font-size:16px">Original works on display at Sansai Art Space. Each work comes with a certificate of authenticity. Collect from the gallery or choose insured delivery.</p><br>
 <div class="filters" id="shop-artist-selector" style="display:none;margin-bottom:10px;"></div>
 <div id="shop-artist-profile" style="display:none;background:var(--white);border:1px solid #d9d0bf;padding:14px 18px;margin-bottom:16px;font-size:13.5px;line-height:1.5;"></div>
 <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
  <div class="filters" id="sF" style="margin:0;"></div>
  <label style="font-size:12.5px;color:#6b625b;display:flex;align-items:center;gap:6px;cursor:pointer;">
    <input type="checkbox" id="shop-exhibiting-toggle"> Currently Exhibiting Only
  </label>
 </div>
 <div class="g3" id="sList"></div>
 <p class="note" id="shop-footer-note">English titles are working translations of the artist's Thai titles. Prices on request; confirm availability with the gallery. <span id="shop-copyright-note">Image credits are provided where available.</span></p>
</div>
</section>


<!-- product modal -->
<div class="modal" id="pm" role="dialog" aria-modal="true" aria-labelledby="pmT" onclick="if(event.target===this && typeof closeArtModal==='function')closeArtModal()"><div class="box">
 <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img id="pmC" style="max-width:100%;max-height:70vh;box-shadow:0 14px 30px rgba(40,25,15,.3);cursor:zoom-in;" onclick="openFullscreenArt()" title="Click to view full screen">
  <div id="pmZoomHint" style="font-size:11px;color:var(--stone);margin-top:10px;cursor:pointer;" onclick="openFullscreenArt()">🔍 Click image to view full screen</div>
 </div>
 <div class="r"><span class="x" role="button" tabindex="0" aria-label="Close artwork details" onclick="if(typeof closeArtModal==='function')closeArtModal()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();if(typeof closeArtModal==='function')closeArtModal();}">×</span>
  <div class="eyebrow" id="pmArtist">Artist</div><h2 id="pmT" style="font-size:38px;margin-bottom:8px"></h2><div class="price" id="pmP" style="font-size:20px"></div>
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
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote upon confirmation</option><option value="quote">International shipping — Quote upon confirmation</option></select>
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
if (typeof initAdaptiveShop === 'function') {
  initAdaptiveShop();
} else {
  filt('sF', works, 'ser', ac, 'sList');
}
</script>
</body>
</html>
