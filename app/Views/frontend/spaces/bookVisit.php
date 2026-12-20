<?= $this->extend('frontend/layouts/main') ?>
<?php
  $sp          = is_array($dbSpace ?? null) ? $dbSpace : [];
  $heroImg     = ! empty($sp['hero_media_uid']) ? site_url('media/' . rawurlencode((string) $sp['hero_media_uid'])) : '';
  $wineEnabled = ! empty($siteSettings['wineEnabled']);
  $tomorrow    = gmdate('Y-m-d', strtotime('+1 day'));
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book a Visit — <?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="book-visit" data-db-authoritative="1">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('sansai') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to <?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?></a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">

      <!-- Gallery Info Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow">Space No. <?= esc((string) ($sp['space_no'] ?? '01')) ?> · Chiang Mai</div>
        <h2 style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;"><?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?></h2>
        <div class="meta" style="margin-bottom: 20px;"><?= esc((string) ($sp['theme'] ?? 'A heritage home reopened as a gallery')) ?></div>

        <?php if ($heroImg !== ''): ?>
          <div class="img" style="aspect-ratio: 16/10; margin-bottom: 24px; background-size: cover; background-position: center; background-image: url('<?= esc($heroImg, 'attr') ?>');"></div>
        <?php endif; ?>

        <p class="lead" style="font-size: 16px; margin-bottom: 24px;">
          <?= esc((string) ($sp['short_desc_en'] ?? 'Visits are arranged by appointment to ensure every guest enjoys quiet time with the paintings, architecture, and garden.')) ?>
        </p>

        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
            <tr>
              <td style="padding: 8px 0; color: var(--stone); width: 35%;">Opening Hours</td>
              <td style="padding: 8px 0;"><?= nl2br(esc((string) ($sp['opening_hours'] ?? 'Wednesday – Sunday, 10:00 – 18:00'))) ?></td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Admission</td>
              <td style="padding: 8px 0; font-weight: 500;">Complimentary admission</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Location</td>
              <td style="padding: 8px 0;"><?= esc((string) ($sp['address'] ?? 'Sansai, Chiang Mai, Thailand')) ?></td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Facilities</td>
              <td style="padding: 8px 0;"><?= $wineEnabled ? 'Galleries, Wine Bar, Garden Pavilion, Parking' : 'Galleries, Garden Pavilion, Parking' ?></td>
            </tr>
          </table>
        </div>
      </div>

      <!-- Visit Booking Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="visit-form-container">
        <div class="eyebrow">Visitor Appointment</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Schedule your visit</h2>
        <p class="note" style="margin-bottom: 24px;">Please reserve at least 24 hours in advance.</p>

        <?php if (session()->getFlashdata('contact_success')): ?>
          <div style="background:#E8F5E9;border:1px solid #A5D6A7;color:#2E7D32;padding:16px;border-radius:4px;margin-bottom:20px;" role="status">
            <div style="font-weight:600;margin-bottom:4px;">Appointment Request Received</div>
            <div><?= esc((string) session()->getFlashdata('contact_success')) ?></div>
            <?php if (session()->getFlashdata('contact_ref')): ?>
              <div style="margin-top:8px;font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:600;color:var(--teak);"><?= esc((string) session()->getFlashdata('contact_ref')) ?></div>
            <?php endif; ?>
            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
              <a href="<?= site_url('sansai') ?>" class="btn ghost" style="padding:8px 16px;font-size:11px;">Explore Sansai</a>
              <a href="<?= site_url('shop') ?>" class="btn" style="padding:8px 16px;font-size:11px;">View Current Works</a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('contact_error')): ?>
          <div style="background:#FDF2F2;border:1px solid #F5C2C2;color:#8E2B26;padding:12px 14px;border-radius:4px;margin-bottom:20px;" role="alert">
            <?= esc((string) session()->getFlashdata('contact_error')) ?>
          </div>
        <?php endif; ?>

        <form id="visit-booking-form" method="post" action="<?= site_url('contact/submit') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="contact_channel" value="visit_booking">
          <input type="hidden" name="return_to" value="book-visit">

          <div style="margin-bottom: 16px;">
            <label for="visit-type" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Visit Experience</label>
            <select class="f" id="visit-type" name="visit_type" required>
              <?php
                $oldVisitType = (string) old('visit_type', 'General Gallery Viewing');
                $visitTypes = [
                    'General Gallery Viewing'    => 'General Gallery & Garden Viewing (Self-guided)',
                    'Guided Architecture Tour'   => 'Guided Architecture & Art Tour (45 mins)',
                    'Private Collector Viewing'  => 'Private Viewing / Collector Session',
                    'Educational & Group Visit'  => 'Educational / Group Study Visit',
                ];
                foreach ($visitTypes as $val => $lbl):
              ?>
                <option value="<?= esc($val, 'attr') ?>" <?= $oldVisitType === $val ? 'selected' : '' ?>><?= esc($lbl) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-grid-2">
            <div>
              <label for="visit-date" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Date *</label>
              <input type="date" class="f" id="visit-date" name="visit_date" min="<?= esc($tomorrow, 'attr') ?>" value="<?= esc((string) old('visit_date', $tomorrow)) ?>" required>
            </div>
            <div>
              <label for="visit-slot" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Time Slot</label>
              <select class="f" id="visit-slot" name="visit_slot" required>
                <?php
                  $oldSlot = (string) old('visit_slot', 'Morning (10:00 - 12:00)');
                  $slots = [
                      'Morning (10:00 - 12:00)',
                      'Afternoon (13:30 - 15:30)',
                      'Late Afternoon (16:00 - 18:00)',
                  ];
                  foreach ($slots as $s):
                ?>
                  <option value="<?= esc($s, 'attr') ?>" <?= $oldSlot === $s ? 'selected' : '' ?>><?= esc($s) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div class="form-grid-2">
            <div>
              <label for="visit-party" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Party Size</label>
              <select class="f" id="visit-party" name="party_size" required>
                <?php
                  $oldParty = (string) old('party_size', '2');
                  foreach (['1' => '1 Person', '2' => '2 Persons', '3-4' => '3 - 4 Persons', '5+' => '5+ Persons (Private Group)'] as $val => $lbl):
                ?>
                  <option value="<?= esc($val, 'attr') ?>" <?= $oldParty === $val ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="visit-lang" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Language</label>
              <select class="f" id="visit-lang" name="language">
                <?php $oldLang = (string) old('language', 'English'); ?>
                <option value="Thai" <?= $oldLang === 'Thai' ? 'selected' : '' ?>>Thai (ภาษาไทย)</option>
                <option value="English" <?= $oldLang === 'English' ? 'selected' : '' ?>>English</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 16px;">
            <label for="visit-name" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name *</label>
            <input type="text" class="f" id="visit-name" name="name" placeholder="First and last name" required value="<?= esc((string) old('name')) ?>">
          </div>

          <div class="form-grid-2">
            <div>
              <label for="visit-email" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address *</label>
              <input type="email" class="f" id="visit-email" name="email" placeholder="name@example.com" required value="<?= esc((string) old('email')) ?>">
            </div>
            <div>
              <label for="visit-phone" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone / LINE ID *</label>
              <input type="tel" class="f" id="visit-phone" name="phone" placeholder="08x-xxx-xxxx" required value="<?= esc((string) old('phone')) ?>">
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label for="visit-notes" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Special Inquiries / Needs (Optional)</label>
            <input type="text" class="f" id="visit-notes" name="notes" placeholder="e.g. Accessibility needs, interest in specific artworks, arrival by car" value="<?= esc((string) old('notes')) ?>">
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" name="consent" value="1" required style="margin-top: 3px;">
              <span>I understand that <?= esc((string) ($sp['name_en'] ?? 'Sansai Art Space')) ?> is an active exhibition venue and agree to the gallery visitor etiquette.</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Confirm Visit Appointment</button>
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
