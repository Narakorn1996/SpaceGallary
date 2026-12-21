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
  const slug = p.slug || String(p.id);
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
  // Keep CI4's article cards, cover images and category links intact.
  if ($(target).closest('[data-db-authoritative="1"]')) return;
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
    };
  });
  $(target).innerHTML = activeList.length
    ? activeList.map(render).join('')
    : '<p class="note">No articles are currently published in this category.</p>';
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
  const allWorks = typeof works !== 'undefined' ? works : [];
  const freshWork = allWorks.find(x => x.id === artworkId);
  if (!isArtworkCartEligible(freshWork, null)) {
    toast('This artwork is currently unavailable for cart purchase.');
    return false;
  }
  const artistDisplay = freshWork.artistName || 'The Space Artist';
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
  ++pmOpenSeq;
  closeCurrentArtVideo();
  const allWorks = typeof works !== 'undefined' ? works : [];
  const w = allWorks.find(x => x.id === id);
  const pmEl = $('pm');
  if (!w || !pmEl || w.published === false) return;

  if (document.activeElement && !pmEl.contains(document.activeElement)) {
    lastPmTriggerEl = document.activeElement;
  }
  pmEl.setAttribute('role', 'dialog');
  pmEl.setAttribute('aria-modal', 'true');
  pmEl.setAttribute('aria-labelledby', 'pmT');

  const artistDisplay = w.artistName || 'The Space Artist';
  const pmEyebrow = document.querySelector('#pm .r .eyebrow');
  if (pmEyebrow) pmEyebrow.textContent = artistDisplay;
  window.currentOpenArtId = w.id;
  window.currentOpenWork = w;

  const pmC = $('pmC');
  if (pmC) {
    pmC.src = w.img || MISSING_MEDIA_SVG;
    pmC.alt = w.t || 'Artwork';
    pmC.dataset.artId = w.id;
    pmC.style.cursor = 'zoom-in';
    pmC.title = 'Click to view full screen';
    pmC.onclick = openFullscreenArt;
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
  const hasValidVideo = false;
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
  const parsed = { valid: false };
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
  return item.artistName || '';
}
window.resolveCartArtistName = resolveCartArtistName;

function resolveCartItemMediaInfo(item) {
  const fallbackImg = (item && item.img && !String(item.img).startsWith('blob:')) ? item.img : MISSING_MEDIA_SVG;
  return { img: fallbackImg, mainMediaId: null };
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
      const visiblePosts = typeof posts !== 'undefined' ? (showWineContent ? posts : posts.filter(p => p.c !== 'Wine')).slice(0, 3) : [];
      $('homeJ').innerHTML = visiblePosts.length
        ? visiblePosts.map(jc).join('')
        : '<p class="note">Journal stories are currently being prepared.</p>';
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
      const jList = typeof posts !== 'undefined' ? posts : [];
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

