<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Journal — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="journal">
<div class="wrap">
 <div class="eyebrow">Journal</div><h2>Art and way of life</h2>
 <div class="filters" id="jF"></div><div class="g3" id="jList">
  <?php if (! empty($dbArticles)): ?>
    <?php foreach ($dbArticles as $art): ?>
      <article style="background:var(--white);border:1px solid #d9d0bf;padding:20px;">
        <div class="eyebrow"><?= esc(ucfirst(str_replace('_', ' ', (string) ($art['pillar'] ?? 'art')))) ?></div>
        <h3><a href="<?= site_url('journal/' . rawurlencode((string) $art['slug'])) ?>" style="text-decoration:none;color:inherit;"><?= esc((string) $art['title_en']) ?></a></h3>
        <?php if (! empty($art['excerpt_en'])): ?><p><?= esc((string) $art['excerpt_en']) ?></p><?php endif; ?>
      </article>
    <?php endforeach; ?>
  <?php endif; ?>
 </div></div>
</section>
<section class="page" id="post">
<div class="wrap post" id="postBody"></div>
</section>


<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>

<!-- toast -->
<div class="toast" id="toast"></div>


<script src="<?= base_url('assets/js/data.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
const urlParams = new URLSearchParams(window.location.search);
const postParam = urlParams.get('post');
const catParam = urlParams.get('cat');

if (postParam && window.THE_SPACE_JOURNAL_SERVICE) {
  const found = window.THE_SPACE_JOURNAL_SERVICE.getArticleById(postParam);
  if (found && found.slug) {
    window.location.replace(galleryDetailUrl('journal-detail', found.slug));
  }
}

function renderPublicJournalListing() {
  const list = window.THE_SPACE_JOURNAL_SERVICE
    ? window.THE_SPACE_JOURNAL_SERVICE.getPublishedArticles()
    : (typeof posts !== 'undefined' ? posts : []);
  filt('jF', list, 'category', jc, 'jList', P5);
  if (catParam) {
    setF('jF', catParam);
  }
}

renderPublicJournalListing();
window.addEventListener('storage', (e) => {
  if (e.key === 'THE_SPACE_JOURNAL_V1' || e.key === 'THE_SPACE_SITE_SETTINGS_V1' || e.key === 'THE_SPACE_AGE_GATE_V1') {
    renderPublicJournalListing();
  }
});
</script>
<?= $this->endSection() ?>
