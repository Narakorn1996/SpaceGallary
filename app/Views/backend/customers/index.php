<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Management — The Space Back Office</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
  <style>
    .content {
      min-width: 0;
      max-width: 100%;
      box-sizing: border-box;
    }

    .cm-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      border-bottom: 2px solid var(--border-color);
      padding-bottom: 12px;
      margin-bottom: 16px;
    }

    .cm-tabs {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 16px;
    }

    .cm-tab-btn {
      padding: 8px 14px;
      border: 1px solid #D5CEC0;
      background: #FAF8F3;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
      font-weight: 500;
      color: #4A2E22;
    }

    .cm-tab-btn.active {
      background: #1E1E1E;
      color: #FFF;
      border-color: #1E1E1E;
    }

    .cm-panel {
      display: none;
      min-width: 0;
      max-width: 100%;
    }

    .cm-panel.active {
      display: block;
    }

    .cm-filters {
      display: grid;
      grid-template-columns: minmax(160px, 2fr) repeat(4, minmax(100px, 1fr)) auto;
      gap: 8px;
      margin-bottom: 14px;
      align-items: center;
    }

    .cm-filters>* {
      min-width: 0;
      max-width: 100%;
    }

    @media (max-width: 1240px) {
      .cm-filters {
        grid-template-columns: 1fr 1fr;
      }
    }

    @media (max-width: 560px) {
      .cm-filters {
        grid-template-columns: 1fr;
      }
    }

    .table-scroll-wrap {
      overflow-x: auto;
      max-width: 100%;
      background: #FFF;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
    }

    .cm-badge {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 600;
      margin: 1px 2px;
    }

    .cm-b-active {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .cm-b-prov {
      background: #FFF8E1;
      color: #9C4A24;
    }

    .cm-b-arch {
      background: #ECEFF1;
      color: #546E7A;
    }

    .cm-b-merged {
      background: #F3E5F5;
      color: #6A1B9A;
    }

    .cm-b-granted {
      background: #E8F5E9;
      color: #2E7D32;
    }

    .cm-b-withdrawn {
      background: #FFEBEE;
      color: #C62828;
    }

    .cm-b-legacy {
      background: #FFF3E0;
      color: #E65100;
    }

    .cm-b-none {
      background: #F5F5F5;
      color: #616161;
    }

    .cm-b-tag {
      background: #EDE6D8;
      color: #4A2E22;
    }

    .cm-modal-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(20, 20, 20, 0.55);
      z-index: 9990;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }

    .cm-modal-backdrop.open {
      display: flex;
    }

    .cm-modal-card {
      background: #FFF;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
      width: 100%;
      max-width: 860px;
      max-height: 90vh;
      overflow-y: auto;
      padding: 20px;
      box-sizing: border-box;
    }

    .cm-form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }

    @media (max-width: 600px) {
      .cm-form-grid {
        grid-template-columns: 1fr;
      }
    }

    .cm-form-grid>div {
      min-width: 0;
    }

    .cm-compare-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin: 12px 0;
    }

    @media (max-width: 720px) {
      .cm-compare-grid {
        grid-template-columns: 1fr;
      }
    }

    .cm-compare-card {
      background: #FAF8F3;
      border: 1px solid #DDD5C6;
      border-radius: 6px;
      padding: 12px;
      min-width: 0;
      overflow-wrap: anywhere;
    }

    .cm-recovery-banner {
      display: none;
      background: #FDF2F2;
      border: 1px solid #C62828;
      color: #8E2B26;
      padding: 12px 14px;
      border-radius: 6px;
      margin-bottom: 14px;
      font-size: 13px;
    }

    .cm-pager {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 12px;
      font-size: 13px;
    }
  </style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="content">
<?= $this->include('backend/layouts/header') ?>

    <div id="cm-recovery-banner" class="cm-recovery-banner" role="alert"></div>

    <div class="cm-header">
      <div style="min-width:0;">
        <h3 style="margin:0;border:none;padding:0;">Customer Management (Prototype Master)</h3>
        <div style="font-size:12px;color:#8C8A85;margin-top:4px;">Authoritative Customer Master (`THE_SPACE_CUSTOMERS_V1`) · Immutable `CUS-...` IDs · PDPA Consent Separation</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <button type="button" class="btn" id="cm-add-btn">+ Add Customer</button>
      </div>
    </div>

    <div class="cm-tabs" role="tablist">
      <button type="button" class="cm-tab-btn active" data-tab="dir">Customer Directory</button>
      <button type="button" class="cm-tab-btn" data-tab="dup">Duplicate Review <span id="cm-dup-count" class="cm-badge cm-b-prov">0</span></button>
      <button type="button" class="cm-tab-btn" data-tab="subs">Newsletter Subscribers</button>
      <button type="button" class="cm-tab-btn" data-tab="mig">Migration &amp; Recovery</button>
    </div>

    <!-- Screen A: Customer Directory -->
    <div id="panel-dir" class="cm-panel active">
      <div class="cm-filters">
        <input type="text" id="f-search" placeholder="Search ID, name, email, or phone...">
        <select id="f-class">
          <option value="">All Classifications</option>
          <option value="VIP">VIP</option>
          <option value="Collector">Collector</option>
          <option value="Subscriber">Subscriber</option>
          <option value="Prospect">Prospect</option>
          <option value="Customer">Customer</option>
        </select>
        <select id="f-status">
          <option value="">All Statuses</option>
          <option value="Active">Active</option>
          <option value="Provisional">Provisional</option>
          <option value="Archived">Archived</option>
          <option value="Merged">Merged</option>
        </select>
        <select id="f-consent">
          <option value="">All Consent</option>
          <option value="Granted">Granted</option>
          <option value="Not Given">Not Given</option>
          <option value="Withdrawn">Withdrawn</option>
          <option value="Legacy / Unverified">Legacy / Unverified</option>
        </select>
        <select id="f-sort">
          <option value="updated_desc">Recently Active</option>
          <option value="name_asc">Name (A-Z)</option>
          <option value="orders_desc">Orders (High-Low)</option>
        </select>
        <button type="button" class="btn btn-small btn-dark" id="f-clear-btn">Clear</button>
      </div>

      <div class="table-scroll-wrap">
        <table>
          <thead>
            <tr>
              <th>Customer ID</th>
              <th>Name / Display</th>
              <th>Email</th>
              <th>Telephone</th>
              <th>Classifications</th>
              <th>Newsletter</th>
              <th>Enquiries</th>
              <th>Orders</th>
              <th>Last Activity</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="cm-dir-tbody"></tbody>
        </table>
      </div>
      <div class="cm-pager" id="cm-pager"></div>
    </div>

    <!-- Screen C: Duplicate Review -->
    <div id="panel-dup" class="cm-panel">
      <div id="cm-dup-list"></div>
      <div id="cm-dup-compare" style="display:none;background:#FFF;border:1px solid #DDD5C6;border-radius:6px;padding:16px;margin-top:14px;"></div>
      <h4 style="margin-top:20px;">Merge Audit History</h4>
      <div class="table-scroll-wrap">
        <table>
          <thead>
            <tr>
              <th>Merge ID</th>
              <th>Source</th>
              <th>Target</th>
              <th>Reason</th>
              <th>Consent</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody id="cm-merge-hist-tbody"></tbody>
        </table>
      </div>
    </div>

    <!-- Screen D: Newsletter Subscribers -->
    <div id="panel-subs" class="cm-panel">
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <select id="f-sub-consent" style="max-width:240px;">
          <option value="">All Consent States</option>
          <option value="Granted">Granted (Eligible)</option>
          <option value="Legacy / Unverified">Legacy / Unverified (Ineligible)</option>
          <option value="Withdrawn">Withdrawn / Unsubscribed</option>
        </select>
      </div>
      <div class="table-scroll-wrap">
        <table>
          <thead>
            <tr>
              <th>Email</th>
              <th>Customer ID</th>
              <th>Subscription Status</th>
              <th>Consent Status</th>
              <th>Consent Source</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="cm-subs-tbody"></tbody>
        </table>
      </div>
    </div>

    <!-- Migration & Recovery -->
    <div id="panel-mig" class="cm-panel">
      <div style="background:#FFF;border:1px solid #DDD5C6;border-radius:6px;padding:16px;">
        <h4 style="margin-top:0;">Legacy Customer Migration &amp; Recovery Journal</h4>
        <p style="font-size:13px;color:#5a524c;">Runs idempotent dry-run or live migration from <code>THE_SPACE_ORDERS_V1.customerRefs</code> and <code>the_space_subscribers</code> without fabricating missing names or consent evidence.</p>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" class="btn btn-dark" id="cm-mig-dry-btn">Preview Migration (Dry-Run)</button>
          <button type="button" class="btn" id="cm-mig-run-btn">Run Legacy Migration</button>
        </div>
        <div id="cm-mig-result" style="margin-top:12px;font-size:13px;"></div>
      </div>
    </div>
  </div>

  <!-- Add / Edit Customer Modal -->
  <div id="cm-form-modal" class="cm-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cm-form-title">
    <div class="cm-modal-card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
        <h4 id="cm-form-title" style="margin:0;">Add Customer</h4>
        <button type="button" class="btn btn-small btn-dark" id="cm-form-close">Close ×</button>
      </div>
      <form id="cm-customer-form">
        <input type="hidden" id="cf-id">
        <input type="hidden" id="cf-rev">
        <div class="cm-form-grid">
          <div><label>Display Name</label><input type="text" id="cf-displayName" placeholder="Leave empty if unknown"></div>
          <div><label>Customer Type</label><select id="cf-type">
              <option value="Individual">Individual</option>
              <option value="Organization">Organization</option>
              <option value="Unknown">Unknown</option>
            </select></div>
          <div><label>First Name</label><input type="text" id="cf-firstName"></div>
          <div><label>Last Name</label><input type="text" id="cf-lastName"></div>
          <div><label>Email</label><input type="email" id="cf-email"></div>
          <div><label>Telephone</label><input type="text" id="cf-phone" placeholder="e.g. +66 81 234 5678"></div>
          <div><label>Country</label><input type="text" id="cf-country"></div>
          <div><label>City</label><input type="text" id="cf-city"></div>
          <div><label>Preferred Channel</label><select id="cf-channel">
              <option value="">None</option>
              <option value="Email">Email</option>
              <option value="Phone">Phone</option>
              <option value="LINE">LINE</option>
              <option value="WhatsApp">WhatsApp</option>
            </select></div>
          <div><label>Manual Classifications</label>
            <div style="display:flex;gap:12px;padding-top:6px;">
              <label style="font-weight:400;"><input type="checkbox" id="cf-tag-vip" style="width:auto;"> VIP</label>
              <label style="font-weight:400;"><input type="checkbox" id="cf-tag-collector" style="width:auto;"> Collector</label>
            </div>
          </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:16px;">
          <button type="button" class="btn btn-dark" id="cm-form-cancel">Cancel</button>
          <button type="submit" class="btn" id="cm-form-submit">Save Customer</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Customer Profile Modal (6 Tabs) -->
  <div id="cm-profile-modal" class="cm-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cm-prof-title">
    <div class="cm-modal-card">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
        <div>
          <h4 id="cm-prof-title" style="margin:0;">Customer Profile</h4>
          <div id="cm-prof-sub" style="font-size:12px;color:#8C8A85;"></div>
        </div>
        <button type="button" class="btn btn-small btn-dark" id="cm-prof-close">Close ×</button>
      </div>
      <div class="cm-tabs" id="cm-prof-tabs">
        <button type="button" class="cm-tab-btn active" data-ptab="basic">1. Basic Info</button>
        <button type="button" class="cm-tab-btn" data-ptab="enq">2. Enquiries</button>
        <button type="button" class="cm-tab-btn" data-ptab="ord">3. Orders &amp; Purchases</button>
        <button type="button" class="cm-tab-btn" data-ptab="pay">4. Payments &amp; Refunds</button>
        <button type="button" class="cm-tab-btn" data-ptab="sub">5. Newsletter &amp; Consent</button>
        <button type="button" class="cm-tab-btn" data-ptab="notes">6. Notes &amp; Activity</button>
      </div>
      <div id="cm-prof-body"></div>
    </div>
  </div>

  <script src="<?= base_url('assets/js/data.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
  <script src="<?= base_url('assets/admin/js/admin-main.js') ?>"></script>
  <script>
    (function initManageCustomersUI() {
      const custSvc = window.THE_SPACE_CUSTOMER_SERVICE;
      const ordSvc = window.THE_SPACE_ORDER_SERVICE;
      const adminUi = window.THE_SPACE_ADMIN_UI;
      const txCoord = window.THE_SPACE_TX_COORDINATOR;
      if (!custSvc) return;

      const esc = (s) => String(s ?? '').replace(/[&<>"']/g, m => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;'
      } [m]));
      const fmtUsd = (cents) => '$' + (Number(cents || 0) / 100).toLocaleString('en-US', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
      });
      const PAGE_SIZE = 10;
      let curPage = 1;
      let formDirty = false;
      let lastTriggerEl = null;

      function checkRecoveryBanner() {
        const banner = document.getElementById('cm-recovery-banner');
        if (!txCoord) return;
        const st = txCoord.getRecoveryStatus();
        if (st.hasUnresolved) {
          banner.style.display = 'block';
          banner.innerHTML = `<strong>RECOVERY REQUIRED:</strong> ${st.entries.length} unresolved transaction journal entry(ies) detected. Multi-key writes are blocked until recovery is resolved.`;
        } else {
          banner.style.display = 'none';
        }
      }

      function getCustomerStatsMap(custState, ordState) {
        const map = new Map();
        const ensure = (cid) => {
          if (!map.has(cid)) map.set(cid, {
            enqCount: 0,
            ordCount: 0,
            compCount: 0,
            lastAt: null
          });
          return map.get(cid);
        };
        for (const e of (ordState.enquiries || [])) {
          if (!e.customerRefId) continue;
          const cid = custSvc.resolveEffectiveCustomerId(e.customerRefId, custState);
          const s = ensure(cid);
          s.enqCount++;
          if (!s.lastAt || (e.createdAt && e.createdAt > s.lastAt)) s.lastAt = e.createdAt;
        }
        for (const o of (ordState.orders || [])) {
          if (!o.customerRefId) continue;
          const cid = custSvc.resolveEffectiveCustomerId(o.customerRefId, custState);
          const s = ensure(cid);
          s.ordCount++;
          if (o.saleConfirmed === true && o.orderStatus !== 'Cancelled') s.compCount++;
          if (!s.lastAt || (o.updatedAt && o.updatedAt > s.lastAt)) s.lastAt = o.updatedAt;
        }
        return map;
      }

      function deriveTags(c, stats, custState) {
        const tags = [...(c.manualTags || [])];
        if (c.marketingConsentStatus === 'Granted' && custState.newsletterSubscriptions.some(s => s.customerId === c.customerId && s.subscriptionStatus === 'Subscribed')) {
          tags.push('Subscriber');
        }
        if (stats.enqCount > 0 && stats.ordCount === 0) tags.push('Prospect');
        if (stats.ordCount > 0) tags.push('Customer');
        if (stats.compCount > 0 && !tags.includes('Collector')) tags.push('Collector');
        return [...new Set(tags)];
      }

      function statusBadge(st) {
        const cls = st === 'Active' ? 'cm-b-active' : (st === 'Provisional' ? 'cm-b-prov' : (st === 'Archived' ? 'cm-b-arch' : 'cm-b-merged'));
        return `<span class="cm-badge ${cls}">${esc(st)}</span>`;
      }

      function consentBadge(cs) {
        const cls = cs === 'Granted' ? 'cm-b-granted' : (cs === 'Withdrawn' ? 'cm-b-withdrawn' : (cs === 'Legacy / Unverified' ? 'cm-b-legacy' : 'cm-b-none'));
        return `<span class="cm-badge ${cls}">${esc(cs || 'Not Given')}</span>`;
      }

      function renderDirectory() {
        checkRecoveryBanner();
        const tbody = document.getElementById('cm-dir-tbody');
        let custState, ordState;
        try {
          custState = custSvc.getState();
          ordState = ordSvc ? ordSvc.getState() : {
            enquiries: [],
            orders: [],
            paymentRecords: []
          };
        } catch (err) {
          tbody.innerHTML = `<tr><td colspan="11" style="color:#C62828;padding:16px;">Error loading Customer Master: ${esc(err.message)}</td></tr>`;
          return;
        }

        const pendingDup = custState.duplicateReviewQueue.filter(q => q.resolutionStatus === 'Pending').length;
        document.getElementById('cm-dup-count').textContent = String(pendingDup);

        const statsMap = getCustomerStatsMap(custState, ordState);
        const q = document.getElementById('f-search').value.trim().toLowerCase();
        const fClass = document.getElementById('f-class').value;
        const fStatus = document.getElementById('f-status').value;
        const fConsent = document.getElementById('f-consent').value;
        const fSort = document.getElementById('f-sort').value;

        let rows = custState.customers.map(c => {
          const st = statsMap.get(c.customerId) || {
            enqCount: 0,
            ordCount: 0,
            compCount: 0,
            lastAt: c.updatedAt
          };
          const tags = deriveTags(c, st, custState);
          const disp = custSvc.getDisplayFallback(c);
          return {
            c,
            st,
            tags,
            disp
          };
        });

        rows = rows.filter(r => {
          if (fClass && !r.tags.includes(fClass)) return false;
          if (fStatus && r.c.status !== fStatus) return false;
          if (fConsent && r.c.marketingConsentStatus !== fConsent) return false;
          if (q) {
            const hay = `${r.c.customerId} ${r.disp} ${r.c.primaryEmail || ''} ${r.c.primaryPhone || ''}`.toLowerCase();
            if (!hay.includes(q)) return false;
          }
          return true;
        });

        if (fSort === 'name_asc') rows.sort((a, b) => a.disp.localeCompare(b.disp));
        else if (fSort === 'orders_desc') rows.sort((a, b) => b.st.ordCount - a.st.ordCount);
        else rows.sort((a, b) => String(b.st.lastAt || b.c.updatedAt || '').localeCompare(String(a.st.lastAt || a.c.updatedAt || '')));

        const totalPages = Math.max(1, Math.ceil(rows.length / PAGE_SIZE));
        if (curPage > totalPages) curPage = totalPages;
        const slice = rows.slice((curPage - 1) * PAGE_SIZE, curPage * PAGE_SIZE);

        if (!slice.length) {
          tbody.innerHTML = `<tr><td colspan="11" style="text-align:center;padding:24px;color:#8C8A85;">No customer records match the current filters.</td></tr>`;
        } else {
          tbody.innerHTML = slice.map(({
            c,
            st,
            tags,
            disp
          }) => `
          <tr>
            <td style="font-weight:600;white-space:nowrap;">${esc(c.customerId)}</td>
            <td>${esc(disp)}</td>
            <td>${esc(c.primaryEmail || '—')}</td>
            <td>${esc(c.primaryPhone || '—')}</td>
            <td>${tags.map(t => `<span class="cm-badge cm-b-tag">${esc(t)}</span>`).join('') || '—'}</td>
            <td>${consentBadge(c.marketingConsentStatus)}</td>
            <td>${st.enqCount}</td>
            <td>${st.ordCount}</td>
            <td style="white-space:nowrap;">${esc((st.lastAt || c.updatedAt || '').slice(0, 10))}</td>
            <td>${statusBadge(c.status)}</td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-small btn-dark" data-act="profile" data-cid="${esc(c.customerId)}">Profile</button>
              ${c.status !== 'Merged' ? `<button type="button" class="btn btn-small" data-act="edit" data-cid="${esc(c.customerId)}">Edit</button>` : ''}
              ${c.status === 'Active' || c.status === 'Provisional' ? `<button type="button" class="btn btn-small" style="background:#8E2B26;" data-act="archive" data-cid="${esc(c.customerId)}">Archive</button>` : ''}
            </td>
          </tr>
        `).join('');
        }

        document.getElementById('cm-pager').innerHTML = `
        <span>Showing ${slice.length} of ${rows.length} customer(s)</span>
        <div style="display:flex;gap:6px;">
          <button type="button" class="btn btn-small btn-dark" id="pg-prev" ${curPage <= 1 ? 'disabled' : ''}>Prev</button>
          <span>Page ${curPage} / ${totalPages}</span>
          <button type="button" class="btn btn-small btn-dark" id="pg-next" ${curPage >= totalPages ? 'disabled' : ''}>Next</button>
        </div>
      `;
        const prevBtn = document.getElementById('pg-prev');
        const nextBtn = document.getElementById('pg-next');
        if (prevBtn) prevBtn.onclick = () => {
          if (curPage > 1) {
            curPage--;
            renderDirectory();
          }
        };
        if (nextBtn) nextBtn.onclick = () => {
          if (curPage < totalPages) {
            curPage++;
            renderDirectory();
          }
        };
      }

      function renderDuplicateReview() {
        const custState = custSvc.getState();
        const ordState = ordSvc ? ordSvc.getState() : {
          enquiries: [],
          orders: []
        };
        const listEl = document.getElementById('cm-dup-list');
        const compEl = document.getElementById('cm-dup-compare');
        const pending = custState.duplicateReviewQueue.filter(q => q.resolutionStatus === 'Pending');

        if (!pending.length) {
          listEl.innerHTML = `<div style="background:#FFF;border:1px solid #DDD5C6;border-radius:6px;padding:18px;color:#8C8A85;">No pending duplicate review items.</div>`;
          compEl.style.display = 'none';
        } else {
          listEl.innerHTML = pending.map(q => `
          <div style="background:#FFF;border:1px solid #DDD5C6;border-radius:6px;padding:14px;margin-bottom:10px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div>
              <strong>${esc(q.reviewId)}</strong> · Source: <code>${esc(q.incomingSource)}</code><br>
              <span style="font-size:12.5px;color:#5a524c;">Reasons: ${esc(q.matchReasons.join(', '))} · Conflicting: ${esc(q.conflictingIdentifiers.join(', '))}</span>
            </div>
            <button type="button" class="btn btn-small" data-review-id="${esc(q.reviewId)}">Review &amp; Compare</button>
          </div>
        `).join('');
        }

        document.getElementById('cm-merge-hist-tbody').innerHTML = custState.mergeHistory.length ?
          custState.mergeHistory.map(m => `<tr><td>${esc(m.mergeId)}</td><td>${esc(m.sourceCustomerId)}</td><td>${esc(m.targetCustomerId)}</td><td>${esc(m.reason)}</td><td>${esc(m.consentPreserved)}</td><td>${esc((m.mergedAt || '').slice(0, 10))}</td></tr>`).join('') :
          `<tr><td colspan="6" style="color:#8C8A85;text-align:center;">No merge history yet.</td></tr>`;

        listEl.querySelectorAll('button[data-review-id]').forEach(btn => {
          btn.onclick = () => {
            const rid = btn.getAttribute('data-review-id');
            const item = custState.duplicateReviewQueue.find(x => x.reviewId === rid);
            if (!item) return;
            const prov = custState.customers.find(c => c.customerId === item.provisionalCustomerId);
            const cand = custState.customers.find(c => c.customerId === item.candidateCustomerIds[0]);
            if (!prov || !cand) return;
            const cntFor = (cid) => ({
              enq: (ordState.enquiries || []).filter(e => custSvc.resolveEffectiveCustomerId(e.customerRefId, custState) === cid).length,
              ord: (ordState.orders || []).filter(o => custSvc.resolveEffectiveCustomerId(o.customerRefId, custState) === cid).length
            });
            const pC = cntFor(prov.customerId),
              cC = cntFor(cand.customerId);
            compEl.style.display = 'block';
            compEl.innerHTML = `
            <h4 style="margin-top:0;">Side-by-Side Comparison (${esc(rid)})</h4>
            <div class="cm-compare-grid">
              <div class="cm-compare-card">
                <strong>Candidate (Surviving Default): ${esc(cand.customerId)}</strong> ${statusBadge(cand.status)}<br>
                Name: ${esc(custSvc.getDisplayFallback(cand))}<br>
                Email: ${esc(cand.primaryEmail || '—')}<br>
                Phone: ${esc(cand.primaryPhone || '—')}<br>
                Consent: ${consentBadge(cand.marketingConsentStatus)}<br>
                Enquiries: ${cC.enq} · Orders: ${cC.ord}
              </div>
              <div class="cm-compare-card">
                <strong>Incoming / Provisional: ${esc(prov.customerId)}</strong> ${statusBadge(prov.status)}<br>
                Name: ${esc(custSvc.getDisplayFallback(prov))}<br>
                Email: ${esc(prov.primaryEmail || '—')}<br>
                Phone: ${esc(prov.primaryPhone || '—')}<br>
                Consent: ${consentBadge(prov.marketingConsentStatus)}<br>
                Enquiries: ${pC.enq} · Orders: ${pC.ord}
              </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <button type="button" class="btn" id="dup-merge-btn">Merge Provisional into ${esc(cand.customerId)}</button>
              <button type="button" class="btn btn-dark" id="dup-keep-btn">Keep Separate</button>
            </div>
          `;
            document.getElementById('dup-merge-btn').onclick = async () => {
              if (adminUi) {
                const ok = await adminUi.confirm({
                  title: 'Confirm Customer Merge?',
                  message: `Merge ${prov.customerId} into ${cand.customerId}? Historical snapshots remain immutable and alias redirection will preserve all references.`,
                  confirmLabel: 'Confirm Merge',
                  cancelLabel: 'Cancel',
                  danger: true
                });
                if (!ok) return;
              }
              try {
                await custSvc.mergeCustomers({
                  sourceCustomerId: prov.customerId,
                  targetCustomerId: cand.customerId,
                  reason: `Resolved ${rid}`
                });
                if (adminUi) await adminUi.showSuccess({
                  title: 'Merge complete',
                  message: `${prov.customerId} merged into ${cand.customerId}.`
                });
                renderDuplicateReview();
                renderDirectory();
              } catch (err) {
                if (adminUi) await adminUi.showError({
                  title: 'Merge failed',
                  message: err.message
                });
              }
            };
            document.getElementById('dup-keep-btn').onclick = async () => {
              try {
                await custSvc.resolveDuplicateKeepSeparate(rid);
                renderDuplicateReview();
                renderDirectory();
              } catch (err) {
                if (adminUi) await adminUi.showError({
                  title: 'Keep Separate Failed',
                  message: err.message
                });
              }
            };
          };
        });
      }

      function renderSubscribers() {
        const custState = custSvc.getState();
        const filter = document.getElementById('f-sub-consent').value;
        const tbody = document.getElementById('cm-subs-tbody');
        let subs = custState.newsletterSubscriptions.filter(s => !filter || s.consentStatus === filter);
        if (!subs.length) {
          tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;padding:20px;color:#8C8A85;">No newsletter subscriptions match the filter.</td></tr>`;
          return;
        }
        tbody.innerHTML = subs.map(s => `
        <tr>
          <td>${esc(s.emailNormalized)}</td>
          <td>${esc(s.customerId)}</td>
          <td>${esc(s.subscriptionStatus)}</td>
          <td>${consentBadge(s.consentStatus)}</td>
          <td>${esc(s.consentSource || '—')}</td>
          <td>${esc((s.consentAt || s.migrationDate || s.updatedAt || '').slice(0, 10))}</td>
          <td>
            ${s.consentStatus !== 'Withdrawn' ? `<button type="button" class="btn btn-small" style="background:#8E2B26;" data-unsub-cid="${esc(s.customerId)}">Withdraw Consent</button>` : '—'}
          </td>
        </tr>
      `).join('');
        tbody.querySelectorAll('button[data-unsub-cid]').forEach(btn => {
          btn.onclick = async () => {
            const cid = btn.getAttribute('data-unsub-cid');
            try {
              await custSvc.withdrawNewsletterConsent({
                customerId: cid,
                reason: 'Back Office subscriber withdrawal'
              });
              if (adminUi) await adminUi.showSuccess({
                title: 'Consent Withdrawn',
                message: `Marketing consent withdrawn for ${cid}.`
              });
              renderSubscribers();
              renderDirectory();
            } catch (err) {
              if (adminUi) await adminUi.showError({
                title: 'Error',
                message: err.message
              });
            }
          };
        });
      }

      function openCustomerForm(cid = null, triggerEl = null) {
        lastTriggerEl = triggerEl || document.activeElement;
        formDirty = false;
        const modal = document.getElementById('cm-form-modal');
        document.getElementById('cm-customer-form').reset();
        document.getElementById('cf-id').value = '';
        document.getElementById('cf-rev').value = '';
        if (cid) {
          const c = custSvc.getState().customers.find(x => x.customerId === cid);
          if (!c) return;
          document.getElementById('cm-form-title').textContent = `Edit Customer (${c.customerId})`;
          document.getElementById('cf-id').value = c.customerId;
          document.getElementById('cf-rev').value = String(c.revision || 1);
          document.getElementById('cf-displayName').value = c.displayName || '';
          document.getElementById('cf-type').value = c.customerType || 'Individual';
          document.getElementById('cf-firstName').value = c.firstName || '';
          document.getElementById('cf-lastName').value = c.lastName || '';
          document.getElementById('cf-email').value = c.primaryEmail || '';
          document.getElementById('cf-phone').value = c.primaryPhone || '';
          document.getElementById('cf-country').value = c.country || '';
          document.getElementById('cf-city').value = c.city || '';
          document.getElementById('cf-channel').value = c.preferredContactChannel || '';
          document.getElementById('cf-tag-vip').checked = (c.manualTags || []).includes('VIP');
          document.getElementById('cf-tag-collector').checked = (c.manualTags || []).includes('Collector');
        } else {
          document.getElementById('cm-form-title').textContent = 'Add Customer';
        }
        modal.classList.add('open');
        document.getElementById('cf-displayName').focus();
      }

      async function closeCustomerForm() {
        if (formDirty && adminUi) {
          const ok = await adminUi.confirm({
            title: 'Discard Unsaved Changes?',
            message: 'You have unsaved customer edits.',
            confirmLabel: 'Discard',
            cancelLabel: 'Keep Editing',
            danger: true
          });
          if (!ok) return;
        }
        document.getElementById('cm-form-modal').classList.remove('open');
        if (lastTriggerEl && typeof lastTriggerEl.focus === 'function') lastTriggerEl.focus();
      }

      function openProfileModal(cid, triggerEl = null) {
        lastTriggerEl = triggerEl || document.activeElement;
        const custState = custSvc.getState();
        const ordState = ordSvc ? ordSvc.getState() : {
          enquiries: [],
          orders: [],
          orderItems: [],
          paymentRecords: []
        };
        const c = custState.customers.find(x => x.customerId === cid);
        if (!c) return;
        document.getElementById('cm-prof-title').textContent = custSvc.getDisplayFallback(c);
        document.getElementById('cm-prof-sub').textContent = `${c.customerId} · Origin: ${c.idOrigin} · Status: ${c.status}`;

        const enqs = (ordState.enquiries || []).filter(e => custSvc.resolveEffectiveCustomerId(e.customerRefId, custState) === cid);
        const ords = (ordState.orders || []).filter(o => custSvc.resolveEffectiveCustomerId(o.customerRefId, custState) === cid);
        const ordIds = new Set(ords.map(o => o.orderId));
        const items = (ordState.orderItems || []).filter(it => ordIds.has(it.orderId));
        const pays = (ordState.paymentRecords || []).filter(p => ordIds.has(p.orderId));
        const consents = custState.consentHistory.filter(ch => ch.customerId === cid);

        const renderProfTab = (tab) => {
          const body = document.getElementById('cm-prof-body');
          if (tab === 'basic') {
            body.innerHTML = `
            <div class="cm-form-grid" style="font-size:13px;">
              <div><strong>Customer ID:</strong> ${esc(c.customerId)}</div>
              <div><strong>Status:</strong> ${statusBadge(c.status)}</div>
              <div><strong>Display Name:</strong> ${esc(c.displayName || '—')}</div>
              <div><strong>Type:</strong> ${esc(c.customerType)}</div>
              <div><strong>Email:</strong> ${esc(c.primaryEmail || '—')}</div>
              <div><strong>Phone:</strong> ${esc(c.primaryPhone || '—')}</div>
              <div><strong>Country / City:</strong> ${esc([c.city, c.country].filter(Boolean).join(', ') || '—')}</div>
              <div><strong>Marketing Consent:</strong> ${consentBadge(c.marketingConsentStatus)}</div>
            </div>
          `;
          } else if (tab === 'enq') {
            body.innerHTML = enqs.length ?
              `<div class="table-scroll-wrap"><table><thead><tr><th>Enquiry ID</th><th>Artwork</th><th>Status</th><th>Date</th></tr></thead><tbody>${enqs.map(e => `<tr><td>${esc(e.enquiryId)}</td><td>${esc(e.artworkTitleSnapshot || e.artworkId || 'Not Recorded')}</td><td>${esc(e.enquiryStatus)}</td><td>${esc((e.createdAt || '').slice(0, 10))}</td></tr>`).join('')}</tbody></table></div>` :
              `<p style="color:#8C8A85;">No enquiries recorded for this customer.</p>`;
          } else if (tab === 'ord') {
            body.innerHTML = ords.length ?
              `<div class="table-scroll-wrap"><table><thead><tr><th>Order Ref</th><th>Artwork / Artist (Snapshot)</th><th>Order Status</th><th>Sale Confirmed</th><th>Payment</th><th>Total (USD)</th><th>Date</th></tr></thead><tbody>${ords.map(o => {
                const oItems = items.filter(it => it.orderId === o.orderId);
                const snapDesc = oItems.length ? oItems.map(it => `${esc(it.artworkTitle || 'Not Recorded')} (${esc(it.artistName || 'Not Recorded')}, ${esc(it.artworkId)})`).join('<br>') : 'Not Recorded';
                return `<tr><td>${esc(o.orderId)}</td><td>${snapDesc}</td><td>${esc(o.orderStatus)}</td><td>${o.saleConfirmed ? 'Yes' : 'No (Purchase Request)'}</td><td>${esc(o.paymentStatus)}</td><td>${fmtUsd(o.totalCents)}</td><td>${esc((o.createdAt || '').slice(0, 10))}</td></tr>`;
              }).join('')}</tbody></table></div>` :
              `<p style="color:#8C8A85;">No orders or purchase requests recorded.</p>`;
          } else if (tab === 'pay') {
            body.innerHTML = pays.length ?
              `<div class="table-scroll-wrap"><table><thead><tr><th>Payment ID</th><th>Order Ref</th><th>Type</th><th>Method</th><th>Amount (USD)</th><th>Date</th></tr></thead><tbody>${pays.map(p => `<tr><td>${esc(p.paymentId)}</td><td>${esc(p.orderId)}</td><td>${esc(p.recordType)}</td><td>${esc(p.paymentMethod || 'Manual')}</td><td>${fmtUsd(p.amountCents)}</td><td>${esc((p.recordedAt || '').slice(0, 10))}</td></tr>`).join('')}</tbody></table></div>` :
              `<p style="color:#8C8A85;">No manual payment or refund records yet.</p>`;
          } else if (tab === 'sub') {
            body.innerHTML = `
            <p style="font-size:13px;">Current Consent State: ${consentBadge(c.marketingConsentStatus)}</p>
            <div class="table-scroll-wrap"><table><thead><tr><th>Event ID</th><th>From</th><th>To</th><th>Source</th><th>Version</th><th>Recorded</th></tr></thead><tbody>${
              consents.length ? consents.map(ch => `<tr><td>${esc(ch.consentEventId)}</td><td>${esc(ch.fromStatus)}</td><td>${esc(ch.toStatus)}</td><td>${esc(ch.source)}</td><td>${esc(ch.consentVersion || '—')}</td><td>${esc((ch.recordedAt || ch.createdAt || '').slice(0, 10))}</td></tr>`).join('')
                : `<tr><td colspan="6" style="color:#8C8A85;text-align:center;">No consent events recorded.</td></tr>`
            }</tbody></table></div>
          `;
          } else if (tab === 'notes') {
            body.innerHTML = `
            <div style="display:flex;gap:8px;margin-bottom:12px;">
              <input type="text" id="prof-note-input" placeholder="Add internal note..." style="flex:1;">
              <button type="button" class="btn btn-small" id="prof-note-add">Add Note</button>
            </div>
            <h5 style="margin:8px 0;">Internal Notes</h5>
            <ul style="font-size:13px;padding-left:18px;">${(c.internalNotes || []).map(n => `<li><strong>${esc((n.createdAt || '').slice(0, 10))}</strong> (${esc(n.actor)}): ${esc(n.text)}</li>`).join('') || '<li style="color:#8C8A85;">None</li>'}</ul>
            <h5 style="margin:8px 0;">Activity History</h5>
            <ul style="font-size:13px;padding-left:18px;">${(c.activityLog || []).map(a => `<li><strong>${esc((a.timestamp || '').slice(0, 10))}</strong> [${esc(a.action)}]: ${esc(a.detail)}</li>`).join('')}</ul>
          `;
            document.getElementById('prof-note-add').onclick = async () => {
              const val = document.getElementById('prof-note-input').value;
              try {
                await custSvc.addCustomerNote(cid, val);
                openProfileModal(cid, lastTriggerEl);
                document.querySelector('#cm-prof-tabs [data-ptab="notes"]').click();
              } catch (err) {
                if (adminUi) await adminUi.showError({
                  title: 'Note Error',
                  message: err.message
                });
              }
            };
          }
        };

        document.querySelectorAll('#cm-prof-tabs .cm-tab-btn').forEach(btn => {
          btn.onclick = () => {
            document.querySelectorAll('#cm-prof-tabs .cm-tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            renderProfTab(btn.getAttribute('data-ptab'));
          };
        });
        document.querySelectorAll('#cm-prof-tabs .cm-tab-btn').forEach((b, i) => b.classList.toggle('active', i === 0));
        renderProfTab('basic');
        document.getElementById('cm-profile-modal').classList.add('open');
        document.getElementById('cm-prof-close').focus();
      }

      // Event bindings
      document.querySelectorAll('.cm-tabs > .cm-tab-btn[data-tab]').forEach(btn => {
        btn.onclick = () => {
          const t = btn.getAttribute('data-tab');
          document.querySelectorAll('.cm-tabs > .cm-tab-btn[data-tab]').forEach(b => b.classList.remove('active'));
          document.querySelectorAll('.cm-panel').forEach(p => p.classList.remove('active'));
          btn.classList.add('active');
          document.getElementById('panel-' + t).classList.add('active');
          if (t === 'dir') renderDirectory();
          if (t === 'dup') renderDuplicateReview();
          if (t === 'subs') renderSubscribers();
        };
      });

      ['f-search', 'f-class', 'f-status', 'f-consent', 'f-sort'].forEach(id => {
        document.getElementById(id).addEventListener('input', () => {
          curPage = 1;
          renderDirectory();
        });
      });
      document.getElementById('f-clear-btn').onclick = () => {
        document.getElementById('f-search').value = '';
        document.getElementById('f-class').value = '';
        document.getElementById('f-status').value = '';
        document.getElementById('f-consent').value = '';
        curPage = 1;
        renderDirectory();
      };
      document.getElementById('f-sub-consent').addEventListener('change', renderSubscribers);
      document.getElementById('cm-add-btn').onclick = (e) => openCustomerForm(null, e.currentTarget);
      document.getElementById('cm-form-close').onclick = closeCustomerForm;
      document.getElementById('cm-form-cancel').onclick = closeCustomerForm;
      document.getElementById('cm-prof-close').onclick = () => {
        document.getElementById('cm-profile-modal').classList.remove('open');
        if (lastTriggerEl && typeof lastTriggerEl.focus === 'function') lastTriggerEl.focus();
      };
      document.getElementById('cm-customer-form').addEventListener('input', () => {
        formDirty = true;
      });
      document.getElementById('cm-customer-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const subBtn = document.getElementById('cm-form-submit');
        if (subBtn.disabled) return;
        subBtn.disabled = true;
        const prevLabel = subBtn.textContent;
        subBtn.textContent = 'Saving...';
        try {
          const cid = document.getElementById('cf-id').value || null;
          const rev = document.getElementById('cf-rev').value ? Number(document.getElementById('cf-rev').value) : null;
          const tags = [];
          if (document.getElementById('cf-tag-vip').checked) tags.push('VIP');
          if (document.getElementById('cf-tag-collector').checked) tags.push('Collector');
          const saved = await custSvc.createOrUpdateCustomer({
            customerId: cid,
            displayName: document.getElementById('cf-displayName').value,
            customerType: document.getElementById('cf-type').value,
            firstName: document.getElementById('cf-firstName').value,
            lastName: document.getElementById('cf-lastName').value,
            primaryEmail: document.getElementById('cf-email').value,
            primaryPhone: document.getElementById('cf-phone').value,
            country: document.getElementById('cf-country').value,
            city: document.getElementById('cf-city').value,
            preferredContactChannel: document.getElementById('cf-channel').value,
            manualTags: tags
          }, rev);
          formDirty = false;
          document.getElementById('cm-form-modal').classList.remove('open');
          renderDirectory();
          if (adminUi) await adminUi.showSuccess({
            title: 'Customer Saved',
            message: `Saved ${saved.customerId} cleanly.`
          });
        } catch (err) {
          if (adminUi) await adminUi.showError({
            title: 'Save Failed',
            message: err.message
          });
        } finally {
          subBtn.disabled = false;
          subBtn.textContent = prevLabel;
        }
      });

      document.getElementById('cm-dir-tbody').addEventListener('click', async (e) => {
        const btn = e.target.closest('button[data-act]');
        if (!btn) return;
        const act = btn.getAttribute('data-act');
        const cid = btn.getAttribute('data-cid');
        if (act === 'profile') openProfileModal(cid, btn);
        if (act === 'edit') openCustomerForm(cid, btn);
        if (act === 'archive') {
          if (adminUi) {
            const ok = await adminUi.confirm({
              title: 'Archive Customer?',
              message: `Archive ${cid}? Historical orders and enquiries will be preserved.`,
              confirmLabel: 'Archive',
              cancelLabel: 'Cancel',
              danger: true
            });
            if (!ok) return;
          }
          try {
            await custSvc.archiveCustomer(cid);
            renderDirectory();
            if (adminUi) await adminUi.showSuccess({
              title: 'Customer Archived',
              message: `${cid} archived.`
            });
          } catch (err) {
            if (adminUi) await adminUi.showError({
              title: 'Archive Failed',
              message: err.message
            });
          }
        }
      });

      document.getElementById('cm-mig-dry-btn').onclick = () => {
        const res = custSvc.migrateLegacyCustomers({
          dryRun: true
        });
        document.getElementById('cm-mig-result').innerHTML = `<pre style="background:#FAF8F3;padding:10px;border:1px solid #E2DDD2;overflow:auto;">${esc(JSON.stringify(res, null, 2))}</pre>`;
      };
      document.getElementById('cm-mig-run-btn').onclick = async () => {
        if (adminUi) {
          const ok = await adminUi.confirm({
            title: 'Run Legacy Customer Migration?',
            message: 'Migrates existing customerRefs and legacy subscribers into THE_SPACE_CUSTOMERS_V1 without destroying legacy data.',
            confirmLabel: 'Run Migration',
            cancelLabel: 'Cancel'
          });
          if (!ok) return;
        }
        try {
          const res = await custSvc.migrateLegacyCustomers({
            dryRun: false
          });
          document.getElementById('cm-mig-result').innerHTML = `<pre style="background:#FAF8F3;padding:10px;border:1px solid #E2DDD2;overflow:auto;">${esc(JSON.stringify(res, null, 2))}</pre>`;
          renderDirectory();
          if (adminUi) await adminUi.showSuccess({
            title: 'Migration Complete',
            message: `Created: ${res.created}, Linked: ${res.linked}, Collisions: ${res.idCollisions}`
          });
        } catch (err) {
          if (adminUi) await adminUi.showError({
            title: 'Migration Failed',
            message: err.message
          });
        }
      };

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          if (document.getElementById('cm-profile-modal').classList.contains('open')) {
            document.getElementById('cm-prof-close').click();
          } else if (document.getElementById('cm-form-modal').classList.contains('open')) {
            closeCustomerForm();
          }
        }
      });

      renderDirectory();
    })();
  </script>
<?= $this->endSection() ?>
