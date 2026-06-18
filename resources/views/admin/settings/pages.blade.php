@extends('layouts.admin')

@section('title','Konten Halaman Publik - CMS')

@section('content')
  <x-admin.page-header title="Konten halaman publik" description="Kelola halaman Tentang Kami dan Kontak dari admin dengan struktur yang lebih rapi.">
    <x-slot:actions>
      <a href="{{ route('admin.settings.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ route('admin.settings.pages.update') }}" class="grid gap-6">
      @csrf

      <section class="grid gap-3">
        <div class="text-lg font-bold">Tentang Kami</div>
        <div>
          <label class="text-sm font-semibold">Judul</label>
          <x-ui.input name="about_title" required :value="$about_title" maxlength="120" />
        </div>
        <div>
          <label class="text-sm font-semibold">Isi Tentang Kami (teks biasa)</label>
          <textarea name="about_content" rows="8" maxlength="20000"
            class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]">{{ old('about_content',$about_content) }}</textarea>
          <div class="text-xs text-muted mt-1">Tidak perlu HTML. Baris baru akan otomatis ditampilkan sebagai paragraf.</div>
        </div>
        <div class="grid md:grid-cols-2 gap-3">
          <div>
            <label class="text-sm font-semibold">Meta Title</label>
            <x-ui.input name="about_meta_title" required :value="$about_meta_title" maxlength="190" />
          </div>
          <div>
            <label class="text-sm font-semibold">Meta Description</label>
            <x-ui.input name="about_meta_desc" required :value="$about_meta_desc" maxlength="300" />
          </div>
        </div>
      </section>

      <section class="grid gap-3 border-t border-[rgb(var(--border))] pt-5">
        <div class="text-lg font-bold">Kontak</div>
        <div class="grid md:grid-cols-2 gap-3">
          <div>
            <label class="text-sm font-semibold">Judul</label>
            <x-ui.input name="contact_title" required :value="$contact_title" maxlength="120" />
          </div>
          <div>
            <label class="text-sm font-semibold">Intro Singkat</label>
            <x-ui.input name="contact_intro" :value="$contact_intro" maxlength="500" />
          </div>
        </div>

        <div>
          <label class="text-sm font-semibold">Alamat</label>
          <textarea name="contact_address" rows="3" maxlength="1000"
            class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]">{{ old('contact_address',$contact_address) }}</textarea>
        </div>

        <div class="grid md:grid-cols-3 gap-3">
          <div>
            <label class="text-sm font-semibold">Telepon</label>
            <x-ui.input name="contact_phone" :value="$contact_phone" maxlength="120" />
          </div>
          <div>
            <label class="text-sm font-semibold">Email Publik</label>
            <x-ui.input type="email" name="contact_email_public" :value="$contact_email_public" maxlength="190" />
          </div>
          <div>
            <label class="text-sm font-semibold">Jam Operasional</label>
            <x-ui.input name="contact_hours" :value="$contact_hours" maxlength="300" />
          </div>
        </div>

        <div>
          <label class="text-sm font-semibold">URL Google Maps (opsional)</label>
          <x-ui.input name="contact_map_url" :value="$contact_map_url" maxlength="500" placeholder="https://www.google.com/maps?q=..." />
        </div>

        <div>
          <label class="text-sm font-semibold">Email Tujuan Form Kontak</label>
          <x-ui.input type="email" name="contact_recipient_email" :value="$contact_recipient_email" maxlength="190" />
          <div class="text-xs text-muted mt-1">Jika kosong, fallback ke `mail.from.address`.</div>
        </div>

        <div class="grid md:grid-cols-2 gap-3">
          <div>
            <label class="text-sm font-semibold">Meta Title</label>
            <x-ui.input name="contact_meta_title" required :value="$contact_meta_title" maxlength="190" />
          </div>
          <div>
            <label class="text-sm font-semibold">Meta Description</label>
            <x-ui.input name="contact_meta_desc" required :value="$contact_meta_desc" maxlength="300" />
          </div>
        </div>
      </section>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.settings.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
