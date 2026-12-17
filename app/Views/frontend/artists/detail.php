<?= $this->extend('frontend/layouts/main') ?>
<?= $this->section('head') ?>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Artist Profile — The Space</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=IBM+Plex+Sans+Thai:wght@300;400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
<style>
.artist-hero { display: grid; grid-template-columns: 300px 1fr; gap: 40px; align-items: start; margin-bottom: 42px; }
.artist-hero.no-portrait { grid-template-columns: 1fr; max-width: 820px; }
.artist-portrait-frame { background: var(--white); border: 1px solid #d9d0bf; padding: 12px; }
.artist-portrait-frame img { width: 100%; height: auto; max-height: 420px; object-fit: contain; display: block; }
.artist-section { border-top: 1px solid #ddd5c6; padding-top: 32px; margin-top: 36px; }
.artist-section h3 { font-family: 'Cormorant Garamond', serif; font-size: 30px; font-weight: 400; margin: 0 0 16px; }
.artist-prose p { font-size: 16px; line-height: 1.75; color: #3a332d; margin: 0 0 14px; }
.gallery-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
.gallery-card { background: var(--white); border: 1px solid #d9d0bf; padding: 12px; }
.gallery-card img { width: 100%; height: 240px; object-fit: contain; display: block; background: var(--paper); }
.video-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px; }
.video-card { background: var(--white); border: 1px solid #d9d0bf; padding: 16px; }
.video-box { position: relative; width: 100%; aspect-ratio: 16/9; background: #1e1e1e; overflow: hidden; display: flex; align-items: center; justify-content: center; }
.video-box iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
.career-item { padding: 12px 0; border-bottom: 1px solid #e6dfd2; font-size: 15px; line-height: 1.6; }
.career-item:last-child { border-bottom: none; }
.demo-badge { display: inline-block; padding: 3px 8px; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; background: #EDE6D8; color: #4A2E22; border-radius: 3px; font-weight: 600; }
@media (max-width: 900px) {
  .artist-hero { grid-template-columns: 1fr; gap: 24px; }
  .gallery-grid { grid-template-columns: 1fr 1fr; }
  .video-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .gallery-grid { grid-template-columns: 1fr; }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="page on" id="artist-profile-page">
  <div class="wrap">
    <div style="margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a href="<?= site_url('artists') ?>" class="btn ghost" style="padding:8px 18px;font-size:11px;">← Back to Artists</a>
        <a href="<?= site_url('shop') ?>" class="btn ghost" style="padding:8px 18px;font-size:11px;">← Back to Shop</a>
      </div>
      <a id="artist-view-works-top" href="<?= site_url('shop') ?>" class="btn" style="display:none;padding:8px 18px;font-size:11px;">View All Works by This Artist →</a>
    </div>

    <div id="artist-unavailable-box" style="display:none;background:var(--white);border:1px solid #d9d0bf;padding:36px;max-width:680px;">
      <div class="eyebrow">Artist Profile</div>
      <h2 style="margin-bottom:10px;">Artist profile unavailable</h2>
      <p class="lead" style="font-size:16px;">The requested artist profile is not currently published or cannot be found.</p>
      <p class="note" style="margin-top:12px;">Note: Client-side visibility protection is for Local Demo Preview only, not server-side authorization.</p>
      <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;">
        <a href="<?= site_url('artists') ?>" class="btn">Back to Artists</a>
        <a href="<?= site_url('shop') ?>" class="btn ghost">Browse Published Works</a>
      </div>
    </div>

    <div id="artist-profile-content" style="display:none;"></div>
  </div>
</section>

<!-- product modal (shared with Shop for Selected Artworks on Artist Profile) -->
<div class="modal" id="pm" role="dialog" aria-modal="true" aria-labelledby="pmT" onclick="if(event.target===this && typeof closeArtModal==='function')closeArtModal()"><div class="box">
 <div class="l" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
  <img id="pmC" style="max-width:100%;max-height:70vh;box-shadow:0 14px 30px rgba(40,25,15,.3);cursor:zoom-in;" onclick="openFullscreenArt()" title="Click to view full screen">
 </div>
 <div class="r"><span class="x" role="button" tabindex="0" aria-label="Close artwork details" onclick="if(typeof closeArtModal==='function')closeArtModal()" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();if(typeof closeArtModal==='function')closeArtModal();}">×</span>
  <div class="eyebrow" id="pmArtist">Artist</div><h2 id="pmT" style="font-size:38px;margin-bottom:8px"></h2><div class="price" id="pmP" style="font-size:20px"></div>
  <table id="pmTb"></table>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px;">
    <button class="btn" id="pmB">Add to cart</button>
    <button class="btn ghost" id="pmEnquireBtn" onclick="if(window.currentOpenArtId){window.location.href='<?= site_url('enquiry') ?>?id='+window.currentOpenArtId;}else{window.location.href='<?= site_url('enquiry') ?>';}">Enquire</button>
  </div>
 </div></div></div>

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
  <button class="btn" style="width:100%" onclick="window.location.href='<?= site_url('checkout') ?>'">Proceed to Checkout</button>
 </div></div>

<?= $this->include('frontend/layouts/footer') ?>

<div class="toast" id="toast"></div>

<script src="<?= base_url('assets/js/data.js') ?>"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', async () => {
  const svc = window.THE_SPACE_CATALOG_SERVICE;
  const mediaDb = window.THE_SPACE_MEDIA_DB;
  const videoSvc = window.THE_SPACE_VIDEO_SERVICE;
  const esc = window.escapeHtml || (s => String(s ?? ''));
  const contentEl = document.getElementById('artist-profile-content');
  const unavailEl = document.getElementById('artist-unavailable-box');
  const topWorksBtn = document.getElementById('artist-view-works-top');

  function renderParagraphs(text) {
    const lines = String(text || '').split(/\n+/).map(l => l.trim()).filter(Boolean);
    return lines.map(l => `<p>${esc(l)}</p>`).join('');
  }

  const params = new URLSearchParams(window.location.search);
  const slugParam = document.body.dataset.slug || params.get('artist') || params.get('id') || 'narongchai-pratummat';
  const artist = svc ? svc.getArtistBySlugOrId(slugParam) : null;

  if (!artist || !artist.published || artist.archived) {
    unavailEl.style.display = 'block';
    contentEl.style.display = 'none';
    return;
  }

  document.title = `${artist.name} — The Space`;
  const cat = svc.getCatalog();
  const shopWorks = artist.showInShop ? svc.getShopArtworks(cat, artist.id) : [];

  if (artist.showInShop && shopWorks.length > 0) {
    topWorksBtn.style.display = 'inline-block';
    topWorksBtn.href = `<?= site_url('shop') ?>?artist=${encodeURIComponent(artist.slug)}`;
  }

  const hasPortrait = Boolean(artist.portraitMediaId);
  let html = '';

  // 1-6. Hero: Portrait + Name + Specialty + Style + Currently Exhibiting + Short Bio
  html += `<div class="artist-hero ${hasPortrait ? '' : 'no-portrait'}">`;
  if (hasPortrait) {
    html += `<div class="artist-portrait-frame" id="artist-portrait-slot"><div style="padding:40px;text-align:center;color:var(--stone);font-size:13px;">Loading portrait…</div></div>`;
  }
  html += `<div>`;
  html += `<div class="eyebrow">Artist Profile · The Space</div>`;
  if (artist.isDemoSample) {
    html += `<div style="margin-bottom:10px;"><span class="demo-badge">DEMO PROFILE / SAMPLE DATA</span></div>`;
  }
  html += `<h1 style="font-family:'Cormorant Garamond',serif;font-size:clamp(36px,5vw,58px);font-weight:400;line-height:1.08;margin:0 0 8px;">${esc(artist.name)}</h1>`;
  if (artist.artistNameTh || artist.nameTh) {
    html += `<div style="font-size:18px;color:#6b625b;margin-bottom:12px;">${esc(artist.artistNameTh || artist.nameTh)}</div>`;
  }
  if (artist.artistAlias) {
    html += `<div style="font-size:14px;color:var(--stone);margin-bottom:10px;">Also known as: ${esc(artist.artistAlias)}</div>`;
  }
  const metaParts = [artist.specialty, artist.artisticStyle, artist.basedIn, artist.nationality].filter(Boolean);
  if (metaParts.length) {
    html += `<div style="font-size:14px;color:var(--teak);margin-bottom:14px;">${metaParts.map(esc).join(' · ')}</div>`;
  }
  if (artist.currentlyExhibiting) {
    html += `<div style="margin-bottom:16px;"><span class="pill" style="border-color:var(--leaf);color:var(--leaf);">Currently Exhibiting</span></div>`;
  }
  if (artist.shortBiographyEn) {
    html += `<div class="artist-prose"><p class="lead" style="font-size:17px;">${esc(artist.shortBiographyEn)}</p></div>`;
  }
  if (artist.shortBiographyTh) {
    html += `<div class="artist-prose"><p style="color:#5a524c;">${esc(artist.shortBiographyTh)}</p></div>`;
  }
  html += `</div></div>`;

  // 7. About the Artist (Full Biography EN / TH)
  if (artist.biographyEn || artist.biographyTh) {
    html += `<div class="artist-section"><h3>About the Artist</h3><div class="artist-prose">${renderParagraphs(artist.biographyEn)}${renderParagraphs(artist.biographyTh)}</div></div>`;
  }

  // 8. Artist Statement EN / TH
  if (artist.artistStatementEn || artist.artistStatementTh) {
    html += `<div class="artist-section"><h3>Artist Statement</h3><div class="artist-prose">${renderParagraphs(artist.artistStatementEn)}${renderParagraphs(artist.artistStatementTh)}</div></div>`;
  }

  // 9. Studio & Artist Photo Gallery (published items only)
  const pubGallery = (artist.photoGallery || []).filter(g => g.published !== false && g.mediaId)
    .sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
  if (pubGallery.length) {
    html += `<div class="artist-section"><h3>Studio &amp; Artist Photo Gallery</h3><div class="gallery-grid">` +
      pubGallery.map(g => `
        <div class="gallery-card">
          <img data-gallery-media="${esc(g.mediaId)}" alt="${esc(g.altText || g.captionEn || artist.name)}">
          ${g.captionEn ? `<div style="font-size:13.5px;margin-top:8px;">${esc(g.captionEn)}</div>` : ''}
          ${g.captionTh ? `<div style="font-size:12.5px;color:#6b625b;margin-top:2px;">${esc(g.captionTh)}</div>` : ''}
          ${g.credit ? `<div style="font-size:11px;color:var(--stone);margin-top:4px;">Photo: ${esc(g.credit)}</div>` : ''}
        </div>
      `).join('') + `</div></div>`;
  }

  // 10. Artist Videos (published items only, Click-to-load 16:9, NO autoplay)
  const pubVideos = (artist.videoLinks || []).filter(v => v.published !== false && videoSvc && videoSvc.parseVideoUrl(v.url).valid)
    .sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
  if (pubVideos.length) {
    html += `<div class="artist-section"><h3>Artist Videos</h3><div class="video-grid">` +
      pubVideos.map((v, idx) => `
        <div class="video-card">
          <div class="video-box" id="pub-vid-box-${idx}">
            <button type="button" class="btn" data-load-vid="${idx}">▶ Load Video (${esc(v.provider)})</button>
          </div>
          <h4 style="margin:12px 0 4px;font-size:17px;">${esc(v.titleEn || '')}</h4>
          ${v.titleTh ? `<div style="font-size:13.5px;color:#6b625b;">${esc(v.titleTh)}</div>` : ''}
          ${v.descriptionEn ? `<p style="font-size:13.5px;margin:8px 0 6px;">${esc(v.descriptionEn)}</p>` : ''}
          ${v.descriptionTh ? `<p style="font-size:13px;color:#6b625b;margin:0 0 8px;">${esc(v.descriptionTh)}</p>` : ''}
          <a href="${esc(v.url)}" target="_blank" rel="noopener noreferrer" style="font-size:12.5px;color:var(--teak);text-decoration:underline;">Watch on ${esc(v.provider)} ↗</a>
        </div>
      `).join('') + `</div></div>`;
  }

  // 11. Education
  if ((artist.educationHistory || []).length) {
    html += `<div class="artist-section"><h3>Education</h3>` +
      artist.educationHistory.map(e => `
        <div class="career-item">
          <strong>${esc(e.yearPeriod)}</strong> — ${esc(e.degree)}${e.institution ? `, ${esc(e.institution)}` : ''}${e.country ? ` (${esc(e.country)})` : ''}
          ${e.description ? `<div style="font-size:13.5px;color:#6b625b;">${esc(e.description)}</div>` : ''}
        </div>
      `).join('') + `</div>`;
  }

  // 12. Exhibition History (Past career records)
  if ((artist.exhibitionHistory || []).length) {
    html += `<div class="artist-section"><h3>Exhibition History</h3>` +
      artist.exhibitionHistory.map(ex => `
        <div class="career-item">
          <strong>${esc(ex.year)}</strong> — ${esc(ex.name)} ${ex.type ? `[${esc(ex.type)}]` : ''}${ex.venue ? ` · ${esc(ex.venue)}` : ''}${ex.cityCountry ? ` (${esc(ex.cityCountry)})` : ''}
          ${ex.description ? `<div style="font-size:13.5px;color:#6b625b;">${esc(ex.description)}</div>` : ''}
          ${ex.url && window.sanitizeExternalUrl(ex.url) ? `<div><a href="${esc(window.sanitizeExternalUrl(ex.url))}" target="_blank" rel="noopener noreferrer" style="font-size:12.5px;color:var(--teak);text-decoration:underline;">Exhibition link ↗</a></div>` : ''}
        </div>
      `).join('') + `</div>`;
  }

  // 13. Awards & Recognition
  if ((artist.awards || []).length) {
    html += `<div class="artist-section"><h3>Awards &amp; Recognition</h3>` +
      artist.awards.map(aw => `
        <div class="career-item">
          <strong>${esc(aw.year)}</strong> — ${esc(aw.name)}${aw.organization ? `, ${esc(aw.organization)}` : ''}
          ${aw.description ? `<div style="font-size:13.5px;color:#6b625b;">${esc(aw.description)}</div>` : ''}
        </div>
      `).join('') + `</div>`;
  }

  // 14. Current Exhibitions (from Shared Catalogue Data Service)
  const artistWorkIds = new Set(cat.artworks.filter(w => w.artistId === artist.id).map(w => w.id));
  const currentExhibitions = (cat.exhibitions || []).filter(ex =>
    ex.published && ex.currentlyExhibiting &&
    (ex.artistId === artist.id || (Array.isArray(ex.artworkIds) && ex.artworkIds.some(id => artistWorkIds.has(id))))
  );
  if (currentExhibitions.length) {
    html += `<div class="artist-section"><h3>Current Exhibitions</h3>` +
      currentExhibitions.map(ex => `
        <div class="career-item">
          <strong>${esc(ex.title)}</strong>${ex.titleTh ? ` (${esc(ex.titleTh)})` : ''}<br>
          <span style="font-size:13.5px;color:#6b625b;">${esc(ex.venue)} · ${esc(ex.dates)}</span>
        </div>
      `).join('') + `</div>`;
  }

  // 15 & 17. Selected Artworks & View All Works by This Artist
  const portfolioWorks = cat.artworks.filter(w => w.artistId === artist.id && w.published !== false);
  const displayWorks = portfolioWorks;
  if (displayWorks.length > 0) {
    html += `<div class="artist-section">
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
        <h3 style="margin:0;">Selected Artworks</h3>
        ${(artist.showInShop && shopWorks.length > 0) ? `<a href="<?= site_url('shop') ?>?artist=${encodeURIComponent(artist.slug)}" class="btn" style="padding:10px 18px;font-size:12px;">View All Works by This Artist (${shopWorks.length}) →</a>` : ''}
      </div>
      <div class="g3">${displayWorks.slice(0, 6).map(ac).join('')}</div>
    </div>`;
  }

  // 16. Artist Website / Social Links
  const soc = artist.socialLinks || {};
  const links = [
    { label: 'Website', url: window.sanitizeExternalUrl ? window.sanitizeExternalUrl(soc.website) : '' },
    { label: 'Instagram', url: window.sanitizeExternalUrl ? window.sanitizeExternalUrl(soc.instagram) : '' },
    { label: 'Facebook', url: window.sanitizeExternalUrl ? window.sanitizeExternalUrl(soc.facebook) : '' }
  ].filter(l => l.url);
  if (links.length) {
    html += `<div class="artist-section"><h3>Online Presence</h3><div style="display:flex;gap:12px;flex-wrap:wrap;">` +
      links.map(l => `<a class="btn ghost" href="${esc(l.url)}" target="_blank" rel="noopener noreferrer">${esc(l.label)} ↗</a>`).join('') +
      `</div></div>`;
  }

  contentEl.innerHTML = html;
  contentEl.style.display = 'block';

  // Hydrate Selected Artworks (img[data-art-media]) from THE_SPACE_MEDIA_DB
  if (typeof window.hydrateCatalogMediaImages === 'function') {
    await window.hydrateCatalogMediaImages(contentEl);
  }

  // Hydrate Portrait from IndexedDB
  if (hasPortrait && mediaDb) {
    const slot = document.getElementById('artist-portrait-slot');
    try {
      const res = await mediaDb.getMediaBlobUrl(artist.portraitMediaId);
      if (res && res.url && slot) {
        const img = document.createElement('img');
        img.src = res.url;
        img.alt = artist.portraitAltEn || artist.name;
        slot.innerHTML = '';
        slot.appendChild(img);
        if (artist.portraitCredit) {
          const cap = document.createElement('div');
          cap.style.cssText = 'font-size:11px;color:var(--stone);margin-top:8px;';
          cap.textContent = `Photo: ${artist.portraitCredit}`;
          slot.appendChild(cap);
        }
      } else if (slot) {
        slot.style.display = 'none';
      }
    } catch (e) {
      if (slot) slot.style.display = 'none';
    }
  }

  // Hydrate Gallery from IndexedDB with safe error/invalid-ID fallback
  if (mediaDb) {
    const galleryImgs = [...contentEl.querySelectorAll('img[data-gallery-media]')];
    await Promise.all(galleryImgs.map(async (img) => {
      const mid = img.getAttribute('data-gallery-media');
      const card = img.closest('.gallery-card');
      const setFallback = () => {
        if (!img.isConnected) return;
        const fb = document.createElement('div');
        fb.style.cssText = 'width:100%;height:240px;display:flex;align-items:center;justify-content:center;background:var(--paper);color:var(--stone);font-size:12px;letter-spacing:.08em;text-transform:uppercase;';
        fb.textContent = 'Image unavailable';
        img.replaceWith(fb);
      };
      if (!mid) { setFallback(); return; }
      try {
        const res = await mediaDb.getMediaBlobUrl(mid);
        if (res && res.url && img.isConnected) {
          img.onerror = setFallback;
          img.src = res.url;
        } else {
          setFallback();
        }
      } catch (e) {
        setFallback();
      }
    }));
  }

  // Click-to-load Video Embeds (No Autoplay)
  contentEl.querySelectorAll('button[data-load-vid]').forEach(btn => {
    btn.addEventListener('click', () => {
      const idx = Number(btn.getAttribute('data-load-vid'));
      const v = pubVideos[idx];
      const box = document.getElementById(`pub-vid-box-${idx}`);
      if (!v || !box || !videoSvc) return;
      const parsed = videoSvc.parseVideoUrl(v.url);
      if (!parsed.valid) return;
      const iframe = document.createElement('iframe');
      iframe.src = parsed.embedUrl;
      iframe.title = v.titleEn || 'Artist Video';
      iframe.allow = 'accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      iframe.allowFullscreen = true;
      box.innerHTML = '';
      box.appendChild(iframe);
    });
  });
});
</script>
<?= $this->endSection() ?>
