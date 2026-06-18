@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>$title]
  ]" />

  <div class="mt-4 grid gap-4 lg:grid-cols-2">
    <x-ui.card :title="$title">
      @if(!empty($intro))
        <p class="text-sm text-muted mb-3">{{ $intro }}</p>
      @endif

      <form method="post" action="{{ route('page.contact.send') }}" class="grid gap-3">
        @csrf
        <div>
          <label class="text-sm font-semibold">Nama</label>
          <x-ui.input name="name" required maxlength="100" :value="old('name')" />
          @error('name')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="text-sm font-semibold">Email</label>
          <x-ui.input type="email" name="email" required maxlength="190" :value="old('email')" />
          @error('email')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="text-sm font-semibold">Pesan</label>
          <textarea name="message" required maxlength="2000"
            class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]">{{ old('message') }}</textarea>
          @error('message')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        </div>
        <x-ui.button type="submit">Kirim</x-ui.button>
      </form>
    </x-ui.card>

    <x-ui.card title="Info Kontak">
      <div class="text-sm text-muted grid gap-2">
        @if(!empty($address))
          <div><span class="font-semibold text-[rgb(var(--text))]">Alamat:</span><br>{!! nl2br(e($address)) !!}</div>
        @endif
        @if(!empty($phone))
          <div><span class="font-semibold text-[rgb(var(--text))]">Telepon:</span> {{ $phone }}</div>
        @endif
        @if(!empty($emailPublic))
          <div><span class="font-semibold text-[rgb(var(--text))]">Email:</span> <a class="hover:text-brand-600" href="mailto:{{ $emailPublic }}">{{ $emailPublic }}</a></div>
        @endif
        @if(!empty($hours))
          <div><span class="font-semibold text-[rgb(var(--text))]">Jam Operasional:</span> {{ $hours }}</div>
        @endif
      </div>

      @if(!empty($mapUrl))
        <div class="mt-4">
          <a class="text-sm hover:text-brand-600" href="{{ $mapUrl }}" target="_blank" rel="noopener">Buka lokasi di Google Maps</a>
        </div>

        @if(\Illuminate\Support\Str::contains($mapUrl, '/maps/embed'))
          <div class="mt-3 rounded-xl overflow-hidden border border-[rgb(var(--border))]">
            <iframe
              src="{{ $mapUrl }}"
              class="w-full h-64"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
              allowfullscreen
            ></iframe>
          </div>
        @endif
      @endif
    </x-ui.card>
  </div>
@endsection
