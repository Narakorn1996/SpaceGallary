<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book a Visit — Sansai Art Space</title>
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

<section class="page on" id="book-visit">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="sansai.html" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Sansai Art Space</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">
      
      <!-- Gallery Info Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow">Space No. 01 · Chiang Mai</div>
        <h2 style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;">Sansai Art Space</h2>
        <div class="meta" style="margin-bottom: 20px;">A heritage home reopened as a gallery</div>
        
        <div id="visit-img" class="img" style="aspect-ratio: 16/10; margin-bottom: 24px; background-size: cover; background-position: center;"></div>
        
        <p class="lead" style="font-size: 16px; margin-bottom: 24px;">
          Visits are arranged by appointment to ensure every guest enjoys quiet time with the paintings, architecture, and garden.
        </p>

        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
            <tr>
              <td style="padding: 8px 0; color: var(--stone); width: 35%;">Opening Hours</td>
              <td style="padding: 8px 0;">Wednesday – Sunday, 10:00 – 18:00</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Closed</td>
              <td style="padding: 8px 0;">Monday & Tuesday</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Admission</td>
              <td style="padding: 8px 0; font-weight: 500;">Complimentary admission</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Location</td>
              <td style="padding: 8px 0;">Sansai, Chiang Mai, Thailand</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Facilities</td>
              <td style="padding: 8px 0;">Galleries, Wine Bar, Garden Pavilion, Parking</td>
            </tr>
          </table>
        </div>
      </div>

      <!-- Visit Booking Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="visit-form-container">
        <div class="eyebrow">Visitor Appointment</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Schedule your visit</h2>
        <p class="note" style="margin-bottom: 24px;">Please reserve at least 24 hours in advance.</p>

        <form id="visit-booking-form" onsubmit="handleVisitSubmit(event)">
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Visit Experience</label>
            <select class="f" id="visit-type" required>
              <option value="General Gallery Viewing">General Gallery & Garden Viewing (Self-guided)</option>
              <option value="Guided Architecture Tour">Guided Architecture & Art Tour (45 mins)</option>
              <option value="Private Collector Viewing">Private Viewing / Collector Session</option>
              <option value="Educational & Group Visit">Educational / Group Study Visit</option>
            </select>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Date</label>
              <input type="date" class="f" id="visit-date" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Time Slot</label>
              <select class="f" id="visit-slot" required>
                <option value="Morning (10:00 - 12:00)">Morning (10:00 - 12:00)</option>
                <option value="Afternoon (13:30 - 15:30)">Afternoon (13:30 - 15:30)</option>
                <option value="Late Afternoon (16:00 - 18:00)">Late Afternoon (16:00 - 18:00)</option>
              </select>
            </div>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Party Size</label>
              <select class="f" id="visit-party" required>
                <option value="1">1 Person</option>
                <option value="2" selected>2 Persons</option>
                <option value="3-4">3 - 4 Persons</option>
                <option value="5+">5+ Persons (Private Group)</option>
              </select>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Language</label>
              <select class="f" id="visit-lang">
                <option value="Thai">Thai (ภาษาไทย)</option>
                <option value="English" selected>English</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name</label>
            <input type="text" class="f" id="visit-name" placeholder="First and last name" required>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address</label>
              <input type="email" class="f" id="visit-email" placeholder="name@example.com" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone / LINE ID</label>
              <input type="tel" class="f" id="visit-phone" placeholder="08x-xxx-xxxx" required>
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Special Inquiries / Needs (Optional)</label>
            <input type="text" class="f" id="visit-notes" placeholder="e.g. Accessibility needs, interest in specific artworks, arrival by car">
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" required style="margin-top: 3px;">
              <span>I understand that Sansai Art Space is an active exhibition venue and agree to the gallery visitor etiquette.</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Confirm Visit Appointment</button>
        </form>

        <!-- Confirmation State View -->
        <div id="visit-success" style="display: none; padding-top: 10px;">
          <span class="pill" style="border-color: var(--leaf); color: var(--leaf); margin-bottom: 16px;">Appointment Confirmed</span>
          <h3 style="font-size: 26px; margin-bottom: 12px;">Your visit has been registered.</h3>
          <p style="font-size: 15px; color: #5a524c; margin-bottom: 24px;">
            Directions, contact details and visitor guidelines have been sent to your email. We look forward to meeting you at Sansai.
          </p>
          <div style="background: var(--white); padding: 20px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
            <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Appointment Pass</div>
            <div id="visit-ref" style="font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; color: var(--teak);">VT-2026-4421</div>
            <div id="visit-summary" style="margin-top: 10px; font-size: 14px;"></div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="sansai.html" class="btn ghost">Explore Sansai</a>
            <a href="shop.html" class="btn">View Current Works</a>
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
  // Set default min date to tomorrow
  const dateInput = $('visit-date');
  if (dateInput) {
    const tmr = new Date();
    tmr.setDate(tmr.getDate() + 1);
    dateInput.min = tmr.toISOString().split('T')[0];
    dateInput.value = tmr.toISOString().split('T')[0];
  }

  // Set gallery image
  if ($('visit-img') && I && I.day) {
    $('visit-img').style.backgroundImage = `url("${I.day}")`;
  }
});

function handleVisitSubmit(e) {
  e.preventDefault();
  const vType = $('visit-type').value;
  const date = $('visit-date').value;
  const slot = $('visit-slot').value;
  const party = $('visit-party').value;
  const name = $('visit-name').value;
  const email = $('visit-email').value;

  const refCode = 'VT-' + Math.floor(1000 + Math.random() * 9000);
  $('visit-ref').textContent = refCode;
  $('visit-summary').innerHTML = `
    <strong>${vType}</strong><br>
    Visitor: ${name} (${party} guest${party !== '1' ? 's' : ''})<br>
    Date: ${date} · ${slot}<br>
    Location: Sansai Art Space, Chiang Mai<br>
    Details sent to: ${email}
  `;

  $('visit-booking-form').style.display = 'none';
  $('visit-success').style.display = 'block';
  window.scrollTo({ top: $('visit-form-container').offsetTop - 80, behavior: 'smooth' });
}
</script>
</body>
</html>

