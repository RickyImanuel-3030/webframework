@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="$breadcrumbs" />

  <div class="public-listing-head mt-4">
    <div>
      <h1 class="public-listing-title">{{ $heading }}</h1>
      @if(!empty($subheading))<div class="public-listing-subtitle">{{ $subheading }}</div>@endif
    </div>

    <form method="get" class="flex flex-wrap gap-2">
      <x-ui.select name="sort" onchange="this.form.submit()">
        <option value="latest" @selected(request('sort','latest')==='latest')>Terbaru</option>
        <option value="popular" @selected(request('sort')==='popular')>Populer</option>
      </x-ui.select>
      <noscript>
        <x-ui.button type="submit" variant="secondary">Sort</x-ui.button>
      </noscript>
    </form>
  </div>

  <div class="public-article-grid mt-5">
    @foreach($items as $a)
      <x-public.article-card :article="$a" />
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
