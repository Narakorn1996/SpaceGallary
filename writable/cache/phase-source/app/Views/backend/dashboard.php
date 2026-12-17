<!DOCTYPE html>
<html lang="th">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - The Space Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../assets/admin/css/admin-style.css">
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
  </style>
  <script src="../assets/js/data.js"></script>
  <script src="../assets/js/main.js"></script>
  <script src="../assets/admin/js/admin-main.js" defer></script>
</head>

<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <div style="display:flex;align-items:center;margin-bottom:28px;">
      <div class="brand-mark"></div>
      <h2 style="margin:0;font-family:'Cormorant Garamond',serif;font-size:22px;letter-spacing:0.12em;">THE SPACE<br><small style="font-family:'Inter',sans-serif;font-size:10px;color:#8C8A85;letter-spacing:0.15em;">ADMIN PANEL</small></h2>
    </div>
    <a href="dashboard.html" class="active">ภาพรวม (Dashboard)</a>
    <a href="manage-arts.html">จัดการงานศิลปะ (Arts)</a>
    <a href="manage-customers.html">ข้อมูลลูกค้า & นักสะสม (Customers)</a>
    <a href="website-settings.html">ตั้งค่าเว็บไซต์ (Website Settings)</a>
    <a href="../wine.html" target="_blank">พอร์ตโฟลิโอไวน์ (Wine Cellar) ↗</a>
    <a href="../index.html" class="back-link">← กลับไปหน้าร้านค้า (FrontEnd)</a>
  </div>

  <!-- Content -->
  <div class="content">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:24px;">
      <h3 style="margin:0;border:none;padding:0;">ภาพรวมระบบแกลเลอรี (Gallery Dashboard)</h3>
      <span style="font-size:13px;color:#8C8A85;">Space No. 01: Sansai Art Space, Chiang Mai</span>
    </div>

    <!-- 4 Stats Cards -->
    <div id="dashOrderMetricsBar" style="background:#FAF8F3;border:1px solid #DDD5C6;border-radius:6px;padding:14px 18px;margin-bottom:20px;">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px;">
        <strong style="font-size:13px;color:#4A2E22;">Order &amp; Manual Payment Prototype Metrics (USD)</strong>
        <span style="font-size:11px;color:#8C8A85;">Manual / simulated prototype totals — not externally verified financial transactions</span>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;font-size:12px;">
        <div><span style="color:#8C8A85;">Total Enquiries:</span> <strong id="dmTotalEnq">0</strong></div>
        <div><span style="color:#8C8A85;">New Enquiries:</span> <strong id="dmNewEnq">0</strong></div>
        <div><span style="color:#8C8A85;">Active Orders:</span> <strong id="dmActiveOrders">0</strong></div>
        <div><span style="color:#8C8A85;">Reserved Artworks:</span> <strong id="dmReservedArts">0</strong></div>
        <div><span style="color:#8C8A85;">Confirmed Sales:</span> <strong id="dmConfirmedSales">$0.00</strong></div>
        <div><span style="color:#8C8A85;">Outstanding:</span> <strong id="dmOutstanding">$0.00</strong></div>
        <div><span style="color:#8C8A85;">Recorded Payments:</span> <strong id="dmRecordedPay">$0.00</strong></div>
        <div><span style="color:#8C8A85;">Recorded Refunds:</span> <strong id="dmRecordedRefund">$0.00</strong></div>
        <div><span style="color:#8C8A85;">Net Payments:</span> <strong id="dmNetPay">$0.00</strong></div>
      </div>
    </div>
    <div class="card-container">
      <div class="card">
        <h4>Confirmed Sales (Prototype USD)</h4>
        <div class="number" id="dashConfirmedSales" style="color:var(--primary-btn);">$0.00</div>
        <small id="dashSalesMeta" style="color:#8C8A85;">Net Recorded: $0.00 · Active Orders: 0</small>
      </div>
      <div class="card">
        <h4>ผลงานศิลปะในระบบ</h4>
        <div class="number" id="dashTotalArt">13</div>
        <small id="dashArtistMeta" style="color:#2E7D32;">● 1 Published Artist</small>
      </div>
      <div class="card">
        <h4>นิทรรศการ (Exhibitions)</h4>
        <div class="number" id="dashTotalExh">2</div>
        <small id="dashExhMeta" style="color:#9C4A24;">● 1 Currently Exhibiting</small>
      </div>
      <div class="card">
        <h4>Customers &amp; Subscribers (Prototype)</h4>
        <div class="number" id="dashTotalCust">0</div>
        <small id="dashCustMeta" style="color:#8C8A85;">Active: 0 · Subscribers: 0 · Collectors: 0</small>
      </div>
    </div>

    <!-- Quick Shortcuts -->
    <h4 style="margin:28px 0 12px 0;font-size:14px;color:var(--text-main);text-transform:uppercase;letter-spacing:.05em;">คำสั่งด่วน (Quick Actions)</h4>
    <div class="action-grid">
      <a href="manage-arts.html" class="action-btn">
        <span style="font-size:24px;">🎨</span>
        <div>
          <div style="font-size:14px;font-weight:600;">เพิ่มผลงานศิลปะ</div>
          <small style="color:#8C8A85;">อัปโหลดภาพ & วิดีโอ</small>
        </div>
      </a>
      <a href="manage-customers.html" class="action-btn">
        <span style="font-size:24px;">👥</span>
        <div>
          <div style="font-size:14px;font-weight:600;">รายชื่อลูกค้า & นักสะสม</div>
          <small style="color:#8C8A85;">ประวัติซื้อ & e-Tax</small>
        </div>
      </a>
      <a href="../wine.html" target="_blank" class="action-btn">
        <span style="font-size:24px;">🍷</span>
        <div>
          <div style="font-size:14px;font-weight:600;">สต็อกไวน์ในห้องบ่ม</div>
          <small style="color:#8C8A85;">ตรวจสอบขวด & โควตา</small>
        </div>
      </a>
      <a href="../index.html" target="_blank" class="action-btn">
        <span style="font-size:24px;">🌐</span>
        <div>
          <div style="font-size:14px;font-weight:600;">เปิดเว็บไซต์หน้าบ้าน</div>
          <small style="color:#8C8A85;">The Space FrontEnd</small>
        </div>
      </a>
    </div>

    <!-- Recent Artworks Table -->
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:32px;">
      <h4 style="margin:0;font-size:16px;color:var(--text-main);">ผลงานศิลปะล่าสุดในคอลเลกชัน (Latest Artworks)</h4>
      <a href="manage-arts.html" style="font-size:13px;color:var(--primary-btn);text-decoration:none;font-weight:600;">จัดการผลงานทั้งหมด 13 ชิ้น →</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>ภาพ</th>
          <th>รหัส</th>
          <th>ชื่อภาพ (อังกฤษ / ไทย)</th>
          <th>ซีรีส์ (Theme)</th>
          <th>ขนาด & เทคนิค</th>
          <th>ราคา</th>
          <th>สถานะ</th>
        </tr>
      </thead>
      <tbody id="dashArtTableBody"></tbody>
    </table>

  </div>

  <script>
    // Populate Artworks Table from data.js
    if (typeof works !== 'undefined' && Array.isArray(works)) {
      document.getElementById('dashTotalArt').textContent = works.length;
      const tbody = document.getElementById('dashArtTableBody');
      const recent = works.slice(0, 5);
      tbody.innerHTML = recent.map(w => `
        <tr>
          <td style="width:50px;"><img src="${w.img}" style="width:44px;height:44px;object-fit:cover;border-radius:3px;border:1px solid #ddd;"></td>
          <td style="font-weight:600;">${w.id}</td>
          <td><strong>${w.t}</strong><br><small style="color:#777;">${w.th}</small></td>
          <td>${w.ser}</td>
          <td><small>${w.tech}<br>${w.s}</small></td>
          <td style="font-weight:600;">${typeof w.p === 'number' ? '$' + w.p.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : w.p}</td>
          <td><span class="status-pill ${w.st === 'Available' ? 'status-avail' : 'status-sold'}">${w.st}</span></td>
        </tr>
      `).join('');
    }

    const dashWineEl = document.getElementById('dashTotalWine');
    if (typeof wines !== 'undefined' && Array.isArray(wines) && dashWineEl) {
      dashWineEl.textContent = wines.length;
    }

    // Authoritative Customer Metrics (no hardcoded 18 offset)
    try {
      if (window.THE_SPACE_CUSTOMER_SERVICE) {
        const cm = window.THE_SPACE_CUSTOMER_SERVICE.getDashboardCustomerMetrics();
        document.getElementById('dashTotalCust').textContent = String(cm.totalCustomers);
        document.getElementById('dashCustMeta').textContent = `Active: ${cm.activeCustomers} · Subscribers: ${cm.newsletterSubscribers} · Collectors: ${cm.collectors} · VIP: ${cm.vipCustomers}`;
      }
    } catch (e) {
      document.getElementById('dashTotalCust').textContent = 'ERR';
      document.getElementById('dashCustMeta').textContent = 'Customer Master integrity error';
    }
  </script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (!window.THE_SPACE_CATALOG_SERVICE) return;
      const cat = window.THE_SPACE_CATALOG_SERVICE.getCatalog();
      const eligible = window.THE_SPACE_CATALOG_SERVICE.getEligibleShopArtists(cat);
      const activeExh = (cat.exhibitions || []).filter(e => e.published && e.currentlyExhibiting);
      const artEl = document.getElementById('dashTotalArt');
      const artMeta = document.getElementById('dashArtistMeta');
      const exhEl = document.getElementById('dashTotalExh');
      const exhMeta = document.getElementById('dashExhMeta');
      const shopWorks = window.THE_SPACE_CATALOG_SERVICE.getShopArtworks(cat);
      if (artEl) artEl.textContent = String(shopWorks.length);
      if (artMeta) artMeta.textContent = `● ${eligible.length} Published Shop Artist${eligible.length === 1 ? '' : 's'}`;
      if (exhEl) exhEl.textContent = String(cat.exhibitions.length);
      if (exhMeta) exhMeta.textContent = `● ${activeExh.length} Currently Exhibiting`;
      if (window.THE_SPACE_ORDER_SERVICE) {
        const m = window.THE_SPACE_ORDER_SERVICE.getDashboardMetrics();
        const fmtC = window.THE_SPACE_ORDER_SERVICE.formatCents;
        if (document.getElementById('dashConfirmedSales')) document.getElementById('dashConfirmedSales').textContent = fmtC(m.confirmedSalesCents);
        if (document.getElementById('dashSalesMeta')) document.getElementById('dashSalesMeta').textContent = `Net Recorded: ${fmtC(m.netRecordedPaymentsCents)} · Active Orders: ${m.activeOrders}`;
        if (document.getElementById('dmTotalEnq')) document.getElementById('dmTotalEnq').textContent = String(m.totalEnquiries);
        if (document.getElementById('dmNewEnq')) document.getElementById('dmNewEnq').textContent = String(m.newEnquiries);
        if (document.getElementById('dmActiveOrders')) document.getElementById('dmActiveOrders').textContent = String(m.activeOrders);
        if (document.getElementById('dmReservedArts')) document.getElementById('dmReservedArts').textContent = String(m.reservedArtworks);
        if (document.getElementById('dmConfirmedSales')) document.getElementById('dmConfirmedSales').textContent = fmtC(m.confirmedSalesCents);
        if (document.getElementById('dmOutstanding')) document.getElementById('dmOutstanding').textContent = fmtC(m.outstandingBalancesCents);
        if (document.getElementById('dmRecordedPay')) document.getElementById('dmRecordedPay').textContent = fmtC(m.recordedPaymentsCents);
        if (document.getElementById('dmRecordedRefund')) document.getElementById('dmRecordedRefund').textContent = fmtC(m.recordedRefundsCents);
        if (document.getElementById('dmNetPay')) document.getElementById('dmNetPay').textContent = fmtC(m.netRecordedPaymentsCents);
      }
    });
  </script>
  <?php echo view('logout'); ?>
</body>

</html>
