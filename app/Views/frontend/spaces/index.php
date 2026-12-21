<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Spaces — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $intro = $dbSections['spaces_intro'] ?? null; ?>
<section class="page on" id="spaces">
<div class="wrap">
 <div class="eyebrow" id="cms-spaces-eyebrow" data-db-authoritative="1"><?= esc((string) ($intro['eyebrow_en'] ?? 'The network')) ?></div>
 <h2 id="cms-spaces-title" data-db-authoritative="1"><?= esc((string) ($intro['title_en'] ?? 'Spaces')) ?></h2>
 <p class="lead" id="cms-spaces-lead" data-db-authoritative="1"><?= esc((string) ($intro['body_en'] ?? 'Each Space is a physical place with its own microsite, programme and shop, connected by shared journal, events and membership.')) ?></p><br><br>
 <div id="spaceList" data-db-authoritative="1">
  <?php if (! empty($dbSpaces)): ?>
    <div class="g3">
      <?php foreach ($dbSpaces as $sp): ?>
        <div class="card" style="background:var(--white);border:1px solid #d9d0bf;padding:20px;">
          <?php $coverUid = $sp['hero_media_uid'] ?? $sp['first_gallery_uid'] ?? ''; ?>
          <?php if ($coverUid !== ''): ?>
            <img src="<?= esc(site_url('media/' . rawurlencode((string) $coverUid)), 'attr') ?>"
                 alt="<?= esc((string) $sp['name_en'], 'attr') ?>"
                 style="display:block;width:100%;aspect-ratio:4/3;object-fit:cover;margin-bottom:18px;">
          <?php endif; ?>
          <div class="eyebrow">Space No. <?= esc((string) ($sp['space_no'] ?? '')) ?></div>
          <h3><?= esc((string) $sp['name_en']) ?></h3>
          <?php if (! empty($sp['location'])): ?><p style="font-size:13px;color:#6b625b;"><?= esc((string) $sp['location']) ?></p><?php endif; ?>
          <?php if (! empty($sp['short_desc_en'])): ?><p><?= esc((string) $sp['short_desc_en']) ?></p><?php endif; ?>
          <?php if (! empty($sp['is_open']) && ($sp['slug'] ?? '') === 'sansai'): ?>
            <p style="margin-top:12px;"><a href="<?= site_url('sansai') ?>" class="btn ghost" style="padding:6px 14px;font-size:11px;">Explore Space →</a></p>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p class="note">Spaces are currently being prepared.</p>
  <?php endif; ?>
 </div>
</div>
</section>


<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>

<!-- toast -->
<div class="toast" id="toast"></div>


<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<?= $this->endSection() ?>
