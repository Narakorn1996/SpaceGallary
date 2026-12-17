<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book a Visit — Sansai Art Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="book-visit">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('sansai') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Sansai Art Space</a>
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
            <a href="<?= site_url('sansai') ?>" class="btn ghost">Explore Sansai</a>
            <a href="<?= site_url('shop') ?>" class="btn">View Current Works</a>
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
<?= $this->endSection() ?>
