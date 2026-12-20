<?= $this->extend('backend/layouts/main') ?>
<?php
$can = static function (string $perm) use ($isSuperAdmin, $permissions): bool {
    return ! empty($isSuperAdmin) || in_array($perm, $permissions ?? [], true);
};
$shopArtists = (int) ($kpis['shopArtistsCount'] ?? 0);
$wineEnabled = ! empty($kpis['wineEnabled']);
$wineMinAge  = (int) ($kpis['wineMinimumAge'] ?? 20);
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Back Office Entry — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .entry-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin: 24px 0;
    }

    @media (max-width: 1000px) {
      .entry-grid {
        grid-template-columns: 1fr;
      }

      .card-container {
        flex-direction: column;
      }
    }

    .entry-card {
      background: #fff;
      border: 1px solid var(--border-color);
      border-radius: 8px;
      padding: 20px;
      text-decoration: none;
      color: var(--text-main);
      display: block;
      transition: all .2s;
    }

    .entry-card:hover {
      border-color: var(--primary-btn);
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.06);
    }

    .entry-card h4 {
      margin: 0 0 6px;
      font-size: 16px;
    }

    .entry-card p {
      margin: 0;
      font-size: 13px;
      color: #6b625b;
      line-height: 1.5;
    }

    .entry-card--disabled {
      opacity: 0.72;
      background: #FAF8F3;
      cursor: default;
    }

    .entry-card--disabled:hover {
      border-color: var(--border-color);
      transform: none;
      box-shadow: none;
    }

    .sec-note {
      background: #fff;
      border: 1px solid var(--border-color);
      border-left: 4px solid #2E7D32;
      border-radius: 6px;
      padding: 18px 20px;
      margin-top: 24px;
    }
  </style>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>" defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">Back Office Entry — The Space</h3>
        <span style="font-size:13px;color:#8C8A85;">Direct Administrative Entry Path: <code>backend/entry</code> · Authoritative MariaDB</span>
      </div>
      <a href="<?= site_url('backend') ?>" class="btn" style="text-decoration:none;">Open Full Dashboard →</a>
    </div>

    <div class="card-container">
      <div class="card">
        <h4>Published Shop Artists</h4>
        <div class="number" id="entry-artist-count"><?= esc((string) $shopArtists) ?></div>
        <small id="entry-shop-mode" style="color:#8C8A85;">
          <?= $shopArtists <= 1
              ? 'Single Artist Mode (Selector Hidden)'
              : esc("Multi-Artist Mode ({$shopArtists} Artists · Selector Active)") ?>
        </small>
      </div>
      <div class="card">
        <h4>Total Artworks</h4>
        <div class="number" id="entry-art-count"><?= esc((string) ($kpis['artworksTotal'] ?? 0)) ?></div>
        <small style="color:#8C8A85;"><?= esc((string) ($kpis['artworksPublished'] ?? 0)) ?> Published · MariaDB Catalogue</small>
      </div>
      <div class="card">
        <h4>Exhibitions</h4>
        <div class="number" id="entry-exh-count"><?= esc((string) ($kpis['exhTotal'] ?? 0)) ?></div>
        <small style="color:#8C8A85;"><?= esc((string) ($kpis['exhCurrent'] ?? 0)) ?> Currently Exhibiting</small>
      </div>
      <div class="card">
        <h4>Wine Mode</h4>
        <div class="number" id="entry-wine-status" style="color:var(--primary-btn);"><?= $wineEnabled ? 'ON' : 'OFF' ?></div>
        <small id="entry-age-status" style="color:#8C8A85;">
          <?= $wineEnabled
              ? esc("Age Gate: Active ({$wineMinAge}+)")
              : esc("Age Gate: {$wineMinAge}+ (Standby · Fail-Closed)") ?>
        </small>
      </div>
    </div>

    <div class="entry-grid">
      <a href="<?= site_url('backend') ?>" class="entry-card">
        <h4>1. Dashboard</h4>
        <p>Gallery overview, live MariaDB P0 metrics, and latest artworks.</p>
      </a>
      <?php if ($can('artists.read')): ?>
      <a href="<?= site_url('backend/artists') ?>" class="entry-card">
        <h4>2. Artists</h4>
        <p>Manage artist profiles, Published status, Shop visibility, and media. (<?= esc((string) ($kpis['artistsTotal'] ?? 0)) ?> active)</p>
      </a>
      <?php endif ?>
      <?php if ($can('artworks.read')): ?>
      <a href="<?= site_url('backend/artworks') ?>" class="entry-card">
        <h4>3. Artworks</h4>
        <p>Manage artwork catalogue, series, USD/TBC pricing, and availability. (<?= esc((string) ($kpis['artworksTotal'] ?? 0)) ?> works)</p>
      </a>
      <?php endif ?>
      <?php if ($can('exhibitions.read')): ?>
      <a href="<?= site_url('backend/exhibitions') ?>" class="entry-card">
        <h4>4. Exhibitions</h4>
        <p>Configure current and upcoming exhibitions across Space venues. (<?= esc((string) ($kpis['exhTotal'] ?? 0)) ?> records)</p>
      </a>
      <?php endif ?>
      <?php if ($can('spaces.read')): ?>
      <a href="<?= site_url('backend/spaces') ?>" class="entry-card">
        <h4>5. Spaces &amp; Journal</h4>
        <p>Manage gallery spaces (<?= esc((string) ($kpis['spacesTotal'] ?? 0)) ?>) and journal stories (<?= esc((string) ($kpis['journalTotal'] ?? 0)) ?>).</p>
      </a>
      <?php endif ?>
      <?php if ($can('settings.read')): ?>
      <a href="<?= site_url('backend/settings') ?>" class="entry-card">
        <h4>6. Website Settings</h4>
        <p>Canonical <code>site_config_v1</code> settings (v<?= esc((string) ($kpis['configVersion'] ?? 1)) ?>) with fail-closed P1/Wine compliance locks.</p>
      </a>
      <?php endif ?>
      <div class="entry-card entry-card--disabled">
        <h4>Customers &amp; Orders (Deferred / P1)</h4>
        <p>Deferred to Phase 05C / P1. Server-side orders, enquiries, manual payments, and customer master are disabled in P0.</p>
      </div>
    </div>

    <div class="sec-note">
      <h4 style="margin:0 0 8px;color:#2E7D32;">Active Security Architecture Status</h4>
      <p style="margin:0;font-size:13.5px;color:#4A2E22;line-height:1.6;">
        This Back Office runs on <strong>CodeIgniter 4 + MariaDB</strong> with server-side authentication, session regeneration, Role-Based Access Control (RBAC), CSRF protection, least-privilege database grants, and append-only audit logging. Legacy browser <code>localStorage</code> / <code>data.js</code> KPI fallbacks have been removed from this view.
      </p>
    </div>
  </div>
<?= $this->endSection() ?>
