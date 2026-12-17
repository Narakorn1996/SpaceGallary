<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register Interest — The Space Network</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html">The Space</a>
   <a href="spaces.html" class="on">Spaces</a>
   <a href="wine.html" class="">Wine</a>
   <a href="journal.html">Journal</a>
   <a href="artists.html">Artists</a>
   <a href="events.html">Events</a>
   <a href="shop.html">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="register-interest">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="spaces.html" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Spaces</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">
      
      <!-- Network Information Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow">A Growing Network</div>
        <h2 style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;">Future Spaces</h2>
        <div class="meta" style="margin-bottom: 20px;">Wine · The Table · Urban Project Spaces</div>
        
        <div id="reg-img" class="img" style="aspect-ratio: 16/10; margin-bottom: 24px; background-size: cover; background-position: center;"></div>
        
        <p class="lead" style="font-size: 16px; margin-bottom: 20px;">
          The Space is developing new physical venues across Thailand, each exploring specific threads of our project: natural wine, architectural living, dialogues, and health.
        </p>

        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <h3 style="font-size: 18px; margin-bottom: 12px;">What you will receive</h3>
          <ul style="font-size: 14px; color: #5a524c; line-height: 1.8; padding-left: 20px;">
            <li>First invitations to soft openings and inaugural tastings</li>
            <li>Early preview catalogues for limited edition artworks</li>
            <li>Invitations to roundtables and cultural dialogues</li>
            <li>Direct communication with curators and guest makers</li>
          </ul>
        </div>
      </div>

      <!-- Registration Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="reg-form-container">
        <div class="eyebrow">Expressions of Interest</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Register your interest</h2>
        <p class="note" style="margin-bottom: 24px;">Be part of the community shaping our forthcoming locations.</p>

        <form id="interest-form" onsubmit="handleInterestSubmit(event)">
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Programme / Location of Interest</label>
            <select class="f" id="reg-project" required>
              <option value="Space No. 02 — Wine & the table">Space No. 02 — Wine & the table (Coming Soon)</option>
              <option value="Bangkok Project Space">Bangkok Project Space (In Development)</option>
              <option value="Collector Previews & Art Editions">Collector Previews & Art Editions</option>
              <option value="Public Policy & Dialogues">Public Policy & Cultural Dialogues</option>
              <option value="All Future Programmes" selected>All Future Projects & Spaces</option>
            </select>
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name</label>
            <input type="text" class="f" id="reg-name" placeholder="First and last name" required>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address</label>
              <input type="email" class="f" id="reg-email" placeholder="name@example.com" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone (Optional)</label>
              <input type="tel" class="f" id="reg-phone" placeholder="08x-xxx-xxxx">
            </div>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">City / Province</label>
              <input type="text" class="f" id="reg-city" placeholder="e.g. Chiang Mai, Bangkok" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Primary Engagement</label>
              <select class="f" id="reg-role">
                <option value="Art & Design Enthusiast" selected>Art & Design Enthusiast</option>
                <option value="Art Collector / Patron">Art Collector / Patron</option>
                <option value="Wine & Culinary Maker">Wine & Culinary Maker</option>
                <option value="Artist / Architect / Designer">Artist / Architect / Designer</option>
                <option value="Policy & Civic Researcher">Policy & Civic Researcher</option>
                <option value="Press / Media">Press / Media</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">How would you like to collaborate or participate? (Optional)</label>
            <textarea class="f" id="reg-message" rows="3" style="resize: vertical;" placeholder="Tell us about your interests, potential collaborations, or ideas for new spaces..."></textarea>
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" checked required style="margin-top: 3px;">
              <span>I consent to receive occasional dispatches, private invitations, and announcements from The Space under the PDPA framework.</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Register Interest</button>
        </form>

        <!-- Confirmation State View -->
        <div id="reg-success" style="display: none; padding-top: 10px;">
          <span class="pill" style="border-color: var(--teak); color: var(--teak); margin-bottom: 16px;">Registration Received</span>
          <h3 style="font-size: 26px; margin-bottom: 12px;">Thank you for connecting with us.</h3>
          <p style="font-size: 15px; color: #5a524c; margin-bottom: 24px;">
            Your details have been added to our development interest list. You will receive private dispatches and invitations as new spaces and programmes are scheduled.
          </p>
          <div style="background: var(--white); padding: 20px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
            <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Network Reference</div>
            <div id="reg-ref" style="font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; color: var(--teak);">NT-2026-9204</div>
            <div id="reg-summary" style="margin-top: 10px; font-size: 14px;"></div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="spaces.html" class="btn ghost">View All Spaces</a>
            <a href="journal.html" class="btn">Read Our Journal</a>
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
document.addEventListener("DOMContentLoaded", () => {
  if ($('reg-img') && I && I.pano) {
    $('reg-img').style.backgroundImage = `url("${I.pano}")`;
  }

  // Pre-select project from query string if available
  const params = new URLSearchParams(window.location.search);
  const projectParam = params.get('project');
  if (projectParam && $('reg-project')) {
    for (let opt of $('reg-project').options) {
      if (opt.value.toLowerCase().includes(projectParam.toLowerCase())) {
        $('reg-project').value = opt.value;
        break;
      }
    }
  }
});

function handleInterestSubmit(e) {
  e.preventDefault();
  const project = $('reg-project').value;
  const name = $('reg-name').value;
  const email = $('reg-email').value;
  const city = $('reg-city').value;

  const refCode = 'NT-' + Math.floor(1000 + Math.random() * 9000);
  $('reg-ref').textContent = refCode;
  $('reg-summary').innerHTML = `
    <strong>${project}</strong><br>
    Registered for: ${name} (${city})<br>
    Confirmation & updates: ${email}
  `;

  $('interest-form').style.display = 'none';
  $('reg-success').style.display = 'block';
  window.scrollTo({ top: $('reg-form-container').offsetTop - 80, behavior: 'smooth' });
}
</script>
</body>
</html>

