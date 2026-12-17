<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact Us — The Space Gallery</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="contact-page">
  <div class="wrap" style="padding-top: 50px;">
    
    <!-- Breadcrumb -->
    <div style="margin-bottom: 24px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase;">
      <a href="<?= site_url('') ?>" style="color: var(--stone); text-decoration: underline;">The Space</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;">Contact Us</span>
    </div>

    <div style="max-width: 800px; margin-bottom: 40px;">
      <div class="eyebrow">Get in Touch</div>
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5vw, 60px); font-weight: 400; line-height: 1.1; margin-bottom: 16px;">
        Contact The Space
      </h1>
      <p class="lead" style="font-size: 18px; color: #4a433e;">
        Whether you are inquiring about artwork acquisitions, scheduling an intimate gallery viewing, planning an event, or connecting for press inquiries—our curatorial team is here to assist you.
      </p>
    </div>

    <!-- Main Grid: Info (Left) + Form (Right) -->
    <div class="g2" style="align-items: flex-start; gap: 50px;">
      
      <!-- Gallery Locations & Contact Information (Trendy Gallery Style) -->
      <div>
        <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf; margin-bottom: 28px;">
          <div class="eyebrow">Flagship Gallery</div>
          <h2 id="cms-contact-space-name" style="font-size: 32px; margin-bottom: 8px;">Sansai Art Space</h2>
          <div class="meta" style="margin-bottom: 20px;">Chiang Mai, Thailand</div>
          
          <div id="contact-img" class="img" style="aspect-ratio: 16/9; margin-bottom: 24px; background-size: cover; background-position: center; border-radius: 2px;"></div>
          
          <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone); width: 32%;">Location</td>
              <td id="cms-contact-location" style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">San Sai District, Chiang Mai 50210, Thailand</td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Opening Hours</td>
              <td id="cms-contact-hours" style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">
                Wednesday – Sunday: 10:00 AM – 6:00 PM<br>
                <small style="color: var(--stone);">Closed Monday & Tuesday for conservation</small>
              </td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Telephone</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; font-weight: 500;">
                <a id="cms-contact-phone" href="tel:+6653123456" style="color: var(--frame);">+66 (0) 53 123 456</a><br>
                <a href="tel:+66812345678" style="color: var(--frame);">+66 (0) 81 234 5678</a>
              </td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Email</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">
                <a id="cms-contact-email" href="mailto:hello@thespace.gallery" style="color: var(--teak); text-decoration: underline;">hello@thespace.gallery</a>
              </td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">LINE Official</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">
                <span id="cms-contact-line" style="font-weight: 500; color: #4E6B3A;">@thespace</span> <small style="color: var(--stone);">(Fastest response)</small>
              </td>
            </tr>
            <tr>
              <td style="padding: 10px 0; color: var(--stone);">Social Channels</td>
              <td style="padding: 10px 0;">
                Instagram: <a href="#" style="color: var(--teak);">@thespace.chiangmai</a><br>
                Facebook: <a href="#" style="color: var(--teak);">The Space Chiang Mai</a>
              </td>
            </tr>
          </table>
        </div>

        <!-- Project Office Notice -->
        <div style="background: var(--paper); border: 1px solid #cfc5b3; padding: 24px;">
          <div class="eyebrow" style="color: var(--stone);">Bangkok Office (Coming 2027)</div>
          <h3 style="font-size: 18px; margin-bottom: 6px;">Bangkok Project Space</h3>
          <p style="font-size: 14px; color: #5a524c; line-height: 1.6; margin: 0;">
            Urban project showroom in development. For collector consultations in Bangkok, our private art advisors are available by appointment.
          </p>
        </div>
      </div>

      <!-- Contact & Inquiry Form (Trendy Gallery Style) -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="contact-form-container">
        <div class="eyebrow">Message Us</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Send an Inquiry</h2>
        <p class="note" style="margin-bottom: 24px;">Please complete the form below. We will reply to your inquiry promptly.</p>

        <form id="gallery-contact-form" onsubmit="handleContactSubmit(event)">
          
          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Inquiry Subject</label>
            <select class="f" id="contact-subject" required>
              <option value="General Inquiry" selected>General Inquiry / สอบถามข้อมูลทั่วไป</option>
              <option value="Artwork Acquisition">Artwork Acquisition & Prices / สนใจซื้อผลงานศิลปะ</option>
              <option value="Private Viewing Appointment">Private Viewing Appointment / ขอนัดชมผลงานส่วนตัว</option>
              <option value="Exhibition & Events">Exhibition & Events / นิทรรศการและกิจกรรม</option>
              <option value="Press & Media">Press & Media / สื่อมวลชนและประชาสัมพันธ์</option>
              <option value="Space Collaboration">Space Collaboration & Hosting / โครงการความร่วมมือ</option>
            </select>
          </div>

          <div style="margin-bottom: 16px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name</label>
            <input type="text" class="f" id="contact-name" placeholder="First and last name" required>
          </div>

          <div class="form-grid-2">
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address</label>
              <input type="email" class="f" id="contact-email" placeholder="name@example.com" required>
            </div>
            <div>
              <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone Number</label>
              <input type="tel" class="f" id="contact-phone" placeholder="08x-xxx-xxxx" required>
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Your Message</label>
            <textarea class="f" id="contact-message" rows="5" style="resize: vertical;" placeholder="Please write your questions or details regarding artworks, visits, or collaborations..." required></textarea>
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" checked required style="margin-top: 3px;">
              <span>I consent to the collection and processing of my contact details in accordance with The Space Privacy Policy (PDPA).</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Send Message</button>
        </form>

        <!-- Success Feedback -->
        <div id="contact-success" style="display: none; padding-top: 10px;">
          <span class="pill" style="border-color: var(--leaf); color: var(--leaf); margin-bottom: 16px;">Message Sent</span>
          <h3 style="font-size: 26px; margin-bottom: 12px;">Thank you for contacting us.</h3>
          <p style="font-size: 15px; color: #5a524c; margin-bottom: 24px;">
            Your message has been received by our curatorial team. We will review your inquiry and reach out to you within 24 hours.
          </p>
          <div style="background: var(--white); padding: 20px; border: 1px solid #d9d0bf; margin-bottom: 24px;">
            <div style="font-size: 11px; letter-spacing: .16em; text-transform: uppercase; color: var(--stone); margin-bottom: 4px;">Inquiry Reference</div>
            <div id="contact-ref" style="font-family: 'Cormorant Garamond', serif; font-size: 28px; font-weight: 600; color: var(--teak);">CNT-2026-3021</div>
            <div id="contact-summary" style="margin-top: 10px; font-size: 14px;"></div>
          </div>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="<?= site_url('shop') ?>" class="btn ghost">Visit Gallery Shop</a>
            <a href="<?= site_url('sansai') ?>" class="btn">Explore Sansai</a>
          </div>
        </div>

      </div>

    </div>

    <!-- ================= HOW TO GET HERE & GOOGLE MAP ================= -->
    <div style="border-top: 1px solid #ddd5c6; margin-top: 60px; padding-top: 50px;" id="how-to-get-here">
      <div style="max-width: 800px; margin-bottom: 30px;">
        <div class="eyebrow">Location & Directions</div>
        <h2 style="font-size: 38px; margin-bottom: 12px; font-weight: 400; line-height: 1.15;">How to Get Here</h2>
        <p class="lead" style="font-size: 16px; color: #5a524c;">
          Sansai Art Space is situated 20 minutes northeast of Chiang Mai Old City, surrounded by peaceful rural greenery, orchards, and local craft studios.
        </p>
      </div>

      <!-- Google Map Container & Transport Directions Grid -->
      <div class="g2" style="align-items: stretch; gap: 40px; margin-bottom: 30px;">
        
        <!-- Google Map Interactive Embed -->
        <div style="position: relative; border-radius: 4px; overflow: hidden; border: 1px solid #d9d0bf; box-shadow: 0 4px 18px rgba(0,0,0,0.06); min-height: 380px; background: #e5e3df;">
          <iframe 
            src="https://maps.google.com/maps?q=San+Sai,+Chiang+Mai,+Thailand&t=&z=13&ie=UTF8&iwloc=&output=embed" 
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade"
            title="Google Maps Location of Sansai Art Space">
          </iframe>
        </div>

        <!-- Transportation & Practical Notes -->
        <div style="background: var(--white); padding: 32px; border: 1px solid #d9d0bf; display: flex; flex-direction: column; justify-content: space-between;">
          <div>
            <h3 style="font-size: 20px; margin-bottom: 16px; border-bottom: 1px solid #ddd5c6; padding-bottom: 10px; color: var(--frame);">
              Transportation & Arrival
            </h3>

            <div style="margin-bottom: 18px;">
              <strong style="display: block; font-size: 14px; color: var(--teak); margin-bottom: 4px;">🚗 By Private Car / Taxi / Grab</strong>
              <p style="font-size: 14px; color: #5a524c; line-height: 1.6; margin: 0;">
                Set GPS navigation destination to <em>Sansai Art Space</em> (Chiang Mai). Approximately 20–25 minutes drive from Chiang Mai Old City (Tha Phae Gate) or Nimman via Route 1001 / Outer Ring Road.
              </p>
            </div>

            <div style="margin-bottom: 18px;">
              <strong style="display: block; font-size: 14px; color: var(--teak); margin-bottom: 4px;">✈️ From Chiang Mai International Airport (CNX)</strong>
              <p style="font-size: 14px; color: #5a524c; line-height: 1.6; margin: 0;">
                Approximately 30 minutes via Middle Ring Road / Highway 121. Airport taxi and ride-hailing services are readily available.
              </p>
            </div>

            <div style="margin-bottom: 18px;">
              <strong style="display: block; font-size: 14px; color: var(--teak); margin-bottom: 4px;">🅿️ On-Site Parking</strong>
              <p style="font-size: 14px; color: #5a524c; line-height: 1.6; margin: 0;">
                Complimentary secure visitor parking is available directly within the shaded garden compound for cars and bicycles.
              </p>
            </div>

            <div style="margin-bottom: 10px;">
              <strong style="display: block; font-size: 14px; color: var(--teak); margin-bottom: 4px;">📍 Precise Address & Coordinates</strong>
              <p style="font-size: 13px; color: var(--stone); line-height: 1.6; margin: 0;">
                San Sai District, Chiang Mai 50210, Thailand<br>
                GPS Coordinates: 18.8507° N, 99.0435° E
              </p>
            </div>
          </div>

          <!-- Direct Google Maps App Button -->
          <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #ddd5c6; display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="https://maps.google.com/?q=San+Sai+Chiang+Mai+Thailand" target="_blank" rel="noopener noreferrer" class="btn" style="flex: 1; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 8px;">
              <span>Open in Google Maps App ↗</span>
            </a>
            <a href="<?= site_url('book-visit') ?>" class="btn ghost">Book a Visit Appointment</a>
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
  if ($('contact-img') && I && I.day) {
    $('contact-img').style.backgroundImage = `url("${I.day}")`;
  }
});

function handleContactSubmit(e) {
  e.preventDefault();
  const subject = $('contact-subject').value;
  const name = $('contact-name').value;
  const email = $('contact-email').value;
  const phone = $('contact-phone').value;

  const refCode = 'CNT-' + Math.floor(1000 + Math.random() * 9000);
  $('contact-ref').textContent = refCode;
  $('contact-summary').innerHTML = `
    <strong>${subject}</strong><br>
    From: ${name} (${phone})<br>
    Response will be sent to: ${email}
  `;

  $('gallery-contact-form').style.display = 'none';
  $('contact-success').style.display = 'block';
  window.scrollTo({ top: $('contact-form-container').offsetTop - 80, behavior: 'smooth' });
}
</script>
<?= $this->endSection() ?>
