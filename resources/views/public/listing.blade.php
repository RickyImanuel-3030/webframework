@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="$breadcrumbs" />

  <div class="public-listing-head mt-4">
    <div>
      <h1 class="public-listing-title">{{ $heading }}</h1>
      @if(!empty($subheading))
        <div class="public-listing-subtitle">{{ $subheading }}</div>
      @endif
    </div>

    <form method="get" class="flex flex-wrap gap-2">
      @if(isset($filters['category']))
        <input type="hidden" name="category" value="{{ $filters['category'] }}">
      @endif
      @if(isset($filters['tag']))
        <input type="hidden" name="tag" value="{{ $filters['tag'] }}">
      @endif

      <x-ui.select name="sort" onchange="this.form.submit()">
        <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Terbaru</option>
        <option value="popular" @selected(($filters['sort'] ?? '') === 'popular')>Populer</option>
      </x-ui.select>

      <x-ui.input name="q" placeholder="Cari…" value="{{ $filters['q'] ?? '' }}" />
      <x-ui.button type="submit" variant="secondary">Filter</x-ui.button>
    </form>
  </div>

  <div class="public-article-grid mt-5">
    @foreach($items as $a)
      <x-public.article-card :article="$a" />
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
