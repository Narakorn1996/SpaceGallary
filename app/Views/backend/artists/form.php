<?= $this->extend('backend/layouts/main') ?>
<?php
$a        = $dbArtist ?? null;
$isEdit   = is_array($a) && ! empty($a['id']);
$id       = $isEdit ? (int) $a['id'] : 0;
$vToken   = $isEdit ? (string) ($a['version_token'] ?? '') : '';
$val      = static fn (string $k, string $def = ''): string => $isEdit ? (string) ($a[$k] ?? $def) : $def;
$chk      = static fn (string $k, bool $def = false): bool => $isEdit ? ! empty($a[$k]) : $def;
$socialMap = [];
foreach (($a['social_links'] ?? []) as $sl) {
    $socialMap[$sl['platform']] = $sl;
}
$eduList    = $a['education'] ?? [];
$exhList    = $a['exhibitions'] ?? [];
$curExhList = $a['current_exhibitions'] ?? [];
$galList    = $a['gallery'] ?? [];
$vidList    = $a['videos'] ?? [];
$awList     = $a['awards'] ?? [];
$awReady    = ! empty($a['awards_grant_ready']);
$isCurExh   = count($curExhList) > 0;
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isEdit ? 'Edit Artist — ' . esc($val('name_en')) : 'Add New Artist' ?> | The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .af-tabs { display:flex; flex-wrap:wrap; gap:6px; border-bottom:2px solid var(--border-color); margin-bottom:20px; }
    .af-tab { background:#FAF8F3; border:1px solid #DDD5C6; border-bottom:none; border-radius:6px 6px 0 0; padding:10px 16px; cursor:pointer; font:inherit; font-size:13px; font-weight:600; color:#6b625b; }
    .af-tab.active { background:#fff; color:#4A2E22; border-color:var(--primary-btn); margin-bottom:-2px; padding-bottom:12px; }
    .af-panel { display:none; }
    .af-panel.active { display:block; }
    .card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:20px; margin-bottom:18px; }
    .card h4 { margin:0 0 12px; color:#4A2E22; border-bottom:1px solid #EAE4D9; padding-bottom:8px; font-size:15px; }
    .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
    @media (max-width: 900px) { .grid-2, .grid-3 { grid-template-columns:1fr; } }
    .field label { display:block; font-size:12px; font-weight:600; margin-bottom:4px; color:#4A2E22; }
    .field input, .field textarea, .field select { width:100%; padding:8px 10px; border:1px solid #cfc5b3; border-radius:4px; font:inherit; box-sizing:border-box; }
    .child-row { border:1px solid #EAE4D9; background:#FAF8F3; border-radius:6px; padding:10px 12px; margin-bottom:8px; display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap; }
    .af-btn-secondary { background:#fff; color:#4A2E22; border:1px solid #cfc5b3; padding:6px 12px; border-radius:4px; cursor:pointer; font:inherit; font-size:12px; text-decoration:none; display:inline-block; }
    .af-btn-danger { background:#FDECEA; color:#8E2B26; border:1px solid #F5C6C3; padding:5px 10px; border-radius:4px; cursor:pointer; font-size:12px; }
    .af-badge { display:inline-block; padding:3px 8px; border-radius:4px; font-size:11px; font-weight:600; }
    .af-badge-yes { background:#E8F5E9; color:#2E7D32; }
    .af-badge-no { background:#EDE6D8; color:#6b625b; }
    .af-modal-bg { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.45); z-index:9999; align-items:center; justify-content:center; padding:20px; }
    .af-modal-bg.open { display:flex; }
    .af-modal { background:#fff; border-radius:8px; max-width:780px; width:100%; max-height:86vh; overflow:auto; padding:24px; border:1px solid #DDD5C6; }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content">
  <div class="topbar">
    <div>
      <h1><?= $isEdit ? 'Edit Artist Profile' : 'Add New Artist' ?></h1>
      <p style="font-size:13px;color:#6b625b;margin-top:4px;">Authoritative MariaDB · 5-Tab Profile Editor</p>
    </div>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <button type="button" class="af-btn-secondary" id="btn-open-preview">Preview Profile</button>
      <a href="<?= site_url('backend/artists') ?>" class="af-btn-secondary">← Back to Artists</a>
    </div>
  </div>

  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <!-- 5-Tab Bar -->
    <div class="af-tabs" role="tablist">
      <button type="button" class="af-tab active" data-tab="tab-basic">1. Basic Information</button>
      <button type="button" class="af-tab" data-tab="tab-bio">2. Biography &amp; Statement</button>
      <button type="button" class="af-tab" data-tab="tab-media">3. Photos &amp; Videos</button>
      <button type="button" class="af-tab" data-tab="tab-career">4. Career &amp; Exhibitions</button>
      <button type="button" class="af-tab" data-tab="tab-publish">5. Publishing &amp; Presence</button>
    </div>

    <!-- Main Profile Form (spans Tabs 1, 2, 5 via shared form attribute) -->
    <form method="post" action="<?= site_url('backend/artists/save') ?>" id="artist-main-form">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc($vToken, 'attr') ?>">

      <!-- TAB 1: Basic Information -->
      <div class="af-panel active" id="tab-basic">
        <div class="card">
          <h4>Basic Information</h4>
          <div class="grid-3">
            <div class="field"><label for="f-id">Artist ID (Stable · Read-only)</label><input type="text" id="f-id" value="<?= esc($val('artist_code', '(Auto-generated on save)'), 'attr') ?>" readonly style="background:#FAF8F3;color:#6b625b;"></div>
            <div class="field"><label for="f-name">Artist Name (EN) *</label><input type="text" id="f-name" name="name_en" required value="<?= esc($val('name_en'), 'attr') ?>"></div>
            <div class="field"><label for="f-name-th">Artist Name (TH)</label><input type="text" id="f-name-th" name="name_th" value="<?= esc($val('name_th'), 'attr') ?>"></div>
          </div>
          <div class="grid-3">
            <div class="field"><label for="f-alias">Alias / Professional Name</label><input type="text" id="f-alias" name="alias" value="<?= esc($val('alias'), 'attr') ?>"></div>
            <div class="field"><label for="f-slug">URL Slug *</label><input type="text" id="f-slug" name="slug" required value="<?= esc($val('slug'), 'attr') ?>"></div>
            <div class="field"><label for="f-specialty">Specialty</label><input type="text" id="f-specialty" name="specialty" value="<?= esc($val('specialty'), 'attr') ?>"></div>
          </div>
          <div class="grid-3">
            <div class="field"><label for="f-nationality">Nationality</label><input type="text" id="f-nationality" name="nationality" value="<?= esc($val('nationality'), 'attr') ?>"></div>
            <div class="field"><label for="f-based-in">Based In</label><input type="text" id="f-based-in" name="based_in" value="<?= esc($val('based_in'), 'attr') ?>"></div>
            <div class="field"><label for="f-style">Artistic Style</label><input type="text" id="f-style" name="artistic_style" value="<?= esc($val('artistic_style'), 'attr') ?>"></div>
          </div>
          <div class="grid-3">
            <div class="field"><label for="f-portrait-alt-en">Portrait Alt (EN)</label><input type="text" id="f-portrait-alt-en" name="portrait_alt_en" value="<?= esc($val('portrait_alt_en'), 'attr') ?>"></div>
            <div class="field"><label for="f-portrait-alt-th">Portrait Alt (TH)</label><input type="text" id="f-portrait-alt-th" name="portrait_alt_th" value="<?= esc($val('portrait_alt_th'), 'attr') ?>"></div>
            <div class="field"><label for="f-portrait-credit">Portrait Credit</label><input type="text" id="f-portrait-credit" name="portrait_credit" value="<?= esc($val('portrait_credit'), 'attr') ?>"></div>
          </div>
          <div style="margin-top:14px;"><button type="submit" class="btn">Save Artist Profile</button></div>
        </div>
      </div>

      <!-- TAB 2: Biography & Statement -->
      <div class="af-panel" id="tab-bio">
        <div class="card">
          <h4>Biography &amp; Statement</h4>
          <div class="grid-2">
            <div class="field">
              <label for="f-short-bio-en">Short Biography (EN) — Recommended max 600 chars <span id="short-bio-counter" style="color:#8C8A85;font-weight:400;">0 / 600</span></label>
              <textarea id="f-short-bio-en" name="short_bio_en" rows="3"><?= esc($val('short_bio_en')) ?></textarea>
            </div>
            <div class="field"><label for="f-short-bio-th">Short Biography (TH)</label><textarea id="f-short-bio-th" name="short_bio_th" rows="3"><?= esc($val('short_bio_th')) ?></textarea></div>
            <div class="field"><label for="f-bio-en">Full Biography (EN)</label><textarea id="f-bio-en" name="bio_en" rows="5"><?= esc($val('bio_en')) ?></textarea></div>
            <div class="field"><label for="f-bio-th">Full Biography (TH)</label><textarea id="f-bio-th" name="bio_th" rows="5"><?= esc($val('bio_th')) ?></textarea></div>
            <div class="field"><label for="f-stmt-en">Artist Statement (EN)</label><textarea id="f-stmt-en" name="statement_en" rows="4"><?= esc($val('statement_en')) ?></textarea></div>
            <div class="field"><label for="f-stmt-th">Artist Statement (TH)</label><textarea id="f-stmt-th" name="statement_th" rows="4"><?= esc($val('statement_th')) ?></textarea></div>
          </div>
          <div style="margin-top:14px;"><button type="submit" class="btn">Save Artist Profile</button></div>
        </div>
      </div>

      <!-- TAB 5: Publishing & Presence -->
      <div class="af-panel" id="tab-publish">
        <div class="card">
          <h4>Publishing &amp; Presence</h4>
          <div style="display:grid;gap:10px;margin-bottom:16px;font-size:13px;">
            <label><input type="hidden" name="is_published" value="0"><input type="checkbox" id="f-published" name="is_published" value="1"<?= $chk('is_published') ? ' checked' : '' ?>> <strong>Published</strong> (Visible on Public Artist Profile)</label>
            <label><input type="hidden" name="show_in_shop" value="0"><input type="checkbox" id="f-show-in-shop" name="show_in_shop" value="1"<?= $chk('show_in_shop') ? ' checked' : '' ?>> <strong>Show in Shop</strong> (Eligible for Shop &amp; Artist Selector)</label>
            <label><input type="hidden" name="is_featured" value="0"><input type="checkbox" id="f-featured" name="is_featured" value="1"<?= $chk('is_featured') ? ' checked' : '' ?>> <strong>Featured Artist</strong></label>
            <label><input type="hidden" name="is_demo_sample" value="0"><input type="checkbox" name="is_demo_sample" value="1"<?= $chk('is_demo_sample') ? ' checked' : '' ?>> Sample / Demo Record</label>
            <?php if (! empty($a['portrait_media_id'])): ?>
              <label><input type="checkbox" name="clear_portrait_media_id" value="1"> Remove Current Portrait</label>
            <?php endif; ?>
          </div>
          <div class="grid-2" style="max-width:460px;">
            <div class="field"><label for="f-display-order">Display Order</label><input type="number" id="f-display-order" name="display_order" min="1" value="<?= esc($val('display_order', '1'), 'attr') ?>"></div>
            <div class="field">
              <label>Currently Exhibiting (Derived Read-only)</label>
              <div style="padding:8px 0;"><span class="af-badge <?= $isCurExh ? 'af-badge-yes' : 'af-badge-no' ?>"><?= $isCurExh ? 'Yes (' . count($curExhList) . ')' : 'No' ?></span></div>
            </div>
          </div>
          <div style="margin-top:14px;"><button type="submit" class="btn">Save Artist Profile</button></div>
        </div>
      </div>
    </form>

    <!-- TAB 3: Photos & Videos -->
    <div class="af-panel" id="tab-media">
      <?php if (! $isEdit): ?>
        <div class="card"><p style="color:#8C8A85;">Save the artist profile first in Tab 1 to upload Portrait, Gallery Images, and Videos.</p></div>
      <?php else: ?>
        <div class="card">
          <h4>Artist Portrait (JPEG / PNG / WebP · Max 5 MB)</h4>
          <div style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
            <?php if (! empty($a['portrait_media_uid'])): ?>
              <img src="<?= esc(site_url('media/' . $a['portrait_media_uid']), 'attr') ?>" alt="Portrait" style="width:110px;height:130px;object-fit:cover;border-radius:6px;border:1px solid #DDD5C6;">
            <?php else: ?>
              <span class="af-badge af-badge-no">No Portrait</span>
            <?php endif; ?>
            <form method="post" action="<?= site_url('backend/artists/' . $id . '/media') ?>" enctype="multipart/form-data" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
              <?= csrf_field() ?>
              <input type="hidden" name="expected_version_token" value="<?= esc($vToken, 'attr') ?>">
              <input type="hidden" name="role" value="portrait">
              <input type="file" id="portrait-file-input" name="media_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" required>
              <div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
              <button type="submit" class="btn">Upload Portrait</button>
            </form>
          </div>
        </div>

        <div class="card">
          <h4>Artist Photo Gallery (Studio / Process / Archive)</h4>
          <form method="post" action="<?= site_url('backend/artists/' . $id . '/media') ?>" enctype="multipart/form-data" style="margin-bottom:14px;">
            <?= csrf_field() ?>
            <input type="hidden" name="role" value="gallery">
            <div class="grid-3">
              <div class="field"><label>Image File *</label><input type="file" id="gallery-file-input" name="media_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" required><div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div></div>
              <div class="field"><label>Caption (EN)</label><input type="text" name="caption_en"></div>
              <div class="field"><label>Caption (TH)</label><input type="text" name="caption_th"></div>
              <div class="field"><label>Alt Text</label><input type="text" name="alt_text"></div>
              <div class="field"><label>Credit</label><input type="text" name="credit"></div>
              <div class="field"><label>Display Order</label><input type="number" name="display_order" min="1" value="<?= count($galList) + 1 ?>"></div>
            </div>
            <label style="font-size:12px;"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" checked> Published</label>
            <div style="margin-top:8px;"><button type="submit" class="btn">Upload Gallery Image</button></div>
          </form>

          <?php foreach ($galList as $idx => $g): ?>
            <div class="child-row">
              <div style="display:flex;gap:12px;align-items:center;">
                <img src="<?= esc(site_url('media/' . $g['media_uid']), 'attr') ?>" alt="" style="width:72px;height:72px;object-fit:cover;border-radius:4px;border:1px solid #DDD5C6;">
                <div style="font-size:12px;">
                  <strong><?= esc((string) ($g['caption_en'] ?: $g['original_filename'] ?? 'Gallery Image')) ?></strong><br>
                  <small style="color:#6b625b;">Order #<?= (int) ($g['display_order'] ?? ($idx + 1)) ?> · <?= ! empty($g['is_published']) ? 'Published' : 'Hidden' ?></small>
                </div>
              </div>
              <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                <a href="<?= site_url('backend/artworks') ?>" class="af-btn-secondary">Create Artwork from Image</a>
                <button type="button" class="af-btn-secondary" onclick="openGalleryLinkModal(<?= (int) $g['media_id'] ?>)">Link to Existing Artwork</button>
                <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/gallery/' . (int) $g['id'] . '/delete') ?>" onsubmit="return confirm('Remove gallery image?');" style="display:inline;">
                  <?= csrf_field() ?>
                  <button type="submit" class="af-btn-danger">Remove</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="card">
          <h4>Video Links (HTTPS YouTube / Vimeo only)</h4>
          <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/videos/save') ?>" id="video-form">
            <?= csrf_field() ?>
            <input type="hidden" name="row_id" id="v-edit-idx" value="0">
            <div class="grid-3">
              <div class="field"><label for="v-title-en">Title (EN) *</label><input type="text" id="v-title-en" name="title_en" required></div>
              <div class="field"><label for="v-title-th">Title (TH)</label><input type="text" id="v-title-th" name="title_th"></div>
              <div class="field"><label for="v-url">Video URL (HTTPS) *</label><input type="url" id="v-url" name="source_url" required placeholder="https://www.youtube.com/watch?v=..."></div>
            </div>
            <div class="grid-2">
              <div class="field"><label for="v-desc-en">Description (EN)</label><textarea id="v-desc-en" name="description_en" rows="2"></textarea></div>
              <div class="field"><label for="v-desc-th">Description (TH)</label><textarea id="v-desc-th" name="description_th" rows="2"></textarea></div>
            </div>
            <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;">
              <div class="field" style="width:120px;margin:0;"><label for="v-order">Order</label><input type="number" id="v-order" name="display_order" min="1" value="<?= count($vidList) + 1 ?>"></div>
              <label style="padding-top:16px;"><input type="hidden" name="is_published" value="0"><input type="checkbox" id="v-published" name="is_published" value="1" checked> Published</label>
              <button type="submit" class="btn" style="margin-top:16px;">+ Add / Update Video Link</button>
              <button type="button" class="af-btn-secondary" id="btn-preview-video-embed" style="margin-top:16px;">▶ Load Preview</button>
            </div>
            <div id="video-embed-preview" style="margin-top:10px;display:none;"></div>
          </form>

          <div style="margin-top:12px;">
            <?php foreach ($vidList as $v): ?>
              <div class="child-row">
                <div style="font-size:12px;"><strong><?= esc((string) $v['title_en']) ?></strong> — <code><?= esc((string) $v['provider']) ?></code><br><small><?= esc((string) $v['source_url']) ?></small></div>
                <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/videos/' . (int) $v['id'] . '/delete') ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <button type="submit" class="af-btn-danger">Delete</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- TAB 4: Career & Exhibitions -->
    <div class="af-panel" id="tab-career">
      <?php if (! $isEdit): ?>
        <div class="card"><p style="color:#8C8A85;">Save the artist profile first in Tab 1 to manage Education, Exhibitions, and Awards.</p></div>
      <?php else: ?>
        <!-- Derived Current Exhibitions (Read-only) -->
        <div class="card">
          <h4>Current Exhibitions (Read-only from Exhibition Management) <span class="af-badge <?= $isCurExh ? 'af-badge-yes' : 'af-badge-no' ?>"><?= $isCurExh ? 'Currently Exhibiting' : 'None Active' ?></span></h4>
          <?php if (empty($curExhList)): ?>
            <p style="font-size:12px;color:#8C8A85;margin:0;">No published active exhibitions currently linked to this artist.</p>
          <?php else: ?>
            <?php foreach ($curExhList as $ce): ?>
              <div class="child-row">
                <div><strong><?= esc((string) $ce['title_en']) ?></strong> · <?= esc((string) ($ce['venue'] ?? '')) ?> <small>(<?= esc((string) ($ce['date_range_label'] ?? '')) ?>)</small></div>
                <a href="<?= site_url('backend/exhibitions?edit=' . (int) $ce['id']) ?>" class="af-btn-secondary">Edit in Exhibitions ↗</a>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Linked Artworks (Read-only from Artwork Management) -->
        <?php $linkedArtworks = $a['artworks'] ?? []; ?>
        <div class="card">
          <h4>Linked Artworks (Read-only from Artwork Management) <span class="af-badge <?= ! empty($linkedArtworks) ? 'af-badge-yes' : 'af-badge-no' ?>"><?= count($linkedArtworks) ?> total</span></h4>
          <?php if (empty($linkedArtworks)): ?>
            <p style="font-size:12px;color:#8C8A85;margin:0;">No artworks are currently linked to this artist.</p>
          <?php else: ?>
            <?php foreach ($linkedArtworks as $law): ?>
              <div class="child-row" style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
                <div style="display:flex;align-items:center;gap:10px;">
                  <?php if (! empty($law['main_media_uid'])): ?>
                    <img src="<?= site_url('media/' . rawurlencode((string) $law['main_media_uid'])) ?>" alt="<?= esc((string) $law['title_en']) ?>" style="width:44px;height:44px;object-fit:cover;border:1px solid #d9d0bf;border-radius:3px;">
                  <?php else: ?>
                    <div style="width:44px;height:44px;border:1px solid #d9d0bf;border-radius:3px;background:#FAF8F3;display:flex;align-items:center;justify-content:center;font-size:10px;color:#8C8A85;">ART</div>
                  <?php endif; ?>
                  <div>
                    <strong><?= esc((string) $law['title_en']) ?></strong>
                    <div style="font-size:11.5px;color:#6b625b;">
                      <code><?= esc((string) $law['artwork_code']) ?></code>
                      · <?= esc(ucfirst((string) ($law['status'] ?? 'available'))) ?>
                      · <?= ! empty($law['is_published']) ? 'Published' : 'Draft' ?>
                    </div>
                  </div>
                </div>
                <a href="<?= site_url('backend/artworks?edit=' . (int) $law['id']) ?>" class="af-btn-secondary">Edit Artwork ↗</a>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Education History -->
        <div class="card">
          <h4>Education History</h4>
          <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/education/save') ?>">
            <?= csrf_field() ?>
            <div class="grid-3">
              <div class="field"><label for="edu-year">Year Period</label><input type="text" id="edu-year" name="year_period" placeholder="2010–2014"></div>
              <div class="field"><label for="edu-degree">Degree *</label><input type="text" id="edu-degree" name="degree" required></div>
              <div class="field"><label for="edu-inst">Institution *</label><input type="text" id="edu-inst" name="institution" required></div>
              <div class="field"><label for="edu-country">Country</label><input type="text" id="edu-country" name="country"></div>
              <div class="field"><label for="edu-desc">Description</label><input type="text" id="edu-desc" name="description"></div>
              <div class="field"><label>Order</label><input type="number" name="display_order" min="1" value="<?= count($eduList) + 1 ?>"></div>
            </div>
            <button type="submit" class="btn">+ Add Education</button>
          </form>
          <div style="margin-top:12px;">
            <?php foreach ($eduList as $e): ?>
              <div class="child-row">
                <div style="font-size:12px;"><strong><?= esc((string) $e['degree']) ?></strong> — <?= esc((string) $e['institution']) ?> (<?= esc((string) ($e['year_period'] ?? '')) ?>)</div>
                <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/education/' . (int) $e['id'] . '/delete') ?>"><?= csrf_field() ?><button type="submit" class="af-btn-danger">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Past Exhibition History -->
        <div class="card">
          <h4>Past Exhibition History (Curatorial Career Record)</h4>
          <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/exhibitions/save') ?>">
            <?= csrf_field() ?>
            <div class="grid-3">
              <div class="field"><label for="exh-year">Year</label><input type="text" id="exh-year" name="year_label"></div>
              <div class="field"><label for="exh-name">Title *</label><input type="text" id="exh-name" name="title" required></div>
              <div class="field"><label for="exh-type">Type</label><select id="exh-type" name="exhibition_type"><option value="solo">Solo</option><option value="group">Group</option><option value="art_fair">Art Fair</option><option value="residency">Residency</option></select></div>
              <div class="field"><label for="exh-venue">Venue</label><input type="text" id="exh-venue" name="venue"></div>
              <div class="field"><label for="exh-city">City / Country</label><input type="text" id="exh-city" name="city_country"></div>
              <div class="field"><label for="exh-url">External URL</label><input type="url" id="exh-url" name="external_url"></div>
            </div>
            <div class="field"><label for="exh-desc">Description</label><input type="text" id="exh-desc" name="description"></div>
            <button type="submit" class="btn">+ Add Exhibition History</button>
          </form>
          <div style="margin-top:12px;">
            <?php foreach ($exhList as $ex): ?>
              <div class="child-row">
                <div style="font-size:12px;"><strong><?= esc((string) $ex['title']) ?></strong> — <?= esc((string) ($ex['venue'] ?? '')) ?> (<?= esc((string) ($ex['year_label'] ?? '')) ?>)</div>
                <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/exhibitions/' . (int) $ex['id'] . '/delete') ?>"><?= csrf_field() ?><button type="submit" class="af-btn-danger">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Awards & Recognition -->
        <div class="card">
          <h4>Awards &amp; Recognition</h4>
          <?php if (! $awReady): ?>
            <p style="font-size:12px;color:#8E2B26;margin:0 0 10px;">Pending Owner DB grant on <code>artist_awards</code> — run <code>docs/work-logs/owner-artist-awards-grants.sql</code> to enable runtime read/write.</p>
          <?php endif; ?>
          <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/awards/save') ?>">
            <?= csrf_field() ?>
            <div class="grid-3">
              <div class="field"><label for="aw-year">Year</label><input type="text" id="aw-year" name="year_label"></div>
              <div class="field"><label for="aw-name">Award Name *</label><input type="text" id="aw-name" name="name" required></div>
              <div class="field"><label for="aw-org">Organization</label><input type="text" id="aw-org" name="organization"></div>
            </div>
            <div class="field"><label for="aw-desc">Description</label><input type="text" id="aw-desc" name="description"></div>
            <button type="submit" class="btn"<?= $awReady ? '' : ' disabled' ?>>+ Add Award</button>
          </form>
          <div style="margin-top:12px;">
            <?php foreach ($awList as $aw): ?>
              <div class="child-row">
                <div style="font-size:12px;"><strong><?= esc((string) $aw['name']) ?></strong> — <?= esc((string) ($aw['organization'] ?? '')) ?> (<?= esc((string) ($aw['year_label'] ?? '')) ?>)</div>
                <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/awards/' . (int) $aw['id'] . '/delete') ?>"><?= csrf_field() ?><button type="submit" class="af-btn-danger">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Social Links -->
        <div class="card">
          <h4>Social Links</h4>
          <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/social-links/save') ?>" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;">
            <?= csrf_field() ?>
            <div class="field" style="width:160px;margin:0;"><label>Platform</label><select name="platform"><option value="website">Website</option><option value="instagram">Instagram</option><option value="facebook">Facebook</option></select></div>
            <div class="field" style="flex:1;min-width:220px;margin:0;"><label>URL (HTTPS)</label><input type="url" name="url" required placeholder="https://..."></div>
            <button type="submit" class="btn">Save Link</button>
          </form>
          <div style="margin-top:10px;">
            <?php foreach ($socialMap as $plat => $sl): ?>
              <div class="child-row">
                <span style="font-size:12px;"><strong><?= esc(ucfirst($plat)) ?>:</strong> <?= esc((string) $sl['url']) ?></span>
                <form method="post" action="<?= site_url('backend/artists/' . $id . '/child/social-links/' . (int) $sl['id'] . '/delete') ?>"><?= csrf_field() ?><button type="submit" class="af-btn-danger">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<!-- Modal 1: Draft Preview Modal -->
<div class="af-modal-bg" id="draft-preview-modal" role="dialog" aria-modal="true">
  <div class="af-modal">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #EAE4D9;padding-bottom:10px;margin-bottom:14px;">
      <h4 style="margin:0;">Artist Draft Preview</h4>
      <button type="button" class="af-btn-secondary" id="btn-close-preview">Close Preview ×</button>
    </div>
    <h2 style="font-family:'Cormorant Garamond',serif;color:#4A2E22;margin:0 0 4px;" id="dp-name"></h2>
    <div style="font-size:12px;color:#8C8A85;margin-bottom:14px;" id="dp-meta"></div>
    <h5>About the Artist</h5>
    <p id="dp-bio" style="font-size:13px;line-height:1.6;white-space:pre-line;"></p>
    <h5>Artist Statement</h5>
    <p id="dp-stmt" style="font-size:13px;line-height:1.6;white-space:pre-line;"></p>
    <h5>Photo Gallery (<?= count($galList) ?>) · Videos (<?= count($vidList) ?>)</h5>
    <p style="font-size:12px;color:#8C8A85;">Saved media items and videos render on the public profile once published.</p>
  </div>
</div>

<!-- Modal 2: Link Gallery Image to Existing Artwork -->
<div class="af-modal-bg" id="gallery-link-modal" role="dialog" aria-modal="true">
  <div class="af-modal" style="max-width:480px;">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #EAE4D9;padding-bottom:10px;margin-bottom:14px;">
      <h4 style="margin:0;">Link Gallery Image to Existing Artwork</h4>
      <button type="button" class="af-btn-secondary" onclick="closeGalleryLinkModal()">×</button>
    </div>
    <form method="post" id="gallery-link-form" action="">
      <?= csrf_field() ?>
      <input type="hidden" name="media_id" id="gl-media-id" value="">
      <div class="field">
        <label for="gallery-link-artwork-select">Select Artwork</label>
        <select id="gallery-link-artwork-select" required>
          <?php foreach (($dbArtworks ?? []) as $aw): ?>
            <option value="<?= (int) $aw['id'] ?>"><?= esc((string) $aw['artwork_code']) ?> — <?= esc((string) $aw['title_en']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="margin-top:10px;">
        <label for="gallery-link-role-select">Image Role</label>
        <select id="gallery-link-role-select" name="role">
          <option value="main">Main Image</option>
          <option value="additional">Additional Image</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;margin-top:14px;">
        <button type="submit" class="btn">Confirm Link</button>
        <button type="button" class="af-btn-secondary" onclick="closeGalleryLinkModal()">Cancel</button>
      </div>
    </form>
  </div>
</div>

<script>
(function () {
  // 5-Tab Navigation
  document.querySelectorAll('.af-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.af-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.af-panel').forEach(p => p.classList.remove('active'));
      btn.classList.add('active');
      document.getElementById(btn.dataset.tab)?.classList.add('active');
    });
  });

  // Short bio char counter
  const shortBio = document.getElementById('f-short-bio-en');
  const counter  = document.getElementById('short-bio-counter');
  function updateCounter() {
    if (!shortBio || !counter) return;
    counter.textContent = shortBio.value.length + ' / 600';
    counter.style.color = shortBio.value.length > 600 ? '#8E2B26' : '#8C8A85';
  }
  shortBio?.addEventListener('input', updateCounter);
  updateCounter();

  // Video embed preview
  document.getElementById('btn-preview-video-embed')?.addEventListener('click', () => {
    const url = (document.getElementById('v-url')?.value || '').trim();
    const box = document.getElementById('video-embed-preview');
    if (!box) return;
    let embed = null;
    try {
      const u = new URL(url);
      if (u.hostname.includes('youtube.com') && u.searchParams.get('v')) embed = 'https://www.youtube.com/embed/' + encodeURIComponent(u.searchParams.get('v'));
      else if (u.hostname === 'youtu.be') embed = 'https://www.youtube.com/embed/' + encodeURIComponent(u.pathname.slice(1));
      else if (u.hostname.includes('vimeo.com')) embed = 'https://player.vimeo.com/video/' + encodeURIComponent(u.pathname.split('/').filter(Boolean).pop());
    } catch (e) {}
    box.innerHTML = embed ? `<iframe src="${embed}" style="width:100%;max-width:480px;height:270px;border:0;border-radius:6px;" allowfullscreen></iframe>` : '<small style="color:#8E2B26;">Use HTTPS YouTube or Vimeo URL.</small>';
    box.style.display = 'block';
  });

  // Draft Preview Modal
  const dpModal = document.getElementById('draft-preview-modal');
  document.getElementById('btn-open-preview')?.addEventListener('click', () => {
    document.getElementById('dp-name').textContent = document.getElementById('f-name')?.value || '(Unnamed Artist)';
    document.getElementById('dp-meta').textContent = [document.getElementById('f-specialty')?.value, document.getElementById('f-based-in')?.value].filter(Boolean).join(' · ');
    document.getElementById('dp-bio').textContent  = document.getElementById('f-bio-en')?.value || document.getElementById('f-short-bio-en')?.value || '—';
    document.getElementById('dp-stmt').textContent = document.getElementById('f-stmt-en')?.value || '—';
    dpModal?.classList.add('open');
  });
  document.getElementById('btn-close-preview')?.addEventListener('click', () => dpModal?.classList.remove('open'));

  // Gallery Link Modal
  const glModal = document.getElementById('gallery-link-modal');
  const glForm  = document.getElementById('gallery-link-form');
  const glSel   = document.getElementById('gallery-link-artwork-select');
  const baseAw  = <?= json_encode(site_url('backend/artworks/'), JSON_UNESCAPED_SLASHES) ?>;
  function syncGlAction() {
    if (glForm && glSel) glForm.action = baseAw + glSel.value + '/attach-gallery';
  }
  glSel?.addEventListener('change', syncGlAction);
  window.openGalleryLinkModal = function (mediaId) {
    document.getElementById('gl-media-id').value = String(mediaId);
    syncGlAction();
    glModal?.classList.add('open');
  };
  window.closeGalleryLinkModal = function () {
    glModal?.classList.remove('open');
  };
})();
</script>
<?= $this->endSection() ?>
