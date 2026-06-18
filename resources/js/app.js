import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('themeToggle', () => ({
  init() {
    const saved = localStorage.getItem('theme');
    const prefersDark = window.matchMedia?.('(prefers-color-scheme: dark)')?.matches;
    const isDark = saved ? saved === 'dark' : !!prefersDark;
    document.documentElement.classList.toggle('dark', isDark);
  },
  toggle() {
    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    window.dispatchEvent(new CustomEvent('toast', { detail: { message: `Mode ${isDark ? 'gelap' : 'terang'} aktif` }}));
  }
}));

Alpine.data('toastHost', () => ({
  toasts: [],
  init() {
    window.addEventListener('toast', (e) => {
      const id = crypto.randomUUID();
      this.toasts.push({ id, message: e.detail?.message ?? 'OK' });
      setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3500);
    });
  }
}));

Alpine.data('featuredSlider', (slides = []) => ({
  slides,
  current: 0,
  timer: null,
  init() {
    if (!Array.isArray(this.slides) || this.slides.length <= 1) return;
    this.start();
  },
  start() {
    this.stop();
    this.timer = setInterval(() => this.next(), 5000);
  },
  stop() {
    if (this.timer) {
      clearInterval(this.timer);
      this.timer = null;
    }
  },
  next() {
    if (!this.slides.length) return;
    this.current = (this.current + 1) % this.slides.length;
  },
  prev() {
    if (!this.slides.length) return;
    this.current = (this.current - 1 + this.slides.length) % this.slides.length;
  },
  go(index) {
    if (!this.slides.length) return;
    this.current = ((index % this.slides.length) + this.slides.length) % this.slides.length;
  },
}));

Alpine.start();

// Mobile menu toggle (framework-agnostic fallback for reliable behavior).
window.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('mobile-menu-toggle');
  const panel = document.getElementById('mobile-nav');
  if (!toggle || !panel) return;

  const setOpen = (open) => {
    panel.classList.toggle('hidden', !open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  };

  setOpen(false);

  toggle.addEventListener('click', () => {
    const open = toggle.getAttribute('aria-expanded') !== 'true';
    setOpen(open);
  });

  panel.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setOpen(false));
  });
});

/* PWA: register SW (non-blocking) */
if ('serviceWorker' in navigator) {
  const SW_VERSION = 'v4';
  const SW_VERSION_KEY = 'fullpower_sw_version';

  window.addEventListener('load', () => {
    // One-time cache flush whenever SW version changes.
    if (localStorage.getItem(SW_VERSION_KEY) !== SW_VERSION && 'caches' in window) {
      caches.keys().then((keys) => Promise.all(keys.map((k) => caches.delete(k)))).catch(() => {});
      localStorage.setItem(SW_VERSION_KEY, SW_VERSION);
    }

    navigator.serviceWorker
      .register(`/sw.js?v=${SW_VERSION}`, { updateViaCache: 'none' })
      .then((reg) => reg.update())
      .catch(() => {});
  });
}
