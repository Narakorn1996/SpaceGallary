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
        <h4>Newsletter</h4><input class="f" placeholder="Email" style="background:transparent;color:#fff;border-color:#555"><button class="btn ghost" style="color:#fff" onclick="<?= $page === 'index' ? 'openSplashModal()' : "toast('Connect to newsletter service')" ?>" >Subscribe</button>
      </div>
    </div>
  </footer>
