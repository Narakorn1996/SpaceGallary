<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book Event & RSVP — The Space</title>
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
   <a href="events.html" class="on">Events</a>
   <a href="shop.html">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="book-event">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="events.html" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Events</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">
      
      <!-- Event Information Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow" id="ev-type">Event Details</div>
        <h2 id="ev-title" style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;">Select an event</h2>
        <div class="meta" id="ev-meta" style="margin-bottom: 20px;">Sansai Art Space · Chiang Mai</div>
        
        <div id="ev-img" class="img" style="aspect-ratio: 16/10; margin-bottom: 24px; background-size: cover; background-position: center;"></div>
        
        <p class="lead" id="ev-desc" style="font-size: 16px; margin-bottom: 24px;">
          Select a programme session from the form to confirm attendance and reserve places.
        </p>

        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
            <tr>
              <td style="padding: 8px 0; color: var(--stone); width: 35%;">Admission</td>
              <td style="padding: 8px 0; font-weight: 500;">Complimentary / RSVP Required</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Location</td>
              <td style="padding: 8px 0;">Sansai Art Space, Chiang Mai</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Confirmation</td>
              <td style="padding: 8px 0;">Instant ticket confirmation sent via email</td>
            </tr>
          </table>
        </div>
      </div>

      <!-- Booking Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="booking-container">
        <div class="eyebrow">Tickets & Attendance</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Book your place</h2>
        <p class="note" style="margin-bottom: 24px;">Space is limited to ensure an intimate viewing experience.</p>

        <form id="event-booking-form" onsubmit="handleBookingSubmit(event)">
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Programme / Event</label>
            <select class="f" id="book-ev-select" onchange="syncEventSelection(this.value)" required>
              <!-- Options populated by JS -->
            </select>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Number of Guests</label>
              <select class="f" id="book-guests" required>
                <option value="1">1 Person</option>
                <option value="2" selected>2 Persons</option>
                <option value="3">3 Persons</option>
                <option value="4">4 Persons</option>
              </select>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Session Time</label>
              <select class="f" id="book-session" required>
                <option value="16:00">Dusk Session (16:00 - 18:00)</option>
                <option value="18:30">Evening Session (18:30 - 20:30)</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name</label>
            <input type="text" class="f" id="book-name" placeholder="First and last name" required>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address</label>
              <input type="email" class="f" id="book-email" placeholder="name@example.com" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone / LINE ID</label>
              <input type="tel" class="f" id="book-phone" placeholder="08x-xxx-xxxx" required>
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Notes or Dietary Preferences (Optional)</label>
            <input type="text" class="f" id="book-notes" placeholder="e.g. Non-alcoholic wine alternative, accessibility assistance">
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" required style="margin-top: 3px;">
              <span>I confirm attendance and agree to receive event access details and reminders.</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Confirm RSVP & Get Pass</button>
        </form>

        <!-- Confirmation State View -->
        <div id="booking-success" style="display: none; padding-top: 10px;">
          <span class="pill" style="border-color: var(--leaf); color: var(--leaf); margin-bottom: 16px;">Reservation Confirmed</span>
          <h3 style="font-size: 26px; margin-bottom: 12px;">We look forward to welcoming you.</h3>
          <p style="font-size: 15px; color: #5a524c; margin-bottom: 24px;">
            A confirmation pass has been issued for your party. Please present your booking reference upon arrival at Sansai Art Space.
          </p>
          <div style="background: var(--white); padding: 20px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
            <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Booking Reference</div>
            <div id="res-ref" style="font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; color: var(--teak);">SP-2026-8819</div>
            <div id="res-summary" style="margin-top: 10px; font-size: 14px;"></div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="events.html" class="btn ghost">View All Events</a>
            <a href="sansai.html" class="btn">Explore The Space</a>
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
  const select = $('book-ev-select');
  if (!select) return;

  // Populate events from data.js
  select.innerHTML = events.map((e, idx) => `
    <option value="${idx}">${e.t} (${e.type})</option>
  `).join('');

  // Check URL params
  const params = new URLSearchParams(window.location.search);
  const eventParam = params.get('event');
  let selectedIndex = 0;
  
  if (eventParam) {
    const foundIdx = events.findIndex(e => e.t.toLowerCase().includes(eventParam.toLowerCase()));
    if (foundIdx !== -1) selectedIndex = foundIdx;
  }

  select.value = selectedIndex;
  syncEventSelection(selectedIndex);
});

function syncEventSelection(idx) {
  const ev = events[idx];
  if (!ev) return;
  
  $('ev-title').textContent = ev.t;
  $('ev-type').textContent = ev.type + ' · ' + (ev.d || 'Upcoming');
  $('ev-desc').textContent = ev.x;
  
  // Map images from I
  const imgMap = {
    'Art': I.dusk,
    'Wine': I.garden,
    'Public Policy': I.hall,
    'Health': I.room,
    'Way of Life': I.stair
  };
  const bgImg = imgMap[ev.type] || I.pano;
  $('ev-img').style.backgroundImage = `url("${bgImg}")`;
}

function handleBookingSubmit(e) {
  e.preventDefault();
  const select = $('book-ev-select');
  const ev = events[select.value];
  const name = $('book-name').value;
  const email = $('book-email').value;
  const guests = $('book-guests').value;
  const session = $('book-session').value;

  const refCode = 'SP-' + Math.floor(1000 + Math.random() * 9000);
  $('res-ref').textContent = refCode;
  $('res-summary').innerHTML = `
    <strong>${ev.t}</strong><br>
    Guest: ${name} (${guests} person${guests > 1 ? 's' : ''})<br>
    Session: ${session} hrs · Sansai Art Space<br>
    Notice sent to: ${email}
  `;

  $('event-booking-form').style.display = 'none';
  $('booking-success').style.display = 'block';
  window.scrollTo({ top: $('booking-container').offsetTop - 80, behavior: 'smooth' });
}
</script>
</body>
</html>

