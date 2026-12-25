<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Article Editor — The Space Admin</title>
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .jf-tabs { display:flex; gap:8px; flex-wrap:wrap; margin:16px 0 20px; border-bottom:1px solid #d9d0bf; padding-bottom:10px; }
  .jf-tab-btn { padding:8px 14px; border:1px solid #cfc5b3; background:#fff; border-radius:4px; cursor:pointer; font-size:13px; font-weight:500; color:#4A2E22; }
  .jf-tab-btn.active { background:#1e1e1e; color:#fff; border-color:#1e1e1e; }
  .jf-panel { display:none; background:#fff; border:1px solid var(--border-color); border-radius:6px; padding:22px; min-width:0; max-width:100%; box-sizing:border-box; }
  .jf-panel.active { display:block; }
  .jf-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
  .jf-field { margin-bottom:14px; min-width:0; }
  .jf-field label { display:block; font-size:12px; font-weight:600; margin-bottom:5px; color:#4A2E22; }
  .jf-field input[type="text"], .jf-field input[type="url"], .jf-field input[type="date"], .jf-field input[type="number"], .jf-field select, .jf-field textarea {
    width:100%; box-sizing:border-box; padding:9px 10px; border:1px solid #cfc5b3; border-radius:4px; font-size:13.5px; font-family:inherit; background:#fff;
  }
  .jf-cover-preview { width:100%; max-width:340px; aspect-ratio:16/10; object-fit:cover; border:1px solid #d9d0bf; border-radius:4px; background:#FAF8F3; display:block; }
  .jf-media-list { display:grid; grid-template-columns:1fr; gap:12px; margin-top:14px; }
  .jf-media-card { display:grid; grid-template-columns:120px 1fr; gap:14px; padding:12px; border:1px solid #ddd5c6; border-radius:4px; background:#FAF8F3; align-items:start; }
  .jf-media-card img { width:120px; height:90px; object-fit:cover; border:1px solid #cfc5b3; border-radius:3px; background:#fff; }
  .jf-btn-sm { padding:6px 10px; font-size:12px; border:1px solid #cfc5b3; border-radius:4px; background:#fff; color:#1e1e1e; cursor:pointer; text-decoration:none; }
  .jf-btn-sm:hover { background:#FAF8F3; }
  .jf-btn-sm:disabled { opacity:.5; cursor:not-allowed; }
  .jf-preview-modal { position:fixed; inset:0; background:rgba(20,16,12,.7); display:none; align-items:center; justify-content:center; padding:16px; z-index:2000; }
  .jf-preview-modal.on { display:flex; }
  .jf-preview-box { background:#FAF8F3; color:#1e1e1e; width:100%; max-width:820px; max-height:90vh; overflow-y:auto; border-radius:6px; padding:24px; box-sizing:border-box; position:relative; }
  .jf-notice { padding:12px 14px; border-radius:4px; font-size:13px; margin-bottom:14px; }
  .jf-notice-ok { background:#E8F5E9; color:#2E7D32; border:1px solid #A5D6A7; }
  .jf-notice-err { background:#FDECEA; color:#8E2B26; border:1px solid #EF9A9A; }
  .jf-embed-wrap { position:relative; width:100%; max-width:560px; aspect-ratio:16/9; border:1px solid #cfc5b3; border-radius:4px; overflow:hidden; background:#000; }
  .jf-embed-wrap iframe { width:100%; height:100%; border:0; }
  @media (max-width:720px) {
    .jf-grid-2 { grid-template-columns:1fr; }
    .jf-media-card { grid-template-columns:1fr; }
    .jf-panel { padding:14px; }
  }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
  $ed            = $dbArticle ?? [];
  $aid           = (int) ($ed['id'] ?? 0);
  $isEdit        = $aid > 0;
  $labels        = $pillarLabels ?? ['art' => 'Art', 'wine' => 'Wine', 'policy' => 'Public Policy', 'way_of_life' => 'Way of Life', 'health' => 'Health'];
  $artists       = $dbArtists ?? [];
  $exhibitions   = $dbExhibitions ?? [];
  $images        = $ed['images'] ?? [];
  $coverUid      = trim((string) ($ed['cover_media_uid'] ?? ''));
  $coverSrc      = $coverUid !== '' ? site_url('media/' . rawurlencode($coverUid)) : '';
  $pubDateVal    = ! empty($ed['published_at']) ? substr((string) $ed['published_at'], 0, 10) : '';
  $publicUrl     = ! empty($ed['slug']) ? site_url('journal-detail?article=' . rawurlencode((string) $ed['slug'])) : '';
?>
<main class="main-content">
  <div class="topbar" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
    <div>
      <a href="<?= site_url('backend/journal') ?>" style="font-size:12.5px;color:#9C4A24;text-decoration:underline;">← Back to Journal Management</a>
      <h1 id="jf-heading" style="margin:6px 0 0;"><?= $isEdit ? 'Edit Article: ' . esc((string) $ed['title_en']) : 'Add New Journal Article' ?></h1>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
      <span id="jf-unsaved-badge" style="display:none;padding:4px 8px;border-radius:4px;background:#FFF8E1;color:#9C4A24;font-size:11.5px;font-weight:600;">Unsaved Changes</span>
      <button type="button" id="preview-article-btn" class="jf-btn-sm" style="padding:10px 14px;">Preview Article</button>
      <a href="<?= site_url('backend/journal') ?>" id="cancel-article-btn" class="jf-btn-sm" style="padding:10px 14px;">Cancel</a>
      <button type="submit" form="journal-main-form" id="save-article-btn" class="btn" style="padding:10px 20px;cursor:pointer;">Save Article</button>
    </div>
  </div>

  <div class="content">
    <?php if (session()->getFlashdata('success')): ?>
      <div class="jf-notice jf-notice-ok" role="status"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="jf-notice jf-notice-err" role="alert"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <div id="jf-feedback" class="jf-notice" style="display:none;" role="status" aria-live="polite"></div>

    <div class="jf-tabs" role="tablist">
      <button type="button" class="jf-tab-btn active" data-tab="1">1. Basic Information</button>
      <button type="button" class="jf-tab-btn" data-tab="2">2. Content</button>
      <button type="button" class="jf-tab-btn" data-tab="3">3. Images</button>
      <button type="button" class="jf-tab-btn" data-tab="4">4. Videos &amp; Social Sharing</button>
      <button type="button" class="jf-tab-btn" data-tab="5">5. Publishing &amp; SEO</button>
    </div>

    <form method="post" action="<?= site_url('backend/journal/save') ?>" id="journal-main-form">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= $aid ?>">
      <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? '')) ?>">
      <input type="hidden" name="clear_cover_media_id" id="j-clear-cover-flag" value="">
      <input type="hidden" name="clear_video_url" id="j-clear-video-flag" value="">

      <!-- Tab 1: Basic Information -->
      <div class="jf-panel active" id="jf-tab-1">
        <div class="jf-grid-2">
          <div class="jf-field">
            <label for="j-title-en">Article Title (EN) *</label>
            <input type="text" id="j-title-en" name="title_en" required value="<?= esc((string) old('title_en', $ed['title_en'] ?? '')) ?>" placeholder="e.g. Opening Sansai Art Space">
          </div>
          <div class="jf-field">
            <label for="j-title-th">Article Title (TH)</label>
            <input type="text" id="j-title-th" name="title_th" value="<?= esc((string) old('title_th', $ed['title_th'] ?? '')) ?>" placeholder="ชื่อบทความภาษาไทย (ถ้ามี)">
          </div>
          <div class="jf-field">
            <label for="j-slug">Unique URL Slug *</label>
            <input type="text" id="j-slug" name="slug" value="<?= esc((string) old('slug', $ed['slug'] ?? '')) ?>" placeholder="e.g. opening-sansai-art-space">
            <small style="color:#6b625b;font-size:11.5px;">Used in <code>journal-detail?article=&lt;slug&gt;</code>. Never changes automatically on title edit.</small>
          </div>
          <div class="jf-field">
            <label for="j-category">Category *</label>
            <select id="j-category" name="pillar">
              <?php $curPillar = (string) old('pillar', $ed['pillar'] ?? 'art'); ?>
              <?php foreach ($labels as $plKey => $plLabel): ?>
                <option value="<?= esc($plKey) ?>" <?= $curPillar === $plKey ? 'selected' : '' ?>><?= esc($plLabel) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="jf-field">
            <label for="j-author">Author</label>
            <input type="text" id="j-author" name="author_name" value="<?= esc((string) old('author_name', $ed['author_name'] ?? '')) ?>" placeholder="e.g. Curatorial Team">
          </div>
          <div class="jf-field">
            <label for="j-date">Publication Date</label>
            <input type="date" id="j-date" name="published_at" value="<?= esc((string) old('published_at', $pubDateVal)) ?>">
          </div>
          <div class="jf-field">
            <label for="j-artist-id">Related Artist (Optional)</label>
            <select id="j-artist-id" name="artist_id">
              <option value="">— None —</option>
              <?php $selArtist = (int) old('artist_id', $ed['artist_id'] ?? 0); ?>
              <?php foreach ($artists as $ar): ?>
                <option value="<?= (int) $ar['id'] ?>" <?= $selArtist === (int) $ar['id'] ? 'selected' : '' ?>><?= esc((string) $ar['name_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="jf-field">
            <label for="j-exhibition-id">Related Exhibition (Optional)</label>
            <select id="j-exhibition-id" name="exhibition_id">
              <option value="">— None —</option>
              <?php $selExh = (int) old('exhibition_id', $ed['exhibition_id'] ?? 0); ?>
              <?php foreach ($exhibitions as $ex): ?>
                <option value="<?= (int) $ex['id'] ?>" <?= $selExh === (int) $ex['id'] ? 'selected' : '' ?>><?= esc((string) $ex['title_en']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <!-- Tab 2: Content -->
      <div class="jf-panel" id="jf-tab-2">
        <div class="jf-grid-2">
          <div class="jf-field">
            <label for="j-summary-en">Summary (EN)</label>
            <textarea id="j-summary-en" name="excerpt_en" rows="3" placeholder="Short editorial summary in English"><?= esc((string) old('excerpt_en', $ed['excerpt_en'] ?? '')) ?></textarea>
          </div>
          <div class="jf-field">
            <label for="j-summary-th">Summary (TH)</label>
            <textarea id="j-summary-th" name="excerpt_th" rows="3" placeholder="สรุปย่อภาษาไทย (ถ้ามี)"><?= esc((string) old('excerpt_th', $ed['excerpt_th'] ?? '')) ?></textarea>
          </div>
        </div>
        <div class="jf-field">
          <label for="j-body-en">Article Body (EN) — Separate paragraphs with a blank line</label>
          <textarea id="j-body-en" name="content_en" rows="8" placeholder="Write plain text paragraphs..."><?= esc((string) old('content_en', $ed['content_en'] ?? '')) ?></textarea>
        </div>
        <div class="jf-field">
          <label for="j-body-th">Article Body (TH) — เนื้อหาภาษาไทย (ถ้ามี)</label>
          <textarea id="j-body-th" name="content_th" rows="6" placeholder="เนื้อหาบทความภาษาไทย..."><?= esc((string) old('content_th', $ed['content_th'] ?? '')) ?></textarea>
        </div>
      </div>

      <!-- Tab 3: Images -->
      <div class="jf-panel" id="jf-tab-3">
        <h4 style="margin-top:0;">Cover Image</h4>
        <div class="jf-grid-2" style="align-items:start;">
          <div>
            <img id="j-cover-preview" class="jf-cover-preview" src="<?= esc($coverSrc) ?>" alt="Cover Preview" style="<?= $coverSrc !== '' ? 'display:block;' : 'display:none;' ?>">
            <div id="j-cover-empty" style="padding:18px;border:1px dashed #cfc5b3;border-radius:4px;background:#FAF8F3;color:#6b625b;font-size:13px;max-width:340px;<?= $coverSrc !== '' ? 'display:none;' : '' ?>">No cover image selected</div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;align-items:center;">
              <?php if ($isEdit): ?>
                <input type="file" id="j-cover-file" name="media_file" form="j-cover-upload-form" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" style="max-width:100%;">
              <div style="width:100%;flex-basis:100%;font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
                <button type="submit" form="j-cover-upload-form" class="jf-btn-sm">Upload Cover</button>
                <button type="button" id="j-remove-cover-btn" class="jf-btn-sm" style="color:#8E2B26;">Remove Uploaded Cover</button>
              <?php else: ?>
                <span style="font-size:12px;color:#6b625b;">Save the article first to upload cover and additional images.</span>
              <?php endif; ?>
            </div>
          </div>
          <div>
            <div class="jf-field">
              <label for="j-cover-alt">Cover Alt Text</label>
              <input type="text" id="j-cover-alt" name="cover_alt" value="<?= esc((string) old('cover_alt', $ed['cover_alt'] ?? '')) ?>" placeholder="Describe the cover image">
            </div>
            <div class="jf-field">
              <label for="j-image-credit">Image Credit</label>
              <input type="text" id="j-image-credit" name="image_credit" value="<?= esc((string) old('image_credit', $ed['image_credit'] ?? '')) ?>" placeholder="Photographer or archive credit">
            </div>
          </div>
        </div>

        <hr style="border:0;border-top:1px solid #e2ddd2;margin:22px 0;">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
          <h4 style="margin:0;">Additional Article Images</h4>
          <?php if ($isEdit): ?>
            <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
              <input type="file" id="j-extra-files" name="extra_files[]" form="j-extra-upload-form" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800" multiple style="max-width:100%;">
              <div style="width:100%;flex-basis:100%;font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
              <button type="submit" form="j-extra-upload-form" class="jf-btn-sm">Upload Selected</button>
            </div>
          <?php endif; ?>
        </div>

        <div class="jf-media-list" id="j-extra-list">
          <?php if ($images === []): ?>
            <p style="font-size:13px;color:#6b625b;">No additional images added yet.</p>
          <?php else: ?>
            <?php foreach ($images as $idx => $img):
              $imgId  = (int) $img['id'];
              $imgUid = (string) ($img['media_uid'] ?? '');
            ?>
              <div class="jf-media-card" data-image-id="<?= $imgId ?>">
                <img src="<?= site_url('media/' . rawurlencode($imgUid)) ?>" alt="<?= esc((string) ($img['caption_en'] ?: 'Article image')) ?>">
                <div>
                  <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:8px;">
                    <strong>Image #<?= $idx + 1 ?> (Order: <?= (int) $img['display_order'] ?>)</strong>
                    <label style="font-size:12px;display:flex;align-items:center;gap:6px;cursor:pointer;">
                      <input type="checkbox" name="is_published" value="1" form="j-img-upd-<?= $imgId ?>" <?= ! empty($img['is_published']) ? 'checked' : '' ?>> Published
                    </label>
                  </div>
                  <div class="jf-grid-2" style="gap:8px;margin-bottom:8px;">
                    <input type="text" name="caption_en" form="j-img-upd-<?= $imgId ?>" value="<?= esc((string) ($img['caption_en'] ?? '')) ?>" placeholder="Caption EN" style="padding:7px;border:1px solid #cfc5b3;border-radius:4px;">
                    <input type="text" name="caption_th" form="j-img-upd-<?= $imgId ?>" value="<?= esc((string) ($img['caption_th'] ?? '')) ?>" placeholder="Caption TH" style="padding:7px;border:1px solid #cfc5b3;border-radius:4px;">
                  </div>
                  <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
                    <button type="submit" form="j-img-upd-<?= $imgId ?>" class="jf-btn-sm">Save Caption</button>
                    <button type="submit" form="j-img-up-<?= $imgId ?>" class="jf-btn-sm js-img-up" <?= $idx === 0 ? 'disabled' : '' ?>>↑ Up</button>
                    <button type="submit" form="j-img-down-<?= $imgId ?>" class="jf-btn-sm js-img-down" <?= $idx === count($images) - 1 ? 'disabled' : '' ?>>↓ Down</button>
                    <button type="button" class="jf-btn-sm js-img-replace" data-image-id="<?= $imgId ?>">Replace</button>
                    <button type="submit" form="j-img-del-<?= $imgId ?>" class="jf-btn-sm js-img-remove" style="color:#8E2B26;" onclick="return confirm('Remove this image from the article?');">Remove</button>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Tab 4: Videos & Social Sharing -->
      <div class="jf-panel" id="jf-tab-4">
        <h4 style="margin-top:0;">Video Links (YouTube, YouTube Shorts, TikTok, Vimeo)</h4>
        <div class="jf-grid-2">
          <div class="jf-field">
            <label for="j-vid-url">Video URL (HTTPS)</label>
            <input type="url" id="j-vid-url" name="video_url" value="<?= esc((string) old('video_url', $ed['video_url'] ?? '')) ?>" placeholder="https://www.youtube.com/watch?v=... or https://www.tiktok.com/@user/video/1234567890123456789">
          </div>
          <div class="jf-field">
            <label for="j-vid-title">Video Title</label>
            <input type="text" id="j-vid-title" name="video_title" value="<?= esc((string) old('video_title', $ed['video_title'] ?? '')) ?>" placeholder="e.g. Exhibition Walkthrough">
          </div>
        </div>
        <div class="jf-field">
          <label for="j-vid-desc">Video Description (Optional)</label>
          <input type="text" id="j-vid-desc" name="video_desc" value="<?= esc((string) old('video_desc', $ed['video_desc'] ?? '')) ?>" placeholder="Brief note about this video">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
          <button type="button" id="j-preview-video-btn" class="jf-btn-sm">Preview Embed</button>
          <button type="button" id="j-remove-video-btn" class="jf-btn-sm" style="color:#8E2B26;">Remove Video</button>
        </div>
        <div id="j-vid-preview-slot" style="margin-bottom:16px;"></div>

        <hr style="border:0;border-top:1px solid #e2ddd2;margin:22px 0;">
        <h4>Social Sharing &amp; Caption</h4>
        <div class="jf-field">
          <label for="j-social-caption">Social Caption (for Facebook / Instagram)</label>
          <textarea id="j-social-caption" name="social_caption" rows="3" placeholder="Caption to copy for manual social posting..."><?= esc((string) old('social_caption', $ed['social_caption'] ?? '')) ?></textarea>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" id="j-copy-link-btn" class="jf-btn-sm">Copy Article Link</button>
          <button type="button" id="j-copy-caption-btn" class="jf-btn-sm">Copy Social Caption</button>
        </div>
        <div id="j-share-admin-note" style="font-size:12px;color:#6b625b;margin-top:8px;">
          <?php if ($publicUrl !== ''): ?>
            Target URL: <code><?= esc($publicUrl) ?></code>
          <?php endif; ?>
        </div>
      </div>

      <!-- Tab 5: Publishing & SEO -->
      <div class="jf-panel" id="jf-tab-5">
        <div class="jf-grid-2">
          <div class="jf-field">
            <label for="j-status">Publication Status</label>
            <select id="j-status" name="status">
              <?php $curSt = (string) old('status', $ed['status'] ?? 'draft'); ?>
              <option value="draft" <?= $curSt === 'draft' ? 'selected' : '' ?>>Draft</option>
              <option value="published" <?= $curSt === 'published' ? 'selected' : '' ?>>Published</option>
              <option value="archived" <?= $curSt === 'archived' ? 'selected' : '' ?>>Archived</option>
            </select>
          </div>
          <div class="jf-field">
            <label for="j-display-order">Display Order</label>
            <input type="number" id="j-display-order" name="display_order" min="1" value="<?= (int) old('display_order', $ed['display_order'] ?? 1) ?>">
          </div>
          <div class="jf-field" style="grid-column:1 / -1;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="hidden" name="is_featured" value="0">
              <input type="checkbox" id="j-featured" name="is_featured" value="1" <?= ! empty(old('is_featured', $ed['is_featured'] ?? 0)) ? 'checked' : '' ?>>
              <span>Featured Article (prioritized in Homepage Recent Writing)</span>
            </label>
          </div>
          <div class="jf-field">
            <label for="j-seo-title">SEO Title</label>
            <input type="text" id="j-seo-title" name="seo_title" value="<?= esc((string) old('seo_title', $ed['seo_title'] ?? '')) ?>" placeholder="Optional override for browser title">
          </div>
          <div class="jf-field">
            <label for="j-og-title">Open Graph Title (og:title)</label>
            <input type="text" id="j-og-title" name="og_title" value="<?= esc((string) old('og_title', $ed['og_title'] ?? '')) ?>" placeholder="Optional Open Graph title">
          </div>
          <div class="jf-field">
            <label for="j-meta-desc">Meta Description</label>
            <textarea id="j-meta-desc" name="meta_description" rows="2"><?= esc((string) old('meta_description', $ed['meta_description'] ?? '')) ?></textarea>
          </div>
          <div class="jf-field">
            <label for="j-og-desc">Open Graph Description (og:description)</label>
            <textarea id="j-og-desc" name="og_description" rows="2"><?= esc((string) old('og_description', $ed['og_description'] ?? '')) ?></textarea>
          </div>
        </div>
      </div>
    </form>

    <?php if ($isEdit): ?>
      <!-- Auxiliary upload & image-action forms (outside main form to keep valid HTML5) -->
      <form id="j-cover-upload-form" method="post" action="<?= site_url('backend/journal/' . $aid . '/media') ?>" enctype="multipart/form-data" style="display:none;">
        <?= csrf_field() ?>
        <input type="hidden" name="expected_version_token" value="<?= esc((string) ($ed['version_token'] ?? '')) ?>">
      </form>
      <form id="j-extra-upload-form" method="post" action="<?= site_url('backend/journal/' . $aid . '/images') ?>" enctype="multipart/form-data" style="display:none;">
        <?= csrf_field() ?>
      </form>
      <form id="j-extra-replace-form" method="post" action="" enctype="multipart/form-data" style="display:none;">
        <?= csrf_field() ?>
        <input type="file" id="j-extra-replace-input" name="replace_file" accept="image/jpeg,image/png,image/webp" data-max-bytes="52428800">
        <div style="font-size:11.5px;color:#6b625b;margin-top:4px;">รองรับ JPG, PNG และ WebP ขนาดไม่เกิน 50 MB ต่อไฟล์</div>
      </form>
      <?php foreach ($images as $img): $imgId = (int) $img['id']; ?>
        <form id="j-img-upd-<?= $imgId ?>" method="post" action="<?= site_url('backend/journal/' . $aid . '/images/' . $imgId . '/update') ?>" style="display:none;"><?= csrf_field() ?></form>
        <form id="j-img-up-<?= $imgId ?>" method="post" action="<?= site_url('backend/journal/' . $aid . '/images/reorder') ?>" style="display:none;"><?= csrf_field() ?><input type="hidden" name="image_id" value="<?= $imgId ?>"><input type="hidden" name="direction" value="up"></form>
        <form id="j-img-down-<?= $imgId ?>" method="post" action="<?= site_url('backend/journal/' . $aid . '/images/reorder') ?>" style="display:none;"><?= csrf_field() ?><input type="hidden" name="image_id" value="<?= $imgId ?>"><input type="hidden" name="direction" value="down"></form>
        <form id="j-img-del-<?= $imgId ?>" method="post" action="<?= site_url('backend/journal/' . $aid . '/images/' . $imgId . '/delete') ?>" style="display:none;"><?= csrf_field() ?></form>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>

<!-- Draft Preview Modal -->
<div class="jf-preview-modal" id="draft-preview-modal" role="dialog" aria-modal="true" aria-labelledby="dp-title">
  <div class="jf-preview-box">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
      <span id="dp-badge" style="padding:4px 10px;border-radius:4px;background:#FFF8E1;color:#9C4A24;font-size:12px;font-weight:600;">Preview — Not Published</span>
      <button type="button" id="dp-close-btn" class="jf-btn-sm">Close Preview ×</button>
    </div>
    <div id="dp-content"></div>
  </div>
</div>

<script>
(function () {
  var isEdit = <?= $isEdit ? 'true' : 'false' ?>;
  var articleId = <?= $aid ?>;
  var replaceBase = <?= json_encode(site_url('backend/journal/' . $aid . '/images/')) ?>;
  var publicBase = <?= json_encode(site_url('journal-detail?article=')) ?>;
  var openPreviewOnLoad = <?= ! empty($openPreview) ? 'true' : 'false' ?>;

  function escHtml(s) {
    return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function showFeedback(ok, text) {
    var el = document.getElementById('jf-feedback');
    if (!el) return;
    el.style.display = 'block';
    el.className = 'jf-notice ' + (ok ? 'jf-notice-ok' : 'jf-notice-err');
    el.textContent = text;
  }

  function switchTab(tab) {
    document.querySelectorAll('.jf-tab-btn').forEach(function (b) { b.classList.toggle('active', b.getAttribute('data-tab') === String(tab)); });
    document.querySelectorAll('.jf-panel').forEach(function (p) { p.classList.toggle('active', p.id === 'jf-tab-' + tab); });
  }

  document.querySelectorAll('.jf-tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var t = btn.getAttribute('data-tab');
      switchTab(t);
      if (history.replaceState) history.replaceState(null, '', '#tab-' + t);
    });
  });

  if (/^#tab-[1-5]$/.test(window.location.hash)) {
    switchTab(window.location.hash.replace('#tab-', ''));
  }

  // Dirty indicator
  var mainForm = document.getElementById('journal-main-form');
  var dirtyBadge = document.getElementById('jf-unsaved-badge');
  if (mainForm && dirtyBadge) {
    mainForm.addEventListener('input', function () { dirtyBadge.style.display = 'inline-block'; });
    mainForm.addEventListener('change', function () { dirtyBadge.style.display = 'inline-block'; });
  }

  // Auto-slug generation on new articles only
  var slugEdited = isEdit || Boolean((document.getElementById('j-slug').value || '').trim());
  var titleInp = document.getElementById('j-title-en');
  var slugInp = document.getElementById('j-slug');
  if (slugInp) slugInp.addEventListener('input', function () { slugEdited = true; });
  if (titleInp && slugInp) {
    titleInp.addEventListener('input', function () {
      if (slugEdited) return;
      slugInp.value = titleInp.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 120);
    });
  }

  // Cover preview + remove flag
  var coverFile = document.getElementById('j-cover-file');
  var coverPrev = document.getElementById('j-cover-preview');
  var coverEmpty = document.getElementById('j-cover-empty');
  var clearCoverFlag = document.getElementById('j-clear-cover-flag');
  if (coverFile) {
    coverFile.addEventListener('change', function () {
      var f = coverFile.files && coverFile.files[0];
      if (!f) return;
      var reader = new FileReader();
      reader.onload = function (ev) {
        coverPrev.src = ev.target.result;
        coverPrev.style.display = 'block';
        coverEmpty.style.display = 'none';
        clearCoverFlag.value = '';
      };
      reader.readAsDataURL(f);
    });
  }
  var removeCoverBtn = document.getElementById('j-remove-cover-btn');
  if (removeCoverBtn) {
    removeCoverBtn.addEventListener('click', function () {
      clearCoverFlag.value = '1';
      coverPrev.removeAttribute('src');
      coverPrev.style.display = 'none';
      coverEmpty.style.display = 'block';
      if (dirtyBadge) dirtyBadge.style.display = 'inline-block';
      showFeedback(true, 'Cover marked for removal. Click Save Article to apply.');
    });
  }

  // Replace extra image workflow
  var replaceInput = document.getElementById('j-extra-replace-input');
  var replaceForm = document.getElementById('j-extra-replace-form');
  document.querySelectorAll('.js-img-replace').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var imgId = btn.getAttribute('data-image-id');
      if (!replaceForm || !replaceInput || !imgId) return;
      replaceForm.action = replaceBase + encodeURIComponent(imgId) + '/replace';
      replaceInput.value = '';
      replaceInput.click();
    });
  });
  if (replaceInput && replaceForm) {
    replaceInput.addEventListener('change', function () {
      if (!replaceInput.files || replaceInput.files.length === 0) return;
      if (window.SG_UPLOAD_GUARD && typeof window.SG_UPLOAD_GUARD.validateInput === 'function') {
        if (!window.SG_UPLOAD_GUARD.validateInput(replaceInput)) {
          var msg = window.SG_UPLOAD_GUARD.getLastMessage ? window.SG_UPLOAD_GUARD.getLastMessage(replaceInput) : '';
          showFeedback(false, msg || 'ไฟล์ภาพต้องมีขนาดไม่เกิน 50 MB ต่อไฟล์');
          replaceInput.value = '';
          return;
        }
      }
      if (typeof replaceForm.requestSubmit === 'function') {
        replaceForm.requestSubmit();
      } else {
        replaceForm.submit();
      }
    });
  }

  // Video Embed Parser & Preview (YouTube / Shorts / TikTok / Vimeo)
  function parseEmbedUrl(raw) {
    var u = String(raw || '').trim();
    if (!u) return null;
    try {
      var parsed = new URL(u);
      if (parsed.protocol !== 'https:' && parsed.protocol !== 'http:') return null;
      var host = parsed.hostname.toLowerCase();
      var path = parsed.pathname || '';
      if (host === 'youtu.be') {
        var id = path.replace(/^\/+/, '').split('/')[0];
        if (/^[A-Za-z0-9_-]{11}$/.test(id)) return 'https://www.youtube-nocookie.com/embed/' + id;
      }
      if (host.indexOf('youtube.com') !== -1) {
        var m = path.match(/^\/(?:shorts|embed)\/([A-Za-z0-9_-]{11})/);
        if (m) return 'https://www.youtube-nocookie.com/embed/' + m[1];
        var v = parsed.searchParams.get('v') || '';
        if (/^[A-Za-z0-9_-]{11}$/.test(v)) return 'https://www.youtube-nocookie.com/embed/' + v;
      }
      if (host.indexOf('vimeo.com') !== -1) {
        var vm = path.match(/(\d{6,12})/);
        if (vm) return 'https://player.vimeo.com/video/' + vm[1];
      }
      if (host.indexOf('tiktok.com') !== -1) {
        var tm = path.match(/\/video\/(\d{10,25})/);
        if (tm) return 'https://www.tiktok.com/embed/v2/' + tm[1];
      }
      return null;
    } catch (e) {
      return null;
    }
  }

  var prevVidBtn = document.getElementById('j-preview-video-btn');
  var remVidBtn = document.getElementById('j-remove-video-btn');
  var vidSlot = document.getElementById('j-vid-preview-slot');
  if (prevVidBtn && vidSlot) {
    prevVidBtn.addEventListener('click', function () {
      var raw = (document.getElementById('j-vid-url').value || '').trim();
      var embed = parseEmbedUrl(raw);
      if (!embed) {
        vidSlot.innerHTML = '<div class="jf-notice jf-notice-err">Could not generate embed preview. Check that the URL is a valid YouTube, Shorts, Vimeo, or TikTok link.</div>';
        return;
      }
      vidSlot.innerHTML = '<div class="jf-embed-wrap"><iframe src="' + escHtml(embed) + '" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>';
    });
  }
  if (remVidBtn) {
    remVidBtn.addEventListener('click', function () {
      document.getElementById('j-vid-url').value = '';
      document.getElementById('j-vid-title').value = '';
      document.getElementById('j-vid-desc').value = '';
      document.getElementById('j-clear-video-flag').value = '1';
      if (vidSlot) vidSlot.innerHTML = '';
      if (dirtyBadge) dirtyBadge.style.display = 'inline-block';
      showFeedback(true, 'Video cleared. Click Save Article to apply.');
    });
  }

  // Clipboard copy buttons
  function copyText(text, label) {
    var note = document.getElementById('j-share-admin-note');
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(function () {
        if (note) note.textContent = label + ' copied to clipboard.';
      }).catch(function () {
        if (note) note.textContent = 'Copy manually: ' + text;
      });
    } else if (note) {
      note.textContent = 'Copy manually: ' + text;
    }
  }
  var copyLinkBtn = document.getElementById('j-copy-link-btn');
  if (copyLinkBtn) {
    copyLinkBtn.addEventListener('click', function () {
      var slug = (document.getElementById('j-slug').value || '').trim();
      if (!slug) { showFeedback(false, 'Enter a URL slug before copying the article link.'); return; }
      copyText(publicBase + encodeURIComponent(slug), 'Article link');
    });
  }
  var copyCapBtn = document.getElementById('j-copy-caption-btn');
  if (copyCapBtn) {
    copyCapBtn.addEventListener('click', function () {
      var cap = (document.getElementById('j-social-caption').value || '').trim();
      if (!cap) { showFeedback(false, 'Enter a social caption first.'); return; }
      copyText(cap, 'Social caption');
    });
  }

  // Draft Preview Modal
  var modal = document.getElementById('draft-preview-modal');
  var dpContent = document.getElementById('dp-content');
  var dpBadge = document.getElementById('dp-badge');
  function openPreview() {
    if (!modal || !dpContent) return;
    var titleEn = document.getElementById('j-title-en').value || 'Untitled Article';
    var titleTh = document.getElementById('j-title-th').value || '';
    var catSel = document.getElementById('j-category');
    var catText = catSel ? catSel.options[catSel.selectedIndex].text : '';
    var author = document.getElementById('j-author').value || '';
    var pubDate = document.getElementById('j-date').value || '';
    var statusVal = document.getElementById('j-status').value || 'draft';
    var summary = document.getElementById('j-summary-en').value || '';
    var body = document.getElementById('j-body-en').value || '';
    var cover = coverPrev && coverPrev.style.display !== 'none' ? coverPrev.src : '';
    var paragraphs = body.split(/\n\s*\n/).map(function (p) { return p.trim(); }).filter(Boolean);
    if (dpBadge) {
      dpBadge.textContent = statusVal === 'published' ? 'Preview — Published' : 'Preview — Not Published (' + statusVal + ')';
    }
    dpContent.innerHTML =
      '<div style="font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:#9C4A24;margin-bottom:6px;">' + escHtml(catText) + '</div>' +
      '<h2 id="dp-title" style="margin:0 0 6px;font-family:\'Cormorant Garamond\',serif;font-size:32px;line-height:1.15;">' + escHtml(titleEn) + '</h2>' +
      (titleTh ? '<div style="font-size:16px;color:#6b625b;margin-bottom:8px;">' + escHtml(titleTh) + '</div>' : '') +
      '<div style="font-size:12.5px;color:#6b625b;margin-bottom:16px;">' + escHtml([author, pubDate].filter(Boolean).join(' · ')) + '</div>' +
      (cover ? '<img src="' + escHtml(cover) + '" alt="Cover preview" style="width:100%;max-height:360px;object-fit:cover;border-radius:4px;margin-bottom:16px;border:1px solid #d9d0bf;">' : '') +
      (summary ? '<p style="font-size:16px;font-style:italic;color:#4A2E22;border-left:3px solid #9C4A24;padding-left:12px;">' + escHtml(summary) + '</p>' : '') +
      paragraphs.map(function (p) { return '<p style="line-height:1.7;font-size:14.5px;">' + escHtml(p).replace(/\n/g, '<br>') + '</p>'; }).join('');
    modal.classList.add('on');
  }
  document.getElementById('preview-article-btn')?.addEventListener('click', openPreview);
  document.getElementById('dp-close-btn')?.addEventListener('click', function () { modal.classList.remove('on'); });
  modal?.addEventListener('click', function (e) { if (e.target === modal) modal.classList.remove('on'); });
  if (openPreviewOnLoad) openPreview();
})();
</script>
<?= $this->endSection() ?>
