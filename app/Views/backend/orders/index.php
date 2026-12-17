<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Orders &amp; Payments (Prototype) — The Space Back Office</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .ord-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      border-bottom: 1px solid #DDD5C6;
      padding-bottom: 10px;
      margin-bottom: 18px;
    }

    .ord-tab-btn {
      padding: 8px 16px;
      border: 1px solid #CFC5B3;
      background: #FFF;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
    }

    .ord-tab-btn.active {
      background: #4A2E22;
      color: #FFF;
      border-color: #4A2E22;
    }

    .ord-summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 12px;
      margin-bottom: 18px;
    }

    .ord-stat {
      background: #FFF;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
      padding: 12px 14px;
    }

    .ord-stat small {
      display: block;
      color: #8C8A85;
      font-size: 11px;
      text-transform: uppercase;
      letter-spacing: .06em;
    }

    .ord-stat b {
      font-size: 20px;
      color: #4A2E22;
    }

    .ord-toolbar {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
      margin-bottom: 14px;
    }

    .ord-toolbar input,
    .ord-toolbar select {
      margin-bottom: 0;
      max-width: 240px;
    }

    .ord-table-wrap {
      overflow-x: auto;
      background: #FFF;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
    }

    .ord-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(20, 15, 12, 0.68);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
      z-index: 950;
    }

    .ord-modal-backdrop.on {
      display: flex;
    }

    .ord-modal-card {
      background: #FAF8F3;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
      max-width: 820px;
      width: 100%;
      max-height: 90vh;
      overflow-y: auto;
      padding: 22px;
    }

    .ord-grid-2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    @media (max-width: 720px) {
      .ord-grid-2 {
        grid-template-columns: 1fr;
      }
    }

    .badge-warn {
      background: #FFF8E1;
      color: #8D6E63;
      border: 1px solid #FFE082;
      padding: 3px 8px;
      border-radius: 3px;
      font-size: 11px;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;border-bottom:2px solid var(--border-color);padding-bottom:12px;margin-bottom:18px;">
      <div>
        <h3 style="margin:0;border:none;padding:0;">Orders, Enquiries &amp; Manual Payment Records</h3>
        <div style="font-size:12px;color:#8C8A85;margin-top:4px;">Prototype Order Lifecycle · Currency: USD · Manual Back Office Records Only (No External Payment Integration)</div>
      </div>
      <span class="badge-warn">Simulated / Manual Prototype Mode</span>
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
            <tr>
              <th>Enquiry ID</th>
              <th>Customer</th>
              <th>Artwork</th>
              <th>Status</th>
              <th>Quoted (USD)</th>
              <th>Order Link</th>
              <th>Actions</th>
            </tr>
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
            <tr>
              <th>Order ID</th>
              <th>Customer Snapshot</th>
              <th>Artwork(s)</th>
              <th>Order Status</th>
              <th>Payment Status</th>
              <th>Fulfillment</th>
              <th>Total (USD)</th>
              <th>Actions</th>
            </tr>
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
            <tr>
              <th>Record ID</th>
              <th>Order ID</th>
              <th>Type</th>
              <th>Method</th>
              <th>Amount (USD)</th>
              <th>Reference</th>
              <th>Verification</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody id="pay-tbody"></tbody>
        </table>
      </div>
    </section>
  </div>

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

  <script src="<?= base_url('assets/js/data.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>"></script>
  <script>
    (function initOrdersPage() {
      const svc = window.THE_SPACE_ORDER_SERVICE;
      const adminUi = window.THE_SPACE_ADMIN_UI;
      if (!svc) return;

      const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
      } [m]));
      const modal = document.getElementById('ord-detail-modal');
      const modalTitle = document.getElementById('ord-modal-title');
      const modalBody = document.getElementById('ord-modal-body');

      let lastModalTriggerEl = null;

      function closeModal() {
        modal.classList.remove('on');
        modalBody.innerHTML = '';
        if (lastModalTriggerEl && typeof lastModalTriggerEl.focus === 'function' && lastModalTriggerEl.isConnected) {
          try {
            lastModalTriggerEl.focus();
          } catch (e) {}
        }
        lastModalTriggerEl = null;
      }
      document.getElementById('ord-modal-close').addEventListener('click', closeModal);
      modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
      });
      document.addEventListener('keydown', (e) => {
        if (!modal.classList.contains('on')) return;
        if (document.querySelector('.admin-dialog-card')) return;
        if (e.key === 'Escape') {
          e.preventDefault();
          closeModal();
          return;
        }
        if (e.key === 'Tab') {
          const focusables = [...modal.querySelectorAll('button:not([disabled]), [href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')]
            .filter(el => el.offsetParent !== null);
          if (!focusables.length) return;
          const first = focusables[0];
          const last = focusables[focusables.length - 1];
          if (e.shiftKey && (!modal.contains(document.activeElement) || document.activeElement === first)) {
            e.preventDefault();
            last.focus();
          } else if (!e.shiftKey && (!modal.contains(document.activeElement) || document.activeElement === last)) {
            e.preventDefault();
            first.focus();
          }
        }
      });

      let activeTab = 'enquiries';
      document.querySelectorAll('[data-ord-tab]').forEach(btn => {
        btn.addEventListener('click', () => {
          activeTab = btn.getAttribute('data-ord-tab');
          document.querySelectorAll('[data-ord-tab]').forEach(b => b.classList.toggle('active', b === btn));
          document.getElementById('panel-enquiries').style.display = activeTab === 'enquiries' ? '' : 'none';
          document.getElementById('panel-orders').style.display = activeTab === 'orders' ? '' : 'none';
          document.getElementById('panel-payments').style.display = activeTab === 'payments' ? '' : 'none';
        });
      });

      function renderAll() {
        const state = svc.getState();
        const m = svc.getDashboardMetrics();
        document.getElementById('cnt-tab-enq').textContent = String(state.enquiries.length);
        document.getElementById('cnt-tab-ord').textContent = String(state.orders.length);
        document.getElementById('cnt-tab-pay').textContent = String(state.paymentRecords.length);

        document.getElementById('ord-summary-cards').innerHTML = [
          ['Total Enquiries', String(m.totalEnquiries)],
          ['New Enquiries', String(m.newEnquiries)],
          ['Active Orders', String(m.activeOrders)],
          ['Reserved Artworks', String(m.reservedArtworks)],
          ['Confirmed Sales (USD)', svc.formatCents(m.confirmedSalesCents)],
          ['Outstanding (USD)', svc.formatCents(m.outstandingBalancesCents)],
          ['Net Recorded Payments', svc.formatCents(m.netRecordedPaymentsCents)]
        ].map(([k, v]) => `<div class="ord-stat"><small>${esc(k)}</small><b>${esc(v)}</b></div>`).join('');

        // Render Enquiries
        const enqQ = (document.getElementById('enq-search').value || '').trim().toLowerCase();
        const enqSt = document.getElementById('enq-status-filter').value;
        const enqs = state.enquiries.filter(e => {
          if (enqSt !== 'all' && e.enquiryStatus !== enqSt) return false;
          if (!enqQ) return true;
          const hay = `${e.enquiryId} ${e.contactSnapshot?.name} ${e.contactSnapshot?.email} ${e.artworkId} ${e.artworkTitleSnapshot}`.toLowerCase();
          return hay.includes(enqQ);
        });
        document.getElementById('enq-tbody').innerHTML = enqs.length ? enqs.map(e => {
          const quo = e.quotationId ? state.quotations.find(q => q.quotationId === e.quotationId) : null;
          return `<tr>
          <td><strong>${esc(e.enquiryId)}</strong><br><small>${esc((e.createdAt || '').slice(0, 10))}</small></td>
          <td>${esc(e.contactSnapshot?.name)}<br><small>${esc(e.contactSnapshot?.email)} · ${esc(e.customerRefId || '')}</small></td>
          <td><strong>${esc(e.artworkId)}</strong> — ${esc(e.artworkTitleSnapshot)}</td>
          <td><span class="status-pill">${esc(e.enquiryStatus)}</span></td>
          <td>${quo ? esc(svc.formatCents(quo.quotedAmountCents)) : '—'}</td>
          <td>${e.convertedOrderId ? `<code>${esc(e.convertedOrderId)}</code>` : '—'}</td>
          <td><button type="button" class="btn btn-small" data-open-enq="${esc(e.enquiryId)}">Manage</button></td>
        </tr>`;
        }).join('') : '<tr><td colspan="7" style="text-align:center;color:#8C8A85;">No enquiries recorded yet.</td></tr>';

        // Render Orders
        const ordQ = (document.getElementById('ord-search').value || '').trim().toLowerCase();
        const ordSt = document.getElementById('ord-status-filter').value;
        const ords = state.orders.filter(o => {
          if (ordSt !== 'all' && o.orderStatus !== ordSt) return false;
          if (!ordQ) return true;
          const items = state.orderItems.filter(i => i.orderId === o.orderId);
          const hay = `${o.orderId} ${o.buyerSnapshot?.name} ${o.buyerSnapshot?.email} ${items.map(i => i.artworkId + ' ' + i.artworkTitle).join(' ')}`.toLowerCase();
          return hay.includes(ordQ);
        });
        document.getElementById('ord-tbody').innerHTML = ords.length ? ords.map(o => {
          const items = state.orderItems.filter(i => i.orderId === o.orderId);
          return `<tr>
          <td><strong>${esc(o.orderId)}</strong><br><small>${esc(o.sourceType)}</small></td>
          <td>${esc(o.buyerSnapshot?.name)}<br><small>${esc(o.buyerSnapshot?.email)} · ${esc(o.customerRefId || '')}</small></td>
          <td>${items.map(i => `<div><strong>${esc(i.artworkId)}</strong> ${esc(i.artworkTitle)}</div>`).join('')}</td>
          <td><span class="status-pill">${esc(o.orderStatus)}</span></td>
          <td><span class="status-pill">${esc(o.paymentStatus)}</span></td>
          <td>${esc(o.fulfillmentStatus)}</td>
          <td><strong>${esc(svc.formatCents(o.totalCents))}</strong></td>
          <td><button type="button" class="btn btn-small" data-open-ord="${esc(o.orderId)}">Manage</button></td>
        </tr>`;
        }).join('') : '<tr><td colspan="8" style="text-align:center;color:#8C8A85;">No orders recorded yet.</td></tr>';

        // Render Payments
        const pays = state.paymentRecords.slice().reverse();
        document.getElementById('pay-tbody').innerHTML = pays.length ? pays.map(p => `<tr>
        <td><strong>${esc(p.paymentId)}</strong></td>
        <td><code>${esc(p.orderId)}</code></td>
        <td>${esc(p.recordType)}</td>
        <td>${esc(p.paymentMethod)}</td>
        <td><strong>${esc(svc.formatCents(p.amountCents))}</strong></td>
        <td>${esc(p.referenceNo)}</td>
        <td><small>${esc(p.verificationStatus)}</small></td>
        <td>${esc(p.paymentDate)}</td>
      </tr>`).join('') : '<tr><td colspan="8" style="text-align:center;color:#8C8A85;">No manual payment or refund records yet.</td></tr>';
      }

      function openEnquiryModal(enquiryId) {
        const state = svc.getState();
        const e = state.enquiries.find(x => x.enquiryId === enquiryId);
        if (!e) return;
        const quo = e.quotationId ? state.quotations.find(q => q.quotationId === e.quotationId) : null;
        modalTitle.textContent = `Enquiry ${e.enquiryId} (${e.enquiryStatus})`;
        modalBody.innerHTML = `
        <div class="ord-grid-2" style="margin-bottom:14px;">
          <div>
            <strong>Customer Snapshot</strong><br>
            Name: ${esc(e.contactSnapshot?.name)}<br>
            Email: ${esc(e.contactSnapshot?.email)}<br>
            Phone: ${esc(e.contactSnapshot?.phone)} · ${esc(e.contactSnapshot?.channel)}<br>
            Customer Ref: <code>${esc(e.customerRefId || 'N/A')}</code>
          </div>
          <div>
            <strong>Artwork</strong><br>
            ${esc(e.artworkId)} — ${esc(e.artworkTitleSnapshot)}<br>
            Artist: ${esc(e.artistNameSnapshot)}<br>
            Current Quote: ${quo ? esc(svc.formatCents(quo.quotedAmountCents)) : 'Not quoted'}<br>
            Converted Order: ${e.convertedOrderId ? `<code>${esc(e.convertedOrderId)}</code>` : 'None'}
          </div>
        </div>
        <div class="ord-grid-2" style="margin-bottom:14px;padding-top:12px;border-top:1px solid #DDD5C6;">
          <div>
            <label>Create / Update Quotation (USD)</label>
            <input type="number" id="m-quote-usd" min="1" step="0.01" placeholder="e.g. 2500" value="${quo ? esc(svc.fromCents(quo.quotedAmountCents)) : ''}">
            <input type="text" id="m-quote-notes" placeholder="Quotation notes">
            <button type="button" class="btn btn-small" id="m-save-quote-btn">Save USD Quotation</button>
          </div>
          <div>
            <label>Add Internal Note / Contact Log</label>
            <input type="text" id="m-enq-note" placeholder="Note or contact summary">
            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:6px;">
              <button type="button" class="btn btn-small" id="m-add-contact-btn">Log Contact</button>
              <button type="button" class="btn btn-small" id="m-convert-order-btn" style="background:#4E6B3A;">Convert to Order</button>
              <button type="button" class="btn btn-small btn-dark" id="m-close-enq-btn">Close Enquiry</button>
            </div>
          </div>
        </div>
      `;
        document.getElementById('m-save-quote-btn').onclick = async () => {
          try {
            const val = document.getElementById('m-quote-usd').value;
            const notes = document.getElementById('m-quote-notes').value;
            await svc.createQuotation({
              enquiryId: e.enquiryId,
              quotedAmountUsd: val,
              notes
            });
            renderAll();
            openEnquiryModal(e.enquiryId);
            if (adminUi) await adminUi.showSuccess({
              title: 'Quotation saved',
              message: `USD quotation recorded for ${e.enquiryId}.`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Quotation error',
              message: err.message
            });
          }
        };
        document.getElementById('m-add-contact-btn').onclick = async () => {
          const txt = document.getElementById('m-enq-note').value.trim();
          if (!txt) return;
          await svc.updateEnquiry(e.enquiryId, {
            contactLog: {
              channel: e.contactSnapshot?.channel || 'Email',
              summary: txt
            }
          });
          renderAll();
          openEnquiryModal(e.enquiryId);
        };
        document.getElementById('m-convert-order-btn').onclick = async () => {
          try {
            const ord = await svc.convertEnquiryToOrder({
              enquiryId: e.enquiryId,
              expectedUpdatedAt: e.updatedAt
            });
            renderAll();
            closeModal();
            if (adminUi) await adminUi.showSuccess({
              title: 'Converted to Order',
              message: `Created Order ${ord.orderId} (Pending / Unpaid).`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Conversion blocked',
              message: err.message
            });
          }
        };
        document.getElementById('m-close-enq-btn').onclick = async () => {
          await svc.updateEnquiry(e.enquiryId, {
            enquiryStatus: 'Closed'
          });
          renderAll();
          openEnquiryModal(e.enquiryId);
        };
        modal.classList.add('on');
      }

      function openOrderModal(orderId) {
        const state = svc.getState();
        const o = state.orders.find(x => x.orderId === orderId);
        if (!o) return;
        const items = state.orderItems.filter(i => i.orderId === orderId);
        const pays = state.paymentRecords.filter(p => p.orderId === orderId);
        const hist = state.statusHistory.filter(h => h.orderId === orderId);
        const resList = state.artworkReservations.filter(r => r.controllingOrderId === orderId);
        const summary = svc.computePaymentSummary(orderId, o.totalCents);

        modalTitle.textContent = `Order ${o.orderId} · ${o.orderStatus}`;
        modalBody.innerHTML = `
        <div class="ord-grid-2" style="margin-bottom:14px;">
          <div>
            <strong>Immutable Buyer Snapshot</strong><br>
            ${esc(o.buyerSnapshot?.name)}<br>
            ${esc(o.buyerSnapshot?.email)} · ${esc(o.buyerSnapshot?.phone)}<br>
            Customer Ref: <code>${esc(o.customerRefId || '')}</code><br>
            Preferred Method: ${esc(o.preferredPaymentMethod)}
          </div>
          <div>
            <strong>Financial &amp; Status Summary (USD)</strong><br>
            Order Total: <b>${esc(svc.formatCents(o.totalCents))}</b><br>
            Net Paid (Manual): <b>${esc(svc.formatCents(summary.netPaidCents))}</b> · Outstanding: <b>${esc(svc.formatCents(summary.outstandingCents))}</b><br>
            Order: <b>${esc(o.orderStatus)}</b> · Payment: <b>${esc(o.paymentStatus)}</b><br>
            Sale Confirmed: <b>${o.saleConfirmed ? 'Yes (Sold)' : 'No'}</b>
          </div>
        </div>

        <div style="margin-bottom:14px;padding:10px;background:#FFF;border:1px solid #DDD5C6;border-radius:4px;">
          <strong>Immutable Order Items &amp; Artwork Reservations</strong>
          ${items.map(it => {
            const r = resList.find(x => x.artworkId === it.artworkId);
            return `<div style="margin-top:6px;font-size:13px;">• <b>${esc(it.artworkId)}</b> — ${esc(it.artworkTitle)} (${esc(it.artistName)}) · Qty ${it.quantity} · ${esc(svc.formatCents(it.agreedUnitPriceCents))} · Reservation: <code>${esc(r ? r.status : 'Not Reserved')}</code></div>`;
          }).join('')}
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;">
            ${(() => {
              const allReserved = items.length > 0 && items.every(it => resList.some(r => r.artworkId === it.artworkId && r.status === 'Active'));
              const isTerminal = o.orderStatus === 'Cancelled' || o.orderStatus === 'Completed';
              const canReserve = !isTerminal && !o.saleConfirmed && !allReserved;
              const reserveHint = isTerminal ? `Terminal (${o.orderStatus})` : (o.saleConfirmed ? 'Already Sold' : (allReserved ? 'Already Reserved' : ''));
              const canConfirmSale = !isTerminal && !o.saleConfirmed && summary.paymentStatus === 'Paid';
              const saleHint = o.saleConfirmed ? 'Sale Confirmed' : (isTerminal ? `Terminal (${o.orderStatus})` : (summary.paymentStatus !== 'Paid' ? 'Requires Payment: Paid' : ''));
              const canComplete = o.orderStatus === 'Confirmed';
              const completeHint = o.orderStatus === 'Completed' ? 'Already Completed' : (o.orderStatus === 'Cancelled' ? 'Cancelled' : (o.orderStatus !== 'Confirmed' ? 'Requires Confirmed Order' : ''));
              const canCancel = !isTerminal && summary.netPaidCents === 0;
              const cancelHint = isTerminal ? `Terminal (${o.orderStatus})` : (summary.netPaidCents > 0 ? 'Refund net payment before cancelling' : '');
              return `
                <button type="button" class="btn btn-small" id="m-reserve-btn" ${canReserve ? '' : `disabled title="${esc(reserveHint)}"`}>Reserve Artwork(s)</button>
                <button type="button" class="btn btn-small" id="m-confirm-sale-btn" style="background:#4E6B3A;" ${canConfirmSale ? '' : `disabled title="${esc(saleHint)}"`}>Confirm Sale (Mark Sold)</button>
                <button type="button" class="btn btn-small" id="m-complete-btn" ${canComplete ? '' : `disabled title="${esc(completeHint)}"`}>Mark Completed</button>
                <button type="button" class="btn btn-small btn-dark" id="m-cancel-ord-btn" ${canCancel ? '' : `disabled title="${esc(cancelHint)}"`}>Cancel Order</button>
                <div style="width:100%;font-size:11px;color:#8C8A85;">${[reserveHint && 'Reserve: ' + reserveHint, saleHint && 'Sale: ' + saleHint, completeHint && 'Complete: ' + completeHint, cancelHint && 'Cancel: ' + cancelHint].filter(Boolean).join(' · ')}</div>
              `;
            })()}
          </div>
        </div>

        <div class="ord-grid-2" style="margin-bottom:14px;">
          <div style="padding:10px;background:#FFF;border:1px solid #DDD5C6;border-radius:4px;">
            <strong>Record Manual Prototype Payment (USD)</strong>
            <select id="m-pay-method" style="margin-top:6px;">
              <option value="bankTransfer">Bank Transfer (Manual)</option>
              <option value="creditDebitCard">Credit / Debit Card (Manual)</option>
              <option value="paypal">PayPal (Manual)</option>
              <option value="stripeCheckout">Stripe Checkout (Manual)</option>
            </select>
            <input type="number" id="m-pay-amt" min="0.01" step="0.01" placeholder="Amount USD">
            <input type="text" id="m-pay-ref" placeholder="Reference No. (required)">
            <button type="button" class="btn btn-small" id="m-record-pay-btn">Record Manual Payment</button>
          </div>
          <div style="padding:10px;background:#FFF;border:1px solid #DDD5C6;border-radius:4px;">
            <strong>Fulfillment &amp; Refund</strong>
            <select id="m-ful-status" style="margin-top:6px;">
              ${svc.FULFILLMENT_STATUSES.map(fs => `<option value="${esc(fs)}" ${o.fulfillmentStatus === fs ? 'selected' : ''}>${esc(fs)}</option>`).join('')}
            </select>
            <input type="text" id="m-ful-track" placeholder="Tracking / Collection note">
            <button type="button" class="btn btn-small" id="m-save-ful-btn">Update Fulfillment</button>
            ${pays.filter(p => p.recordType === 'payment').length ? `
              <hr style="margin:10px 0;border:0;border-top:1px solid #EEE;">
              <select id="m-refund-pay-id">
                ${pays.filter(p => p.recordType === 'payment').map(p => `<option value="${esc(p.paymentId)}">${esc(p.paymentId)} (${esc(svc.formatCents(p.amountCents))})</option>`).join('')}
              </select>
              <input type="number" id="m-refund-amt" min="0.01" step="0.01" placeholder="Refund USD">
              <button type="button" class="btn btn-small btn-dark" id="m-record-refund-btn">Record Refund</button>
            ` : ''}
          </div>
        </div>

        <div style="padding:10px;background:#FFF;border:1px solid #DDD5C6;border-radius:4px;">
          <strong>Status History</strong>
          <div id="m-status-history" style="font-size:12px;margin-top:6px;max-height:140px;overflow-y:auto;">
            ${hist.map(h => `<div>[${esc(h.timestamp)}] <b>${esc(h.entity)}</b>: ${esc(h.fromStatus || '—')} → <b>${esc(h.toStatus)}</b> (${esc(h.reason)})</div>`).join('') || 'No history'}
          </div>
        </div>
      `;

        document.getElementById('m-reserve-btn').onclick = async () => {
          try {
            await svc.reserveOrderArtworks(orderId, o.updatedAt);
            renderAll();
            openOrderModal(orderId);
            if (adminUi) await adminUi.showSuccess({
              title: 'Artwork reserved',
              message: `Artwork(s) reserved under Order ${orderId}.`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Reservation blocked',
              message: err.message
            });
          }
        };
        document.getElementById('m-confirm-sale-btn').onclick = async () => {
          if (adminUi) {
            const ok = await adminUi.confirm({
              title: 'Confirm artwork sale?',
              message: `Confirm sale for Order ${orderId}? This marks the artwork(s) as Sold.`,
              confirmLabel: 'Confirm Sale',
              cancelLabel: 'Cancel'
            });
            if (!ok) return;
          }
          try {
            await svc.confirmOrderSale(orderId, o.updatedAt);
            renderAll();
            openOrderModal(orderId);
            if (adminUi) await adminUi.showSuccess({
              title: 'Sale confirmed',
              message: `Order ${orderId} confirmed and artwork marked Sold.`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Sale confirmation blocked',
              message: err.message
            });
          }
        };
        document.getElementById('m-complete-btn').onclick = async () => {
          try {
            await svc.updateOrderStatus(orderId, 'Completed', 'Marked Completed in Back Office');
            renderAll();
            openOrderModal(orderId);
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Transition blocked',
              message: err.message
            });
          }
        };
        document.getElementById('m-cancel-ord-btn').onclick = async () => {
          if (adminUi) {
            const ok = await adminUi.confirm({
              title: 'Cancel order?',
              message: `Cancel Order ${orderId}? Unpaid reservations will be released.`,
              confirmLabel: 'Cancel Order',
              cancelLabel: 'Keep Order',
              danger: true
            });
            if (!ok) return;
          }
          try {
            await svc.cancelOrder(orderId, 'Cancelled in Back Office', o.updatedAt);
            renderAll();
            openOrderModal(orderId);
            if (adminUi) await adminUi.showSuccess({
              title: 'Order cancelled',
              message: `Order ${orderId} has been cancelled.`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Cancellation blocked',
              message: err.message
            });
          }
        };
        let payAttemptKey = 'PAY-UI-' + orderId + '-' + Date.now().toString(36);
        let rfdAttemptKey = 'RFD-UI-' + orderId + '-' + Date.now().toString(36);
        ['m-pay-method', 'm-pay-amt', 'm-pay-ref'].forEach(fid => {
          const el = document.getElementById(fid);
          if (el) el.addEventListener('input', () => {
            payAttemptKey = 'PAY-UI-' + orderId + '-' + Date.now().toString(36);
          });
        });
        ['m-refund-pay-id', 'm-refund-amt'].forEach(fid => {
          const el = document.getElementById(fid);
          if (el) el.addEventListener('input', () => {
            rfdAttemptKey = 'RFD-UI-' + orderId + '-' + Date.now().toString(36);
          });
        });

        document.getElementById('m-record-pay-btn').onclick = async () => {
          const btn = document.getElementById('m-record-pay-btn');
          if (btn.disabled) return;
          btn.disabled = true;
          try {
            const method = document.getElementById('m-pay-method').value;
            const amt = document.getElementById('m-pay-amt').value;
            const ref = document.getElementById('m-pay-ref').value;
            await svc.recordPayment({
              orderId,
              paymentMethod: method,
              amountUsd: amt,
              referenceNo: ref,
              idempotencyKey: payAttemptKey
            });
            payAttemptKey = 'PAY-UI-' + orderId + '-' + Date.now().toString(36);
            renderAll();
            openOrderModal(orderId);
            if (adminUi) await adminUi.showSuccess({
              title: 'Payment recorded',
              message: `Manual prototype payment recorded for ${orderId}.`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Payment rejected',
              message: err.message
            });
          } finally {
            btn.disabled = false;
          }
        };
        document.getElementById('m-save-ful-btn').onclick = async () => {
          const st = document.getElementById('m-ful-status').value;
          const tr = document.getElementById('m-ful-track').value;
          await svc.updateFulfillment(orderId, st, tr, '');
          renderAll();
          openOrderModal(orderId);
        };
        const rfdBtn = document.getElementById('m-record-refund-btn');
        if (rfdBtn) {
          rfdBtn.onclick = async () => {
            if (rfdBtn.disabled) return;
            rfdBtn.disabled = true;
            try {
              const relId = document.getElementById('m-refund-pay-id').value;
              const amt = document.getElementById('m-refund-amt').value;
              await svc.recordRefund({
                orderId,
                relatedPaymentId: relId,
                amountUsd: amt,
                idempotencyKey: rfdAttemptKey
              });
              rfdAttemptKey = 'RFD-UI-' + orderId + '-' + Date.now().toString(36);
              renderAll();
              openOrderModal(orderId);
              if (adminUi) await adminUi.showSuccess({
                title: 'Refund recorded',
                message: `Manual refund recorded for ${orderId}.`
              });
            } catch (err) {
              if (adminUi) await adminUi.showError({
                title: 'Refund rejected',
                message: err.message
              });
            } finally {
              rfdBtn.disabled = false;
            }
          };
        }
        modal.classList.add('on');
      }

      document.getElementById('enq-tbody').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-open-enq]');
        if (btn) {
          lastModalTriggerEl = btn;
          openEnquiryModal(btn.getAttribute('data-open-enq'));
        }
      });
      document.getElementById('ord-tbody').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-open-ord]');
        if (btn) {
          lastModalTriggerEl = btn;
          openOrderModal(btn.getAttribute('data-open-ord'));
        }
      });
      document.getElementById('enq-search').addEventListener('input', renderAll);
      document.getElementById('enq-status-filter').addEventListener('change', renderAll);
      document.getElementById('ord-search').addEventListener('input', renderAll);
      document.getElementById('ord-status-filter').addEventListener('change', renderAll);
      window.addEventListener('storage', renderAll);

      renderAll();
    })();
  </script>
<?= $this->endSection() ?>
