<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Journal Story — The Collected Space</title>
<meta name="description" content="Editorial stories from The Collected Space — Art and Way of Life.">
<meta property="og:type" content="article">
<meta property="og:title" content="Journal Story — The Collected Space">
<meta property="og:description" content="Editorial stories from The Collected Space.">
<meta property="og:url" content="https://thecollectedspace.co/journal.html">
<meta property="og:image" content="">
<link rel="canonical" href="https://thecollectedspace.co/journal.html">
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
   <a href="journal.html" class="on">Journal</a>
   <a href="artists.html">Artists</a>
   <a href="events.html">Events</a>
   <a href="shop.html">Shop</a>
 </nav>
 <div class="icons">
   <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration: none;"><span>Cart (<b id="cc">0</b>)</span></a>
 </div>
</div></header>

<section class="page on" id="journal-detail-page">
  <div class="wrap journal-detail-wrap" id="journal-detail-root">
    <p class="note">Loading article...</p>
  </div>
</section>

<!-- cart -->
<div class="drawer" id="cart"><span class="x" onclick="toggleCart(false)">×</span><h3>Your cart</h3>
 <div id="lines"></div>
 <p style="margin:16px 0 4px;display:flex;justify-content:space-between"><span>Total (USD)</span><b id="tot">$0.00</b></p>
 <p id="cart-usd-note" class="pay-currency-note">All prices in USD</p>
 <div id="co">
  <div class="eyebrow" style="margin-top:14px">Delivery</div>
  <select class="f"><option value="0">Collect at Sansai Art Space — $0.00</option><option value="quote">Insured delivery — Quote on confirmation</option><option value="quote">International shipping — Quote on confirmation</option></select>
  <div class="eyebrow">Payment</div>
  <div class="pay-cards"></div>
  <button class="btn" style="width:100%" onclick="window.location.href='checkout.html'">Proceed to Checkout</button>
 </div></div>

<!-- footer -->
<footer><div class="wrap">
 <div><div class="brand brand-logo-footer"><img class="site-logo site-logo-footer" src="assets/brand/mainlogo-light.png" alt="The Collected Space — Art and Way of Life"></div><p style="margin-top:16px">A cultural project from Thailand. Space No. 01: Sansai Art Space, Chiang Mai.</p></div>
 <div><h4>Explore</h4><a href="spaces.html">Spaces</a><br><a href="wine.html">Wine</a><br><a href="journal.html">Journal</a><br><a href="artists.html">Artists</a><br><a href="events.html">Events</a><br><a href="shop.html">Shop</a></div>
 <div><h4>Help</h4><a href="terms-of-sale.html">Terms of sale</a><br><a href="shipping-returns.html">Shipping & returns</a><br><a href="privacy-pdpa.html">Privacy (PDPA)</a><br><a href="contact.html">Contact</a></div>
 <div><h4>Newsletter</h4><input class="f" placeholder="Email" style="background:transparent;color:#fff;border-color:#555"><button class="btn ghost" style="color:#fff" onclick="toast('Connect to newsletter service')">Subscribe</button></div>
</div></footer>

<div class="toast" id="toast"></div>

<script src="assets/js/data.js"></script>
<script src="assets/js/main.js"></script>
<script>
(function () {
  const esc = window.escapeHtml || (s => String(s ?? ''));
  const root = document.getElementById('journal-detail-root');
  const svc = window.THE_SPACE_JOURNAL_SERVICE;

  function formatBodyHtml(text) {
    const clean = String(text || '').trim();
    if (!clean) return '';
    return clean.split(/\n{2,}/).map(para => `<p>${esc(para).replace(/\n/g, '<br>')}</p>`).join('');
  }

  async function copyTextSafe(text) {
    if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
      try {
        await navigator.clipboard.writeText(text);
        return true;
      } catch (e) {}
    }
    try {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      document.body.appendChild(ta);
      ta.select();
      const ok = document.execCommand('copy');
      ta.remove();
      return Boolean(ok);
    } catch (e) {
      return false;
    }
  }

  function updateHeadMeta(article, shareUrls) {
    const title = article.seoTitle || article.ogTitle || article.titleEn || 'Journal Story';
    const desc = article.metaDescription || article.ogDescription || article.summaryEn || '';
    document.title = `${title} — The Collected Space`;
    const setMeta = (attr, key, val) => {
      const el = document.querySelector(`meta[${attr}="${key}"]`);
      if (el) el.setAttribute('content', val);
    };
    setMeta('name', 'description', desc);
    setMeta('property', 'og:title', article.ogTitle || title);
    setMeta('property', 'og:description', article.ogDescription || desc);
    setMeta('property', 'og:url', shareUrls.productionUrl);
    const can = document.querySelector('link[rel="canonical"]');
    if (can) can.setAttribute('href', shareUrls.productionUrl);
  }

  function renderUnavailable(reasonText, showAgeBtn) {
    document.title = 'Article unavailable — The Collected Space';
    root.innerHTML = `
      <div class="journal-breadcrumb"><a href="journal.html">← Back to Journal</a></div>
      <div id="article-unavailable" style="padding:36px 24px;background:var(--white);border:1px solid #d9d0bf;border-radius:4px;">
        <div class="eyebrow">Journal Notice</div>
        <h2 style="margin-bottom:10px;">Article unavailable</h2>
        <p style="font-size:15px;color:#5a524c;margin-bottom:20px;">${esc(reasonText)}</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
          ${showAgeBtn ? '<button type="button" class="btn" id="btn-confirm-wine-age">Confirm Age (20+) to View</button>' : ''}
          <a href="journal.html" class="btn ghost">Browse Journal</a>
        </div>
      </div>
    `;
    const ageBtn = document.getElementById('btn-confirm-wine-age');
    if (ageBtn && typeof window.openAgeGateModal === 'function') {
      ageBtn.addEventListener('click', () => {
        window.openAgeGateModal(() => {
          renderDetailPage();
        });
      });
    }
  }

  function renderDetailPage() {
    if (!svc) return;
    const params = new URLSearchParams(window.location.search);
    const slugParam = params.get('article') || params.get('slug') || '';
    const postParam = params.get('post') || '';

    let article = slugParam ? svc.getArticleBySlug(slugParam, true) : null;
    if (!article && postParam) article = svc.getArticleById(postParam);

    if (!article || article.status !== 'published') {
      renderUnavailable('This article is unavailable, unpublished, or does not exist. (Client-side prototype visibility guard.)', false);
      return;
    }

    if (article.category === 'Wine') {
      const fState = window.THE_SPACE_SETTINGS_SERVICE ? window.THE_SPACE_SETTINGS_SERVICE.getEffectiveFeatureState() : null;
      if (!fState || !fState.wineModeEnabled) {
        renderUnavailable('This Wine article is currently unavailable because Wine Mode is disabled.', false);
        return;
      }
      if (!fState.ageConfirmed) {
        renderUnavailable('Age confirmation (20+) is required to view Wine stories.', true);
        return;
      }
    }

    const shareUrls = svc.getPublicShareUrl(article.slug);
    updateHeadMeta(article, shareUrls);

    const hasCoverConfigured = Boolean(article.coverMediaId || (typeof I !== 'undefined' && article.coverKey && I[article.coverKey]));
    const coverFallback = (typeof I !== 'undefined' && article.coverKey && I[article.coverKey]) ? I[article.coverKey] : window.MISSING_MEDIA_SVG;
    const coverImgHtml = !hasCoverConfigured ? '' : (
      article.coverMediaId
        ? `<div class="journal-cover-box"><img src="${coverFallback}" data-art-media="${esc(article.coverMediaId)}" alt="${esc(article.coverAlt || article.titleEn)}">${article.imageCredit ? `<div style="font-size:12px;color:var(--stone);margin-top:6px;">Image credit: ${esc(article.imageCredit)}</div>` : ''}</div>`
        : `<div class="journal-cover-box"><img src="${coverFallback}" alt="${esc(article.coverAlt || article.titleEn)}">${article.imageCredit ? `<div style="font-size:12px;color:var(--stone);margin-top:6px;">Image credit: ${esc(article.imageCredit)}</div>` : ''}</div>`
    );

    const metaParts = [esc(article.category)];
    if (article.author) metaParts.push(`By ${esc(article.author)}`);
    if (article.publishedAt) metaParts.push(esc(article.publishedAt));

    const extraImgs = (article.additionalImages || []).filter(img => img && img.published !== false && img.mediaId);
    const galleryHtml = extraImgs.length ? `
      <div class="journal-gallery" id="article-gallery">
        ${extraImgs.map(img => `
          <figure>
            <img src="${window.MISSING_MEDIA_SVG}" data-art-media="${esc(img.mediaId)}" alt="${esc(img.altText || img.captionEn || article.titleEn)}">
            ${(img.captionEn || img.captionTh || img.credit) ? `<figcaption>${esc(img.captionEn)}${img.captionTh ? `<div>${esc(img.captionTh)}</div>` : ''}${img.credit ? `<div style="font-size:11px;margin-top:4px;">Credit: ${esc(img.credit)}</div>` : ''}</figcaption>` : ''}
          </figure>
        `).join('')}
      </div>
    ` : '';

    const pubVideos = (article.videoLinks || []).filter(v => v && v.published !== false);
    const videoHtml = pubVideos.length ? `
      <div id="article-videos" style="margin:32px 0;">
        <div class="eyebrow">Multimedia</div>
        <h3 style="margin-bottom:12px;">Video Stories</h3>
        ${pubVideos.map((v, idx) => `
          <div class="journal-video-card" data-video-idx="${idx}">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
              <div>
                <div style="font-weight:600;font-size:15px;">${esc(v.title)} <span class="pill" style="margin-left:6px;text-transform:uppercase;">${esc(v.provider)}</span></div>
                ${v.description ? `<div style="font-size:13px;color:var(--stone);margin-top:4px;">${esc(v.description)}</div>` : ''}
              </div>
              <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="btn js-load-video" data-idx="${idx}">▶ Load Video</button>
                <a class="btn ghost" href="${esc(v.watchUrl)}" target="_blank" rel="noopener noreferrer">Open on ${esc(v.provider)} ↗</a>
              </div>
            </div>
            <div class="js-video-slot" id="article-video-slot-${idx}"></div>
          </div>
        `).join('')}
      </div>
    ` : '';

    // Optional Related Artist / Exhibition from Shared Catalogue
    let relatedLinksHtml = '';
    if (window.THE_SPACE_CATALOG_SERVICE) {
      const cat = window.THE_SPACE_CATALOG_SERVICE.getCatalog();
      const relParts = [];
      if (article.artistId) {
        const artist = (cat.artists || []).find(a => a.id === article.artistId && a.published !== false && !a.archived);
        if (artist) {
          relParts.push(`<a class="btn ghost" href="artist.html?artist=${encodeURIComponent(artist.slug)}">Artist Profile: ${esc(artist.name)} →</a>`);
        }
      }
      if (article.exhibitionId) {
        const exh = (cat.exhibitions || []).find(ex => ex.id === article.exhibitionId && ex.published !== false);
        if (exh) {
          relParts.push(`<a class="btn ghost" href="exhibition-detail.html?id=${encodeURIComponent(exh.id)}">Exhibition: ${esc(exh.title || exh.t)} →</a>`);
        }
      }
      if (relParts.length) {
        relatedLinksHtml = `<div id="article-related-links" style="margin:26px 0;display:flex;gap:10px;flex-wrap:wrap;">${relParts.join('')}</div>`;
      }
    }

    const defaultCaption = article.socialCaption
      ? `${article.socialCaption}\n\n${shareUrls.demoUrl}`
      : `${article.titleEn}\n${article.summaryEn ? article.summaryEn + '\n' : ''}${shareUrls.demoUrl}`;
    const fbShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(shareUrls.productionUrl)}`;
    const supportsNativeShare = typeof navigator.share === 'function';

    const relatedArticles = svc.getPublishedArticles()
      .filter(a => a.id !== article.id)
      .sort((a, b) => (a.category === article.category ? -1 : 1))
      .slice(0, 3);
    const relatedHtml = relatedArticles.length ? `
      <div id="article-related-stories" style="margin-top:46px;padding-top:32px;border-top:1px solid #d9d0bf;">
        <div class="eyebrow">Related Articles</div>
        <h3 style="margin-bottom:18px;">More from The Journal</h3>
        <div class="g3">${relatedArticles.map(jc).join('')}</div>
      </div>
    ` : '';

    root.innerHTML = `
      <div class="journal-breadcrumb">
        <a href="journal.html">← Back to Journal</a>
        <span>/</span>
        <span>${esc(article.category)}</span>
        <span>/</span>
        <span>${esc(article.titleEn)}</span>
      </div>

      <div class="eyebrow">${metaParts.join(' · ')}</div>
      <h1 class="journal-detail-title">${esc(article.titleEn)}</h1>
      ${article.titleTh ? `<h2 class="journal-detail-subtitle">${esc(article.titleTh)}</h2>` : ''}
      ${article.summaryEn ? `<p class="lead" style="font-size:18px;color:#4A2E22;margin-bottom:8px;">${esc(article.summaryEn)}</p>` : ''}
      ${article.summaryTh ? `<p style="font-size:16px;color:#6b625b;margin-bottom:14px;">${esc(article.summaryTh)}</p>` : ''}

      ${coverImgHtml}

      <div class="journal-body" id="article-body-en">${formatBodyHtml(article.bodyEn)}</div>
      ${article.bodyTh ? `<div class="journal-body" id="article-body-th" style="margin-top:20px;padding-top:16px;border-top:1px solid #ece5d7;">${formatBodyHtml(article.bodyTh)}</div>` : ''}

      ${galleryHtml}
      ${videoHtml}
      ${relatedLinksHtml}

      <div class="journal-share-box" id="article-share-section">
        <div class="eyebrow">Share This Story</div>
        <h3 style="margin-bottom:6px;">Share or Save Article</h3>
        <p class="note" style="margin-top:0;">Use Facebook Share, Copy Preview Link, Copy Public Link, or Copy Social Caption for Instagram and manual editorial sharing. Instagram direct publishing is deferred to Production.</p>
        <div class="journal-share-actions">
          <a class="btn" id="btn-share-fb" href="${esc(fbShareUrl)}" target="_blank" rel="noopener noreferrer">Share on Facebook ↗</a>
          <button type="button" class="btn ghost" id="btn-copy-link">Copy Preview Link</button>
          <button type="button" class="btn ghost" id="btn-copy-public-link">Copy Public Link</button>
          <button type="button" class="btn ghost" id="btn-copy-caption">Copy Social Caption</button>
          ${supportsNativeShare ? '<button type="button" class="btn ghost" id="btn-native-share">Share via Device</button>' : ''}
        </div>
        <div id="share-feedback" class="note" role="status" aria-live="polite" style="margin-top:10px;color:var(--leaf);font-weight:500;"></div>
        <div class="journal-share-urls">
          <div><strong>${shareUrls.isLocalPreview ? 'Local preview link (accessible only on this device):' : 'Current URL:'}</strong> <code id="share-demo-url">${esc(shareUrls.demoUrl)}</code></div>
          <div style="margin-top:4px;"><strong>Future Public URL (Intended Production Domain — not yet verified on live production):</strong> <code id="share-prod-url">${esc(shareUrls.productionUrl)}</code></div>
        </div>
      </div>

      ${relatedHtml}
    `;

    if (typeof window.hydrateCatalogMediaImages === 'function') {
      window.hydrateCatalogMediaImages(root);
    }

    // Wire click-to-load videos (NO autoplay)
    root.querySelectorAll('.js-load-video').forEach(btn => {
      btn.addEventListener('click', () => {
        const idx = Number(btn.getAttribute('data-idx'));
        const vid = pubVideos[idx];
        const slot = document.getElementById(`article-video-slot-${idx}`);
        if (!vid || !slot) return;
        const frameClass = vid.isVertical ? 'journal-video-frame-vertical' : 'journal-video-frame-16x9';
        slot.innerHTML = `
          <div class="${frameClass}">
            <iframe src="${esc(vid.embedUrl)}" title="${esc(vid.title)}" allow="encrypted-media; picture-in-picture" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
          </div>
          <div class="note" style="margin-top:8px;">Player opened. If playback is restricted by the provider or offline environment, use the external link button above.</div>
        `;
        btn.disabled = true;
        btn.textContent = 'Player Opened';
      });
    });

    const fbEl = document.getElementById('share-feedback');
    document.getElementById('btn-copy-link')?.addEventListener('click', async () => {
      const ok = await copyTextSafe(shareUrls.demoUrl);
      if (ok) {
        fbEl.textContent = 'Preview link copied to clipboard.';
        if (typeof toast === 'function') toast('Preview link copied');
      } else {
        fbEl.textContent = 'Unable to access clipboard automatically. Please copy the URL above.';
      }
    });

    document.getElementById('btn-copy-public-link')?.addEventListener('click', async () => {
      const ok = await copyTextSafe(shareUrls.productionUrl);
      if (ok) {
        fbEl.textContent = 'Future Public URL copied to clipboard (intended production domain).';
        if (typeof toast === 'function') toast('Public link copied');
      } else {
        fbEl.textContent = 'Unable to access clipboard automatically. Please copy the Future Public URL above.';
      }
    });

    document.getElementById('btn-copy-caption')?.addEventListener('click', async () => {
      const ok = await copyTextSafe(defaultCaption);
      if (ok) {
        fbEl.textContent = 'Social caption copied (ready to paste into Facebook or Instagram).';
        if (typeof toast === 'function') toast('Social caption copied');
      } else {
        fbEl.textContent = 'Unable to copy caption automatically.';
      }
    });

    document.getElementById('btn-native-share')?.addEventListener('click', async () => {
      try {
        await navigator.share({
          title: article.titleEn,
          text: article.summaryEn || article.titleEn,
          url: shareUrls.demoUrl
        });
        fbEl.textContent = 'Shared via device.';
      } catch (err) {
        // User cancelled or share failed — never show success
        if (err && err.name === 'AbortError') {
          fbEl.textContent = 'Share cancelled.';
        } else {
          fbEl.textContent = 'Device sharing could not be completed.';
        }
      }
    });
  }

  renderDetailPage();
  window.addEventListener('storage', (e) => {
    if (e.key === 'THE_SPACE_JOURNAL_V1' || e.key === 'THE_SPACE_SITE_SETTINGS_V1' || e.key === 'THE_SPACE_AGE_GATE_V1') {
      renderDetailPage();
    }
  });
})();
</script>
</body>
</html>
