@extends('layouts.admin')

@section('title','SEO Global – CMS')

@section('content')
  <x-admin.page-header title="SEO global" description="Atur default meta title, deskripsi, site name, dan OG image untuk seluruh portal.">
    <x-slot:actions>
      <a href="{{ route('admin.settings.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ route('admin.settings.seo.update') }}" class="grid gap-3">
      @csrf
      <div>
        <label class="text-sm font-semibold">Site Name</label>
        <x-ui.input name="site_name" required :value="$site_name" />
      </div>
      <div>
        <label class="text-sm font-semibold">Default Meta Title</label>
        <x-ui.input name="default_meta_title" required maxlength="190" :value="$default_meta_title" />
      </div>
      <div>
        <label class="text-sm font-semibold">Default Meta Description</label>
        <textarea name="default_meta_desc" required maxlength="300"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]">{{ old('default_meta_desc',$default_meta_desc) }}</textarea>
      </div>
      <div>
        <label class="text-sm font-semibold">Default OG Image Path (optional)</label>
        <x-ui.input name="default_og_image_path" maxlength="500" :value="$default_og_image_path" placeholder="storage path atau URL" />
      </div>
      <div>
        <label class="text-sm font-semibold">Google Analytics ID (optional)</label>
        <x-ui.input name="google_analytics_id" maxlength="50" :value="$google_analytics_id" placeholder="G-XXXX..." />
        <div class="text-xs text-muted mt-1">DATA TIDAK TERSEDIA: GOOGLE_ANALYTICS_ID (isi bila diperlukan)</div>
      </div>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.settings.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
