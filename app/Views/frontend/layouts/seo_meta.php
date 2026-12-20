<?php
  $seoCfg  = is_array($seo ?? null) ? $seo : [];
  $defDesc = 'The Collected Space — Art and Way of Life. Contemporary artworks, exhibitions, artists, and cultural dialogues in Chiang Mai, Thailand.';
  $metaTitle = trim((string) ($seoCfg['title'] ?? 'The Collected Space — Art and Way of Life'));
  $metaDesc  = trim((string) ($seoCfg['description'] ?? $defDesc));
  if ($metaDesc === '') {
      $metaDesc = $defDesc;
  }
  $ogTitle = trim((string) ($seoCfg['og_title'] ?? $metaTitle));
  $ogDesc  = trim((string) ($seoCfg['og_description'] ?? $metaDesc));
  $ogType  = trim((string) ($seoCfg['og_type'] ?? 'website'));
  $ogUrl   = trim((string) ($seoCfg['og_url'] ?? current_url()));
  $canon   = trim((string) ($seoCfg['canonical'] ?? $ogUrl));
  $ogImage = trim((string) ($seoCfg['og_image'] ?? ''));
  $cleanDesc = mb_substr(preg_replace('/\s+/', ' ', strip_tags($metaDesc)) ?? $metaDesc, 0, 160);
  $cleanOgDesc = mb_substr(preg_replace('/\s+/', ' ', strip_tags($ogDesc)) ?? $ogDesc, 0, 200);
?>
<meta name="description" content="<?= esc($cleanDesc, 'attr') ?>">
<meta property="og:type" content="<?= esc($ogType, 'attr') ?>">
<meta property="og:title" content="<?= esc($ogTitle, 'attr') ?>">
<meta property="og:description" content="<?= esc($cleanOgDesc, 'attr') ?>">
<meta property="og:url" content="<?= esc($ogUrl, 'attr') ?>">
<?php if ($ogImage !== ''): ?>
<meta property="og:image" content="<?= esc($ogImage, 'attr') ?>">
<?php endif; ?>
<link rel="canonical" href="<?= esc($canon, 'attr') ?>">
