<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders &amp; Payments — The Space Back Office</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .ord-tabs { display: flex; gap: 8px; flex-wrap: wrap; border-bottom: 1px solid #DDD5C6; padding-bottom: 10px; margin-bottom: 18px; }
  .ord-tab-btn { padding: 8px 16px; border: 1px solid #CFC5B3; background: #FFF; border-radius: 4px; cursor: pointer; font-size: 13px; }
  .ord-tab-btn.active { background: #4A2E22; color: #FFF; border-color: #4A2E22; }
  .ord-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin-bottom: 18px; }
  .ord-stat { background: #FFF; border: 1px solid #DDD5C6; border-radius: 6px; padding: 12px 14px; }
  .ord-stat small { display: block; color: #8C8A85; font-size: 11px; text-transform: uppercase; letter-spacing: .06em; }
  .ord-stat b { font-size: 20px; color: #4A2E22; }
  .ord-toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 14px; }
  .ord-toolbar input, .ord-toolbar select { margin-bottom: 0; max-width: 240px; }
  .ord-table-wrap { overflow-x: auto; background: #FFF; border: 1px solid #DDD5C6; border-radius: 6px; }
  .ord-modal-backdrop { position: fixed; inset: 0; background: rgba(20, 15, 12, 0.68); display: none; align-items: center; justify-content: center; padding: 16px; z-index: 950; }
  .ord-modal-backdrop.on { display: flex; }
  .ord-modal-card { background: #FAF8F3; border: 1px solid #DDD5C6; border-radius: 6px; max-width: 820px; width: 100%; max-height: 90vh; overflow-y: auto; padding: 22px; }
  .ord-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  @media (max-width: 720px) { .ord-grid-2 { grid-template-columns: 1fr; } }
  .badge-warn { background: #FFF8E1; color: #8D6E63; border: 1px solid #FFE082; padding: 3px 8px; border-radius: 3px; font-size: 11px; }
  .ord-banner-warn { background: #FFF8E1; border: 1px solid #FFE082; color: #7C3D12; padding: 12px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
  .ord-banner-ok { background: #E8F5E9; border: 1px solid #A5D6A7; color: #2E7D32; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
  .ord-banner-err { background: #FDF2F2; border: 1px solid #F5C2C2; color: #8E2B26; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
  .ord-card { background: #FFF; border: 1px solid #DDD5C6; border-radius: 6px; padding: 12px; margin-top: 12px; }
  .ord-btn-row { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 10px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content" data-mode="ci4">
  <div class="content">
    <?php if (empty($grantReady)): ?>
      <div class="ord-banner-warn" role="status">
        <strong>RUNTIME GRANT PENDING (Phase 05C):</strong> The 6 Orders &amp; Payments tables have been migrated in MariaDB, but runtime DB account grants are not yet applied. Run <code>docs/work-logs/owner-phase05c-orders-grants.sql</code> as DBA/root to enable live reads and writes.
      </div>
    <?php endif; ?>
    <div id="ord-banner" style="display:none;" role="status"></div>

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:18px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">Orders, Enquiries &amp; Manual Payment Records</h3>
        <div style="font-size:12px;color:#8C8A85;margin-top:4px;">MariaDB Transactional Order Lifecycle · Currency: USD · Append-Only Manual Payment Ledger · RBAC + CSRF Protected</div>
      </div>
      <span class="badge-warn">Manual Back Office Ledger</span>
    </div>

    <div class="ord-summary" id="ord-summary-cards"></div>

    <div class="ord-tabs">
      <button type="button" class="ord-tab-btn active" data-ord-tab="enquiries">1. Enquiries Inbox (<span id="cnt-tab-enq">0</span>)</button>
      <button type="button" class="ord-tab-btn" data-ord-tab="orders">2. Orders &amp; Fulfillment (<span id="cnt-tab-ord">0</span>)</button>
      <button type="button" class="ord-tab-btn" data-ord-tab="payments">3. Manual Payment Records (<span id="cnt-tab-pay">0</span>)</button>
    </div>

    <!-- Tab 1: Enquiries Inbox -->
    <section id="panel-enquiries">
      <div class="ord-toolbar">
        <input type="text" id="enq-search" placeholder="Search enquiry ref, customer, artwork...">
        <select id="enq-status-filter">
          <option value="all">All Enquiry Statuses</option>
          <option value="New">New</option>
          <option value="Contacted">Contacted</option>
          <option value="Quoted">Quoted</option>
          <option value="Converted">Converted</option>
          <option value="Closed">Closed</option>
        </select>
      </div>
      <div class="ord-table-wrap">
        <table>
          <thead>
            <tr><th>Enquiry ID</th><th>Customer</th><th>Artwork</th><th>Status</th><th>Quoted (USD)</th><th>Order Link</th><th>Actions</th></tr>
          </thead>
          <tbody id="enq-tbody"></tbody>
        </table>
      </div>
    </section>

    <!-- Tab 2: Orders & Fulfillment -->
    <section id="panel-orders" style="display:none;">
      <div class="ord-toolbar">
        <input type="text" id="ord-search" placeholder="Search order ID, customer, artwork...">
        <select id="ord-status-filter">
          <option value="all">All Order Statuses</option>
          <option value="Pending">Pending</option>
          <option value="Confirmed">Confirmed</option>
          <option value="Completed">Completed</option>
          <option value="Cancelled">Cancelled</option>
        </select>
      </div>
      <div class="ord-table-wrap">
        <table>
          <thead>
            <tr><th>Order ID</th><th>Customer Snapshot</th><th>Artwork(s)</th><th>Order Status</th><th>Payment Status</th><th>Fulfillment</th><th>Total (USD)</th><th>Actions</th></tr>
          </thead>
          <tbody id="ord-tbody"></tbody>
        </table>
      </div>
    </section>

    <!-- Tab 3: Manual Payment Records -->
    <section id="panel-payments" style="display:none;">
      <div class="ord-table-wrap">
        <table>
          <thead>
            <tr><th>Record ID</th><th>Order ID</th><th>Type</th><th>Method</th><th>Amount (USD)</th><th>Reference</th><th>Verification</th><th>Date</th></tr>
          </thead>
          <tbody id="pay-tbody"></tbody>
        </table>
      </div>
    </section>
  </div>
</main>

<!-- Detail Modal -->
<div class="ord-modal-backdrop" id="ord-detail-modal" role="dialog" aria-modal="true" aria-labelledby="ord-modal-title">
  <div class="ord-modal-card">
    <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #DDD5C6;padding-bottom:10px;margin-bottom:14px;">
      <h4 id="ord-modal-title" style="margin:0;">Detail</h4>
      <button type="button" class="btn btn-small btn-dark" id="ord-modal-close">Close</button>
    </div>
    <div id="ord-modal-body"></div>
  </div>
</div>

<script>
(function initOrdersPage() {
  var csrfName = <?= json_encode(csrf_token()) ?>;
  var csrfHash = <?= json_encode(csrf_hash()) ?>;
  var baseOrders = <?= json_encode(site_url('backend/orders/')) ?>;
  var stateUrl = <?= json_encode(site_url('backend/orders/state')) ?>;
  var appState = { enquiries: [], orders: [], orderItems: [], payments: [], reservations: [], history: [], metrics: {} };

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
    });
  }

  function fmtCents(c) {
    return '$' + (Number(c || 0) / 100).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function showBanner(type, text) {
    var b = document.getElementById('ord-banner');
    if (!b) return;
    b.style.display = 'block';
    b.className = type === 'error' ? 'ord-banner-err' : 'ord-banner-ok';
    b.textContent = text;
  }

  async function apiPost(url, payload) {
    var fd = new FormData();
    Object.keys(payload || {}).forEach(function (k) {
      if (payload[k] !== undefined && payload[k] !== null) fd.append(k, payload[k]);
    });
    fd.set(csrfName, csrfHash);
    var res = await fetch(url, {
      method: 'POST',
      headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      body: fd
    });
    var data = await res.json().catch(function () { return { ok: false, error: { message: 'Unexpected server response (' + res.status + ')' } }; });
    if (data && data.csrfToken && data.csrfHash) { csrfName = data.csrfToken; csrfHash = data.csrfHash; }
    if (!res.ok || data.ok === false) {
      throw new Error((data.error && data.error.message) ? data.error.message : ('HTTP ' + res.status));
    }
    return data;
  }

  var modal = document.getElementById('ord-detail-modal');
  var modalTitle = document.getElementById('ord-modal-title');
  var modalBody = document.getElementById('ord-modal-body');
  function closeModal() { modal.classList.remove('on'); modalBody.innerHTML = ''; }
  document.getElementById('ord-modal-close').addEventListener('click', closeModal);
  modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.classList.contains('on')) closeModal(); });

  document.querySelectorAll('[data-ord-tab]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var tab = btn.getAttribute('data-ord-tab');
      document.querySelectorAll('[data-ord-tab]').forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.getElementById('panel-enquiries').style.display = tab === 'enquiries' ? '' : 'none';
      document.getElementById('panel-orders').style.display = tab === 'orders' ? '' : 'none';
      document.getElementById('panel-payments').style.display = tab === 'payments' ? '' : 'none';
    });
  });

  async function reload() {
    try {
      appState = await apiPost(stateUrl, {});
      renderAll();
    } catch (err) {
      showBanner('error', err.message);
    }
  }

  function renderAll() {
    var m = appState.metrics || {};
    document.getElementById('cnt-tab-enq').textContent = String((appState.enquiries || []).length);
    document.getElementById('cnt-tab-ord').textContent = String((appState.orders || []).length);
    document.getElementById('cnt-tab-pay').textContent = String((appState.payments || []).length);

    document.getElementById('ord-summary-cards').innerHTML = [
      ['Total Enquiries', String(m.totalEnquiries || 0)],
      ['New Enquiries', String(m.newEnquiries || 0)],
      ['Active Orders', String(m.activeOrders || 0)],
      ['Reserved Artworks', String(m.reservedArtworks || 0)],
      ['Confirmed Sales (USD)', fmtCents(m.confirmedSalesCents)],
      ['Outstanding (USD)', fmtCents(m.outstandingBalancesCents)],
      ['Net Recorded Payments', fmtCents(m.netRecordedPaymentsCents)]
    ].map(function (kv) { return '<div class="ord-stat"><small>' + esc(kv[0]) + '</small><b>' + esc(kv[1]) + '</b></div>'; }).join('');

    var enqQ = (document.getElementById('enq-search').value || '').trim().toLowerCase();
    var enqSt = document.getElementById('enq-status-filter').value;
    var enqs = (appState.enquiries || []).filter(function (e) {
      if (enqSt !== 'all' && e.enquiry_status !== enqSt) return false;
      if (!enqQ) return true;
      return (e.enquiry_code + ' ' + e.contact_name + ' ' + (e.contact_email || '') + ' ' + (e.artwork_title_snapshot || '')).toLowerCase().indexOf(enqQ) !== -1;
    });
    document.getElementById('enq-tbody').innerHTML = enqs.length ? enqs.map(function (e) {
      return '<tr><td><strong>' + esc(e.enquiry_code) + '</strong><br><small>' + esc((e.created_at || '').slice(0, 10)) + '</small></td>' +
        '<td>' + esc(e.contact_name) + '<br><small>' + esc(e.contact_email || '') + '</small></td>' +
        '<td>' + esc(e.artwork_title_snapshot || '—') + '</td>' +
        '<td><span class="status-pill">' + esc(e.enquiry_status) + '</span></td>' +
        '<td>' + (e.quoted_amount_cents ? esc(fmtCents(e.quoted_amount_cents)) : '—') + '</td>' +
        '<td>' + (e.converted_order_code ? '<code>' + esc(e.converted_order_code) + '</code>' : '—') + '</td>' +
        '<td><button type="button" class="btn btn-small js-open-enq" data-id="' + e.id + '">Manage</button></td></tr>';
    }).join('') : '<tr><td colspan="7" style="text-align:center;color:#8C8A85;">No enquiries recorded yet.</td></tr>';

    var ordQ = (document.getElementById('ord-search').value || '').trim().toLowerCase();
    var ordSt = document.getElementById('ord-status-filter').value;
    var ords = (appState.orders || []).filter(function (o) {
      if (ordSt !== 'all' && o.order_status !== ordSt) return false;
      if (!ordQ) return true;
      return (o.order_code + ' ' + o.buyer_name + ' ' + (o.buyer_email || '')).toLowerCase().indexOf(ordQ) !== -1;
    });
    document.getElementById('ord-tbody').innerHTML = ords.length ? ords.map(function (o) {
      var items = (appState.orderItems || []).filter(function (i) { return Number(i.order_id) === Number(o.id); });
      return '<tr><td><strong>' + esc(o.order_code) + '</strong><br><small>' + esc(o.source_type) + '</small></td>' +
        '<td>' + esc(o.buyer_name) + '<br><small>' + esc(o.buyer_email || '') + '</small></td>' +
        '<td>' + (items.map(function (i) { return esc(i.artwork_title_snapshot); }).join(', ') || '—') + '</td>' +
        '<td><span class="status-pill">' + esc(o.order_status) + '</span></td>' +
        '<td><span class="status-pill">' + esc(o.payment_status) + '</span></td>' +
        '<td>' + esc(o.fulfillment_status) + '</td>' +
        '<td><strong>' + esc(fmtCents(o.total_cents)) + '</strong></td>' +
        '<td><button type="button" class="btn btn-small js-open-ord" data-id="' + o.id + '">Manage</button></td></tr>';
    }).join('') : '<tr><td colspan="8" style="text-align:center;color:#8C8A85;">No orders recorded yet.</td></tr>';

    var pays = appState.payments || [];
    document.getElementById('pay-tbody').innerHTML = pays.length ? pays.map(function (p) {
      return '<tr><td><strong>' + esc(p.payment_code) + '</strong></td><td><code>' + esc(p.order_code || p.order_id) + '</code></td><td>' + esc(p.record_type) + '</td><td>' + esc(p.payment_method) + '</td><td><strong>' + esc(fmtCents(p.amount_cents)) + '</strong></td><td>' + esc(p.reference_no) + '</td><td><small>' + esc(p.verification_status) + '</small></td><td>' + esc(p.payment_date) + '</td></tr>';
    }).join('') : '<tr><td colspan="8" style="text-align:center;color:#8C8A85;">No manual payment or refund records yet.</td></tr>';

    document.querySelectorAll('.js-open-enq').forEach(function (btn) {
      btn.addEventListener('click', function () { openEnquiryModal(Number(btn.dataset.id)); });
    });
    document.querySelectorAll('.js-open-ord').forEach(function (btn) {
      btn.addEventListener('click', function () { openOrderModal(Number(btn.dataset.id)); });
    });
  }

  function openEnquiryModal(id) {
    var e = (appState.enquiries || []).find(function (x) { return Number(x.id) === id; });
    if (!e) return;
    modalTitle.textContent = 'Enquiry ' + e.enquiry_code + ' (' + e.enquiry_status + ')';
    modalBody.innerHTML =
      '<div class="ord-grid-2"><div><strong>Customer</strong><br>' + esc(e.contact_name) + '<br>' + esc(e.contact_email || '') + '<br>' + esc(e.contact_phone || '') + '</div>' +
      '<div><strong>Artwork</strong><br>' + esc(e.artwork_title_snapshot || '—') + '<br><small>' + esc(e.message || '') + '</small></div></div>' +
      '<div class="ord-card"><strong>USD Quotation</strong><div class="ord-grid-2" style="margin-top:8px;">' +
        '<input type="number" step="0.01" id="enq-quote-amt" placeholder="Amount (USD)" value="' + (e.quoted_amount_cents ? (e.quoted_amount_cents / 100).toFixed(2) : '') + '">' +
        '<input type="text" id="enq-quote-note" placeholder="Quotation / contact note">' +
      '</div><div class="ord-btn-row">' +
        '<button type="button" class="btn btn-small" id="btn-save-quote">Save USD Quotation</button>' +
        '<button type="button" class="btn btn-small btn-dark" id="btn-log-contact">Log Contact</button>' +
        '<button type="button" class="btn btn-small" id="btn-convert-ord" style="background:#4E6B3A;">Convert to Order</button>' +
        '<button type="button" class="btn btn-small btn-dark" id="btn-close-enq">Close Enquiry</button>' +
      '</div></div>';
    modal.classList.add('on');

    document.getElementById('btn-save-quote').onclick = async function () {
      try { await apiPost(baseOrders + 'enquiry/' + id + '/quote', { amount_usd: document.getElementById('enq-quote-amt').value, notes: document.getElementById('enq-quote-note').value }); showBanner('ok', 'USD quotation saved.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); }
    };
    document.getElementById('btn-log-contact').onclick = async function () {
      try { await apiPost(baseOrders + 'enquiry/' + id + '/contact', { note: document.getElementById('enq-quote-note').value }); showBanner('ok', 'Contact logged.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); }
    };
    document.getElementById('btn-convert-ord').onclick = async function () {
      if (!window.confirm('Convert this enquiry into an Order?')) return;
      try { var r = await apiPost(baseOrders + 'enquiry/' + id + '/convert', {}); showBanner('ok', 'Converted to order ' + r.order_code); closeModal(); reload(); } catch (err) { showBanner('error', err.message); }
    };
    document.getElementById('btn-close-enq').onclick = async function () {
      if (!window.confirm('Close this enquiry?')) return;
      try { await apiPost(baseOrders + 'enquiry/' + id + '/close', { note: document.getElementById('enq-quote-note').value }); showBanner('ok', 'Enquiry closed.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); }
    };
  }

  function openOrderModal(id) {
    var o = (appState.orders || []).find(function (x) { return Number(x.id) === id; });
    if (!o) return;
    modalTitle.textContent = 'Order ' + o.order_code + ' (' + o.order_status + ')';
    modalBody.innerHTML =
      '<div class="ord-grid-2"><div><strong>Buyer</strong><br>' + esc(o.buyer_name) + '<br>' + esc(o.buyer_email || '') + '</div>' +
      '<div><strong>Totals (USD)</strong><br>Total: ' + fmtCents(o.total_cents) + ' · Paid: ' + fmtCents(o.paid_cents) + ' · Refunded: ' + fmtCents(o.refunded_cents) + '</div></div>' +
      '<div class="ord-btn-row">' +
        '<button type="button" class="btn btn-small btn-dark" id="btn-ord-reserve">Reserve Artwork(s)</button>' +
        '<button type="button" class="btn btn-small" id="btn-ord-confirm">Confirm Sale</button>' +
        '<button type="button" class="btn btn-small" id="btn-ord-complete" style="background:#4E6B3A;">Mark Completed</button>' +
        '<button type="button" class="btn btn-small btn-dark" id="btn-ord-cancel" style="color:#8E2B26;">Cancel Order</button>' +
      '</div>' +
      '<div class="ord-card"><strong>Manual Payment / Refund Ledger (Append-Only)</strong><div class="ord-grid-2" style="margin-top:8px;">' +
        '<input type="number" step="0.01" id="pay-amt" placeholder="Amount (USD)">' +
        '<input type="text" id="pay-ref" placeholder="Bank / receipt reference #">' +
        '<select id="pay-method"><option>Bank Transfer</option><option>Cash</option><option>Card (Manual)</option><option>Wire</option></select>' +
        '<input type="date" id="pay-date" value="' + new Date().toISOString().slice(0, 10) + '">' +
      '</div><div class="ord-btn-row">' +
        '<button type="button" class="btn btn-small" id="btn-rec-pay">Record Manual Payment</button>' +
        '<button type="button" class="btn btn-small btn-dark" id="btn-rec-ref">Record Refund</button>' +
      '</div></div>' +
      '<div class="ord-card"><strong>Fulfillment</strong><div class="ord-grid-2" style="margin-top:8px;">' +
        '<select id="ful-status">' + ['Not Started', 'Preparing', 'Shipped', 'Delivered', 'Collected'].map(function (st) { return '<option' + (o.fulfillment_status === st ? ' selected' : '') + '>' + st + '</option>'; }).join('') + '</select>' +
        '<input type="text" id="ful-track" placeholder="Tracking / courier reference" value="' + esc(o.tracking_ref || '') + '">' +
      '</div><div class="ord-btn-row"><button type="button" class="btn btn-small btn-dark" id="btn-upd-ful">Update Fulfillment</button></div></div>';
    modal.classList.add('on');

    document.getElementById('btn-ord-reserve').onclick = async function () { try { await apiPost(baseOrders + 'order/' + id + '/reserve', {}); showBanner('ok', 'Artworks reserved.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
    document.getElementById('btn-ord-confirm').onclick = async function () { try { await apiPost(baseOrders + 'order/' + id + '/confirm-sale', {}); showBanner('ok', 'Sale confirmed.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
    document.getElementById('btn-ord-complete').onclick = async function () { try { await apiPost(baseOrders + 'order/' + id + '/complete', {}); showBanner('ok', 'Order completed.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
    document.getElementById('btn-ord-cancel').onclick = async function () { if (!window.confirm('Cancel this order and release active reservations?')) return; try { await apiPost(baseOrders + 'order/' + id + '/cancel', { reason: 'Cancelled in Back Office' }); showBanner('ok', 'Order cancelled.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
    document.getElementById('btn-rec-pay').onclick = async function () { try { var r = await apiPost(baseOrders + 'order/' + id + '/payment', { amount_usd: document.getElementById('pay-amt').value, reference_no: document.getElementById('pay-ref').value, payment_method: document.getElementById('pay-method').value, payment_date: document.getElementById('pay-date').value }); showBanner('ok', 'Payment recorded: ' + r.payment_code); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
    document.getElementById('btn-rec-ref').onclick = async function () { try { var r = await apiPost(baseOrders + 'order/' + id + '/refund', { amount_usd: document.getElementById('pay-amt').value, reference_no: document.getElementById('pay-ref').value, payment_method: document.getElementById('pay-method').value, payment_date: document.getElementById('pay-date').value }); showBanner('ok', 'Refund recorded: ' + r.payment_code); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
    document.getElementById('btn-upd-ful').onclick = async function () { try { await apiPost(baseOrders + 'order/' + id + '/fulfillment', { fulfillment_status: document.getElementById('ful-status').value, tracking_ref: document.getElementById('ful-track').value }); showBanner('ok', 'Fulfillment updated.'); closeModal(); reload(); } catch (err) { showBanner('error', err.message); } };
  }

  ['enq-search', 'enq-status-filter', 'ord-search', 'ord-status-filter'].forEach(function (id) {
    document.getElementById(id)?.addEventListener(id.indexOf('search') !== -1 ? 'input' : 'change', renderAll);
  });
  reload();
})();
</script>
<?= $this->endSection() ?>
