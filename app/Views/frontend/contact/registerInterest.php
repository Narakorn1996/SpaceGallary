<?= $this->extend('frontend/layouts/main') ?>
<?php
  $sp          = is_array($dbSpace ?? null) ? $dbSpace : [];
  $heroImg     = ! empty($sp['hero_media_uid']) ? site_url('media/' . rawurlencode((string) $sp['hero_media_uid'])) : '';
  $wineEnabled = ! empty($siteSettings['wineEnabled']);
  $selectedPrj = trim((string) old('project', (string) ($selectedProject ?? '')));

  $projectOptions = [];
  if ($wineEnabled) {
      $projectOptions[] = 'Space No. 02 — Wine & the table';
  }
  $projectOptions = array_merge($projectOptions, [
      'Bangkok Project Space',
      'Collector Previews & Art Editions',
      'Public Policy & Dialogues',
      'All Future Programmes',
  ]);
  $activeProject = 'All Future Programmes';
  if ($selectedPrj !== '') {
      foreach ($projectOptions as $opt) {
          if (stripos($opt, $selectedPrj) !== false) {
              $activeProject = $opt;
              break;
          }
      }
  }
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register Interest — The Collected Space Network</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="register-interest" data-db-authoritative="1">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('spaces') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Spaces</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">

      <!-- Network Information Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <div class="eyebrow">A Growing Network</div>
        <h2 style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;">Future Spaces</h2>
        <div class="meta" style="margin-bottom: 20px;"><?= $wineEnabled ? 'Wine · The Table · Urban Project Spaces' : 'Art · Dialogues · Urban Project Spaces' ?></div>

        <?php if ($heroImg !== ''): ?>
          <div class="img" style="aspect-ratio: 16/10; margin-bottom: 24px; background-size: cover; background-position: center; background-image: url('<?= esc($heroImg, 'attr') ?>');"></div>
        <?php endif; ?>

        <p class="lead" style="font-size: 16px; margin-bottom: 20px;">
          The Space is developing new physical venues across Thailand, each exploring specific threads of our project: <?= $wineEnabled ? 'natural wine, ' : '' ?>architectural living, dialogues, and health.
        </p>

        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <h3 style="font-size: 18px; margin-bottom: 12px;">What you will receive</h3>
          <ul style="font-size: 14px; color: #5a524c; line-height: 1.8; padding-left: 20px;">
            <li>First invitations to soft openings and inaugural previews</li>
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

        <?php if (session()->getFlashdata('contact_success')): ?>
          <div style="background:#E8F5E9;border:1px solid #A5D6A7;color:#2E7D32;padding:16px;border-radius:4px;margin-bottom:20px;" role="status">
            <div style="font-weight:600;margin-bottom:4px;">Registration Received</div>
            <div><?= esc((string) session()->getFlashdata('contact_success')) ?></div>
            <?php if (session()->getFlashdata('contact_ref')): ?>
              <div style="margin-top:8px;font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:600;color:var(--teak);"><?= esc((string) session()->getFlashdata('contact_ref')) ?></div>
            <?php endif; ?>
            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
              <a href="<?= site_url('spaces') ?>" class="btn ghost" style="padding:8px 16px;font-size:11px;">View All Spaces</a>
              <a href="<?= site_url('journal') ?>" class="btn" style="padding:8px 16px;font-size:11px;">Read Our Journal</a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('contact_error')): ?>
          <div style="background:#FDF2F2;border:1px solid #F5C2C2;color:#8E2B26;padding:12px 14px;border-radius:4px;margin-bottom:20px;" role="alert">
            <?= esc((string) session()->getFlashdata('contact_error')) ?>
          </div>
        <?php endif; ?>

        <form id="interest-form" method="post" action="<?= site_url('contact/submit') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="contact_channel" value="register_interest">
          <input type="hidden" name="return_to" value="register-interest">

          <div style="margin-bottom: 16px;">
            <label for="reg-project" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Programme / Location of Interest</label>
            <select class="f" id="reg-project" name="project" required>
              <?php foreach ($projectOptions as $opt): ?>
                <option value="<?= esc($opt, 'attr') ?>" <?= $activeProject === $opt ? 'selected' : '' ?>><?= esc($opt) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div style="margin-bottom: 16px;">
            <label for="reg-name" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name *</label>
            <input type="text" class="f" id="reg-name" name="name" placeholder="First and last name" required value="<?= esc((string) old('name')) ?>">
          </div>

          <div class="form-grid-2">
            <div>
              <label for="reg-email" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address *</label>
              <input type="email" class="f" id="reg-email" name="email" placeholder="name@example.com" required value="<?= esc((string) old('email')) ?>">
            </div>
            <div>
              <label for="reg-phone" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone (Optional)</label>
              <input type="tel" class="f" id="reg-phone" name="phone" placeholder="08x-xxx-xxxx" value="<?= esc((string) old('phone')) ?>">
            </div>
          </div>

          <div class="form-grid-2">
            <div>
              <label for="reg-city" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">City / Province *</label>
              <input type="text" class="f" id="reg-city" name="city" placeholder="e.g. Chiang Mai, Bangkok" required value="<?= esc((string) old('city')) ?>">
            </div>
            <div>
              <label for="reg-role" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Primary Engagement</label>
              <select class="f" id="reg-role" name="role">
                <?php
                  $oldRole = (string) old('role', 'Art & Design Enthusiast');
                  $roles = [
                      'Art & Design Enthusiast',
                      'Art Collector / Patron',
                  ];
                  if ($wineEnabled) {
                      $roles[] = 'Wine & Culinary Maker';
                  }
                  $roles = array_merge($roles, [
                      'Artist / Architect / Designer',
                      'Policy & Civic Researcher',
                      'Press / Media',
                  ]);
                  foreach ($roles as $r):
                ?>
                  <option value="<?= esc($r, 'attr') ?>" <?= $oldRole === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label for="reg-message" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">How would you like to collaborate or participate? (Optional)</label>
            <textarea class="f" id="reg-message" name="message" rows="3" style="resize: vertical;" placeholder="Tell us about your interests, potential collaborations, or ideas for new spaces..."><?= esc((string) old('message')) ?></textarea>
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" name="consent" value="1" required style="margin-top: 3px;">
              <span>I consent to receive occasional dispatches, private invitations, and announcements from The Space under the <a href="<?= site_url('privacy-pdpa') ?>" style="color:var(--teak);text-decoration:underline;">PDPA framework</a>.</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Register Interest</button>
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
