<?php $wineEnabled = ! empty($siteSettings['wineEnabled']); ?>
<footer>
    <div class="wrap">
      <div>
        <div class="brand brand-logo-footer"><img class="site-logo site-logo-footer" src="<?= base_url('assets/brand/mainlogo-light.png') ?>" alt="The Collected Space — Art and Way of Life"></div>
        <p style="margin-top:16px">A cultural project from Thailand. Space No. 01: Sansai Art Space, Chiang Mai.</p>
      </div>
      <div>
        <h4>Explore</h4><a href="<?= site_url('spaces') ?>">Spaces</a><br><?php if ($wineEnabled): ?><a href="<?= site_url('wine') ?>">Wine</a><br><?php endif; ?><a href="<?= site_url('journal') ?>">Journal</a><br><a href="<?= site_url('artists') ?>">Artists</a><br><a href="<?= site_url('events') ?>">Events</a><br><a href="<?= site_url('shop') ?>">Shop</a>
      </div>
      <div>
        <h4>Help</h4><a href="<?= site_url('terms-of-sale') ?>">Terms of sale</a><br><a href="<?= site_url('shipping-returns') ?>">Shipping &amp; returns</a><br><a href="<?= site_url('privacy-pdpa') ?>">Privacy (PDPA)</a><br><a href="<?= site_url('contact') ?>">Contact</a>
      </div>
      <div>
        <h4>Newsletter</h4>
        <form id="footerNewsletterForm" method="post" action="<?= site_url('newsletter/subscribe') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="consent_source" value="footer_newsletter">
          <input type="email" name="email" placeholder="Email" required class="f" style="background:transparent;color:#fff;border-color:#555;margin-bottom:8px;">
          <label style="display:flex;gap:6px;align-items:flex-start;font-size:11px;color:#ccc;margin-bottom:10px;cursor:pointer;line-height:1.4;">
            <input type="checkbox" name="consent" value="1" required style="width:auto;margin-top:2px;">
            <span>I agree to receive updates under the Privacy Policy (PDPA).</span>
          </label>
          <button type="submit" class="btn ghost" style="color:#fff">Subscribe</button>
        </form>
        <div id="footerNewsletterMsg" style="font-size:12px;margin-top:8px;" role="status" aria-live="polite"></div>
      </div>
    </div>
  </footer>
<script>
(function () {
  var form = document.getElementById('footerNewsletterForm');
  if (!form || form.dataset.bound === '1') return;
  form.dataset.bound = '1';
  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    var msg = document.getElementById('footerNewsletterMsg');
    try {
      var res = await fetch(form.action, {
        method: 'POST',
        headers: { 'Accept': 'application/json' },
        body: new FormData(form)
      });
      const token = res.headers.get('X-CSRF-Refresh');
      if (token) {
        for (const input of document.getElementsByName(<?= json_encode(csrf_token()) ?>)) {
          input.defaultValue = input.value = token;
        }
      }
      var data = await res.json().catch(function () { return { ok: false, message: 'Unexpected response.' }; });
      if (msg) {
        msg.style.color = data.ok ? '#A5D6A7' : '#EF9A9A';
        msg.textContent = data.message || (data.ok ? 'Thank you for subscribing!' : 'Subscription failed.');
      }
      if (data.ok) form.reset();
    } catch (err) {
      if (msg) {
        msg.style.color = '#EF9A9A';
        msg.textContent = 'Could not submit subscription. Please try again.';
      }
    }
  });
})();
</script>
