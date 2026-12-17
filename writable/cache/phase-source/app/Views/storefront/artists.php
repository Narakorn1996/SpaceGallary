<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Artists — The Collected Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header><div class="nav">
 <a class="brand brand-logo-link" href="index.html"><img class="site-logo" src="assets/brand/mainlogo-web.png" alt="The Collected Space — Art and Way of Life"></a>
 <nav>
   <a href="index.html">The Space</a>
   <a href="spaces.html">Spaces</a>
   <a href="wine.html">Wine</a>
   <a href="journal.html">Journal</a>
   <a href="artists.html" class="on">Artists</a>
   <a href="events.html">Events</a>
   <a href="shop.html">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="artists-directory-page">
  <div class="wrap">
    <div class="eyebrow">THE COLLECTED SPACE</div>
    <h2>Artists</h2>
    <p class="lead">Discover the artists, their practices, and the stories behind their work.</p>

    <div id="artists-empty-state" class="artist-empty-state" style="display:none;">
      <p class="lead" style="font-size:17px;margin:0;">Artist profiles are currently being prepared.</p>
    </div>

    <div id="artists-directory-grid" class="artists-grid" aria-live="polite"></div>
  </div>
</section>

<!-- cart -->
<div class="drawer" id="cart"><span class="x" onclick="toggleCart(false)">×</span><h3>Your cart</h3>
 <div id="lines"></div>
 <p style="margin:16px 0 4px;display:flex;justify-content:space-between"><span>Total (USD)</span><b id="tot">$0.00</b></p>
 <p id="cart-usd-note" class="pay-currency-note">All prices in USD</p>
 <div id="co">
  <div class="eyebrow" style="margin-top:14px">Delivery</div>
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote upon confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <div class="pay-cards"></div>
  <button class="btn" style="width:100%" onclick="window.location.href='checkout.html'">Proceed to Checkout</button>
 </div></div>

<footer><div class="wrap">
 <div><div class="brand brand-logo-footer"><img class="site-logo site-logo-footer" src="assets/brand/mainlogo-light.png" alt="The Collected Space — Art and Way of Life"></div><p style="margin-top:16px">A cultural project from Thailand. Space No. 01: Sansai Art Space, Chiang Mai.</p></div>
 <div><h4>Explore</h4><a href="spaces.html">Spaces</a><br><a href="wine.html">Wine</a><br><a href="journal.html">Journal</a><br><a href="artists.html">Artists</a><br><a href="events.html">Events</a><br><a href="shop.html">Shop</a></div>
 <div><h4>Help</h4><a href="terms-of-sale.html">Terms of sale</a><br><a href="shipping-returns.html">Shipping &amp; returns</a><br><a href="privacy-pdpa.html">Privacy (PDPA)</a><br><a href="contact.html">Contact</a></div>
 <div><h4>Newsletter</h4><input class="f" placeholder="Email" style="background:transparent;color:#fff;border-color:#555"><button class="btn ghost" style="color:#fff" onclick="toast('Connect to newsletter service')">Subscribe</button></div>
</div></footer>

<div class="toast" id="toast"></div>

<script src="assets/js/data.js"></script>
<script src="assets/js/main.js"></script>
<script>
(function initArtistsDirectoryPage() {
  const grid = document.getElementById('artists-directory-grid');
  const emptyEl = document.getElementById('artists-empty-state');
  const activeUrls = [];

  function revokeActiveUrls() {
    while (activeUrls.length) {
      const u = activeUrls.pop();
      if (window.THE_SPACE_MEDIA_DB && typeof window.THE_SPACE_MEDIA_DB.revokeUrl === 'function') {
        window.THE_SPACE_MEDIA_DB.revokeUrl(u);
      } else {
        try { URL.revokeObjectURL(u); } catch (e) {}
      }
    }
  }

  function getInitials(name) {
    return String(name || 'A').split(/\s+/).filter(Boolean).slice(0, 2).map(p => p[0].toUpperCase()).join('') || 'A';
  }

  function createPlaceholder(artist) {
    const ph = document.createElement('div');
    ph.className = 'artist-card-placeholder';
    const ini = document.createElement('div');
    ini.className = 'artist-card-initials';
    ini.textContent = getInitials(artist.name);
    const lbl = document.createElement('div');
    lbl.className = 'artist-card-placeholder-label';
    lbl.textContent = 'Artist Portrait';
    ph.appendChild(ini);
    ph.appendChild(lbl);
    return ph;
  }

  async function hydratePortrait(artist, portraitBox) {
    if (!artist.portraitMediaId || !window.THE_SPACE_MEDIA_DB) return;
    try {
      const res = await window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(artist.portraitMediaId);
      if (!res || !res.url || !portraitBox.isConnected) return;
      activeUrls.push(res.url);
      const img = document.createElement('img');
      img.src = res.url;
      img.alt = artist.portraitAltEn || artist.name || 'Artist portrait';
      img.loading = 'eager';
      img.addEventListener('error', () => {
        if (portraitBox.isConnected) {
          portraitBox.innerHTML = '';
          portraitBox.appendChild(createPlaceholder(artist));
        }
      }, { once: true });
      portraitBox.innerHTML = '';
      portraitBox.appendChild(img);
    } catch (e) {
      // Safe fallback: retain neutral placeholder without unhandled rejection
    }
  }

  function renderDirectory() {
    if (!grid || !emptyEl || !window.THE_SPACE_CATALOG_SERVICE) return;
    revokeActiveUrls();
    grid.innerHTML = '';

    const publishedArtists = window.THE_SPACE_CATALOG_SERVICE.getPublishedArtists() || [];
    if (publishedArtists.length === 0) {
      grid.style.display = 'none';
      emptyEl.style.display = 'block';
      return;
    }

    emptyEl.style.display = 'none';
    grid.style.display = 'grid';
    grid.classList.toggle('artists-grid--single', publishedArtists.length === 1);

    const portraitJobs = [];
    publishedArtists.forEach(artist => {
      const card = document.createElement('article');
      card.className = 'artist-card';

      const link = document.createElement('a');
      link.className = 'artist-card-link';
      const slugOrId = encodeURIComponent(artist.slug || artist.id);
      link.href = 'artist.html?artist=' + slugOrId;

      const portraitBox = document.createElement('div');
      portraitBox.className = 'artist-card-portrait';
      portraitBox.appendChild(createPlaceholder(artist));
      link.appendChild(portraitBox);

      const body = document.createElement('div');
      body.className = 'artist-card-body';

      const nameEl = document.createElement('h3');
      nameEl.className = 'artist-card-name';
      nameEl.textContent = artist.name || 'Untitled Artist';
      body.appendChild(nameEl);

      const nameTh = artist.artistNameTh || artist.nameTh || '';
      if (nameTh) {
        const thEl = document.createElement('div');
        thEl.className = 'artist-card-name-th';
        thEl.textContent = nameTh;
        body.appendChild(thEl);
      }

      if (artist.specialty) {
        const specEl = document.createElement('div');
        specEl.className = 'artist-card-specialty';
        specEl.textContent = artist.specialty;
        body.appendChild(specEl);
      }

      if (artist.currentlyExhibiting || artist.isDemoSample) {
        const badgesEl = document.createElement('div');
        badgesEl.className = 'artist-card-badges';
        if (artist.currentlyExhibiting) {
          const exBadge = document.createElement('span');
          exBadge.className = 'pill';
          exBadge.style.color = 'var(--teak)';
          exBadge.textContent = 'Currently Exhibiting';
          badgesEl.appendChild(exBadge);
        }
        if (artist.isDemoSample) {
          const demoBadge = document.createElement('span');
          demoBadge.className = 'pill';
          demoBadge.style.color = 'var(--stone)';
          demoBadge.textContent = 'Demo Sample';
          badgesEl.appendChild(demoBadge);
        }
        body.appendChild(badgesEl);
      }

      const ctaEl = document.createElement('span');
      ctaEl.className = 'artist-card-cta';
      ctaEl.textContent = 'View Profile →';
      body.appendChild(ctaEl);

      link.appendChild(body);
      card.appendChild(link);
      grid.appendChild(card);

      if (artist.portraitMediaId) {
        portraitJobs.push(hydratePortrait(artist, portraitBox));
      }
    });

    if (portraitJobs.length) {
      Promise.allSettled(portraitJobs);
    }
  }

  document.addEventListener('DOMContentLoaded', renderDirectory);
  window.addEventListener('storage', (e) => {
    if (!e || e.key === window.THE_SPACE_CATALOG_SERVICE?.STORAGE_KEY) {
      renderDirectory();
    }
  });
  window.addEventListener('beforeunload', revokeActiveUrls);
})();
</script>
</body>
</html>
