@extends('layouts.public')

@section('title', 'Foto – Fullpower News')
@section('meta_description', 'Galeri foto terbaru dan unggulan.')

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>'Foto']
  ]" />

  <div class="mt-4 grid gap-3 md:grid-cols-2">
    @foreach($items as $p)
      <a class="surface p-4 block hover:border-brand-600 transition" href="{{ route('photo.show',$p) }}">
        <div class="text-xs text-muted">{{ optional($p->published_at)->format('d M Y') }}</div>
        <div class="mt-1 font-bold">{{ $p->title }}</div>
        @if($p->image_path)
          <img class="mt-3 w-full h-48 object-cover rounded-2xl border border-[rgb(var(--border))]"
               loading="lazy"
               src="{{ \App\Support\MediaPath::publicUrl($p->image_path) }}"
               alt="{{ $p->title }}">
        @endif
        @if($p->excerpt)<div class="mt-2 text-sm text-muted">{{ $p->excerpt }}</div>@endif
      </a>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
