<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book Event & RSVP — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="book-event">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('events') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Events</a>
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
            <a href="<?= site_url('events') ?>" class="btn ghost">View All Events</a>
            <a href="<?= site_url('sansai') ?>" class="btn">Explore The Space</a>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>

<!-- toast -->
<div class="toast" id="toast"></div>

<script src="<?= base_url('assets/js/data.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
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
<?= $this->endSection() ?>
