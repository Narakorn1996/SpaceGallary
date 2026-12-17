<header>
    <?php if ($page === 'index'): ?>
        <?= $this->include('frontend/layouts/preferences') ?>
    <?php endif ?>
    <div class="nav">
        <a class="brand brand-logo-link" href="<?= site_url() ?>"><img class="site-logo" src="<?= base_url('assets/brand/mainlogo-web.png') ?>" alt="The Collected Space — Art and Way of Life"></a>
        <?= $this->include('frontend/layouts/navbar') ?>
        <div class="icons">
            <?php if ($page === 'demo-settings'): ?>
                <a href="<?= site_url() ?>" style="text-decoration:none"><span>FrontEnd</span></a>
            <?php else: ?>
                <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration:none"><span>Cart (<b id="cc">0</b>)</span></a>
            <?php endif ?>
        </div>
    </div>
</header>
