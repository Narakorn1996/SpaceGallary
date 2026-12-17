<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register Interest — The Space Network</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="register-interest">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('spaces') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Spaces</a>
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
            <a href="<?= site_url('spaces') ?>" class="btn ghost">View All Spaces</a>
            <a href="<?= site_url('journal') ?>" class="btn">Read Our Journal</a>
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
<?= $this->endSection() ?>
