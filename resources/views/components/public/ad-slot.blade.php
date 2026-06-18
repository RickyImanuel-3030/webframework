@props(['slot'])

@php
  // Placeholder aman: tidak embed script network spesifik.
  // Admin dapat membuat AdsBanner aktif pada slot ini.
  $banners = \App\Models\AdsBanner::activeForSlot($slot)->limit(1)->get();
@endphp

<div class="surface p-3">
  <div class="flex items-center justify-between">
    <div class="text-xs text-muted">Slot iklan: {{ $slot }}</div>
    <div class="text-xs text-muted">Placeholder aman</div>
  </div>

  @forelse($banners as $b)
    <a href="{{ $b->target_url }}" rel="sponsored noopener nofollow" class="block mt-2">
      <img
        src="{{ \App\Support\MediaPath::publicUrlOrDefault($b->image_path) }}"
        alt="{{ $b->title }}"
        class="w-full rounded-xl"
        loading="lazy"
      >
    </a>
  @empty
    <div class="mt-2 text-sm text-muted">
      Tidak ada banner aktif. (Admin: modul Iklan &rarr; buat banner aktif + rentang waktu)
    </div>
  @endforelse

  {{-- TODO: Jika ingin memasang script ads network, simpan script di site_settings dan render dengan sanitizer ketat. --}}
</div>
