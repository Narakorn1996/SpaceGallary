<?= $this->extend('frontend/layouts/main') ?>
<?php
  $sp     = $dbSpace ?? [];
  $social = is_array($siteSettings['socialMedia'] ?? null) ? $siteSettings['socialMedia'] : [];
  $fb     = is_array($social['facebook'] ?? null) ? $social['facebook'] : [];
  $ig     = is_array($social['instagram'] ?? null) ? $social['instagram'] : [];
  $heroImg = ! empty($sp['hero_media_uid']) ? site_url('media/' . rawurlencode((string) $sp['hero_media_uid'])) : '';
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Contact Us — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="contact-page" data-db-authoritative="1">
  <div class="wrap" style="padding-top: 50px;">
    <div style="margin-bottom: 24px; font-size: 12px; letter-spacing: .12em; text-transform: uppercase;">
      <a href="<?= site_url('') ?>" style="color: var(--stone); text-decoration: underline;">The Space</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;">Contact Us</span>
    </div>

    <div style="max-width: 800px; margin-bottom: 40px;">
      <div class="eyebrow">Get in Touch</div>
      <h1 style="font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5vw, 60px); font-weight: 400; line-height: 1.1; margin-bottom: 16px;">Contact The Space</h1>
      <p class="lead" style="font-size: 18px; color: #4a433e;">Whether you are inquiring about artwork acquisitions, scheduling a gallery viewing, planning an event, or connecting for press inquiries—our curatorial team is here to assist you.</p>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">
      <div>
        <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf; margin-bottom: 28px;">
          <div class="eyebrow">Flagship Gallery</div>
          <h2 id="cms-contact-space-name" style="font-size: 32px; margin-bottom: 8px;"><?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?></h2>
          <?php if ($heroImg !== ''): ?>
            <img src="<?= esc($heroImg) ?>" alt="<?= esc((string) ($sp['name_en'] ?? 'Gallery')) ?>" style="width:100%;aspect-ratio:16/9;object-fit:cover;display:block;margin:16px 0 20px;border-radius:2px;">
          <?php endif; ?>

          <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
            <?php if (! empty($sp['address'])): ?>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone); width: 32%;">Location</td><td id="cms-contact-location" style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;"><?= esc((string) $sp['address']) ?></td></tr>
            <?php endif; ?>
            <?php if (! empty($sp['opening_hours'])): ?>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Opening Hours</td><td id="cms-contact-hours" style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;"><?= nl2br(esc((string) $sp['opening_hours'])) ?></td></tr>
            <?php endif; ?>
            <?php if (! empty($sp['contact_phone'])): ?>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Telephone</td><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; font-weight: 500;"><a id="cms-contact-phone" href="tel:<?= esc(preg_replace('/[^0-9+]/', '', (string) $sp['contact_phone']), 'attr') ?>" style="color: var(--frame);"><?= esc((string) $sp['contact_phone']) ?></a></td></tr>
            <?php endif; ?>
            <?php if (! empty($sp['contact_email'])): ?>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Email</td><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;"><a id="cms-contact-email" href="mailto:<?= esc((string) $sp['contact_email'], 'attr') ?>" style="color: var(--teak); text-decoration: underline;"><?= esc((string) $sp['contact_email']) ?></a></td></tr>
            <?php endif; ?>
            <?php if (! empty($sp['line_handle'])): ?>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">LINE Official</td><td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;"><span id="cms-contact-line" style="font-weight: 500; color: #4E6B3A;"><?= esc((string) $sp['line_handle']) ?></span></td></tr>
            <?php endif; ?>
            <?php if ((! empty($fb['enabled']) && ! empty($fb['url'])) || (! empty($ig['enabled']) && ! empty($ig['url']))): ?>
              <tr>
                <td style="padding: 10px 0; color: var(--stone);">Social Channels</td>
                <td style="padding: 10px 0;">
                  <?php if (! empty($ig['enabled']) && ! empty($ig['url'])): ?><div><a href="<?= esc((string) $ig['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" style="color: var(--teak);">Instagram ↗</a></div><?php endif; ?>
                  <?php if (! empty($fb['enabled']) && ! empty($fb['url'])): ?><div><a href="<?= esc((string) $fb['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" style="color: var(--teak);">Facebook ↗</a></div><?php endif; ?>
                </td>
              </tr>
            <?php endif; ?>
          </table>
        </div>
      </div>

      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="contact-form-container">
        <div class="eyebrow">Message Us</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Send an Inquiry</h2>
        <p class="note" style="margin-bottom: 20px;">Please complete the form below. We will reply to your inquiry promptly.</p>

        <?php if (session()->getFlashdata('contact_success')): ?>
          <div style="background:#E8F5E9;border:1px solid #A5D6A7;color:#2E7D32;padding:12px;border-radius:4px;margin-bottom:16px;" role="status"><?= esc((string) session()->getFlashdata('contact_success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('contact_error')): ?>
          <div style="background:#FDF2F2;border:1px solid #F5C2C2;color:#8E2B26;padding:12px;border-radius:4px;margin-bottom:16px;" role="alert"><?= esc((string) session()->getFlashdata('contact_error')) ?></div>
        <?php endif; ?>

        <form id="gallery-contact-form" method="post" action="<?= site_url('contact/submit') ?>">
          <?= csrf_field() ?>
          <div style="margin-bottom: 14px;">
            <label for="c-name" style="display:block;font-size:11px;letter-spacing:.12em;text-transform:uppercase;margin-bottom:4px;">Full Name *</label>
            <input type="text" id="c-name" name="name" class="f" required value="<?= esc((string) old('name')) ?>">
          </div>
          <div style="margin-bottom: 14px;">
            <label for="c-email" style="display:block;font-size:11px;letter-spacing:.12em;text-transform:uppercase;margin-bottom:4px;">Email Address *</label>
            <input type="email" id="c-email" name="email" class="f" required value="<?= esc((string) old('email')) ?>">
          </div>
          <div style="margin-bottom: 14px;">
            <label for="c-phone" style="display:block;font-size:11px;letter-spacing:.12em;text-transform:uppercase;margin-bottom:4px;">Phone Number</label>
            <input type="tel" id="c-phone" name="phone" class="f" value="<?= esc((string) old('phone')) ?>">
          </div>
          <div style="margin-bottom: 14px;">
            <label for="c-msg" style="display:block;font-size:11px;letter-spacing:.12em;text-transform:uppercase;margin-bottom:4px;">Message *</label>
            <textarea id="c-msg" name="message" class="f" rows="5" required><?= esc((string) old('message')) ?></textarea>
          </div>
          <button type="submit" class="btn" style="width:100%;">Send Inquiry</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
