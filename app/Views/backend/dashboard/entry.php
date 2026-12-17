<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Back Office Entry — The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .brand-mark {
      width: 28px;
      height: 28px;
      border: 1.5px solid #fff;
      border-radius: 50% 50% 0 0;
      position: relative;
      display: inline-block;
      margin-right: 10px;
    }

    .brand-mark:after {
      content: "";
      position: absolute;
      left: 6px;
      right: 6px;
      bottom: -1.5px;
      height: 10px;
      border: 1.5px solid #fff;
      border-bottom: 0;
    }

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

    .sec-note {
      background: #fff;
      border: 1px solid var(--border-color);
      border-left: 4px solid #8E2B26;
      border-radius: 6px;
      padding: 18px 20px;
      margin-top: 24px;
    }
  </style>
  <script src="<?= base_url('assets/js/data.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>" defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">Back Office Entry — The Space</h3>
        <span style="font-size:13px;color:#8C8A85;">Direct Administrative Entry Path: <code>backend/entry</code></span>
      </div>
      <a href="<?= site_url('backend') ?>" class="btn" style="text-decoration:none;">Open Full Dashboard →</a>
    </div>

    <div class="card-container">
      <div class="card">
        <h4>Published Shop Artists</h4>
        <div class="number" id="entry-artist-count">1</div>
        <small id="entry-shop-mode" style="color:#8C8A85;">Single Artist Mode (Selector Hidden)</small>
      </div>
      <div class="card">
        <h4>Total Artworks</h4>
        <div class="number" id="entry-art-count">13</div>
        <small style="color:#8C8A85;">Shared Catalogue Data Service</small>
      </div>
      <div class="card">
        <h4>Exhibitions</h4>
        <div class="number" id="entry-exh-count">2</div>
        <small style="color:#8C8A85;">Curated &amp; Upcoming</small>
      </div>
      <div class="card">
        <h4>Wine Mode</h4>
        <div class="number" id="entry-wine-status" style="color:var(--primary-btn);">OFF</div>
        <small id="entry-age-status" style="color:#8C8A85;">Age Gate: 20+ (Standby)</small>
      </div>
    </div>

    <div class="entry-grid">
      <a href="<?= site_url('backend') ?>" class="entry-card">
        <h4>1. Dashboard</h4>
        <p>Gallery overview, sales summary, and recent collector enquiries.</p>
      </a>
      <a href="<?= site_url('backend/artists') ?>" class="entry-card">
        <h4>2. Artists</h4>
        <p>Manage artist profiles, Published status, Shop visibility, and Adaptive Artist Selection.</p>
      </a>
      <a href="<?= site_url('backend/artworks') ?>" class="entry-card">
        <h4>3. Artworks</h4>
        <p>Manage artwork catalogue, series, pricing status, and availability.</p>
      </a>
      <a href="<?= site_url('backend/exhibitions') ?>" class="entry-card">
        <h4>4. Exhibitions</h4>
        <p>Configure current and upcoming exhibitions across Space venues.</p>
      </a>
      <a href="<?= site_url('backend/customers') ?>" class="entry-card">
        <h4>5. Customers</h4>
        <p>Review collector records, orders, and newsletter subscribers.</p>
      </a>
      <a href="<?= site_url('backend/settings') ?>" class="entry-card">
        <h4>6. Website Settings</h4>
        <p>Control Wine Mode, Wine Events, Age Gate (20+), and Wine Online Sales lock.</p>
      </a>
    </div>

    <div class="sec-note">
      <h4 style="margin:0 0 8px;color:#8E2B26;">Production Security Architecture Notice</h4>
      <p style="margin:0;font-size:13.5px;color:#4A2E22;line-height:1.6;">
        This Local Demo Back Office uses browser-local persistence (<code>localStorage</code>) on <code>127.0.0.1</code> and has <strong>no production authentication</strong>.
        Before deploying to production, <code>backend/entry</code> and all admin pages/APIs must enforce server-side authentication (redirecting unauthenticated requests to <code>/backend/login</code>), Role-Based Access Control (RBAC), session management, CSRF protection, server-side validation, audit logging, and session timeout.
      </p>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.THE_SPACE_CATALOG_SERVICE) {
        const cat = window.THE_SPACE_CATALOG_SERVICE.getCatalog();
        const eligible = window.THE_SPACE_CATALOG_SERVICE.getEligibleShopArtists(cat);
        document.getElementById('entry-artist-count').textContent = String(eligible.length);
        document.getElementById('entry-shop-mode').textContent = eligible.length <= 1 ?
          'Single Artist Mode (Selector Hidden)' :
          `Multi-Artist Mode (${eligible.length} Artists · Selector Active)`;
        document.getElementById('entry-art-count').textContent = String(cat.artworks.length);
        document.getElementById('entry-exh-count').textContent = String(cat.exhibitions.length);
      }
      if (window.THE_SPACE_SETTINGS_SERVICE) {
        const s = window.THE_SPACE_SETTINGS_SERVICE.loadSiteSettings();
        document.getElementById('entry-wine-status').textContent = s.wineEnabled ? 'ON' : 'OFF';
        document.getElementById('entry-age-status').textContent = s.wineEnabled ?
          `Age Gate: Active (${s.wineMinimumAge}+)` :
          `Age Gate: ${s.wineMinimumAge}+ (Standby)`;
      }
    });
  </script>
<?= $this->endSection() ?>
