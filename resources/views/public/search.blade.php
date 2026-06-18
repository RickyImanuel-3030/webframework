@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label' => 'Beranda', 'href' => route('home')],
    ['label' => 'Pencarian']
  ]" />

  <div class="public-listing-head mt-4">
    <div>
      <h1 class="public-listing-title">Pencarian</h1>
      <div class="public-listing-subtitle">Query: <span class="font-semibold">{{ $q }}</span> - Hasil: {{ $items->total() }}</div>
    </div>
  </div>

  <div class="public-article-grid mt-5">
    @foreach($items as $a)
      <x-public.article-card :article="$a" />
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
