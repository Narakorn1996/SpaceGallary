<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Terms of Sale — The Space Gallery</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="terms-of-sale-page">
  <div class="wrap" style="padding-top: 50px;">
    
    <!-- Breadcrumb -->
    <div style="margin-bottom: 24px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase;">
      <a href="<?= site_url('') ?>" style="color: var(--stone); text-decoration: underline;">The Space</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;">Terms of Sale</span>
    </div>

    <div style="max-width: 800px; margin-bottom: 40px;">
      <div class="eyebrow">Legal & Collector Agreements</div>
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5vw, 60px); font-weight: 400; line-height: 1.1; margin-bottom: 16px;">
        Terms of Sale
      </h1>
      <p class="lead" style="font-size: 18px; color: #4a433e;">
        These terms govern all acquisitions of original artworks, limited editions, and objects from The Space Gallery (San Sai Art Space, Chiang Mai).
      </p>
      <div style="font-size: 13px; color: var(--stone); margin-top: 8px;">Effective Date: 1 November 2026 · Version 2.1</div>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 60px;">
      
      <!-- Table of Contents / Quick Jump -->
      <div style="background: var(--white); padding: 28px; border: 1px solid #d9d0bf; position: sticky; top: 90px;">
        <div class="eyebrow" style="margin-bottom: 10px;">Contents</div>
        <ul style="list-style: none; padding: 0; margin: 0; font-size: 14px; line-height: 2;">
          <li><a href="#section-1" style="color: var(--frame); text-decoration: underline;">1. Authenticity & Provenance</a></li>
          <li><a href="#section-2" style="color: var(--frame); text-decoration: underline;">2. Pricing, Invoicing & Currency</a></li>
          <li><a href="#section-3" style="color: var(--frame); text-decoration: underline;">3. Order Confirmation & Holds</a></li>
          <li><a href="#section-4" style="color: var(--frame); text-decoration: underline;">4. Payment Channels</a></li>
          <li><a href="#section-5" style="color: var(--frame); text-decoration: underline;">5. Title Transfer & Risk of Loss</a></li>
          <li><a href="#section-6" style="color: var(--frame); text-decoration: underline;">6. Copyright & Resale Rights</a></li>
          <li><a href="#section-7" style="color: var(--frame); text-decoration: underline;">7. Inquiries & Dispute Resolution</a></li>
        </ul>
        <div style="margin-top: 24px; padding-top: 16px; border-top: 1px solid #ddd5c6; font-size: 12px; color: var(--stone);">
          Have questions regarding an acquisition? <br>
          <a href="<?= site_url('contact') ?>" style="color: var(--teak); font-weight: 500;">Contact our curator →</a>
        </div>
      </div>

      <!-- Legal Content -->
      <div style="font-size: 15px; color: #4a433e; line-height: 1.8;">
        
        <div id="section-1" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">1. Authenticity & Provenance Guarantee</h2>
          <p>
            The Space Gallery guarantees the authenticity of all works of art offered for acquisition. Each original painting and limited edition is accompanied by an official Certificate of Authenticity (COA) signed by the artist (Narongchai Pratummat) and embossed with the gallery seal.
          </p>
          <p>
            The certificate records the artwork's accession reference, title, date of creation, medium, physical dimensions, and exhibition history at San Sai Art Space.
          </p>
        </div>

        <div id="section-2" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">2. Pricing, Invoicing & Currency</h2>
          <p>
            All artwork prices are quoted in United States Dollars (USD).
          </p>
          <p>
            Prices for selected artworks are available upon request. For works marked <em>"Price on Request"</em> or <em>"TBC"</em>, prices are determined in consultation with the artist and reflect current secondary market assessments and private collector terms.
          </p>
        </div>

        <div id="section-3" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">3. Order Confirmation & Holds</h2>
          <p>
            Orders placed via the gallery online store or formal inquiry constitute an offer to acquire. Acceptance occurs when the gallery issues a formal written Order Confirmation with a dedicated Order Reference Number (e.g. <code>ORD-2026-XXXX</code>).
          </p>
          <p>
            A piece may be reserved on courtesy hold for a maximum of 48 hours to permit banking transfers or in-person viewing at San Sai Art Space. If payment is not completed within 48 hours, the hold automatically lapses.
          </p>
        </div>

        <div id="section-4" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">4. Payment Channels</h2>
          <p>Supported payment options are intended to include credit and debit cards, PayPal, and Stripe Checkout, subject to activation and availability.</p>
          <p>Online payment services are currently being prepared and are not yet available.</p>
          <p class="note"><em>Development Preview: Payment policy terms are subject to final business and legal review prior to live activation.</em></p>
        </div>

        <div id="section-5" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">5. Title Transfer & Risk of Loss</h2>
          <p>
            Full legal title and ownership of the artwork pass to the collector upon receipt of cleared funds in full.
          </p>
          <p>
            Risk of loss or damage during transit remains with the gallery and its insured art logistics partners until physical handover to the collector or their designated representative.
          </p>
        </div>

        <div id="section-6" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">6. Copyright & Reproduction Rights</h2>
          <p>
            Acquisition of an original artwork conveys ownership of the physical object, but does not transfer copyright. Copyright in all images, preparatory studies, and designs remains the property of Narongchai Pratummat and The Space Gallery under Thai and international copyright laws.
          </p>
          <p>
            The collector may display the work privately or loan it for non-commercial museum exhibitions with appropriate credit attribution.
          </p>
        </div>

        <div id="section-7" style="margin-bottom: 36px;">
          <h2 style="font-size: 26px; margin-bottom: 12px; border-bottom: 1px solid #ddd5c6; padding-bottom: 8px;">7. Inquiries & Dispute Resolution</h2>
          <p>
            These Terms of Sale shall be construed in accordance with the laws of the Kingdom of Thailand. Any questions or concerns regarding our terms can be submitted directly to our legal and curatorial office via <a href="mailto:legal@thespace.gallery" style="color: var(--teak); text-decoration: underline;">legal@thespace.gallery</a>.
          </p>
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
