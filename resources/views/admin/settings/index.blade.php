@extends('layouts.admin')

@section('title', 'Settings - CMS')

@section('content')
  <x-admin.page-header title="Pengaturan situs" description="Atur fitur dasar, komentar, dan shortcut ke konfigurasi penting dari satu halaman yang lebih bersih." />

  <div class="grid gap-4 lg:grid-cols-2">
    <x-ui.card title="General" desc="Kontrol fitur inti yang memengaruhi pengalaman publik.">
      <form method="post" action="{{ route('admin.settings.update') }}" class="grid gap-3">
        @csrf
        <label class="flex items-center gap-2 text-sm">
          <input type="checkbox" name="comments_enabled" value="1" @checked((string) $comments_enabled === '1') />
          Aktifkan komentar publik
        </label>

        <x-ui.button type="submit">Simpan</x-ui.button>
      </form>
    </x-ui.card>

    <x-ui.card title="Shortcut" desc="Navigasi cepat ke pengaturan yang sering dipakai.">
      <div class="grid gap-2 text-sm">
        @can('seo.manage')
          <a class="hover:text-brand-600" href="{{ route('admin.settings.seo') }}">Pengaturan SEO Global</a>
        @endcan
        @can('sitemap.manage')
          <a class="hover:text-brand-600" href="{{ route('admin.settings.sitemap') }}">Pengaturan Sitemap</a>
        @endcan
        @can('site_settings.manage')
          <a class="hover:text-brand-600" href="{{ route('admin.settings.pages') }}">Konten Halaman Publik (Tentang/Kontak)</a>
          <a class="hover:text-brand-600" href="{{ route('admin.settings.social') }}">Pengaturan Social</a>
        @endcan
      </div>
    </x-ui.card>
  </div>
@endsection
