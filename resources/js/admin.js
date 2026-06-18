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
  },
}));

Alpine.data('confirmAction', () => ({
  confirm(message = 'Yakin melakukan aksi ini?') {
    return window.confirm(message);
  }
}));

Alpine.data('adminSidebar', () => ({
  open: false,
  storageKey: 'admin-sidebar-scroll-top',
  scrollFrame: null,
  init() {
    const media = window.matchMedia?.('(min-width: 768px)');
    const syncViewportState = (event) => {
      if (event.matches) {
        this.open = false;
      }
    };

    if (media) {
      syncViewportState(media);
      media.addEventListener?.('change', syncViewportState);
    }

    this.$nextTick(() => {
      this.$refs?.navScroll?.addEventListener('scroll', () => this.persistScroll(), { passive: true });
      window.addEventListener('pagehide', () => this.flushScroll());
    });
  },
  toggleMobile() {
    this.open = !this.open;
  },
  closeMobile() {
    this.open = false;
  },
  persistScroll() {
    const sidebarBody = this.$refs?.navScroll;
    if (!sidebarBody) return;

    if (this.scrollFrame) {
      window.cancelAnimationFrame(this.scrollFrame);
    }

    this.scrollFrame = window.requestAnimationFrame(() => {
      sessionStorage.setItem(this.storageKey, String(sidebarBody.scrollTop || 0));
      this.scrollFrame = null;
    });
  },
  flushScroll() {
    if (this.scrollFrame) {
      window.cancelAnimationFrame(this.scrollFrame);
      this.scrollFrame = null;
    }

    const sidebarBody = this.$refs?.navScroll;
    if (!sidebarBody) return;

    sessionStorage.setItem(this.storageKey, String(sidebarBody.scrollTop || 0));
  },
}));

Alpine.start();
