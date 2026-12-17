<?php
$links = [
    'dashboard' => 'Dashboard',
    'manage-artists' => 'Artists',
    'manage-arts' => 'Artworks',
    'manage-exhibitions' => 'Exhibitions',
    'manage-journal' => 'Journal',
    'manage-content' => 'Content',
    'manage-spaces' => 'Spaces',
    'manage-orders' => 'Orders',
    'manage-customers' => 'Customers',
    'data-portability' => 'Data Portability',
    'website-settings' => 'Website Settings',
];
$active = ['adminsetting' => 'dashboard', 'artist-form' => 'manage-artists', 'journal-form' => 'manage-journal'][$page] ?? $page;
?>
<div class="sidebar" id="admin-sidebar">
    <div class="admin-brand-block">
        <img class="admin-sidebar-logo" src="<?= base_url('assets/brand/mainlogo-light.png') ?>" alt="The Collected Space — Art and Way of Life">
        <div class="admin-brand-sub">BACK OFFICE</div>
    </div>
    <?php foreach ($links as $name => $label): ?>
        <a href="<?= site_url(\Config\SitePages::BACKEND[$name][0]) ?>"<?= $active === $name ? ' class="active" aria-current="page"' : '' ?>><?= esc($label) ?></a>
    <?php endforeach ?>
    <a href="<?= site_url() ?>" class="back-link">← View Public Website</a>
</div>
