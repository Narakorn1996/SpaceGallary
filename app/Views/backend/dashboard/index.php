<?= $this->extend('backend/layouts/main') ?>
<?php
$can = static function (string $perm) use ($isSuperAdmin, $permissions): bool {
    return ! empty($isSuperAdmin) || in_array($perm, $permissions ?? [], true);
};
$shopArtists = (int) ($kpis['shopArtistsCount'] ?? 0);
$wineEnabled = ! empty($kpis['wineEnabled']);
?>
<?= $this->section('head') ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .action-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin: 24px 0 32px 0;
    }

    @media (max-width: 1000px) {
      .action-grid {
        grid-template-columns: repeat(2, 1fr);
      }

      .card-container {
        flex-direction: column;
      }
    }

    .action-btn {
      background: #ffffff;
      border: 1px solid var(--border-color);
      padding: 16px;
      border-radius: 6px;
      display: flex;
      align-items: center;
      gap: 12px;
      text-decoration: none;
      color: var(--text-main);
      font-weight: 500;
      transition: all .2s;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
    }

    .action-btn:hover {
      border-color: var(--primary-btn);
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.06);
    }

    .action-btn--disabled {
      opacity: 0.65;
      background: #FAF8F3;
      cursor: default;
    }

    .action-btn--disabled:hover {
      border-color: var(--border-color);
      transform: none;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
    }

    .status-pill {
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 11px;
      font-weight: 600;
      display: inline-block;
    }

    .status-avail {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .status-sold {
      background: #FFEBEE;
      color: #C62828;
    }

    .status-pending {
      background: #FFF8E1;
      color: #F57F17;
    }

    .art-thumb-placeholder {
      width: 44px;
      height: 44px;
      border-radius: 3px;
      border: 1px solid #DDD5C6;
      background: #FAF8F3;
      color: #8C8A85;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: 600;
    }
  </style>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>" defer></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:24px;flex-wrap:wrap;gap:8px;">
      <h3 style="margin:0;border:none;padding:0;">ภาพรวมระบบแกลเลอรี (Gallery Dashboard)</h3>
      <span style="font-size:13px;color:#8C8A85;">Space No. 01: Sansai Art Space, Chiang Mai · Authoritative MariaDB</span>
    </div>

    <!-- P0 Module Status Summary Bar -->
    <div id="dashP0SummaryBar" style="background:#FAF8F3;border:1px solid #DDD5C6;border-radius:6px;padding:14px 18px;margin-bottom:20px;">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
        <strong style="font-size:13px;color:#4A2E22;">Live P0 Content Metrics (MariaDB)</strong>
        <span style="font-size:11px;color:#8C8A85;">Currency: <?= esc((string) ($kpis['currency'] ?? 'USD')) ?> · Orders &amp; Manual Payments: Deferred / P1 Disabled</span>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;font-size:12px;">
        <div><span style="color:#8C8A85;">Artists (Active / Pub):</span> <strong><?= esc((string) ($kpis['artistsTotal'] ?? 0)) ?> / <?= esc((string) ($kpis['artistsPublished'] ?? 0)) ?></strong></div>
        <div><span style="color:#8C8A85;">Artworks (Total / Shop):</span> <strong><?= esc((string) ($kpis['artworksTotal'] ?? 0)) ?> / <?= esc((string) ($kpis['artworksInShop'] ?? 0)) ?></strong></div>
        <div><span style="color:#8C8A85;">Exhibitions (Pub / Live):</span> <strong><?= esc((string) ($kpis['exhPublished'] ?? 0)) ?> / <?= esc((string) ($kpis['exhCurrent'] ?? 0)) ?></strong></div>
        <div><span style="color:#8C8A85;">Spaces (Total / Pub):</span> <strong><?= esc((string) ($kpis['spacesTotal'] ?? 0)) ?> / <?= esc((string) ($kpis['spacesPublished'] ?? 0)) ?></strong></div>
        <div><span style="color:#8C8A85;">Journal (Total / Pub):</span> <strong><?= esc((string) ($kpis['journalTotal'] ?? 0)) ?> / <?= esc((string) ($kpis['journalPublished'] ?? 0)) ?></strong></div>
        <div><span style="color:#8C8A85;">Wine Mode:</span> <strong><?= $wineEnabled ? 'ON' : 'OFF (Fail-Closed)' ?></strong></div>
      </div>
    </div>

    <!-- 4 Stats Cards -->
    <div class="card-container">
      <div class="card">
        <h4>Confirmed Sales (USD)</h4>
        <div class="number" style="font-size:20px;color:#8C8A85;padding-top:6px;">Deferred / P1 Disabled</div>
        <small style="color:#8C8A85;">Orders &amp; manual payments pending Phase 05C</small>
      </div>
      <div class="card">
        <h4>ผลงานศิลปะในระบบ</h4>
        <div class="number" id="dashTotalArt"><?= esc((string) ($kpis['artworksTotal'] ?? 0)) ?></div>
        <small id="dashArtistMeta" style="color:#2E7D32;">● <?= esc((string) $shopArtists) ?> Published Shop Artist<?= $shopArtists === 1 ? '' : 's' ?></small>
      </div>
      <div class="card">
        <h4>นิทรรศการ (Exhibitions)</h4>
        <div class="number" id="dashTotalExh"><?= esc((string) ($kpis['exhTotal'] ?? 0)) ?></div>
        <small id="dashExhMeta" style="color:#9C4A24;">● <?= esc((string) ($kpis['exhCurrent'] ?? 0)) ?> Currently Exhibiting</small>
      </div>
      <div class="card">
        <h4>Customers &amp; Subscribers</h4>
        <div class="number" style="font-size:20px;color:#8C8A85;padding-top:6px;">Deferred / P1 Disabled</div>
        <small style="color:#8C8A85;">Customer master &amp; PDPA consent pending Phase 05C</small>
      </div>
    </div>

    <!-- Quick Shortcuts (RBAC-aware CI4 routes) -->
    <h4 style="margin:28px 0 12px 0;font-size:14px;color:var(--text-main);text-transform:uppercase;letter-spacing:.05em;">คำสั่งด่วน (Quick Actions)</h4>
    <div class="action-grid">
      <?php if ($can('artworks.read')): ?>
      <a href="<?= site_url('backend/artworks') ?>" class="action-btn">
        <span style="font-size:24px;">🎨</span>
        <div>
          <div style="font-size:14px;font-weight:600;">จัดการผลงานศิลปะ</div>
          <small style="color:#8C8A85;">ข้อมูลผลงาน &amp; ราคา USD/TBC</small>
        </div>
      </a>
      <?php endif ?>
      <?php if ($can('artists.read')): ?>
      <a href="<?= site_url('backend/artists') ?>" class="action-btn">
        <span style="font-size:24px;">👤</span>
        <div>
          <div style="font-size:14px;font-weight:600;">จัดการศิลปิน</div>
          <small style="color:#8C8A85;">โปรไฟล์ &amp; สื่อศิลปิน</small>
        </div>
      </a>
      <?php endif ?>
      <?php if ($can('spaces.read')): ?>
      <a href="<?= site_url('backend/spaces') ?>" class="action-btn">
        <span style="font-size:24px;">🏛️</span>
        <div>
          <div style="font-size:14px;font-weight:600;">จัดการพื้นที่แกลเลอรี</div>
          <small style="color:#8C8A85;">Spaces &amp; Sansai</small>
        </div>
      </a>
      <?php else: ?>
      <div class="action-btn action-btn--disabled">
        <span style="font-size:24px;">🍷</span>
        <div>
          <div style="font-size:14px;font-weight:600;">Wine Mode</div>
          <small style="color:#8C8A85;">Deferred / Disabled</small>
        </div>
      </div>
      <?php endif ?>
      <a href="<?= site_url('') ?>" target="_blank" rel="noopener" class="action-btn">
        <span style="font-size:24px;">🌐</span>
        <div>
          <div style="font-size:14px;font-weight:600;">เปิดเว็บไซต์หน้าบ้าน</div>
          <small style="color:#8C8A85;">The Space FrontEnd</small>
        </div>
      </a>
    </div>

    <!-- Recent Artworks Table (Server-Rendered from MariaDB ArtworkModel) -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:32px;">
      <h4 style="margin:0;font-size:16px;color:var(--text-main);">ผลงานศิลปะล่าสุดในคอลเลกชัน (Latest Artworks)</h4>
      <?php if ($can('artworks.read')): ?>
      <a href="<?= site_url('backend/artworks') ?>" style="font-size:13px;color:var(--primary-btn);text-decoration:none;font-weight:600;">จัดการผลงานทั้งหมด <?= esc((string) ($kpis['artworksTotal'] ?? 0)) ?> ชิ้น →</a>
      <?php endif ?>
    </div>

    <table>
      <thead>
        <tr>
          <th>ภาพ</th>
          <th>รหัส</th>
          <th>ชื่อภาพ (อังกฤษ / ไทย)</th>
          <th>ซีรีส์ (Theme)</th>
          <th>ขนาด &amp; เทคนิค</th>
          <th>ราคา</th>
          <th>สถานะ</th>
        </tr>
      </thead>
      <tbody id="dashArtTableBody">
        <?php if (empty($latestArtworks)): ?>
          <tr>
            <td colspan="7" style="text-align:center;color:#8C8A85;padding:24px;">ยังไม่มีผลงานศิลปะในฐานข้อมูล</td>
          </tr>
        <?php else: ?>
          <?php foreach ($latestArtworks as $w): ?>
            <?php
              $stRaw = strtolower((string) ($w['status'] ?? 'available'));
              $pillClass = match ($stRaw) {
                  'available' => 'status-avail',
                  'sold'      => 'status-sold',
                  default     => 'status-pending',
              };
              $priceLabel = (! empty($w['is_price_tbc']) || $w['price_usd'] === null || $w['price_usd'] === '')
                  ? 'Price on request'
                  : '$' . number_format((float) $w['price_usd'], 2);
            ?>
            <tr>
              <td style="width:50px;">
                <?php if (! empty($w['media_uid'])): ?>
                  <img src="<?= esc(site_url('media/' . $w['media_uid']), 'attr') ?>" alt="<?= esc((string) ($w['title_en'] ?? ''), 'attr') ?>" style="width:44px;height:44px;object-fit:cover;border-radius:3px;border:1px solid #ddd;">
                <?php else: ?>
                  <div class="art-thumb-placeholder"><?= esc((string) ($w['artwork_code'] ?? 'ART')) ?></div>
                <?php endif ?>
              </td>
              <td style="font-weight:600;"><?= esc((string) ($w['artwork_code'] ?? '')) ?></td>
              <td>
                <strong><?= esc((string) ($w['title_en'] ?? '')) ?></strong>
                <?php if (! empty($w['title_th'])): ?>
                  <br><small style="color:#777;"><?= esc((string) $w['title_th']) ?></small>
                <?php endif ?>
              </td>
              <td><?= esc((string) ($w['series_theme'] ?? '—')) ?></td>
              <td><small><?= esc((string) ($w['medium_tech'] ?? '—')) ?><br><?= esc((string) ($w['dimensions'] ?? '—')) ?></small></td>
              <td style="font-weight:600;"><?= esc($priceLabel) ?></td>
              <td><span class="status-pill <?= esc($pillClass, 'attr') ?>"><?= esc(ucfirst($stRaw)) ?></span></td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
      </tbody>
    </table>

  </div>
<?= $this->endSection() ?>
