<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Shipping & Returns — The Space Gallery</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="shipping-returns-page">
  <div class="wrap" style="padding-top: 50px;">
    
    <!-- Breadcrumb -->
    <div style="margin-bottom: 24px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase;">
      <a href="<?= site_url('') ?>" style="color: var(--stone); text-decoration: underline;">The Space</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;">Shipping & Returns</span>
    </div>

    <div style="max-width: 800px; margin-bottom: 40px;">
      <div class="eyebrow">Fine Art Logistics & Care</div>
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5vw, 60px); font-weight: 400; line-height: 1.1; margin-bottom: 16px;">
        Shipping & Returns
      </h1>
      <p class="lead" style="font-size: 18px; color: #4a433e;">
        Fine art requires meticulous handling. From museum-grade wooden crating to white-glove delivery and international customs coordination—here is how we protect your acquisitions.
      </p>
      <div style="font-size: 13px; color: var(--stone); margin-top: 8px;">Last updated: November 2026</div>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 60px;">
      
      <!-- Table of Contents / Quick Jump -->
      <div style="background: var(--white); padding: 28px; border: 1px solid #d9d0bf; position: sticky; top: 90px;">
        <div class="eyebrow" style="margin-bottom: 10px;">Quick Jump</div>
        <ul style="list-style: none; padding: 0; margin: 0; font-size: 14px; line-height: 2;">
          <li><a href="#ship-1" style="color: var(--frame); text-decoration: underline;">1. Custom Wooden Crating</a></li>
          <li><a href="#ship-2" style="color: var(--frame); text-decoration: underline;">2. Domestic Transit in Thailand</a></li>
          <li><a href="#ship-3" style="color: var(--frame); text-decoration: underline;">3. Gallery Pickup (Chiang Mai)</a></li>
          <li><a href="#ship-4" style="color: var(--frame); text-decoration: underline;">4. International Art Freight</a></li>
          <li><a href="#ship-5" style="color: var(--frame); text-decoration: underline;">5. Insurance & Risk Coverage</a></li>
          <li><a href="#ship-6" style="color: var(--frame); text-decoration: underline;">6. Unpacking & Inspection Protocol</a></li>
          <li><a href="#ship-7" style="color: var(--frame); text-decoration: underline;">7. Returns & Exchange Policy</a></li>
        </ul>
        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #ddd5c6; font-size: 12px; color: var(--stone);">
          Need an international shipping estimate? <br>
          <a href="<?= site_url('enquiry') ?>" style="color: var(--teak); font-weight: 500;">Request shipping quote →</a>
        </div>
      </div>

      <!-- Policy Body -->
      <div style="font-size: 15px; color: #4a433e; line-height: 1.8;">
        
        <div id="ship-1" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">1. Custom Museum-Grade Crating</h2>
          <p>
            Every original painting (e.g. <em>Nightfall</em>, <em>Wetland of Love</em>) is packed to archival standards. Works are wrapped in acid-free glassine paper, enveloped in moisture-resistant shock-absorbing foam, and secured inside custom-built fumigated plywood crates reinforced for long-distance transport.
          </p>
        </div>

        <div id="ship-2" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">2. Domestic Transit in Thailand</h2>
          <p>
            Domestic delivery within Thailand is handled exclusively via climate-controlled fine art couriers. Transit timeline is typically <strong>3 to 5 business days</strong> from Chiang Mai to Bangkok and major provinces.
          </p>
          <p>
            Shipping and insurance charges are quoted separately in USD prior to order confirmation. Domestic delivery within Thailand includes professional door-to-door courier service, scheduled delivery appointments, and transit insurance.
          </p>
          <p class="note"><em>Development Preview: Shipping rate wording is subject to final business and legal review prior to live activation.</em></p>
        </div>

        <div id="ship-3" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">3. Collection at Sansai Art Space (Chiang Mai)</h2>
          <p>
            Collectors visiting Chiang Mai are welcome to collect their acquisitions in person at Sansai Art Space free of charge. Our team will prepare the work in secure carrying wrap or transport crating, and coordinate private handover with the Certificate of Authenticity.
          </p>
        </div>

        <div id="ship-4" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">4. International Art Shipping & Export Permits</h2>
          <p>
            We ship worldwide via specialized global art logistics providers (DHL Express Art, FedEx Custom Critical, and bespoke art forwarders). All international shipments of original art created in Thailand are coordinated with the <em>Fine Arts Department of Thailand (กรมศิลปากร)</em> for official export clearance certificates.
          </p>
          <p>
            International shipping costs, import duties, and local taxes in the destination country are quoted upon order confirmation and billed at actual cost.
          </p>
        </div>

        <div id="ship-5" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">5. Full Transit Insurance</h2>
          <p>
            All shipments originating from The Space Gallery are 100% insured for their full declared acquisition value against transit loss or physical damage.
          </p>
        </div>

        <div id="ship-6" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">6. Unpacking & Inspection Protocol</h2>
          <p>
            Upon receipt, we advise collectors to visually inspect the external crate before signing the delivery acceptance. If any damage to the exterior is apparent, please photograph the crate immediately and notify the courier and our team at <a href="mailto:logistics@thespace.gallery" style="color: var(--teak); text-decoration: underline;">logistics@thespace.gallery</a>.
          </p>
        </div>

        <div id="ship-7" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">7. Returns & Exchange Policy for Original Art</h2>
          <p>
            Because original artworks are unique, one-of-a-kind cultural objects, acquisitions are generally final once confirmed. However, we offer a <strong>7-Day Collector Inspection Window</strong>:
          </p>
          <ul>
            <li>If the artwork arrives damaged or materially differs from the verified condition report, a full refund or conservation replacement will be arranged.</li>
            <li>For private collectors requesting a return for aesthetic reasons, return requests must be submitted within 7 days of receipt. The collector is responsible for return insured crating and logistics to Chiang Mai, and the piece must return in original pristine condition.</li>
          </ul>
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
<?= $this->endSection() ?>
