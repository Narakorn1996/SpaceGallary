<?= $this->extend('backend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Management — The Space Back Office</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:wght@400;500;600&family=IBM+Plex+Sans+Thai:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/admin/css/admin-style.css') ?>">
<style>
  .content { min-width: 0; max-width: 100%; box-sizing: border-box; }
  .cm-header { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; border-bottom:2px solid var(--border-color); padding-bottom:12px; margin-bottom:16px; }
  .cm-tabs { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px; }
  .cm-tab-btn { padding:8px 14px; border:1px solid #D5CEC0; background:#FAF8F3; border-radius:4px; cursor:pointer; font-size:13px; font-weight:500; color:#4A2E22; }
  .cm-tab-btn.active { background:#1E1E1E; color:#FFF; border-color:#1E1E1E; }
  .cm-panel { display:none; min-width:0; max-width:100%; }
  .cm-panel.active { display:block; }
  .cm-filters { display:grid; grid-template-columns: minmax(160px, 2fr) repeat(4, minmax(100px, 1fr)) auto; gap:8px; margin-bottom:14px; align-items:center; }
  .cm-filters > * { min-width:0; max-width:100%; }
  @media (max-width: 1240px) { .cm-filters { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 560px) { .cm-filters { grid-template-columns: 1fr; } }
  .table-scroll-wrap { overflow-x:auto; max-width:100%; background:#FFF; border:1px solid #DDD5C6; border-radius:6px; }
  .cm-badge { display:inline-block; padding:2px 8px; border-radius:999px; font-size:11px; font-weight:600; margin:1px 2px; }
  .cm-b-active { background:#E8F5E9; color:#2E7D32; }
  .cm-b-prov { background:#FFF8E1; color:#9C4A24; }
  .cm-b-arch { background:#ECEFF1; color:#546E7A; }
  .cm-b-merged { background:#F3E5F5; color:#6A1B9A; }
  .cm-b-granted { background:#E8F5E9; color:#2E7D32; }
  .cm-b-withdrawn { background:#FFEBEE; color:#C62828; }
  .cm-b-legacy { background:#FFF3E0; color:#E65100; }
  .cm-b-none { background:#F5F5F5; color:#616161; }
  .cm-b-tag { background:#EDE6D8; color:#4A2E22; }
  .cm-modal-backdrop { display:none; position:fixed; inset:0; background:rgba(20,20,20,0.55); z-index:9990; align-items:center; justify-content:center; padding:16px; }
  .cm-modal-backdrop.open { display:flex; }
  .cm-modal-card { background:#FFF; border:1px solid #DDD5C6; border-radius:6px; width:100%; max-width:860px; max-height:90vh; overflow-y:auto; padding:20px; box-sizing:border-box; }
  .cm-form-grid { display:grid; grid-template-columns: 1fr 1fr; gap:12px; }
  @media (max-width: 600px) { .cm-form-grid { grid-template-columns: 1fr; } }
  .cm-form-grid > div { min-width:0; }
  .cm-compare-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin:12px 0; }
  @media (max-width: 720px) { .cm-compare-grid { grid-template-columns:1fr; } }
  .cm-compare-card { background:#FAF8F3; border:1px solid #DDD5C6; border-radius:6px; padding:12px; min-width:0; overflow-wrap:anywhere; }
  .cm-recovery-banner { background:#FFF8E1; border:1px solid #FFE082; color:#7C3D12; padding:12px 14px; border-radius:6px; margin-bottom:14px; font-size:13px; }
  .cm-ok-banner { background:#E8F5E9; border:1px solid #A5D6A7; color:#2E7D32; padding:10px 14px; border-radius:6px; margin-bottom:14px; font-size:13px; }
  .cm-err-banner { background:#FDF2F2; border:1px solid #F5C2C2; color:#8E2B26; padding:10px 14px; border-radius:6px; margin-bottom:14px; font-size:13px; }
  .cm-pager { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-top:12px; font-size:13px; }
  .cm-kv { display:grid; grid-template-columns:150px 1fr; gap:6px 12px; font-size:13px; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<main class="main-content" data-mode="ci4">
  <div class="content">
    <?php if (empty($grantReady)): ?>
      <div class="cm-recovery-banner" role="status">
        <strong>RUNTIME GRANT PENDING (Phase 05C):</strong> The 7 Customer Master tables have been migrated in MariaDB, but runtime DB account grants are not yet applied. Run <code>docs/work-logs/owner-phase05c-customer-grants.sql</code> as DBA/root to enable live reads and writes.
      </div>
    <?php endif; ?>
    <div id="cm-banner" style="display:none;" role="status"></div>

    <div class="cm-header">
      <div style="min-width:0;">
        <h3 style="margin:0;border:none;padding:0;">Customer Management (MariaDB Master)</h3>
        <div style="font-size:12px;color:#8C8A85;margin-top:4px;">Authoritative Customer Master · Immutable <code>CUS-...</code> IDs · PDPA Consent Separation · RBAC + CSRF Protected</div>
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
          <thead><tr><th>Merge ID</th><th>Source</th><th>Target</th><th>Reason</th><th>Consent</th><th>Date</th></tr></thead>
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
        <p style="font-size:13px;color:#5a524c;">Phase 05C Customer Master tables are backed by MariaDB InnoDB transactions with immutable <code>consent_events</code>, <code>customer_merge_history</code>, and <code>audit_logs</code>. Use Data Portability for JSON snapshot validation &amp; import.</p>
        <a href="<?= site_url('backend/data-portability') ?>" class="btn btn-dark" style="text-decoration:none;">Open Data Portability →</a>
      </div>
    </div>
  </div>
</main>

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
        <div><label>Customer Type</label><select id="cf-type"><option value="Individual">Individual</option><option value="Organization">Organization</option><option value="Unknown">Unknown</option></select></div>
        <div><label>First Name</label><input type="text" id="cf-firstName"></div>
        <div><label>Last Name</label><input type="text" id="cf-lastName"></div>
        <div><label>Email</label><input type="email" id="cf-email"></div>
        <div><label>Telephone</label><input type="text" id="cf-phone" placeholder="e.g. +66 81 234 5678"></div>
        <div><label>Country</label><input type="text" id="cf-country"></div>
        <div><label>City</label><input type="text" id="cf-city"></div>
        <div><label>Preferred Channel</label><select id="cf-channel"><option value="">None</option><option value="Email">Email</option><option value="Phone">Phone</option><option value="LINE">LINE</option><option value="WhatsApp">WhatsApp</option></select></div>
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

<script>
(function initManageCustomersUI() {
  var csrfName = <?= json_encode(csrf_token()) ?>;
  var csrfHash = <?= json_encode(csrf_hash()) ?>;
  var grantReady = <?= ! empty($grantReady) ? 'true' : 'false' ?>;
  var urls = {
    list: <?= json_encode(site_url('backend/customers/list')) ?>,
    save: <?= json_encode(site_url('backend/customers/save')) ?>,
    profile: <?= json_encode(site_url('backend/customers/')) ?>,
    duplicates: <?= json_encode(site_url('backend/customers/duplicates')) ?>,
    merge: <?= json_encode(site_url('backend/customers/merge')) ?>,
    subscribers: <?= json_encode(site_url('backend/customers/subscribers')) ?>,
    consent: <?= json_encode(site_url('backend/customers/consent')) ?>
  };

  var curPage = 1;
  var PAGE_SIZE = 10;
  var activeProfile = null;
  var activeProfTab = 'basic';
  var cachedCustomers = [];

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (m) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
    });
  }

  function showBanner(type, text) {
    var b = document.getElementById('cm-banner');
    if (!b) return;
    b.style.display = 'block';
    b.className = type === 'error' ? 'cm-err-banner' : 'cm-ok-banner';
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

  function statusBadge(st) {
    var cls = st === 'Active' ? 'cm-b-active' : (st === 'Provisional' ? 'cm-b-prov' : (st === 'Archived' ? 'cm-b-arch' : 'cm-b-merged'));
    return '<span class="cm-badge ' + cls + '">' + esc(st) + '</span>';
  }

  function consentBadge(cs) {
    var cls = cs === 'Granted' ? 'cm-b-granted' : (cs === 'Withdrawn' ? 'cm-b-withdrawn' : (cs === 'Legacy / Unverified' ? 'cm-b-legacy' : 'cm-b-none'));
    return '<span class="cm-badge ' + cls + '">' + esc(cs || 'Not Given') + '</span>';
  }

  async function loadDirectory() {
    var tbody = document.getElementById('cm-dir-tbody');
    try {
      var res = await apiPost(urls.list, {
        search: document.getElementById('f-search').value,
        classification: document.getElementById('f-class').value,
        status: document.getElementById('f-status').value,
        consent: document.getElementById('f-consent').value,
        sort: document.getElementById('f-sort').value
      });
      cachedCustomers = res.customers || [];
      var totalPages = Math.max(1, Math.ceil(cachedCustomers.length / PAGE_SIZE));
      if (curPage > totalPages) curPage = totalPages;
      var slice = cachedCustomers.slice((curPage - 1) * PAGE_SIZE, curPage * PAGE_SIZE);
      if (!slice.length) {
        tbody.innerHTML = '<tr><td colspan="11" style="text-align:center;color:#6b625b;padding:24px;">' + (grantReady ? 'No customer records found.' : 'Customer Master tables are ready — waiting for runtime DB grants.') + '</td></tr>';
      } else {
        tbody.innerHTML = slice.map(function (c) {
          var tags = (c.manual_tags || []).map(function (t) { return '<span class="cm-badge cm-b-tag">' + esc(t) + '</span>'; }).join('');
          return '<tr>' +
            '<td><code>' + esc(c.customer_code) + '</code></td>' +
            '<td><strong>' + esc(c.display_name || '(Unknown)') + '</strong></td>' +
            '<td>' + esc(c.email || '—') + '</td>' +
            '<td>' + esc(c.phone || '—') + '</td>' +
            '<td>' + (tags || '—') + '</td>' +
            '<td>' + consentBadge(c.marketing_consent_status) + '</td>' +
            '<td>0</td><td>0</td>' +
            '<td>' + esc((c.last_activity_at || c.created_at || '').slice(0, 10)) + '</td>' +
            '<td>' + statusBadge(c.status) + '</td>' +
            '<td><button type="button" class="btn btn-small btn-dark js-cm-view" data-id="' + c.id + '">View</button> ' +
            '<button type="button" class="btn btn-small js-cm-edit" data-id="' + c.id + '">Edit</button></td>' +
          '</tr>';
        }).join('');
        tbody.querySelectorAll('.js-cm-view').forEach(function (btn) {
          btn.addEventListener('click', function () { openProfile(Number(btn.dataset.id)); });
        });
        tbody.querySelectorAll('.js-cm-edit').forEach(function (btn) {
          btn.addEventListener('click', function () {
            var c = cachedCustomers.find(function (x) { return Number(x.id) === Number(btn.dataset.id); });
            if (c) openFormModal(c);
          });
        });
      }
      document.getElementById('cm-pager').innerHTML = '<span>' + cachedCustomers.length + ' customer(s)</span>' +
        (totalPages > 1 ? '<div><button type="button" class="btn btn-small btn-dark" id="cm-prev" ' + (curPage <= 1 ? 'disabled' : '') + '>← Prev</button> Page ' + curPage + '/' + totalPages + ' <button type="button" class="btn btn-small btn-dark" id="cm-next" ' + (curPage >= totalPages ? 'disabled' : '') + '>Next →</button></div>' : '');
      document.getElementById('cm-prev')?.addEventListener('click', function () { curPage--; loadDirectory(); });
      document.getElementById('cm-next')?.addEventListener('click', function () { curPage++; loadDirectory(); });
    } catch (err) {
      tbody.innerHTML = '<tr><td colspan="11" style="color:#C62828;padding:16px;">' + esc(err.message) + '</td></tr>';
    }
  }

  async function loadDuplicates() {
    var listEl = document.getElementById('cm-dup-list');
    var histEl = document.getElementById('cm-merge-hist-tbody');
    try {
      var res = await apiPost(urls.duplicates, {});
      var pairs = res.pairs || [];
      var hist = res.history || [];
      document.getElementById('cm-dup-count').textContent = String(pairs.length);
      if (!pairs.length) {
        listEl.innerHTML = '<p style="color:#6b625b;font-size:13px;">No duplicate customer candidates detected.</p>';
      } else {
        listEl.innerHTML = pairs.map(function (p, idx) {
          return '<div class="cm-compare-card" style="margin-bottom:10px;">' +
            '<strong>' + esc(p.source.customer_code) + ' (' + esc(p.source.display_name || p.source.email || '') + ')</strong>' +
            ' ↔ <strong>' + esc(p.target.customer_code) + ' (' + esc(p.target.display_name || p.target.email || '') + ')</strong>' +
            ' <span class="cm-badge cm-b-prov">' + esc(p.reasons.join(', ')) + '</span> ' +
            '<button type="button" class="btn btn-small js-dup-merge" data-src="' + p.source.id + '" data-tgt="' + p.target.id + '">Merge into Target</button>' +
          '</div>';
        }).join('');
        listEl.querySelectorAll('.js-dup-merge').forEach(function (btn) {
          btn.addEventListener('click', async function () {
            if (!window.confirm('Merge source customer into target customer inside a single transaction?')) return;
            try {
              var m = await apiPost(urls.merge, {
                source_customer_id: btn.dataset.src,
                target_customer_id: btn.dataset.tgt,
                reason: 'Duplicate review merge',
                consent_resolution: 'prefer_withdrawn'
              });
              showBanner('ok', 'Merged successfully (Merge ID ' + m.merge.merge_code + ').');
              loadDuplicates();
              loadDirectory();
            } catch (err) { showBanner('error', err.message); }
          });
        });
      }
      histEl.innerHTML = hist.length
        ? hist.map(function (h) { return '<tr><td><code>' + esc(h.merge_code) + '</code></td><td>' + esc(h.source_code) + '</td><td>' + esc(h.target_code) + '</td><td>' + esc(h.reason) + '</td><td>' + esc(h.consent_resolution) + '</td><td>' + esc((h.merged_at || '').slice(0, 19)) + '</td></tr>'; }).join('')
        : '<tr><td colspan="6" style="text-align:center;color:#6b625b;">No merge history yet.</td></tr>';
    } catch (err) {
      listEl.innerHTML = '<div class="cm-err-banner">' + esc(err.message) + '</div>';
    }
  }

  async function loadSubscribers() {
    var tbody = document.getElementById('cm-subs-tbody');
    try {
      var res = await apiPost(urls.subscribers, { consent: document.getElementById('f-sub-consent').value });
      var rows = res.subscribers || [];
      tbody.innerHTML = rows.length
        ? rows.map(function (s) {
            return '<tr><td>' + esc(s.email) + '</td><td><code>' + esc(s.customer_code || '—') + '</code></td><td>' + esc(s.subscription_status) + '</td><td>' + consentBadge(s.consent_status) + '</td><td>' + esc(s.consent_source || '—') + '</td><td>' + esc((s.updated_at || s.created_at || '').slice(0, 10)) + '</td>' +
              '<td><button type="button" class="btn btn-small btn-dark js-sub-withdraw" data-cid="' + (s.customer_id || 0) + '" data-email="' + esc(s.email) + '">Withdraw</button></td></tr>';
          }).join('')
        : '<tr><td colspan="7" style="text-align:center;color:#6b625b;padding:20px;">No newsletter subscribers found.</td></tr>';
      tbody.querySelectorAll('.js-sub-withdraw').forEach(function (btn) {
        btn.addEventListener('click', async function () {
          if (!window.confirm('Record PDPA consent withdrawal for ' + btn.dataset.email + '?')) return;
          try {
            await apiPost(urls.consent, { customer_id: btn.dataset.cid, email: btn.dataset.email, consent_status: 'Withdrawn', consent_source: 'admin_withdrawal' });
            showBanner('ok', 'Withdrawal logged to consent_events.');
            loadSubscribers();
          } catch (err) { showBanner('error', err.message); }
        });
      });
    } catch (err) {
      tbody.innerHTML = '<tr><td colspan="7" style="color:#C62828;padding:16px;">' + esc(err.message) + '</td></tr>';
    }
  }

  function openFormModal(c) {
    document.getElementById('cm-form-title').textContent = c ? 'Edit Customer ' + c.customer_code : 'Add Customer';
    document.getElementById('cf-id').value = c ? c.id : '';
    document.getElementById('cf-rev').value = c ? c.revision : '';
    document.getElementById('cf-displayName').value = c ? (c.display_name || '') : '';
    document.getElementById('cf-type').value = c ? (c.customer_type || 'Individual') : 'Individual';
    document.getElementById('cf-firstName').value = c ? (c.first_name || '') : '';
    document.getElementById('cf-lastName').value = c ? (c.last_name || '') : '';
    document.getElementById('cf-email').value = c ? (c.email || '') : '';
    document.getElementById('cf-phone').value = c ? (c.phone || '') : '';
    document.getElementById('cf-country').value = c ? (c.country || '') : '';
    document.getElementById('cf-city').value = c ? (c.city || '') : '';
    document.getElementById('cf-channel').value = c ? (c.preferred_channel || '') : '';
    var tags = (c && c.manual_tags) ? c.manual_tags : [];
    document.getElementById('cf-tag-vip').checked = tags.indexOf('VIP') !== -1;
    document.getElementById('cf-tag-collector').checked = tags.indexOf('Collector') !== -1;
    document.getElementById('cm-form-modal').classList.add('open');
  }

  async function openProfile(id) {
    try {
      var res = await apiPost(urls.profile + id + '/profile', {});
      activeProfile = res.profile;
      var c = activeProfile.customer;
      document.getElementById('cm-prof-title').textContent = c.display_name || c.customer_code;
      document.getElementById('cm-prof-sub').textContent = c.customer_code + ' · ' + c.status + ' · Rev ' + c.revision;
      activeProfTab = 'basic';
      renderProfileTab();
      document.getElementById('cm-profile-modal').classList.add('open');
    } catch (err) {
      showBanner('error', err.message);
    }
  }

  function renderProfileTab() {
    if (!activeProfile) return;
    document.querySelectorAll('#cm-prof-tabs .cm-tab-btn').forEach(function (b) {
      b.classList.toggle('active', b.dataset.ptab === activeProfTab);
    });
    var c = activeProfile.customer;
    var body = document.getElementById('cm-prof-body');
    if (activeProfTab === 'basic') {
      body.innerHTML = '<div class="cm-kv">' +
        '<div><strong>Customer ID</strong></div><div><code>' + esc(c.customer_code) + '</code></div>' +
        '<div><strong>Type</strong></div><div>' + esc(c.customer_type) + '</div>' +
        '<div><strong>Email</strong></div><div>' + esc(c.email || '—') + '</div>' +
        '<div><strong>Phone</strong></div><div>' + esc(c.phone || '—') + '</div>' +
        '<div><strong>Location</strong></div><div>' + esc([c.city, c.country].filter(Boolean).join(', ') || '—') + '</div>' +
        '<div><strong>Preferred Channel</strong></div><div>' + esc(c.preferred_channel || '—') + '</div>' +
        '<div><strong>Status</strong></div><div>' + statusBadge(c.status) + '</div>' +
      '</div>';
    } else if (activeProfTab === 'enq' || activeProfTab === 'ord' || activeProfTab === 'pay') {
      body.innerHTML = '<p style="color:#6b625b;font-size:13px;">Linked Enquiries, Orders &amp; Payments will populate automatically once Batch C #11 (<code>manage-orders.html</code>) is enabled.</p>';
    } else if (activeProfTab === 'sub') {
      var evs = activeProfile.consentEvents || [];
      body.innerHTML = '<div style="margin-bottom:12px;">Current Status: ' + consentBadge(c.marketing_consent_status) + '</div>' +
        (evs.length ? evs.map(function (ev) { return '<div style="padding:8px;border-bottom:1px solid #eee;font-size:12.5px;"><strong>' + esc(ev.consent_status) + '</strong> · ' + esc(ev.consent_source) + ' · ' + esc((ev.recorded_at || '').slice(0, 19)) + '</div>'; }).join('') : '<p style="color:#6b625b;font-size:13px;">No consent events recorded.</p>');
    } else if (activeProfTab === 'notes') {
      var notes = activeProfile.notes || [];
      body.innerHTML = '<div style="display:flex;gap:8px;margin-bottom:12px;"><input type="text" id="prof-note-input" placeholder="Add internal note..." style="flex:1;"><button type="button" class="btn btn-small" id="prof-note-add">Add Note</button></div>' +
        (notes.length ? notes.map(function (n) { return '<div style="padding:8px;background:#FAF8F3;border:1px solid #E2DDD2;border-radius:4px;margin-bottom:6px;font-size:13px;">' + esc(n.note_body) + '<div style="font-size:11px;color:#8C8A85;">' + esc((n.created_at || '').slice(0, 19)) + '</div></div>'; }).join('') : '<p style="color:#6b625b;font-size:13px;">No notes recorded yet.</p>');
      document.getElementById('prof-note-add')?.addEventListener('click', async function () {
        var inp = document.getElementById('prof-note-input');
        if (!inp || !inp.value.trim()) return;
        try {
          await apiPost(urls.profile + c.id + '/notes', { note_body: inp.value.trim() });
          openProfile(c.id);
        } catch (err) { showBanner('error', err.message); }
      });
    }
  }

  // Tabs
  document.querySelectorAll('.cm-tabs:not(#cm-prof-tabs) .cm-tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var t = btn.dataset.tab;
      document.querySelectorAll('.cm-tabs:not(#cm-prof-tabs) .cm-tab-btn').forEach(function (b) { b.classList.toggle('active', b === btn); });
      document.querySelectorAll('.cm-panel').forEach(function (p) { p.classList.toggle('active', p.id === 'panel-' + t); });
      if (t === 'dir') loadDirectory();
      if (t === 'dup') loadDuplicates();
      if (t === 'subs') loadSubscribers();
    });
  });

  document.querySelectorAll('#cm-prof-tabs .cm-tab-btn').forEach(function (btn) {
    btn.addEventListener('click', function () { activeProfTab = btn.dataset.ptab; renderProfileTab(); });
  });

  // Filters & modals
  ['f-search', 'f-class', 'f-status', 'f-consent', 'f-sort'].forEach(function (id) {
    document.getElementById(id)?.addEventListener(id === 'f-search' ? 'input' : 'change', function () { curPage = 1; loadDirectory(); });
  });
  document.getElementById('f-clear-btn')?.addEventListener('click', function () {
    ['f-search', 'f-class', 'f-status', 'f-consent'].forEach(function (id) { document.getElementById(id).value = ''; });
    document.getElementById('f-sort').value = 'updated_desc';
    curPage = 1; loadDirectory();
  });
  document.getElementById('f-sub-consent')?.addEventListener('change', loadSubscribers);
  document.getElementById('cm-add-btn')?.addEventListener('click', function () { openFormModal(null); });
  ['cm-form-close', 'cm-form-cancel'].forEach(function (id) {
    document.getElementById(id)?.addEventListener('click', function () { document.getElementById('cm-form-modal').classList.remove('open'); });
  });
  document.getElementById('cm-prof-close')?.addEventListener('click', function () { document.getElementById('cm-profile-modal').classList.remove('open'); });

  document.getElementById('cm-customer-form')?.addEventListener('submit', async function (e) {
    e.preventDefault();
    try {
      await apiPost(urls.save, {
        id: document.getElementById('cf-id').value,
        revision: document.getElementById('cf-rev').value,
        display_name: document.getElementById('cf-displayName').value,
        customer_type: document.getElementById('cf-type').value,
        first_name: document.getElementById('cf-firstName').value,
        last_name: document.getElementById('cf-lastName').value,
        email: document.getElementById('cf-email').value,
        phone: document.getElementById('cf-phone').value,
        country: document.getElementById('cf-country').value,
        city: document.getElementById('cf-city').value,
        preferred_channel: document.getElementById('cf-channel').value,
        tag_vip: document.getElementById('cf-tag-vip').checked ? '1' : '',
        tag_collector: document.getElementById('cf-tag-collector').checked ? '1' : ''
      });
      document.getElementById('cm-form-modal').classList.remove('open');
      showBanner('ok', 'Customer saved to MariaDB.');
      loadDirectory();
    } catch (err) { showBanner('error', err.message); }
  });

  loadDirectory();
})();
</script>
<?= $this->endSection() ?>
