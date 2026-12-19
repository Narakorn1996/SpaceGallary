<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= ! empty($dbArtist) ? 'Edit Artist' : 'Add Artist' ?> — The Space Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .form-card { background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:24px; margin-bottom:20px; }
  .grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
  .field label { display:block; font-size:13px; font-weight:600; margin-bottom:6px; color:#4A2E22; }
  .field input, .field textarea, .field select { width:100%; padding:10px 12px; border:1px solid #cfc5b3; border-radius:4px; box-sizing:border-box; font:inherit; }
  .child-table { width:100%; border-collapse:collapse; margin-bottom:14px; font-size:13px; }
  .child-table th, .child-table td { border-bottom:1px solid #ece5d8; padding:8px; text-align:left; }
  @media (max-width: 900px) { .grid-2 { grid-template-columns:1fr; } }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $a = $dbArtist ?? []; $isEdit = ! empty($a['id']); ?>
<main class="main-content">
  <div class="topbar">
    <div>
      <h1><?= $isEdit ? 'Edit Artist: ' . esc((string) $a['name_en']) : 'Add New Artist' ?></h1>
      <?php if ($isEdit): ?>
        <p style="font-size:12px;color:#6b625b;margin-top:4px;">
          Code: <code><?= esc((string) $a['artist_code']) ?></code> · Created (UTC): <?= esc((string) $a['created_at']) ?>
          <?php if (! empty($a['updated_at'])): ?> · Last Updated (UTC): <?= esc((string) $a['updated_at']) ?><?php endif; ?>
        </p>
      <?php endif; ?>
    </div>
    <a href="<?= site_url('backend/artists') ?>" class="btn btn-secondary" style="text-decoration:none;">← Back to Artists</a>
  </div>

  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div style="background:#E8F5E9;color:#2E7D32;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div style="background:#FDECEA;color:#8E2B26;padding:12px 16px;border-radius:6px;margin-bottom:16px;"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= site_url('backend/artists/save') ?>" class="form-card">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) ($a['id'] ?? 0) ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($a['version_token'] ?? '')) ?>">

      <div class="grid-2">
        <div class="field"><label>Name (English) *</label><input type="text" name="name_en" required value="<?= esc((string) old('name_en', $a['name_en'] ?? '')) ?>"></div>
        <div class="field"><label>Name (Thai)</label><input type="text" name="name_th" value="<?= esc((string) old('name_th', $a['name_th'] ?? '')) ?>"></div>
        <div class="field"><label>URL Slug *</label><input type="text" name="slug" value="<?= esc((string) old('slug', $a['slug'] ?? '')) ?>"></div>
        <div class="field"><label>Alias</label><input type="text" name="alias" value="<?= esc((string) old('alias', $a['alias'] ?? '')) ?>"></div>
        <div class="field"><label>Specialty</label><input type="text" name="specialty" value="<?= esc((string) old('specialty', $a['specialty'] ?? '')) ?>"></div>
        <div class="field"><label>Artistic Style</label><input type="text" name="artistic_style" value="<?= esc((string) old('artistic_style', $a['artistic_style'] ?? '')) ?>"></div>
        <div class="field"><label>Based In</label><input type="text" name="based_in" value="<?= esc((string) old('based_in', $a['based_in'] ?? '')) ?>"></div>
        <div class="field"><label>Nationality</label><input type="text" name="nationality" value="<?= esc((string) old('nationality', $a['nationality'] ?? '')) ?>"></div>
        <div class="field"><label>Display Order</label><input type="number" min="1" name="display_order" value="<?= esc((string) old('display_order', $a['display_order'] ?? 1)) ?>"></div>
        <div class="field"><label>Portrait Credit</label><input type="text" name="portrait_credit" value="<?= esc((string) old('portrait_credit', $a['portrait_credit'] ?? '')) ?>"></div>
        <div class="field"><label>Portrait Alt Text (EN)</label><input type="text" name="portrait_alt_en" value="<?= esc((string) old('portrait_alt_en', $a['portrait_alt_en'] ?? '')) ?>"></div>
        <div class="field"><label>Portrait Alt Text (TH)</label><input type="text" name="portrait_alt_th" value="<?= esc((string) old('portrait_alt_th', $a['portrait_alt_th'] ?? '')) ?>"></div>
      </div>

      <div class="grid-2" style="margin-top:16px;">
        <div class="field"><label>Short Biography (EN)</label><textarea name="short_bio_en" rows="3"><?= esc((string) old('short_bio_en', $a['short_bio_en'] ?? '')) ?></textarea></div>
        <div class="field"><label>Short Biography (TH)</label><textarea name="short_bio_th" rows="3"><?= esc((string) old('short_bio_th', $a['short_bio_th'] ?? '')) ?></textarea></div>
        <div class="field"><label>Full Biography (EN)</label><textarea name="bio_en" rows="5"><?= esc((string) old('bio_en', $a['bio_en'] ?? '')) ?></textarea></div>
        <div class="field"><label>Full Biography (TH)</label><textarea name="bio_th" rows="5"><?= esc((string) old('bio_th', $a['bio_th'] ?? '')) ?></textarea></div>
        <div class="field"><label>Artist Statement (EN)</label><textarea name="statement_en" rows="4"><?= esc((string) old('statement_en', $a['statement_en'] ?? '')) ?></textarea></div>
        <div class="field"><label>Artist Statement (TH)</label><textarea name="statement_th" rows="4"><?= esc((string) old('statement_th', $a['statement_th'] ?? '')) ?></textarea></div>
      </div>

      <div style="margin-top:16px;display:flex;gap:18px;flex-wrap:wrap;align-items:center;">
        <input type="hidden" name="show_in_shop" value="0">
        <label><input type="checkbox" name="show_in_shop" value="1" <?= ! empty(old('show_in_shop', $a['show_in_shop'] ?? 0)) ? 'checked' : '' ?>> Show in Shop</label>
        <input type="hidden" name="is_featured" value="0">
        <label><input type="checkbox" name="is_featured" value="1" <?= ! empty(old('is_featured', $a['is_featured'] ?? 0)) ? 'checked' : '' ?>> Featured</label>
        <input type="hidden" name="is_demo_sample" value="0">
        <label><input type="checkbox" name="is_demo_sample" value="1" <?= ! empty(old('is_demo_sample', $a['is_demo_sample'] ?? 0)) ? 'checked' : '' ?>> Demo Sample</label>
        <?php if ($isEdit && ! empty($a['portrait_media_id'])): ?>
          <label style="color:#8E2B26;"><input type="checkbox" name="clear_portrait_media_id" value="1"> Remove Current Portrait</label>
        <?php endif; ?>
      </div>

      <div style="margin-top:20px;">
        <button type="submit" class="btn">Save Artist Profile</button>
      </div>
    </form>

    <?php if ($isEdit): ?>
      <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/media') ?>" enctype="multipart/form-data" class="form-card">
        <?= csrf_field() ?>
        <input type="hidden" name="expected_version_token" value="<?= esc((string) ($a['version_token'] ?? '')) ?>">
        <h3 style="margin-top:0;">Portrait Upload (Private Media Storage)</h3>
        <?php if (! empty($a['portrait_media_uid'])): ?>
          <div style="margin-bottom:12px;">
            <img src="<?= site_url('media/' . rawurlencode((string) $a['portrait_media_uid'])) ?>" alt="Current Portrait" style="max-height:160px;border:1px solid #cfc5b3;">
          </div>
        <?php endif; ?>
        <input type="hidden" name="role" value="portrait">
        <input type="file" name="media_file" accept="image/jpeg,image/png,image/webp" required>
        <button type="submit" class="btn btn-secondary" style="margin-left:10px;">Upload Portrait</button>
      </form>

      <div class="form-card">
        <h3 style="margin-top:0;">Education History</h3>
        <?php if (! empty($a['education'])): ?>
          <table class="child-table">
            <thead><tr><th>Order</th><th>Period</th><th>Degree</th><th>Institution</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach ($a['education'] as $edu): ?>
                <tr>
                  <td><?= (int) $edu['display_order'] ?></td>
                  <td><?= esc((string) ($edu['year_period'] ?? '')) ?></td>
                  <td><?= esc((string) ($edu['degree'] ?? '')) ?></td>
                  <td><?= esc((string) ($edu['institution'] ?? '')) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/education/' . (int) $edu['id'] . '/delete') ?>" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/education/save') ?>" class="grid-2">
          <?= csrf_field() ?>
          <div class="field"><label>Year Period</label><input type="text" name="year_period" placeholder="2014–2018"></div>
          <div class="field"><label>Degree</label><input type="text" name="degree" required></div>
          <div class="field"><label>Institution</label><input type="text" name="institution" required></div>
          <div class="field"><label>Order</label><input type="number" min="1" name="display_order" value="<?= count($a['education'] ?? []) + 1 ?>"></div>
          <div style="grid-column:1 / -1;"><button type="submit" class="btn btn-secondary">Add Education</button></div>
        </form>
      </div>

      <div class="form-card">
        <h3 style="margin-top:0;">Exhibition History</h3>
        <?php if (! empty($a['exhibitions'])): ?>
          <table class="child-table">
            <thead><tr><th>Order</th><th>Year</th><th>Title</th><th>Venue</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach ($a['exhibitions'] as $exh): ?>
                <tr>
                  <td><?= (int) $exh['display_order'] ?></td>
                  <td><?= esc((string) ($exh['year_label'] ?? '')) ?></td>
                  <td><?= esc((string) ($exh['title'] ?? '')) ?></td>
                  <td><?= esc((string) ($exh['venue'] ?? '')) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/exhibitions/' . (int) $exh['id'] . '/delete') ?>" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/exhibitions/save') ?>" class="grid-2">
          <?= csrf_field() ?>
          <div class="field"><label>Year</label><input type="text" name="year_label" placeholder="2025"></div>
          <div class="field"><label>Title</label><input type="text" name="title" required></div>
          <div class="field"><label>Venue</label><input type="text" name="venue"></div>
          <div class="field"><label>Order</label><input type="number" min="1" name="display_order" value="<?= count($a['exhibitions'] ?? []) + 1 ?>"></div>
          <div style="grid-column:1 / -1;"><button type="submit" class="btn btn-secondary">Add Exhibition</button></div>
        </form>
      </div>

      <div class="form-card">
        <h3 style="margin-top:0;">Studio &amp; Process Gallery</h3>
        <?php if (! empty($a['gallery'])): ?>
          <table class="child-table">
            <thead><tr><th>Order</th><th>Preview</th><th>Caption</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach ($a['gallery'] as $gal): ?>
                <tr>
                  <td><?= (int) $gal['display_order'] ?></td>
                  <td><img src="<?= site_url('media/' . rawurlencode((string) $gal['media_uid'])) ?>" alt="" style="max-height:48px;"></td>
                  <td><?= esc((string) ($gal['caption_en'] ?? $gal['original_filename'] ?? '')) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/gallery/' . (int) $gal['id'] . '/delete') ?>" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;">Remove</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/media') ?>" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <input type="hidden" name="role" value="gallery">
          <input type="file" name="media_file" accept="image/jpeg,image/png,image/webp" required>
          <input type="text" name="caption_en" placeholder="Caption (EN)" style="margin-left:8px;padding:6px 10px;border:1px solid #cfc5b3;">
          <button type="submit" class="btn btn-secondary" style="margin-left:8px;">Upload Gallery Image</button>
        </form>
      </div>

      <div class="form-card">
        <h3 style="margin-top:0;">Videos &amp; Social Links</h3>
        <?php if (! empty($a['videos'])): ?>
          <table class="child-table">
            <thead><tr><th>Order</th><th>Title</th><th>URL</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach ($a['videos'] as $vid): ?>
                <tr>
                  <td><?= (int) $vid['display_order'] ?></td>
                  <td><?= esc((string) ($vid['title_en'] ?? '')) ?></td>
                  <td><?= esc((string) ($vid['source_url'] ?? '')) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/videos/' . (int) $vid['id'] . '/delete') ?>" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/videos/save') ?>" class="grid-2" style="margin-bottom:18px;">
          <?= csrf_field() ?>
          <div class="field"><label>Video Title (EN)</label><input type="text" name="title_en" required></div>
          <div class="field"><label>YouTube or Vimeo URL *</label><input type="url" name="source_url" placeholder="https://www.youtube.com/watch?v=..." required></div>
          <div style="grid-column:1 / -1;display:flex;gap:14px;align-items:center;">
            <input type="hidden" name="is_published" value="0">
            <label><input type="checkbox" name="is_published" value="1" checked> Published</label>
            <button type="submit" class="btn btn-secondary">Add Video</button>
          </div>
        </form>

        <?php if (! empty($a['social_links'])): ?>
          <table class="child-table">
            <thead><tr><th>Platform</th><th>URL</th><th>Action</th></tr></thead>
            <tbody>
              <?php foreach ($a['social_links'] as $soc): ?>
                <tr>
                  <td><?= esc(ucfirst((string) ($soc['platform'] ?? ''))) ?></td>
                  <td><?= esc((string) ($soc['url'] ?? '')) ?></td>
                  <td>
                    <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/social-links/' . (int) $soc['id'] . '/delete') ?>" style="display:inline;">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-secondary" style="padding:4px 10px;font-size:12px;">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
        <form method="post" action="<?= site_url('backend/artists/' . (int) $a['id'] . '/child/social-links/save') ?>" class="grid-2">
          <?= csrf_field() ?>
          <div class="field">
            <label>Platform *</label>
            <select name="platform" required>
              <option value="website">Website</option>
              <option value="instagram">Instagram</option>
              <option value="facebook">Facebook</option>
            </select>
          </div>
          <div class="field"><label>URL (http/https) *</label><input type="url" name="url" placeholder="https://..." required></div>
          <div style="grid-column:1 / -1;"><button type="submit" class="btn btn-secondary">Add Social Link</button></div>
        </form>
      </div>
    <?php endif; ?>
  </div>
</main>
<?= $this->endSection() ?>
