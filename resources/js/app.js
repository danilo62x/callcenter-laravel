import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const CC = window.CC || {};

// ─── format helpers (mirror callcenter/react src/lib/format.ts) ──────────────
const LOCALE_MAP = { 'pt-BR': 'pt-BR', en: 'en-US', es: 'es-ES' };
function locale(lang) {
  return LOCALE_MAP[lang] || LOCALE_MAP['pt-BR'];
}
const pad = (n) => n.toString().padStart(2, '0');

/** Seconds -> mm:ss (or h:mm:ss past one hour). */
function formatDuration(seconds) {
  const s = Math.max(0, Math.round(seconds));
  const h = Math.floor(s / 3600);
  const m = Math.floor((s % 3600) / 60);
  const sec = s % 60;
  if (h > 0) return `${h}:${pad(m)}:${pad(sec)}`;
  return `${pad(m)}:${pad(sec)}`;
}
/** Compact spoken duration, e.g. "3m 34s". */
function formatDurationShort(seconds) {
  const s = Math.max(0, Math.round(seconds));
  const m = Math.floor(s / 60);
  const sec = s % 60;
  if (m === 0) return `${sec}s`;
  return `${m}m ${sec.toString().padStart(2, '0')}s`;
}
function formatTime(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(locale(lang), { hour: '2-digit', minute: '2-digit' }).format(new Date(iso));
}
function formatDate(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(locale(lang), { dateStyle: 'medium' }).format(new Date(iso));
}
function percent(value) {
  return `${Math.round(value)}%`;
}
function formatNumber(value, lang = 'pt-BR') {
  return new Intl.NumberFormat(locale(lang)).format(value);
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: cc-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('cc-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('cc-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: cc-auth ───────────────────────────────────────────────
Alpine.store('auth', {
  user: load('cc-auth', { user: null }).user ?? null,

  init() {
    if (CC.user && !this.user) {
      this.user = CC.user;
    }
    Alpine.effect(() => {
      this.user;
      save('cc-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Call center store — key: cc-cc ──────────────────────────────────────────
// Mirrors callcenter/react stores/cc.ts: agents/queues/calls/campaigns/contacts
// + activeCall, with the same setAgentStatus / setCallDisposition /
// advanceCallStatus / addCall / startCall / toggleMute / toggleHold / endCall /
// startCampaign logic, id sequence, status flow and persisted filters/activeCall.
let seq = 6000;
const nextId = () => ++seq;

const STATUS_FLOW = {
  ringing: 'in-progress',
  'in-progress': 'completed',
  completed: 'completed',
  abandoned: 'abandoned',
  missed: 'missed',
};

const DEFAULT_FILTERS = { query: '', direction: '', status: '', queueId: '', period: '' };

const savedCc = load('cc-cc', {});
Alpine.store('cc', {
  agents: CC.agents || [],
  queues: CC.queues || [],
  calls: CC.calls || [],
  campaigns: CC.campaigns || [],
  contacts: CC.contacts || [],
  // Persisted per SPEC: filters + active call (domain lists rehydrate from CC).
  callFilters: savedCc.callFilters ?? { ...DEFAULT_FILTERS },
  activeCall: savedCc.activeCall ?? null,

  init() {
    Alpine.effect(() => {
      JSON.stringify(this.callFilters);
      JSON.stringify(this.activeCall);
      save('cc-cc', { callFilters: this.callFilters, activeCall: this.activeCall });
    });
  },

  // Agents
  setAgentStatus(id, status) {
    const a = this.agents.find((x) => x.id === id);
    if (a) a.status = status;
  },

  // Calls
  addCall(c) {
    const id = nextId();
    const call = { ...c, id };
    this.calls.unshift(call);
    return call;
  },
  setCallDisposition(id, disposition, notes) {
    const c = this.calls.find((x) => x.id === id);
    if (c) {
      c.disposition = disposition;
      if (notes !== undefined) c.notes = notes;
    }
  },
  advanceCallStatus(id) {
    const c = this.calls.find((x) => x.id === id);
    if (c) c.status = STATUS_FLOW[c.status];
  },

  // Softphone
  startCall(number, opts = {}) {
    this.activeCall = {
      id: nextId(),
      number,
      contactName: opts.contactName ?? '',
      direction: opts.direction ?? 'outbound',
      queueId: opts.queueId ?? this.queues[0]?.id ?? 1,
      connectedAt: Date.now(),
      status: 'active',
      muted: false,
      onHold: false,
    };
  },
  toggleMute() {
    if (this.activeCall) this.activeCall.muted = !this.activeCall.muted;
  },
  toggleHold() {
    if (this.activeCall) this.activeCall.onHold = !this.activeCall.onHold;
  },
  endCall(disposition, notes) {
    const ac = this.activeCall;
    if (!ac) return;
    const duration = Math.round((Date.now() - ac.connectedAt) / 1000);
    const call = {
      id: ac.id,
      number: ac.number,
      contactName: ac.contactName,
      direction: ac.direction,
      agentId: CC.currentAgentId ?? 2,
      queueId: ac.queueId,
      status: 'completed',
      duration,
      startedAt: new Date(ac.connectedAt).toISOString(),
      waitTime: 0,
      hasRecording: true,
      disposition: disposition ?? '',
      notes: notes ?? '',
    };
    this.calls.unshift(call);
    this.activeCall = { ...ac, status: 'ended' };
  },
  clearActiveCall() {
    this.activeCall = null;
  },

  // Campaigns
  startCampaign(id) {
    const c = this.campaigns.find((x) => x.id === id);
    if (c) c.status = 'running';
  },
  pauseCampaign(id) {
    const c = this.campaigns.find((x) => x.id === id);
    if (c) c.status = 'paused';
  },
  addCampaign(c) {
    const id = nextId();
    const campaign = { ...c, id, dialed: 0, conversions: 0 };
    this.campaigns.unshift(campaign);
    return campaign;
  },

  // Filters
  setCallFilters(patch) {
    this.callFilters = { ...this.callFilters, ...patch };
  },
  resetCallFilters() {
    this.callFilters = { ...DEFAULT_FILTERS };
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Ported from callcenter/react src/data/query.ts + lib/format.ts.
function withinPeriod(iso, period) {
  if (!period) return true;
  const d = new Date(iso).getTime();
  const now = Date.now();
  const day = 86400000;
  if (period === 'today') return now - d < day;
  if (period === '7d') return now - d < 7 * day;
  if (period === '30d') return now - d < 30 * day;
  return true;
}

function filterCalls(list, f) {
  let out = list;
  if (f.query) {
    const q = f.query.trim().toLowerCase();
    out = out.filter((c) => c.number.toLowerCase().includes(q) || (c.contactName || '').toLowerCase().includes(q));
  }
  if (f.direction) out = out.filter((c) => c.direction === f.direction);
  if (f.status) out = out.filter((c) => c.status === f.status);
  if (f.queueId) out = out.filter((c) => c.queueId === Number(f.queueId));
  if (f.period) out = out.filter((c) => withinPeriod(c.startedAt, f.period));
  return out;
}

function paginate(list, page, pageSize) {
  const total = list.length;
  const pageCount = Math.max(1, Math.ceil(total / pageSize));
  const safe = Math.min(Math.max(1, page), pageCount);
  const start = (safe - 1) * pageSize;
  return { rows: list.slice(start, start + pageSize), page: safe, pageCount, total, pageSize };
}

function queueStats(queues, calls) {
  return queues.map((queue) => ({
    queue,
    waiting: queue.waiting,
    active: calls.filter((c) => c.queueId === queue.id && c.status === 'in-progress').length,
  }));
}

function agentStats(agents) {
  return {
    available: agents.filter((a) => a.status === 'available').length,
    onCall: agents.filter((a) => a.status === 'on-call').length,
    paused: agents.filter((a) => a.status === 'paused').length,
    offline: agents.filter((a) => a.status === 'offline').length,
  };
}

function averageAht(agents) {
  const active = agents.filter((a) => a.aht > 0);
  if (active.length === 0) return 0;
  return Math.round(active.reduce((s, a) => s + a.aht, 0) / active.length);
}

function computeMetrics(calls, queues, agents) {
  const today = calls;
  const completed = today.filter((c) => c.status === 'completed');
  const abandoned = today.filter((c) => c.status === 'abandoned' || c.status === 'missed');
  const answered = completed.length;
  const withinSla = completed.filter((c) => c.waitTime <= 30).length;
  const totalHandled = answered + abandoned.length;
  const occupied = agents.filter((a) => a.status === 'on-call').length;
  const loggedIn = agents.filter((a) => a.status !== 'offline').length;
  return {
    callsToday: today.length,
    inboundToday: today.filter((c) => c.direction === 'inbound').length,
    outboundToday: today.filter((c) => c.direction === 'outbound').length,
    waiting: queues.reduce((s, q) => s + q.waiting, 0),
    aht: averageAht(agents),
    asa: completed.length ? Math.round(completed.reduce((s, c) => s + c.waitTime, 0) / completed.length) : 0,
    serviceLevel: answered ? Math.round((withinSla / answered) * 100) : 0,
    abandonRate: totalHandled ? Math.round((abandoned.length / totalHandled) * 100) : 0,
    occupancy: loggedIn ? Math.round((occupied / loggedIn) * 100) : 0,
  };
}

function byDirection(calls) {
  return {
    inbound: calls.filter((c) => c.direction === 'inbound').length,
    outbound: calls.filter((c) => c.direction === 'outbound').length,
  };
}

function byQueue(calls, queues) {
  return queues.map((q) => ({ queue: q, count: calls.filter((c) => c.queueId === q.id).length }));
}

function campaignProgress(c) {
  const progress = c.total ? Math.round((c.dialed / c.total) * 100) : 0;
  const conversion = c.dialed ? Math.round((c.conversions / c.dialed) * 100) : 0;
  return { progress, conversion };
}

function agentName(agents, id) {
  if (id == null) return '—';
  return agents.find((a) => a.id === id)?.name ?? '—';
}
function queueName(queues, id) {
  if (id == null) return '—';
  return queues.find((q) => q.id === id)?.name ?? '—';
}
function findQueue(queues, id) {
  return queues.find((q) => q.id === id);
}
function findAgent(agents, id) {
  if (id == null) return undefined;
  return agents.find((a) => a.id === id);
}

const STATUS_ORDER = { 'on-call': 0, available: 1, paused: 2, offline: 3 };
const CALL_STATUS_COLOR = {
  ringing: 'warning',
  'in-progress': 'brand',
  completed: 'success',
  abandoned: 'error',
  missed: 'gray',
};
const AGENT_DOT_COLOR = {
  available: 'bg-success-500',
  'on-call': 'bg-brand-500',
  paused: 'bg-warning-500',
  offline: 'bg-gray-400',
};

function slaColor(level) {
  if (level >= 90) return 'bg-success-500';
  if (level >= 80) return 'bg-warning-500';
  return 'bg-error-500';
}

function initials(name) {
  return (
    (name || '?')
      .trim()
      .split(/\s+/)
      .filter(Boolean)
      .slice(0, 2)
      .map((w) => (w[0] || '').toUpperCase())
      .join('') || '?'
  );
}

window.ccHelpers = {
  currentAgentId: CC.currentAgentId ?? 2,
  callsByHour: () => CC.callsByHour || [],
  filterCalls,
  paginate,
  queueStats,
  agentStats,
  averageAht,
  computeMetrics,
  byDirection,
  byQueue,
  campaignProgress,
  agentName,
  queueName,
  findQueue,
  findAgent,
  slaColor,
  initials,
  statusOrder: (s) => STATUS_ORDER[s] ?? 9,
  callStatusColor: (s) => CALL_STATUS_COLOR[s] || 'gray',
  agentDotColor: (s) => AGENT_DOT_COLOR[s] || 'bg-gray-400',
  // format
  formatDuration,
  formatDurationShort,
  formatTime: (iso) => formatTime(iso, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  percent,
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
