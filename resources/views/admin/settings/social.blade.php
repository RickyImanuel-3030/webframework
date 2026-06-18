@extends('layouts.admin')

@section('title','Pengaturan Social - CMS')

@section('content')
  <x-admin.page-header title="Pengaturan social" description="Kelola tautan sosial media yang akan tampil di area publik portal.">
    <x-slot:actions>
      <a href="{{ route('admin.settings.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ route('admin.settings.social.update') }}" class="grid gap-3">
      @csrf

      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-semibold">Facebook</label>
          <x-ui.input name="social_facebook" :value="$social_facebook" placeholder="https://facebook.com/..." />
        </div>
        <div>
          <label class="text-sm font-semibold">X</label>
          <x-ui.input name="social_x" :value="$social_x" placeholder="https://x.com/..." />
        </div>
      </div>

      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-semibold">Instagram</label>
          <x-ui.input name="social_instagram" :value="$social_instagram" placeholder="https://instagram.com/..." />
        </div>
        <div>
          <label class="text-sm font-semibold">YouTube</label>
          <x-ui.input name="social_youtube" :value="$social_youtube" placeholder="https://youtube.com/..." />
        </div>
      </div>

      <div class="grid md:grid-cols-3 gap-3">
        <div>
          <label class="text-sm font-semibold">LinkedIn</label>
          <x-ui.input name="social_linkedin" :value="$social_linkedin" placeholder="https://linkedin.com/company/..." />
        </div>
        <div>
          <label class="text-sm font-semibold">TikTok</label>
          <x-ui.input name="social_tiktok" :value="$social_tiktok" placeholder="https://tiktok.com/@..." />
        </div>
        <div>
          <label class="text-sm font-semibold">WhatsApp Channel</label>
          <x-ui.input name="social_whatsapp" :value="$social_whatsapp" placeholder="https://whatsapp.com/channel/..." />
        </div>
      </div>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.settings.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
