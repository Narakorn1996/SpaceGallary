<?php
$wineEnabled = ! empty($siteSettings['wineEnabled']);
$links = ['index' => 'The Space', 'spaces' => 'Spaces', 'wine' => 'Wine', 'journal' => 'Journal',
    'artists' => 'Artists', 'events' => 'Events', 'shop' => 'Shop'];
if (! $wineEnabled) {
    unset($links['wine']);
}
$active = [
    'artist' => 'artists', 'wine-detail' => 'wine', 'journal-detail' => 'journal',
    'exhibition-detail' => 'events', 'book-event' => 'events', 'book-visit' => 'spaces',
    'register-interest' => 'spaces', 'sansai' => 'spaces', 'checkout' => 'shop', 'enquiry' => 'shop',
][$page] ?? $page;
if ($page === 'demo-settings') {
    unset($links['artists']);
}
?>
<nav>
    <?php foreach ($links as $slug => $label): ?>
        <a href="<?= site_url($slug === 'index' ? '' : $slug) ?>"<?= $active === $slug ? ' class="on" aria-current="page"' : '' ?>><?= esc($label) ?></a>
    <?php endforeach ?>
</nav>
