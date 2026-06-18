<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}" class="h-full">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title','Admin - Fullpower News')</title>
  <script>
    window.__adminSidebarScrollTop = (() => {
      try {
        const saved = sessionStorage.getItem('admin-sidebar-scroll-top');
        const parsed = Number.parseInt(saved || '0', 10);
        return Number.isNaN(parsed) ? 0 : parsed;
      } catch (error) {
        return 0;
      }
    })();
  </script>
  @vite(['resources/css/app.css','resources/js/admin.js'])
  @stack('head')
</head>
<body class="admin-shell min-h-full" x-data="adminSidebar" x-init="init()">
  @php
    $user = auth()->user();
    $roleNames = $user?->roles?->pluck('name')->values()->all() ?? [];
    $roleLabel = $roleNames ? implode(', ', $roleNames) : 'Administrator';

    $navSections = [
      [
        'label' => 'Konten',
        'items' => [
          ['label' => 'Dashboard', 'route' => route('admin.dashboard'), 'active' => ['admin.dashboard'], 'can' => true],
          ['label' => 'Artikel', 'route' => route('admin.articles.index'), 'active' => ['admin.articles.*'], 'can' => $user?->can('viewAny', \App\Models\Article::class)],
          ['label' => 'Kategori', 'route' => route('admin.categories.index'), 'active' => ['admin.categories.*'], 'can' => $user?->can('categories.manage')],
          ['label' => 'Tag', 'route' => route('admin.tags.index'), 'active' => ['admin.tags.*'], 'can' => $user?->can('tags.manage')],
          ['label' => 'Media', 'route' => route('admin.media.index'), 'active' => ['admin.media.*'], 'can' => $user?->can('media.manage')],
          ['label' => 'Video', 'route' => route('admin.videos.index'), 'active' => ['admin.videos.*'], 'can' => $user?->can('articles.update_any')],
          ['label' => 'Foto', 'route' => route('admin.photos.index'), 'active' => ['admin.photos.*'], 'can' => $user?->can('articles.update_any')],
        ],
      ],
      [
        'label' => 'Operasional',
        'items' => [
          ['label' => 'Iklan', 'route' => route('admin.ads.index'), 'active' => ['admin.ads.*'], 'can' => $user?->can('ads.manage')],
          ['label' => 'Komentar', 'route' => route('admin.comments.index'), 'active' => ['admin.comments.*'], 'can' => $user?->can('comments.moderate')],
          ['label' => 'Settings', 'route' => route('admin.settings.index'), 'active' => ['admin.settings.*'], 'can' => $user?->can('site_settings.manage')],
          ['label' => 'Users', 'route' => route('admin.users.index'), 'active' => ['admin.users.*'], 'can' => $user?->can('users.manage')],
          ['label' => 'Audit', 'route' => route('admin.audit.index'), 'active' => ['admin.audit.*'], 'can' => $user?->can('audit_logs.view')],
        ],
      ],
    ];
  @endphp

  <div class="min-h-full md:flex">
    <div
      class="fixed inset-0 z-30 bg-slate-950/45 md:hidden"
      x-show="open"
      x-transition.opacity
      @click="closeMobile()"
      x-cloak
    ></div>

    <aside
      class="admin-sidebar-shell fixed inset-y-0 left-0 z-40 flex w-[88vw] max-w-[19rem] flex-col transition-transform md:sticky md:top-0 md:h-screen md:w-[15rem] md:max-w-none md:translate-x-0 lg:w-[17rem]"
      :class="{
        '-translate-x-full': !open,
        'translate-x-0': open
      }"
      x-cloak
    >
      <div class="admin-sidebar-brand flex items-center gap-3 px-4" style="min-height: 6.5rem;">
        <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3 self-stretch">
          <span class="admin-brand-mark flex h-11 w-11 items-center justify-center rounded-2xl text-sm font-extrabold text-white">FP</span>
          <span class="flex min-w-0 flex-col justify-center leading-tight">
            <span class="block truncate text-[0.95rem] font-semibold text-slate-950 dark:text-slate-50">Fullpower CMS</span>
            <span class="mt-1 block truncate text-sm text-muted">{{ $roleLabel }}</span>
          </span>
        </a>

        <button
          type="button"
          class="ml-auto inline-flex rounded-xl border border-[rgb(var(--border))] bg-white/70 px-3 py-2 text-xs font-semibold text-muted hover:text-brand-600 dark:border-slate-700 dark:bg-slate-950/70 dark:text-slate-200 md:hidden"
          @click="closeMobile()"
          aria-label="Tutup menu"
        >
          Tutup
        </button>
      </div>

      <div class="admin-sidebar-nav flex-1 overflow-y-auto px-3 py-5" x-ref="navScroll" data-admin-nav-scroll>
        @foreach($navSections as $section)
          @php
            $items = collect($section['items'])->filter(fn ($item) => $item['can'])->values();
          @endphp

          @if($items->isNotEmpty())
            <div class="mb-5">
              <div class="admin-nav-section-label px-3 pb-2">
                {{ $section['label'] }}
              </div>

              <div class="grid gap-1.5">
                @foreach($items as $item)
                  @php
                    $isActive = collect($item['active'])->contains(fn ($pattern) => request()->routeIs($pattern));
                  @endphp
                  <a
                    href="{{ $item['route'] }}"
                    class="admin-nav-link {{ $isActive ? 'is-active' : '' }}"
                    @click="persistScroll(); closeMobile()"
                  >
                    <span class="block truncate">{{ $item['label'] }}</span>
                  </a>
                @endforeach
              </div>
            </div>
          @endif
        @endforeach
      </div>

      <div class="border-t border-[rgb(var(--border))] px-3 py-4">
        <div class="admin-user-panel px-3 py-3">
          <div class="text-xs font-semibold uppercase tracking-[0.16em] text-muted">Akun Aktif</div>
          <div class="mt-2 truncate text-sm font-semibold text-slate-900 dark:text-slate-50">{{ $user?->name ?? 'Admin' }}</div>
          <div class="truncate text-xs text-muted">{{ $roleLabel }}</div>
        </div>
      </div>
    </aside>

    <div class="min-w-0 flex-1">
      <header class="admin-topbar sticky top-0 z-20">
        <div class="container-safe flex flex-wrap items-center gap-3 py-0" style="min-height: 6.5rem;">
          <button
            type="button"
            class="inline-flex rounded-xl border border-[rgb(var(--border))] bg-white/70 px-3 py-2 text-sm font-semibold text-slate-700 hover:text-brand-600 dark:border-slate-700 dark:bg-slate-950/70 dark:text-slate-200 md:hidden"
            @click="toggleMobile()"
            aria-label="Buka menu"
          >
            Menu
          </button>

          <div class="admin-page-heading flex min-h-[56px] min-w-0 flex-col justify-center leading-tight">
            <div class="admin-page-eyebrow">Admin workspace</div>
            <div class="truncate text-[0.98rem] font-semibold text-slate-950 dark:text-slate-50">@yield('title', 'Admin')</div>
            <div class="mt-1 text-sm text-muted">Panel kerja redaksi dan administrasi untuk {{ strtolower($roleLabel) }}.</div>
          </div>

          <div class="ml-auto flex w-full flex-wrap items-center gap-2 text-sm sm:w-auto">
            <x-ui.button type="button" variant="ghost" x-data="themeToggle" x-init="init()" @click="toggle()" aria-label="Toggle dark mode">
              Mode
            </x-ui.button>
            <a class="hidden text-muted hover:text-brand-600 sm:inline-flex" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat publik</a>
            <form method="post" action="{{ route('logout') }}">
              @csrf
              <x-ui.button type="submit" variant="ghost">Logout</x-ui.button>
            </form>
          </div>
        </div>
      </header>

      <main class="container-safe my-6 min-w-0 admin-content">
        @if (session('status'))
          <x-ui.toast message="{{ session('status') }}" />
        @endif

        @yield('content')
      </main>
    </div>
  </div>

  <script>
    (() => {
      const applySidebarScroll = () => {
        const navScroll = document.querySelector('[data-admin-nav-scroll]');
        if (!navScroll) return;

        const targetTop = window.__adminSidebarScrollTop || 0;
        if (targetTop > 0) {
          navScroll.scrollTop = targetTop;
        }
      };

      applySidebarScroll();
      window.requestAnimationFrame(applySidebarScroll);
    })();
  </script>
</body>
</html>
