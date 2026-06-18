<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}" class="h-full" x-data>
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <title>@yield('title', $metaTitle ?? config('app.name'))</title>
  <meta name="description" content="@yield('meta_description', $metaDescription ?? '')">
  <link rel="canonical" href="{{ $canonicalUrl ?? url()->current() }}">

  <meta property="og:site_name" content="{{ $siteName ?? config('app.name') }}">
  <meta property="og:title" content="@yield('og_title', $metaTitle ?? config('app.name'))">
  <meta property="og:description" content="@yield('og_description', $metaDescription ?? '')">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:url" content="{{ $canonicalUrl ?? url()->current() }}">
  @if(!empty($ogImage))
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
  @endif
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="@yield('og_title', $metaTitle ?? config('app.name'))">
  <meta name="twitter:description" content="@yield('og_description', $metaDescription ?? '')">

  @isset($relPrev)<link rel="prev" href="{{ $relPrev }}">@endisset
  @isset($relNext)<link rel="next" href="{{ $relNext }}">@endisset

  <link rel="manifest" href="/manifest.json">
  <meta name="theme-color" content="#c62828">

  @vite(['resources/css/app.css','resources/js/app.js'])

  @stack('head')
  @stack('schema')
</head>
<body class="public-site min-h-full">
  <div class="min-h-full">
    <header class="public-header">
      <div class="container-safe flex items-center gap-3 py-4">
        <a href="{{ route('home') }}" class="public-logo text-xl">
          <span>Fullpower</span> News
        </a>

        <nav class="hidden md:flex items-center gap-2 text-xs font-semibold uppercase tracking-wide">
          <a class="public-nav-link" href="{{ route('home') }}">Home</a>
          <a class="public-nav-link" href="{{ route('trending') }}">Trending</a>
          <a class="public-nav-link" href="{{ route('page.about') }}">Tentang</a>
          <a class="public-nav-link" href="{{ route('page.contact') }}">Kontak</a>
        </nav>

        <div class="ml-auto flex items-center gap-2">
          <form action="{{ route('search') }}" method="get" class="hidden md:flex public-search">
            <x-ui.input name="q" placeholder="Cari berita..." value="{{ request('q') }}" />
          </form>

          <x-ui.button
            type="button"
            class="hidden md:inline-flex public-mode-btn"
            variant="ghost"
            x-data="themeToggle"
            x-init="init()"
            @click="toggle()"
            aria-label="Toggle dark mode"
            title="Toggle dark mode"
          >
            <span class="text-lg leading-none" aria-hidden="true">&#9790;</span>
          </x-ui.button>

          <x-ui.button
            type="button"
            class="md:hidden public-mode-btn"
            variant="ghost"
            id="mobile-menu-toggle"
            aria-expanded="false"
            aria-controls="mobile-nav"
            aria-label="Open menu"
          >
            Menu
          </x-ui.button>
        </div>
      </div>

      @if(($headerCategories ?? collect())->isNotEmpty())
        @php
          $activeCategoryId = request()->routeIs('category.show') ? optional(request()->route('category'))->id : null;
        @endphp
        <div class="public-category-strip-shell">
          <div class="container-safe">
            <nav class="public-category-strip" aria-label="Kategori berita">
              @foreach($headerCategories as $headerCategory)
                <a
                  class="public-category-pill {{ $activeCategoryId === $headerCategory->id ? 'is-active' : '' }}"
                  href="{{ route('category.show', $headerCategory) }}"
                >
                  {{ $headerCategory->name }}
                </a>
              @endforeach
            </nav>
          </div>
        </div>
      @endif

      <div id="mobile-nav" class="md:hidden hidden public-mobile-nav">
        <div class="container-safe grid gap-2 pb-4 text-sm">
          <form action="{{ route('search') }}" method="get">
            <x-ui.input name="q" placeholder="Cari berita..." value="{{ request('q') }}" />
          </form>
          <div class="grid grid-cols-2 gap-2">
            <a class="surface px-3 py-2" href="{{ route('home') }}">Home</a>
            <a class="surface px-3 py-2" href="{{ route('trending') }}">Trending</a>
            <a class="surface px-3 py-2" href="{{ route('page.about') }}">Tentang</a>
            <a class="surface px-3 py-2" href="{{ route('page.contact') }}">Kontak</a>
          </div>
          <x-ui.button class="w-full" type="button" variant="secondary" x-data="themeToggle" x-init="init()" @click="toggle()" aria-label="Toggle dark mode" title="Toggle dark mode">
            <span class="text-lg leading-none" aria-hidden="true">&#9790;</span>
          </x-ui.button>
        </div>
      </div>
    </header>

    <main class="container-safe public-main my-6">
      <div class="public-page-frame">
        @if (session('status'))
          <x-ui.toast message="{{ session('status') }}" />
        @endif
        @yield('content')
      </div>
    </main>

    <footer class="public-footer mt-10">
      <div class="container-safe grid gap-6 py-8 text-center md:grid-cols-4 md:text-left">
        <div>
          <div class="public-footer-title">Fullpower News</div>
          <div class="text-sm text-muted mt-2">Portal berita profesional: cepat, aman, dan SEO-ready.</div>
        </div>
        <div class="text-sm text-muted">
          <div class="public-footer-title">Navigasi</div>
          <div><a class="public-footer-link" href="{{ route('home') }}">Home</a></div>
          <div><a class="public-footer-link" href="{{ route('trending') }}">Trending</a></div>
          <div><a class="public-footer-link" href="{{ route('sitemap.xml') }}">Sitemap</a></div>
        </div>
        <div class="text-sm text-muted">
          <div class="public-footer-title">Tentang</div>
          <div><a class="public-footer-link" href="{{ route('page.about') }}">Tentang Kami</a></div>
          <div><a class="public-footer-link" href="{{ route('page.contact') }}">Kontak</a></div>
        </div>
        <div class="text-sm text-muted">
          <div class="public-footer-title">Sosial Media</div>
          @if(!empty($socialFacebook)) <div><a class="public-footer-link" href="{{ $socialFacebook }}" rel="noopener nofollow">Facebook</a></div>@endif
          @if(!empty($socialX)) <div><a class="public-footer-link" href="{{ $socialX }}" rel="noopener nofollow">X</a></div>@endif
          @if(!empty($socialInstagram)) <div><a class="public-footer-link" href="{{ $socialInstagram }}" rel="noopener nofollow">Instagram</a></div>@endif
          @if(!empty($socialYoutube)) <div><a class="public-footer-link" href="{{ $socialYoutube }}" rel="noopener nofollow">YouTube</a></div>@endif
          @if(!empty($socialLinkedin)) <div><a class="public-footer-link" href="{{ $socialLinkedin }}" rel="noopener nofollow">LinkedIn</a></div>@endif
          @if(!empty($socialTiktok)) <div><a class="public-footer-link" href="{{ $socialTiktok }}" rel="noopener nofollow">TikTok</a></div>@endif
          @if(!empty($socialWhatsapp)) <div><a class="public-footer-link" href="{{ $socialWhatsapp }}" rel="noopener nofollow">WhatsApp</a></div>@endif
        </div>
      </div>

      <div class="container-safe pb-8">
        <x-public.ad-slot slot="footer" />
      </div>

      <div class="py-3 text-center text-xs text-muted" style="background: rgb(var(--surface-2));">
        &copy; {{ date('Y') }} Fullpower News. All rights reserved.
      </div>
    </footer>
  </div>

  <div id="toast-root" x-data="toastHost" x-init="init()">
    <template x-for="t in toasts" :key="t.id">
      <div class="mb-2 surface px-4 py-3 text-sm">
        <span x-text="t.message"></span>
      </div>
    </template>
  </div>
</body>
</html>
