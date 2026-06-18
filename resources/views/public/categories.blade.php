@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>'Kategori']
  ]" />

  <div class="mt-4 news-panel p-4 md:p-5">
    <h1 class="text-2xl font-extrabold tracking-tight">Kategori</h1>
    <p class="text-sm text-muted mt-1">Pilih kategori sesuai topik yang ingin Anda baca.</p>
  </div>

  <div class="mt-4 grid gap-3 md:grid-cols-2 lg:grid-cols-3">
    @forelse($categories as $c)
      <a href="{{ route('category.show', $c) }}" class="news-panel p-4 hover:border-brand-600 transition">
        <div class="text-lg font-bold">{{ $c->name }}</div>
        @if(!empty($c->description))
          <div class="mt-1 text-sm text-muted line-clamp-2">{{ $c->description }}</div>
        @endif
        <div class="mt-3 text-xs font-semibold uppercase tracking-wide text-muted">
          {{ number_format($c->published_count) }} artikel
        </div>
      </a>
    @empty
      <div class="news-panel p-4 text-sm text-muted md:col-span-2 lg:col-span-3">
        Belum ada kategori aktif.
      </div>
    @endforelse
  </div>
@endsection
