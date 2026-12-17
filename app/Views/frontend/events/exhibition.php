<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Exhibition Overview — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<style>
/* SAC Gallery inspired sub-navigation and exhibition layout */
.exh-tab-bar {
  display: flex;
  border-bottom: 1px solid #ddd5c6;
  gap: 32px;
  margin: 32px 0 40px;
  overflow-x: auto;
}
.exh-tab {
  padding-bottom: 14px;
  font-size: 13px;
  letter-spacing: .14em;
  text-transform: uppercase;
  color: var(--stone);
  cursor: pointer;
  border-bottom: 2px solid transparent;
  white-space: nowrap;
}
.exh-tab.active, .exh-tab:hover {
  color: var(--frame);
  border-color: var(--teak);
  font-weight: 500;
}
.exh-section {
  display: none;
}
.exh-section.active {
  display: block;
}
.quote-box {
  border-left: 2px solid var(--teak);
  padding: 16px 24px;
  background: var(--white);
  margin: 28px 0;
  font-family: 'Cormorant Garamond', serif;
  font-size: 24px;
  line-height: 1.4;
  color: #3a3330;
}
.video-card {
  background: var(--white);
  border: 1px solid #d9d0bf;
  padding: 36px;
  border-radius: 4px;
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 40px;
  align-items: center;
}
@media (max-width: 860px) {
  .video-card {
    grid-template-columns: 1fr;
    padding: 24px;
  }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="exhibition-detail">
  <div class="wrap" style="padding-top: 50px;">
    
    <!-- Breadcrumb & Back Link -->
    <div style="margin-bottom: 28px; font-size: 12px; letter-spacing: .1em; text-transform: uppercase;">
      <a href="<?= site_url('events') ?>" style="color: var(--stone); text-decoration: underline;">Events & Exhibitions</a>
      <span style="color: #bbb; margin: 0 8px;">/</span>
      <span style="color: var(--teak); font-weight: 500;" id="breadcrumb-title">Exhibition Detail</span>
    </div>

    <!-- Header Block (SAC Gallery Style) -->
    <div style="max-width: 960px; margin-bottom: 34px;">
      <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 12px; flex-wrap: wrap;">
        <span class="pill" id="exh-badge-type" style="color: var(--teak); border-color: var(--teak);">Art</span>
        <span class="pill" id="exh-badge-space" style="color: var(--stone);">Sansai Art Space</span>
        <span class="pill" style="border-color: var(--leaf); color: var(--leaf);">Open Season</span>
      </div>

      <h1 id="exh-title" style="font-family: 'Cormorant Garamond', serif; font-size: clamp(38px, 5.5vw, 68px); font-weight: 400; line-height: 1.05; margin-bottom: 16px;">
        Opening night: Narongchai Pratummat
      </h1>

      <!-- Exhibition Period & Meta Information Bar -->
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; padding: 20px 0; border-top: 1px solid #ddd5c6; border-bottom: 1px solid #ddd5c6; font-size: 14px;">
        <div>
          <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Exhibition Period</span>
          <strong id="exh-period" style="font-size: 15px; color: var(--teak);">15 Nov 2026 – 28 Feb 2027</strong>
        </div>
        <div>
          <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Artist / Participants</span>
          <strong id="exh-artist" style="font-size: 15px;">Narongchai Pratummat</strong>
        </div>
        <div>
          <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Venue</span>
          <span id="exh-venue">Sansai Art Space (Chiang Mai)</span>
        </div>
        <div>
          <span style="font-size: 11px; text-transform: uppercase; letter-spacing: .12em; color: var(--stone); display: block;">Admission</span>
          <span style="color: var(--leaf); font-weight: 500;">Complimentary / RSVP</span>
        </div>
      </div>
    </div>

    <!-- Hero Installation Visual Banner -->
    <div id="exh-hero-img" class="pano" style="height: 52vh; min-height: 380px; background-size: cover; background-position: center; margin-bottom: 10px; border-radius: 2px;"></div>
    <div style="font-size: 11px; color: var(--stone); text-align: right; margin-bottom: 30px;">Installation view at Sansai Art Space, Chiang Mai</div>

    <!-- SAC Gallery Sub-navigation Bar -->
    <div class="exh-tab-bar">
      <div class="exh-tab active" onclick="switchExhTab('overview', this)">Overview</div>
      <div class="exh-tab" onclick="switchExhTab('video', this)">Artist Video Story</div>
      <div class="exh-tab" onclick="switchExhTab('artworks', this)">Selected Artworks</div>
      <div class="exh-tab" onclick="switchExhTab('visit', this)">Visiting & RSVP</div>
    </div>

    <!-- TAB 1: OVERVIEW & STATEMENT -->
    <div class="exh-section active" id="sec-overview">
      <div class="g2" style="align-items: flex-start; gap: 60px;">
        <div>
          <div class="eyebrow">Curatorial Statement</div>
          <h2>About the Exhibition</h2>
          <p class="lead" id="exh-desc" style="font-size: 18px; line-height: 1.7; margin-bottom: 24px;">
            The inaugural exhibition presents works by Chiang Mai painter Narongchai Pratummat. Working primarily in luminous acrylic on canvas, the artist constructs dense nocturnal realms where tigers, deer, and sacred lotuses emerge from geometric foliage.
          </p>
          <div class="quote-box" id="exh-quote">
            "Art is not merely observed in the house; it enters into conversation with the teak grain, the sheer curtains, and the moving shadows of old trees."
          </div>
          <div id="exh-statement" style="font-size: 16px; color: #4a433e; line-height: 1.8;">
            <p style="margin-bottom: 18px;">
              Moving fluidly between formal precision and contemplative naturalism, Narongchai Pratummat draws on centuries of Northern Lanna mythological motifs, translating them into crisp, modern linear arrangements. The dense rhythm of stripes and petals echoes both natural camouflage and spiritual introspection.
            </p>
            <p>
              Held within the domestic calm of a restored midcentury house, this exhibition reimagines how contemporary art can be experienced outside white-cube institutions—in quiet dialogue with wine, architecture, and slow living.
            </p>
          </div>
        </div>

        <!-- Sidebar Credits & Fast Action -->
        <div style="background: var(--white); padding: 32px; border: 1px solid #d9d0bf;">
          <h3 style="font-size: 20px; margin-bottom: 16px; border-bottom: 1px solid #ddd5c6; padding-bottom: 10px;">Exhibition Credits</h3>
          <table style="width: 100%; font-size: 14px; border-collapse: collapse; margin-bottom: 24px;">
            <tr>
              <td style="padding: 8px 0; color: var(--stone); width: 38%;">Artist</td>
              <td style="padding: 8px 0; font-weight: 500;" id="cred-artist">Narongchai Pratummat</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Curator</td>
              <td style="padding: 8px 0;" id="cred-curator">The Space Curatorial Team</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Space</td>
              <td style="padding: 8px 0;">Space No. 01 (Sansai)</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Mediums</td>
              <td style="padding: 8px 0;">Acrylic on canvas, Mixed media</td>
            </tr>
            <tr>
              <td style="padding: 8px 0; color: var(--stone);">Catalogues</td>
              <td style="padding: 8px 0;">Available at Gallery Shop</td>
            </tr>
          </table>

          <div style="display: flex; flex-direction: column; gap: 10px;">
            <button class="btn" id="btn-book-exh" style="width: 100%;" onclick="bookThisExhibition()">Book RSVP / Tickets</button>
            <a class="btn ghost" href="<?= site_url('book-visit') ?>" style="width: 100%; text-align: center;">Plan a Gallery Visit</a>
          </div>
        </div>
      </div>
    </div>

    <!-- TAB 2: ARTIST VIDEO STORY (YouTube Shorts / Video) -->
    <div class="exh-section" id="sec-video">
      <div class="video-card">
        
        <!-- Video Player (Vertical / Shorts Optimized Container) -->
        <div style="position: relative; width: 100%; max-width: 320px; aspect-ratio: 9/16; background: #000; border-radius: 6px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.25); margin: auto;">
          <iframe id="exh-video-iframe" 
                  src="https://www.youtube.com/embed/dcVRHSIHUPc" 
                  title="Artist Video Story" 
                  style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0;" 
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                  allowfullscreen>
          </iframe>
        </div>

        <!-- Video Narrative & Link -->
        <div>
          <span class="pill" style="border-color: #8E2B26; color: #8E2B26; margin-bottom: 12px;">Artist Story · วิดีโอบทสัมภาษณ์ศิลปิน</span>
          <h2 style="font-size: 34px; margin-bottom: 14px; line-height: 1.15;">
            Behind the Canvas: In Conversation with Narongchai Pratummat
          </h2>
          <p style="font-size: 16px; color: #4a433e; line-height: 1.7; margin-bottom: 20px;">
            In this short video series, the artist reflects on the creation of the <em>Nightfall</em> body of work, sharing insights into his quiet nocturnal studio practice in Chiang Mai, the mythology of Northern wildlife, and the intricate patience required for each line.
          </p>

          <div style="background: var(--paper); padding: 18px 22px; border: 1px solid #cfc5b3; margin-bottom: 24px; font-size: 14px; color: #5a524c;">
            <strong>Featured Topics in Video:</strong>
            <ul style="margin: 8px 0 0 18px; line-height: 1.6;">
              <li>The symbolism of the deer and predator resting side-by-side in peace</li>
              <li>Sourcing pigments and traditional Lanna botanical influences</li>
              <li>Why exhibiting in a midcentury domestic space changes the artwork's voice</li>
            </ul>
          </div>

          <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center;">
            <a id="btn-watch-yt" href="https://www.youtube.com/shorts/dcVRHSIHUPc" target="_blank" rel="noopener noreferrer" class="btn" style="background: #8E2B26; border-color: #8E2B26; display: inline-flex; align-items: center; gap: 8px;">
              <span>▶ Watch on YouTube Shorts ↗</span>
            </a>
            <button class="btn ghost" onclick="switchExhTab('artworks', document.querySelectorAll('.exh-tab')[2])">View Artworks on Display</button>
          </div>
        </div>

      </div>
    </div>

    <!-- TAB 3: SELECTED ARTWORKS -->
    <div class="exh-section" id="sec-artworks">
      <div style="margin-bottom: 30px;">
        <div class="eyebrow">Works on Display</div>
        <h2>Artworks in the Exhibition</h2>
        <p class="lead" style="font-size: 16px;">
          Original acrylic paintings currently installed on the ground-floor galleries and light room at Sansai Art Space. Each work is available for acquisition with Certificate of Authenticity.
        </p>
      </div>

      <div class="g3" id="exh-art-grid">
        <!-- Dynamically rendered works -->
      </div>

      <div style="text-align: center; margin-top: 40px; padding: 30px; background: var(--white); border: 1px solid #d9d0bf;">
        <h3 style="font-size: 22px; margin-bottom: 8px;">Interested in collecting from this exhibition?</h3>
        <p style="font-size: 15px; color: var(--stone); margin-bottom: 18px;">All works are on view by appointment. Request high-resolution catalogues or enquire with our curator.</p>
        <a href="<?= site_url('shop') ?>" class="btn">Explore All Works in Shop</a>
      </div>
    </div>

    <!-- TAB 4: VISITING INFORMATION & RSVP -->
    <div class="exh-section" id="sec-visit">
      <div class="g2" style="align-items: flex-start; gap: 50px;">
        <div style="background: var(--white); padding: 36px; border: 1px solid #d9d0bf;">
          <div class="eyebrow">Plan Your Visit</div>
          <h2>Visiting the Exhibition</h2>
          <table style="width: 100%; font-size: 14px; border-collapse: collapse; margin: 20px 0;">
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone); width: 35%;">Hours</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">Wednesday – Sunday, 10:00 – 18:00</td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Venue</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">Sansai Art Space, Chiang Mai</td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Admission</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; font-weight: 500;">Free admission (RSVP appreciated)</td>
            </tr>
            <tr>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6; color: var(--stone);">Guidelines</td>
              <td style="padding: 10px 0; border-bottom: 1px solid #ddd5c6;">Photography allowed without flash. Quiet viewing environment.</td>
            </tr>
          </table>

          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <button class="btn" onclick="bookThisExhibition()">RSVP / Book Event Pass</button>
            <a class="btn ghost" href="<?= site_url('book-visit') ?>">Schedule Guided Visit</a>
          </div>
        </div>

        <div>
          <div class="eyebrow">Location & Heritage</div>
          <h2>Sansai Art Space</h2>
          <p style="font-size: 15px; color: #5a524c; line-height: 1.7; margin-bottom: 20px;">
            Sansai Art Space is nestled in a tranquil district 20 minutes northeast of Chiang Mai Old City. The heritage tropical teak house features two floors of exhibition rooms, a natural wine bar, and a shaded botanical garden.
          </p>
          <div style="background: var(--paper); border: 1px solid #cfc5b3; padding: 22px;">
            <div style="font-size: 12px; letter-spacing: .12em; text-transform: uppercase; color: var(--teak); margin-bottom: 4px; font-weight: 500;">Getting Here</div>
            <p style="font-size: 14px; margin: 0 0 10px;">Sansai, Chiang Mai, Thailand (Full directions and map link provided upon booking confirmation).</p>
            <a class="btn ghost" href="<?= site_url('sansai') ?>" style="padding: 8px 16px; font-size: 11px;">Explore Sansai Microsite →</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<?= $this->include('frontend/layouts/cart') ?>
<?= $this->include('frontend/layouts/footer') ?>

<!-- toast -->
<div class="toast" id="toast"></div>

<script src="<?= base_url('assets/js/data.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
let currentEvent = null;

document.addEventListener("DOMContentLoaded", () => {
  const params = new URLSearchParams(window.location.search);
  const idParam = params.get('id');

  let ev = events[0];
  if (idParam) {
    const found = events.find(e => e.id === idParam || e.t.toLowerCase().includes(idParam.toLowerCase()));
    if (found) ev = found;
  }
  currentEvent = ev;

  // Populate Header & Meta
  $('exh-title').textContent = ev.t;
  $('breadcrumb-title').textContent = ev.t;
  $('exh-period').textContent = ev.period || '15 Nov 2026 – 28 Feb 2027';
  $('exh-artist').textContent = ev.artist || 'Narongchai Pratummat';
  $('cred-artist').textContent = ev.artist || 'Narongchai Pratummat';
  if (window.THE_SPACE_CATALOG_SERVICE) {
    const pubArtists = window.THE_SPACE_CATALOG_SERVICE.getPublishedArtists();
    const esc = window.escapeHtml || (s => String(s ?? ''));
    const rawArtistText = ev.artist || 'Narongchai Pratummat';
    const matched = pubArtists.filter(a => rawArtistText.toLowerCase().includes(a.name.toLowerCase()));
    if (matched.length > 0) {
      const linksHtml = matched.map(a => `<a href="${galleryDetailUrl('artist', a.slug)}" style="color:var(--teak);text-decoration:underline;">${esc(a.name)}</a>`).join(', ');
      $('exh-artist').innerHTML = linksHtml;
      $('cred-artist').innerHTML = linksHtml;
    }
  }
  $('exh-venue').textContent = (ev.sp || 'Sansai Art Space') + (ev.venue ? ` (${ev.venue})` : '');
  $('exh-badge-type').textContent = ev.type || 'Art';
  $('exh-badge-space').textContent = ev.sp || 'Sansai Art Space';

  $('cred-curator').textContent = ev.curator || 'The Space Curatorial Team';

  $('exh-desc').textContent = ev.x || '';
  if (ev.statement) {
    $('exh-statement').innerHTML = `<p>${ev.statement}</p>`;
  }

  // Hero Image
  const imgMap = {
    'Art': I.dusk,
    'Wine': I.garden,
    'Public Policy': I.hall,
    'Health': I.room,
    'Way of Life': I.stair
  };
  const heroImg = imgMap[ev.type] || I.pano;
  $('exh-hero-img').style.backgroundImage = `url("${heroImg}")`;

  // YouTube Video Embed & Link
  const videoUrl = ev.video || 'https://www.youtube.com/shorts/dcVRHSIHUPc';
  let embedUrl = 'https://www.youtube.com/embed/dcVRHSIHUPc';

  if (videoUrl.includes('shorts/')) {
    const sId = videoUrl.split('shorts/')[1].split('?')[0];
    embedUrl = `https://www.youtube.com/embed/${sId}`;
  } else if (videoUrl.includes('watch?v=')) {
    const vId = videoUrl.split('watch?v=')[1].split('&')[0];
    embedUrl = `https://www.youtube.com/embed/${vId}`;
  }

  $('exh-video-iframe').src = embedUrl;
  $('btn-watch-yt').href = videoUrl;

  // Render Selected Artworks from shared catalog service
  const exhWorks = window.THE_SPACE_CATALOG_SERVICE
    ? window.THE_SPACE_CATALOG_SERVICE.getShopArtworks().slice(0, 6)
    : works.slice(0, 6);
  $('exh-art-grid').innerHTML = exhWorks.map(ac).join('');
  if (typeof window.hydrateCatalogMediaImages === 'function') {
    window.hydrateCatalogMediaImages($('exh-art-grid'));
  }
});

function switchExhTab(tabName, el) {
  document.querySelectorAll('.exh-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.exh-section').forEach(s => s.classList.remove('active'));
  
  if (el) el.classList.add('active');
  const targetSec = $('sec-' + tabName);
  if (targetSec) targetSec.classList.add('active');
}

function bookThisExhibition() {
  if (currentEvent) {
    window.location.href = '<?= site_url('book-event') ?>?event=' + encodeURIComponent(currentEvent.t);
  } else {
    window.location.href = '<?= site_url('book-event') ?>';
  }
}
</script>
<?= $this->endSection() ?>
