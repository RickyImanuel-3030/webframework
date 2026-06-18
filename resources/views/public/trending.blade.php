@extends('layouts.public')

@section('title', 'Trending - Fullpower News')
@section('meta_description', 'Berita trending berbasis skor deterministik: view_count + share_count + recency decay.')

@section('content')
  <x-ui.breadcrumb :items="[
    ['label' => 'Beranda', 'href' => route('home')],
    ['label' => 'Trending']
  ]" />

  <div class="public-listing-head mt-4">
    <div>
      <h1 class="public-listing-title">Trending</h1>
      <div class="public-listing-subtitle">
        Rumus skor deterministik: <code>(view_count + 3xshare_count) x exp(-hours / half_life)</code> dengan half-life = {{ $halfLifeHours }} jam.
      </div>
    </div>
  </div>

  <div class="public-article-grid mt-5">
    @foreach($items as $a)
      <x-public.article-card :article="$a" />
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
