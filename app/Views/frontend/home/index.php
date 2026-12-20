<?= $this->extend('frontend/layouts/main') ?>
<?php
  $wineOn      = ! empty($siteSettings['wineEnabled']);
  $social      = is_array($siteSettings['socialMedia'] ?? null) ? $siteSettings['socialMedia'] : [];
  $showSocial  = ! empty($social['showInNewsletter']);
  $fb          = is_array($social['facebook'] ?? null) ? $social['facebook'] : [];
  $ig          = is_array($social['instagram'] ?? null) ? $social['instagram'] : [];
  $sections    = $dbSections ?? [];
  $heroSec     = $sections['home_hero'] ?? null;
  $threadsSec  = $sections['home_threads'] ?? null;
  $spaceSec    = $sections['home_space'] ?? null;
  $journalSec  = $sections['home_journal'] ?? null;
  $eventsSec   = $sections['home_events'] ?? null;
  $heroImg     = ($heroSec && ! empty($heroSec['hero_media_uid'])) ? site_url('media/' . rawurlencode((string) $heroSec['hero_media_uid'])) : '';
  $primarySpace = ($dbSpaces ?? [])[0] ?? null;
  $spaceImg    = ($primarySpace && ! empty($primarySpace['hero_media_uid'])) ? site_url('media/' . rawurlencode((string) $primarySpace['hero_media_uid'])) : '';
  $labels      = $pillarLabels ?? ['art' => 'Art', 'wine' => 'Wine', 'policy' => 'Public Policy', 'way_of_life' => 'Way of Life', 'health' => 'Health'];
  $pageTitle   = $wineOn ? 'The Space — Art · Wine · Policy · Way of Life · Health' : 'The Space — Art · Policy · Way of Life · Health';
  $heroDescDef = $wineOn
      ? 'Where art meets wine, public policy meets the way we live, and health is part of the conversation.'
      : 'Where art, public policy, the way we live, and health meet in conversation.';
  $threads = [
      ['key' => 'art', 'label' => 'Art', 'desc' => 'Contemporary works, exhibitions, and living practices.', 'href' => site_url('artists')],
      ['key' => 'policy', 'label' => 'Public Policy', 'desc' => 'Civic conversations and cultural dialogue.', 'href' => site_url('journal?cat=policy')],
      ['key' => 'way_of_life', 'label' => 'Way of Life', 'desc' => 'Craft, architecture, and intentional living.', 'href' => site_url('journal?cat=way_of_life')],
      ['key' => 'health', 'label' => 'Health', 'desc' => 'Restorative environments and mindful living.', 'href' => site_url('journal?cat=health')],
  ];
  if ($wineOn) {
      array_splice($threads, 1, 0, [['key' => 'wine', 'label' => 'Wine', 'desc' => 'Terroir, cellar notes, and tastings.', 'href' => site_url('wine')]]);
  }
?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="home" data-db-authoritative="1">
  <div class="hero" id="cms-home-hero" style="<?= $heroImg !== '' ? "background-image:url('" . esc($heroImg, 'attr') . "');" : 'background:linear-gradient(135deg,#2e2119,#4a2e22);' ?>min-height:68vh;display:flex;align-items:center;">
    <div class="wrap" style="padding:72px 24px;color:#fff;">
      <span class="pill" id="cms-home-hero-pill" style="border-color:rgba(255,255,255,.5);color:#fff;"><?= esc((string) ($heroSec['eyebrow_en'] ?? 'A cultural project from Thailand')) ?></span>
      <h1 id="cms-home-hero-title" style="font-family:'Cormorant Garamond',serif;font-size:clamp(42px,6vw,78px);font-weight:400;line-height:1.05;margin:16px 0;"><?= esc((string) ($heroSec['title_en'] ?? 'The Space between things.')) ?></h1>
      <p id="cms-home-hero-desc" style="max-width:620px;font-size:17px;line-height:1.65;color:#f5efe6;margin:0 0 24px;"><?= esc((string) ($heroSec['body_en'] ?? $heroDescDef)) ?></p>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= site_url('spaces') ?>" class="btn">Explore Spaces</a>
        <a href="<?= site_url('shop') ?>" class="btn ghost" style="color:#fff;border-color:#fff;">Browse Artworks</a>
      </div>
    </div>
  </div>

  <!-- Threads -->
  <div class="wrap" style="padding:60px 24px;">
    <div class="eyebrow" id="cms-home-threads-eyebrow"><?= esc((string) ($threadsSec['eyebrow_en'] ?? ($wineOn ? 'Five threads' : 'Four threads'))) ?></div>
    <h2 id="cms-home-threads-title"><?= esc((string) ($threadsSec['title_en'] ?? ($wineOn ? 'One project, five conversations' : 'One project, four conversations'))) ?></h2>
    <div class="g3" style="margin-top:20px;">
      <?php foreach ($threads as $t): ?>
        <a href="<?= esc($t['href'], 'attr') ?>" style="display:block;background:var(--white);border:1px solid #d9d0bf;padding:22px;text-decoration:none;color:inherit;">
          <div class="eyebrow"><?= esc($t['label']) ?></div>
          <p style="margin:8px 0 0;font-size:14px;color:#5a524c;line-height:1.55;"><?= esc($t['desc']) ?></p>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Featured Space -->
  <?php if ($primarySpace): ?>
    <div class="wrap" style="padding:20px 24px 60px;">
      <div class="g2" style="align-items:center;gap:40px;">
        <div class="img tall" id="cms-home-space-img" style="<?= $spaceImg !== '' ? "background-image:url('" . esc($spaceImg, 'attr') . "');background-size:cover;background-position:center;" : 'background:var(--paper);border:1px solid #d9d0bf;' ?>min-height:320px;"></div>
        <div>
          <div class="eyebrow" id="cms-home-space-eyebrow"><?= esc((string) ($spaceSec['eyebrow_en'] ?? ('Space No. ' . ($primarySpace['space_no'] ?? '01') . (! empty($primarySpace['is_open']) ? ' · Now open' : '')))) ?></div>
          <h2 id="cms-home-space-title"><?= esc((string) ($spaceSec['title_en'] ?? $primarySpace['name_en'])) ?></h2>
          <p class="lead" id="cms-home-space-desc"><?= esc((string) ($spaceSec['body_en'] ?? ($primarySpace['short_desc_en'] ?? ''))) ?></p>
          <a href="<?= site_url(($primarySpace['slug'] ?? '') === 'sansai' ? 'sansai' : 'spaces') ?>" class="btn ghost" style="margin-top:16px;">Visit Space →</a>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Recent Journal -->
  <div class="wrap" style="padding:20px 24px 60px;border-top:1px solid #ddd5c6;">
    <div class="eyebrow" id="cms-home-journal-eyebrow"><?= esc((string) ($journalSec['eyebrow_en'] ?? 'Journal')) ?></div>
    <h2 id="cms-home-journal-title"><?= esc((string) ($journalSec['title_en'] ?? 'Recent writing')) ?></h2>
    <?php if (! empty($dbJournals)): ?>
      <div class="g3" style="margin-top:20px;">
        <?php foreach ($dbJournals as $j):
          $jImg = ! empty($j['cover_media_uid']) ? site_url('media/' . rawurlencode((string) $j['cover_media_uid'])) : '';
        ?>
          <article style="background:var(--white);border:1px solid #d9d0bf;padding:18px;">
            <?php if ($jImg !== ''): ?>
              <img src="<?= esc($jImg) ?>" alt="<?= esc((string) ($j['cover_alt'] ?: $j['title_en'])) ?>" style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block;margin-bottom:10px;" loading="lazy">
            <?php endif; ?>
            <div class="eyebrow"><?= esc($labels[(string) ($j['pillar'] ?? 'art')] ?? 'Art') ?></div>
            <h3 style="margin:6px 0;font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:400;">
              <a href="<?= site_url('journal/' . rawurlencode((string) $j['slug'])) ?>" style="text-decoration:none;color:inherit;"><?= esc((string) $j['title_en']) ?></a>
            </h3>
            <?php if (! empty($j['excerpt_en'])): ?><p style="font-size:13.5px;color:#5a524c;margin:0;"><?= esc((string) $j['excerpt_en']) ?></p><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="note">No published articles yet.</p>
    <?php endif; ?>
  </div>

  <!-- Upcoming Exhibitions & Events -->
  <div class="wrap" style="padding:20px 24px 60px;border-top:1px solid #ddd5c6;">
    <div class="eyebrow" id="cms-home-events-eyebrow"><?= esc((string) ($eventsSec['eyebrow_en'] ?? 'Upcoming')) ?></div>
    <h2 id="cms-home-events-title"><?= esc((string) ($eventsSec['title_en'] ?? 'Exhibitions &amp; Events')) ?></h2>
    <?php if (! empty($dbExhibitions)): ?>
      <div class="g3" style="margin-top:20px;">
        <?php foreach ($dbExhibitions as $ex): ?>
          <article style="background:var(--white);border:1px solid #d9d0bf;padding:18px;">
            <?php if (! empty($ex['currently_exhibiting'])): ?><span class="pill" style="border-color:var(--leaf);color:var(--leaf);margin-bottom:8px;">Currently Exhibiting</span><?php endif; ?>
            <h3 style="margin:6px 0;font-family:'Cormorant Garamond',serif;font-size:22px;font-weight:400;">
              <a href="<?= site_url('exhibition-detail?id=' . (int) $ex['id']) ?>" style="text-decoration:none;color:inherit;"><?= esc((string) $ex['title_en']) ?></a>
            </h3>
            <?php if (! empty($ex['date_range_label'])): ?><div style="font-size:12.5px;color:#6b625b;"><?= esc((string) $ex['date_range_label']) ?></div><?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="note">No upcoming exhibitions scheduled.</p>
    <?php endif; ?>
  </div>
</section>

<!-- Splash Newsletter Modal (server-rendered social links + CSRF-protected POST) -->
<div id="splashModal" style="display:none;position:fixed;inset:0;background:rgba(20,20,20,0.65);backdrop-filter:blur(5px);z-index:9999;align-items:center;justify-content:center;padding:16px;">
  <div style="background:#ffffff;max-width:520px;width:100%;padding:32px;position:relative;border:1px solid #d9d0bf;">
    <button type="button" onclick="closeSplashModal()" aria-label="Close" style="position:absolute;top:12px;right:14px;background:transparent;border:none;font-size:22px;cursor:pointer;">×</button>
    <div id="splashFormContent">
      <div class="eyebrow">Newsletter</div>
      <h3 style="margin:4px 0 10px;font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:400;">Be the first to know</h3>
      <p style="font-size:14px;color:#4a433e;line-height:1.6;margin:0 0 18px;">Receive exhibition openings, new artist profiles, and essays from The Collected Space.</p>
      <form id="splashNewsletterForm" method="post" action="<?= site_url('newsletter/subscribe') ?>">
        <?= csrf_field() ?>
        <input type="email" id="splashEmail" name="email" placeholder="Enter your email address here" required class="f" style="width:100%;margin-bottom:10px;">
        <label style="display:flex;gap:8px;align-items:flex-start;font-size:12px;color:#5a524c;margin-bottom:14px;">
          <input type="checkbox" name="consent" value="1" required style="width:auto;margin-top:2px;">
          <span>I agree to receive newsletter updates under the Privacy Policy (PDPA).</span>
        </label>
        <button type="submit" id="splashSubmitBtn" class="btn" style="width:100%;">Subscribe</button>
      </form>
      <div id="splashMsg" style="font-size:12.5px;margin-top:10px;"></div>
      <?php
        $hasFb = $showSocial && ! empty($fb['enabled']) && ! empty($fb['url']);
        $hasIg = $showSocial && ! empty($ig['enabled']) && ! empty($ig['url']);
      ?>
      <div id="splashSocialSection" class="splash-social-section" data-db-social-authoritative="1" style="margin-top:16px;display:<?= ($hasFb || $hasIg) ? 'flex' : 'none' ?>;gap:12px;justify-content:center;font-size:13px;">
        <?php if ($hasFb): ?><a href="<?= esc((string) $fb['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" style="color:var(--teak);text-decoration:underline;">Facebook ↗</a><?php endif; ?>
        <?php if ($hasIg): ?><a href="<?= esc((string) $ig['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" style="color:var(--teak);text-decoration:underline;">Instagram ↗</a><?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>
<div class="toast" id="toast"></div>
<script src="<?= base_url('assets/js/main.js') ?>?v=<?= @filemtime(FCPATH . 'assets/js/main.js') ?: '1' ?>"></script>
<script>
function openSplashModal() { var m = document.getElementById('splashModal'); if (m) m.style.display = 'flex'; }
function closeSplashModal() { var m = document.getElementById('splashModal'); if (m) m.style.display = 'none'; }
document.getElementById('splashNewsletterForm')?.addEventListener('submit', async function (e) {
  e.preventDefault();
  var form = e.target;
  var msg = document.getElementById('splashMsg');
  try {
    var res = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json' }, body: new FormData(form) });
    var data = await res.json().catch(function () { return { ok: false, message: 'Unexpected response' }; });
    msg.style.color = data.ok ? '#2E7D32' : '#8E2B26';
    msg.textContent = data.message || (data.ok ? 'Subscribed!' : 'Subscription failed.');
    if (data.ok) form.reset();
  } catch (err) {
    msg.style.color = '#8E2B26';
    msg.textContent = 'Could not submit subscription. Please try again.';
  }
});
</script>
<?= $this->endSection() ?>
