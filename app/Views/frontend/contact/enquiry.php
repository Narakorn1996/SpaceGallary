<?= $this->extend('frontend/layouts/main') ?>
<?php
  $artworks    = is_array($dbArtworks ?? null) ? $dbArtworks : [];
  $selected    = is_array($selectedArtwork ?? null) ? $selectedArtwork : null;
  $requestedId = (string) ($requestedId ?? '');
  $selImg      = ($selected && ! empty($selected['main_media_uid']))
      ? site_url('media/' . rawurlencode((string) $selected['main_media_uid']))
      : '';
  $selPrice = '';
  if ($selected) {
      if ((int) ($selected['is_price_tbc'] ?? 0) === 1 || $selected['price_usd'] === null || $selected['price_usd'] === '') {
          $selPrice = 'Price TBC';
      } else {
          $selPrice = '$' . number_format((float) $selected['price_usd'], 0) . ' USD';
      }
  }
  $selStatus = $selected ? ucfirst(strtolower((string) ($selected['status'] ?? 'available'))) : '';
?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Artwork Enquiry — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="artwork-enquiry" data-db-authoritative="1">
  <div class="wrap">
    <div style="margin-bottom: 24px;">
      <a href="<?= site_url('shop') ?>" class="btn ghost" style="padding: 8px 18px; font-size: 11px;">← Back to Shop</a>
    </div>

    <div class="g2" style="align-items: flex-start; gap: 50px;">

      <!-- Artwork Details Card -->
      <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
        <?php if (! $selected): ?>
          <div style="background:#FFEBEE;border:1px solid #EF9A9A;color:#8E2B26;padding:12px 14px;border-radius:4px;font-size:13px;margin-bottom:14px;">
            <?= $requestedId !== ''
                ? esc('Artwork "' . $requestedId . '" is currently unavailable or not found.')
                : 'No artworks are currently available for enquiry.' ?>
            <div style="margin-top:10px;">
              <a href="<?= site_url('shop') ?>" class="btn ghost" style="padding:8px 14px;font-size:11px;">Browse Available Works</a>
            </div>
          </div>
          <div class="eyebrow">Artwork Unavailable</div>
          <h2 style="font-size: 38px; margin-bottom: 6px; line-height: 1.15;">Requested artwork is unavailable</h2>
        <?php else: ?>
          <?php
            $artistName = (string) ($selected['artist_name_en'] ?? 'The Space Artist');
            $series     = trim((string) ($selected['series_theme'] ?? ''));
          ?>
          <div class="eyebrow"><?= esc($series !== '' ? "{$artistName} · {$series}" : $artistName) ?></div>
          <h2 style="font-size: 38px; margin-bottom: 6px; line-height: 1.15;"><?= esc((string) ($selected['title_en'] ?? $selected['artwork_code'])) ?></h2>
          <?php if (! empty($selected['title_th'])): ?>
            <div style="font-size: 16px; color: #6b625b; margin-bottom: 14px;"><?= esc((string) $selected['title_th']) ?></div>
          <?php endif; ?>
          <div style="font-size: 24px; font-weight: 500; color: var(--teak); margin-bottom: 20px;">
            <?php if ($selStatus === 'Available'): ?>
              <?= esc($selPrice) ?>
            <?php else: ?>
              <span class="st"><?= esc($selStatus) ?></span>
            <?php endif; ?>
          </div>

          <div style="background: var(--paper); padding: 20px; border: 1px solid #ddd5c6; margin-bottom: 24px; text-align: center;">
            <?php if ($selImg !== ''): ?>
              <img id="enq-art-img" src="<?= esc($selImg, 'attr') ?>" alt="<?= esc((string) ($selected['title_en'] ?? 'Artwork'), 'attr') ?>" style="max-width: 100%; max-height: 420px; object-fit: contain; filter: drop-shadow(0 12px 20px rgba(40,25,15,.25));">
            <?php else: ?>
              <div style="padding:48px 16px;color:var(--stone);font-size:13px;">Image forthcoming</div>
            <?php endif; ?>
            <?php
              $extraImages = is_array($selected['images'] ?? null) ? $selected['images'] : [];
              if (! empty($extraImages)):
            ?>
              <div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-top:12px;">
                <?php if ($selImg !== ''): ?>
                  <button type="button" title="Main image" onclick="document.getElementById('enq-art-img').src=this.dataset.src" data-src="<?= esc($selImg, 'attr') ?>" style="width:52px;height:52px;padding:2px;border:1px solid #cfc5b3;background:#fff;border-radius:3px;cursor:pointer;">
                    <img src="<?= esc($selImg, 'attr') ?>" alt="Main image" style="width:100%;height:100%;object-fit:cover;display:block;">
                  </button>
                <?php endif; ?>
                <?php foreach ($extraImages as $img): ?>
                  <?php if (! empty($img['media_uid'])): ?>
                    <?php $thumbUrl = site_url('media/' . rawurlencode((string) $img['media_uid'])); ?>
                    <button type="button" title="<?= esc((string) ($img['role'] ?? 'Additional image'), 'attr') ?>" onclick="const main=document.getElementById('enq-art-img');if(main)main.src=this.dataset.src" data-src="<?= esc($thumbUrl, 'attr') ?>" style="width:52px;height:52px;padding:2px;border:1px solid #cfc5b3;background:#fff;border-radius:3px;cursor:pointer;">
                      <img src="<?= esc($thumbUrl, 'attr') ?>" alt="<?= esc((string) ($img['role'] ?? 'Detail'), 'attr') ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                    </button>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <div style="border-top: 1px solid #ddd5c6; padding-top: 20px;">
            <table style="width: 100%; font-size: 14px; border-collapse: collapse;">
              <?php
                $metaRows = [
                    'Artist'         => $artistName,
                    'Original Title' => $selected['title_th'] ?? '',
                    'Series'         => $selected['series_theme'] ?? '',
                    'Medium'         => $selected['medium_tech'] ?? '',
                    'Dimensions'     => $selected['dimensions'] ?? '',
                    'Year'           => $selected['year_label'] ?? '',
                    'Status'         => $selStatus,
                    'Location'       => 'Sansai Art Space, Chiang Mai',
                    'Reference No.'  => $selected['artwork_code'] ?? '',
                ];
                foreach ($metaRows as $label => $val):
                    if (trim((string) $val) === '') continue;
              ?>
                <tr>
                  <td style="padding: 7px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone); width: 38%;"><?= esc($label) ?></td>
                  <td style="padding: 7px 0; border-bottom: 1px solid #ddd5c6; font-weight: 500;"><?= esc((string) $val) ?></td>
                </tr>
              <?php endforeach; ?>
            </table>
          </div>

          <?php if (! empty($selected['description_en'])): ?>
            <div style="border-top: 1px solid #ddd5c6; padding-top: 18px; margin-top: 18px;">
              <div class="eyebrow" style="margin-bottom: 6px;">Artwork Notes</div>
              <p style="font-size: 14px; color: #5a524c; line-height: 1.6; margin: 0;"><?= nl2br(esc((string) $selected['description_en'])) ?></p>
            </div>
          <?php endif; ?>

          <?php if (! empty($selected['video_url'])): ?>
            <div style="border-top: 1px solid #ddd5c6; padding-top: 20px; margin-top: 20px;">
              <div class="eyebrow" style="margin-bottom: 6px;">Artwork Video</div>
              <?php if (! empty($selected['video_title'])): ?>
                <h3 style="font-size: 18px; margin: 0 0 10px; font-weight: 500;"><?= esc((string) $selected['video_title']) ?></h3>
              <?php endif; ?>
              <a href="<?= esc((string) $selected['video_url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn ghost" style="padding: 8px 14px; font-size: 11px;">Open Video ↗</a>
            </div>
          <?php endif; ?>

          <div style="background: var(--paper); padding: 18px; border: 1px solid #ddd5c6; margin-top: 24px; font-size: 13px; color: #5a524c; line-height: 1.7;">
            <strong>Gallery Guarantee:</strong> Every original work comes with an official Certificate of Authenticity signed by the artist. Physical viewing available at Sansai Art Space by appointment.
          </div>
        <?php endif; ?>
      </div>

      <!-- Enquiry Form -->
      <div style="background: var(--paper); padding: 36px; border: 1px solid #d9d0bf;" id="enquiry-form-container">
        <div class="eyebrow">Acquisition &amp; Consultation</div>
        <h2 style="font-size: 32px; margin-bottom: 8px;">Artwork Enquiry</h2>
        <p class="note" style="margin-bottom: 24px;">Please complete the form below. A gallery representative will respond within 24 hours.</p>

        <?php if (session()->getFlashdata('contact_success')): ?>
          <div style="background:#E8F5E9;border:1px solid #A5D6A7;color:#2E7D32;padding:16px;border-radius:4px;margin-bottom:20px;" role="status">
            <div style="font-weight:600;margin-bottom:4px;">Enquiry Received</div>
            <div><?= esc((string) session()->getFlashdata('contact_success')) ?></div>
            <?php if (session()->getFlashdata('contact_ref')): ?>
              <div style="margin-top:8px;font-family:'Cormorant Garamond',serif;font-size:24px;font-weight:600;color:var(--teak);"><?= esc((string) session()->getFlashdata('contact_ref')) ?></div>
            <?php endif; ?>
            <div style="margin-top:12px;">
              <a href="<?= site_url('shop') ?>" class="btn ghost" style="padding:8px 16px;font-size:11px;">Browse More Works</a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('contact_error')): ?>
          <div style="background:#FDF2F2;border:1px solid #F5C2C2;color:#8E2B26;padding:12px 14px;border-radius:4px;margin-bottom:20px;" role="alert">
            <?= esc((string) session()->getFlashdata('contact_error')) ?>
          </div>
        <?php endif; ?>

        <?php if (! empty($artworks)): ?>
          <form id="art-enquiry-form" method="post" action="<?= site_url('contact/submit') ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="contact_channel" value="artwork_enquiry">
            <input type="hidden" name="return_to" value="enquiry">
            <input type="hidden" name="artwork_id" value="<?= $selected ? (int) $selected['id'] : '' ?>">

            <div style="margin-bottom: 16px;">
              <label for="enq-select" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Selected Artwork</label>
              <select class="f" id="enq-select" onchange="if(this.value) window.location.href='<?= esc(site_url('enquiry'), 'js') ?>?id=' + encodeURIComponent(this.value)" required>
                <?php foreach ($artworks as $aw): ?>
                  <?php
                    $isSel = $selected && (int) $selected['id'] === (int) $aw['id'];
                    $awPrice = ((int) ($aw['is_price_tbc'] ?? 0) === 1 || $aw['price_usd'] === null || $aw['price_usd'] === '')
                        ? 'Price TBC'
                        : '$' . number_format((float) $aw['price_usd'], 0) . ' USD';
                    $awLabel = ($aw['title_en'] ?? $aw['artwork_code'])
                        . (! empty($aw['title_th']) ? ' (' . $aw['title_th'] . ')' : '')
                        . ' — ' . ($aw['artist_name_en'] ?? 'The Space Artist')
                        . ' — ' . (strtolower((string) ($aw['status'] ?? 'available')) === 'available' ? $awPrice : ucfirst((string) $aw['status']));
                  ?>
                  <option value="<?= (int) $aw['id'] ?>" <?= $isSel ? 'selected' : '' ?>><?= esc($awLabel) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div style="margin-bottom: 16px;">
              <label for="enq-type" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Nature of Enquiry</label>
              <select class="f" id="enq-type" name="enquiry_type" required>
                <?php
                  $oldType = (string) old('enquiry_type', 'Price & Purchase Terms');
                  $types = [
                      'Price & Purchase Terms',
                      'Certificate of Authenticity & Provenance',
                      'Insured Shipping & Custom Crating Quote',
                      'Framing & Conservation Options',
                      'Schedule a Private Gallery Viewing',
                  ];
                  foreach ($types as $t):
                ?>
                  <option value="<?= esc($t, 'attr') ?>" <?= $oldType === $t ? 'selected' : '' ?>><?= esc($t) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div style="margin-bottom: 16px;">
              <label for="enq-name" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Collector / Inquirer Full Name *</label>
              <input type="text" class="f" id="enq-name" name="name" placeholder="First and last name" required value="<?= esc((string) old('name')) ?>">
            </div>

            <div class="form-grid-2">
              <div>
                <label for="enq-email" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Email Address *</label>
                <input type="email" class="f" id="enq-email" name="email" placeholder="name@example.com" required value="<?= esc((string) old('email')) ?>">
              </div>
              <div>
                <label for="enq-phone" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Phone / LINE ID / WhatsApp *</label>
                <input type="tel" class="f" id="enq-phone" name="phone" placeholder="08x-xxx-xxxx" required value="<?= esc((string) old('phone')) ?>">
              </div>
            </div>

            <div class="form-grid-2">
              <div>
                <label for="enq-city" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Destination / City *</label>
                <input type="text" class="f" id="enq-city" name="city" placeholder="e.g. Bangkok, Chiang Mai, Overseas" required value="<?= esc((string) old('city')) ?>">
              </div>
              <div>
                <label for="enq-channel" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Preferred Contact Channel</label>
                <select class="f" id="enq-channel" name="preferred_channel">
                  <?php
                    $oldPref = (string) old('preferred_channel', 'Email');
                    foreach (['Email', 'LINE', 'Phone Call', 'WhatsApp'] as $ch):
                  ?>
                    <option value="<?= esc($ch, 'attr') ?>" <?= $oldPref === $ch ? 'selected' : '' ?>><?= esc($ch) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div style="margin-bottom: 20px;">
              <label for="enq-message" style="display: block; font-size: 12px; letter-spacing: .12em; text-transform: uppercase; margin-bottom: 6px; font-weight: 500;">Specific Questions or Message (Optional)</label>
              <textarea class="f" id="enq-message" name="message" rows="3" style="resize: vertical;" placeholder="Inquire about delivery timeline, custom framing, or payment installments..."><?= esc((string) old('message')) ?></textarea>
            </div>

            <div style="margin-bottom: 24px; font-size: 13px; color: var(--stone);">
              <label style="display: flex; align-items: flex-start; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="consent" value="1" required style="margin-top: 3px;">
                <span>I consent to the processing of my contact details for this inquiry in accordance with the gallery <a href="<?= site_url('privacy-pdpa') ?>" style="color:var(--teak);text-decoration:underline;">privacy policy</a>.</span>
              </label>
            </div>

            <div style="display: flex; gap: 12px;">
              <button type="submit" class="btn" style="flex: 1; padding: 14px; font-size: 13px;">Submit Enquiry</button>
              <a href="<?= site_url('shop') ?>" class="btn ghost">Back to Shop</a>
            </div>
          </form>
        <?php endif; ?>
      </div>

    </div>
  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>

<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
