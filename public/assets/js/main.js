// Resolve public links from both storefront and nested Back Office pages.
function galleryUrl(page) {
  const { root, mode } = document.documentElement.dataset;
  const path = mode === 'static' ? page + '.html' : (page === 'index' ? '' : page);
  return new URL(path, new URL(root, document.baseURI)).href;
}

function galleryDetailUrl(page, slug) {
  const artist = page === 'artist';
  const value = encodeURIComponent(slug).replace(/'/g, '%27');
  if (document.documentElement.dataset.mode === 'static' || !value || /^(\.|\.\.)$|%2F/i.test(value)) {
    return galleryUrl(page) + (artist ? '?artist=' : '?article=') + value;
  }
  return galleryUrl(artist ? 'artists' : 'journal') + '/' + value;
}

// The Space - Main Client Script
// Controls navigation, filters, modals, and persistent cart across all separated pages

// Centralized Feature Flags & Settings Service (Fail-Closed Defaults)
const THE_SPACE_SETTINGS_KEY = 'THE_SPACE_SITE_SETTINGS_V1';
const THE_SPACE_AGE_KEY = 'THE_SPACE_AGE_GATE_V1';

const DEFAULT_SOCIAL_MEDIA = Object.freeze({
  facebook: Object.freeze({ enabled: false, url: '' }),
  instagram: Object.freeze({ enabled: false, url: '' }),
  showInNewsletter: true
});

const DEFAULT_PAYMENT_SETTINGS = Object.freeze({
  currency: 'USD',
  integrationEnabled: false,
  methods: Object.freeze({
    creditDebitCard: Object.freeze({ enabled: true }),
    paypal: Object.freeze({ enabled: true }),
    stripeCheckout: Object.freeze({ enabled: true }),
    bankTransfer: Object.freeze({ enabled: false })
  }),
  bankTransfer: Object.freeze({
    bankName: '',
    accountHolder: '',
    accountNumber: '',
    branch: '',
    swiftCode: '',
    instructions: ''
  }),
  updatedAt: null
});

const DEFAULT_SITE_SETTINGS = Object.freeze({
  wineEnabled: false,
  wineEventsEnabled: false,
  wineAgeGateEnabled: true,
  wineMinimumAge: 20,
  wineOnlineSalesEnabled: false,
  wineConfigVersion: 1,
  configVersion: 1,
  updatedAt: null,
  socialMedia: DEFAULT_SOCIAL_MEDIA,
  payment: DEFAULT_PAYMENT_SETTINGS
});

const SOCIAL_HOST_ALLOWLIST = Object.freeze({
  facebook: new Set(['facebook.com', 'www.facebook.com', 'm.facebook.com']),
  instagram: new Set(['instagram.com', 'www.instagram.com'])
});

function validateSocialUrl(platform, rawInput) {
  const raw = String(rawInput || '').trim();
  if (!raw) return { valid: false, error: 'URL is required.', url: '' };
  if (/[<>]/.test(raw) || /javascript:|data:|file:|vbscript:/i.test(raw)) {
    return { valid: false, error: 'Unsafe or invalid URL / HTML markup rejected.', url: '' };
  }
  let parsed;
  try {
    parsed = new URL(raw);
  } catch (e) {
    return { valid: false, error: 'Malformed URL.', url: '' };
  }
  if (parsed.protocol !== 'https:') {
    return { valid: false, error: 'Only HTTPS URLs are allowed.', url: '' };
  }
  if (parsed.username || parsed.password) {
    return { valid: false, error: 'URLs with embedded credentials are not allowed.', url: '' };
  }
  const host = parsed.hostname.toLowerCase();
  const allowedHosts = SOCIAL_HOST_ALLOWLIST[platform];
  if (!allowedHosts || !allowedHosts.has(host)) {
    return { valid: false, error: `Invalid ${platform} domain. Use an official ${platform}.com HTTPS URL.`, url: '' };
  }
  const cleanPath = parsed.pathname.replace(/^\/+|\/+$/g, '');
  if (!cleanPath) {
    return { valid: false, error: `URL must point to a specific ${platform} page or profile path.`, url: '' };
  }
  return { valid: true, error: null, url: parsed.href };
}

function normalizeSocialChannel(platform, rawChannel, strictMode) {
  if (!rawChannel || typeof rawChannel !== 'object' || Array.isArray(rawChannel)) {
    return { valid: true, error: null, channel: { enabled: false, url: '' } };
  }
  const enabled = rawChannel.enabled === true;
  const rawUrl = typeof rawChannel.url === 'string' ? rawChannel.url.trim() : '';
  if (!rawUrl) {
    if (enabled && strictMode) {
      return { valid: false, error: `Please enter a valid HTTPS ${platform} URL before enabling it.`, channel: { enabled: false, url: '' } };
    }
    return { valid: true, error: null, channel: { enabled: false, url: '' } };
  }
  const check = validateSocialUrl(platform, rawUrl);
  if (!check.valid) {
    if (strictMode) {
      return { valid: false, error: `${platform}: ${check.error}`, channel: { enabled: false, url: '' } };
    }
    // Fail closed when reading corrupted/invalid stored config
    return { valid: true, error: null, channel: { enabled: false, url: '' } };
  }
  return { valid: true, error: null, channel: { enabled, url: check.url } };
}

function cloneDefaultPaymentSettings() {
  return {
    currency: 'USD',
    integrationEnabled: false,
    methods: {
      creditDebitCard: { enabled: true },
      paypal: { enabled: true },
      stripeCheckout: { enabled: true },
      bankTransfer: { enabled: false }
    },
    bankTransfer: {
      bankName: '',
      accountHolder: '',
      accountNumber: '',
      branch: '',
      swiftCode: '',
      instructions: ''
    },
    updatedAt: null
  };
}

function isBankTransferConfigured(bt) {
  if (!bt || typeof bt !== 'object') return false;
  return Boolean(
    String(bt.bankName || '').trim() &&
    String(bt.accountHolder || '').trim() &&
    String(bt.accountNumber || '').trim()
  );
}

function normalizePaymentSettings(rawPayment, strictPayment) {
  const def = cloneDefaultPaymentSettings();
  if (!rawPayment || typeof rawPayment !== 'object' || Array.isArray(rawPayment)) {
    return { valid: true, error: null, payment: def };
  }
  if (rawPayment.integrationEnabled === true) {
    if (strictPayment) {
      return { valid: false, error: 'Online payment gateway integration cannot be enabled in Prototype mode.', payment: def };
    }
  }
  const rawMethods = (rawPayment.methods && typeof rawPayment.methods === 'object' && !Array.isArray(rawPayment.methods))
    ? rawPayment.methods
    : {};
  const boolOrDef = (obj, fallback) => {
    if (obj && typeof obj === 'object' && typeof obj.enabled === 'boolean') return obj.enabled;
    return fallback;
  };
  const rawBt = (rawPayment.bankTransfer && typeof rawPayment.bankTransfer === 'object' && !Array.isArray(rawPayment.bankTransfer))
    ? rawPayment.bankTransfer
    : {};
  const cleanStr = (v, maxLen) => String(v == null ? '' : v).trim().slice(0, maxLen);
  const bankTransfer = {
    bankName: cleanStr(rawBt.bankName, 120),
    accountHolder: cleanStr(rawBt.accountHolder, 120),
    accountNumber: cleanStr(rawBt.accountNumber, 64),
    branch: cleanStr(rawBt.branch, 120),
    swiftCode: cleanStr(rawBt.swiftCode, 32),
    instructions: cleanStr(rawBt.instructions, 600)
  };
  const updatedAt = typeof rawPayment.updatedAt === 'string' && rawPayment.updatedAt ? rawPayment.updatedAt : null;

  return {
    valid: true,
    error: null,
    payment: {
      currency: 'USD',
      integrationEnabled: false,
      methods: {
        creditDebitCard: { enabled: boolOrDef(rawMethods.creditDebitCard, true) },
        paypal: { enabled: boolOrDef(rawMethods.paypal, true) },
        stripeCheckout: { enabled: boolOrDef(rawMethods.stripeCheckout, true) },
        bankTransfer: { enabled: boolOrDef(rawMethods.bankTransfer, false) }
      },
      bankTransfer,
      updatedAt
    }
  };
}

function validateAndNormalizeSettings(raw, options) {
  const strictMode = Boolean(options && options.strictSocial);
  const strictPayment = Boolean(options && options.strictPayment);
  const cloneDef = () => ({
    ...DEFAULT_SITE_SETTINGS,
    socialMedia: {
      facebook: { enabled: false, url: '' },
      instagram: { enabled: false, url: '' },
      showInNewsletter: true
    },
    payment: cloneDefaultPaymentSettings()
  });
  if (!raw || typeof raw !== 'object' || Array.isArray(raw)) {
    return { valid: false, error: 'Invalid configuration object.', settings: cloneDef() };
  }
  const minAgeNum = Number(raw.wineMinimumAge !== undefined ? raw.wineMinimumAge : 20);
  if (!Number.isInteger(minAgeNum) || minAgeNum < 20 || minAgeNum > 120) {
    return {
      valid: false,
      error: 'Minimum visitor age must be 20 years or older (Thailand Alcoholic Beverage Control Act, Section 29).',
      settings: cloneDef()
    };
  }
  if (raw.wineOnlineSalesEnabled === true) {
    return {
      valid: false,
      error: 'Online wine sales are disabled pending legal and commercial approval.',
      settings: cloneDef()
    };
  }
  const isCi4Runtime = typeof document !== 'undefined'
    && document.documentElement
    && document.documentElement.dataset
    && document.documentElement.dataset.mode === 'ci4';
  const wineEnabled = isCi4Runtime ? false : (raw.wineEnabled === true);
  const wineEventsEnabled = isCi4Runtime ? false : (wineEnabled && raw.wineEventsEnabled === true);
  const wineAgeGateEnabled = wineEnabled ? true : (raw.wineAgeGateEnabled !== false);
  const updatedAt = typeof raw.updatedAt === 'string' && raw.updatedAt ? raw.updatedAt : null;
  const configVersion = Number.isInteger(raw.configVersion) && raw.configVersion > 0 ? raw.configVersion : 1;
  const wineConfigVersion = Number.isInteger(raw.wineConfigVersion) && raw.wineConfigVersion > 0 ? raw.wineConfigVersion : 1;

  const rawSocial = (raw.socialMedia && typeof raw.socialMedia === 'object' && !Array.isArray(raw.socialMedia))
    ? raw.socialMedia
    : {};
  const fbRes = normalizeSocialChannel('facebook', rawSocial.facebook, strictMode);
  if (!fbRes.valid) return { valid: false, error: fbRes.error, settings: cloneDef() };
  const igRes = normalizeSocialChannel('instagram', rawSocial.instagram, strictMode);
  if (!igRes.valid) return { valid: false, error: igRes.error, settings: cloneDef() };
  const showInNewsletter = rawSocial.showInNewsletter !== false;

  const payRes = normalizePaymentSettings(raw.payment, strictPayment);
  if (!payRes.valid) return { valid: false, error: payRes.error, settings: cloneDef() };

  return {
    valid: true,
    error: null,
    settings: {
      wineEnabled,
      wineEventsEnabled,
      wineAgeGateEnabled,
      wineMinimumAge: minAgeNum,
      wineOnlineSalesEnabled: false,
      wineConfigVersion,
      configVersion,
      updatedAt,
      socialMedia: {
        facebook: fbRes.channel,
        instagram: igRes.channel,
        showInNewsletter
      },
      payment: payRes.payment
    }
  };
}

function loadSiteSettings() {
  try {
    const rawStr = localStorage.getItem(THE_SPACE_SETTINGS_KEY);
    if (!rawStr) {
      return {
        ...DEFAULT_SITE_SETTINGS,
        socialMedia: {
          facebook: { enabled: false, url: '' },
          instagram: { enabled: false, url: '' },
          showInNewsletter: true
        },
        payment: cloneDefaultPaymentSettings()
      };
    }
    const parsed = JSON.parse(rawStr);
    const res = validateAndNormalizeSettings(parsed, { strictSocial: false, strictPayment: false });
    return res.valid ? res.settings : validateAndNormalizeSettings(null).settings;
  } catch (e) {
    return validateAndNormalizeSettings(null).settings;
  }
}

function saveSiteSettings(candidate) {
  const prev = loadSiteSettings();
  const mergedCandidate = {
    ...prev,
    ...(candidate && typeof candidate === 'object' ? candidate : {}),
    socialMedia: (candidate && candidate.socialMedia) ? candidate.socialMedia : prev.socialMedia,
    payment: (candidate && candidate.payment) ? candidate.payment : prev.payment
  };
  const res = validateAndNormalizeSettings(mergedCandidate, { strictSocial: true, strictPayment: true });
  if (!res.valid) {
    return { ok: false, error: res.error, settings: prev };
  }
  const wineChanged =
    res.settings.wineEnabled !== prev.wineEnabled ||
    res.settings.wineEventsEnabled !== prev.wineEventsEnabled ||
    Number(res.settings.wineMinimumAge) !== Number(prev.wineMinimumAge);
  const paymentChanged = Boolean(candidate && candidate.payment);
  const nowIso = new Date().toISOString();
  const next = {
    ...res.settings,
    payment: {
      ...res.settings.payment,
      updatedAt: paymentChanged ? nowIso : (prev.payment ? prev.payment.updatedAt : null)
    },
    wineConfigVersion: wineChanged ? ((prev.wineConfigVersion || 1) + 1) : (prev.wineConfigVersion || 1),
    configVersion: (prev.configVersion || 1) + 1,
    updatedAt: nowIso
  };
  try {
    if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
      throw new Error('Simulated storage failure');
    }
    const serialized = JSON.stringify(next);
    localStorage.setItem(THE_SPACE_SETTINGS_KEY, serialized);
    const verify = JSON.parse(localStorage.getItem(THE_SPACE_SETTINGS_KEY) || 'null');
    if (!verify || verify.configVersion !== next.configVersion) {
      return { ok: false, error: 'Storage verification failed.', settings: prev };
    }
    syncRuntimeFeatureState(next);
    return { ok: true, error: null, settings: next };
  } catch (e) {
    return { ok: false, error: 'Unable to persist settings in browser storage.', settings: prev };
  }
}

function resetSiteSettings() {
  try {
    localStorage.removeItem(THE_SPACE_SETTINGS_KEY);
    sessionStorage.removeItem(THE_SPACE_AGE_KEY);
  } catch (e) {}
  const def = loadSiteSettings();
  syncRuntimeFeatureState(def);
  return def;
}

function resetPaymentSettings() {
  const prev = loadSiteSettings();
  const res = saveSiteSettings({
    ...prev,
    payment: cloneDefaultPaymentSettings()
  });
  return res;
}

function getAgeConfigStamp(settings) {
  return `${settings.wineMinimumAge}:${settings.wineConfigVersion || 1}`;
}

function hasValidAgeConfirmation(settings) {
  const s = settings || window.THE_SPACE_FEATURES || DEFAULT_SITE_SETTINGS;
  if (s.wineEnabled !== true) return false;
  try {
    const raw = sessionStorage.getItem(THE_SPACE_AGE_KEY);
    if (!raw) return false;
    const data = JSON.parse(raw);
    return !!(
      data &&
      data.confirmed === true &&
      Number(data.minAge) === Number(s.wineMinimumAge) &&
      data.configStamp === getAgeConfigStamp(s)
    );
  } catch (e) {
    return false;
  }
}

function confirmVisitorAge(settings) {
  const s = settings || window.THE_SPACE_FEATURES || DEFAULT_SITE_SETTINGS;
  try {
    sessionStorage.setItem(THE_SPACE_AGE_KEY, JSON.stringify({
      confirmed: true,
      minAge: s.wineMinimumAge,
      configStamp: getAgeConfigStamp(s)
    }));
  } catch (e) {}
}

function clearVisitorAgeConfirmation() {
  try {
    sessionStorage.removeItem(THE_SPACE_AGE_KEY);
  } catch (e) {}
}

function getEffectiveFeatureState() {
  const settings = loadSiteSettings();
  const wineModeEnabled = settings.wineEnabled === true;
  const ageConfirmed = hasValidAgeConfirmation(settings);
  const showWineContent = wineModeEnabled && ageConfirmed;
  const showWineEvents = showWineContent && settings.wineEventsEnabled === true;
  return {
    settings,
    wineModeEnabled,
    ageConfirmed,
    showWineContent,
    showWineEvents,
    allowWineOnlineSales: false
  };
}

const PAYMENT_METHOD_DEFS = Object.freeze([
  {
    id: 'card',
    settingKey: 'creditDebitCard',
    label: 'Credit / Debit Card',
    description: 'Pay using your credit or debit card.',
    buttonLabel: 'Continue to Card Payment',
    provider: null,
    iconSvg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/><line x1="6" y1="15" x2="10" y2="15"/></svg>'
  },
  {
    id: 'paypal',
    settingKey: 'paypal',
    label: 'PayPal',
    description: 'Continue to PayPal to complete your payment.',
    buttonLabel: 'Continue to PayPal',
    provider: 'paypal',
    iconSvg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 19H4.5L7 5h6.5a4 4 0 0 1 0 8H9.5l-1 6z"/><path d="M10.5 19H8l2-11h5.5a3.5 3.5 0 0 1 0 7h-4l-1 4z"/></svg>'
  },
  {
    id: 'stripe',
    settingKey: 'stripeCheckout',
    label: 'Stripe Checkout',
    description: "Continue to Stripe's hosted checkout.",
    buttonLabel: 'Continue to Stripe',
    provider: 'stripe',
    iconSvg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 10h10"/><path d="M7 14h6"/></svg>'
  },
  {
    id: 'bank_transfer',
    settingKey: 'bankTransfer',
    label: 'Bank Transfer',
    description: 'Direct gallery bank transfer (details confirmed on order).',
    buttonLabel: 'Request Bank Transfer Details',
    provider: 'bank_transfer',
    iconSvg: '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10h18"/><path d="M5 10v8"/><path d="M9 10v8"/><path d="M15 10v8"/><path d="M19 10v8"/><path d="M2 20h20"/><path d="M12 3L2 8h20L12 3z"/></svg>'
  }
]);

function buildPaymentConfigFromSettings(explicitSettings) {
  const s = explicitSettings || loadSiteSettings();
  const p = (s && s.payment) ? s.payment : cloneDefaultPaymentSettings();
  const bt = p.bankTransfer || cloneDefaultPaymentSettings().bankTransfer;
  const btEnabled = Boolean(p.methods && p.methods.bankTransfer && p.methods.bankTransfer.enabled);
  const btConfigured = isBankTransferConfigured(bt);
  return {
    currency: 'USD',
    integrationEnabled: false,
    bankTransfer: btEnabled ? { ...bt, isConfigured: btConfigured } : { ...cloneDefaultPaymentSettings().bankTransfer, isConfigured: false },
    isBankTransferConfigured: btConfigured,
    updatedAt: p.updatedAt || null,
    methods: PAYMENT_METHOD_DEFS.map(def => {
      const enabled = Boolean(p.methods && p.methods[def.settingKey] && p.methods[def.settingKey].enabled);
      return {
        id: def.id,
        settingKey: def.settingKey,
        label: def.label,
        description: def.description,
        buttonLabel: def.buttonLabel,
        enabled,
        provider: def.provider,
        iconSvg: def.iconSvg,
        isConfigured: def.id === 'bank_transfer' ? btConfigured : true
      };
    })
  };
}

function syncRuntimePaymentConfig(explicitSettings) {
  const cfg = buildPaymentConfigFromSettings(explicitSettings);
  window.THE_SPACE_PAYMENT_CONFIG = cfg;
  return cfg;
}

function syncRuntimeFeatureState(explicitSettings) {
  const settings = explicitSettings || loadSiteSettings();
  window.THE_SPACE_FEATURES = {
    wineEnabled: settings.wineEnabled,
    wineEventsEnabled: settings.wineEventsEnabled,
    wineAgeGateEnabled: settings.wineAgeGateEnabled,
    wineMinimumAge: settings.wineMinimumAge,
    wineOnlineSalesEnabled: false
  };
  const wineModeEnabled = settings.wineEnabled === true;
  const ageConfirmed = hasValidAgeConfirmation(settings);
  const showWineContent = wineModeEnabled && ageConfirmed;

  document.documentElement.classList.toggle('wine-nav-visible', wineModeEnabled);
  document.documentElement.classList.toggle('wine-enabled', showWineContent);
  document.documentElement.classList.toggle('wine-disabled', !showWineContent);
  document.documentElement.classList.toggle('wine-content-hidden', !showWineContent);
  syncRuntimePaymentConfig(settings);
  return { settings, wineModeEnabled, ageConfirmed, showWineContent };
}

const FB_SVG_ICON = '<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5H16.7V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.6v3h2.7v8h3.2z"/></svg>';
const IG_SVG_ICON = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>';

function renderNewsletterSocialSection(explicitSettings) {
  if (typeof document !== 'undefined' && document.documentElement && document.documentElement.dataset.mode === 'ci4') return;
  const container = document.getElementById('splashSocialSection');
  if (!container) return;
  if (container.hasAttribute('data-db-social-authoritative') || container.dataset.dbSocialAuthoritative === '1') return;
  const s = explicitSettings || loadSiteSettings();
  const sm = s && s.socialMedia ? s.socialMedia : null;
  if (!sm || sm.showInNewsletter === false) {
    container.style.display = 'none';
    container.innerHTML = '';
    return;
  }

  const buttons = [];
  if (sm.facebook && sm.facebook.enabled && validateSocialUrl('facebook', sm.facebook.url).valid) {
    buttons.push(`<a class="splash-social-btn" href="${escapeHtml(sm.facebook.url)}" target="_blank" rel="noopener noreferrer" aria-label="Visit The Space on Facebook">${FB_SVG_ICON}<span>Facebook</span></a>`);
  }
  if (sm.instagram && sm.instagram.enabled && validateSocialUrl('instagram', sm.instagram.url).valid) {
    buttons.push(`<a class="splash-social-btn" href="${escapeHtml(sm.instagram.url)}" target="_blank" rel="noopener noreferrer" aria-label="Visit The Space on Instagram">${IG_SVG_ICON}<span>Instagram</span></a>`);
  }

  if (!buttons.length) {
    container.style.display = 'none';
    container.innerHTML = '';
    return;
  }

  container.style.display = 'block';
  container.innerHTML = `
    <div class="splash-social-heading">STAY CONNECTED</div>
    <div class="splash-social-actions">${buttons.join('')}</div>
  `;
}

window.THE_SPACE_SETTINGS_SERVICE = {
  STORAGE_KEY: THE_SPACE_SETTINGS_KEY,
  AGE_KEY: THE_SPACE_AGE_KEY,
  DEFAULT_SITE_SETTINGS,
  DEFAULT_PAYMENT_SETTINGS,
  PAYMENT_METHOD_DEFS,
  validateSocialUrl,
  validateAndNormalizeSettings,
  isBankTransferConfigured,
  buildPaymentConfigFromSettings,
  syncRuntimePaymentConfig,
  loadSiteSettings,
  saveSiteSettings,
  resetSiteSettings,
  resetPaymentSettings,
  hasValidAgeConfirmation,
  confirmVisitorAge,
  clearVisitorAgeConfirmation,
  getEffectiveFeatureState,
  syncRuntimeFeatureState,
  renderNewsletterSocialSection
};

syncRuntimeFeatureState();

const isWineFeatureEnabled = () => getEffectiveFeatureState().showWineContent;
const isWineModeEnabled = () => getEffectiveFeatureState().wineModeEnabled;
const isWineEventsEnabled = () => getEffectiveFeatureState().showWineEvents;
const isWineEvent = e => !!(e && (e.type === 'Wine' || /\bwine\b/i.test(e.t || '')));

const $ = id => document.getElementById(id);

// Currency formatting (USD standardized)
const formatUSD = amount => {
  const num = Number(amount);
  if (!Number.isFinite(num)) return '$0.00';
  return new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
    minimumFractionDigits: 2
  }).format(num);
};

const fmt = (p, currency) => {
  if (p === 'TBC' || p === null || p === undefined || p === '') return 'Price on request';
  const num = Number(p);
  if (!Number.isFinite(num) || num < 0) return 'Pending Pricing';
  if (currency && currency !== 'USD') return 'Pending Pricing';
  return formatUSD(num);
};

const isWineCartItem = item => {
  if (!item) return false;
  if (item.type === 'wine' || /^w\d+$/i.test(String(item.id || ''))) return true;
  if (typeof wines !== 'undefined' && Array.isArray(wines) && wines.some(w => w.id === item.id)) return true;
  return false;
};

const fmtCartItem = item => {
  if (isWineCartItem(item)) return 'Wine Sales Disabled';
  if (!item || item.p === 'TBC' || item.p === null || item.p === undefined || item.p === '') return 'Price on request';
  if (typeof item.p !== 'number' && typeof item.p !== 'string') return 'Pending Pricing';
  const num = Number(item.p);
  if (!Number.isFinite(num) || num < 0) return 'Pending Pricing';
  if (item.currency !== 'USD') return 'Pending Pricing';
  return formatUSD(num);
};

const hasUnconfirmedCartPrices = list => (list || []).some(w => {
  if (isWineCartItem(w)) return true;
  if (!w || w.p === 'TBC' || w.p === null || w.p === undefined || w.p === '') return false;
  if (typeof w.p !== 'number' && typeof w.p !== 'string') return true;
  const num = Number(w.p);
  if (!Number.isFinite(num) || num < 0) return true;
  return w.currency !== 'USD';
});

// Navigation between separated pages
function go(p) {
  const routes = {
    'home': galleryUrl('index'),
    'spaces': galleryUrl('spaces'),
    'sansai': galleryUrl('sansai'),
    'wine': galleryUrl('wine'),
    'journal': galleryUrl('journal'),
    'events': galleryUrl('events'),
    'shop': galleryUrl('shop')
  };
  if (p === 'wine') {
    const eff = getEffectiveFeatureState();
    if (!eff.wineModeEnabled) {
      window.location.href = galleryUrl('index');
      return;
    }
    if (!eff.ageConfirmed) {
      openAgeGateModal(() => { window.location.href = galleryUrl('wine'); });
      return;
    }
  }
  if (routes[p]) {
    // If we're already on that page, just scroll to top
    const currentPage = document.documentElement.dataset.page;
    if (currentPage === (p === 'home' ? 'index' : p)) {
      window.scrollTo(0, 0);
    } else {
      window.location.href = routes[p];
    }
  }
}

function openSpace(id) {
  if (id === 'sansai') {
    window.location.href = galleryUrl('sansai');
  } else {
    toast('Space in development');
  }
}

function openPillar(cat) {
  if (cat === 'Wine') {
    const eff = getEffectiveFeatureState();
    if (!eff.wineModeEnabled) {
      window.location.href = galleryUrl('journal');
      return;
    }
    if (!eff.ageConfirmed) {
      openAgeGateModal(() => { window.location.href = galleryUrl('wine'); });
      return;
    }
    window.location.href = galleryUrl('wine');
    return;
  }
  window.location.href = galleryUrl('journal') + '?cat=' + encodeURIComponent(cat);
}

// Sub-navigation for Microsite (Sansai Art Space)
function sub(n, el) {
  document.querySelectorAll('.sub').forEach(s => s.classList.toggle('on', s.id === 's-' + n));
  document.querySelectorAll('.micro-nav a').forEach(a => a.classList.remove('on'));
  if (el) el.classList.add('on');
  window.scrollTo(0, 0);
}

// Card renderers
const jc = p => {
  const slug = p.slug || (window.THE_SPACE_JOURNAL_SERVICE ? window.THE_SPACE_JOURNAL_SERVICE.slugifyTitle(p.titleEn || p.t || p.id) : String(p.id));
  const detailUrl = galleryDetailUrl('journal-detail', slug);
  const cat = p.category || p.c || 'Art';
  const title = p.titleEn || p.t || '';
  const summary = p.summaryEn || p.x || '';
  const coverKey = p.coverKey || p.img || '';
  const fallbackBg = (typeof I !== 'undefined' && coverKey && I[coverKey]) ? I[coverKey] : MISSING_MEDIA_SVG;
  const dateHtml = p.publishedAt ? `<span> · ${escapeHtml(p.publishedAt)}</span>` : '';
  const imgTag = p.coverMediaId
    ? `<img src="${fallbackBg}" data-art-media="${escapeHtml(p.coverMediaId)}" alt="${escapeHtml(p.coverAlt || title)}" style="width:100%;height:100%;object-fit:cover;display:block;">`
    : `<img src="${fallbackBg}" alt="${escapeHtml(p.coverAlt || title)}" style="width:100%;height:100%;object-fit:cover;display:block;">`;
  return `<article class="card journal-card" onclick="window.location.href='${detailUrl}'" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='${detailUrl}';}" tabindex="0" role="link">
    <div class="img" style="overflow:hidden;padding:0;">${imgTag}</div>
    <div class="meta">${escapeHtml(cat)}${dateHtml}</div>
    <h3>${escapeHtml(title)}</h3>
    <p>${escapeHtml(summary)}</p>
    <div style="margin-top:10px;font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--teak);font-weight:500;">Read Article →</div>
  </article>`;
};

function openPost(idOrSlug) {
  const svc = window.THE_SPACE_JOURNAL_SERVICE;
  if (svc) {
    const found = svc.getArticleById(idOrSlug) || svc.getArticleBySlug(idOrSlug, true);
    if (found && found.slug) {
      window.location.href = galleryDetailUrl('journal-detail', found.slug);
      return;
    }
  }
  window.location.href = galleryDetailUrl('journal-detail', idOrSlug || '');
}

function closePost() {
  if ($('post')) $('post').classList.remove('on');
  if ($('journal')) $('journal').classList.add('on');
  window.scrollTo(0, 0);
}

const er = e => {
  if (!isWineEventsEnabled() && isWineEvent(e)) return '';
  const evId = e.id || encodeURIComponent(e.t);
  const videoLink = e.video || 'https://www.youtube.com/shorts/dcVRHSIHUPc';
  return `<div class="ev">
    <div class="d">${e.d}<small>${e.m}</small></div>
    <div>
      <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-bottom:6px;">
        <span class="pill" style="color:var(--teak)">${e.type}</span>
        <span class="pill" style="color:var(--stone)">${e.sp}</span>
        ${e.period ? `<span style="font-size:12px;color:var(--teak);font-weight:500;letter-spacing:.04em;">🗓️ ${e.period}</span>` : ''}
      </div>
      <h3 class="ev-title" tabindex="0" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();window.location.href='${galleryUrl('exhibition-detail')}?id=${evId}';}" onclick="window.location.href='${galleryUrl('exhibition-detail')}?id=${evId}'">${e.t}</h3>
      <p style="font-size:15px;opacity:.8;margin-top:4px;">${e.x}</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
      <a class="btn ghost" href="${videoLink}" target="_blank" rel="noopener noreferrer" style="padding:10px 14px;font-size:11px;color:#8E2B26;border-color:#cfc5b3;" title="Watch Artist Video Story">▶ Video</a>
      <a class="btn ghost" href="${galleryUrl('exhibition-detail')}?id=${evId}" style="padding:10px 18px;font-size:11px;">Details</a>
      <button class="btn" onclick="window.location.href='${galleryUrl('book-event')}?event=' + encodeURIComponent('${e.t.replace(/'/g, "\\'")}')" style="padding:10px 18px;font-size:11px;">Book</button>
    </div>
  </div>`;
};

function escapeHtml(val) {
  return String(val ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}
window.escapeHtml = escapeHtml;

const ac = w => {
  const thStr = String(w.th || '').trim();
  const metaParts = [w.tech, w.s, w.y].map(x => String(x || '').trim()).filter(Boolean);
  const metaStr = metaParts.join(' · ');
  return `<div class="art" tabindex="0" role="button" aria-label="View artwork details: ${escapeHtml(w.t)}" onclick="openArt('${escapeHtml(w.id)}')" onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openArt('${escapeHtml(w.id)}');}"><div class="wall"><img src="${w.img}" ${w.mainMediaId ? `data-art-media="${escapeHtml(w.mainMediaId)}"` : ''} alt="${escapeHtml(w.t)}" loading="lazy" style="width:100%;aspect-ratio:1/1;object-fit:contain;filter:drop-shadow(0 12px 18px rgba(40,25,15,.3))"></div>${w.isDemoSample ? '<span style="display:inline-block;font-size:10px;letter-spacing:.08em;text-transform:uppercase;background:#EDE6D8;color:#4A2E22;padding:2px 6px;border-radius:3px;margin-bottom:4px;">Demo Sample</span>' : ''}<h3>${escapeHtml(w.t)}</h3>${thStr ? `<div style="font-size:14px;color:#6b625b">${escapeHtml(thStr)}</div>` : ''}${w.showArtistCredit && w.artistName ? `<div style="font-size:12px;color:var(--teak);margin-top:2px;">${escapeHtml(w.artistName)}</div>` : ''}${metaStr ? `<div class="meta" style="margin:4px 0">${escapeHtml(metaStr)}</div>` : ''}${w.st === 'Available' ? `<span class="price">${fmt(w.p)}</span>` : `<span class="st">${escapeHtml(w.st)}</span>`}</div>`;
};

// Filter handler
function filt(box, list, key, render, target, cats) {
  if (!$(box) || !$(target)) return;
  let activeList = list;
  if (render === er && !isWineEventsEnabled()) {
    activeList = list.filter(i => !isWineEvent(i));
  } else if (render === jc && !isWineFeatureEnabled()) {
    activeList = list.filter(i => (i.category || i.c) !== 'Wine');
  }
  const uniqueCats = cats
    ? [...cats]
    : ['All', ...new Set(activeList.map(i => (i[key] == null ? '' : String(i[key]).trim())).filter(Boolean))];
  cats = uniqueCats;
  if ((render === er && !isWineEventsEnabled()) || (render === jc && !isWineFeatureEnabled())) {
    cats = cats.filter(c => c !== 'Wine');
  }
  $(box).innerHTML = cats.map((c, i) => `<button class="${i ? '' : 'on'}">${escapeHtml(c)}</button>`).join('');
  $(box).querySelectorAll('button').forEach(b => {
    b.onclick = () => {
      $(box).querySelectorAll('button').forEach(x => x.classList.remove('on'));
      b.classList.add('on');
      const filtered = activeList.filter(i => b.textContent === 'All' || i[key] === b.textContent);
      $(target).innerHTML = filtered.map(render).join('') || '<p class="note">Nothing here yet.</p>';
      if (typeof window.hydrateCatalogMediaImages === 'function') window.hydrateCatalogMediaImages($(target));
    };
  });
  $(target).innerHTML = activeList.length
    ? activeList.map(render).join('')
    : '<p class="note">No articles are currently published in this category.</p>';
  if (typeof window.hydrateCatalogMediaImages === 'function') {
    window.hydrateCatalogMediaImages($(target));
  }
  if (typeof window.hydrateCatalogMediaImages === 'function') window.hydrateCatalogMediaImages($(target));
}

function setF(box, v) {
  if (!$(box)) return;
  [...$(box).querySelectorAll('button')].find(b => b.textContent === v)?.click();
}

const P5 = ['All', 'Art', 'Wine', 'Public Policy', 'Way of Life', 'Health'];

// Persistent Cart System across pages
let cart = [];
try {
  const savedCart = localStorage.getItem('the_space_cart');
  if (savedCart) cart = JSON.parse(savedCart);
} catch (e) {
  cart = [];
}

function saveCart() {
  try {
    localStorage.setItem('the_space_cart', JSON.stringify(cart));
  } catch (e) {}
}

let lastPmTriggerEl = null;
let pmOpenSeq = 0;

function closeArtModal(restoreFocus = true) {
  const pmEl = $('pm');
  if (!pmEl) return;
  closeCurrentArtVideo();
  pmEl.classList.remove('on');
  if (restoreFocus && lastPmTriggerEl && typeof lastPmTriggerEl.focus === 'function' && lastPmTriggerEl.isConnected) {
    try { lastPmTriggerEl.focus({ preventScroll: true }); } catch (e) {}
  }
  lastPmTriggerEl = null;
}
window.closeArtModal = closeArtModal;

function isArtworkCartEligible(w, catalog) {
  if (!w || w.published === false || w.showInShop === false || w.st !== 'Available') return false;
  if (catalog && Array.isArray(catalog.artists)) {
    const artist = catalog.artists.find(a => a.id === w.artistId);
    if (!artist || artist.published === false || artist.archived || artist.showInShop === false) return false;
  }
  return true;
}

window.isArtworkCartEligible = isArtworkCartEligible;

const MISSING_MEDIA_SVG = 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(
  '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400"><rect width="400" height="400" fill="#FAF8F3"/><rect x="16" y="16" width="368" height="368" fill="none" stroke="#DDD5C6" stroke-width="2"/><text x="200" y="195" text-anchor="middle" font-family="Inter,sans-serif" font-size="14" fill="#8C8A85">Image unavailable</text><text x="200" y="218" text-anchor="middle" font-family="Inter,sans-serif" font-size="11" fill="#8C8A85">Media reference not found</text></svg>'
);
window.MISSING_MEDIA_SVG = MISSING_MEDIA_SVG;

function addArtworkToCart(artworkId) {
  const catalog = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
  const allWorks = catalog ? catalog.artworks : (typeof works !== 'undefined' ? works : []);
  const freshWork = allWorks.find(x => x.id === artworkId);
  if (!isArtworkCartEligible(freshWork, catalog)) {
    toast('This artwork is currently unavailable for cart purchase.');
    return false;
  }
  const artistObj = catalog ? catalog.artists.find(a => a.id === freshWork.artistId) : null;
  const artistDisplay = (artistObj && artistObj.name) || freshWork.artistName || 'Narongchai Pratummat';
  const safeImg = (freshWork.img && !String(freshWork.img).startsWith('blob:')) ? freshWork.img : MISSING_MEDIA_SVG;
  if (!cart.some(item => item.id === freshWork.id)) {
    cart.push({
      id: freshWork.id,
      artistId: freshWork.artistId || 'art-narongchai',
      artistName: artistDisplay,
      t: freshWork.t,
      s: freshWork.s,
      p: freshWork.p,
      currency: freshWork.p === 'TBC' ? 'USD' : (freshWork.currency || null),
      img: safeImg
    });
    saveCart();
  }
  upd();
  return true;
}
window.addArtworkToCart = addArtworkToCart;

function openArt(id) {
  const seq = ++pmOpenSeq;
  closeCurrentArtVideo();
  const catalog = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
  const allWorks = catalog ? catalog.artworks : (typeof works !== 'undefined' ? works : []);
  const w = allWorks.find(x => x.id === id);
  const pmEl = $('pm');
  if (!w || !pmEl || w.published === false) return;

  const artistObj = catalog
    ? catalog.artists.find(a => a.id === w.artistId)
    : null;
  if (catalog && (!artistObj || artistObj.published === false || artistObj.archived)) return;

  if (document.activeElement && !pmEl.contains(document.activeElement)) {
    lastPmTriggerEl = document.activeElement;
  }
  pmEl.setAttribute('role', 'dialog');
  pmEl.setAttribute('aria-modal', 'true');
  pmEl.setAttribute('aria-labelledby', 'pmT');

  const artistDisplay = (artistObj && artistObj.name) || w.artistName || 'Narongchai Pratummat';
  const pmEyebrow = document.querySelector('#pm .r .eyebrow');
  if (pmEyebrow) pmEyebrow.textContent = artistDisplay;
  window.currentOpenArtId = w.id;
  window.currentOpenWork = w;

  const pmC = $('pmC');
  if (pmC) {
    pmC.src = w.img;
    pmC.alt = w.t;
    pmC.dataset.artId = w.id;
    pmC.style.cursor = 'zoom-in';
    pmC.title = 'Click to view full screen';
    pmC.onclick = openFullscreenArt;
    if (w.mainMediaId && window.THE_SPACE_MEDIA_DB) {
      window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(w.mainMediaId).then(res => {
        if (seq !== pmOpenSeq || pmC.dataset.artId !== w.id) return;
        const resolvedUrl = (res && res.url) ? res.url : MISSING_MEDIA_SVG;
        pmC.src = resolvedUrl;
        const fsImgEl = $('fs-art-img');
        if (fsImgEl && $('art-fullscreen-modal')?.style.display === 'flex') fsImgEl.src = resolvedUrl;
      }).catch(() => {
        if (seq === pmOpenSeq && pmC.dataset.artId === w.id) pmC.src = MISSING_MEDIA_SVG;
      });
    }
    let extraStrip = $('pmExtraImages');
    if (!extraStrip && pmC.parentNode) {
      extraStrip = document.createElement('div');
      extraStrip.id = 'pmExtraImages';
      extraStrip.style.cssText = 'display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-top:10px;';
      pmC.parentNode.appendChild(extraStrip);
    }
    if (extraStrip) {
      extraStrip.innerHTML = '';
      const pubExtra = (Array.isArray(w.additionalImages) ? w.additionalImages : [])
        .filter(ex => ex && ex.published !== false && ex.mediaId)
        .sort((a, b) => (a.displayOrder || 0) - (b.displayOrder || 0));
      if (pubExtra.length && window.THE_SPACE_MEDIA_DB) {
        const addThumb = (label, srcUrl, mediaId) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.title = label || 'View image';
          btn.style.cssText = 'width:52px;height:52px;padding:2px;border:1px solid #cfc5b3;background:#fff;border-radius:3px;cursor:pointer;';
          const th = document.createElement('img');
          th.style.cssText = 'width:100%;height:100%;object-fit:cover;display:block;';
          th.alt = label || w.t;
          if (srcUrl) th.src = srcUrl;
          btn.appendChild(th);
          btn.onclick = () => { if (th.src) pmC.src = th.src; };
          extraStrip.appendChild(btn);
          if (mediaId) {
            window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(mediaId).then(r => {
              if (seq !== pmOpenSeq || !th.isConnected) return;
              th.src = (r && r.url) ? r.url : MISSING_MEDIA_SVG;
            }).catch(() => {
              if (seq === pmOpenSeq && th.isConnected) th.src = MISSING_MEDIA_SVG;
            });
          }
        };
        addThumb('Main image', w.img, w.mainMediaId || null);
        pubExtra.forEach(ex => addThumb(ex.role || 'Additional image', '', ex.mediaId));
      }
    }
  }

  // Zoom hint under the image (reuse any existing hint to prevent duplicates)
  let zoomHint = $('pmZoomHint');
  if (!zoomHint && pmC && pmC.parentNode) {
    const existingHint = pmC.parentNode.querySelector('[onclick*="openFullscreenArt"]:not(#pmC)');
    if (existingHint) {
      existingHint.id = 'pmZoomHint';
      zoomHint = existingHint;
    } else {
      zoomHint = document.createElement('div');
      zoomHint.id = 'pmZoomHint';
      zoomHint.style.cssText = 'font-size:11px;color:var(--stone);margin-top:10px;text-align:center;cursor:pointer;';
      zoomHint.innerHTML = '🔍 Click image to view full screen';
      zoomHint.onclick = openFullscreenArt;
      pmC.parentNode.appendChild(zoomHint);
    }
  }

  if ($('pmArtist')) $('pmArtist').textContent = artistDisplay;
  $('pmT').textContent = w.t;
  $('pmP').innerHTML = w.st === 'Available' ? fmt(w.p) : `<span class="st">${escapeHtml(w.st || 'Unavailable')}</span>`;
  const artistLinkHtml = (artistObj && artistObj.published && !artistObj.archived)
    ? `<a href="${galleryDetailUrl('artist', artistObj.slug)}" style="color:var(--teak);text-decoration:underline;">${escapeHtml(artistDisplay)}</a>`
    : escapeHtml(artistDisplay);
  const rows = [
    ['Artist', artistLinkHtml, true],
    ['Thai title', w.th],
    ['Theme', w.ser],
    ['Medium', w.tech],
    ['Size', w.s],
    ['Year', w.y],
    ['Location', 'Sansai Art Space'],
    ['Ref.', w.id],
    ['Notes', w.desc]
  ].filter(r => r[1] !== undefined && r[1] !== null && String(r[1]).trim() !== '');
  $('pmTb').innerHTML = rows.map(r => `<tr><td>${escapeHtml(r[0])}</td><td>${r[2] ? r[1] : escapeHtml(r[1])}</td></tr>`).join('');

  const canBuy = isArtworkCartEligible(w, catalog);
  const b = $('pmB');
  if (b) {
    b.style.display = canBuy ? '' : 'none';
    b.disabled = !canBuy;
    b.onclick = () => {
      if (!addArtworkToCart(w.id)) return;
      closeArtModal(false);
      toggleCart(true);
    };
  }

  const enqBtn = $('pmEnquireBtn') || $('pm')?.querySelector('button.ghost');
  if (enqBtn) {
    enqBtn.textContent = w.p === 'TBC' ? 'Enquire about this work' : 'Enquire';
    enqBtn.onclick = () => {
      closeArtModal(false);
      window.location.href = galleryUrl('enquiry') + '?id=' + encodeURIComponent(w.id);
    };
  }

  // Show Watch Video button only when artwork has a strictly validated video URL
  const rawVideo = w.video ? String(w.video).trim() : '';
  const parsedVideo = (rawVideo && window.THE_SPACE_VIDEO_SERVICE)
    ? window.THE_SPACE_VIDEO_SERVICE.parseVideoUrl(rawVideo)
    : { valid: false };
  const hasValidVideo = Boolean(parsedVideo && parsedVideo.valid);
  let videoBtn = $('pmVideoBtn');
  if (!videoBtn && hasValidVideo && enqBtn && enqBtn.parentNode) {
    videoBtn = document.createElement('button');
    videoBtn.id = 'pmVideoBtn';
    videoBtn.type = 'button';
    videoBtn.className = 'btn ghost';
    videoBtn.style.marginLeft = '8px';
    enqBtn.parentNode.insertBefore(videoBtn, enqBtn.nextSibling);
  }
  if (videoBtn) {
    videoBtn.style.display = hasValidVideo ? '' : 'none';
    videoBtn.textContent = '▶ Watch Video';
    videoBtn.setAttribute('aria-expanded', 'false');
    videoBtn.onclick = () => {
      if (!hasValidVideo) return;
      const sec = $('pmVideoSection');
      if (sec && sec.style.display !== 'none' && sec.querySelector('iframe')) {
        closeCurrentArtVideo();
      } else {
        openCurrentArtVideo();
      }
    };
  }

  pmEl.classList.add('on');
  const closeBtn = pmEl.querySelector('.x');
  if (closeBtn && typeof closeBtn.focus === 'function') {
    if (!closeBtn.hasAttribute('tabindex')) closeBtn.setAttribute('tabindex', '0');
    try { closeBtn.focus({ preventScroll: true }); } catch (e) {}
  }
}

function closeCurrentArtVideo() {
  const sec = $('pmVideoSection');
  if (sec) {
    sec.innerHTML = '';
    sec.style.display = 'none';
  }
  const videoBtn = $('pmVideoBtn');
  if (videoBtn) {
    videoBtn.textContent = '▶ Watch Video';
    videoBtn.setAttribute('aria-expanded', 'false');
  }
}
window.closeCurrentArtVideo = closeCurrentArtVideo;

function openCurrentArtVideo() {
  const w = window.currentOpenWork || (typeof works !== 'undefined' ? works.find(x => x.id === window.currentOpenArtId) : null);
  const rawVideo = w && w.video ? String(w.video).trim() : '';
  const parsed = (rawVideo && window.THE_SPACE_VIDEO_SERVICE)
    ? window.THE_SPACE_VIDEO_SERVICE.parseVideoUrl(rawVideo)
    : { valid: false };
  if (!parsed || !parsed.valid) return;

  const pmBox = document.querySelector('#pm .box');
  if (!pmBox) return;
  let sec = $('pmVideoSection');
  if (!sec) {
    sec = document.createElement('div');
    sec.id = 'pmVideoSection';
    sec.className = 'pm-video-section';
    pmBox.appendChild(sec);
  }

  const videoTitle = (w && w.videoTitle) ? String(w.videoTitle).trim() : `${w.t || 'Artwork'} — Video`;
  const frameCls = parsed.isVertical ? 'pm-video-frame-vertical' : 'pm-video-frame-16x9';
  sec.innerHTML = `
    <div class="pm-video-header">
      <div>
        <div class="eyebrow" style="margin-bottom:2px;">Artwork Video · ${escapeHtml(parsed.provider.toUpperCase())}</div>
        <div style="font-weight:500;font-size:15px;color:var(--frame);">${escapeHtml(videoTitle)}</div>
      </div>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a class="btn ghost" href="${escapeHtml(parsed.watchUrl)}" target="_blank" rel="noopener noreferrer" style="padding:8px 12px;font-size:11px;">Open on ${escapeHtml(parsed.provider)} ↗</a>
        <button type="button" class="btn ghost" id="pmVideoCloseInlineBtn" style="padding:8px 12px;font-size:11px;">Hide Video</button>
      </div>
    </div>
    <div class="${frameCls}">
      <iframe src="${escapeHtml(parsed.embedUrl)}" title="${escapeHtml(videoTitle)}" allow="encrypted-media; picture-in-picture" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
    </div>
    <div class="note" id="pmVideoFeedback" style="margin-top:8px;">Player opened. If playback is restricted by the provider or offline environment, use the external link above.</div>
  `;
  sec.style.display = 'block';
  const inlineClose = $('pmVideoCloseInlineBtn');
  if (inlineClose) {
    inlineClose.addEventListener('click', () => closeCurrentArtVideo());
  }
  const videoBtn = $('pmVideoBtn');
  if (videoBtn) {
    videoBtn.textContent = 'Hide Video';
    videoBtn.setAttribute('aria-expanded', 'true');
  }
  try { sec.scrollIntoView({ behavior: 'auto', block: 'start' }); } catch (e) {}
}

// Fullscreen Desktop Lightbox for Artwork
function openFullscreenArt() {
  const w = window.currentOpenWork || works.find(x => x.id === window.currentOpenArtId);
  if (!w) return;

  let fs = $('art-fullscreen-modal');
  if (!fs) {
    fs = document.createElement('div');
    fs.id = 'art-fullscreen-modal';
    fs.style.cssText = 'position:fixed;inset:0;background:rgba(12,12,12,0.96);z-index:99999;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:24px;cursor:zoom-out;backdrop-filter:blur(4px);';
    fs.innerHTML = `
      <span style="position:fixed;top:22px;right:28px;color:#FAF8F3;font-size:38px;cursor:pointer;line-height:1;z-index:100000;opacity:0.85;" onclick="closeFullscreenArt()">&times;</span>
      <img id="fs-art-img" style="max-width:94vw;max-height:84vh;object-fit:contain;filter:drop-shadow(0 18px 40px rgba(0,0,0,0.8));transition:transform .2s ease;">
      <div id="fs-art-caption" style="color:#FAF8F3;margin-top:16px;font-size:14px;letter-spacing:.06em;text-align:center;max-width:820px;line-height:1.5;"></div>
      <div style="margin-top:8px;font-size:12px;color:#8C8A85;">Click anywhere or press ESC to exit full screen</div>
    `;
    fs.onclick = (e) => {
      if (e.target.tagName !== 'A') closeFullscreenArt();
    };
    document.body.appendChild(fs);
  }

  const fsImg = $('fs-art-img');
  const fsCaption = $('fs-art-caption');
  if (fsImg) {
    fsImg.src = $('pmC')?.src || w.img;
    fsImg.alt = w.t;
  }
  if (fsCaption) {
    const artistLabel = w.artistName || 'The Collected Space';
    fsCaption.innerHTML = `<strong>${escapeHtml(w.t)}</strong> (${escapeHtml(w.th || '')}) · <em>${escapeHtml(w.ser || 'Series')}</em> · ${escapeHtml(w.tech || '')} · ${escapeHtml(w.s || '')} · ${escapeHtml(artistLabel)}`;
  }
  fs.style.display = 'flex';
}

function closeFullscreenArt() {
  const fs = $('art-fullscreen-modal');
  if (fs) fs.style.display = 'none';
}

// Press ESC / Tab inside Product Modal
document.addEventListener('keydown', (e) => {
  const pmEl = $('pm');
  const fsEl = $('art-fullscreen-modal');
  if (e.key === 'Tab' && pmEl && pmEl.classList.contains('on') && (!fsEl || fsEl.style.display !== 'flex')) {
    const focusables = [...pmEl.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"]), input:not([disabled]), select:not([disabled])')]
      .filter(el => el.offsetParent !== null || getComputedStyle(el).position === 'fixed');
    if (focusables.length) {
      const first = focusables[0];
      const last = focusables[focusables.length - 1];
      if (e.shiftKey && (!pmEl.contains(document.activeElement) || document.activeElement === first)) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && (!pmEl.contains(document.activeElement) || document.activeElement === last)) {
        e.preventDefault();
        first.focus();
      }
    }
    return;
  }
  if (e.key === 'Escape') {
    const fsEl = $('art-fullscreen-modal');
    if (fsEl && fsEl.style.display === 'flex') {
      closeFullscreenArt();
      return;
    }
    if ($('mobile-nav-drawer')?.classList.contains('on')) {
      toggleMobileNav(false);
    }
    if ($('cart')?.classList.contains('on')) {
      toggleCart(false);
    }
    if ($('pm')?.classList.contains('on')) {
      closeArtModal(true);
    }
    if ($('am')?.classList.contains('on')) {
      $('am').classList.remove('on');
    }
    if ($('splashModal')?.style.display === 'flex' && typeof closeSplashModal === 'function') {
      closeSplashModal();
    }
    if ($('age-gate-modal')?.classList.contains('on')) {
      closeAgeGateModal(false);
    }
  }
});

function getSelectedPaymentMethod() {
  const cfg = window.THE_SPACE_PAYMENT_CONFIG || syncRuntimePaymentConfig();
  const enabled = (cfg.methods || []).filter(m => m.enabled);
  if (!enabled.length) return null;
  try {
    const saved = sessionStorage.getItem('the_space_selected_pm');
    if (saved && enabled.some(m => m.id === saved)) return saved;
  } catch (e) {}
  return enabled[0].id;
}

function setSelectedPaymentMethod(id) {
  try {
    if (!id) {
      sessionStorage.removeItem('the_space_selected_pm');
    } else {
      sessionStorage.setItem('the_space_selected_pm', id);
    }
  } catch (e) {}
}

function renderBankTransferDetailsHtml(cfg) {
  const bt = cfg && cfg.bankTransfer ? cfg.bankTransfer : {};
  const configured = Boolean(bt && bt.isConfigured);
  const rows = [];
  if (configured) {
    rows.push(`<div><strong>Bank:</strong> ${escapeHtml(bt.bankName)}</div>`);
    rows.push(`<div><strong>Account Holder:</strong> ${escapeHtml(bt.accountHolder)}</div>`);
    rows.push(`<div><strong>Account Number:</strong> <code>${escapeHtml(bt.accountNumber)}</code></div>`);
    if (bt.branch) rows.push(`<div><strong>Branch:</strong> ${escapeHtml(bt.branch)}</div>`);
    if (bt.swiftCode) rows.push(`<div><strong>SWIFT / BIC:</strong> <code>${escapeHtml(bt.swiftCode)}</code></div>`);
    if (bt.instructions) rows.push(`<div style="margin-top:6px;"><strong>Instructions:</strong><br>${escapeHtml(bt.instructions).replace(/\n/g, '<br>')}</div>`);
  }
  return `
    <div class="pay-bank-details" data-bank-configured="${configured ? '1' : '0'}">
      <div class="pay-bank-warning">Bank transfer details will be confirmed by the gallery. Please do not transfer funds based on this preview.</div>
      ${configured ? `<div class="pay-bank-fields">${rows.join('')}</div>` : '<div class="pay-bank-pending">Account coordinates are pending confirmation by the gallery team.</div>'}
    </div>
  `;
}

let _syncInvalidatedPm = null;

function renderPaymentMethodCards(container, radioName, onSelect, options) {
  if (!container) return null;
  if (container.hasAttribute('data-db-payment-authoritative')) {
    return null;
  }
  const cfg = syncRuntimePaymentConfig();
  const methods = (cfg.methods || []).filter(m => m.enabled);

  let prevSaved = null;
  try { prevSaved = sessionStorage.getItem('the_space_selected_pm'); } catch (e) {}
  const wasInvalidated = Boolean(
    (prevSaved && !methods.some(m => m.id === prevSaved)) ||
    (_syncInvalidatedPm && !methods.some(m => m.id === _syncInvalidatedPm))
  );

  if (!methods.length) {
    setSelectedPaymentMethod(null);
    container.className = 'pay-cards';
    container.removeAttribute('role');
    container.innerHTML = `
      <div class="pay-notice pay-empty-notice" data-pay-empty="1" role="status" aria-live="polite">
        <div style="font-weight:500;margin-bottom:4px;">Online payment methods are currently unavailable</div>
        <div>Please contact the gallery or submit an enquiry to arrange your acquisition.</div>
        <div style="margin-top:8px;"><a href="${galleryUrl('enquiry')}" style="color:var(--teak);text-decoration:underline;font-weight:500;">Contact Gallery / Enquire →</a></div>
      </div>
    `;
    if (typeof onSelect === 'function') onSelect(null);
    return null;
  }

  let currentId = null;
  if (prevSaved && methods.some(m => m.id === prevSaved)) {
    currentId = prevSaved;
  } else {
    currentId = methods[0].id;
    setSelectedPaymentMethod(currentId);
  }

  const noticeHtml = wasInvalidated
    ? '<div class="pay-notice pay-selection-notice" role="status" aria-live="polite" style="margin-bottom:8px;">Your previously selected payment method is no longer available. Please confirm an available option below.</div>'
    : '';

  container.className = 'pay-cards';
  container.setAttribute('role', 'radiogroup');
  container.setAttribute('aria-label', 'Payment method');
  container.innerHTML = noticeHtml + methods.map(m => `
    <label class="pay-card ${m.id === currentId ? 'selected' : ''}" data-pm="${m.id}">
      <input type="radio" name="${radioName}" value="${m.id}" ${m.id === currentId ? 'checked' : ''}>
      <span class="pay-card-icon" aria-hidden="true">${m.iconSvg || ''}</span>
      <span class="pay-card-body">
        <span class="pay-card-title">${escapeHtml(m.label)}</span>
        <span class="pay-card-desc">${escapeHtml(m.description)}</span>
      </span>
    </label>
  `).join('') + (currentId === 'bank_transfer' && !(options && options.hideBankDetails) ? renderBankTransferDetailsHtml(cfg) : '');

  container.querySelectorAll(`input[name="${radioName}"]`).forEach(input => {
    input.addEventListener('change', () => {
      const val = input.value;
      setSelectedPaymentMethod(val);
      container.querySelectorAll('.pay-card').forEach(card => {
        card.classList.toggle('selected', card.dataset.pm === val);
      });
      const existingDetails = container.querySelector('.pay-bank-details');
      if (existingDetails) existingDetails.remove();
      if (val === 'bank_transfer' && !(options && options.hideBankDetails)) {
        container.insertAdjacentHTML('beforeend', renderBankTransferDetailsHtml(syncRuntimePaymentConfig()));
      }
      if (typeof onSelect === 'function') onSelect(val);
    });
  });

  if (typeof onSelect === 'function') onSelect(currentId);
  return currentId;
}

window.renderBankTransferDetailsHtml = renderBankTransferDetailsHtml;

function initCartPaymentUI() {
  const cartEl = $('cart');
  const coEl = $('co');
  if (!cartEl || !coEl) return;

  // Standardize Total label to Total (USD) + All prices in USD note
  const totEl = $('tot');
  if (totEl && totEl.previousElementSibling) {
    totEl.previousElementSibling.textContent = 'Total (USD)';
  }
  if (!$('cart-usd-note') && totEl && totEl.parentNode) {
    const note = document.createElement('p');
    note.id = 'cart-usd-note';
    note.className = 'pay-currency-note';
    note.textContent = 'All prices in USD';
    totEl.parentNode.insertAdjacentElement('afterend', note);
  }

  // Normalize delivery select options without THB fees
  const delSelect = coEl.querySelector('select.f');
  if (delSelect) {
    delSelect.innerHTML = `
      <option value="0">Collect at Sansai Art Space — $0.00</option>
      <option value="quote">Insured delivery — Quote on confirmation</option>
      <option value="quote">International shipping — Quote on confirmation</option>
    `;
  }

  // Remove deprecated payment elements (#cardF, #qrF) from DOM
  if ($('cardF')) $('cardF').remove();
  if ($('qrF')) $('qrF').remove();

  // Render standardized 3-option Payment Selection Cards in Cart Drawer
  const payBox = coEl.querySelector('.pay, .pay-cards');
  if (payBox) {
    renderPaymentMethodCards(payBox, 'pm', () => {});
  }
}

function resolveCartArtistName(item) {
  if (!item) return '';
  if (window.THE_SPACE_CATALOG_SERVICE) {
    const cat = window.THE_SPACE_CATALOG_SERVICE.getCatalog();
    let aid = item.artistId;
    if (!aid && item.id) {
      const work = (cat.artworks || []).find(a => a.id === item.id);
      if (work) aid = work.artistId;
    }
    if (aid) {
      const artist = (cat.artists || []).find(a => a.id === aid);
      if (artist && artist.name) return artist.name;
    }
  }
  return item.artistName || '';
}
window.resolveCartArtistName = resolveCartArtistName;

function resolveCartItemMediaInfo(item) {
  const fallbackImg = (item && item.img && !String(item.img).startsWith('blob:')) ? item.img : MISSING_MEDIA_SVG;
  if (!item || !item.id || !window.THE_SPACE_CATALOG_SERVICE) {
    return { img: fallbackImg, mainMediaId: null };
  }
  const cat = window.THE_SPACE_CATALOG_SERVICE.getCatalog();
  const work = (cat.artworks || []).find(a => a.id === item.id);
  if (!work) {
    return { img: fallbackImg, mainMediaId: null };
  }
  const resolvedImg = (work.img && !String(work.img).startsWith('blob:')) ? work.img : fallbackImg;
  return {
    img: resolvedImg,
    mainMediaId: work.mainMediaId || null
  };
}
window.resolveCartItemMediaInfo = resolveCartItemMediaInfo;

function upd() {
  if ($('cc')) $('cc').textContent = cart.length;
  if ($('lines')) {
    $('lines').innerHTML = cart.length ? cart.map((w, i) => {
      const aName = resolveCartArtistName(w);
      const media = resolveCartItemMediaInfo(w);
      const sStr = String(w.s || '').trim();
      return `
      <div class="li">
        <img src="${media.img}" ${media.mainMediaId ? `data-art-media="${escapeHtml(media.mainMediaId)}"` : ''} alt="${escapeHtml(w.t)}" style="width:60px;height:60px;object-fit:contain;background:#fff;border:1px solid #e5dfd2;">
        <div>${escapeHtml(w.t)}${aName ? `<br><small style="color:var(--teak)">${escapeHtml(aName)}</small>` : ''}${sStr ? `<br><small style="color:var(--stone)">${escapeHtml(sStr)}</small>` : ''}</div>
        <div>${fmtCartItem(w)}<br><a style="font-size:12px;cursor:pointer;color:var(--teak)" onclick="removeFromCart(${i})">Remove</a></div>
      </div>
    `;
    }).join('') : '<p class="note">Your cart is empty.</p>';
    if (typeof window.hydrateCatalogMediaImages === 'function') {
      window.hydrateCatalogMediaImages($('lines'));
    }
  }
  if ($('tot')) {
    if (cart.length === 0) {
      $('tot').textContent = formatUSD(0);
    } else if (hasUnconfirmedCartPrices(cart)) {
      $('tot').textContent = 'Pending Pricing';
    } else if (cart.some(w => w.p === 'TBC' || w.p === null || w.p === undefined || w.p === '')) {
      $('tot').textContent = 'Price on request';
    } else {
      $('tot').textContent = formatUSD(cart.reduce((a, w) => a + Number(w.p), 0));
    }
  }
  if ($('co')) $('co').style.display = cart.length ? '' : 'none';
}

function removeFromCart(i) {
  cart.splice(i, 1);
  saveCart();
  upd();
}

function toggleCart(o) {
  if (o && $('mobile-nav-drawer')?.classList.contains('on')) {
    toggleMobileNav(false, false);
  }
  if ($('cart')) $('cart').classList.toggle('on', o);
}

let mobileNavInitialized = false;
function toggleMobileNav(open, restoreFocus = true) {
  const drawer = $('mobile-nav-drawer');
  const backdrop = $('mobile-nav-backdrop');
  const toggleBtn = $('mobile-nav-toggle');
  if (!drawer || !backdrop || !toggleBtn) return;

  const isOpen = typeof open === 'boolean' ? open : !drawer.classList.contains('on');
  if (isOpen && $('cart')?.classList.contains('on')) {
    toggleCart(false);
  }

  toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  document.querySelectorAll('header, section.page, footer').forEach(el => {
    if (isOpen) {
      el.setAttribute('aria-hidden', 'true');
      el.inert = true;
    } else {
      el.removeAttribute('aria-hidden');
      el.inert = false;
    }
  });
  if (isOpen) {
    drawer.hidden = false;
    backdrop.hidden = false;
    requestAnimationFrame(() => {
      drawer.classList.add('on');
      backdrop.classList.add('on');
      $('mobile-nav-close')?.focus();
    });
  } else {
    drawer.classList.remove('on');
    backdrop.classList.remove('on');
    setTimeout(() => {
      if (!drawer.classList.contains('on')) {
        drawer.hidden = true;
        backdrop.hidden = true;
      }
    }, 280);
    if (restoreFocus) toggleBtn.focus();
  }
}

function initMobileNav() {
  if (mobileNavInitialized || $('mobile-nav-toggle')) return;
  const headerNav = document.querySelector('header .nav');
  const desktopNav = document.querySelector('header nav');
  const icons = headerNav?.querySelector('.icons');
  if (!headerNav || !desktopNav || !icons) return;
  mobileNavInitialized = true;

  const toggleBtn = document.createElement('button');
  toggleBtn.type = 'button';
  toggleBtn.id = 'mobile-nav-toggle';
  toggleBtn.className = 'nav-toggle';
  toggleBtn.setAttribute('aria-label', 'Open navigation menu');
  toggleBtn.setAttribute('aria-expanded', 'false');
  toggleBtn.setAttribute('aria-controls', 'mobile-nav-drawer');
  toggleBtn.textContent = '☰';
  toggleBtn.addEventListener('click', () => toggleMobileNav());
  icons.appendChild(toggleBtn);

  const backdrop = document.createElement('div');
  backdrop.id = 'mobile-nav-backdrop';
  backdrop.className = 'mobile-nav-backdrop';
  backdrop.hidden = true;
  backdrop.addEventListener('click', () => toggleMobileNav(false));

  const drawer = document.createElement('div');
  drawer.id = 'mobile-nav-drawer';
  drawer.className = 'mobile-nav-drawer';
  drawer.setAttribute('role', 'dialog');
  drawer.setAttribute('aria-modal', 'true');
  drawer.setAttribute('aria-label', 'Site navigation');
  drawer.hidden = true;

  const head = document.createElement('div');
  head.className = 'mobile-nav-head';
  const headerLogoSrc = document.querySelector('header .site-logo')?.getAttribute('src') || 'assets/brand/mainlogo-web.png';
  const drawerLogo = document.createElement('img');
  drawerLogo.className = 'site-logo site-logo-drawer';
  drawerLogo.src = headerLogoSrc;
  drawerLogo.alt = 'The Collected Space — Art and Way of Life';
  head.appendChild(drawerLogo);
  const closeBtn = document.createElement('button');
  closeBtn.type = 'button';
  closeBtn.id = 'mobile-nav-close';
  closeBtn.className = 'mobile-nav-close';
  closeBtn.setAttribute('aria-label', 'Close navigation menu');
  closeBtn.textContent = '×';
  closeBtn.addEventListener('click', () => toggleMobileNav(false));
  head.appendChild(closeBtn);

  const linksWrap = document.createElement('div');
  linksWrap.className = 'mobile-nav-links';
  desktopNav.querySelectorAll('a').forEach(link => {
    const cloned = link.cloneNode(true);
    cloned.addEventListener('click', () => toggleMobileNav(false, false));
    linksWrap.appendChild(cloned);
  });

  const secondary = document.createElement('div');
  secondary.className = 'mobile-nav-secondary';
  secondary.innerHTML = `
    <button type="button" class="btn" style="width:100%;" onclick="toggleMobileNav(false, false); toggleCart(true);">Cart</button>
  `;

  drawer.appendChild(head);
  drawer.appendChild(linksWrap);
  drawer.appendChild(secondary);
  document.body.appendChild(backdrop);
  document.body.appendChild(drawer);
}

function openAcct() {
  if ($('am')) $('am').classList.add('on');
}

function atab(n, el) {
  document.querySelectorAll('.at').forEach((d, i) => d.style.display = i === n ? '' : 'none');
  document.querySelectorAll('.tabs b').forEach(b => b.classList.remove('on'));
  if (el) el.classList.add('on');
}

function pmode() {
  const checked = document.querySelector('input[name="pm"]:checked');
  if (checked) setSelectedPaymentMethod(checked.value);
}

function toast(m) {
  const t = $('toast');
  if (!t) return;
  t.textContent = m;
  t.style.display = 'block';
  clearTimeout(t._);
  t._ = setTimeout(() => t.style.display = 'none', 2800);
}

let ageGateCallbacks = { onConfirm: null, onDecline: null, triggerEl: null };

function closeAgeGateModal(confirmed) {
  const modal = $('age-gate-modal');
  if (!modal) return;
  modal.classList.remove('on');
  document.querySelectorAll('header, section.page, footer').forEach(el => {
    if (el.id !== 'age-gate-modal') {
      el.removeAttribute('aria-hidden');
      el.inert = false;
    }
  });
  if (!confirmed) {
    if (typeof ageGateCallbacks.onDecline === 'function') {
      const cb = ageGateCallbacks.onDecline;
      ageGateCallbacks.onDecline = null;
      cb();
    } else if (ageGateCallbacks.triggerEl && typeof ageGateCallbacks.triggerEl.focus === 'function') {
      ageGateCallbacks.triggerEl.focus();
    }
  }
}

function openAgeGateModal(onConfirm, onDecline) {
  const eff = getEffectiveFeatureState();
  if (!eff.wineModeEnabled) return;
  const minAge = eff.settings.wineMinimumAge || 20;

  if ($('mobile-nav-drawer')?.classList.contains('on')) toggleMobileNav(false, false);
  if ($('cart')?.classList.contains('on')) toggleCart(false);
  if ($('splashModal')?.style.display === 'flex' && typeof closeSplashModal === 'function') closeSplashModal();

  ageGateCallbacks = {
    onConfirm: onConfirm || null,
    onDecline: onDecline || null,
    triggerEl: document.activeElement
  };

  let modal = $('age-gate-modal');
  if (!modal) {
    modal = document.createElement('div');
    modal.id = 'age-gate-modal';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-labelledby', 'age-gate-title');
    modal.innerHTML = `
      <div class="age-gate-card">
        <div class="eyebrow">The Space · Responsible Hosting</div>
        <h2 id="age-gate-title">Age verification</h2>
        <p style="font-size:15px;color:#4a433e;margin-bottom:10px;">This section contains content related to alcoholic beverages.</p>
        <p id="age-gate-question" style="font-size:16px;font-weight:500;color:var(--frame);">Are you ${minAge} years of age or older?</p>
        <div class="age-gate-actions">
          <button type="button" class="btn" id="age-gate-yes">YES, I AM ${minAge} OR OLDER</button>
          <button type="button" class="btn ghost" id="age-gate-no">NO, RETURN TO THE SPACE</button>
        </div>
        <p class="note" style="margin:0;">Please enjoy responsibly.</p>
      </div>`;
    modal.addEventListener('click', (e) => {
      if (e.target === modal) closeAgeGateModal(false);
    });
    document.body.appendChild(modal);
  } else {
    $('age-gate-question').textContent = `Are you ${minAge} years of age or older?`;
    $('age-gate-yes').textContent = `YES, I AM ${minAge} OR OLDER`;
  }

  $('age-gate-yes').onclick = () => {
    confirmVisitorAge(eff.settings);
    syncRuntimeFeatureState(eff.settings);
    closeAgeGateModal(true);
    if (typeof ageGateCallbacks.onConfirm === 'function') {
      const cb = ageGateCallbacks.onConfirm;
      ageGateCallbacks.onConfirm = null;
      cb();
    } else {
      applyGlobalWineVisibility();
    }
  };
  $('age-gate-no').onclick = () => closeAgeGateModal(false);

  document.querySelectorAll('header, section.page, footer').forEach(el => {
    el.setAttribute('aria-hidden', 'true');
    el.inert = true;
  });
  modal.classList.add('on');
  setTimeout(() => $('age-gate-yes')?.focus(), 20);
}

function applyGlobalWineVisibility() {
  const { settings, wineModeEnabled, ageConfirmed, showWineContent, showWineEvents } = getEffectiveFeatureState();
  syncRuntimeFeatureState(settings);
  const currentPage = document.documentElement.dataset.page;

  document.querySelectorAll('a[href]').forEach(link => {
    if (link.href !== galleryUrl('wine')) return;
    if (!link.dataset.wineBound) {
      link.dataset.wineBound = '1';
      link.addEventListener('click', (e) => {
        const eff = getEffectiveFeatureState();
        if (!eff.wineModeEnabled) {
          e.preventDefault();
          window.location.href = galleryUrl('index');
        } else if (!eff.ageConfirmed) {
          e.preventDefault();
          openAgeGateModal(() => { window.location.href = galleryUrl('wine'); });
        }
      });
    }
  });

  if (currentPage === 'index' || currentPage === '') {
    document.title = showWineContent
      ? 'The Space — Art · Wine · Policy · Way of Life · Health'
      : 'The Space — Art · Policy · Way of Life · Health';
    const heroP = document.querySelector('#home .hero p');
    if (heroP) {
      if (!heroP.dataset.wineText) heroP.dataset.wineText = heroP.textContent;
      heroP.textContent = showWineContent
        ? heroP.dataset.wineText
        : 'Where art meets public policy, the way we live, and health. A growing network of places, each with its own theme, beginning in Sansai, Chiang Mai.';
    }
    const pillarsEl = $('pillars');
    if (pillarsEl && typeof pillars !== 'undefined') {
      const wrap = pillarsEl.parentElement;
      const eyebrow = wrap?.querySelector('.eyebrow');
      const h2 = wrap?.querySelector('h2');
      if (eyebrow) eyebrow.textContent = showWineContent ? 'Five threads' : 'Four threads';
      if (h2) h2.textContent = showWineContent ? 'One project, five conversations' : 'One project, four conversations';
      const visiblePillars = showWineContent ? pillars : pillars.filter(p => p[0] !== 'Wine');
      pillarsEl.innerHTML = visiblePillars.map((p, i) => `
        <div class="pillar" onclick="openPillar('${p[0]}')">
          <div class="n">0${i + 1}</div>
          <h3>${p[0]}</h3>
          <p>${p[1]}</p>
        </div>
      `).join('');
    }
    if ($('homeJ')) {
      const visiblePosts = window.THE_SPACE_JOURNAL_SERVICE
        ? window.THE_SPACE_JOURNAL_SERVICE.getHomepageArticles(3)
        : (typeof posts !== 'undefined' ? (showWineContent ? posts : posts.filter(p => p.c !== 'Wine')).slice(0, 3) : []);
      $('homeJ').innerHTML = visiblePosts.length
        ? visiblePosts.map(jc).join('')
        : '<p class="note">Journal stories are currently being prepared.</p>';
      if (typeof window.hydrateCatalogMediaImages === 'function') {
        window.hydrateCatalogMediaImages($('homeJ'));
      }
    }
    if ($('homeE') && typeof events !== 'undefined') {
      const visibleEvents = showWineEvents ? events : events.filter(e => !isWineEvent(e));
      $('homeE').innerHTML = visibleEvents.slice(0, 3).map(er).join('');
    }
  }

  if (currentPage === 'spaces' && $('spaceList')) {
    $('spaceList').querySelectorAll('.space').forEach(card => {
      if (/Wine & the table|Space No\. 02/i.test(card.textContent)) {
        card.style.display = showWineContent ? '' : 'none';
      }
    });
  }

  if (currentPage === 'register-interest') {
    document.querySelectorAll('option[value*="Wine"]').forEach(opt => {
      opt.hidden = !showWineContent;
      opt.disabled = !showWineContent;
    });
    const metaEl = document.querySelector('#register .meta, .meta');
    if (metaEl && /Wine/i.test(metaEl.textContent)) {
      if (!metaEl.dataset.wineText) metaEl.dataset.wineText = metaEl.textContent;
      metaEl.textContent = showWineContent ? metaEl.dataset.wineText : 'The Table · Urban Project Spaces';
    }
    const leadEl = document.querySelector('.lead');
    if (leadEl && /natural wine/i.test(leadEl.textContent)) {
      if (!leadEl.dataset.wineText) leadEl.dataset.wineText = leadEl.textContent;
      leadEl.textContent = showWineContent
        ? leadEl.dataset.wineText
        : 'The Space is developing new physical venues across Thailand, each exploring architectural living, dialogues, and health.';
    }
  }

  if (currentPage === 'journal') {
    const jTitle = document.querySelector('#journal h2');
    if (jTitle) {
      jTitle.textContent = 'Art and way of life';
    }
    if ($('jF')) {
      const jList = window.THE_SPACE_JOURNAL_SERVICE
        ? window.THE_SPACE_JOURNAL_SERVICE.getPublishedArticles()
        : (typeof posts !== 'undefined' ? posts : []);
      filt('jF', jList, 'category', jc, 'jList', P5);
    }
  }

  if (currentPage === 'events' && $('eF') && typeof events !== 'undefined') {
    filt('eF', events, 'type', er, 'eList', P5);
  }

  if (currentPage === 'book-visit') {
    document.querySelectorAll('td').forEach(td => {
      if (/Wine Bar/i.test(td.textContent)) {
        if (!td.dataset.wineText) td.dataset.wineText = td.textContent;
        td.textContent = showWineContent ? td.dataset.wineText : 'Galleries, Garden Pavilion, Parking';
      }
    });
  }

  if (currentPage === 'book-event') {
    const notes = $('book-notes');
    if (notes) {
      if (!notes.dataset.winePh) notes.dataset.winePh = notes.placeholder;
      notes.placeholder = showWineEvents ? notes.dataset.winePh : 'e.g. Accessibility assistance or seating preference';
    }
  }

  if (showWineContent && (currentPage === 'wine' || currentPage === 'wine-detail')) {
    if (!$('wine-sales-locked-banner')) {
      const targetSec = document.querySelector('section.page.on .wrap, section.page.on .vnm-container, section.page.on');
      if (targetSec) {
        const banner = document.createElement('div');
        banner.id = 'wine-sales-locked-banner';
        banner.className = 'pay-notice';
        banner.style.marginBottom = '20px';
        banner.textContent = 'Development Preview: Online wine sales are disabled pending legal and commercial approval.';
        targetSec.prepend(banner);
      }
    }
    const lockWineBtn = (btn) => {
      btn.disabled = true;
      btn.style.opacity = '0.55';
      btn.style.cursor = 'not-allowed';
      btn.textContent = 'Online Wine Sales Disabled';
      btn.onclick = (e) => {
        e.preventDefault();
        toast('Online wine sales are disabled pending legal and commercial approval.');
      };
    };
    document.querySelectorAll('#addToCartBtn, button[onclick*="addWineToCart"]').forEach(lockWineBtn);
    if (typeof window.addWineToCart === 'function' && !window.addWineToCart._locked) {
      window.addWineToCart = () => toast('Online wine sales are disabled pending legal and commercial approval.');
      window.addWineToCart._locked = true;
    }
    if (typeof window.handleAddWineToCart === 'function' && !window.handleAddWineToCart._locked) {
      window.handleAddWineToCart = () => toast('Online wine sales are disabled pending legal and commercial approval.');
      window.handleAddWineToCart._locked = true;
    }
  }
}

window.addEventListener('storage', (e) => {
  if (e.key === THE_SPACE_SETTINGS_KEY || e.key === THE_SPACE_AGE_KEY) {
    const state = syncRuntimeFeatureState();
    applyGlobalWineVisibility();
    if (typeof renderNewsletterSocialSection === 'function') {
      renderNewsletterSocialSection();
    }
    if (e.key === THE_SPACE_SETTINGS_KEY) {
      let prevPm = null;
      try { prevPm = sessionStorage.getItem('the_space_selected_pm'); } catch (err) {}
      _syncInvalidatedPm = prevPm;
      try {
        initCartPaymentUI();
        window.dispatchEvent(new CustomEvent('thespace:settings-updated', { detail: state }));
      } finally {
        _syncInvalidatedPm = null;
      }
    }
  }
});

// Common auto-initialization when page loads
document.addEventListener('DOMContentLoaded', () => {
  initMobileNav();
  initCartPaymentUI();
  upd();
  if (typeof renderNewsletterSocialSection === 'function') {
    renderNewsletterSocialSection();
  }

  const { settings, wineModeEnabled, ageConfirmed, showWineContent, showWineEvents } = getEffectiveFeatureState();
  const currentPage = document.documentElement.dataset.page;
  const showSuspendedNotice = (eyebrow, title, body, primaryHref, primaryText) => {
    document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = 'none'; });
    if ($('wineModal')) $('wineModal').style.display = 'none';
    if ($('wine-suspended-notice')) $('wine-suspended-notice').remove();
    const notice = document.createElement('section');
    notice.className = 'page on';
    notice.id = 'wine-suspended-notice';
    notice.innerHTML = `
      <div class="wrap" style="max-width:780px;text-align:center;">
        <div class="eyebrow">${eyebrow}</div>
        <h2>${title}</h2>
        <p class="lead" style="margin:0 auto 28px;">${body}</p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
          <a class="btn" href="${primaryHref}">${primaryText}</a>
          <a class="btn ghost" href="${galleryUrl('index')}">Return to The Space</a>
        </div>
      </div>`;
    const headerEl = document.querySelector('header');
    if (headerEl && headerEl.parentNode) {
      headerEl.parentNode.insertBefore(notice, headerEl.nextSibling);
    }
  };

  const params = new URLSearchParams(window.location.search);

  if (currentPage === 'wine' || currentPage === 'wine-detail') {
    if (!wineModeEnabled) {
      showSuspendedNotice(
        'The Space · Cultural Network',
        'Wine Mode Temporarily Disabled',
        'Our Wine Cellar and wine content are currently disabled. Please explore our exhibitions, spaces, and art shop.',
        galleryUrl('shop'),
        'Explore Art Shop'
      );
    } else if (!ageConfirmed) {
      document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = 'none'; });
      openAgeGateModal(
        () => {
          document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = ''; });
          applyGlobalWineVisibility();
        },
        () => { window.location.href = galleryUrl('index'); }
      );
    }
  }

  if (currentPage === 'journal') {
    const catParam = params.get('cat') || '';
    const postParam = parseInt(params.get('post') || '0', 10);
    const isWinePost = postParam && typeof posts !== 'undefined' && posts.some(p => p.id === postParam && p.c === 'Wine');
    if (/^wine$/i.test(catParam) || isWinePost) {
      if (!wineModeEnabled) {
        showSuspendedNotice('Journal · The Space', 'Wine Articles Temporarily Unavailable', 'Wine-related journal content is currently disabled.', galleryUrl('journal'), 'View All Journal Articles');
      } else if (!ageConfirmed) {
        if ($('journal')) $('journal').style.display = 'none';
        if ($('post')) $('post').style.display = 'none';
        openAgeGateModal(
          () => {
            if ($('journal')) $('journal').style.display = '';
            if ($('post')) $('post').style.display = '';
            applyGlobalWineVisibility();
          },
          () => { window.location.href = galleryUrl('journal'); }
        );
      }
    }
  }

  if (currentPage === 'register-interest' && /Space No\. 02|Wine/i.test(params.get('project') || '')) {
    if (!wineModeEnabled) {
      showSuspendedNotice('Spaces · The Space', 'Space No. 02 Temporarily Unavailable', 'Wine & the table registration is currently disabled.', galleryUrl('spaces'), 'View Available Spaces');
    } else if (!ageConfirmed) {
      document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = 'none'; });
      openAgeGateModal(
        () => {
          document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = ''; });
          applyGlobalWineVisibility();
        },
        () => { window.location.href = galleryUrl('spaces'); }
      );
    }
  }

  if (currentPage === 'book-event') {
    const evParam = params.get('event') || '';
    const matchedEv = (typeof events !== 'undefined' && Array.isArray(events))
      ? events.find(e => e.t.toLowerCase().includes(evParam.toLowerCase()))
      : null;
    if (evParam && (/\bwine\b/i.test(evParam) || (matchedEv && isWineEvent(matchedEv)))) {
      if (!wineModeEnabled || !settings.wineEventsEnabled) {
        showSuspendedNotice(
          'Programme · Event Booking',
          'Wine Tasting Events Temporarily Suspended',
          'Reservations for wine tasting events are currently disabled. Please explore our upcoming art exhibitions and dialogues.',
          galleryUrl('events'),
          'View Available Events'
        );
      } else if (!ageConfirmed) {
        document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = 'none'; });
        openAgeGateModal(
          () => {
            document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = ''; });
            applyGlobalWineVisibility();
          },
          () => { window.location.href = galleryUrl('events'); }
        );
      }
    } else if (!showWineEvents) {
      setTimeout(() => {
        const sel = $('book-ev-select');
        if (!sel || typeof events === 'undefined') return;
        Array.from(sel.options).forEach(opt => {
          const ev = events[Number(opt.value)];
          if (isWineEvent(ev)) opt.remove();
        });
        if (sel.options.length > 0 && typeof syncEventSelection === 'function') {
          syncEventSelection(sel.value);
        }
      }, 0);
    }
  } else if (currentPage === 'exhibition-detail') {
    const idParam = params.get('id') || '';
    const matchedEv = (typeof events !== 'undefined' && Array.isArray(events))
      ? events.find(e => e.id === idParam || e.t === idParam)
      : null;
    if (matchedEv && isWineEvent(matchedEv)) {
      if (!wineModeEnabled || !settings.wineEventsEnabled) {
        showSuspendedNotice(
          'Programme · Event Details',
          'Wine Tasting Event Temporarily Suspended',
          'This wine tasting event is currently unavailable. Please explore our other exhibitions and cultural programmes.',
          galleryUrl('events'),
          'View Available Events'
        );
      } else if (!ageConfirmed) {
        document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = 'none'; });
        openAgeGateModal(
          () => {
            document.querySelectorAll('section.page.on').forEach(sec => { sec.style.display = ''; });
            applyGlobalWineVisibility();
          },
          () => { window.location.href = galleryUrl('events'); }
        );
      }
    }
  }

  applyGlobalWineVisibility();

  if ($('sList') && $('sF') && typeof window.initAdaptiveShop === 'function') {
    window.initAdaptiveShop();
  }

  // Attach Place order button in cart drawer
  const coBtn = $('co')?.querySelector('button.btn');
  if (coBtn) {
    coBtn.onclick = () => {
      if (!cart || cart.length === 0) {
        toast('Your cart is empty');
        return;
      }
      window.location.href = galleryUrl('checkout');
    };
  }
});

// ==========================================================================
// Shared Catalogue Data Service (SG-ART-01: Multi-Artist, Artworks & Exhibitions)
// ==========================================================================
(function initSharedCatalogService() {
  const CATALOG_KEY = 'THE_SPACE_CATALOG_V1';

  function makeDemoSvg(code, title, accentHex) {
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600"><rect width="600" height="600" fill="#F3EFE6"/><rect x="40" y="40" width="520" height="520" fill="none" stroke="${accentHex}" stroke-width="4"/><circle cx="300" cy="260" r="110" fill="${accentHex}" fill-opacity="0.18" stroke="${accentHex}" stroke-width="3"/><text x="300" y="255" text-anchor="middle" font-family="Georgia,serif" font-size="28" fill="#4A2E22">${code}</text><text x="300" y="290" text-anchor="middle" font-family="sans-serif" font-size="14" letter-spacing="3" fill="#8C8A85">DEMO SAMPLE</text><text x="300" y="450" text-anchor="middle" font-family="Georgia,serif" font-size="20" fill="#4A2E22">${title}</text></svg>`;
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  }

  function slugifyArtist(name, fallbackId) {
    const s = String(name || '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    return s || String(fallbackId || 'artist');
  }

  const DEFAULT_ARTISTS = [
    {
      id: 'art-narongchai',
      slug: 'narongchai-pratummat',
      name: 'Narongchai Pratummat',
      nameTh: 'นรงค์ชัย ประทุมมาตย์',
      artistNameTh: 'นรงค์ชัย ประทุมมาตย์',
      artistAlias: '',
      specialty: 'Contemporary Painting · Oil & Mixed Media',
      nationality: '',
      basedIn: '',
      artisticStyle: '',
      bio: 'Resident artist at Space No. 01: Sansai Art Space, Chiang Mai.',
      shortBiographyEn: '',
      shortBiographyTh: '',
      biographyEn: '',
      biographyTh: '',
      artistStatementEn: '',
      artistStatementTh: '',
      portraitMediaId: null,
      portraitAltEn: '',
      portraitAltTh: '',
      portraitCredit: '',
      photoGallery: [],
      videoLinks: [],
      educationHistory: [],
      exhibitionHistory: [],
      awards: [],
      socialLinks: { website: '', instagram: '', facebook: '' },
      featured: false,
      displayOrder: 1,
      updatedAt: '',
      archived: false,
      isDemoSample: false,
      published: true,
      showInShop: true,
      currentlyExhibiting: true
    },
    {
      id: 'art-demo-02',
      slug: 'demo-artist-02',
      name: 'Demo Artist 02',
      nameTh: 'ศิลปินสาธิต 02',
      artistNameTh: 'ศิลปินสาธิต 02',
      artistAlias: '',
      specialty: 'Ceramic & Mineral Pigment',
      nationality: '',
      basedIn: 'Chiang Mai, Thailand',
      artisticStyle: 'Contemporary Ceramic & Earthen Relief',
      bio: 'Visiting artist exploring northern clay textures and earthen glazes (Demo Sample).',
      shortBiographyEn: 'Sample profile for Demo Artist 02 exploring northern stoneware and mineral pigments.',
      shortBiographyTh: 'ประวัติตัวอย่างของศิลปินสาธิต 02 ผู้สร้างสรรค์งานเซรามิกและสีแร่ธรรมชาติ',
      biographyEn: '',
      biographyTh: '',
      artistStatementEn: 'Sample artist statement: working with local earth, ash glazes, and quiet tactile forms.',
      artistStatementTh: '',
      portraitMediaId: null,
      portraitAltEn: '',
      portraitAltTh: '',
      portraitCredit: '',
      photoGallery: [],
      videoLinks: [],
      educationHistory: [],
      exhibitionHistory: [],
      awards: [],
      socialLinks: { website: '', instagram: '', facebook: '' },
      featured: false,
      displayOrder: 2,
      updatedAt: '',
      archived: false,
      isDemoSample: true,
      published: false,
      showInShop: false,
      currentlyExhibiting: false
    },
    {
      id: 'art-demo-03',
      slug: 'demo-artist-03',
      name: 'Demo Artist 03',
      nameTh: 'ศิลปินสาธิต 03',
      artistNameTh: 'ศิลปินสาธิต 03',
      artistAlias: '',
      specialty: 'Architectural Ink & Textile',
      nationality: '',
      basedIn: 'Chiang Mai, Thailand',
      artisticStyle: 'Minimalist Ink & Natural Indigo',
      bio: 'Visiting artist focusing on Lanna timber geometry and natural indigo (Demo Sample).',
      shortBiographyEn: 'Sample profile for Demo Artist 03 focusing on architectural ink lines and natural indigo textiles.',
      shortBiographyTh: 'ประวัติตัวอย่างของศิลปินสาธิต 03 ผู้ศึกษาเส้นสายสถาปัตยกรรมล้านนาและผ้าย้อมครามธรรมชาติ',
      biographyEn: '',
      biographyTh: '',
      artistStatementEn: 'Sample artist statement: translating timber proportions and handwoven rhythm onto paper and cloth.',
      artistStatementTh: '',
      portraitMediaId: null,
      portraitAltEn: '',
      portraitAltTh: '',
      portraitCredit: '',
      photoGallery: [],
      videoLinks: [],
      educationHistory: [],
      exhibitionHistory: [],
      awards: [],
      socialLinks: { website: '', instagram: '', facebook: '' },
      featured: false,
      displayOrder: 3,
      updatedAt: '',
      archived: false,
      isDemoSample: true,
      published: false,
      showInShop: false,
      currentlyExhibiting: false
    }
  ];

  const DEFAULT_DEMO_WORKS = [
    {
      id: 'DA2-01',
      artistId: 'art-demo-02',
      artistName: 'Demo Artist 02',
      t: 'Earthen Vessel Study I (Sample)',
      th: 'การศึกษาภาชนะดินเผา I (ตัวอย่าง)',
      ser: 'Material & Form',
      tech: 'Stoneware & natural ash glaze',
      s: '42 × 36 cm',
      y: '2026',
      p: 'TBC',
      st: 'Available',
      published: true,
      showInShop: true,
      isDemoSample: true,
      img: makeDemoSvg('DA2-01', 'Demo Artist 02 · Sample I', '#9C4A24')
    },
    {
      id: 'DA2-02',
      artistId: 'art-demo-02',
      artistName: 'Demo Artist 02',
      t: 'Mineral Ochre Relief II (Sample)',
      th: 'นูนต่ำแร่สีดิน II (ตัวอย่าง)',
      ser: 'Material & Form',
      tech: 'Mineral pigment on terracotta',
      s: '50 × 50 cm',
      y: '2026',
      p: 'TBC',
      st: 'Available',
      published: true,
      showInShop: true,
      isDemoSample: true,
      img: makeDemoSvg('DA2-02', 'Demo Artist 02 · Sample II', '#8E2B26')
    },
    {
      id: 'DA3-01',
      artistId: 'art-demo-03',
      artistName: 'Demo Artist 03',
      t: 'Timber Horizon I (Sample)',
      th: 'เส้นขอบฟ้าไม้สัก I (ตัวอย่าง)',
      ser: 'Lanna Geometry',
      tech: 'Ink and indigo on Saa paper',
      s: '60 × 80 cm',
      y: '2026',
      p: 'TBC',
      st: 'Available',
      published: true,
      showInShop: true,
      isDemoSample: true,
      img: makeDemoSvg('DA3-01', 'Demo Artist 03 · Sample I', '#4E6B3A')
    },
    {
      id: 'DA3-02',
      artistId: 'art-demo-03',
      artistName: 'Demo Artist 03',
      t: 'Indigo Loom Study II (Sample)',
      th: 'การศึกษาหูกทอคราม II (ตัวอย่าง)',
      ser: 'Lanna Geometry',
      tech: 'Natural indigo & woven cotton',
      s: '70 × 90 cm',
      y: '2026',
      p: 'TBC',
      st: 'Available',
      published: true,
      showInShop: true,
      isDemoSample: true,
      img: makeDemoSvg('DA3-02', 'Demo Artist 03 · Sample II', '#4A2E22')
    }
  ];

  const DEFAULT_EXHIBITIONS = [
    {
      id: 'EXH-01',
      title: 'Stillness at Sansai',
      titleTh: 'ความสงบ ณ สันทราย',
      artistId: 'art-narongchai',
      artistName: 'Narongchai Pratummat',
      venue: 'Space No. 01: Sansai Art Space',
      dates: 'Current Exhibition',
      artworkIds: ['NP-01', 'NP-02', 'NP-03', 'NP-04', 'NP-05', 'NP-06', 'NP-07', 'NP-08', 'NP-09', 'NP-10', 'NP-11', 'NP-12', 'NP-13'],
      published: true,
      currentlyExhibiting: true
    },
    {
      id: 'EXH-02',
      title: 'Material & Form (Demo Preview)',
      titleTh: 'รูปทรงและวัตถุธาตุ (ตัวอย่าง)',
      artistId: 'art-demo-02',
      artistName: 'Demo Artist 02',
      venue: 'Space No. 01: Sansai Art Space',
      dates: 'Upcoming Programme',
      artworkIds: ['DA2-01'],
      published: false,
      currentlyExhibiting: false
    }
  ];

  function getStoredState() {
    try {
      const raw = localStorage.getItem(CATALOG_KEY);
      if (!raw) return null;
      const parsed = JSON.parse(raw);
      return parsed && typeof parsed === 'object' ? parsed : null;
    } catch (e) {
      return null;
    }
  }

  function makeNeutralArtworkSvg(code, title) {
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="600" height="600" viewBox="0 0 600 600"><rect width="600" height="600" fill="#FAF8F3"/><rect x="36" y="36" width="528" height="528" fill="none" stroke="#d9d0bf" stroke-width="2"/><text x="300" y="290" text-anchor="middle" font-family="Georgia,serif" font-size="22" fill="#8C8A85">${escapeHtml(String(code || 'ARTWORK'))}</text><text x="300" y="325" text-anchor="middle" font-family="sans-serif" font-size="13" fill="#8C8A85">${escapeHtml(String(title || 'No image uploaded'))}</text></svg>`;
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  }

  function resolveImg(item) {
    if (item.img) return item.img;
    if (typeof I !== 'undefined' && item.imgKey && I[item.imgKey]) return I[item.imgKey];
    return makeNeutralArtworkSvg(item.id, item.t);
  }

  function buildCatalog() {
    const stored = getStoredState();

    function normalizeArtistRecord(a, idx) {
      const def = DEFAULT_ARTISTS.find(d => d.id === a.id) || {};
      const nameTh = a.artistNameTh !== undefined ? a.artistNameTh : (a.nameTh !== undefined ? a.nameTh : (def.artistNameTh || ''));
      return {
        ...def,
        ...a,
        slug: a.slug || slugifyArtist(a.name, a.id),
        nameTh,
        artistNameTh: nameTh,
        artistAlias: a.artistAlias || '',
        nationality: a.nationality || '',
        basedIn: a.basedIn !== undefined ? a.basedIn : (def.basedIn || ''),
        artisticStyle: a.artisticStyle !== undefined ? a.artisticStyle : (def.artisticStyle || ''),
        shortBiographyEn: a.shortBiographyEn !== undefined ? a.shortBiographyEn : (def.shortBiographyEn || ''),
        shortBiographyTh: a.shortBiographyTh !== undefined ? a.shortBiographyTh : (def.shortBiographyTh || ''),
        biographyEn: a.biographyEn || '',
        biographyTh: a.biographyTh || '',
        artistStatementEn: a.artistStatementEn !== undefined ? a.artistStatementEn : (def.artistStatementEn || ''),
        artistStatementTh: a.artistStatementTh || '',
        portraitMediaId: a.portraitMediaId || null,
        portraitAltEn: a.portraitAltEn || '',
        portraitAltTh: a.portraitAltTh || '',
        portraitCredit: a.portraitCredit || '',
        photoGallery: normalizeGalleryOrder(Array.isArray(a.photoGallery) ? a.photoGallery : []),
        videoLinks: Array.isArray(a.videoLinks) ? a.videoLinks : [],
        educationHistory: Array.isArray(a.educationHistory) ? a.educationHistory : [],
        exhibitionHistory: Array.isArray(a.exhibitionHistory) ? a.exhibitionHistory : [],
        awards: Array.isArray(a.awards) ? a.awards : [],
        socialLinks: (a.socialLinks && typeof a.socialLinks === 'object')
          ? { website: a.socialLinks.website || '', instagram: a.socialLinks.instagram || '', facebook: a.socialLinks.facebook || '' }
          : { website: '', instagram: '', facebook: '' },
        featured: Boolean(a.featured),
        displayOrder: Number.isFinite(Number(a.displayOrder)) ? Number(a.displayOrder) : (idx + 1),
        updatedAt: a.updatedAt || '',
        archived: Boolean(a.archived),
        isDemoSample: a.isDemoSample !== undefined ? Boolean(a.isDemoSample) : Boolean(def.isDemoSample),
        published: Boolean(a.published),
        showInShop: a.showInShop !== false,
        currentlyExhibiting: Boolean(a.currentlyExhibiting)
      };
    }

    const LEGACY_SANSAI_MAP = {
      'Resident artist at Space No. 01: San Sai Art Space, Chiang Mai.': 'Resident artist at Space No. 01: Sansai Art Space, Chiang Mai.',
      'Stillness at San Sai': 'Stillness at Sansai',
      'Space No. 01: San Sai Art Space': 'Space No. 01: Sansai Art Space',
      'San Sai Art Space': 'Sansai Art Space'
    };


    function normalizeSansaiDisplay(val) {
      if (typeof val !== 'string' || !val) return val;
      return Object.prototype.hasOwnProperty.call(LEGACY_SANSAI_MAP, val)
        ? LEGACY_SANSAI_MAP[val]
        : val;
    }

    // Artists
    const artists = (stored && Array.isArray(stored.artists) && stored.artists.length > 0)
      ? stored.artists.map((a, idx) => {
          const norm = normalizeArtistRecord(a, idx);
          if (norm.bio) norm.bio = normalizeSansaiDisplay(norm.bio);
          return norm;
        })
      : DEFAULT_ARTISTS.map((a, idx) => normalizeArtistRecord(a, idx));

    const artistMap = new Map(artists.map(a => [a.id, a]));

    // Base works from data.js (preserve NP-01..NP-13 & Base64 images intact)
    const baseWorks = (typeof works !== 'undefined' && Array.isArray(works))
      ? works.map(w => ({
          ...w,
          artistId: w.artistId || 'art-narongchai',
          artistName: (artistMap.get(w.artistId || 'art-narongchai') || {}).name || 'Narongchai Pratummat',
          published: true,
          showInShop: true
        }))
      : [];

    const extraSeed = DEFAULT_DEMO_WORKS.map(w => ({
      ...w,
      artistName: (artistMap.get(w.artistId) || {}).name || w.artistName,
      img: resolveImg(w)
    }));

    const overrides = (stored && stored.artworkOverrides && typeof stored.artworkOverrides === 'object')
      ? stored.artworkOverrides
      : {};
    const customArtworks = (stored && Array.isArray(stored.customArtworks))
      ? stored.customArtworks.map(w => ({
          ...w,
          artistName: (artistMap.get(w.artistId) || {}).name || w.artistName || 'The Space Artist',
          img: resolveImg(w)
        }))
      : [];

    const mergedWorks = [...baseWorks, ...extraSeed, ...customArtworks].map(w => {
      const ov = overrides[w.id];
      const merged = ov ? { ...w, ...ov, img: ov.img || w.img } : { ...w };
      const artist = artistMap.get(merged.artistId);
      if (artist) merged.artistName = artist.name;
      return merged;
    });

    const exhibitions = (stored && Array.isArray(stored.exhibitions) && stored.exhibitions.length > 0)
      ? stored.exhibitions.map(ex => ({
          ...ex,
          title: normalizeSansaiDisplay(ex.title),
          venue: normalizeSansaiDisplay(ex.venue),
          artistName: (artistMap.get(ex.artistId) || {}).name || ex.artistName || ''
        }))
      : DEFAULT_EXHIBITIONS.map(ex => ({ ...ex }));

    // Derive artist currentlyExhibiting from published & active exhibitions
    const exhibitingWorkIds = new Set();
    exhibitions.forEach(ex => {
      if (ex.published && ex.currentlyExhibiting && Array.isArray(ex.artworkIds)) {
        ex.artworkIds.forEach(id => exhibitingWorkIds.add(id));
      }
    });
    const exhibitingArtistIds = new Set();
    mergedWorks.forEach(w => {
      if (exhibitingWorkIds.has(w.id)) exhibitingArtistIds.add(w.artistId);
    });
    artists.forEach(a => {
      a.slug = a.slug || slugifyArtist(a.name, a.id);
      a.currentlyExhibiting = exhibitingArtistIds.has(a.id);
    });

    return {
      version: 1,
      artists,
      artworks: mergedWorks,
      exhibitions
    };
  }

  function saveState(next) {
    const tx = window.THE_SPACE_TX_COORDINATOR;
    if (!tx || typeof tx.getActiveOpId !== 'function' || !tx.getActiveOpId()) {
      throw new Error('LOCK OWNERSHIP REQUIRED: Direct Catalogue write rejected without active coordinator lock ownership.');
    }
    if (tx.getRecoveryStatus().recoveryRequired) {
      const err = new Error('RECOVERY REQUIRED: Unresolved transaction recovery state exists. Resolve or restore backup before modifying Catalogue.');
      err.recoveryRequired = true;
      throw err;
    }
    const stored = getStoredState() || {};
    const payload = {
      version: 1,
      revision: (Number(stored.revision) || 0) + 1,
      updatedAt: new Date().toISOString(),
      artists: Array.isArray(next.artists) ? next.artists : (stored.artists || DEFAULT_ARTISTS),
      artworkOverrides: next.artworkOverrides !== undefined ? next.artworkOverrides : (stored.artworkOverrides || {}),
      customArtworks: next.customArtworks !== undefined ? next.customArtworks : (stored.customArtworks || []),
      exhibitions: Array.isArray(next.exhibitions) ? next.exhibitions : (stored.exhibitions || DEFAULT_EXHIBITIONS)
    };
    payload._lastTxOpId = tx.getActiveOpId();
    localStorage.setItem(CATALOG_KEY, JSON.stringify(payload));
    return buildCatalog();
  }

  function getPublishedArtists(catalog) {
    const cat = catalog || buildCatalog();
    return cat.artists.filter(a => a.published && !a.archived);
  }

  function getEligibleShopArtists(catalog) {
    const cat = catalog || buildCatalog();
    const artistIdsWithShopWorks = new Set(
      cat.artworks
        .filter(w => w.published !== false && w.showInShop !== false)
        .map(w => w.artistId)
    );
    return cat.artists.filter(a => a.published && !a.archived && a.showInShop && artistIdsWithShopWorks.has(a.id));
  }

  function getActiveExhibitingIds(cat) {
    const ids = new Set();
    (cat.exhibitions || []).forEach(ex => {
      if (ex.published && ex.currentlyExhibiting && Array.isArray(ex.artworkIds)) {
        ex.artworkIds.forEach(id => ids.add(id));
      }
    });
    return ids;
  }

  function getShopArtworks(catalog, artistIdFilter, exhibitingOnly) {
    const cat = catalog || buildCatalog();
    const eligibleIds = new Set(getEligibleShopArtists(cat).map(a => a.id));
    const exhibitingIds = exhibitingOnly ? getActiveExhibitingIds(cat) : null;
    return cat.artworks.filter(w => {
      if (w.published === false || w.showInShop === false) return false;
      if (!eligibleIds.has(w.artistId)) return false;
      if (artistIdFilter && artistIdFilter !== 'all' && w.artistId !== artistIdFilter) return false;
      if (exhibitingIds && !exhibitingIds.has(w.id)) return false;
      return true;
    });
  }

  function normalizeGalleryOrder(list) {
    if (!Array.isArray(list) || !list.length) return [];
    return list
      .map((item, idx) => {
        const rawOrd = Number(item && item.displayOrder);
        const validOrd = Number.isFinite(rawOrd) && rawOrd >= 1 ? Math.floor(rawOrd) : Number.MAX_SAFE_INTEGER;
        return { item, validOrd, idx };
      })
      .sort((a, b) => (a.validOrd !== b.validOrd ? a.validOrd - b.validOrd : a.idx - b.idx))
      .map((entry, idx) => ({
        ...entry.item,
        displayOrder: idx + 1
      }));
  }

  function moveGalleryItem(list, imageId, dir) {
    const normalized = normalizeGalleryOrder(list);
    const idx = normalized.findIndex(x => x.imageId === imageId);
    const swap = idx + dir;
    if (idx < 0 || swap < 0 || swap >= normalized.length) return normalized;
    const copy = normalized.slice();
    [copy[idx], copy[swap]] = [copy[swap], copy[idx]];
    return copy.map((item, i) => ({ ...item, displayOrder: i + 1 }));
  }

  function setGalleryItemOrder(list, imageId, targetOrder) {
    const normalized = normalizeGalleryOrder(list);
    const idx = normalized.findIndex(x => x.imageId === imageId);
    if (idx < 0) return normalized;
    const parsed = Math.round(Number(targetOrder) || 1);
    const clampedIdx = Math.max(0, Math.min(normalized.length - 1, parsed - 1));
    const copy = normalized.slice();
    const [moved] = copy.splice(idx, 1);
    copy.splice(clampedIdx, 0, moved);
    return copy.map((item, i) => ({ ...item, displayOrder: i + 1 }));
  }

  window.THE_SPACE_GALLERY_UTILS = {
    normalizeGalleryOrder,
    moveGalleryItem,
    setGalleryItemOrder
  };

  async function runCatalogTx(operationType, fn) {
    const tx = window.THE_SPACE_TX_COORDINATOR;
    if (!tx || typeof tx.runCoordinatedTransaction !== 'function') {
      throw new Error('Transaction coordinator unavailable.');
    }
    return await tx.runCoordinatedTransaction({
      operationType,
      keys: [CATALOG_KEY],
      execute: fn
    });
  }

  window.THE_SPACE_CATALOG_SERVICE = {
    STORAGE_KEY: CATALOG_KEY,
    slugifyArtist,
    getCatalog: buildCatalog,
    getArtists: () => buildCatalog().artists,
    getPublishedArtists,
    getArtistBySlugOrId: (slugOrId) => {
      const target = String(slugOrId || '').trim().toLowerCase();
      if (!target) return null;
      return buildCatalog().artists.find(a => (a.slug || '').toLowerCase() === target || a.id.toLowerCase() === target) || null;
    },
    getArtworks: () => buildCatalog().artworks,
    getExhibitions: () => buildCatalog().exhibitions,
    getEligibleShopArtists,
    getShopArtworks,
    saveArtists: (artists) => runCatalogTx('catalog_save_artists', () => {
      if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
        throw new Error('Simulated storage failure');
      }
      return saveState({ artists });
    }),
    saveExhibitions: (exhibitions) => runCatalogTx('catalog_save_exhibitions', () => {
      if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
        throw new Error('Simulated storage failure');
      }
      return saveState({ exhibitions });
    }),
    updateArtworkMeta: (id, patch) => {
      const exec = () => {
        if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
          throw new Error('Simulated storage failure');
        }
        const stored = getStoredState() || {};
        const overrides = { ...(stored.artworkOverrides || {}) };
        overrides[id] = { ...(overrides[id] || {}), ...patch };
        return saveState({ artworkOverrides: overrides });
      };
      const tx = window.THE_SPACE_TX_COORDINATOR;
      if (tx && typeof tx.getActiveOpId === 'function' && tx.getActiveOpId()) {
        return exec();
      }
      return runCatalogTx('catalog_update_artwork', exec);
    },
    addCustomArtwork: (art) => runCatalogTx('catalog_add_artwork', () => {
      if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
        throw new Error('Simulated storage failure');
      }
      const stored = getStoredState() || {};
      const customArtworks = [...(stored.customArtworks || []), { ...art }];
      return saveState({ customArtworks });
    }),
    resetCatalog: () => runCatalogTx('catalog_reset', () => {
      const tx = window.THE_SPACE_TX_COORDINATOR;
      if (tx && tx.getRecoveryStatus().recoveryRequired) {
        const err = new Error('RECOVERY REQUIRED: Unresolved transaction recovery state exists. Resolve or restore backup before resetting Catalogue.');
        err.recoveryRequired = true;
        throw err;
      }
      localStorage.removeItem(CATALOG_KEY);
      return buildCatalog();
    })
  };

  let activeShopArtistId = 'all';
  let activeExhibitingOnly = false;
  let initialUrlArtistApplied = false;
  let urlArtistNotice = '';

  window.initAdaptiveShop = function initAdaptiveShop() {
    const sListEl = $('sList');
    const sFEl = $('sF');
    if (!sListEl || !sFEl) return;

    const catalog = buildCatalog();
    const eligibleArtists = getEligibleShopArtists(catalog);
    const artistSelectorEl = $('shop-artist-selector');
    const artistProfileEl = $('shop-artist-profile');
    const exhToggleEl = $('shop-exhibiting-toggle');
    const headingEl = $('shop-heading');

    if (!initialUrlArtistApplied) {
      initialUrlArtistApplied = true;
      urlArtistNotice = '';
      try {
        const artistParam = new URLSearchParams(window.location.search).get('artist');
        if (artistParam) {
          const slugTarget = artistParam.trim().toLowerCase();
          const matchedEligible = eligibleArtists.find(a =>
            (a.slug || '').toLowerCase() === slugTarget || a.id.toLowerCase() === slugTarget
          );
          if (matchedEligible) {
            activeShopArtistId = matchedEligible.id;
          } else {
            urlArtistNotice = 'The requested artist profile is currently unavailable. Showing published gallery works.';
          }
        }
      } catch (e) {}
    }

    if (exhToggleEl) {
      exhToggleEl.checked = activeExhibitingOnly;
      exhToggleEl.onchange = () => {
        activeExhibitingOnly = exhToggleEl.checked;
        window.initAdaptiveShop();
      };
    }

    const renderProfile = (artistObj, noticeMsg) => {
      if (!artistProfileEl) return;
      if (noticeMsg) {
        artistProfileEl.style.display = 'block';
        artistProfileEl.innerHTML = `<span style="color:#8E2B26;font-weight:500;">${escapeHtml(noticeMsg)}</span>`;
        return;
      }
      if (!artistObj) {
        artistProfileEl.style.display = 'none';
        artistProfileEl.innerHTML = '';
        return;
      }
      artistProfileEl.style.display = 'block';
      artistProfileEl.innerHTML = `<strong>${escapeHtml(artistObj.name)}</strong>${artistObj.specialty ? ' · ' + escapeHtml(artistObj.specialty) : ''}${artistObj.bio ? '<div style="margin-top:4px;color:#6b625b;">' + escapeHtml(artistObj.bio) + '</div>' : ''}`;
    };

    const updateShopCopyright = (worksList) => {
      const noteEl = $('shop-copyright-note');
      if (!noteEl) return;
      const list = Array.isArray(worksList) ? worksList : [];
      if (!list.length) {
        noteEl.textContent = 'Image credits are provided where available.';
        return;
      }
      const credits = list.map(w => {
        if (w.copyright) return String(w.copyright).trim();
        if (w.imageCredit) return String(w.imageCredit).trim();
        if (/^NP-\d+$/i.test(String(w.id || '')) && w.artistId === 'art-narongchai') {
          return 'Images © Narongchai Pratummat.';
        }
        return '';
      });
      const first = credits[0];
      const allConfirmedSame = Boolean(first) && credits.every(c => c === first);
      noteEl.textContent = allConfirmedSame ? first : 'Image credits are provided where available.';
    };

    if (eligibleArtists.length <= 1) {
      activeShopArtistId = eligibleArtists[0] ? eligibleArtists[0].id : 'all';
      if (artistSelectorEl) {
        artistSelectorEl.style.display = 'none';
        artistSelectorEl.innerHTML = '';
      }
      if (headingEl) {
        const singleName = eligibleArtists[0] ? eligibleArtists[0].name : 'Narongchai Pratummat';
        headingEl.textContent = `Works by ${singleName}`;
      }
      const singleArtist = eligibleArtists[0] || null;
      const shopAboutEl = $('shop-artist-about-link');
      if (shopAboutEl) {
        if (singleArtist && singleArtist.published && !singleArtist.archived) {
          shopAboutEl.style.display = 'inline-block';
          shopAboutEl.href = `${galleryDetailUrl('artist', singleArtist.slug)}`;
          shopAboutEl.textContent = `About ${singleArtist.name} →`;
        } else {
          shopAboutEl.style.display = 'none';
        }
      }
      renderProfile(urlArtistNotice ? null : (new URLSearchParams(window.location.search).get('artist') ? singleArtist : null), urlArtistNotice);
      const shopWorks = getShopArtworks(catalog, activeShopArtistId, activeExhibitingOnly);
      updateShopCopyright(shopWorks);
      const prevSeries = $('sF')?.querySelector('button.on')?.textContent || 'All';
      filt('sF', shopWorks, 'ser', ac, 'sList');
      if (prevSeries !== 'All') setF('sF', prevSeries);
      return;
    }

    // Multi-artist mode (>= 2 eligible artists)
    if (activeShopArtistId !== 'all' && !eligibleArtists.some(a => a.id === activeShopArtistId)) {
      activeShopArtistId = 'all';
    }
    if (artistSelectorEl) {
      artistSelectorEl.style.display = 'flex';
      artistSelectorEl.innerHTML = [
        `<button type="button" class="${activeShopArtistId === 'all' ? 'on' : ''}" data-artist-id="all">All Artists (${eligibleArtists.length})</button>`,
        ...eligibleArtists.map(a =>
          `<button type="button" class="${activeShopArtistId === a.id ? 'on' : ''}" data-artist-id="${escapeHtml(a.id)}">${escapeHtml(a.name)}</button>`
        )
      ].join('');
      artistSelectorEl.querySelectorAll('button[data-artist-id]').forEach(btn => {
        btn.addEventListener('click', () => {
          urlArtistNotice = '';
          activeShopArtistId = btn.getAttribute('data-artist-id') || 'all';
          window.initAdaptiveShop();
        });
      });
    }
    const selectedArtistObj = activeShopArtistId === 'all' ? null : eligibleArtists.find(a => a.id === activeShopArtistId);
    const shopAboutEl = $('shop-artist-about-link');
    if (shopAboutEl) {
      if (selectedArtistObj) {
        shopAboutEl.style.display = 'inline-block';
        shopAboutEl.href = `${galleryDetailUrl('artist', selectedArtistObj.slug)}`;
        shopAboutEl.textContent = `About ${selectedArtistObj.name} →`;
      } else {
        shopAboutEl.style.display = 'none';
      }
    }
    renderProfile(selectedArtistObj, urlArtistNotice);
    if (headingEl) {
      if (activeShopArtistId === 'all') {
        headingEl.textContent = 'Curated Artworks';
      } else {
        headingEl.textContent = selectedArtistObj ? `Works by ${selectedArtistObj.name}` : 'Curated Artworks';
      }
    }
    const prevSeries = $('sF')?.querySelector('button.on')?.textContent || 'All';
    const filteredWorks = getShopArtworks(catalog, activeShopArtistId, activeExhibitingOnly)
      .map(w => ({ ...w, showArtistCredit: activeShopArtistId === 'all' }));
    updateShopCopyright(filteredWorks);
    filt('sF', filteredWorks, 'ser', ac, 'sList');
    if (prevSeries !== 'All') setF('sF', prevSeries);
  };

  window.addEventListener('storage', (e) => {
    if (e.key === CATALOG_KEY && $('sList') && $('sF') && typeof window.initAdaptiveShop === 'function') {
      window.initAdaptiveShop();
    }
  });
})();

// ==========================================================================
// Artist Media Storage (IndexedDB: THE_SPACE_MEDIA_DB / artist_media)
// ==========================================================================
(function initArtistMediaAndVideo() {
  const DB_NAME = 'THE_SPACE_MEDIA_DB';
  const DB_VERSION = 1;
  const STORE_NAME = 'artist_media';
  const MAX_BYTES = 5 * 1024 * 1024; // 5 MB
  const ALLOWED_MIMES = new Set(['image/jpeg', 'image/png', 'image/webp']);
  const ALLOWED_EXTS = new Set(['.jpg', '.jpeg', '.png', '.webp']);
  const activeObjectUrls = new Set();

  function sanitizeFileName(name) {
    return String(name || 'image').replace(/[^a-zA-Z0-9._-]/g, '_').slice(0, 80);
  }

  function validateImageFile(file) {
    if (!file) return Promise.reject(new Error('No file selected.'));
    const mime = String(file.type || '').toLowerCase();
    const lowerName = String(file.name || '').toLowerCase();
    const dotIdx = lowerName.lastIndexOf('.');
    const ext = dotIdx >= 0 ? lowerName.slice(dotIdx) : '';

    if (!ALLOWED_MIMES.has(mime) || !ALLOWED_EXTS.has(ext)) {
      return Promise.reject(new Error('Unsupported file type. Only JPEG, PNG, and WebP images are allowed.'));
    }
    if (file.size <= 0 || file.size > MAX_BYTES) {
      return Promise.reject(new Error('Image exceeds the 5 MB size limit.'));
    }

    return new Promise((resolve, reject) => {
      const objUrl = URL.createObjectURL(file);
      const img = new Image();
      img.onload = () => {
        URL.revokeObjectURL(objUrl);
        if (img.naturalWidth <= 0 || img.naturalHeight <= 0) {
          reject(new Error('Invalid or corrupted image dimensions.'));
          return;
        }
        resolve({ width: img.naturalWidth, height: img.naturalHeight });
      };
      img.onerror = () => {
        URL.revokeObjectURL(objUrl);
        reject(new Error('File could not be decoded as a valid image.'));
      };
      img.src = objUrl;
    });
  }

  function openDb() {
    return new Promise((resolve, reject) => {
      if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
        reject(new Error('Simulated IndexedDB storage failure.'));
        return;
      }
      if (typeof indexedDB === 'undefined') {
        reject(new Error('IndexedDB is unavailable in this browser.'));
        return;
      }
      const req = indexedDB.open(DB_NAME, DB_VERSION);
      req.onupgradeneeded = (e) => {
        const db = e.target.result;
        if (!db.objectStoreNames.contains(STORE_NAME)) {
          const store = db.createObjectStore(STORE_NAME, { keyPath: 'mediaId' });
          store.createIndex('artistId', 'artistId', { unique: false });
        }
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error || new Error('Failed to open media database.'));
    });
  }

  async function saveMedia(artistId, file) {
    await validateImageFile(file);
    const db = await openDb();
    const mediaId = 'med-' + Date.now() + '-' + Math.random().toString(36).slice(2, 7);
    const record = {
      mediaId,
      artistId: String(artistId || 'unknown'),
      fileName: sanitizeFileName(file.name),
      mimeType: String(file.type).toLowerCase(),
      fileSize: file.size,
      imageBlob: file,
      createdAt: new Date().toISOString()
    };
    return new Promise((resolve, reject) => {
      try {
        const tx = db.transaction(STORE_NAME, 'readwrite');
        tx.objectStore(STORE_NAME).put(record);
        tx.oncomplete = () => {
          db.close();
          resolve({
            mediaId: record.mediaId,
            fileName: record.fileName,
            mimeType: record.mimeType,
            fileSize: record.fileSize,
            createdAt: record.createdAt
          });
        };
        tx.onerror = () => {
          db.close();
          reject(tx.error || new Error('Failed to store image in IndexedDB.'));
        };
      } catch (err) {
        db.close();
        reject(err);
      }
    });
  }

  async function getMediaRecord(mediaId) {
    if (!mediaId) return null;
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction(STORE_NAME, 'readonly');
      const req = tx.objectStore(STORE_NAME).get(mediaId);
      req.onsuccess = () => {
        db.close();
        resolve(req.result || null);
      };
      req.onerror = () => {
        db.close();
        reject(req.error || new Error('Failed to read media record.'));
      };
    });
  }

  async function getMediaBlobUrl(mediaId) {
    const rec = await getMediaRecord(mediaId);
    if (!rec || !rec.imageBlob) return null;
    const url = URL.createObjectURL(rec.imageBlob);
    activeObjectUrls.add(url);
    return { url, record: rec };
  }

  function revokeUrl(url) {
    if (url && activeObjectUrls.has(url)) {
      URL.revokeObjectURL(url);
      activeObjectUrls.delete(url);
    }
  }

  function isMediaReferenced(mediaId, catalog, journalArticles) {
    if (!mediaId) return false;
    if (catalog) {
      const inArtists = Array.isArray(catalog.artists) && catalog.artists.some(a =>
        a.portraitMediaId === mediaId ||
        (Array.isArray(a.photoGallery) && a.photoGallery.some(g => g && g.mediaId === mediaId))
      );
      if (inArtists) return true;
      const inArtworks = Array.isArray(catalog.artworks) && catalog.artworks.some(w =>
        w.mainMediaId === mediaId ||
        (Array.isArray(w.additionalMediaIds) && w.additionalMediaIds.includes(mediaId)) ||
        (Array.isArray(w.additionalImages) && w.additionalImages.some(img => img && img.mediaId === mediaId))
      );
      if (inArtworks) return true;
    }
    const articles = Array.isArray(journalArticles)
      ? journalArticles
      : (window.THE_SPACE_JOURNAL_SERVICE ? window.THE_SPACE_JOURNAL_SERVICE.getArticles() : []);
    return Array.isArray(articles) && articles.some(art =>
      art && (
        art.coverMediaId === mediaId ||
        art.ogImageMediaId === mediaId ||
        (Array.isArray(art.additionalImages) && art.additionalImages.some(img => img && img.mediaId === mediaId))
      )
    );
  }

  async function deleteMedia(mediaId, catalog) {
    if (!mediaId) return false;
    const activeCatalog = catalog || (window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null);
    if (activeCatalog && isMediaReferenced(mediaId, activeCatalog)) {
      return false;
    }
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction(STORE_NAME, 'readwrite');
      tx.objectStore(STORE_NAME).delete(mediaId);
      tx.oncomplete = () => { db.close(); resolve(true); };
      tx.onerror = () => { db.close(); reject(tx.error || new Error('Failed to delete media.')); };
    });
  }

  async function getAllMediaRecords() {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction(STORE_NAME, 'readonly');
      const req = tx.objectStore(STORE_NAME).getAll();
      req.onsuccess = () => { db.close(); resolve(Array.isArray(req.result) ? req.result : []); };
      req.onerror = () => { db.close(); reject(req.error || new Error('Failed to list media records.')); };
    });
  }

  async function auditMediaReferences(catalog) {
    const activeCatalog = catalog || (window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : { artists: [], artworks: [] });
    const records = await getAllMediaRecords();
    const recordMap = new Map(records.map(r => [r.mediaId, r]));
    const refs = [];

    (activeCatalog.artists || []).forEach(a => {
      if (a.portraitMediaId) {
        refs.push({ ownerType: 'artistPortrait', ownerId: a.id, mediaId: a.portraitMediaId, published: a.published !== false });
      }
      (a.photoGallery || []).forEach(g => {
        if (g && g.mediaId) {
          refs.push({ ownerType: 'artistGallery', ownerId: `${a.id}:${g.imageId}`, mediaId: g.mediaId, published: a.published !== false && g.published !== false });
        }
      });
    });

    (activeCatalog.artworks || []).forEach(w => {
      if (w.mainMediaId) {
        refs.push({ ownerType: 'artworkMain', ownerId: w.id, mediaId: w.mainMediaId, published: w.published !== false && w.showInShop !== false });
      }
      (w.additionalImages || []).forEach(ex => {
        if (ex && ex.mediaId) {
          refs.push({ ownerType: 'artworkAdditional', ownerId: `${w.id}:${ex.imageId}`, mediaId: ex.mediaId, published: w.published !== false && ex.published !== false });
        }
      });
    });

    const jArticles = window.THE_SPACE_JOURNAL_SERVICE ? window.THE_SPACE_JOURNAL_SERVICE.getArticles() : [];
    (jArticles || []).forEach(art => {
      if (!art) return;
      const isPub = art.status === 'published';
      if (art.coverMediaId) {
        refs.push({ ownerType: 'journalCover', ownerId: art.id, mediaId: art.coverMediaId, published: isPub });
      }
      if (art.ogImageMediaId && art.ogImageMediaId !== art.coverMediaId) {
        refs.push({ ownerType: 'journalOg', ownerId: art.id, mediaId: art.ogImageMediaId, published: isPub });
      }
      (art.additionalImages || []).forEach(img => {
        if (img && img.mediaId) {
          refs.push({ ownerType: 'journalAdditional', ownerId: `${art.id}:${img.imageId}`, mediaId: img.mediaId, published: isPub && img.published !== false });
        }
      });
    });

    if (window.THE_SPACE_CMS_SERVICE) {
      (window.THE_SPACE_CMS_SERVICE.getContentSections({ includeDrafts: true }) || []).forEach(sec => {
        if (sec && sec.heroMediaId) {
          refs.push({ ownerType: 'cmsHero', ownerId: sec.id || sec.sectionKey, mediaId: sec.heroMediaId, published: sec.status === 'published' });
        }
      });
      (window.THE_SPACE_CMS_SERVICE.getSpaces({ includeDrafts: true }) || []).forEach(sp => {
        if (!sp) return;
        const isPub = sp.status === 'published';
        if (sp.heroMediaId) {
          refs.push({ ownerType: 'spaceHero', ownerId: sp.id, mediaId: sp.heroMediaId, published: isPub });
        }
        (sp.additionalMediaIds || []).forEach((mid, idx) => {
          if (mid) refs.push({ ownerType: 'spaceAdditional', ownerId: `${sp.id}:add-${idx}`, mediaId: mid, published: isPub });
        });
      });
    }

    const refCounts = new Map();
    refs.forEach(r => refCounts.set(r.mediaId, (refCounts.get(r.mediaId) || 0) + 1));

    const sharedMediaIds = [...refCounts.entries()].filter(([, c]) => c >= 2).map(([mid]) => mid);
    const missingMediaRecords = refs.filter(r => !recordMap.has(r.mediaId));
    const unreferencedMediaIds = records.filter(r => !refCounts.has(r.mediaId)).map(r => r.mediaId);
    const draftHiddenReferences = refs.filter(r => !r.published);

    return {
      totalMediaRecords: records.length,
      totalReferences: refs.length,
      sharedMediaIds,
      draftHiddenReferences,
      missingMediaRecords,
      unreferencedMediaIds,
      references: refs
    };
  }

  async function clearAllMedia() {
    const db = await openDb();
    return new Promise((resolve, reject) => {
      const tx = db.transaction(STORE_NAME, 'readwrite');
      tx.objectStore(STORE_NAME).clear();
      tx.oncomplete = () => { db.close(); resolve(true); };
      tx.onerror = () => { db.close(); reject(tx.error || new Error('Failed to clear media store.')); };
    });
  }

  window.addEventListener('beforeunload', () => {
    activeObjectUrls.forEach(u => URL.revokeObjectURL(u));
    activeObjectUrls.clear();
  });

  window.THE_SPACE_MEDIA_DB = {
    DB_NAME,
    STORE_NAME,
    MAX_BYTES,
    MAX_GALLERY_IMAGES: 10,
    validateImageFile,
    saveMedia,
    getMediaRecord,
    getMediaBlobUrl,
    revokeUrl,
    isMediaReferenced,
    deleteMedia,
    getAllMediaRecords,
    auditMediaReferences,
    clearAllMedia
  };

  // Strict Video URL Parser (HTTPS YouTube & Vimeo only; no raw HTML/scripts)
  function parseVideoUrl(rawInput) {
    const raw = String(rawInput || '').trim();
    if (!raw) return { valid: false, error: 'Video URL is required.' };
    if (/[<>]/.test(raw) || /javascript:|data:|vbscript:/i.test(raw)) {
      return { valid: false, error: 'Invalid or unsafe video URL / HTML input rejected.' };
    }
    let parsed;
    try {
      parsed = new URL(raw);
    } catch (e) {
      return { valid: false, error: 'Malformed video URL.' };
    }
    if (parsed.protocol !== 'https:') {
      return { valid: false, error: 'Only HTTPS video URLs are allowed.' };
    }
    const host = parsed.hostname.toLowerCase();
    const path = parsed.pathname;

    // YouTube
    if (host === 'youtube.com' || host === 'www.youtube.com' || host === 'm.youtube.com') {
      let vid = '';
      let isVertical = false;
      if (path === '/watch') {
        vid = parsed.searchParams.get('v') || '';
      } else if (path.startsWith('/shorts/')) {
        vid = path.split('/')[2] || '';
        isVertical = true;
      } else if (path.startsWith('/embed/')) {
        vid = path.split('/')[2] || '';
      }
      if (!/^[A-Za-z0-9_-]{6,20}$/.test(vid)) {
        return { valid: false, error: 'Invalid YouTube video ID.' };
      }
      return {
        valid: true,
        provider: 'youtube',
        isVertical,
        externalVideoId: vid,
        embedUrl: `https://www.youtube.com/embed/${vid}?rel=0`,
        watchUrl: isVertical ? `https://www.youtube.com/shorts/${vid}` : `https://www.youtube.com/watch?v=${vid}`
      };
    }

    if (host === 'youtu.be') {
      const vid = path.replace(/^\/+/, '').split('/')[0] || '';
      if (!/^[A-Za-z0-9_-]{6,20}$/.test(vid)) {
        return { valid: false, error: 'Invalid youtu.be video ID.' };
      }
      return {
        valid: true,
        provider: 'youtube',
        isVertical: false,
        externalVideoId: vid,
        embedUrl: `https://www.youtube.com/embed/${vid}?rel=0`,
        watchUrl: `https://www.youtube.com/watch?v=${vid}`
      };
    }

    // TikTok (canonical https://www.tiktok.com/@username/video/1234567890123456789)
    if (host === 'tiktok.com' || host === 'www.tiktok.com' || host === 'm.tiktok.com') {
      const m = path.match(/^\/@([A-Za-z0-9._-]{1,64})\/video\/(\d{8,25})(?:\/)?$/);
      if (!m) {
        return { valid: false, error: 'Invalid TikTok canonical video URL. Expected https://www.tiktok.com/@username/video/1234567890123456789.' };
      }
      const user = m[1];
      const vid = m[2];
      return {
        valid: true,
        provider: 'tiktok',
        isVertical: true,
        externalVideoId: vid,
        embedUrl: `https://www.tiktok.com/embed/v2/${vid}`,
        watchUrl: `https://www.tiktok.com/@${user}/video/${vid}`
      };
    }

    // Vimeo
    if (host === 'vimeo.com' || host === 'www.vimeo.com' || host === 'player.vimeo.com') {
      const parts = path.split('/').filter(Boolean);
      const vid = host === 'player.vimeo.com' && parts[0] === 'video' ? (parts[1] || '') : (parts[parts.length - 1] || '');
      if (!/^\d{5,15}$/.test(vid)) {
        return { valid: false, error: 'Invalid Vimeo video ID.' };
      }
      return {
        valid: true,
        provider: 'vimeo',
        isVertical: false,
        externalVideoId: vid,
        embedUrl: `https://player.vimeo.com/video/${vid}`,
        watchUrl: `https://vimeo.com/${vid}`
      };
    }

    return { valid: false, error: 'Only youtube.com, youtu.be, tiktok.com, and vimeo.com HTTPS links are supported.' };
  }

  function sanitizeExternalUrl(rawInput) {
    const raw = String(rawInput || '').trim();
    if (!raw) return '';
    if (/[<>]/.test(raw) || /javascript:|data:|vbscript:/i.test(raw)) return '';
    try {
      const u = new URL(raw);
      if (u.protocol === 'https:' || u.protocol === 'http:') return u.href;
    } catch (e) {}
    return '';
  }


  window.hydrateCatalogMediaImages = async function hydrateCatalogMediaImages(container) {
    const root = container || document;
    const db = window.THE_SPACE_MEDIA_DB;
    if (!db || !root) return;
    const imgs = [...root.querySelectorAll('img[data-art-media]')];
    await Promise.all(imgs.map(async (img) => {
      const mid = img.getAttribute('data-art-media');
      if (!mid) return;
      try {
        const res = await db.getMediaBlobUrl(mid);
        if (!img.isConnected) return;
        if (res && res.url) {
          img.src = res.url;
        } else {
          img.src = MISSING_MEDIA_SVG;
        }
      } catch (e) {
        if (img.isConnected) img.src = MISSING_MEDIA_SVG;
      }
    }));
  };

  window.THE_SPACE_VIDEO_SERVICE = { parseVideoUrl };
  window.sanitizeExternalUrl = sanitizeExternalUrl;
})();

// ==========================================================================
// Shared Journal Data Service (THE_SPACE_JOURNAL_V1) — Milestone 11
// ==========================================================================
(function initJournalService() {
  const JOURNAL_KEY = 'THE_SPACE_JOURNAL_V1';
  const PUBLIC_BASE_URL = 'https://thecollectedspace.co';
  const JOURNAL_CATEGORIES = ['Art', 'Wine', 'Public Policy', 'Way of Life', 'Health'];

  function slugifyTitle(text) {
    return String(text || '')
      .toLowerCase()
      .trim()
      .replace(/[^a-z0-9\s-]/g, '')
      .replace(/\s+/g, '-')
      .replace(/-+/g, '-')
      .replace(/^-|-$/g, '') || 'article';
  }

  function normalizeAdditionalImages(list) {
    if (!Array.isArray(list)) return [];
    const cleaned = list
      .filter(item => item && item.mediaId)
      .map((item, idx) => ({
        imageId: String(item.imageId || `jimg-${idx + 1}`),
        mediaId: String(item.mediaId),
        captionEn: String(item.captionEn || '').trim(),
        captionTh: String(item.captionTh || '').trim(),
        altText: String(item.altText || '').trim(),
        credit: String(item.credit || '').trim(),
        displayOrder: Number.isFinite(Number(item.displayOrder)) ? Number(item.displayOrder) : idx + 1,
        published: item.published !== false
      }));
    if (window.THE_SPACE_GALLERY_UTILS && typeof window.THE_SPACE_GALLERY_UTILS.normalizeGalleryOrder === 'function') {
      return window.THE_SPACE_GALLERY_UTILS.normalizeGalleryOrder(cleaned);
    }
    return cleaned.map((x, i) => ({ ...x, displayOrder: i + 1 }));
  }

  function normalizeVideoLinks(list) {
    if (!Array.isArray(list)) return [];
    const vs = window.THE_SPACE_VIDEO_SERVICE;
    return list
      .map((v, idx) => {
        if (!v || !v.url) return null;
        const parsed = vs && typeof vs.parseVideoUrl === 'function' ? vs.parseVideoUrl(v.url) : null;
        if (!parsed || !parsed.valid) return null;
        return {
          videoId: String(v.videoId || `jvid-${idx + 1}`),
          title: String(v.title || '').trim() || 'Article Video',
          url: String(v.url).trim(),
          provider: parsed.provider,
          isVertical: Boolean(parsed.isVertical),
          externalVideoId: parsed.externalVideoId,
          embedUrl: parsed.embedUrl,
          watchUrl: parsed.watchUrl,
          description: String(v.description || '').trim(),
          displayOrder: Number.isFinite(Number(v.displayOrder)) ? Number(v.displayOrder) : idx + 1,
          published: v.published !== false
        };
      })
      .filter(Boolean)
      .sort((a, b) => a.displayOrder - b.displayOrder)
      .map((v, i) => ({ ...v, displayOrder: i + 1 }));
  }

  function normalizeArticleRecord(raw, idx) {
    const r = raw && typeof raw === 'object' ? raw : {};
    const titleEn = String(r.titleEn || r.t || '').trim();
    const id = String(r.id || (r.legacyId != null ? `j-${r.legacyId}` : `j-${Date.now()}-${idx + 1}`));
    const slug = String(r.slug || slugifyTitle(titleEn || id)).trim().toLowerCase();
    const category = JOURNAL_CATEGORIES.includes(r.category || r.c) ? (r.category || r.c) : 'Art';
    const statusRaw = String(r.status || 'published').toLowerCase();
    const status = (statusRaw === 'draft' || statusRaw === 'archived' || statusRaw === 'published') ? statusRaw : 'draft';
    const bodyArr = Array.isArray(r.b) ? r.b : null;
    const bodyEn = typeof r.bodyEn === 'string' ? r.bodyEn : (bodyArr ? bodyArr.join('\n\n') : '');
    return {
      id,
      legacyId: r.legacyId != null ? r.legacyId : (typeof r.id === 'number' ? r.id : null),
      slug,
      titleEn,
      titleTh: String(r.titleTh || '').trim(),
      summaryEn: String(r.summaryEn || r.x || '').trim(),
      summaryTh: String(r.summaryTh || '').trim(),
      bodyEn: String(bodyEn || '').trim(),
      bodyTh: String(r.bodyTh || '').trim(),
      category,
      author: String(r.author || '').trim(),
      publishedAt: String(r.publishedAt || '').trim(),
      coverMediaId: r.coverMediaId ? String(r.coverMediaId) : null,
      coverKey: String(r.coverKey || r.img || '').trim(),
      coverAlt: String(r.coverAlt || titleEn || '').trim(),
      imageCredit: String(r.imageCredit || '').trim(),
      additionalImages: normalizeAdditionalImages(r.additionalImages),
      videoLinks: normalizeVideoLinks(r.videoLinks),
      socialCaption: String(r.socialCaption || '').trim(),
      artistId: String(r.artistId || (slug === 'in-the-studio-with-narongchai-pratummat' ? 'art-narongchai' : '')).trim(),
      exhibitionId: String(r.exhibitionId || '').trim(),
      featured: Boolean(r.featured),
      displayOrder: Number.isFinite(Number(r.displayOrder)) ? Number(r.displayOrder) : idx + 1,
      status,
      seoTitle: String(r.seoTitle || '').trim(),
      metaDescription: String(r.metaDescription || '').trim(),
      ogTitle: String(r.ogTitle || '').trim(),
      ogDescription: String(r.ogDescription || '').trim(),
      ogImageMediaId: r.ogImageMediaId ? String(r.ogImageMediaId) : null,
      createdAt: String(r.createdAt || '2026-11-01T00:00:00.000Z'),
      updatedAt: String(r.updatedAt || '2026-11-01T00:00:00.000Z')
    };
  }

  function buildSeedArticles() {
    const base = (typeof posts !== 'undefined' && Array.isArray(posts)) ? posts : [];
    return base.map((p, idx) => normalizeArticleRecord({
      id: `j-${p.id}`,
      legacyId: p.id,
      slug: slugifyTitle(p.t),
      titleEn: p.t,
      summaryEn: p.x,
      bodyEn: Array.isArray(p.b) ? p.b.join('\n\n') : '',
      category: p.c,
      coverKey: p.img,
      displayOrder: idx + 1,
      status: 'published',
      featured: idx < 3
    }, idx));
  }

  function loadArticles() {
    const seeded = buildSeedArticles();
    try {
      const rawStr = localStorage.getItem(JOURNAL_KEY);
      if (!rawStr) return seeded;
      const parsed = JSON.parse(rawStr);
      if (!parsed || !Array.isArray(parsed.articles)) return seeded;
      const storedMap = new Map();
      parsed.articles.forEach((a, i) => {
        const norm = normalizeArticleRecord(a, i);
        if (norm && norm.id) storedMap.set(norm.id, norm);
      });
      // Merge: preserve stored articles (including edits/drafts/archived) & ensure missing seed IDs are available
      const merged = [];
      const seen = new Set();
      parsed.articles.forEach((a, i) => {
        const norm = normalizeArticleRecord(a, i);
        if (norm && norm.id && !seen.has(norm.id)) {
          seen.add(norm.id);
          merged.push(norm);
        }
      });
      seeded.forEach(s => {
        if (!seen.has(s.id)) {
          seen.add(s.id);
          merged.push(s);
        }
      });
      return merged.sort((a, b) => a.displayOrder - b.displayOrder);
    } catch (e) {
      return seeded;
    }
  }

  function persistArticles(list) {
    if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
      throw new Error('Simulated storage failure');
    }
    const payload = {
      version: 1,
      updatedAt: new Date().toISOString(),
      articles: list
    };
    const serialized = JSON.stringify(payload);
    localStorage.setItem(JOURNAL_KEY, serialized);
    const verify = JSON.parse(localStorage.getItem(JOURNAL_KEY) || 'null');
    if (!verify || !Array.isArray(verify.articles) || verify.articles.length !== list.length) {
      throw new Error('Storage verification failed.');
    }
    return list;
  }

  function canViewPublicArticle(article) {
    if (!article || article.status !== 'published') return false;
    if (article.category === 'Wine' && !isWineFeatureEnabled()) return false;
    return true;
  }

  function getPublishedArticles(options) {
    const includeWine = options && typeof options.includeWine === 'boolean'
      ? options.includeWine
      : isWineFeatureEnabled();
    return loadArticles()
      .filter(a => a.status === 'published' && (includeWine || a.category !== 'Wine'))
      .sort((a, b) => a.displayOrder - b.displayOrder);
  }

  function getHomepageArticles(limit = 3) {
    const pub = getPublishedArticles();
    const featured = pub.filter(a => a.featured);
    const others = pub.filter(a => !a.featured);
    return [...featured, ...others].slice(0, limit);
  }

  function getArticleById(idOrLegacy) {
    const target = String(idOrLegacy || '').trim();
    if (!target) return null;
    return loadArticles().find(a => a.id === target || (a.legacyId != null && String(a.legacyId) === target)) || null;
  }

  function getArticleBySlug(slug, includeUnpublished) {
    const target = String(slug || '').trim().toLowerCase();
    if (!target) return null;
    const found = loadArticles().find(a => a.slug === target) || null;
    if (!found) return null;
    if (!includeUnpublished && !canViewPublicArticle(found)) return null;
    return found;
  }

  function saveArticle(input) {
    const list = loadArticles();
    const isEdit = Boolean(input && input.id && list.some(a => a.id === input.id));
    const existing = isEdit ? list.find(a => a.id === input.id) : null;
    const titleEn = String((input && input.titleEn) || '').trim();
    if (!titleEn) {
      return { ok: false, error: 'Article Title (EN) is required.' };
    }
    const rawSlug = String((input && input.slug) || (existing ? existing.slug : slugifyTitle(titleEn))).trim();
    const cleanSlug = slugifyTitle(rawSlug);
    if (!cleanSlug) {
      return { ok: false, error: 'Valid Article Slug is required.' };
    }
    const duplicate = list.find(a => a.slug === cleanSlug && (!isEdit || a.id !== existing.id));
    if (duplicate) {
      return { ok: false, error: `Slug "${cleanSlug}" is already used by another article ("${duplicate.titleEn}").` };
    }
    const now = new Date().toISOString();
    const merged = normalizeArticleRecord({
      ...(existing || {}),
      ...(input || {}),
      id: existing ? existing.id : (input && input.id ? String(input.id) : `j-${Date.now()}`),
      slug: cleanSlug,
      createdAt: existing ? existing.createdAt : now,
      updatedAt: now
    }, list.length);

    const nextList = isEdit
      ? list.map(a => (a.id === existing.id ? merged : a))
      : [...list, merged];

    try {
      persistArticles(nextList);
      return { ok: true, article: merged, articles: nextList };
    } catch (e) {
      return { ok: false, error: e.message || 'Unable to save journal article.' };
    }
  }

  function setArticleStatus(id, status) {
    const found = getArticleById(id);
    if (!found) return { ok: false, error: 'Article not found.' };
    return saveArticle({ ...found, status });
  }

  function getPublicShareUrl(slug) {
    const cleanSlug = String(slug || '').trim().toLowerCase();
    const detail = galleryDetailUrl('journal-detail', cleanSlug);
    const origin = (typeof window !== 'undefined' && window.location && window.location.origin && window.location.origin !== 'null')
      ? window.location.origin
      : 'http://127.0.0.1:8765';
    const isLocalPreview = /127\.0\.0\.1|localhost|file:/i.test(origin);
    return {
      relativeUrl: detail.slice(new URL(document.documentElement.dataset.root, document.baseURI).href.length),
      demoUrl: detail,
      productionUrl: PUBLIC_BASE_URL + '/journal/' + encodeURIComponent(cleanSlug),
      isLocalPreview
    };
  }

  function resetJournal() {
    localStorage.removeItem(JOURNAL_KEY);
    return loadArticles();
  }

  window.THE_SPACE_JOURNAL_SERVICE = {
    STORAGE_KEY: JOURNAL_KEY,
    PUBLIC_BASE_URL,
    CATEGORIES: JOURNAL_CATEGORIES,
    slugifyTitle,
    getArticles: loadArticles,
    getPublishedArticles,
    getHomepageArticles,
    getArticleById,
    getArticleBySlug,
    canViewPublicArticle,
    saveArticle,
    archiveArticle: (id) => setArticleStatus(id, 'archived'),
    setArticleStatus,
    getPublicShareUrl,
    resetJournal
  };
})();


// ==========================================================================
// Shared Order & Payment Management Service (THE_SPACE_ORDERS_V1) — Milestone 15
// ==========================================================================
(function initOrderService() {
  const ORDER_KEY = 'THE_SPACE_ORDERS_V1';
  const LEGACY_ENQ_KEY = 'the_space_enquiries';

  const ENQUIRY_STATUSES = ['New', 'Contacted', 'Quoted', 'Converted', 'Closed'];
  const ORDER_STATUSES = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];
  const PAYMENT_STATUSES = ['Unpaid', 'Pending Verification', 'Partially Paid', 'Paid', 'Partially Refunded', 'Refunded'];
  const FULFILLMENT_STATUSES = ['Not Started', 'Preparing', 'Ready for Collection', 'Shipped', 'Delivered', 'Collected'];

  const ORDER_TRANSITIONS = {
    Pending: ['Confirmed', 'Cancelled'],
    Confirmed: ['Completed', 'Cancelled'],
    Completed: [],
    Cancelled: []
  };

  const toCents = (usd) => {
    const n = Number(usd);
    if (!Number.isFinite(n) || n < 0) return NaN;
    return Math.round(n * 100);
  };
  const fromCents = (cents) => Math.round(Number(cents || 0)) / 100;
  const formatCents = (cents) => {
    try {
      return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' }).format(fromCents(cents));
    } catch (e) {
      return '$' + fromCents(cents).toFixed(2);
    }
  };
  const nowIso = () => new Date().toISOString();
  const makeId = (prefix) => `${prefix}-${Date.now().toString(36).toUpperCase()}-${Math.random().toString(36).slice(2, 6).toUpperCase()}`;

  function hashEmail(email) {
    const clean = String(email || '').trim().toLowerCase();
    let h = 5381;
    for (let i = 0; i < clean.length; i++) h = ((h << 5) + h) ^ clean.charCodeAt(i);
    return 'CUS-' + (h >>> 0).toString(16).toUpperCase().padStart(8, '0');
  }

  function emptyState() {
    return {
      version: 1,
      enquiries: [],
      quotations: [],
      orders: [],
      orderItems: [],
      paymentRecords: [],
      customerRefs: [],
      artworkReservations: [],
      statusHistory: [],
      fulfillmentRecords: []
    };
  }

  function normalizeState(raw) {
    const base = emptyState();
    if (!raw || typeof raw !== 'object') return base;
    for (const k of ['enquiries', 'quotations', 'orders', 'orderItems', 'paymentRecords', 'customerRefs', 'artworkReservations', 'statusHistory', 'fulfillmentRecords']) {
      if (Array.isArray(raw[k])) base[k] = raw[k];
    }
    return base;
  }

  function resolveOrCreateCustomerRef(state, contact, sourceFlow = 'order') {
    if (window.THE_SPACE_CUSTOMER_SERVICE) {
      const res = window.THE_SPACE_CUSTOMER_SERVICE.resolveOrCreateCustomerForFlow(contact || {}, sourceFlow);
      if (!res || !res.customerId) throw new Error('Customer Master failed to resolve a valid Customer ID.');
      const canonicalId = res.customerId;
      const emailNorm = String((contact && contact.email) || '').trim().toLowerCase();
      let existing = state.customerRefs.find(c => c.customerRefId === canonicalId);
      if (!existing) {
        existing = {
          customerRefId: canonicalId,
          emailNormalized: emailNorm,
          contactSnapshot: {
            name: String((contact && contact.name) || '').trim(),
            email: emailNorm,
            phone: String((contact && contact.phone) || '').trim(),
            channel: String((contact && contact.channel) || '').trim(),
            city: String((contact && contact.city) || '').trim()
          },
          createdAt: nowIso()
        };
        state.customerRefs.push(existing);
      }
      return canonicalId;
    }
    throw new Error('Authoritative Customer Master service is unavailable. Write blocked.');
  }

  function migrateLegacyEnquiries(state) {
    let changed = false;
    try {
      const legRaw = localStorage.getItem(LEGACY_ENQ_KEY);
      if (!legRaw) return false;
      const legList = JSON.parse(legRaw);
      if (!Array.isArray(legList)) return false;
      const existingRefs = new Set(state.enquiries.map(e => e.enquiryId));
      legList.forEach((leg, idx) => {
        if (!leg || typeof leg !== 'object') return;
        const eid = String(leg.ref || leg.enquiryId || `ENQ-LEG-${idx + 1}`).trim();
        if (existingRefs.has(eid)) return;
        existingRefs.add(eid);
        const custRef = resolveOrCreateCustomerRef(state, { name: leg.name, email: leg.email, phone: leg.phone, channel: leg.channel, city: leg.city });
        state.enquiries.push({
          enquiryId: eid,
          customerRefId: custRef,
          contactSnapshot: {
            name: String(leg.name || '').trim(),
            email: String(leg.email || '').trim(),
            phone: String(leg.phone || '').trim(),
            channel: String(leg.channel || '').trim(),
            city: String(leg.city || '').trim()
          },
          artworkId: String(leg.artwork_id || leg.artworkId || '').trim(),
          artistId: String(leg.artist_id || leg.artistId || '').trim(),
          artistNameSnapshot: String(leg.artist_name || leg.artistName || '').trim(),
          artworkTitleSnapshot: String(leg.artwork_title || leg.artworkTitle || '').trim(),
          enquiryType: String(leg.type || leg.enquiryType || 'General Enquiry').trim(),
          message: String(leg.message || '').trim(),
          enquiryStatus: 'New',
          internalNotes: [],
          contactHistory: [],
          quotationId: null,
          convertedOrderId: null,
          createdAt: leg.created_at || nowIso(),
          updatedAt: leg.created_at || nowIso()
        });
        changed = true;
      });
    } catch (e) {}
    return changed;
  }

  function loadState() {
    let parsed = null;
    try {
      const raw = localStorage.getItem(ORDER_KEY);
      if (raw) parsed = JSON.parse(raw);
    } catch (e) {}
    const state = normalizeState(parsed);
    const migrated = migrateLegacyEnquiries(state);
    if (migrated && !window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
      try { localStorage.setItem(ORDER_KEY, JSON.stringify(state)); } catch (e) {}
    }
    return state;
  }

  function saveState(state) {
    if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
      throw new Error('Simulated storage failure.');
    }
    state.revision = (Number(state.revision) || 0) + 1;
    const activeOpId = window.THE_SPACE_TX_COORDINATOR && typeof window.THE_SPACE_TX_COORDINATOR.getActiveOpId === 'function'
      ? window.THE_SPACE_TX_COORDINATOR.getActiveOpId()
      : null;
    if (activeOpId) state._lastTxOpId = activeOpId;
    localStorage.setItem(ORDER_KEY, JSON.stringify(state));
    return state;
  }

  function appendHistory(state, orderId, entity, fromStatus, toStatus, reason, actor = 'Back Office Admin') {
    state.statusHistory.push({
      historyId: makeId('HIS'),
      orderId,
      entity,
      fromStatus: fromStatus || null,
      toStatus,
      reason: String(reason || '').trim(),
      actor,
      timestamp: nowIso()
    });
  }

  function computePaymentSummary(state, orderId, orderTotalCents) {
    const recs = state.paymentRecords.filter(r => r.orderId === orderId);
    let paidCents = 0;
    let refundedCents = 0;
    recs.forEach(r => {
      if (r.recordType === 'refund') refundedCents += Number(r.amountCents || 0);
      else paidCents += Number(r.amountCents || 0);
    });
    const netPaidCents = Math.max(0, paidCents - refundedCents);
    let paymentStatus = 'Unpaid';
    if (paidCents === 0) paymentStatus = 'Unpaid';
    else if (netPaidCents === 0 && refundedCents > 0) paymentStatus = 'Refunded';
    else if (refundedCents > 0 && netPaidCents > 0) paymentStatus = 'Partially Refunded';
    else if (orderTotalCents > 0 && netPaidCents >= orderTotalCents) paymentStatus = 'Paid';
    else paymentStatus = 'Partially Paid';

    const outstandingCents = Math.max(0, Number(orderTotalCents || 0) - netPaidCents);
    return { paidCents, refundedCents, netPaidCents, outstandingCents, paymentStatus };
  }

  async function createEnquiry(input) {
    return await runOrderTx('order_create_enquiry', [ORDER_KEY, 'THE_SPACE_CUSTOMERS_V1', LEGACY_ENQ_KEY], () => {
      const state = loadState();
      const enquiryId = input.enquiryId || ('ENQ-' + String(Date.now()).slice(-6));
      const custRef = resolveOrCreateCustomerRef(state, input);
      const ts = nowIso();
      const rec = {
        enquiryId,
        customerRefId: custRef,
        contactSnapshot: {
          name: String(input.name || '').trim(),
          email: String(input.email || '').trim(),
          phone: String(input.phone || '').trim(),
          channel: String(input.channel || '').trim(),
          city: String(input.city || '').trim()
        },
        artworkId: String(input.artworkId || '').trim(),
        artistId: String(input.artistId || '').trim(),
        artistNameSnapshot: String(input.artistName || '').trim(),
        artworkTitleSnapshot: String(input.artworkTitle || '').trim(),
        enquiryType: String(input.type || 'Artwork Enquiry').trim(),
        message: String(input.message || '').trim(),
        enquiryStatus: 'New',
        internalNotes: [],
        contactHistory: [],
        quotationId: null,
        convertedOrderId: null,
        createdAt: ts,
        updatedAt: ts
      };
      state.enquiries.unshift(rec);
      saveState(state);

      // Non-destructive legacy compatibility append
      try {
        const prev = JSON.parse(localStorage.getItem(LEGACY_ENQ_KEY) || '[]');
        if (Array.isArray(prev) && !prev.some(x => x && x.ref === enquiryId)) {
          prev.push({
            ref: enquiryId,
            artwork_id: rec.artworkId,
            artist_id: rec.artistId,
            artist_name: rec.artistNameSnapshot,
            artwork_title: rec.artworkTitleSnapshot,
            type: rec.enquiryType,
            name: rec.contactSnapshot.name,
            email: rec.contactSnapshot.email,
            phone: rec.contactSnapshot.phone,
            channel: rec.contactSnapshot.channel,
            city: rec.contactSnapshot.city,
            created_at: ts
          });
          localStorage.setItem(LEGACY_ENQ_KEY, JSON.stringify(prev));
        }
      } catch (e) {}
      return rec;
    }, { idempotencyKey: input && input.idempotencyKey, payloadSummary: { artworkId: input && input.artworkId, email: input && input.email, message: input && input.message } });
  }

  async function updateEnquiry(enquiryId, patch) {
    return await runOrderTx('order_update_enquiry', [ORDER_KEY], () => {
      const state = loadState();
      const enq = state.enquiries.find(e => e.enquiryId === enquiryId);
      if (!enq) throw new Error('Enquiry not found.');
      if (patch.enquiryStatus) {
        if (!ENQUIRY_STATUSES.includes(patch.enquiryStatus)) throw new Error('Invalid enquiry status.');
        enq.enquiryStatus = patch.enquiryStatus;
      }
      if (patch.note) {
        enq.internalNotes.push({ id: makeId('NOTE'), text: String(patch.note).trim(), createdAt: nowIso() });
      }
      if (patch.contactLog) {
        enq.contactHistory.push({
          id: makeId('CNT'),
          channel: String(patch.contactLog.channel || 'Email').trim(),
          summary: String(patch.contactLog.summary || '').trim(),
          createdAt: nowIso()
        });
        if (enq.enquiryStatus === 'New') enq.enquiryStatus = 'Contacted';
      }
      enq.updatedAt = nowIso();
      saveState(state);
      return enq;
    });
  }

  async function createQuotation({ enquiryId, quotedAmountUsd, notes }) {
    return await runOrderTx('order_create_quotation', [ORDER_KEY], () => {
      const state = loadState();
      const enq = state.enquiries.find(e => e.enquiryId === enquiryId);
      if (!enq) throw new Error('Enquiry not found.');
      const cents = toCents(quotedAmountUsd);
      if (!Number.isFinite(cents) || cents <= 0) throw new Error('Quoted USD amount must be greater than $0.00.');
      state.quotations.forEach(q => {
        if (q.enquiryId === enquiryId && q.status === 'Issued') q.status = 'Superseded';
      });
      const q = {
        quotationId: makeId('QUO'),
        enquiryId,
        artworkId: enq.artworkId,
        quotedAmountCents: cents,
        currency: 'USD',
        notes: String(notes || '').trim(),
        status: 'Issued',
        createdAt: nowIso()
      };
      state.quotations.push(q);
      enq.quotationId = q.quotationId;
      if (enq.enquiryStatus !== 'Converted') enq.enquiryStatus = 'Quoted';
      enq.updatedAt = nowIso();
      saveState(state);
      return q;
    });
  }

  function hasActiveReservationForArtwork(state, artworkId, excludeOrderId = null) {
    return state.artworkReservations.find(r =>
      r.artworkId === artworkId &&
      r.status === 'Active' &&
      (!excludeOrderId || r.controllingOrderId !== excludeOrderId)
    ) || null;
  }

  async function runOrderTx(operationType, keys, fn, txOpts = {}) {
    const tx = window.THE_SPACE_TX_COORDINATOR;
    if (!tx || typeof tx.runCoordinatedTransaction !== 'function') {
      throw new Error('Transaction coordinator unavailable.');
    }
    return await tx.runCoordinatedTransaction({
      operationType,
      keys,
      idempotencyKey: txOpts.idempotencyKey,
      payloadSummary: txOpts.payloadSummary,
      execute: fn
    });
  }

  async function convertEnquiryToOrder({ enquiryId, preferredPaymentMethod = 'off_website_manual', shippingUsd = 0, shippingMode = 'collect', expectedUpdatedAt = null }) {
    return await runOrderTx('order_convert_enquiry', [ORDER_KEY, 'THE_SPACE_CUSTOMERS_V1'], () => {
      const state = loadState();
      const enq = state.enquiries.find(e => e.enquiryId === enquiryId);
      if (!enq) throw new Error('Enquiry not found.');
      if (expectedUpdatedAt && enq.updatedAt !== expectedUpdatedAt) throw new Error('Stale enquiry state detected. Please reload.');
      if (enq.convertedOrderId) {
        const existingOrd = state.orders.find(o => o.orderId === enq.convertedOrderId);
        if (existingOrd && existingOrd.orderStatus !== 'Cancelled') {
          throw new Error(`Enquiry ${enquiryId} has already been converted to active Order ${existingOrd.orderId}.`);
        }
      }
      if (enq.enquiryStatus === 'Converted') {
        throw new Error(`Enquiry ${enquiryId} is already Converted.`);
      }

      const cat = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
      const work = cat ? cat.artworks.find(w => w.id === enq.artworkId) : null;
      if (!work) throw new Error('Referenced artwork not found in catalogue.');
      if (work.st === 'Sold') throw new Error('Cannot convert enquiry for a Sold artwork.');
      const activeRes = hasActiveReservationForArtwork(state, work.id);
      if (activeRes) throw new Error(`Artwork ${work.id} is already reserved by Order ${activeRes.controllingOrderId}.`);

      const quote = enq.quotationId ? state.quotations.find(q => q.quotationId === enq.quotationId) : null;
      const unitCents = (quote && quote.quotedAmountCents > 0) ? quote.quotedAmountCents : toCents(work.p);
      if (!Number.isFinite(unitCents) || unitCents <= 0) {
        throw new Error('Artwork price is TBC. Create a USD Quotation before converting to an Order.');
      }
      const shipCents = toCents(shippingUsd || 0);
      if (!Number.isFinite(shipCents) || shipCents < 0) throw new Error('Invalid shipping amount.');

      const ts = nowIso();
      const orderId = makeId('ORD');
      const order = {
        orderId,
        idempotencyKey: `ENQ:${enquiryId}:${ts}`,
        sourceType: 'enquiry_conversion',
        sourceEnquiryId: enquiryId,
        customerRefId: enq.customerRefId || resolveOrCreateCustomerRef(state, enq.contactSnapshot),
        buyerSnapshot: { ...enq.contactSnapshot, address: '', postcode: '' },
        orderStatus: 'Pending',
        paymentStatus: 'Unpaid',
        fulfillmentStatus: 'Not Started',
        preferredPaymentMethod,
        currency: 'USD',
        subtotalCents: unitCents,
        shippingCents: shipCents,
        shippingMode,
        totalCents: unitCents + shipCents,
        saleConfirmed: false,
        notes: `Converted from Enquiry ${enquiryId}`,
        createdAt: ts,
        updatedAt: ts
      };
      const orderItem = {
        orderItemId: makeId('ITEM'),
        orderId,
        artworkId: work.id,
        artworkRef: work.id,
        artistId: work.artistId || enq.artistId,
        artistName: work.artistName || enq.artistNameSnapshot || 'The Space Artist',
        artworkTitle: work.t || enq.artworkTitleSnapshot,
        agreedUnitPriceCents: unitCents,
        quantity: 1,
        currency: 'USD',
        shippingCents: shipCents,
        transactionTimestamp: ts
      };
      const fulfillment = {
        fulfillmentId: makeId('FUL'),
        orderId,
        status: 'Not Started',
        method: shippingMode,
        trackingRef: '',
        notes: '',
        updatedAt: ts
      };

      state.orders.unshift(order);
      state.orderItems.push(orderItem);
      state.fulfillmentRecords.push(fulfillment);
      if (quote) quote.status = 'Accepted';
      enq.enquiryStatus = 'Converted';
      enq.convertedOrderId = orderId;
      enq.updatedAt = ts;
      appendHistory(state, orderId, 'order', null, 'Pending', `Converted from Enquiry ${enquiryId}`, 'Back Office Admin');
      saveState(state);
      return order;
    });
  }

  async function createCheckoutOrder(input) {
    return await runOrderTx('order_create_checkout', [ORDER_KEY, 'THE_SPACE_CUSTOMERS_V1'], () => {
      const state = loadState();
      const idem = String(input.idempotencyKey || '').trim();
      const reqItems = Array.isArray(input.items) ? input.items : [];
      if (idem) {
        const dup = state.orders.find(o => o.idempotencyKey === idem);
        if (dup) {
          const dupItems = state.orderItems.filter(it => it.orderId === dup.orderId).map(it => it.artworkId).sort();
          const curItems = reqItems.map(it => it.id).sort();
          if (JSON.stringify(dupItems) !== JSON.stringify(curItems)) {
            throw new Error(`Idempotency conflict: key "${idem}" was already used with different items.`);
          }
          return { ok: false, duplicate: true, order: dup, error: `Duplicate purchase request blocked (existing reference ${dup.orderId}).` };
        }
      }

      const cat = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : null;
      if (!cat) throw new Error('Catalogue service unavailable.');

      if (!reqItems.length) throw new Error('No artworks in purchase request.');

      const resolvedItems = [];
      let subtotalCents = 0;
      const ts = nowIso();

      for (const item of reqItems) {
        const liveWork = cat.artworks.find(w => w.id === item.id);
        if (!liveWork || typeof window.isArtworkCartEligible !== 'function' || !window.isArtworkCartEligible(liveWork, cat)) {
          throw new Error(`Artwork "${item.t || item.id}" is no longer available for purchase.`);
        }
        const activeRes = hasActiveReservationForArtwork(state, liveWork.id);
        if (activeRes) {
          throw new Error(`Artwork "${liveWork.t}" (${liveWork.id}) is currently reserved under Order ${activeRes.controllingOrderId}.`);
        }
        if (liveWork.p === 'TBC' || toCents(liveWork.p) <= 0 || !Number.isFinite(toCents(liveWork.p))) {
          throw new Error(`Artwork "${liveWork.t}" is Price on request (TBC) and must use the Enquiry & Quotation workflow.`);
        }
        const unitCents = toCents(liveWork.p);
        subtotalCents += unitCents;
        const artistObj = cat.artists.find(a => a.id === liveWork.artistId);
        resolvedItems.push({
          orderItemId: makeId('ITEM'),
          artworkId: liveWork.id,
          artworkRef: liveWork.id,
          artistId: liveWork.artistId,
          artistName: (artistObj && artistObj.name) || liveWork.artistName || 'The Space Artist',
          artworkTitle: liveWork.t,
          agreedUnitPriceCents: unitCents,
          quantity: 1,
          currency: 'USD',
          shippingCents: 0,
          transactionTimestamp: ts
        });
      }

      const shippingMode = String(input.shippingMode || 'collect');
      const shippingCents = shippingMode === 'quote' ? null : toCents(input.shippingUsd || 0);
      const totalCents = subtotalCents + (shippingCents === null ? 0 : shippingCents);
      const orderId = makeId('ORD');
      const custRef = resolveOrCreateCustomerRef(state, input.buyer);

      const order = {
        orderId,
        idempotencyKey: idem || `CHK:${orderId}`,
        sourceType: 'checkout_request',
        sourceEnquiryId: null,
        customerRefId: custRef,
        buyerSnapshot: {
          name: String(input.buyer.name || '').trim(),
          email: String(input.buyer.email || '').trim(),
          phone: String(input.buyer.phone || '').trim(),
          address: String(input.buyer.address || '').trim(),
          city: String(input.buyer.city || '').trim(),
          postcode: String(input.buyer.postcode || '').trim(),
          channel: 'Checkout'
        },
        orderStatus: 'Pending',
        paymentStatus: 'Unpaid',
        fulfillmentStatus: 'Not Started',
        preferredPaymentMethod: String(input.paymentMethod || 'creditDebitCard'),
        currency: 'USD',
        subtotalCents,
        shippingCents,
        shippingMode,
        totalCents,
        saleConfirmed: false,
        notes: 'Submitted via Public Checkout (Prototype Purchase Request — No payment processed)',
        createdAt: ts,
        updatedAt: ts
      };

      resolvedItems.forEach(it => { it.orderId = orderId; state.orderItems.push(it); });
      state.orders.unshift(order);
      state.fulfillmentRecords.push({
        fulfillmentId: makeId('FUL'),
        orderId,
        status: 'Not Started',
        method: shippingMode,
        trackingRef: '',
        notes: '',
        updatedAt: ts
      });
      appendHistory(state, orderId, 'order', null, 'Pending', 'Purchase request created via Checkout', 'Public Visitor');
      saveState(state);
      return { ok: true, order };
    });
  }

  async function runMultiKeyAtomic(catalogUpdater, orderUpdater) {
    return await runOrderTx('order_catalog_multi_key', ['THE_SPACE_CATALOG_V1', ORDER_KEY], () => {
      catalogUpdater();
      if (window.__THE_SPACE_SIMULATE_ORDER_FAIL_AFTER_CATALOG) {
        throw new Error('Simulated failure between catalogue write and order write.');
      }
      return orderUpdater();
    });
  }

  async function reserveOrderArtworks(orderId, expectedUpdatedAt = null) {
    return await runOrderTx('order_reserve_artworks', ['THE_SPACE_CATALOG_V1', ORDER_KEY], () => {
      const state = loadState();
      const order = state.orders.find(o => o.orderId === orderId);
      if (!order) throw new Error('Order not found.');
      if (expectedUpdatedAt && order.updatedAt !== expectedUpdatedAt) throw new Error('Stale order state detected. Reload before reserving.');
      if (order.orderStatus === 'Cancelled' || order.orderStatus === 'Completed') {
        throw new Error(`Cannot reserve artworks for a ${order.orderStatus} order.`);
      }
      const items = state.orderItems.filter(i => i.orderId === orderId);
      if (!items.length) throw new Error('Order has no items.');
      const catSvc = window.THE_SPACE_CATALOG_SERVICE;
      if (!catSvc) throw new Error('Catalogue service unavailable.');
      const cat = catSvc.getCatalog();

      for (const it of items) {
        const work = cat.artworks.find(w => w.id === it.artworkId);
        if (!work) throw new Error(`Artwork ${it.artworkId} not found.`);
        const otherRes = hasActiveReservationForArtwork(state, it.artworkId, orderId);
        if (otherRes) {
          throw new Error(`Artwork ${it.artworkId} is already reserved by Order ${otherRes.controllingOrderId}.`);
        }
        const ownRes = state.artworkReservations.find(r => r.artworkId === it.artworkId && r.controllingOrderId === orderId && r.status === 'Active');
        if (!ownRes && work.st !== 'Available') {
          throw new Error(`Artwork ${it.artworkId} is currently ${work.st} and cannot be reserved.`);
        }
      }

      for (const it of items) {
        catSvc.updateArtworkMeta(it.artworkId, { st: 'Reserved' });
      }
      if (window.__THE_SPACE_SIMULATE_ORDER_FAIL_AFTER_CATALOG) {
        throw new Error('Simulated failure between catalogue write and order write.');
      }
      const freshState = loadState();
      const freshOrder = freshState.orders.find(o => o.orderId === orderId);
      const ts = nowIso();
      for (const it of items) {
        const already = freshState.artworkReservations.find(r => r.artworkId === it.artworkId && r.controllingOrderId === orderId && r.status === 'Active');
        if (!already) {
          freshState.artworkReservations.push({
            reservationId: makeId('RES'),
            artworkId: it.artworkId,
            controllingOrderId: orderId,
            status: 'Active',
            createdAt: ts,
            releasedAt: null
          });
          appendHistory(freshState, orderId, 'artwork', 'Available', 'Reserved', `Explicit Back Office reservation (${it.artworkId})`, 'Back Office Admin');
        }
      }
      freshOrder.updatedAt = ts;
      saveState(freshState);
      return freshOrder;
    });
  }

  async function recordPayment({ orderId, paymentMethod, amountUsd, paymentDate, referenceNo, notes, idempotencyKey }) {
    return await runOrderTx('order_record_payment', [ORDER_KEY], () => {
      const state = loadState();
      const order = state.orders.find(o => o.orderId === orderId);
      if (!order) throw new Error('Order not found.');
      if (order.orderStatus === 'Cancelled') throw new Error('Cannot record payment for a Cancelled order.');
      const amountCents = toCents(amountUsd);
      if (!Number.isFinite(amountCents) || amountCents <= 0) throw new Error('Payment amount must be greater than $0.00.');
      const refClean = String(referenceNo || '').trim();
      if (!refClean) throw new Error('Reference number is required.');
      if (state.paymentRecords.some(p => p.orderId === orderId && p.recordType === 'payment' && p.referenceNo.toLowerCase() === refClean.toLowerCase())) {
        throw new Error(`Duplicate payment reference "${refClean}" for Order ${orderId}.`);
      }

      const summary = computePaymentSummary(state, orderId, order.totalCents);
      if (summary.netPaidCents + amountCents > order.totalCents) {
        throw new Error(`Overpayment rejected. Remaining balance is ${formatCents(summary.outstandingCents)}.`);
      }

      const ts = nowIso();
      const rec = {
        paymentId: makeId('PAY'),
        orderId,
        paymentMethod: String(paymentMethod || 'bankTransfer'),
        amountCents,
        currency: 'USD',
        paymentDate: String(paymentDate || ts.slice(0, 10)),
        referenceNo: refClean,
        verificationStatus: 'manual_backoffice_recorded',
        verificationSource: 'Back Office Manual Entry',
        recordType: 'payment',
        relatedPaymentId: null,
        internalNotes: String(notes || '').trim(),
        recordedAt: ts
      };
      state.paymentRecords.push(rec);
      const nextSummary = computePaymentSummary(state, orderId, order.totalCents);
      const prevPayStatus = order.paymentStatus;
      order.paymentStatus = nextSummary.paymentStatus;
      order.updatedAt = ts;
      appendHistory(state, orderId, 'payment', prevPayStatus, order.paymentStatus, `Manual payment recorded (${formatCents(amountCents)}, ref ${refClean})`, 'Back Office Admin');
      saveState(state);
      return { record: rec, order, summary: nextSummary };
    }, { idempotencyKey, payloadSummary: { orderId, paymentMethod, amountUsd, referenceNo } });
  }

  async function recordRefund({ orderId, relatedPaymentId, amountUsd, referenceNo, notes, idempotencyKey }) {
    return await runOrderTx('order_record_refund', [ORDER_KEY], () => {
      const state = loadState();
      const order = state.orders.find(o => o.orderId === orderId);
      if (!order) throw new Error('Order not found.');
      const origPay = state.paymentRecords.find(p => p.paymentId === relatedPaymentId && p.orderId === orderId && p.recordType === 'payment');
      if (!origPay) throw new Error('Referenced original payment record not found for this order.');
      const amountCents = toCents(amountUsd);
      if (!Number.isFinite(amountCents) || amountCents <= 0) throw new Error('Refund amount must be greater than $0.00.');
      const alreadyRefundedForPay = state.paymentRecords
        .filter(r => r.recordType === 'refund' && r.relatedPaymentId === relatedPaymentId)
        .reduce((acc, r) => acc + Number(r.amountCents || 0), 0);
      if (amountCents > (origPay.amountCents - alreadyRefundedForPay)) {
        throw new Error('Refund amount exceeds eligible remaining amount on the referenced payment.');
      }
      const refClean = String(referenceNo || '').trim() || makeId('RFD-REF');
      const ts = nowIso();
      const rec = {
        paymentId: makeId('RFD'),
        orderId,
        paymentMethod: origPay.paymentMethod,
        amountCents,
        currency: 'USD',
        paymentDate: ts.slice(0, 10),
        referenceNo: refClean,
        verificationStatus: 'manual_backoffice_recorded',
        verificationSource: 'Back Office Manual Entry',
        recordType: 'refund',
        relatedPaymentId,
        internalNotes: String(notes || '').trim(),
        recordedAt: ts
      };
      state.paymentRecords.push(rec);
      const nextSummary = computePaymentSummary(state, orderId, order.totalCents);
      const prevPayStatus = order.paymentStatus;
      order.paymentStatus = nextSummary.paymentStatus;
      order.updatedAt = ts;
      appendHistory(state, orderId, 'payment', prevPayStatus, order.paymentStatus, `Refund recorded (${formatCents(amountCents)} against ${relatedPaymentId})`, 'Back Office Admin');
      saveState(state);
      return { record: rec, order, summary: nextSummary };
    }, { idempotencyKey, payloadSummary: { orderId, relatedPaymentId, amountUsd, referenceNo } });
  }

  async function confirmOrderSale(orderId, expectedUpdatedAt = null) {
    return await runOrderTx('order_confirm_sale', ['THE_SPACE_CATALOG_V1', ORDER_KEY], () => {
      const state = loadState();
      const order = state.orders.find(o => o.orderId === orderId);
      if (!order) throw new Error('Order not found.');
      if (expectedUpdatedAt && order.updatedAt !== expectedUpdatedAt) throw new Error('Stale order state detected.');
      if (order.orderStatus === 'Cancelled') throw new Error('Cannot confirm sale on a Cancelled order.');
      const summary = computePaymentSummary(state, orderId, order.totalCents);
      if (summary.paymentStatus !== 'Paid') {
        throw new Error('Explicit sale confirmation requires full manually recorded payment (Payment Status: Paid).');
      }
      const items = state.orderItems.filter(i => i.orderId === orderId);
      const catSvc = window.THE_SPACE_CATALOG_SERVICE;
      if (!catSvc) throw new Error('Catalogue service unavailable.');

      for (const it of items) catSvc.updateArtworkMeta(it.artworkId, { st: 'Sold' });
      if (window.__THE_SPACE_SIMULATE_ORDER_FAIL_AFTER_CATALOG) {
        throw new Error('Simulated failure between catalogue write and order write.');
      }
      const freshState = loadState();
      const freshOrder = freshState.orders.find(o => o.orderId === orderId);
      const ts = nowIso();
      const prevOrderStatus = freshOrder.orderStatus;
      if (prevOrderStatus === 'Pending') {
        freshOrder.orderStatus = 'Confirmed';
        appendHistory(freshState, orderId, 'order', 'Pending', 'Confirmed', 'Explicit sale confirmation after full manual payment', 'Back Office Admin');
      }
      freshOrder.saleConfirmed = true;
      freshOrder.updatedAt = ts;
      freshState.artworkReservations.forEach(r => {
        if (r.controllingOrderId === orderId && r.status === 'Active') {
          r.status = 'ConvertedToSold';
          r.releasedAt = ts;
          appendHistory(freshState, orderId, 'artwork', 'Reserved', 'Sold', `Sale confirmed (${r.artworkId})`, 'Back Office Admin');
        }
      });
      saveState(freshState);
      return freshOrder;
    });
  }

  function cancelOrderSync(orderId, reason = '', expectedUpdatedAt = null) {
    const state = loadState();
    const order = state.orders.find(o => o.orderId === orderId);
    if (!order) throw new Error('Order not found.');
    if (expectedUpdatedAt && order.updatedAt !== expectedUpdatedAt) throw new Error('Stale order state detected.');
    if (order.orderStatus === 'Cancelled') throw new Error('Order is already Cancelled.');
    const summary = computePaymentSummary(state, orderId, order.totalCents);
    if (summary.netPaidCents > 0) {
      throw new Error(`Financial reconciliation required: Order ${orderId} has ${formatCents(summary.netPaidCents)} in net recorded payments. Record a refund before cancelling.`);
    }

    const activeControlled = state.artworkReservations.filter(r => r.controllingOrderId === orderId && r.status === 'Active');
    const catSvc = window.THE_SPACE_CATALOG_SERVICE;

    if (catSvc && activeControlled.length) {
      for (const r of activeControlled) {
        catSvc.updateArtworkMeta(r.artworkId, { st: 'Available' });
      }
    }
    if (window.__THE_SPACE_SIMULATE_ORDER_FAIL_AFTER_CATALOG) {
      throw new Error('Simulated failure between catalogue write and order write.');
    }
    const freshState = loadState();
    const freshOrder = freshState.orders.find(o => o.orderId === orderId);
    const ts = nowIso();
    const prev = freshOrder.orderStatus;
    freshOrder.orderStatus = 'Cancelled';
    freshOrder.updatedAt = ts;
    freshState.artworkReservations.forEach(r => {
      if (r.controllingOrderId === orderId && r.status === 'Active') {
        r.status = 'Released';
        r.releasedAt = ts;
        appendHistory(freshState, orderId, 'artwork', 'Reserved', 'Available', `Released on order cancellation (${r.artworkId})`, 'Back Office Admin');
      }
    });
    appendHistory(freshState, orderId, 'order', prev, 'Cancelled', reason || 'Cancelled by Back Office', 'Back Office Admin');
    saveState(freshState);
    return freshOrder;
  }

  async function updateOrderStatus(orderId, nextStatus, reason = '') {
    return await runOrderTx('order_update_status', ['THE_SPACE_CATALOG_V1', ORDER_KEY], () => {
      const state = loadState();
      const order = state.orders.find(o => o.orderId === orderId);
      if (!order) throw new Error('Order not found.');
      if (nextStatus === 'Cancelled') return cancelOrderSync(orderId, reason);
      const allowed = ORDER_TRANSITIONS[order.orderStatus] || [];
      if (!allowed.includes(nextStatus)) {
        throw new Error(`Invalid order transition from ${order.orderStatus} to ${nextStatus}.`);
      }
      const prev = order.orderStatus;
      order.orderStatus = nextStatus;
      order.updatedAt = nowIso();
      appendHistory(state, orderId, 'order', prev, nextStatus, reason || `Order marked ${nextStatus}`, 'Back Office Admin');
      saveState(state);
      return order;
    });
  }

  async function updateFulfillment(orderId, nextStatus, trackingRef = '', notes = '') {
    return await runOrderTx('order_update_fulfillment', [ORDER_KEY], () => {
      const state = loadState();
      const order = state.orders.find(o => o.orderId === orderId);
      if (!order) throw new Error('Order not found.');
      if (!FULFILLMENT_STATUSES.includes(nextStatus)) throw new Error('Invalid fulfillment status.');
      const prev = order.fulfillmentStatus;
      const ts = nowIso();
      order.fulfillmentStatus = nextStatus;
      order.updatedAt = ts;
      let ful = state.fulfillmentRecords.find(f => f.orderId === orderId);
      if (!ful) {
        ful = { fulfillmentId: makeId('FUL'), orderId, status: nextStatus, method: order.shippingMode, trackingRef: '', notes: '', updatedAt: ts };
        state.fulfillmentRecords.push(ful);
      }
      ful.status = nextStatus;
      ful.trackingRef = String(trackingRef || '').trim();
      ful.notes = String(notes || '').trim();
      ful.updatedAt = ts;
      appendHistory(state, orderId, 'fulfillment', prev, nextStatus, ful.trackingRef ? `Tracking: ${ful.trackingRef}` : 'Fulfillment updated', 'Back Office Admin');
      saveState(state);
      return order;
    });
  }

  async function cancelOrder(orderId, reason = '', expectedUpdatedAt = null) {
    return await runOrderTx('order_cancel', ['THE_SPACE_CATALOG_V1', ORDER_KEY], () => cancelOrderSync(orderId, reason, expectedUpdatedAt));
  }

  function getDashboardMetrics() {
    const state = loadState();
    const totalEnquiries = state.enquiries.length;
    const newEnquiries = state.enquiries.filter(e => e.enquiryStatus === 'New').length;
    const activeOrdersList = state.orders.filter(o => o.orderStatus === 'Pending' || o.orderStatus === 'Confirmed');
    const activeOrders = activeOrdersList.length;
    const reservedArtworks = state.artworkReservations.filter(r => r.status === 'Active').length;

    const confirmedSalesCents = state.orders
      .filter(o => (o.orderStatus === 'Confirmed' || o.orderStatus === 'Completed') && o.saleConfirmed)
      .reduce((acc, o) => acc + Number(o.totalCents || 0), 0);

    let recordedPaymentsCents = 0;
    let recordedRefundsCents = 0;
    state.paymentRecords.forEach(r => {
      if (r.recordType === 'refund') recordedRefundsCents += Number(r.amountCents || 0);
      else recordedPaymentsCents += Number(r.amountCents || 0);
    });
    const netRecordedPaymentsCents = Math.max(0, recordedPaymentsCents - recordedRefundsCents);
    const outstandingBalancesCents = activeOrdersList.reduce((acc, o) => {
      return acc + computePaymentSummary(state, o.orderId, o.totalCents).outstandingCents;
    }, 0);

    return {
      totalEnquiries,
      newEnquiries,
      activeOrders,
      reservedArtworks,
      confirmedSalesCents,
      outstandingBalancesCents,
      recordedPaymentsCents,
      recordedRefundsCents,
      netRecordedPaymentsCents
    };
  }

  window.THE_SPACE_ORDER_SERVICE = {
    STORAGE_KEY: ORDER_KEY,
    LEGACY_ENQ_KEY,
    ENQUIRY_STATUSES,
    ORDER_STATUSES,
    PAYMENT_STATUSES,
    FULFILLMENT_STATUSES,
    ORDER_TRANSITIONS,
    toCents,
    fromCents,
    formatCents,
    getState: loadState,
    createEnquiry,
    updateEnquiry,
    createQuotation,
    convertEnquiryToOrder,
    createCheckoutOrder,
    reserveOrderArtworks,
    recordPayment,
    recordRefund,
    confirmOrderSale,
    updateOrderStatus,
    updateFulfillment,
    cancelOrder,
    computePaymentSummary: (orderId, totalCents) => computePaymentSummary(loadState(), orderId, totalCents),
    getActiveReservationForArtwork: (artworkId) => hasActiveReservationForArtwork(loadState(), artworkId),
    getDashboardMetrics,
    exportBundle: () => ({ schema: ORDER_KEY, exportedAt: nowIso(), data: loadState() })
  };
})();


// ==========================================================================
// Shared Client UAT Data Portability Service (SG-RELEASE-01)
// ==========================================================================
(function initDataPortabilityService() {
  const BUNDLE_SCHEMA = 'THE_SPACE_UAT_BUNDLE_V1';
  const BUNDLE_VERSION = 1;
  const ALLOWED_MIME = new Set(['image/jpeg', 'image/png', 'image/webp']);
  const TRANSIENT_KEYS = ['the_space_cart', 'THE_SPACE_AGE_GATE_V1', 'the_space_lang'];
  const PERSISTENT_KEYS = {
    catalog: 'THE_SPACE_CATALOG_V1',
    orders: 'THE_SPACE_ORDERS_V1',
    customers: 'THE_SPACE_CUSTOMERS_V1',
    journal: 'THE_SPACE_JOURNAL_V1',
    content: 'THE_SPACE_CONTENT_V1',
    spaces: 'THE_SPACE_SPACES_V1',
    settings: 'THE_SPACE_SITE_SETTINGS_V1',
    legacyEnquiries: 'the_space_enquiries',
    legacySubscribers: 'the_space_subscribers'
  };

  async function sha256ArrayBuffer(buf) {
    const digest = await crypto.subtle.digest('SHA-256', buf);
    return Array.from(new Uint8Array(digest)).map(b => b.toString(16).padStart(2, '0')).join('');
  }

  function blobToBase64(blob) {
    return new Promise((resolve, reject) => {
      const reader = new FileReader();
      reader.onload = () => {
        const res = String(reader.result || '');
        const idx = res.indexOf(',');
        resolve(idx >= 0 ? res.slice(idx + 1) : res);
      };
      reader.onerror = () => reject(reader.error || new Error('Failed to read media blob.'));
      reader.readAsDataURL(blob);
    });
  }

  function base64ToUint8Array(b64) {
    const bin = atob(b64);
    const arr = new Uint8Array(bin.length);
    for (let i = 0; i < bin.length; i++) arr[i] = bin.charCodeAt(i);
    return arr;
  }

  function hasDangerousKeys(obj, seen = new Set()) {
    if (!obj || typeof obj !== 'object') return false;
    if (seen.has(obj)) return false;
    seen.add(obj);
    if (Array.isArray(obj)) return obj.some(item => hasDangerousKeys(item, seen));
    for (const k of Object.getOwnPropertyNames(obj)) {
      if (k === '__proto__' || k === 'constructor' || k === 'prototype') return true;
      if (hasDangerousKeys(obj[k], seen)) return true;
    }
    return false;
  }

  function containsBlobUrl(obj, seen = new Set()) {
    if (typeof obj === 'string') return obj.includes('blob:http') || obj.includes('blob:null');
    if (!obj || typeof obj !== 'object' || seen.has(obj)) return false;
    seen.add(obj);
    const vals = Array.isArray(obj) ? obj : Object.values(obj);
    return vals.some(v => containsBlobUrl(v, seen));
  }

  async function getAllIndexedDbMediaRaw() {
    if (!window.THE_SPACE_MEDIA_DB) return [];
    const db = await new Promise((resolve, reject) => {
      const req = indexedDB.open('THE_SPACE_MEDIA_DB', 1);
      req.onupgradeneeded = () => {
        const d = req.result;
        if (!d.objectStoreNames.contains('artist_media')) d.createObjectStore('artist_media', { keyPath: 'mediaId' });
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error || new Error('Unable to open THE_SPACE_MEDIA_DB.'));
    });
    try {
      return await new Promise((resolve, reject) => {
        const tx = db.transaction('artist_media', 'readonly');
        const store = tx.objectStore('artist_media');
        const req = store.getAll();
        req.onsuccess = () => resolve(Array.isArray(req.result) ? req.result : []);
        req.onerror = () => reject(req.error || new Error('Unable to read artist_media store.'));
      });
    } finally {
      db.close();
    }
  }

  async function replaceAllIndexedDbMedia(records, isRollback = false) {
    if (!isRollback && (window.__THE_SPACE_SIMULATE_STORAGE_FAIL || window.__THE_SPACE_SIMULATE_IMPORT_QUOTA_FAIL)) {
      throw new Error('Simulated storage / quota failure during IndexedDB import.');
    }
    if (isRollback && window.__THE_SPACE_SIMULATE_ROLLBACK_FAIL) {
      throw new Error('Simulated failure during compensating rollback.');
    }
    const db = await new Promise((resolve, reject) => {
      const req = indexedDB.open('THE_SPACE_MEDIA_DB', 1);
      req.onupgradeneeded = () => {
        const d = req.result;
        if (!d.objectStoreNames.contains('artist_media')) {
          const store = d.createObjectStore('artist_media', { keyPath: 'mediaId' });
          store.createIndex('artistId', 'artistId', { unique: false });
        }
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error || new Error('Unable to open THE_SPACE_MEDIA_DB.'));
    });
    try {
      await new Promise((resolve, reject) => {
        const tx = db.transaction('artist_media', 'readwrite');
        const store = tx.objectStore('artist_media');
        store.clear();
        for (const rec of records) {
          store.put(rec);
        }
        tx.oncomplete = () => resolve();
        tx.onerror = () => reject(tx.error || new Error('IndexedDB import transaction failed.'));
        tx.onabort = () => reject(tx.error || new Error('IndexedDB import transaction aborted.'));
      });
    } finally {
      db.close();
    }
  }

  function sanitizeSettingsForUat(settings, excludeSensitive) {
    if (!settings || typeof settings !== 'object') return settings;
    const copy = JSON.parse(JSON.stringify(settings));
    if (excludeSensitive && copy.payment && copy.payment.bankTransfer) {
      copy.payment.bankTransfer = {
        bankName: '',
        accountHolder: '',
        accountNumber: '',
        branch: '',
        swiftCode: '',
        instructions: ''
      };
      if (copy.payment.methods && copy.payment.methods.bankTransfer) {
        copy.payment.methods.bankTransfer.enabled = false;
      }
    }
    return copy;
  }

  function stripCredentialSecrets(obj, seen = new Set()) {
    if (!obj || typeof obj !== 'object') return obj;
    if (seen.has(obj)) return obj;
    seen.add(obj);
    if (Array.isArray(obj)) return obj.map(item => stripCredentialSecrets(item, seen));
    const out = {};
    for (const [k, v] of Object.entries(obj)) {
      if (/^(password|sessionToken|authToken|gatewaySecret|apiSecret|privateKey|secretKey)$/i.test(k)) {
        out[k] = '';
      } else {
        out[k] = stripCredentialSecrets(v, seen);
      }
    }
    return out;
  }

  function inspectExportDependencies(opts = {}) {
    const mode = opts.exportMode === 'private_backup' ? 'private_backup' : 'client_uat';
    const conflicts = [];
    if (mode === 'client_uat') {
      const cat = window.THE_SPACE_CATALOG_SERVICE ? window.THE_SPACE_CATALOG_SERVICE.getCatalog() : { artworks: [] };
      const ord = window.THE_SPACE_ORDER_SERVICE ? window.THE_SPACE_ORDER_SERVICE.getState() : { artworkReservations: [], orders: [] };
      const activeRes = (ord.artworkReservations || []).filter(r => r && String(r.status || '').toLowerCase() === 'active');
      const resByArt = new Map(activeRes.map(r => [r.artworkId, r]));
      for (const w of (cat.artworks || [])) {
        if (!w) continue;
        const stRaw = w.st || w.status || 'Available';
        const st = String(stRaw).toLowerCase();
        if (st === 'reserved' || st === 'sold' || resByArt.has(w.id)) {
          const r = resByArt.get(w.id);
          conflicts.push({
            artworkId: w.id,
            title: w.t || w.id,
            artworkStatus: stRaw,
            controllingOrderId: r ? r.controllingOrderId : null,
            message: `Artwork ${w.id} (${w.t || w.id}) has status "${stRaw}"${r ? ` / reservation ${r.controllingOrderId}` : ''}, while transactional Orders/Reservations are excluded in Client UAT Export. Status is NOT auto-mutated.`
          });
        }
      }
    }
    return { exportMode: mode, conflicts };
  }

  async function exportBundle(opts = {}) {
    const exportMode = opts.exportMode === 'private_backup' ? 'private_backup' : 'client_uat';
    if (exportMode === 'private_backup' && opts.confirmedPrivate !== true) {
      throw new Error('Explicit confirmation required for Full Private Backup (contains personal data and transaction history).');
    }
    if (window.THE_SPACE_TX_COORDINATOR && !opts.allowDuringRecovery) {
      const txStatus = window.THE_SPACE_TX_COORDINATOR.getRecoveryStatus();
      if (txStatus && txStatus.hasUnresolved) {
        throw new Error('Export blocked: unresolved transaction recovery state (RECOVERY REQUIRED / Pending) exists. Resolve recovery first.');
      }
    }

    const defaultCats = exportMode === 'private_backup'
      ? ['catalog', 'orders', 'customers', 'journal', 'settings', 'media', 'legacy']
      : ['catalog', 'journal', 'settings', 'media'];
    let categories = Array.isArray(opts.categories) && opts.categories.length
      ? [...opts.categories]
      : defaultCats;

    if (exportMode === 'client_uat') {
      categories = categories.filter(c => c !== 'orders' && c !== 'customers' && c !== 'legacy');
    }

    const depCheck = inspectExportDependencies({ exportMode });
    if (exportMode === 'client_uat' && depCheck.conflicts.length > 0 && !opts.acknowledgeConflicts) {
      const err = new Error(`Dependency conflict detected for ${depCheck.conflicts.length} artwork(s) with Reserved/Sold status or active reservations. Review conflicts and acknowledge before exporting Client UAT bundle.`);
      err.conflicts = depCheck.conflicts;
      throw err;
    }

    const excludeSensitive = exportMode === 'client_uat' ? true : (opts.excludeSensitive === true);

    const data = {};
    if (categories.includes('catalog') && window.THE_SPACE_CATALOG_SERVICE) {
      const rawCat = localStorage.getItem(PERSISTENT_KEYS.catalog);
      data.catalog = rawCat ? JSON.parse(rawCat) : window.THE_SPACE_CATALOG_SERVICE.getCatalog();
    }
    if (exportMode === 'private_backup' && categories.includes('orders') && window.THE_SPACE_ORDER_SERVICE) {
      const rawOrd = localStorage.getItem(PERSISTENT_KEYS.orders);
      const ordState = rawOrd ? JSON.parse(rawOrd) : window.THE_SPACE_ORDER_SERVICE.getState();
      data.orders = stripCredentialSecrets(JSON.parse(JSON.stringify(ordState)));
    }
    if (exportMode === 'private_backup' && categories.includes('customers') && window.THE_SPACE_CUSTOMER_SERVICE) {
      const custState = window.THE_SPACE_CUSTOMER_SERVICE.getState();
      data.customers = stripCredentialSecrets(JSON.parse(JSON.stringify(custState)));
    }
    if (categories.includes('journal') && window.THE_SPACE_JOURNAL_SERVICE) {
      const rawJ = localStorage.getItem(PERSISTENT_KEYS.journal);
      data.journal = rawJ ? JSON.parse(rawJ) : { version: 1, articles: window.THE_SPACE_JOURNAL_SERVICE.getArticles() };
    }
    if (categories.includes('settings') && window.THE_SPACE_SETTINGS_SERVICE) {
      const s = window.THE_SPACE_SETTINGS_SERVICE.loadSiteSettings();
      data.settings = stripCredentialSecrets(sanitizeSettingsForUat(s, excludeSensitive));
    }
    if (window.THE_SPACE_CMS_SERVICE) {
      const rawCms = localStorage.getItem(PERSISTENT_KEYS.content);
      const rawSp = localStorage.getItem(PERSISTENT_KEYS.spaces);
      if (rawCms) data.content = JSON.parse(rawCms);
      if (rawSp) data.spaces = JSON.parse(rawSp);
    }
    if (exportMode === 'private_backup' && categories.includes('legacy')) {
      const rawEnq = localStorage.getItem(PERSISTENT_KEYS.legacyEnquiries);
      const rawSub = localStorage.getItem(PERSISTENT_KEYS.legacySubscribers);
      data.legacyEnquiries = (!excludeSensitive && rawEnq) ? JSON.parse(rawEnq) : [];
      data.legacySubscribers = (!excludeSensitive && rawSub) ? JSON.parse(rawSub) : [];
    }

  function collectReferencedMediaInfo(catalogObj, journalObj) {
    const referencedIds = new Set();
    let unpublishedRefCount = 0;
    const cat = catalogObj || {};
    for (const a of (Array.isArray(cat.artists) ? cat.artists : [])) {
      if (!a) continue;
      const aPub = a.published !== false;
      if (a.portraitMediaId) {
        referencedIds.add(a.portraitMediaId);
        if (!aPub) unpublishedRefCount++;
      }
      for (const g of (Array.isArray(a.photoGallery) ? a.photoGallery : [])) {
        if (g && g.mediaId) {
          referencedIds.add(g.mediaId);
          if (!aPub || g.published === false) unpublishedRefCount++;
        }
      }
    }
    for (const w of (Array.isArray(cat.customArtworks) ? cat.customArtworks : [])) {
      if (!w) continue;
      const wPub = w.published !== false && w.showInShop !== false;
      if (w.mainMediaId) {
        referencedIds.add(w.mainMediaId);
        if (!wPub) unpublishedRefCount++;
      }
      for (const ex of (Array.isArray(w.additionalImages) ? w.additionalImages : [])) {
        if (ex && ex.mediaId) {
          referencedIds.add(ex.mediaId);
          if (!wPub || ex.published === false) unpublishedRefCount++;
        }
      }
    }
    if (cat.artworkOverrides && typeof cat.artworkOverrides === 'object') {
      for (const ov of Object.values(cat.artworkOverrides)) {
        if (!ov) continue;
        const wPub = ov.published !== false && ov.showInShop !== false;
        if (ov.mainMediaId) {
          referencedIds.add(ov.mainMediaId);
          if (!wPub) unpublishedRefCount++;
        }
        for (const ex of (Array.isArray(ov.additionalImages) ? ov.additionalImages : [])) {
          if (ex && ex.mediaId) {
            referencedIds.add(ex.mediaId);
            if (!wPub || ex.published === false) unpublishedRefCount++;
          }
        }
      }
    }
    const jList = Array.isArray(journalObj)
      ? journalObj
      : (journalObj && Array.isArray(journalObj.articles) ? journalObj.articles : []);
    for (const art of jList) {
      if (!art) continue;
      const jPub = art.status === 'published';
      if (art.coverMediaId) {
        referencedIds.add(art.coverMediaId);
        if (!jPub) unpublishedRefCount++;
      }
      if (art.ogImageMediaId) {
        referencedIds.add(art.ogImageMediaId);
        if (!jPub) unpublishedRefCount++;
      }
      for (const img of (Array.isArray(art.additionalImages) ? art.additionalImages : [])) {
        if (img && img.mediaId) {
          referencedIds.add(img.mediaId);
          if (!jPub || img.published === false) unpublishedRefCount++;
        }
      }
    }
    if (data.content && Array.isArray(data.content.sections)) {
      for (const sec of data.content.sections) {
        if (sec && sec.heroMediaId) {
          referencedIds.add(sec.heroMediaId);
          if (sec.status !== 'published') unpublishedRefCount++;
        }
      }
    }
    if (data.spaces && Array.isArray(data.spaces.spaces)) {
      for (const sp of data.spaces.spaces) {
        if (!sp) continue;
        if (sp.heroMediaId) {
          referencedIds.add(sp.heroMediaId);
          if (sp.status !== 'published') unpublishedRefCount++;
        }
        for (const mid of (Array.isArray(sp.additionalMediaIds) ? sp.additionalMediaIds : [])) {
          if (mid) {
            referencedIds.add(mid);
            if (sp.status !== 'published') unpublishedRefCount++;
          }
        }
      }
    }
    return { referencedIds, unpublishedRefCount };
  }

    const mediaRecords = [];
    const mediaManifest = [];
    let totalMediaBytes = 0;
    let excludedOrphanMediaCount = 0;
    const refInfo = collectReferencedMediaInfo(data.catalog, data.journal);
    if (categories.includes('media')) {
      const rawMedia = await getAllIndexedDbMediaRaw();
      for (const m of rawMedia) {
        const rawBlob = m ? (m.imageBlob || m.blob) : null;
        if (!m || !m.mediaId || !rawBlob) continue;
        if (exportMode === 'client_uat' && !refInfo.referencedIds.has(m.mediaId)) {
          excludedOrphanMediaCount++;
          continue;
        }
        const buf = await rawBlob.arrayBuffer();
        const sha256 = await sha256ArrayBuffer(buf);
        const base64 = await blobToBase64(rawBlob);
        totalMediaBytes += buf.byteLength;
        mediaManifest.push({
          mediaId: m.mediaId,
          mimeType: m.mimeType || rawBlob.type || 'image/jpeg',
          sizeBytes: buf.byteLength,
          sha256
        });
        mediaRecords.push({
          mediaId: m.mediaId,
          artistId: m.artistId || 'unknown',
          mimeType: m.mimeType || rawBlob.type || 'image/jpeg',
          fileName: m.fileName || `${m.mediaId}.bin`,
          sizeBytes: buf.byteLength,
          sha256,
          createdAt: m.createdAt || new Date().toISOString(),
          base64
        });
      }
    }

    const warnings = [];
    if (exportMode === 'client_uat') {
      if (excludedOrphanMediaCount > 0) {
        warnings.push(`Excluded ${excludedOrphanMediaCount} unrelated/orphan media blob(s) from Client UAT Export.`);
      }
      if (refInfo.unpublishedRefCount > 0) {
        warnings.push(`${refInfo.unpublishedRefCount} media reference(s) belong to draft/unpublished content. Owner review required before sharing UAT bundle.`);
      }
      warnings.push('Owner review required for approved UAT content; automated export cannot guarantee free-text or binary metadata PII detection.');
    }

    if (containsBlobUrl(data)) {
      throw new Error('Export blocked: temporary blob: URLs detected in persistent payload.');
    }

    const catObj = data.catalog || {};
    const ordObj = data.orders || {};
    const recordCounts = {
      artists: Array.isArray(catObj.artists) ? catObj.artists.length : 0,
      customArtworks: Array.isArray(catObj.customArtworks) ? catObj.customArtworks.length : 0,
      artworkOverrides: catObj.artworkOverrides ? Object.keys(catObj.artworkOverrides).length : 0,
      exhibitions: Array.isArray(catObj.exhibitions) ? catObj.exhibitions.length : 0,
      enquiries: Array.isArray(ordObj.enquiries) ? ordObj.enquiries.length : 0,
      quotations: Array.isArray(ordObj.quotations) ? ordObj.quotations.length : 0,
      orders: Array.isArray(ordObj.orders) ? ordObj.orders.length : 0,
      orderItems: Array.isArray(ordObj.orderItems) ? ordObj.orderItems.length : 0,
      paymentRecords: Array.isArray(ordObj.paymentRecords) ? ordObj.paymentRecords.length : 0,
      customerRefs: Array.isArray(ordObj.customerRefs) ? ordObj.customerRefs.length : 0,
      customers: (data.customers && Array.isArray(data.customers.customers)) ? data.customers.customers.length : 0,
      artworkReservations: Array.isArray(ordObj.artworkReservations) ? ordObj.artworkReservations.length : 0,
      journalArticles: Array.isArray(data.journal) ? data.journal.length : (data.journal && Array.isArray(data.journal.articles) ? data.journal.articles.length : 0),
      mediaRecords: mediaRecords.length
    };

    return {
      schema: BUNDLE_SCHEMA,
      schemaVersion: BUNDLE_VERSION,
      appVersion: opts.appVersion || 'Prototype-UAT-V1',
      gitBaseline: opts.gitBaseline || '0d186bb',
      exportMode,
      privacyWarning: exportMode === 'private_backup'
        ? 'PRIVATE BACKUP — Contains personal data and transaction history. Store privately outside Public Web Root.'
        : null,
      dependencyConflicts: depCheck.conflicts,
      warnings,
      excludedOrphanMediaCount,
      unpublishedRefCount: refInfo.unpublishedRefCount,
      exportedAt: new Date().toISOString(),
      categories,
      transientKeysExcluded: TRANSIENT_KEYS,
      sensitiveDataExcluded: excludeSensitive
        ? ['customersMaster', 'contactIdentifiers', 'consentHistory', 'newsletterSubscriptions', 'duplicateReviewQueue', 'mergeHistory', 'txRecoveryJournal', 'enquiries', 'quotations', 'customerRefs', 'orders', 'orderItems', 'paymentRecords', 'artworkReservations', 'bankTransferCredentials', 'legacyEnquiries', 'legacySubscribersPII', 'sessionTokens', 'passwords', 'gatewaySecrets']
        : ['txRecoveryJournal', 'sessionTokens', 'passwords', 'gatewaySecrets'],
      recordCounts,
      mediaSummary: { count: mediaRecords.length, totalBytes: totalMediaBytes },
      mediaManifest,
      data,
      mediaRecords
    };
  }

  async function validateImportBundle(rawOrObj) {
    let bundle;
    try {
      bundle = typeof rawOrObj === 'string' ? JSON.parse(rawOrObj) : rawOrObj;
    } catch (e) {
      return { valid: false, errors: ['Malformed JSON: ' + e.message] };
    }
    const errors = [];
    if (!bundle || typeof bundle !== 'object' || Array.isArray(bundle)) {
      return { valid: false, errors: ['Invalid bundle root object.'] };
    }
    if (hasDangerousKeys(bundle)) {
      return { valid: false, errors: ['Dangerous object keys (__proto__, constructor, prototype) detected and rejected.'] };
    }
    if (bundle.schema !== BUNDLE_SCHEMA || bundle.schemaVersion !== BUNDLE_VERSION) {
      errors.push(`Invalid schema or version (expected ${BUNDLE_SCHEMA} v${BUNDLE_VERSION}).`);
    }
    if (!bundle.data || typeof bundle.data !== 'object') {
      errors.push('Missing bundle.data payload.');
    }
    if (containsBlobUrl(bundle.data)) {
      errors.push('Temporary blob: URLs are not permitted in import bundle.');
    }

    const mediaManifest = Array.isArray(bundle.mediaManifest) ? bundle.mediaManifest : [];
    const mediaRecords = Array.isArray(bundle.mediaRecords) ? bundle.mediaRecords : [];
    const seenMediaIds = new Set();
    const manifestMap = new Map();
    for (const m of mediaManifest) {
      if (!m || !m.mediaId || !m.sha256) { errors.push('Invalid mediaManifest entry.'); continue; }
      manifestMap.set(m.mediaId, m);
    }

    const decodedBlobs = [];
    for (const rec of mediaRecords) {
      if (!rec || !rec.mediaId || !rec.base64) {
        errors.push(`Invalid media record ${rec && rec.mediaId ? rec.mediaId : '(unknown)'}.`);
        continue;
      }
      if (seenMediaIds.has(rec.mediaId)) {
        errors.push(`Duplicate mediaId in bundle: ${rec.mediaId}.`);
        continue;
      }
      seenMediaIds.add(rec.mediaId);
      if (!ALLOWED_MIME.has(rec.mimeType)) {
        errors.push(`Unsupported media MIME type for ${rec.mediaId}: ${rec.mimeType}.`);
        continue;
      }
      try {
        const bytes = base64ToUint8Array(rec.base64);
        const actualSha = await sha256ArrayBuffer(bytes.buffer);
        const expected = manifestMap.get(rec.mediaId);
        if (!expected || expected.sha256 !== actualSha || (rec.sha256 && rec.sha256 !== actualSha)) {
          errors.push(`Corrupted media checksum for ${rec.mediaId}.`);
          continue;
        }
        decodedBlobs.push({
          mediaId: rec.mediaId,
          artistId: rec.artistId || 'unknown',
          mimeType: rec.mimeType,
          fileName: rec.fileName || `${rec.mediaId}.bin`,
          fileSize: bytes.byteLength,
          createdAt: rec.createdAt || new Date().toISOString(),
          imageBlob: new Blob([bytes], { type: rec.mimeType })
        });
      } catch (e) {
        errors.push(`Unable to decode media ${rec.mediaId}: ${e.message}`);
      }
    }

    // Determine safe import scope (REL-C02)
    let importScope = 'unsupported';
    if (bundle.data && typeof bundle.data === 'object') {
      const d = bundle.data;
      const hasCatalog = d.catalog !== undefined;
      const hasJournal = d.journal !== undefined;
      const hasOrders = d.orders !== undefined;
      const hasCustomers = d.customers !== undefined;
      const hasSettings = d.settings !== undefined;
      const hasLegacy = d.legacyEnquiries !== undefined || d.legacySubscribers !== undefined;
      const cats = Array.isArray(bundle.categories) ? bundle.categories : [];
      const hasMediaCat = cats.includes('media') || mediaRecords.length > 0 || mediaManifest.length > 0;

      if (hasSettings && !hasCatalog && !hasJournal && !hasOrders && !hasCustomers && !hasLegacy && !hasMediaCat) {
        importScope = 'settings_only';
      } else if (hasCatalog && hasJournal && hasSettings && hasMediaCat) {
        importScope = 'full_snapshot';
        if (!hasOrders) {
          try {
            const existingOrdRaw = localStorage.getItem(PERSISTENT_KEYS.orders);
            if (existingOrdRaw) {
              const eo = JSON.parse(existingOrdRaw);
              const hasRetainedTx = eo && (
                (Array.isArray(eo.orders) && eo.orders.length > 0) ||
                (Array.isArray(eo.enquiries) && eo.enquiries.length > 0) ||
                (Array.isArray(eo.artworkReservations) && eo.artworkReservations.length > 0) ||
                (Array.isArray(eo.paymentRecords) && eo.paymentRecords.length > 0)
              );
              if (hasRetainedTx) {
                errors.push('Incompatible retained Orders, Enquiries, Payments, or Reservations exist in browser storage. Importing a non-transactional Client UAT snapshot without clearing/backing up retained transactions is blocked.');
              }
            }
          } catch (e) {}
        }
      } else {
        errors.push('Unsupported partial import combination. Only Settings-only import or Full Snapshot replacement (Catalog + Journal + Settings + Media) is permitted.');
      }
    }

    // Complete Referential Integrity Checks on prospective effective state (REL-C03)
    if (bundle.data && !errors.length) {
      let effectiveMediaIds = seenMediaIds;
      if (importScope === 'settings_only') {
        const existingMedia = await getAllIndexedDbMediaRaw();
        effectiveMediaIds = new Set(existingMedia.map(m => m && m.mediaId).filter(Boolean));
      }

      const cat = bundle.data.catalog !== undefined
        ? bundle.data.catalog
        : (() => { try { return JSON.parse(localStorage.getItem(PERSISTENT_KEYS.catalog) || 'null'); } catch { return null; } })();
      if (cat) {
        const artists = Array.isArray(cat.artists) ? cat.artists : [];
        const artistIds = new Set();
        for (const a of artists) {
          if (!a || !a.id) { errors.push('Artist missing ID.'); continue; }
          if (artistIds.has(a.id)) errors.push(`Duplicate artist ID: ${a.id}`);
          artistIds.add(a.id);
          if (a.portraitMediaId && !effectiveMediaIds.has(a.portraitMediaId)) {
            errors.push(`Broken reference: Artist ${a.id} portraitMediaId ${a.portraitMediaId} missing from effective media.`);
          }
          for (const g of (a.photoGallery || [])) {
            if (g && g.mediaId && !effectiveMediaIds.has(g.mediaId)) {
              errors.push(`Broken reference: Artist ${a.id} gallery mediaId ${g.mediaId} missing from effective media.`);
            }
          }
        }
        const customWorks = Array.isArray(cat.customArtworks) ? cat.customArtworks : [];
        for (const w of customWorks) {
          if (w && w.artistId && !artistIds.has(w.artistId)) {
            errors.push(`Broken reference: Custom artwork ${w.id} references missing artist ${w.artistId}.`);
          }
          if (w && w.mainMediaId && !effectiveMediaIds.has(w.mainMediaId)) {
            errors.push(`Broken reference: Artwork ${w.id} mainMediaId ${w.mainMediaId} missing from effective media.`);
          }
          for (const ex of (w && Array.isArray(w.additionalImages) ? w.additionalImages : [])) {
            if (ex && ex.mediaId && !effectiveMediaIds.has(ex.mediaId)) {
              errors.push(`Broken reference: Custom artwork ${w.id} additionalImage ${ex.mediaId} missing from effective media.`);
            }
          }
        }
        if (cat.artworkOverrides && typeof cat.artworkOverrides === 'object') {
          for (const [wid, ov] of Object.entries(cat.artworkOverrides)) {
            if (ov && ov.mainMediaId && !effectiveMediaIds.has(ov.mainMediaId)) {
              errors.push(`Broken reference: Artwork ${wid} mainMediaId ${ov.mainMediaId} missing from effective media.`);
            }
            for (const ex of (ov && Array.isArray(ov.additionalImages) ? ov.additionalImages : [])) {
              if (ex && ex.mediaId && !effectiveMediaIds.has(ex.mediaId)) {
                errors.push(`Broken reference: Artwork ${wid} additionalImage ${ex.mediaId} missing from effective media.`);
              }
            }
          }
        }
      }

      const rawJ = bundle.data.journal !== undefined
        ? bundle.data.journal
        : (() => { try { return JSON.parse(localStorage.getItem(PERSISTENT_KEYS.journal) || 'null'); } catch { return null; } })();
      const jArticles = Array.isArray(rawJ)
        ? rawJ
        : (rawJ && Array.isArray(rawJ.articles) ? rawJ.articles : []);
      for (const art of jArticles) {
        if (!art) continue;
        const aid = art.id || art.slug || '(journal)';
        if (art.coverMediaId && !effectiveMediaIds.has(art.coverMediaId)) {
          errors.push(`Broken reference: Journal ${aid} coverMediaId ${art.coverMediaId} missing from effective media.`);
        }
        if (art.ogImageMediaId && !effectiveMediaIds.has(art.ogImageMediaId)) {
          errors.push(`Broken reference: Journal ${aid} ogImageMediaId ${art.ogImageMediaId} missing from effective media.`);
        }
        for (const img of (Array.isArray(art.additionalImages) ? art.additionalImages : [])) {
          if (img && img.mediaId && !effectiveMediaIds.has(img.mediaId)) {
            errors.push(`Broken reference: Journal ${aid} additionalImage ${img.mediaId} missing from effective media.`);
          }
        }
      }

      const ord = bundle.data.orders;
      const custData = bundle.data.customers;
      const effectiveCustomerIds = new Set();
      const custById = new Map();
      const aliases = (custData && typeof custData.customerIdAliases === 'object' && custData.customerIdAliases) ? custData.customerIdAliases : {};

      const resolveCanonicalInBundle = (startId, trailLabel) => {
        if (!startId) return null;
        if (!aliases[startId]) {
          return custById.has(startId) ? startId : null;
        }
        const visited = new Set([startId]);
        let cur = aliases[startId];
        if (cur === startId) {
          errors.push(`Circular self-alias detected: ${startId}`);
          return null;
        }
        while (aliases[cur]) {
          if (visited.has(cur)) {
            errors.push(`Multi-node circular alias detected involving ${cur} (${trailLabel || startId})`);
            return null;
          }
          visited.add(cur);
          cur = aliases[cur];
        }
        if (visited.has(cur)) {
          errors.push(`Multi-node circular alias detected involving ${cur} (${trailLabel || startId})`);
          return null;
        }
        if (!custById.has(cur)) {
          errors.push(`Broken alias target: ${startId} -> ${cur} does not exist in customers`);
          return null;
        }
        const terminal = custById.get(cur);
        if (terminal && terminal.status === 'Merged') {
          errors.push(`Invalid alias terminal target: ${startId} -> ${cur} has status Merged without further alias`);
          return null;
        }
        return cur;
      };

      if (custData && typeof custData === 'object') {
        for (const c of (Array.isArray(custData.customers) ? custData.customers : [])) {
          if (!c || !c.customerId) { errors.push('Customer missing customerId.'); continue; }
          if (effectiveCustomerIds.has(c.customerId)) errors.push(`Duplicate customerId in bundle: ${c.customerId}`);
          effectiveCustomerIds.add(c.customerId);
          custById.set(c.customerId, c);
        }
        for (const [aliasId, targetId] of Object.entries(aliases)) {
          if (!targetId) {
            errors.push(`Broken alias reference: ${aliasId} -> empty target`);
            continue;
          }
          resolveCanonicalInBundle(aliasId, `alias ${aliasId}->${targetId}`);
        }
        for (const cid of (Array.isArray(custData.contactIdentifiers) ? custData.contactIdentifiers : [])) {
          if (cid && cid.customerId && !resolveCanonicalInBundle(cid.customerId, `contactIdentifier ${cid.identifierId}`)) {
            errors.push(`Broken contactIdentifier reference: ${cid.identifierId} -> invalid/missing customer ${cid.customerId}`);
          }
        }
        for (const sub of (Array.isArray(custData.newsletterSubscriptions) ? custData.newsletterSubscriptions : [])) {
          if (sub && sub.customerId && !resolveCanonicalInBundle(sub.customerId, `subscription ${sub.subscriptionId}`)) {
            errors.push(`Broken subscription reference: ${sub.subscriptionId} -> invalid/missing customer ${sub.customerId}`);
          }
        }
        for (const ch of (Array.isArray(custData.consentHistory) ? custData.consentHistory : [])) {
          if (ch && ch.customerId && !resolveCanonicalInBundle(ch.customerId, `consentHistory ${ch.consentEventId}`)) {
            errors.push(`Broken consentHistory reference: ${ch.consentEventId} -> invalid/missing customer ${ch.customerId}`);
          }
        }
        for (const dq of (Array.isArray(custData.duplicateReviewQueue) ? custData.duplicateReviewQueue : [])) {
          if (dq && dq.provisionalCustomerId && !custById.has(dq.provisionalCustomerId)) {
            errors.push(`Broken duplicateReviewQueue provisional reference: ${dq.reviewId} -> missing customer ${dq.provisionalCustomerId}`);
          }
          for (const candId of (Array.isArray(dq && dq.candidateCustomerIds) ? dq.candidateCustomerIds : [])) {
            if (!custById.has(candId) && !resolveCanonicalInBundle(candId, `duplicateCandidate ${dq.reviewId}`)) {
              errors.push(`Broken duplicateReviewQueue candidate reference: ${dq.reviewId} -> missing customer ${candId}`);
            }
          }
        }
        for (const mh of (Array.isArray(custData.mergeHistory) ? custData.mergeHistory : [])) {
          if (mh && mh.sourceCustomerId && !custById.has(mh.sourceCustomerId) && !aliases[mh.sourceCustomerId]) {
            errors.push(`Broken mergeHistory source reference: ${mh.mergeId} -> missing customer ${mh.sourceCustomerId}`);
          }
          if (mh && mh.targetCustomerId && !resolveCanonicalInBundle(mh.targetCustomerId, `mergeHistory target ${mh.mergeId}`)) {
            errors.push(`Broken mergeHistory target reference: ${mh.mergeId} -> invalid/missing customer ${mh.targetCustomerId}`);
          }
        }
      }
      if (ord) {
        const orderIds = new Set((ord.orders || []).map(o => o.orderId));
        if (orderIds.size !== (ord.orders || []).length) errors.push('Duplicate orderId detected.');
        for (const it of (ord.orderItems || [])) {
          if (!orderIds.has(it.orderId)) errors.push(`Broken reference: OrderItem ${it.orderItemId} -> missing order ${it.orderId}.`);
        }
        for (const p of (ord.paymentRecords || [])) {
          if (!orderIds.has(p.orderId)) errors.push(`Broken reference: Payment ${p.paymentId} -> missing order ${p.orderId}.`);
        }
        for (const r of (ord.artworkReservations || [])) {
          if (!orderIds.has(r.controllingOrderId)) errors.push(`Broken reference: Reservation ${r.reservationId} -> missing order ${r.controllingOrderId}.`);
        }
        if (custData) {
          for (const o of (ord.orders || [])) {
            if (o.customerRefId && !custById.has(o.customerRefId) && !resolveCanonicalInBundle(o.customerRefId, `order ${o.orderId}`)) {
              errors.push(`Broken Order customerRefId: ${o.orderId} -> ${o.customerRefId}`);
            }
          }
          for (const e of (ord.enquiries || [])) {
            if (e.customerRefId && !custById.has(e.customerRefId) && !resolveCanonicalInBundle(e.customerRefId, `enquiry ${e.enquiryId}`)) {
              errors.push(`Broken Enquiry customerRefId: ${e.enquiryId} -> ${e.customerRefId}`);
            }
          }
        }
      }
    }

    const existingConflicts = [];
    if (importScope !== 'settings_only') {
      if (localStorage.getItem(PERSISTENT_KEYS.catalog)) existingConflicts.push('Existing Artwork & Artist Catalogue will be replaced');
      if (bundle.data && bundle.data.orders !== undefined && localStorage.getItem(PERSISTENT_KEYS.orders)) existingConflicts.push('Existing Orders & Enquiries will be replaced');
      if (localStorage.getItem(PERSISTENT_KEYS.journal)) existingConflicts.push('Existing Journal articles will be replaced');
    } else if (localStorage.getItem(PERSISTENT_KEYS.settings)) {
      existingConflicts.push('Existing Website Settings will be replaced (Catalogue, Journal, Orders & Media preserved)');
    }

    return {
      valid: errors.length === 0,
      errors,
      importScope,
      bundle,
      decodedBlobs,
      existingConflicts,
      preview: {
        exportedAt: bundle.exportedAt || null,
        schemaVersion: bundle.schemaVersion || null,
        appVersion: bundle.appVersion || 'Prototype-UAT-V1',
        exportMode: bundle.exportMode || 'client_uat',
        importScope,
        privacyWarning: bundle.privacyWarning || null,
        warnings: Array.isArray(bundle.warnings) ? bundle.warnings : [],
        categories: Array.isArray(bundle.categories) ? bundle.categories : [],
        checksumVerifiedCount: decodedBlobs.length,
        recordCounts: bundle.recordCounts || {},
        mediaSummary: bundle.mediaSummary || { count: decodedBlobs.length, totalBytes: decodedBlobs.reduce((a, b) => a + (b.fileSize || b.sizeBytes || 0), 0) }
      }
    };
  }

  async function importBundle(rawOrObj, opts = {}) {
    if (!opts.confirmed) throw new Error('Explicit user confirmation is required before replacing browser data.');
    const execImport = async (ownerToken) => {
      const check = await validateImportBundle(rawOrObj);
      if (!check.valid) {
        throw new Error('Import validation failed: ' + check.errors.join(' | '));
      }

      // 1. Pre-import Backup
      const prevStorage = {};
      for (const key of Object.values(PERSISTENT_KEYS)) {
        prevStorage[key] = localStorage.getItem(key);
      }
      const prevMedia = await getAllIndexedDbMediaRaw();

      try {
        // 2. Write IndexedDB media ONLY for full snapshot replacement (Settings-only preserves IndexedDB)
        if (check.importScope !== 'settings_only') {
          await replaceAllIndexedDbMedia(check.decodedBlobs);
        }

        if (window.__THE_SPACE_SIMULATE_IMPORT_FAIL_AFTER_MEDIA) {
          throw new Error('Simulated failure after media write before localStorage restore.');
        }

        // 3. Stage legacy customer migration in memory BEFORE destructive writes (CUS-C06)
        const d = check.bundle.data;
        if (check.importScope !== 'settings_only' && d.customers === undefined && d.orders !== undefined && window.THE_SPACE_CUSTOMER_SERVICE) {
          if (window.__THE_SPACE_SIMULATE_LEGACY_MIGRATION_FAIL) {
            throw new Error('Simulated legacy customer migration failure during staging.');
          }
          const destRaw = localStorage.getItem(PERSISTENT_KEYS.customers);
          if (destRaw) {
            const destCust = JSON.parse(destRaw);
            const destList = Array.isArray(destCust && destCust.customers) ? destCust.customers : [];
            const impRefs = Array.isArray(d.orders && d.orders.customerRefs) ? d.orders.customerRefs : [];
            for (const cr of impRefs) {
              if (!cr || !cr.customerRefId) continue;
              const existingDest = destList.find(c => c.customerId === cr.customerRefId);
              if (existingDest) {
                const snap = cr.contactSnapshot || {};
                const impEmail = String(cr.emailNormalized || snap.email || '').trim().toLowerCase();
                const destEmail = String(existingDest.normalizedEmail || existingDest.primaryEmail || '').trim().toLowerCase();
                if (impEmail && destEmail && impEmail !== destEmail) {
                  throw new Error(`Incompatible legacy customerRefId collision (${cr.customerRefId}: destination ${destEmail} vs legacy ${impEmail}). Import rejected before mutation.`);
                }
              }
            }
          }
        }

        // 4. Write localStorage keys
        if (check.importScope !== 'settings_only') {
          if (d.catalog !== undefined) localStorage.setItem(PERSISTENT_KEYS.catalog, JSON.stringify(d.catalog));
          if (window.__THE_SPACE_SIMULATE_IMPORT_FAIL_DURING_LOCALSTORAGE) {
            throw new Error('Simulated failure during localStorage write.');
          }
          if (d.orders !== undefined) localStorage.setItem(PERSISTENT_KEYS.orders, JSON.stringify(d.orders));
          if (d.customers !== undefined) {
            localStorage.setItem(PERSISTENT_KEYS.customers, JSON.stringify(d.customers));
          }
          if (d.journal !== undefined) {
            const jPayload = Array.isArray(d.journal) ? { version: 1, articles: d.journal } : d.journal;
            localStorage.setItem(PERSISTENT_KEYS.journal, JSON.stringify(jPayload));
          }
          if (d.legacyEnquiries !== undefined) localStorage.setItem(PERSISTENT_KEYS.legacyEnquiries, JSON.stringify(d.legacyEnquiries));
          if (d.legacySubscribers !== undefined) localStorage.setItem(PERSISTENT_KEYS.legacySubscribers, JSON.stringify(d.legacySubscribers));
          if (d.content !== undefined) localStorage.setItem(PERSISTENT_KEYS.content, JSON.stringify(d.content));
          if (d.spaces !== undefined) localStorage.setItem(PERSISTENT_KEYS.spaces, JSON.stringify(d.spaces));

          // Preserve existing Customer Master (Notes, Consent History) and merge legacy records safely
          if (d.customers === undefined && d.orders !== undefined && window.THE_SPACE_CUSTOMER_SERVICE) {
            window.THE_SPACE_CUSTOMER_SERVICE.migrateLegacyCustomers({ dryRun: false, internalInImport: true, _txToken: ownerToken });
          }
        }
        if (d.settings !== undefined) {
          localStorage.setItem(PERSISTENT_KEYS.settings, JSON.stringify(d.settings));
          if (window.THE_SPACE_SETTINGS_SERVICE) window.THE_SPACE_SETTINGS_SERVICE.syncRuntimeFeatureState();
        }

        // 4. Post-import Async Integrity Audit (enforce failure + rollback on missing references)
        const mediaAudit = window.THE_SPACE_MEDIA_DB ? await window.THE_SPACE_MEDIA_DB.auditMediaReferences() : null;
        if (window.__THE_SPACE_SIMULATE_POST_IMPORT_BROKEN_REF && mediaAudit) {
          mediaAudit.missingMediaRecords.push({ ownerType: 'simulated', ownerId: 'post-import', mediaId: 'missing-post-import-ref' });
        }
        if (mediaAudit && Array.isArray(mediaAudit.missingMediaRecords) && mediaAudit.missingMediaRecords.length > 0) {
          throw new Error(`Post-import media integrity check failed (${mediaAudit.missingMediaRecords.length} missing media reference(s)).`);
        }
        return {
          ok: true,
          backupTaken: true,
          importScope: check.importScope,
          importedMediaCount: check.importScope === 'settings_only' ? 0 : check.decodedBlobs.length,
          preview: check.preview,
          mediaAudit
        };
      } catch (err) {
        let rollbackOk = false;
        try {
          for (const [k, v] of Object.entries(prevStorage)) {
            if (v === null) localStorage.removeItem(k);
            else localStorage.setItem(k, v);
          }
          await replaceAllIndexedDbMedia(prevMedia, true);
          rollbackOk = true;
        } catch (rbErr) {
          const recErr = new Error(`RECOVERY REQUIRED: Import failed (${err.message}) AND automatic rollback failed (${rbErr.message}). Do not refresh blindly; restore from your pre-import backup.`);
          recErr.recoveryRequired = true;
          throw recErr;
        }
        if (rollbackOk) {
          throw new Error(`Import failed and was rolled back to pre-import backup: ${err.message}`);
        }
      }
    };

    if (window.THE_SPACE_TX_COORDINATOR) {
      return await window.THE_SPACE_TX_COORDINATOR.withSharedLock('data_portability_import', execImport);
    }
    return await execImport();
  }

  window.THE_SPACE_PORTABILITY_SERVICE = {
    BUNDLE_SCHEMA,
    BUNDLE_VERSION,
    PERSISTENT_KEYS,
    TRANSIENT_KEYS,
    inspectExportDependencies,
    exportBundle,
    validateImportBundle,
    importBundle
  };
})();


// ==========================================================================
// Coordinated Multi-Key Transaction & Recovery Service (SG-MEDIA-01A.1 — WP2)
// ==========================================================================
(function initTxCoordinator() {
  const JOURNAL_KEY = 'THE_SPACE_TX_JOURNAL_V1';
  const IDEMPOTENCY_KEY = 'THE_SPACE_TX_IDEMPOTENCY_V1';
  const LOCK_NAME = 'the_space_storage_lock';
  const WRITER_LEASE_LOCK = 'the_space_authoritative_writer_lock';
  const MAX_COMMITTED_KEEP = 25;
  const MAX_IDEMPOTENCY_KEEP = 200;

  // Operation-scoped ownership tokens (never exposed externally)
  const activeOwnerTokens = new Map();
  const activeInFlightOpIds = new Set();
  let activeSyncOwnerToken = null;
  let activeSyncOpId = null;
  let runtimeRecoveryBlocked = false;
  let startupRecoveryPromise = null;
  let hasWriterLease = false;
  let writerLeaseReleaseFn = null;
  let writerLeaseAcquirePromise = null;

  function isLockSupported() {
    if (window.__THE_SPACE_SIMULATE_UNSUPPORTED_LOCK) return false;
    return Boolean(typeof navigator !== 'undefined' && navigator.locks && typeof navigator.locks.request === 'function' && window.isSecureContext !== false);
  }

  function hashPayload(str) {
    let h = 2166136261;
    const s = String(str || '');
    for (let i = 0; i < s.length; i++) {
      h ^= s.charCodeAt(i);
      h = Math.imul(h, 16777619);
    }
    return 'H-' + (h >>> 0).toString(16).padStart(8, '0');
  }

  function computeSpecPayloadHash(spec) {
    const base = {
      operationType: spec.operationType || 'coordinated_write',
      keys: Array.isArray(spec.keys) ? spec.keys : [],
      payload: spec.payloadSummary !== undefined ? spec.payloadSummary : null
    };
    return hashPayload(JSON.stringify(base));
  }

  function loadJournal() {
    try {
      const raw = localStorage.getItem(JOURNAL_KEY);
      if (!raw) return { version: 1, entries: [] };
      const parsed = JSON.parse(raw);
      if (!parsed || typeof parsed !== 'object' || Number(parsed.version) !== 1 || !Array.isArray(parsed.entries)) {
        return { version: 1, entries: [], corrupted: true };
      }
      for (const e of parsed.entries) {
        if (!e || typeof e !== 'object' || typeof e.opId !== 'string' || typeof e.status !== 'string') {
          return { version: 1, entries: [], corrupted: true };
        }
      }
      return parsed;
    } catch (e) {
      return { version: 1, entries: [], corrupted: true };
    }
  }

  function saveJournal(j) {
    if (window.__THE_SPACE_SIMULATE_JOURNAL_WRITE_FAIL) {
      throw new Error('Simulated journal persistence failure.');
    }
    const active = j.entries.filter(e => e.status === 'Pending' || e.status === 'RecoveryRequired');
    const done = j.entries.filter(e => e.status !== 'Pending' && e.status !== 'RecoveryRequired').slice(0, MAX_COMMITTED_KEEP);
    const trimmed = { version: 1, entries: [...active, ...done] };
    localStorage.setItem(JOURNAL_KEY, JSON.stringify(trimmed));
  }

  function loadIdempotencyStore() {
    try {
      const raw = localStorage.getItem(IDEMPOTENCY_KEY);
      if (!raw) return { version: 1, records: {} };
      const parsed = JSON.parse(raw);
      if (!parsed || typeof parsed !== 'object' || !parsed.records || typeof parsed.records !== 'object') {
        return { version: 1, records: {} };
      }
      return parsed;
    } catch (e) {
      return { version: 1, records: {} };
    }
  }

  function saveIdempotencyStore(store) {
    const entries = Object.entries(store.records || {});
    if (entries.length > MAX_IDEMPOTENCY_KEEP) {
      entries.sort((a, b) => String((b[1] && b[1].updatedAt) || '').localeCompare(String((a[1] && a[1].updatedAt) || '')));
      store.records = Object.fromEntries(entries.slice(0, MAX_IDEMPOTENCY_KEEP));
    }
    localStorage.setItem(IDEMPOTENCY_KEY, JSON.stringify(store));
  }

  function getRecoveryStatus() {
    const j = loadJournal();
    if (j.corrupted) {
      return { hasUnresolved: true, recoveryRequired: true, pendingCount: 0, entries: [], reason: 'Corrupted or structurally invalid transaction journal' };
    }
    const recoveryReq = j.entries.filter(e => e.status === 'RecoveryRequired');
    const pending = j.entries.filter(e => e.status === 'Pending');
    return {
      hasUnresolved: recoveryReq.length > 0 || pending.length > 0,
      recoveryRequired: runtimeRecoveryBlocked || recoveryReq.length > 0,
      pendingCount: pending.length,
      entries: [...recoveryReq, ...pending]
    };
  }

  function readKeyRevision(rawStr) {
    if (!rawStr) return 0;
    try {
      const obj = JSON.parse(rawStr);
      return Number(obj && obj.revision) || 0;
    } catch (e) { return 0; }
  }

  function runStartupRecoveryInternal() {
    const st = getRecoveryStatus();
    if (!isLockSupported()) return st;
    if (st.reason) {
      runtimeRecoveryBlocked = true;
      return st;
    }
    if (!st.entries.length) return st;

    const j = loadJournal();
    if (j.corrupted) {
      runtimeRecoveryBlocked = true;
      return getRecoveryStatus();
    }

    let changed = false;
    for (const entry of j.entries) {
      if (entry.status !== 'Pending') continue;
      if (activeInFlightOpIds.has(entry.opId)) continue;
      const before = entry.beforeSnapshots || {};
      const intended = entry.intendedAfterSnapshots || {};
      const expectedRevs = entry.expectedRevisions || {};
      let conflict = false;

      for (const k of Object.keys(before)) {
        const cur = localStorage.getItem(k);
        const matchesBefore = cur === before[k];
        const matchesAfter = intended[k] !== undefined && cur === intended[k];
        let matchesOwnedPartial = false;
        if (!matchesBefore && !matchesAfter && cur !== null) {
          try {
            const parsedCur = JSON.parse(cur);
            if (parsedCur && parsedCur._lastTxOpId === entry.opId) {
              matchesOwnedPartial = true;
            }
          } catch (e) {}
        }
        if (!matchesBefore && !matchesAfter && !matchesOwnedPartial) {
          const prevRev = readKeyRevision(before[k]);
          const curRev = readKeyRevision(cur);
          if (expectedRevs[k] !== undefined && curRev > expectedRevs[k] + 1) {
            conflict = true;
            break;
          }
          if (prevRev && curRev > prevRev + 1) {
            conflict = true;
            break;
          }
          conflict = true;
          break;
        }
      }

      if (conflict) {
        entry.status = 'RecoveryRequired';
        entry.error = 'Unknown or newer committed state detected during startup recovery.';
        entry.updatedAt = new Date().toISOString();
        runtimeRecoveryBlocked = true;
        changed = true;
      } else {
        try {
          for (const [k, v] of Object.entries(before)) {
            if (v === null) localStorage.removeItem(k);
            else localStorage.setItem(k, v);
          }
          // Verify exact restoration before marking RolledBack
          for (const [k, v] of Object.entries(before)) {
            if (localStorage.getItem(k) !== v) {
              throw new Error(`Post-rollback verification mismatch on ${k}.`);
            }
          }
          entry.status = 'RolledBack';
          entry.completedAt = new Date().toISOString();
          changed = true;
          try {
            const idStore = loadIdempotencyStore();
            let idChanged = false;
            for (const rec of Object.values(idStore.records || {})) {
              if (rec && rec.opId === entry.opId && rec.status === 'Pending') {
                rec.status = 'RolledBack';
                rec.updatedAt = new Date().toISOString();
                idChanged = true;
              }
            }
            if (idChanged) saveIdempotencyStore(idStore);
          } catch (e) {}
        } catch (rbErr) {
          entry.status = 'RecoveryRequired';
          entry.error = rbErr.message;
          runtimeRecoveryBlocked = true;
          changed = true;
        }
      }
    }

    if (changed) {
      try {
        saveJournal(j);
      } catch (e) {
        runtimeRecoveryBlocked = true;
      }
    }
    return getRecoveryStatus();
  }

  function ensureStartupRecovery() {
    if (!isLockSupported()) {
      return Promise.resolve({ hasUnresolved: true, recoveryRequired: true, pendingCount: 0, entries: [], reason: 'navigator.locks unavailable' });
    }
    startupRecoveryPromise = navigator.locks.request(LOCK_NAME, async () => {
      return runStartupRecoveryInternal();
    });
    return startupRecoveryPromise;
  }

  function runCoordinatedTransactionSync(spec, ownerToken = null) {
    if (!isLockSupported()) {
      throw new Error('Unsafe storage environment: reliable browser locking (navigator.locks) is unavailable. Multi-key write blocked to protect data.');
    }
    const token = ownerToken || activeSyncOwnerToken;
    if (!token || !activeOwnerTokens.has(token)) {
      throw new Error('LOCK OWNERSHIP REQUIRED: Synchronous protected mutation rejected without active coordinator lock ownership.');
    }

    runStartupRecoveryInternal();
    const rec = getRecoveryStatus();
    if (rec.recoveryRequired && !spec.allowDuringRecovery) {
      const err = new Error('RECOVERY REQUIRED: Unresolved transaction recovery state exists. Resolve or restore backup before performing new writes.');
      err.recoveryRequired = true;
      throw err;
    }

    // Idempotency check (CUS-C04)
    const idempKey = spec.idempotencyKey ? String(spec.idempotencyKey).trim() : '';
    const payloadHash = computeSpecPayloadHash(spec);
    if (idempKey) {
      const idStore = loadIdempotencyStore();
      const existing = idStore.records[idempKey];
      if (existing) {
        if (existing.status === 'Pending') {
          throw new Error(`Idempotency conflict: operation "${idempKey}" is already Pending.`);
        }
        if (existing.status === 'Committed') {
          if (existing.payloadHash !== payloadHash) {
            throw new Error(`Idempotency conflict: key "${idempKey}" was already committed with a different payload.`);
          }
          return existing.result;
        }
      }
    }

    const keys = Array.isArray(spec.keys) ? spec.keys : [];
    const beforeSnapshots = {};
    const expectedRevisions = spec.expectedRevisions || {};
    for (const k of keys) {
      const raw = localStorage.getItem(k);
      beforeSnapshots[k] = raw;
      if (expectedRevisions[k] !== undefined) {
        const curRev = readKeyRevision(raw);
        if (curRev !== expectedRevisions[k]) {
          throw new Error(`Concurrent update conflict on ${k} (expected revision ${expectedRevisions[k]}, found ${curRev}). Reload and retry.`);
        }
      }
    }

    const opId = 'TX-' + Date.now().toString(36).toUpperCase() + '-' + Math.random().toString(36).slice(2, 6).toUpperCase();
    const preIntended = typeof spec.computeIntendedAfterSnapshots === 'function' ? spec.computeIntendedAfterSnapshots(beforeSnapshots, opId) : {};
    const entry = {
      opId,
      idempotencyKey: idempKey || opId,
      payloadHash,
      operationType: spec.operationType || 'coordinated_write',
      status: 'Pending',
      beforeSnapshots,
      intendedAfterSnapshots: preIntended || {},
      expectedRevisions,
      createdAt: new Date().toISOString()
    };

    // Persist recovery journal BEFORE any target mutation
    try {
      if (window.__THE_SPACE_SIMULATE_JOURNAL_INIT_FAIL) throw new Error('Simulated recovery journal write failure.');
      const j = loadJournal();
      if (j.corrupted) throw new Error('Transaction journal is corrupted.');
      j.entries.unshift(entry);
      saveJournal(j);
      if (idempKey) {
        const idStore = loadIdempotencyStore();
        idStore.records[idempKey] = { idempotencyKey: idempKey, operationType: entry.operationType, payloadHash, status: 'Pending', opId, updatedAt: new Date().toISOString() };
        saveIdempotencyStore(idStore);
      }
    } catch (jErr) {
      throw new Error(`Transaction aborted before mutation (recovery journal unavailable): ${jErr.message}`);
    }

    let result;
    const prevSyncToken = activeSyncOwnerToken;
    const prevSyncOpId = activeSyncOpId;
    activeSyncOwnerToken = token;
    activeSyncOpId = opId;
    activeInFlightOpIds.add(opId);
    try {
      result = spec.execute(opId);
      if (window.__THE_SPACE_SIMULATE_TX_FINALIZE_FAIL) {
        throw new Error('Simulated failure during journal finalization.');
      }
      // Capture actual after snapshots & mark Committed
      const afterSnaps = {};
      for (const k of keys) afterSnaps[k] = localStorage.getItem(k);
      const j = loadJournal();
      const target = j.entries.find(e => e.opId === opId);
      if (target) {
        target.intendedAfterSnapshots = afterSnaps;
        target.status = 'Committed';
        target.completedAt = new Date().toISOString();
        saveJournal(j);
      }
      if (idempKey) {
        const idStore = loadIdempotencyStore();
        idStore.records[idempKey] = { idempotencyKey: idempKey, operationType: entry.operationType, payloadHash, status: 'Committed', opId, result, updatedAt: new Date().toISOString() };
        saveIdempotencyStore(idStore);
      }
      return result;
    } catch (err) {
      if (window.__THE_SPACE_SIMULATE_UNHANDLED_INTERRUPT) {
        throw err;
      }
      // Compensating rollback without overwriting unrelated newer revisions
      let rollbackConflict = false;
      try {
        if (window.__THE_SPACE_SIMULATE_ROLLBACK_FAIL) throw new Error('Simulated rollback failure.');
        // Validate rollback safety across ALL keys before restoring any
        for (const [k, prevVal] of Object.entries(beforeSnapshots)) {
          const curVal = localStorage.getItem(k);
          const curRev = readKeyRevision(curVal);
          if (expectedRevisions[k] !== undefined && curVal !== prevVal && curRev > expectedRevisions[k] + 1) {
            rollbackConflict = true;
            break;
          }
        }
        if (rollbackConflict) throw new Error('Unexpected newer revision detected during rollback.');
        for (const [k, prevVal] of Object.entries(beforeSnapshots)) {
          if (prevVal === null) localStorage.removeItem(k);
          else localStorage.setItem(k, prevVal);
        }
        for (const [k, prevVal] of Object.entries(beforeSnapshots)) {
          if (localStorage.getItem(k) !== prevVal) {
            throw new Error(`Post-rollback verification mismatch on ${k}.`);
          }
        }
        const j = loadJournal();
        const target = j.entries.find(e => e.opId === opId);
        if (target) {
          target.status = 'RolledBack';
          target.error = err.message;
          target.completedAt = new Date().toISOString();
          saveJournal(j);
        }
        if (idempKey) {
          const idStore = loadIdempotencyStore();
          idStore.records[idempKey] = { idempotencyKey: idempKey, operationType: entry.operationType, payloadHash, status: 'RolledBack', opId, updatedAt: new Date().toISOString() };
          saveIdempotencyStore(idStore);
        }
      } catch (rbErr) {
        runtimeRecoveryBlocked = true;
        let recPersisted = false;
        try {
          const j = loadJournal();
          const target = j.entries.find(e => e.opId === opId);
          if (target) {
            target.status = 'RecoveryRequired';
            target.error = `Op failed (${err.message}); Rollback failed (${rbErr.message})`;
            saveJournal(j);
            recPersisted = true;
          }
        } catch (e2) {}
        const recErr = new Error(`RECOVERY REQUIRED: ${err.message} (Rollback failed: ${rbErr.message}${recPersisted ? '' : '; journal persistence also failed'}).`);
        recErr.recoveryRequired = true;
        throw recErr;
      }
      throw err;
    } finally {
      activeInFlightOpIds.delete(opId);
      activeSyncOwnerToken = prevSyncToken;
      activeSyncOpId = prevSyncOpId;
    }
  }

  function getActiveOpId() {
    if (!activeSyncOwnerToken || !activeOwnerTokens.has(activeSyncOwnerToken)) return null;
    return activeSyncOpId;
  }

  async function acquireWriterLease() {
    if (!isLockSupported()) {
      throw new Error('Unsafe storage environment: reliable browser locking (navigator.locks) is unavailable.');
    }
    if (hasWriterLease) return true;
    if (writerLeaseAcquirePromise) {
      await writerLeaseAcquirePromise;
      return hasWriterLease;
    }
    writerLeaseAcquirePromise = new Promise((resolve, reject) => {
      navigator.locks.request(WRITER_LEASE_LOCK, { ifAvailable: true }, (lock) => {
        if (!lock) {
          writerLeaseAcquirePromise = null;
          reject(new Error('SINGLE-WRITER POLICY: Another active browser tab holds authoritative writer ownership. Close or reload that tab, or transfer writer ownership before writing.'));
          return;
        }
        hasWriterLease = true;
        resolve(true);
        return new Promise((releaseResolve) => {
          writerLeaseReleaseFn = () => {
            hasWriterLease = false;
            writerLeaseReleaseFn = null;
            writerLeaseAcquirePromise = null;
            releaseResolve();
          };
        });
      }).catch((err) => {
        hasWriterLease = false;
        writerLeaseReleaseFn = null;
        writerLeaseAcquirePromise = null;
        reject(err);
      });
    });
    return await writerLeaseAcquirePromise;
  }

  function releaseWriterOwnership() {
    if (activeOwnerTokens.size > 0) {
      throw new Error('Cannot release writer ownership while a coordinated operation is active.');
    }
    if (typeof writerLeaseReleaseFn === 'function') {
      writerLeaseReleaseFn();
      return true;
    }
    return false;
  }

  async function withSharedLock(label, asyncFn, parentToken = null) {
    if (!isLockSupported()) {
      throw new Error(`Unsafe storage environment: navigator.locks unavailable for ${label}.`);
    }
    if (parentToken && activeOwnerTokens.has(parentToken)) {
      return await asyncFn(parentToken);
    }
    await acquireWriterLease();
    return await navigator.locks.request(LOCK_NAME, async () => {
      const ownerToken = Symbol(label || 'lock');
      activeOwnerTokens.set(ownerToken, { label });
      try {
        return await asyncFn(ownerToken);
      } finally {
        activeOwnerTokens.delete(ownerToken);
      }
    });
  }

  async function runCoordinatedTransaction(spec) {
    if (!isLockSupported()) {
      throw new Error('Unsafe storage environment: reliable browser locking (navigator.locks) is unavailable. Multi-key write blocked to protect data.');
    }
    if (startupRecoveryPromise) {
      await startupRecoveryPromise;
    }
    return await withSharedLock(spec.operationType || 'tx', async (ownerToken) => {
      return runCoordinatedTransactionSync(spec, ownerToken);
    }, spec._txToken || null);
  }

  function clearRecoveryForTestOnly() {
    runtimeRecoveryBlocked = false;
    localStorage.removeItem(JOURNAL_KEY);
  }

  ensureStartupRecovery();

  window.THE_SPACE_TX_COORDINATOR = {
    JOURNAL_KEY,
    IDEMPOTENCY_KEY,
    LOCK_NAME,
    WRITER_LEASE_LOCK,
    isLockSupported,
    getActiveOpId,
    hasWriterOwnership: () => hasWriterLease,
    releaseWriterOwnership,
    getRecoveryStatus,
    runStartupRecovery: ensureStartupRecovery,
    withSharedLock,
    runCoordinatedTransactionSync,
    runCoordinatedTransaction,
    clearRecoveryForTestOnly
  };
})();


// ==========================================================================
// Authoritative Customer Master Service (SG-MEDIA-01A.1 — WP1/WP4)
// ==========================================================================
(function initCustomerService() {
  const CUST_KEY = 'THE_SPACE_CUSTOMERS_V1';
  const LEGACY_SUB_KEY = 'the_space_subscribers';
  const ORDERS_KEY = 'THE_SPACE_ORDERS_V1';
  const CONSENT_STATES = ['Not Given', 'Granted', 'Withdrawn', 'Legacy / Unverified'];
  const CUSTOMER_STATUSES = ['Active', 'Archived', 'Merged', 'Provisional'];
  const MANUAL_TAGS = ['VIP', 'Collector'];
  const CONSENT_NOTICE_VERSION = 'PDPA-UAT-V1-2026';

  function nowIso() { return new Date().toISOString(); }

  function generateImmutableId(prefix = 'CUS', existingSet = new Set()) {
    for (let i = 0; i < 16; i++) {
      const ts = Date.now().toString(36).toUpperCase();
      let rand = '';
      if (typeof crypto !== 'undefined' && crypto.getRandomValues) {
        const arr = new Uint8Array(4);
        crypto.getRandomValues(arr);
        rand = Array.from(arr).map(b => b.toString(16).padStart(2, '0')).join('').toUpperCase();
      } else {
        rand = Math.random().toString(36).slice(2, 10).toUpperCase();
      }
      const candidate = `${prefix}-${ts}-${rand}`;
      if (!existingSet.has(candidate)) return candidate;
    }
    throw new Error('Unable to generate collision-free Customer ID.');
  }

  function normalizeEmail(email) {
    return String(email || '').trim().toLowerCase();
  }

  function normalizePhone(phone) {
    const s = String(phone || '').trim();
    if (!s) return '';
    const hasPlus = s.startsWith('+');
    const digits = s.replace(/\D/g, '');
    if (!digits) return '';
    return hasPlus ? ('+' + digits) : digits;
  }

  function emptyState() {
    return {
      version: 1,
      revision: 0,
      updatedAt: nowIso(),
      migrationState: { schemaVersion: 1, lastMigratedAt: null, runs: 0, results: [] },
      customers: [],
      contactIdentifiers: [],
      newsletterSubscriptions: [],
      consentHistory: [],
      duplicateReviewQueue: [],
      mergeHistory: [],
      customerIdAliases: {}
    };
  }

  function loadRawStateOrThrow() {
    if (window.__THE_SPACE_SIMULATE_CUSTOMER_CORRUPT) {
      throw new Error('Customer Master storage is corrupted (Recovery Required).');
    }
    const raw = localStorage.getItem(CUST_KEY);
    if (!raw) return emptyState();
    let parsed;
    try {
      parsed = JSON.parse(raw);
    } catch (e) {
      throw new Error('Customer Master JSON is corrupted (Recovery Required).');
    }
    if (!parsed || typeof parsed !== 'object' || !Array.isArray(parsed.customers)) {
      throw new Error('Customer Master schema is invalid (Recovery Required).');
    }
    const base = emptyState();
    return {
      ...base,
      ...parsed,
      customers: Array.isArray(parsed.customers) ? parsed.customers : [],
      contactIdentifiers: Array.isArray(parsed.contactIdentifiers) ? parsed.contactIdentifiers : [],
      newsletterSubscriptions: Array.isArray(parsed.newsletterSubscriptions) ? parsed.newsletterSubscriptions : [],
      consentHistory: Array.isArray(parsed.consentHistory) ? parsed.consentHistory : [],
      duplicateReviewQueue: Array.isArray(parsed.duplicateReviewQueue) ? parsed.duplicateReviewQueue : [],
      mergeHistory: Array.isArray(parsed.mergeHistory) ? parsed.mergeHistory : [],
      customerIdAliases: (parsed.customerIdAliases && typeof parsed.customerIdAliases === 'object') ? parsed.customerIdAliases : {}
    };
  }

  function saveStateInternal(state) {
    if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
      throw new Error('Simulated storage failure during Customer Master write.');
    }
    state.revision = (Number(state.revision) || 0) + 1;
    state.updatedAt = nowIso();
    const activeOpId = window.THE_SPACE_TX_COORDINATOR && typeof window.THE_SPACE_TX_COORDINATOR.getActiveOpId === 'function'
      ? window.THE_SPACE_TX_COORDINATOR.getActiveOpId()
      : null;
    if (activeOpId) state._lastTxOpId = activeOpId;
    const serialized = JSON.stringify(state);
    localStorage.setItem(CUST_KEY, serialized);
    const verify = localStorage.getItem(CUST_KEY);
    if (verify !== serialized) {
      throw new Error('Customer Master post-write verification failed.');
    }
    return state;
  }

  function resolveEffectiveCustomerId(id, stateObj = null) {
    const st = stateObj || loadRawStateOrThrow();
    const aliases = st.customerIdAliases || {};
    let curr = id;
    const visited = new Set();
    while (curr && aliases[curr]) {
      if (visited.has(curr)) {
        throw new Error(`Circular customer alias cycle detected at ${curr}.`);
      }
      visited.add(curr);
      curr = aliases[curr];
    }
    return curr;
  }

  function getDisplayFallback(c) {
    if (!c) return '';
    return c.displayName || c.organizationName || c.primaryEmail || c.primaryPhone || c.customerId || '';
  }

  function syncCompatibilitySubscriberProjection(state) {
    if (window.__THE_SPACE_SIMULATE_LEGACY_PROJ_FAIL) {
      throw new Error('Simulated failure during legacy compatibility projection.');
    }
    // Only active Subscribed + Granted customers appear in compatibility projection
    const activeSubs = state.newsletterSubscriptions
      .filter(s => s && s.subscriptionStatus === 'Subscribed' && s.consentStatus === 'Granted')
      .map(s => ({
        email: s.emailNormalized,
        date: s.consentAt || s.updatedAt,
        customerId: s.customerId,
        consentStatus: s.consentStatus
      }));
    localStorage.setItem(LEGACY_SUB_KEY, JSON.stringify(activeSubs));
  }

  function addContactIdentifier(state, customerId, type, rawValue, normalizedValue, provenance, verificationStatus = 'Operational') {
    if (!normalizedValue) return null;
    const dup = state.contactIdentifiers.find(ci =>
      ci.customerId === customerId && ci.identifierType === type && ci.normalizedValue === normalizedValue
    );
    if (dup) return dup;
    const existingIds = new Set(state.contactIdentifiers.map(x => x.identifierId));
    const rec = {
      identifierId: generateImmutableId('CID', existingIds),
      customerId,
      identifierType: type,
      rawValue: String(rawValue || '').trim(),
      normalizedValue,
      verificationStatus,
      provenance: provenance || 'admin',
      isPrimary: true,
      createdAt: nowIso()
    };
    state.contactIdentifiers.push(rec);
    return rec;
  }

  function recordConsentEvent(state, customer, toStatus, { channel = 'email_newsletter', evidenceType = 'explicit_form', consentVersion = CONSENT_NOTICE_VERSION, source = 'unknown', address = '' }) {
    const fromStatus = customer.marketingConsentStatus || 'Not Given';
    const ts = nowIso();
    const existingIds = new Set(state.consentHistory.map(x => x.consentEventId));
    const evt = {
      consentEventId: generateImmutableId('CON', existingIds),
      customerId: customer.customerId,
      channel,
      address: normalizeEmail(address || customer.primaryEmail),
      fromStatus,
      toStatus,
      evidenceType,
      consentVersion: toStatus === 'Legacy / Unverified' ? null : consentVersion,
      source,
      recordedAt: toStatus === 'Legacy / Unverified' ? null : ts,
      createdAt: ts
    };
    state.consentHistory.unshift(evt);
    customer.marketingConsentStatus = toStatus;
    if (toStatus === 'Granted') {
      customer.marketingConsentAt = ts;
      customer.consentVersion = consentVersion;
      customer.consentSource = source;
      customer.withdrawnAt = null;
    } else if (toStatus === 'Withdrawn') {
      customer.withdrawnAt = ts;
    }
    return evt;
  }

  function queueDuplicateReview(state, { incomingSource, provisionalCustomerId, candidateCustomerIds, matchReasons, conflictingIdentifiers, sourceRecordRef }) {
    const existingIds = new Set(state.duplicateReviewQueue.map(x => x.reviewId));
    const item = {
      reviewId: generateImmutableId('DUP', existingIds),
      incomingSource,
      provisionalCustomerId: provisionalCustomerId || null,
      candidateCustomerIds: [...new Set(candidateCustomerIds || [])],
      matchReasons: matchReasons || [],
      conflictingIdentifiers: conflictingIdentifiers || [],
      sourceRecordRef: sourceRecordRef || null,
      resolutionStatus: 'Pending',
      decisionBy: null,
      decisionNotes: '',
      createdAt: nowIso(),
      resolvedAt: null
    };
    state.duplicateReviewQueue.unshift(item);
    return item;
  }

  function allKnownCustomerIds(state) {
    const s = new Set(state.customers.map(c => c.customerId));
    Object.keys(state.customerIdAliases || {}).forEach(k => s.add(k));
    return s;
  }

  function buildNewCustomer(state, input, opts = {}) {
    const ids = allKnownCustomerIds(state);
    const cid = opts.preserveId && !ids.has(opts.preserveId)
      ? opts.preserveId
      : generateImmutableId('CUS', ids);
    const ts = nowIso();
    const emailRaw = String(input.email || input.primaryEmail || '').trim();
    const emailNorm = normalizeEmail(emailRaw);
    const phoneRaw = String(input.phone || input.primaryPhone || '').trim();
    const phoneNorm = normalizePhone(phoneRaw);
    const disp = String(input.displayName || input.name || '').trim() || null;

    const cust = {
      customerId: cid,
      idOrigin: opts.idOrigin || 'generated_immutable',
      displayName: disp,
      firstName: input.firstName ? String(input.firstName).trim() : null,
      lastName: input.lastName ? String(input.lastName).trim() : null,
      preferredName: input.preferredName ? String(input.preferredName).trim() : null,
      organizationName: input.organizationName ? String(input.organizationName).trim() : null,
      customerType: input.customerType || (input.organizationName ? 'Organization' : (disp ? 'Individual' : 'Unknown')),
      preferredLanguage: input.preferredLanguage || 'en',
      primaryEmail: emailNorm || null,
      normalizedEmail: emailNorm || null,
      primaryPhone: phoneRaw || null,
      normalizedPhone: phoneNorm || null,
      countryCode: input.countryCode ? String(input.countryCode).trim() : null,
      country: input.country ? String(input.country).trim() : null,
      city: input.city ? String(input.city).trim() : null,
      preferredContactChannel: input.preferredContactChannel || input.channel || '',
      manualTags: Array.isArray(input.manualTags) ? input.manualTags.filter(t => MANUAL_TAGS.includes(t)) : [],
      status: opts.status || 'Active',
      mergedIntoCustomerId: null,
      marketingConsentStatus: opts.consentStatus || 'Not Given',
      marketingConsentAt: null,
      consentVersion: null,
      consentSource: null,
      withdrawnAt: null,
      contactPreferences: input.contactPreferences || {},
      internalNotes: [],
      activityLog: [{ id: 'ACT-' + Date.now().toString(36), action: 'Created', detail: `Created via ${opts.sourceSystem || 'admin'}`, actor: opts.actor || 'System', timestamp: ts }],
      statusHistory: [{ status: opts.status || 'Active', reason: `Initial state (${opts.sourceSystem || 'admin'})`, timestamp: ts }],
      sourceSystem: opts.sourceSystem || 'admin',
      sourceReference: opts.sourceReference || null,
      revision: 1,
      createdAt: ts,
      updatedAt: ts
    };
    state.customers.unshift(cust);
    if (emailNorm) addContactIdentifier(state, cid, 'email', emailRaw, emailNorm, opts.sourceSystem || 'admin');
    if (phoneNorm) addContactIdentifier(state, cid, 'phone', phoneRaw, phoneNorm, opts.sourceSystem || 'admin');
    return cust;
  }

  function resolveOrCreateCustomerForFlow(input, sourceFlow = 'enquiry') {
    const tx = window.THE_SPACE_TX_COORDINATOR;
    const exec = () => {
      const state = loadRawStateOrThrow();
      const emailNorm = normalizeEmail(input.email || input.primaryEmail);
      const phoneNorm = normalizePhone(input.phone || input.primaryPhone);
      const incomingName = String(input.displayName || input.name || '').trim();

      // Untrusted public customerId is ignored unless explicitly trusted internal ref
      if (input.trustedCustomerRefId) {
        const canon = resolveEffectiveCustomerId(input.trustedCustomerRefId, state);
        const target = state.customers.find(c => c.customerId === canon && c.status !== 'Merged');
        if (target) return { customerId: target.customerId, customer: target, resolution: 'trusted_ref' };
      }

      const active = state.customers.filter(c => c.status === 'Active');
      const emailMatches = emailNorm ? active.filter(c => c.normalizedEmail === emailNorm) : [];
      const phoneMatches = phoneNorm ? active.filter(c => c.normalizedPhone === phoneNorm) : [];

      // Conflict: Email matches A while Phone matches B
      if (emailMatches.length > 0 && phoneMatches.length > 0) {
        const emailIds = new Set(emailMatches.map(c => c.customerId));
        const phoneDiff = phoneMatches.some(c => !emailIds.has(c.customerId));
        if (phoneDiff) {
          const prov = buildNewCustomer(state, input, { status: 'Provisional', sourceSystem: sourceFlow });
          const candIds = [...emailMatches.map(c => c.customerId), ...phoneMatches.map(c => c.customerId)];
          queueDuplicateReview(state, {
            incomingSource: sourceFlow,
            provisionalCustomerId: prov.customerId,
            candidateCustomerIds: candIds,
            matchReasons: ['conflicting_email_and_phone'],
            conflictingIdentifiers: [emailNorm, phoneNorm],
            sourceRecordRef: input.sourceReference || null
          });
          saveStateInternal(state);
          return { customerId: prov.customerId, customer: prov, resolution: 'provisional_conflict' };
        }
      }

      // Multiple email matches (shared family/org email)
      if (emailMatches.length > 1) {
        const prov = buildNewCustomer(state, input, { status: 'Provisional', sourceSystem: sourceFlow });
        queueDuplicateReview(state, {
          incomingSource: sourceFlow,
          provisionalCustomerId: prov.customerId,
          candidateCustomerIds: emailMatches.map(c => c.customerId),
          matchReasons: ['shared_email_multiple_matches'],
          conflictingIdentifiers: [emailNorm]
        });
        saveStateInternal(state);
        return { customerId: prov.customerId, customer: prov, resolution: 'provisional_shared_email' };
      }

      // Single normalized email match
      if (emailMatches.length === 1) {
        const m = emailMatches[0];
        const phoneConflict = Boolean(phoneNorm && m.normalizedPhone && m.normalizedPhone !== phoneNorm);
        const nameConflict = Boolean(incomingName && m.displayName && m.displayName.toLowerCase() !== incomingName.toLowerCase());
        if (phoneConflict || nameConflict) {
          const prov = buildNewCustomer(state, input, { status: 'Provisional', sourceSystem: sourceFlow });
          queueDuplicateReview(state, {
            incomingSource: sourceFlow,
            provisionalCustomerId: prov.customerId,
            candidateCustomerIds: [m.customerId],
            matchReasons: [phoneConflict ? 'email_match_phone_conflict' : 'email_match_name_conflict'],
            conflictingIdentifiers: [emailNorm, phoneNorm || incomingName]
          });
          saveStateInternal(state);
          return { customerId: prov.customerId, customer: prov, resolution: 'provisional_email_conflict' };
        }
        // Safe operational auto-link without overwriting existing verified fields with empty values
        if (phoneNorm && !m.normalizedPhone) {
          m.primaryPhone = String(input.phone || '').trim();
          m.normalizedPhone = phoneNorm;
          addContactIdentifier(state, m.customerId, 'phone', m.primaryPhone, phoneNorm, sourceFlow);
        }
        if (incomingName && !m.displayName) m.displayName = incomingName;
        m.updatedAt = nowIso();
        m.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Linked', detail: `Linked ${sourceFlow}`, actor: 'System', timestamp: nowIso() });
        saveStateInternal(state);
        return { customerId: m.customerId, customer: m, resolution: 'auto_linked_email' };
      }

      // Phone-only match -> Provisional + Manual Review
      if (!emailNorm && phoneMatches.length >= 1) {
        const prov = buildNewCustomer(state, input, { status: 'Provisional', sourceSystem: sourceFlow });
        queueDuplicateReview(state, {
          incomingSource: sourceFlow,
          provisionalCustomerId: prov.customerId,
          candidateCustomerIds: phoneMatches.map(c => c.customerId),
          matchReasons: ['phone_only_match'],
          conflictingIdentifiers: [phoneNorm]
        });
        saveStateInternal(state);
        return { customerId: prov.customerId, customer: prov, resolution: 'provisional_phone_only' };
      }

      // New customer
      const created = buildNewCustomer(state, input, { status: 'Active', sourceSystem: sourceFlow });
      saveStateInternal(state);
      return { customerId: created.customerId, customer: created, resolution: 'created_new' };
    };

    if (!tx) throw new Error('Transaction coordinator unavailable.');
    return tx.runCoordinatedTransactionSync({
      operationType: `customer_resolve_${sourceFlow}`,
      keys: [CUST_KEY],
      execute: exec
    });
  }

  async function runCustTx(operationType, keys, fn, txOpts = {}) {
    const tx = window.THE_SPACE_TX_COORDINATOR;
    if (!tx || typeof tx.runCoordinatedTransaction !== 'function') {
      throw new Error('Transaction coordinator unavailable.');
    }
    return await tx.runCoordinatedTransaction({
      operationType,
      keys,
      idempotencyKey: txOpts.idempotencyKey,
      payloadSummary: txOpts.payloadSummary,
      execute: fn
    });
  }

  async function subscribeNewsletter({ email, source = 'newsletter_form', consentVersion = CONSENT_NOTICE_VERSION, explicitConsent = true, idempotencyKey }) {
    const emailNorm = normalizeEmail(email);
    if (!emailNorm || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailNorm)) {
      throw new Error('Please enter a valid email address.');
    }
    if (!explicitConsent) {
      throw new Error('Explicit marketing consent is required to subscribe.');
    }
    return await runCustTx('newsletter_subscribe', [CUST_KEY, LEGACY_SUB_KEY], () => {
      const state = loadRawStateOrThrow();
      const active = state.customers.filter(c => c.status === 'Active');
      const matches = active.filter(c => c.normalizedEmail === emailNorm);
      let cust;
      if (matches.length === 1) {
        cust = matches[0];
      } else if (matches.length > 1) {
        // Shared email: create/find dedicated subscriber or queue review without propagating consent to others
        cust = buildNewCustomer(state, { email: emailNorm }, { status: 'Provisional', sourceSystem: source });
        queueDuplicateReview(state, {
          incomingSource: source,
          provisionalCustomerId: cust.customerId,
          candidateCustomerIds: matches.map(c => c.customerId),
          matchReasons: ['newsletter_shared_email'],
          conflictingIdentifiers: [emailNorm]
        });
      } else {
        cust = buildNewCustomer(state, { email: emailNorm }, { status: 'Active', sourceSystem: source });
      }

      recordConsentEvent(state, cust, 'Granted', {
        channel: 'email_newsletter',
        evidenceType: 'explicit_form',
        consentVersion,
        source,
        address: emailNorm
      });

      const ts = nowIso();
      let sub = state.newsletterSubscriptions.find(s => s.customerId === cust.customerId && s.emailNormalized === emailNorm);
      if (!sub) {
        const subIds = new Set(state.newsletterSubscriptions.map(x => x.subscriptionId));
        sub = {
          subscriptionId: generateImmutableId('SUB', subIds),
          customerId: cust.customerId,
          emailNormalized: emailNorm,
          subscriptionStatus: 'Subscribed',
          consentStatus: 'Granted',
          consentAt: ts,
          consentSource: source,
          consentVersion,
          withdrawnAt: null,
          migrationDate: null,
          updatedAt: ts
        };
        state.newsletterSubscriptions.unshift(sub);
      } else {
        sub.subscriptionStatus = 'Subscribed';
        sub.consentStatus = 'Granted';
        sub.consentAt = ts;
        sub.consentSource = source;
        sub.consentVersion = consentVersion;
        sub.withdrawnAt = null;
        sub.updatedAt = ts;
      }

      saveStateInternal(state);
      syncCompatibilitySubscriberProjection(state);
      return { ok: true, customerId: cust.customerId, subscription: sub };
    }, { idempotencyKey, payloadSummary: { emailNorm, source } });
  }

  async function withdrawNewsletterConsent({ customerId, email, reason = 'Admin withdrawal' }) {
    return await runCustTx('newsletter_withdraw', [CUST_KEY, LEGACY_SUB_KEY], () => {
      const state = loadRawStateOrThrow();
      const canonId = customerId ? resolveEffectiveCustomerId(customerId, state) : null;
      const emailNorm = normalizeEmail(email);
      const cust = canonId
        ? state.customers.find(c => c.customerId === canonId)
        : state.customers.find(c => c.normalizedEmail === emailNorm && c.status !== 'Merged');
      if (!cust) throw new Error('Customer record not found for consent withdrawal.');

      const ts = nowIso();
      recordConsentEvent(state, cust, 'Withdrawn', {
        channel: 'email_newsletter',
        evidenceType: 'admin_withdrawal',
        source: reason,
        address: cust.primaryEmail || emailNorm
      });
      state.newsletterSubscriptions.forEach(s => {
        if (s.customerId === cust.customerId) {
          s.subscriptionStatus = 'Unsubscribed';
          s.consentStatus = 'Withdrawn';
          s.withdrawnAt = ts;
          s.updatedAt = ts;
        }
      });
      cust.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Consent Withdrawn', detail: reason, actor: 'Back Office Admin', timestamp: ts });
      saveStateInternal(state);
      syncCompatibilitySubscriberProjection(state);
      return { ok: true, customer: cust };
    });
  }

  async function createOrUpdateCustomer(input, expectedRevision = null) {
    return await runCustTx('customer_save', [CUST_KEY], () => {
      const state = loadRawStateOrThrow();
      const emailRaw = String(input.primaryEmail || input.email || '').trim();
      const emailNorm = normalizeEmail(emailRaw);
      const phoneRaw = String(input.primaryPhone || input.phone || '').trim();
      const phoneNorm = normalizePhone(phoneRaw);
      if (emailNorm && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailNorm)) {
        throw new Error('Invalid email address format.');
      }
      if (!String(input.displayName || '').trim() && !emailNorm && !phoneNorm) {
        throw new Error('Provide at least a Display Name, Email, or Telephone number.');
      }

      if (input.customerId) {
        const cust = state.customers.find(c => c.customerId === input.customerId);
        if (!cust) throw new Error(`Customer ${input.customerId} not found.`);
        if (expectedRevision !== null && cust.revision !== expectedRevision) {
          throw new Error('Cross-tab conflict: customer record was updated in another tab. Reload before saving.');
        }
        if (cust.status === 'Merged') throw new Error('Cannot directly edit a Merged customer.');
        cust.displayName = String(input.displayName || '').trim() || null;
        cust.firstName = input.firstName ? String(input.firstName).trim() : null;
        cust.lastName = input.lastName ? String(input.lastName).trim() : null;
        cust.organizationName = input.organizationName ? String(input.organizationName).trim() : null;
        cust.customerType = input.customerType || cust.customerType;
        cust.preferredLanguage = input.preferredLanguage || cust.preferredLanguage;
        cust.primaryEmail = emailNorm || null;
        cust.normalizedEmail = emailNorm || null;
        cust.primaryPhone = phoneRaw || null;
        cust.normalizedPhone = phoneNorm || null;
        cust.country = input.country ? String(input.country).trim() : null;
        cust.city = input.city ? String(input.city).trim() : null;
        cust.preferredContactChannel = String(input.preferredContactChannel || '').trim();
        if (Array.isArray(input.manualTags)) {
          cust.manualTags = input.manualTags.filter(t => MANUAL_TAGS.includes(t));
        }
        if (emailNorm) addContactIdentifier(state, cust.customerId, 'email', emailRaw, emailNorm, 'admin');
        if (phoneNorm) addContactIdentifier(state, cust.customerId, 'phone', phoneRaw, phoneNorm, 'admin');
        cust.revision = (Number(cust.revision) || 1) + 1;
        cust.updatedAt = nowIso();
        cust.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Updated', detail: 'Customer details updated', actor: 'Back Office Admin', timestamp: nowIso() });
        saveStateInternal(state);
        return cust;
      }

      const created = buildNewCustomer(state, input, { status: 'Active', sourceSystem: 'admin' });
      saveStateInternal(state);
      return created;
    }, {
      idempotencyKey: input && input.idempotencyKey,
      payloadSummary: {
        customerId: (input && input.customerId) || null,
        displayName: String((input && input.displayName) || '').trim(),
        firstName: (input && input.firstName) || null,
        lastName: (input && input.lastName) || null,
        organizationName: (input && input.organizationName) || null,
        customerType: (input && input.customerType) || null,
        preferredLanguage: (input && input.preferredLanguage) || null,
        primaryEmail: String((input && (input.primaryEmail || input.email)) || '').trim().toLowerCase(),
        primaryPhone: String((input && (input.primaryPhone || input.phone)) || '').trim(),
        country: (input && input.country) || null,
        city: (input && input.city) || null,
        preferredContactChannel: String((input && input.preferredContactChannel) || '').trim(),
        manualTags: Array.isArray(input && input.manualTags) ? [...input.manualTags].sort() : null
      }
    });
  }

  async function addCustomerNote(customerId, noteText, actor = 'Back Office Admin') {
    const txt = String(noteText || '').trim();
    if (!txt) throw new Error('Note text cannot be empty.');
    return await runCustTx('customer_note', [CUST_KEY], () => {
      const state = loadRawStateOrThrow();
      const cust = state.customers.find(c => c.customerId === customerId);
      if (!cust) throw new Error('Customer not found.');
      const ts = nowIso();
      cust.internalNotes.unshift({ noteId: 'NOTE-' + Date.now().toString(36), text: txt, actor, createdAt: ts });
      cust.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Note Added', detail: txt, actor, timestamp: ts });
      cust.updatedAt = ts;
      saveStateInternal(state);
      return cust;
    });
  }

  async function archiveCustomer(customerId, reason = 'Archived by Admin') {
    return await runCustTx('customer_archive', [CUST_KEY], () => {
      const state = loadRawStateOrThrow();
      const cust = state.customers.find(c => c.customerId === customerId);
      if (!cust) throw new Error('Customer not found.');
      if (cust.status === 'Merged') throw new Error('Merged customers cannot be archived.');
      const ts = nowIso();
      cust.status = 'Archived';
      cust.statusHistory.unshift({ status: 'Archived', reason, timestamp: ts });
      cust.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Archived', detail: reason, actor: 'Back Office Admin', timestamp: ts });
      cust.updatedAt = ts;
      saveStateInternal(state);
      return cust;
    });
  }

  async function mergeCustomers({ sourceCustomerId, targetCustomerId, reason = 'Manual duplicate merge', actor = 'Back Office Admin' }) {
    if (!sourceCustomerId || !targetCustomerId) throw new Error('Source and Target Customer IDs are required.');
    if (sourceCustomerId === targetCustomerId) throw new Error('Self-merge is prohibited.');
    return await runCustTx('customer_merge', [CUST_KEY, LEGACY_SUB_KEY], () => {
      const state = loadRawStateOrThrow();
      const src = state.customers.find(c => c.customerId === sourceCustomerId);
      const tgt = state.customers.find(c => c.customerId === targetCustomerId);
      if (!src || !tgt) throw new Error('Source or target customer does not exist.');
      if (src.status === 'Merged') throw new Error(`Source ${sourceCustomerId} is already merged.`);
      if (tgt.status === 'Merged' || tgt.status === 'Archived') throw new Error(`Target ${targetCustomerId} must be Active (found ${tgt.status}).`);

      // Check circular alias chain
      const resolvedTgt = resolveEffectiveCustomerId(targetCustomerId, state);
      if (resolvedTgt === sourceCustomerId) throw new Error('Circular alias cycle detected and rejected.');

      const ts = nowIso();
      // Preserve consent safely: NEVER broaden Not Given / Withdrawn to Granted
      if (src.marketingConsentStatus === 'Withdrawn' || tgt.marketingConsentStatus === 'Withdrawn') {
        if (tgt.marketingConsentStatus !== 'Withdrawn') {
          recordConsentEvent(state, tgt, 'Withdrawn', { source: `Merge preserved withdrawal from ${sourceCustomerId}`, evidenceType: 'admin_withdrawal' });
        }
      }

      // Merge tags & notes non-destructively
      tgt.manualTags = [...new Set([...(tgt.manualTags || []), ...(src.manualTags || [])])];
      tgt.internalNotes = [...(tgt.internalNotes || []), ...(src.internalNotes || [])];
      if (!tgt.primaryEmail && src.primaryEmail) { tgt.primaryEmail = src.primaryEmail; tgt.normalizedEmail = src.normalizedEmail; }
      if (!tgt.primaryPhone && src.primaryPhone) { tgt.primaryPhone = src.primaryPhone; tgt.normalizedPhone = src.normalizedPhone; }

      // Re-point subscriptions & contactIdentifiers non-destructively
      state.newsletterSubscriptions.forEach(s => {
        if (s.customerId === sourceCustomerId) {
          s.customerId = targetCustomerId;
          if (tgt.marketingConsentStatus === 'Withdrawn') {
            s.subscriptionStatus = 'Unsubscribed';
            s.consentStatus = 'Withdrawn';
          }
        }
      });
      state.contactIdentifiers.forEach(ci => {
        if (ci.customerId === sourceCustomerId) ci.customerId = targetCustomerId;
      });

      src.status = 'Merged';
      src.mergedIntoCustomerId = targetCustomerId;
      src.updatedAt = ts;
      src.statusHistory.unshift({ status: 'Merged', reason: `Merged into ${targetCustomerId}`, timestamp: ts });
      state.customerIdAliases[sourceCustomerId] = targetCustomerId;

      state.duplicateReviewQueue.forEach(q => {
        if (q.resolutionStatus === 'Pending' && (q.provisionalCustomerId === sourceCustomerId || q.candidateCustomerIds.includes(sourceCustomerId))) {
          q.resolutionStatus = 'Merged';
          q.decisionBy = actor;
          q.decisionNotes = reason;
          q.resolvedAt = ts;
        }
      });

      const mergeIds = new Set(state.mergeHistory.map(m => m.mergeId));
      const mRec = {
        mergeId: generateImmutableId('MRG', mergeIds),
        sourceCustomerId,
        targetCustomerId,
        reason,
        consentPreserved: tgt.marketingConsentStatus,
        mergedBy: actor,
        mergedAt: ts
      };
      state.mergeHistory.unshift(mRec);
      tgt.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Merged', detail: `Absorbed ${sourceCustomerId} (${reason})`, actor, timestamp: ts });
      tgt.revision = (Number(tgt.revision) || 1) + 1;
      tgt.updatedAt = ts;

      saveStateInternal(state);
      syncCompatibilitySubscriberProjection(state);
      return { ok: true, mergeRecord: mRec, target: tgt };
    });
  }

  function migrateLegacyCustomersSync({ dryRun = true, internalInImport = false, _txToken = null } = {}) {
    const exec = () => {
      const state = loadRawStateOrThrow();
      const summary = { dryRun, created: 0, linked: 0, alreadyMigrated: 0, invalidRecords: 0, duplicateCandidates: 0, idCollisions: 0, unresolvedReferences: 0, errors: [] };
      const ordRaw = localStorage.getItem(ORDERS_KEY);
      const ord = ordRaw ? JSON.parse(ordRaw) : { customerRefs: [] };
      const refs = Array.isArray(ord.customerRefs) ? ord.customerRefs : [];
      const subRaw = localStorage.getItem(LEGACY_SUB_KEY);
      const subs = subRaw ? JSON.parse(subRaw) : [];

      const existingIds = allKnownCustomerIds(state);
      const seenBatchById = new Map();
      for (const cr of refs) {
        if (!cr || !cr.customerRefId) { summary.invalidRecords++; continue; }
        const snap = cr.contactSnapshot || {};
        const emailNorm = normalizeEmail(cr.emailNormalized || snap.email);
        const existingById = state.customers.find(c => c.customerId === cr.customerRefId);
        const batchEmail = seenBatchById.get(cr.customerRefId);

        if (existingById || batchEmail !== undefined) {
          const baselineEmail = existingById ? existingById.normalizedEmail : batchEmail;
          if (emailNorm && baselineEmail && baselineEmail !== emailNorm) {
            const alreadyHandled = state.customers.some(c => c.sourceReference === cr.customerRefId && c.normalizedEmail === emailNorm)
              || state.duplicateReviewQueue.some(q => q.sourceRecordRef === cr.customerRefId && (q.conflictingIdentifiers || []).includes(emailNorm));
            if (alreadyHandled) {
              summary.alreadyMigrated++;
            } else {
              summary.idCollisions++;
              summary.duplicateCandidates++;
              if (!dryRun) {
                const prov = buildNewCustomer(state, { ...snap, email: emailNorm }, { status: 'Provisional', sourceSystem: 'legacy_collision', sourceReference: cr.customerRefId });
                queueDuplicateReview(state, {
                  incomingSource: 'migration',
                  provisionalCustomerId: prov.customerId,
                  candidateCustomerIds: [existingById ? existingById.customerId : cr.customerRefId],
                  matchReasons: ['legacy_id_collision'],
                  conflictingIdentifiers: [cr.customerRefId, emailNorm],
                  sourceRecordRef: cr.customerRefId
                });
              }
            }
          } else {
            summary.alreadyMigrated++;
          }
          continue;
        }
        seenBatchById.set(cr.customerRefId, emailNorm);
        summary.created++;
        if (!dryRun) {
          buildNewCustomer(state, { ...snap, email: emailNorm }, {
            preserveId: existingIds.has(cr.customerRefId) ? null : cr.customerRefId,
            idOrigin: 'legacy_migrated',
            status: 'Active',
            sourceSystem: 'legacy_customerRefs',
            sourceReference: cr.customerRefId
          });
          existingIds.add(cr.customerRefId);
        }
      }

      if (Array.isArray(subs)) {
        for (const ls of subs) {
          const emailNorm = normalizeEmail(ls && ls.email);
          if (!emailNorm) { summary.invalidRecords++; continue; }
          const existingSub = state.newsletterSubscriptions.find(s => s.emailNormalized === emailNorm);
          if (existingSub) { summary.alreadyMigrated++; continue; }
          const matchingCust = state.customers.find(c => c.normalizedEmail === emailNorm && c.status !== 'Merged');
          if (matchingCust) {
            summary.linked++;
            if (!dryRun) {
              // Never reactivate Withdrawn
              const st = matchingCust.marketingConsentStatus === 'Withdrawn' ? 'Withdrawn' : (ls.consentStatus === 'Granted' ? 'Granted' : 'Legacy / Unverified');
              if (matchingCust.marketingConsentStatus === 'Not Given') matchingCust.marketingConsentStatus = st;
              const subIds = new Set(state.newsletterSubscriptions.map(x => x.subscriptionId));
              state.newsletterSubscriptions.push({
                subscriptionId: generateImmutableId('SUB', subIds),
                customerId: matchingCust.customerId,
                emailNormalized: emailNorm,
                subscriptionStatus: st === 'Withdrawn' ? 'Unsubscribed' : 'Legacy',
                consentStatus: st,
                consentAt: null,
                consentSource: 'legacy_the_space_subscribers',
                consentVersion: null,
                withdrawnAt: null,
                migrationDate: nowIso(),
                updatedAt: ls.date || nowIso()
              });
            }
          } else {
            summary.created++;
            if (!dryRun) {
              const cust = buildNewCustomer(state, { email: emailNorm }, {
                status: 'Active',
                consentStatus: 'Legacy / Unverified',
                sourceSystem: 'legacy_the_space_subscribers'
              });
              recordConsentEvent(state, cust, 'Legacy / Unverified', {
                evidenceType: 'legacy_import_no_evidence',
                consentVersion: null,
                source: 'legacy_the_space_subscribers',
                address: emailNorm
              });
              const subIds = new Set(state.newsletterSubscriptions.map(x => x.subscriptionId));
              state.newsletterSubscriptions.push({
                subscriptionId: generateImmutableId('SUB', subIds),
                customerId: cust.customerId,
                emailNormalized: emailNorm,
                subscriptionStatus: 'Legacy',
                consentStatus: 'Legacy / Unverified',
                consentAt: null,
                consentSource: 'legacy_the_space_subscribers',
                consentVersion: null,
                withdrawnAt: null,
                migrationDate: nowIso(),
                updatedAt: ls.date || nowIso()
              });
            }
          }
        }
      }

      if (!dryRun) {
        state.migrationState.lastMigratedAt = nowIso();
        state.migrationState.runs = (state.migrationState.runs || 0) + 1;
        state.migrationState.results.unshift({ ...summary, ranAt: nowIso() });
        saveStateInternal(state);
      }
      return summary;
    };

    if (dryRun) {
      return exec();
    }
    if (internalInImport) {
      return window.THE_SPACE_TX_COORDINATOR.runCoordinatedTransactionSync({
        operationType: 'legacy_customer_migration_import',
        keys: [CUST_KEY],
        execute: exec
      }, _txToken);
    }
    return runCustTx('legacy_customer_migration', [CUST_KEY], exec);
  }

  function migrateLegacyCustomers(opts = {}) {
    return migrateLegacyCustomersSync(opts);
  }

  function getDashboardCustomerMetrics() {
    const state = loadRawStateOrThrow();
    const ordSvc = window.THE_SPACE_ORDER_SERVICE;
    const ordState = ordSvc ? ordSvc.getState() : { enquiries: [], orders: [], paymentRecords: [] };
    const canonical = state.customers.filter(c => c.status !== 'Merged');

    const enqCustSet = new Set();
    for (const e of (ordState.enquiries || [])) {
      if (e.customerRefId) enqCustSet.add(resolveEffectiveCustomerId(e.customerRefId, state));
    }
    const ordCustSet = new Set();
    const compCustSet = new Set();
    const compCountByCust = new Map();
    let grossCompletedCents = 0;
    let outstandingCents = 0;

    for (const o of (ordState.orders || [])) {
      const cid = o.customerRefId ? resolveEffectiveCustomerId(o.customerRefId, state) : null;
      if (cid) ordCustSet.add(cid);
      const isCompletedPurchase = o.saleConfirmed === true && o.orderStatus !== 'Cancelled';
      if (isCompletedPurchase) {
        grossCompletedCents += Number(o.totalCents || 0);
        if (cid) {
          compCustSet.add(cid);
          compCountByCust.set(cid, (compCountByCust.get(cid) || 0) + 1);
        }
      }
      if (o.orderStatus !== 'Cancelled' && ordSvc) {
        const ps = ordSvc.computePaymentSummary(o.orderId, o.totalCents);
        outstandingCents += Number(ps.outstandingCents || 0);
      }
    }

    let totalPaidCents = 0;
    let totalRefundsCents = 0;
    for (const p of (ordState.paymentRecords || [])) {
      if (p.recordType === 'refund') totalRefundsCents += Number(p.amountCents || 0);
      else totalPaidCents += Number(p.amountCents || 0);
    }

    const collectorsCount = canonical.filter(c => (c.manualTags || []).includes('Collector') || compCustSet.has(c.customerId)).length;
    const repeatCount = [...compCountByCust.values()].filter(n => n >= 2).length;
    const activeSubsCount = canonical.filter(c => c.marketingConsentStatus === 'Granted' && state.newsletterSubscriptions.some(s => s.customerId === c.customerId && s.subscriptionStatus === 'Subscribed')).length;
    const legacySubsCount = canonical.filter(c => c.marketingConsentStatus === 'Legacy / Unverified').length;

    return {
      totalCustomers: canonical.length,
      activeCustomers: canonical.filter(c => c.status === 'Active').length,
      archivedCustomers: canonical.filter(c => c.status === 'Archived').length,
      mergedCustomers: state.customers.filter(c => c.status === 'Merged').length,
      newsletterSubscribers: activeSubsCount,
      legacyUnverifiedSubscribers: legacySubsCount,
      customersWithEnquiries: enqCustSet.size,
      customersWithOrders: ordCustSet.size,
      customersWithCompletedPurchases: compCustSet.size,
      collectors: collectorsCount,
      vipCustomers: canonical.filter(c => (c.manualTags || []).includes('VIP')).length,
      repeatCustomers: repeatCount,
      outstandingEnquiries: (ordState.enquiries || []).filter(e => ['New', 'Contacted', 'Quoted'].includes(e.enquiryStatus)).length,
      grossCompletedPurchaseCents: grossCompletedCents,
      totalRecordedPaymentsCents: totalPaidCents,
      totalRefundsCents,
      netPaidCents: Math.max(0, totalPaidCents - totalRefundsCents),
      outstandingBalanceCents: outstandingCents
    };
  }

  async function resolveDuplicateKeepSeparate(reviewId, notes = 'Kept separate by Admin', actor = 'Back Office Admin') {
    return await runCustTx('duplicate_keep_separate', [CUST_KEY], () => {
      const state = loadRawStateOrThrow();
      const qItem = state.duplicateReviewQueue.find(x => x.reviewId === reviewId);
      if (!qItem) throw new Error('Duplicate review item not found.');
      const ts = nowIso();
      if (qItem.provisionalCustomerId) {
        const pCust = state.customers.find(c => c.customerId === qItem.provisionalCustomerId);
        if (pCust && pCust.status === 'Provisional') {
          pCust.status = 'Active';
          pCust.statusHistory.unshift({ status: 'Active', reason: `Keep Separate (${reviewId})`, timestamp: ts });
          pCust.activityLog.unshift({ id: 'ACT-' + Date.now().toString(36), action: 'Resolved Keep Separate', detail: notes, actor, timestamp: ts });
          pCust.updatedAt = ts;
        }
      }
      qItem.resolutionStatus = 'KeepSeparate';
      qItem.decisionBy = actor;
      qItem.decisionNotes = notes;
      qItem.resolvedAt = ts;
      saveStateInternal(state);
      return qItem;
    });
  }

  window.THE_SPACE_CUSTOMER_SERVICE = {
    STORAGE_KEY: CUST_KEY,
    CONSENT_STATES,
    CUSTOMER_STATUSES,
    MANUAL_TAGS,
    getState: loadRawStateOrThrow,
    resolveEffectiveCustomerId,
    getDisplayFallback,
    resolveOrCreateCustomerForFlow,
    createOrUpdateCustomer,
    addCustomerNote,
    archiveCustomer,
    mergeCustomers,
    resolveDuplicateKeepSeparate,
    subscribeNewsletter,
    withdrawNewsletterConsent,
    migrateLegacyCustomers,
    getDashboardCustomerMetrics
  };
})();

// ==========================================================================
// Unified FrontEnd Footer Newsletter Capture (SG-MEDIA-01A.1 — WP4)
// ==========================================================================
document.addEventListener('click', async function handleFooterNewsletterClick(e) {
  const btn = e.target && e.target.closest ? e.target.closest('footer button') : null;
  if (!btn) return;
  const input = btn.previousElementSibling;
  if (!input || input.tagName !== 'INPUT') return;
  const email = String(input.value || '').trim();
  if (!email) return; // Allow existing empty click (e.g. openSplashModal)
  e.preventDefault();
  e.stopImmediatePropagation();
  try {
    if (window.THE_SPACE_CUSTOMER_SERVICE) {
      await window.THE_SPACE_CUSTOMER_SERVICE.subscribeNewsletter({
        email,
        source: 'footer_newsletter',
        explicitConsent: true
      });
      input.value = '';
      if (typeof toast === 'function') toast('Subscribed: ' + email);
    }
  } catch (err) {
    if (typeof toast === 'function') toast(err.message || 'Unable to subscribe');
  }
}, true);


// ==========================================================================
// SG-CMS-01 — Content & Spaces Management Service (CI4/MySQL Migration-Ready)
// ==========================================================================
(function initCmsAndSpacesService() {
  const CONTENT_KEY = 'THE_SPACE_CONTENT_V1';
  const SPACES_KEY = 'THE_SPACE_SPACES_V1';

  const DEFAULT_CONTENT_SECTIONS = [
    {
      id: 'cms-home-hero',
      sectionKey: 'home_hero',
      pageKey: 'home',
      label: 'Homepage Hero',
      eyebrow: 'A cultural project from Thailand',
      title: 'The Space between things.',
      body: 'Where art meets wine, public policy meets the way we live, and health is part of the conversation. A growing network of places, each with its own theme, beginning in Sansai, Chiang Mai.',
      heroMediaId: null,
      displayOrder: 1,
      status: 'published',
      isDefault: true
    },
    {
      id: 'cms-home-threads',
      sectionKey: 'home_threads',
      pageKey: 'home',
      label: 'Homepage Five Threads Heading',
      eyebrow: 'Five threads',
      title: 'One project, five conversations',
      body: '',
      heroMediaId: null,
      displayOrder: 2,
      status: 'published',
      isDefault: true
    },
    {
      id: 'cms-home-featured-space',
      sectionKey: 'home_featured_space',
      pageKey: 'home',
      label: 'Homepage Featured Space',
      eyebrow: 'Space No. 01 · Now open',
      title: 'Sansai Art Space',
      body: 'A midcentury Thai house reopened as a gallery: warm white walls, teak floors, and a garden under old trees. The first physical home of The Space.',
      heroMediaId: null,
      displayOrder: 3,
      status: 'published',
      isDefault: true
    },
    {
      id: 'cms-home-journal',
      sectionKey: 'home_journal',
      pageKey: 'home',
      label: 'Homepage Journal Heading',
      eyebrow: 'Journal',
      title: 'Recent writing',
      body: '',
      heroMediaId: null,
      displayOrder: 4,
      status: 'published',
      isDefault: true
    },
    {
      id: 'cms-home-events',
      sectionKey: 'home_events',
      pageKey: 'home',
      label: 'Homepage Events Heading',
      eyebrow: 'Upcoming',
      title: 'Events',
      body: '',
      heroMediaId: null,
      displayOrder: 5,
      status: 'published',
      isDefault: true
    },
    {
      id: 'cms-sansai-about',
      sectionKey: 'sansai_about',
      pageKey: 'sansai',
      label: 'Sansai About Section',
      eyebrow: 'The house',
      title: 'A home that works like a gallery',
      body: 'A heritage house in the tropical Thai mid-century style, renovated with a light hand. Dark-stained timber above, a warm-white curved drum below, black steel frames, and polished teak and parquet floors throughout.',
      heroMediaId: null,
      displayOrder: 6,
      status: 'published',
      isDefault: true
    },
    {
      id: 'cms-spaces-intro',
      sectionKey: 'spaces_intro',
      pageKey: 'spaces',
      label: 'Spaces Directory Intro',
      eyebrow: 'The network',
      title: 'Spaces',
      body: 'Each Space is a physical place with its own microsite, programme and shop, connected by shared journal, events and membership.',
      heroMediaId: null,
      displayOrder: 7,
      status: 'published',
      isDefault: true
    }
  ];

  const DEFAULT_SPACES = [
    {
      id: 'space-01-sansai',
      spaceNo: '01',
      name: 'Sansai Art Space',
      slug: 'sansai',
      theme: 'Art · Heritage house · Garden',
      shortDescription: 'A midcentury Thai house turned gallery. Inaugural exhibition: Narongchai Pratummat.',
      fullDescription: 'A heritage house in the tropical Thai mid-century style, renovated with a light hand. Dark-stained timber above, a warm-white curved drum below, black steel frames, and polished teak and parquet floors throughout.',
      location: 'Sansai, Chiang Mai',
      address: 'San Sai District, Chiang Mai 50210, Thailand',
      openingHours: 'Wednesday – Sunday: 10:00 AM – 6:00 PM (Closed Monday & Tuesday for conservation)',
      contactPhone: '+66 (0) 53 123 456',
      contactEmail: 'hello@thespace.gallery',
      lineHandle: '@thespace',
      heroMediaId: null,
      legacyImgKey: 'day',
      additionalMediaIds: [],
      displayOrder: 1,
      open: true,
      status: 'published',
      isDefault: true
    },
    {
      id: 'space-02',
      spaceNo: '02',
      name: 'Future Space 02',
      slug: 'space-02',
      theme: 'Wine & the table',
      shortDescription: 'A planned Space for wine, food and conversation.',
      fullDescription: '',
      location: 'Location TBC',
      address: '',
      openingHours: 'TBC',
      contactPhone: '',
      contactEmail: '',
      lineHandle: '',
      heroMediaId: null,
      legacyImgKey: null,
      additionalMediaIds: [],
      displayOrder: 2,
      open: false,
      status: 'published',
      isDefault: true
    },
    {
      id: 'space-03',
      spaceNo: '03',
      name: 'Future Space 03',
      slug: 'space-03',
      theme: 'Policy & ideas',
      shortDescription: 'A planned forum for public policy dialogues and labs.',
      fullDescription: '',
      location: 'Location TBC',
      address: '',
      openingHours: 'TBC',
      contactPhone: '',
      contactEmail: '',
      lineHandle: '',
      heroMediaId: null,
      legacyImgKey: null,
      additionalMediaIds: [],
      displayOrder: 3,
      open: false,
      status: 'published',
      isDefault: true
    },
    {
      id: 'space-04',
      spaceNo: '04',
      name: 'Future Space 04',
      slug: 'space-04',
      theme: 'Health & way of life',
      shortDescription: 'A planned Space for wellbeing and living well.',
      fullDescription: '',
      location: 'Location TBC',
      address: '',
      openingHours: 'TBC',
      contactPhone: '',
      contactEmail: '',
      lineHandle: '',
      heroMediaId: null,
      legacyImgKey: null,
      additionalMediaIds: [],
      displayOrder: 4,
      open: false,
      status: 'published',
      isDefault: true
    }
  ];

  function clone(obj) {
    return JSON.parse(JSON.stringify(obj));
  }

  function cleanText(val) {
    return String(val == null ? '' : val).trim();
  }

  function loadContentState() {
    let stored = null;
    try {
      const raw = localStorage.getItem(CONTENT_KEY);
      if (raw) stored = JSON.parse(raw);
    } catch (e) { stored = null; }
    const sections = stored && Array.isArray(stored.sections) ? stored.sections : [];
    const byKey = new Map(sections.map(s => [s.sectionKey, s]));
    const merged = DEFAULT_CONTENT_SECTIONS.map(def => byKey.has(def.sectionKey) ? { ...clone(def), ...clone(byKey.get(def.sectionKey)) } : clone(def));
    const defaultKeys = new Set(DEFAULT_CONTENT_SECTIONS.map(d => d.sectionKey));
    for (const sec of sections) {
      if (sec && sec.sectionKey && !defaultKeys.has(sec.sectionKey)) merged.push(clone(sec));
    }
    return {
      version: 1,
      updatedAt: (stored && stored.updatedAt) || null,
      sections: merged.sort((a, b) => (Number(a.displayOrder) || 0) - (Number(b.displayOrder) || 0))
    };
  }

  function loadSpacesState() {
    let stored = null;
    try {
      const raw = localStorage.getItem(SPACES_KEY);
      if (raw) stored = JSON.parse(raw);
    } catch (e) { stored = null; }
    const list = stored && Array.isArray(stored.spaces) ? stored.spaces : [];
    const byId = new Map(list.map(s => [s.id, s]));
    const merged = DEFAULT_SPACES.map(def => byId.has(def.id) ? { ...clone(def), ...clone(byId.get(def.id)) } : clone(def));
    const defaultIds = new Set(DEFAULT_SPACES.map(d => d.id));
    for (const sp of list) {
      if (sp && sp.id && !defaultIds.has(sp.id)) merged.push(clone(sp));
    }
    return {
      version: 1,
      updatedAt: (stored && stored.updatedAt) || null,
      spaces: merged.sort((a, b) => (Number(a.displayOrder) || 0) - (Number(b.displayOrder) || 0))
    };
  }

  function getContentSections(opts = {}) {
    const state = loadContentState();
    if (opts.includeDrafts) return state.sections;
    return state.sections.filter(s => s.status === 'published');
  }

  function getPublishedSection(sectionKey) {
    const key = cleanText(sectionKey);
    if (!key) return null;
    return getContentSections({ includeDrafts: false }).find(s => s.sectionKey === key) || null;
  }

  function getSpaces(opts = {}) {
    const state = loadSpacesState();
    if (opts.includeDrafts) return state.spaces;
    return state.spaces.filter(s => s.status === 'published');
  }

  function getSpaceByIdOrSlug(idOrSlug, opts = {}) {
    const key = cleanText(idOrSlug).toLowerCase();
    if (!key) return null;
    return getSpaces(opts).find(s => String(s.id).toLowerCase() === key || String(s.slug).toLowerCase() === key) || null;
  }

  function writeCmsKey(key, state) {
    if (window.__THE_SPACE_SIMULATE_STORAGE_FAIL) {
      throw new Error('Simulated storage failure during CMS write.');
    }
    localStorage.setItem(key, JSON.stringify(state));
  }

  async function runCmsTx(operationType, keys, fn) {
    const tx = window.THE_SPACE_TX_COORDINATOR;
    if (!tx || typeof tx.runCoordinatedTransaction !== 'function') {
      throw new Error('Transaction coordinator unavailable.');
    }
    return await tx.runCoordinatedTransaction({
      operationType,
      keys,
      execute: fn
    });
  }

  async function saveContentSection(input) {
    const sectionKey = cleanText(input && input.sectionKey);
    const title = cleanText(input && input.title);
    if (!sectionKey || !/^[a-z0-9_-]+$/i.test(sectionKey)) {
      throw new Error('Section key is required and must use letters, numbers, underscores, or hyphens.');
    }
    if (!title) {
      throw new Error('Content title is required.');
    }
    const status = input.status === 'draft' ? 'draft' : 'published';
    const orderNum = Number(input.displayOrder);
    if (!Number.isFinite(orderNum) || orderNum < 0) {
      throw new Error('Display order must be a non-negative number.');
    }

    return await runCmsTx('cms_content_save', [CONTENT_KEY], () => {
      const state = loadContentState();
      const now = new Date().toISOString();
      const idx = state.sections.findIndex(s => s.sectionKey === sectionKey);
      const prev = idx >= 0 ? state.sections[idx] : null;
      const record = {
        id: (prev && prev.id) || `cms-${sectionKey}`,
        sectionKey,
        pageKey: cleanText(input.pageKey) || (prev && prev.pageKey) || 'home',
        label: cleanText(input.label) || (prev && prev.label) || sectionKey,
        eyebrow: cleanText(input.eyebrow),
        title,
        body: cleanText(input.body),
        heroMediaId: input.heroMediaId === undefined ? (prev ? prev.heroMediaId : null) : (cleanText(input.heroMediaId) || null),
        displayOrder: Math.floor(orderNum),
        status,
        isDefault: prev ? !!prev.isDefault : false,
        createdAt: (prev && prev.createdAt) || now,
        updatedAt: now
      };
      if (idx >= 0) state.sections[idx] = record;
      else state.sections.push(record);
      state.updatedAt = now;
      writeCmsKey(CONTENT_KEY, state);
      return clone(record);
    });
  }

  async function deleteContentSection(sectionKey) {
    const key = cleanText(sectionKey);
    const isDefault = DEFAULT_CONTENT_SECTIONS.some(d => d.sectionKey === key);
    if (isDefault) {
      throw new Error('Default website sections cannot be deleted; set status to Draft or edit their fields.');
    }
    return await runCmsTx('cms_content_delete', [CONTENT_KEY], () => {
      const state = loadContentState();
      const next = state.sections.filter(s => s.sectionKey !== key);
      if (next.length === state.sections.length) throw new Error('Content section not found.');
      state.sections = next;
      state.updatedAt = new Date().toISOString();
      writeCmsKey(CONTENT_KEY, state);
      return true;
    });
  }

  async function saveSpace(input) {
    const name = cleanText(input && input.name);
    let slug = cleanText(input && input.slug).toLowerCase();
    if (!name) throw new Error('Space name is required.');
    if (!slug || !/^[a-z0-9-]+$/.test(slug)) {
      throw new Error('Space slug is required and must contain only lowercase letters, numbers, and hyphens.');
    }
    const id = cleanText(input && input.id) || `space-${slug}-${Date.now().toString(36)}`;
    if (id === 'space-01-sansai') {
      slug = 'sansai'; // Preserve approved Sansai identity
    }
    const orderNum = Number(input.displayOrder);
    if (!Number.isFinite(orderNum) || orderNum < 0) {
      throw new Error('Display order must be a non-negative number.');
    }
    const status = input.status === 'draft' ? 'draft' : 'published';

    return await runCmsTx('cms_space_save', [SPACES_KEY], () => {
      const state = loadSpacesState();
      const now = new Date().toISOString();
      const dupSlug = state.spaces.find(s => s.slug === slug && s.id !== id);
      if (dupSlug) throw new Error(`Space slug "${slug}" is already in use.`);
      const idx = state.spaces.findIndex(s => s.id === id);
      const prev = idx >= 0 ? state.spaces[idx] : null;
      const record = {
        id,
        spaceNo: cleanText(input.spaceNo) || (prev && prev.spaceNo) || String(state.spaces.length + 1).padStart(2, '0'),
        name,
        slug,
        theme: cleanText(input.theme),
        shortDescription: cleanText(input.shortDescription),
        fullDescription: cleanText(input.fullDescription),
        location: cleanText(input.location) || 'Location TBC',
        address: cleanText(input.address),
        openingHours: cleanText(input.openingHours) || 'TBC',
        contactPhone: cleanText(input.contactPhone),
        contactEmail: cleanText(input.contactEmail),
        lineHandle: cleanText(input.lineHandle),
        heroMediaId: input.heroMediaId === undefined ? (prev ? prev.heroMediaId : null) : (cleanText(input.heroMediaId) || null),
        legacyImgKey: (prev && prev.legacyImgKey) || null,
        additionalMediaIds: Array.isArray(input.additionalMediaIds)
          ? input.additionalMediaIds.map(cleanText).filter(Boolean)
          : ((prev && Array.isArray(prev.additionalMediaIds)) ? prev.additionalMediaIds : []),
        displayOrder: Math.floor(orderNum),
        open: input.open !== undefined ? !!input.open : (prev ? !!prev.open : true),
        status,
        isDefault: prev ? !!prev.isDefault : false,
        createdAt: (prev && prev.createdAt) || now,
        updatedAt: now
      };
      if (idx >= 0) state.spaces[idx] = record;
      else state.spaces.push(record);
      state.updatedAt = now;
      writeCmsKey(SPACES_KEY, state);
      return clone(record);
    });
  }

  async function deleteSpace(spaceId) {
    const id = cleanText(spaceId);
    if (DEFAULT_SPACES.some(d => d.id === id)) {
      throw new Error('Default Spaces cannot be deleted; set status to Draft instead.');
    }
    return await runCmsTx('cms_space_delete', [SPACES_KEY], () => {
      const state = loadSpacesState();
      const next = state.spaces.filter(s => s.id !== id);
      if (next.length === state.spaces.length) throw new Error('Space not found.');
      state.spaces = next;
      state.updatedAt = new Date().toISOString();
      writeCmsKey(SPACES_KEY, state);
      return true;
    });
  }

  async function resetCmsState() {
    return await runCmsTx('cms_reset', [CONTENT_KEY, SPACES_KEY], () => {
      localStorage.removeItem(CONTENT_KEY);
      localStorage.removeItem(SPACES_KEY);
      return true;
    });
  }

  async function applyCmsAndSpacesToPage() {
    if (typeof document === 'undefined') return;
    if (document.documentElement && document.documentElement.dataset.mode === 'ci4') return;
    const isDbAuth = (el) => Boolean(el && (el.dataset.dbAuthoritative === '1' || (typeof el.closest === 'function' && el.closest('[data-db-authoritative="1"]'))));
    // 1. Homepage CMS Hydration (only applies published records; preserves default HTML/Base64 if unchanged or draft)
    const homeHero = getPublishedSection('home_hero');
    if (homeHero) {
      const pillEl = document.getElementById('cms-home-hero-pill');
      const titleEl = document.getElementById('cms-home-hero-title');
      const descEl = document.getElementById('cms-home-hero-desc');
      const heroBox = document.getElementById('cms-home-hero');
      if (pillEl && !isDbAuth(pillEl) && homeHero.eyebrow) pillEl.textContent = homeHero.eyebrow;
      if (titleEl && !isDbAuth(titleEl) && homeHero.title && homeHero.title !== 'The Space between things.') {
        titleEl.textContent = homeHero.title;
      }
      if (descEl && !isDbAuth(descEl) && homeHero.body) descEl.textContent = homeHero.body;
      if (heroBox && !isDbAuth(heroBox) && homeHero.heroMediaId && window.THE_SPACE_MEDIA_DB) {
        const url = await window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(homeHero.heroMediaId);
        if (url) heroBox.style.backgroundImage = `url("${url}")`;
      }
    }

    const sectionTextMap = [
      { key: 'home_threads', eye: 'cms-home-threads-eyebrow', title: 'cms-home-threads-title' },
      { key: 'home_featured_space', eye: 'cms-home-space-eyebrow', title: 'cms-home-space-title', body: 'cms-home-space-desc', img: 'cms-home-space-img' },
      { key: 'home_journal', eye: 'cms-home-journal-eyebrow', title: 'cms-home-journal-title' },
      { key: 'home_events', eye: 'cms-home-events-eyebrow', title: 'cms-home-events-title' },
      { key: 'sansai_about', eye: 'cms-sansai-about-eyebrow', title: 'cms-sansai-about-title', body: 'cms-sansai-about-body', img: 'cms-sansai-hero-bg' },
      { key: 'spaces_intro', eye: 'cms-spaces-eyebrow', title: 'cms-spaces-title', body: 'cms-spaces-lead' }
    ];

    for (const m of sectionTextMap) {
      const sec = getPublishedSection(m.key);
      if (!sec) continue;
      if (m.eye) { const el = document.getElementById(m.eye); if (el && !isDbAuth(el) && sec.eyebrow) el.textContent = sec.eyebrow; }
      if (m.title) { const el = document.getElementById(m.title); if (el && !isDbAuth(el) && sec.title) el.textContent = sec.title; }
      if (m.body) { const el = document.getElementById(m.body); if (el && !isDbAuth(el) && sec.body) el.textContent = sec.body; }
      if (m.img && sec.heroMediaId && window.THE_SPACE_MEDIA_DB) {
        const el = document.getElementById(m.img);
        if (el && !isDbAuth(el)) {
          const url = await window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(sec.heroMediaId);
          if (url) el.style.backgroundImage = `url("${url}")`;
        }
      }
    }

    // 2. Sansai & Contact Space Hydration
    const sansai = getSpaceByIdOrSlug('sansai', { includeDrafts: false });
    if (sansai) {
      const sLoc = document.getElementById('cms-sansai-visit-loc');
      const sHrs = document.getElementById('cms-sansai-visit-hours');
      if (sLoc && !isDbAuth(sLoc) && sansai.location) sLoc.textContent = sansai.location;
      if (sHrs && !isDbAuth(sHrs) && sansai.openingHours) sHrs.textContent = sansai.openingHours;

      const cName = document.getElementById('cms-contact-space-name');
      const cLoc = document.getElementById('cms-contact-location');
      const cHrs = document.getElementById('cms-contact-hours');
      const cPhone = document.getElementById('cms-contact-phone');
      const cEmail = document.getElementById('cms-contact-email');
      const cLine = document.getElementById('cms-contact-line');
      if (cName && !isDbAuth(cName) && sansai.name) cName.textContent = sansai.name;
      if (cLoc && !isDbAuth(cLoc) && sansai.address) cLoc.textContent = sansai.address;
      if (cHrs && !isDbAuth(cHrs) && sansai.openingHours) cHrs.textContent = sansai.openingHours;
      if (cPhone && !isDbAuth(cPhone) && sansai.contactPhone) {
        cPhone.textContent = sansai.contactPhone;
        cPhone.href = 'tel:' + sansai.contactPhone.replace(/[^+\d]/g, '');
      }
      if (cEmail && !isDbAuth(cEmail) && sansai.contactEmail) {
        cEmail.textContent = sansai.contactEmail;
        cEmail.href = 'mailto:' + sansai.contactEmail;
      }
      if (cLine && !isDbAuth(cLine) && sansai.lineHandle) cLine.textContent = sansai.lineHandle;
    }

    // 3. Spaces Directory Hydration (spaces) — skip when server-rendered from MariaDB
    const spaceListEl = document.getElementById('spaceList');
    if (spaceListEl && !isDbAuth(spaceListEl)) {
      const pubSpaces = getSpaces({ includeDrafts: false });
      const resolvedUrls = new Map();
      if (window.THE_SPACE_MEDIA_DB) {
        for (const sp of pubSpaces) {
          if (sp.heroMediaId) {
            const url = await window.THE_SPACE_MEDIA_DB.getMediaBlobUrl(sp.heroMediaId);
            if (url) resolvedUrls.set(sp.id, url);
          }
        }
      }
      spaceListEl.textContent = '';
      for (const s of pubSpaces) {
        const card = document.createElement('div');
        card.className = s.open ? 'space' : 'space soon';
        if (s.open) {
          const imgDiv = document.createElement('div');
          imgDiv.className = 'img';
          const bgUrl = resolvedUrls.get(s.id) || (s.legacyImgKey && typeof I !== 'undefined' && I[s.legacyImgKey]) || '';
          if (bgUrl) imgDiv.style.backgroundImage = `url("${bgUrl}")`;
          card.appendChild(imgDiv);
        }
        const tDiv = document.createElement('div');
        tDiv.className = 't';
        const inner = document.createElement('div');
        const eye = document.createElement('div');
        eye.className = 'eyebrow';
        if (!s.open) eye.style.color = 'var(--stone)';
        eye.textContent = `Space No. ${s.spaceNo} · ${s.open ? 'Open' : 'Coming'}`;
        inner.appendChild(eye);

        const heading = document.createElement(s.open ? 'h2' : 'h3');
        if (s.open) heading.style.fontSize = '44px';
        heading.textContent = s.open ? s.name : (s.theme || s.name);
        inner.appendChild(heading);

        if (s.open) {
          const meta = document.createElement('div');
          meta.className = 'meta';
          meta.textContent = `${s.location}${s.theme ? ' · ' + s.theme : ''}`;
          inner.appendChild(meta);
        }

        const p = document.createElement('p');
        if (s.open) p.style.margin = '14px 0 24px';
        else { p.style.fontSize = '15px'; p.style.color = '#5a524c'; }
        p.textContent = s.open ? s.shortDescription : `${s.shortDescription} ${s.location}.`;
        inner.appendChild(p);

        const cta = document.createElement('a');
        cta.className = s.open ? 'btn' : 'btn ghost';
        if (s.open) {
          cta.href = s.slug === 'sansai' ? galleryUrl('sansai') : `${galleryUrl('spaces')}?space=${encodeURIComponent(s.slug)}`;
          cta.textContent = 'Visit this Space';
        } else {
          cta.href = `${galleryUrl('register-interest')}?project=${encodeURIComponent('Space No. ' + s.spaceNo)}`;
          cta.textContent = 'Register interest';
        }
        if (s.open) inner.appendChild(cta);
        else {
          tDiv.appendChild(inner);
          tDiv.appendChild(cta);
        }
        if (s.open) tDiv.appendChild(inner);
        card.appendChild(tDiv);
        spaceListEl.appendChild(card);
      }
    }
  }

  window.THE_SPACE_CMS_SERVICE = {
    CONTENT_KEY,
    SPACES_KEY,
    DEFAULT_CONTENT_SECTIONS,
    DEFAULT_SPACES,
    getContentSections,
    getPublishedSection,
    saveContentSection,
    deleteContentSection,
    getSpaces,
    getSpaceByIdOrSlug,
    saveSpace,
    deleteSpace,
    resetCmsState,
    applyCmsAndSpacesToPage
  };

  if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
      applyCmsAndSpacesToPage().catch(() => {});
    });
  }
})();
