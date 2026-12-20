<?= $this->extend('frontend/layouts/main') ?>
<?php
  $exhibitions = is_array($dbExhibitions ?? null) ? $dbExhibitions : [];
  $selected    = is_array($selectedEvent ?? null) ? $selectedEvent : null;
  $coverImg    = ($selected && ! empty($selected['cover_media_uid']))
      ? site_url('media/' . rawurlencode((string) $selected['cover_media_uid']))
      : '';
  $dateRange = '';
  if ($selected) {
      $s = trim((string) ($selected['start_date'] ?? ''));
      $e = trim((string) ($selected['end_date'] ?? ''));
      if ($s !== '' && $e !== '') {
          $dateRange = "{$s} – {$e}";
      } elseif ($s !== '') {
          $dateRange = "From {$s}";
      } else {
          $dateRange = 'Upcoming';
      }
  }
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Book Event &amp; RSVP — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="book-event" data-db-authoritative="1">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('events') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Events</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">

      <!-- Event Information Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <?php if ($selected): ?>
          <div class="eyebrow"><?= esc(ucfirst((string) ($selected['pillar'] ?? 'Art')) . ' · ' . $dateRange) ?></div>
          <h2 style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;"><?= esc((string) ($selected['title_en'] ?? 'Event')) ?></h2>
          <div class="meta" style="margin-bottom: 20px;"><?= esc((string) ($selected['space_name_en'] ?? 'Sansai Art Space · Chiang Mai')) ?></div>
          <?php if ($coverImg !== ''): ?>
            <div class="img" style="aspect-ratio: 16/10; margin-bottom: 24px; background-size: cover; background-position: center; background-image: url('<?= esc($coverImg, 'attr') ?>');"></div>
          <?php endif; ?>
          <p class="lead" style="font-size: 16px; margin-bottom: 24px;">
            <?= esc((string) ($selected['description_en'] ?? 'Reserve your place for this programme session at The Space.')) ?>
          </p>
        <?php else: ?>
          <div class="eyebrow">Events &amp; Programmes</div>
          <h2 style="font-size: 38px; margin-bottom: 12px; line-height: 1.15;">Upcoming Gatherings</h2>
          <p class="lead" style="font-size: 16px; margin-bottom: 24px;">
            There are currently no published exhibitions or events open for direct selection, but you may submit a general RSVP request below.
          </p>
        <?php endif; ?>

        <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
          <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
            <tr>
              <td style="padding: 8px 0; color: var(--stone); width: 35%;">Admission</td>
              <td style="padding: 8px 0; font-weight: 500;">Complimentary / RSVP Required</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Location</td>
              <td style="padding: 8px 0;"><?= esc((string) ($selected['space_name_en'] ?? 'Sansai Art Space, Chiang Mai')) ?></td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Confirmation</td>
              <td style="padding: 8px 0;">Gallery team will confirm via email or phone</td>
            </tr>
          </table>
        </div>
      </div>

      <!-- Booking Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="booking-container">
        <div class="eyebrow">Tickets &amp; Attendance</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Book your place</h2>
        <p class="note" style="margin-bottom: 24px;">Space is limited to ensure an intimate viewing experience.</p>

        <?php if (session()->getFlashdata('contact_success')): ?>
          <div style="background:#E8F5E9;border:1px solid #A5D6A7;color:#2E7D32;padding:16px;border-radius:4px;margin-bottom:20px;" role="status">
            <div style="font-weight:600;margin-bottom:4px;">Reservation Request Received</div>
            <div><?= esc((string) session()->getFlashdata('contact_success')) ?></div>
            <?php if (session()->getFlashdata('contact_ref')): ?>
              <div style="margin-top:8px;font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:600;color:var(--teak);"><?= esc((string) session()->getFlashdata('contact_ref')) ?></div>
            <?php endif; ?>
            <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap;">
              <a href="<?= site_url('events') ?>" class="btn ghost" style="padding:8px 16px;font-size:11px;">View All Events</a>
              <a href="<?= site_url('sansai') ?>" class="btn" style="padding:8px 16px;font-size:11px;">Explore The Space</a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('contact_error')): ?>
          <div style="background:#FDF2F2;border:1px solid #F5C2C2;color:#8E2B26;padding:12px 14px;border-radius:4px;margin-bottom:20px;" role="alert">
            <?= esc((string) session()->getFlashdata('contact_error')) ?>
          </div>
        <?php endif; ?>

        <form id="event-booking-form" method="post" action="<?= site_url('contact/submit') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="contact_channel" value="event_booking">
          <input type="hidden" name="return_to" value="book-event">

          <div style="margin-bottom: 16px;">
            <label for="book-ev-select" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Programme / Event</label>
            <?php if (! empty($exhibitions)): ?>
              <select class="f" id="book-ev-select" name="event_title" onchange="const opt=this.options[this.selectedIndex];if(opt&&opt.dataset.id)window.location.href='<?= esc(site_url('book-event'), 'js') ?>?id='+encodeURIComponent(opt.dataset.id)" required>
                <?php foreach ($exhibitions as $ex): ?>
                  <?php
                    $isSel = $selected && (int) $selected['id'] === (int) $ex['id'];
                    $evVal = (string) ($ex['title_en'] ?? 'Event');
                  ?>
                  <option value="<?= esc($evVal, 'attr') ?>" data-id="<?= (int) $ex['id'] ?>" <?= $isSel ? 'selected' : '' ?>><?= esc($evVal) ?> (<?= esc(ucfirst((string) ($ex['pillar'] ?? 'Art'))) ?>)</option>
                <?php endforeach; ?>
              </select>
            <?php else: ?>
              <input type="text" class="f" id="book-ev-select" name="event_title" placeholder="Name of event or programme" required value="<?= esc((string) old('event_title')) ?>">
            <?php endif; ?>
          </div>

          <div class="form-grid-2">
            <div>
              <label for="book-guests" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Number of Guests</label>
              <select class="f" id="book-guests" name="guests" required>
                <?php
                  $oldGuests = (string) old('guests', '2');
                  foreach (['1' => '1 Person', '2' => '2 Persons', '3' => '3 Persons', '4' => '4 Persons'] as $val => $lbl):
                ?>
                  <option value="<?= esc($val, 'attr') ?>" <?= $oldGuests === $val ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div>
              <label for="book-session" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Session Time</label>
              <select class="f" id="book-session" name="session_time" required>
                <?php
                  $oldSession = (string) old('session_time', '16:00 - 18:00');
                  foreach (['16:00 - 18:00' => 'Dusk Session (16:00 - 18:00)', '18:30 - 20:30' => 'Evening Session (18:30 - 20:30)'] as $val => $lbl):
                ?>
                  <option value="<?= esc($val, 'attr') ?>" <?= $oldSession === $val ? 'selected' : '' ?>><?= esc($lbl) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 16px;">
            <label for="book-name" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Full Name *</label>
            <input type="text" class="f" id="book-name" name="name" placeholder="First and last name" required value="<?= esc((string) old('name')) ?>">
          </div>

          <div class="form-grid-2">
            <div>
              <label for="book-email" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address *</label>
              <input type="email" class="f" id="book-email" name="email" placeholder="name@example.com" required value="<?= esc((string) old('email')) ?>">
            </div>
            <div>
              <label for="book-phone" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone / LINE ID *</label>
              <input type="tel" class="f" id="book-phone" name="phone" placeholder="08x-xxx-xxxx" required value="<?= esc((string) old('phone')) ?>">
            </div>
          </div>

          <div style="margin-bottom: 20px;">
            <label for="book-notes" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Notes or Accessibility Needs (Optional)</label>
            <input type="text" class="f" id="book-notes" name="notes" placeholder="e.g. Accessibility assistance, arrival time" value="<?= esc((string) old('notes')) ?>">
          </div>

          <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
            <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
              <input type="checkbox" name="consent" value="1" required style="margin-top: 3px;">
              <span>I confirm attendance and agree to receive event access details and reminders.</span>
            </label>
          </div>

          <button type="submit" class="btn" style="width: 100%; padding: 14px; font-size: 13px;">Confirm RSVP &amp; Request Pass</button>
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
