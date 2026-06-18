@extends('layouts.admin')

@section('title','Sitemap – CMS')

@section('content')
  <x-admin.page-header title="Pengaturan sitemap" description="Tentukan changefreq dan priority default untuk sitemap XML portal.">
    <x-slot:actions>
      <a href="{{ route('admin.settings.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ route('admin.settings.sitemap.update') }}" class="grid gap-3">
      @csrf
      <div>
        <label class="text-sm font-semibold">Changefreq Default</label>
        <x-ui.select name="sitemap_changefreq_default" required>
          @foreach(['hourly','daily','weekly','monthly'] as $v)
            <option value="{{ $v }}" @selected(old('sitemap_changefreq_default',$sitemap_changefreq_default)===$v)>{{ $v }}</option>
          @endforeach
        </x-ui.select>
      </div>
      <div>
        <label class="text-sm font-semibold">Priority Default</label>
        <x-ui.input name="sitemap_priority_default" required :value="$sitemap_priority_default" />
        <div class="text-xs text-muted mt-1">Format: 0.0 – 1.0 (1 decimal).</div>
      </div>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.settings.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
