@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>'Penulis'],
    ['label'=>$author->name]
  ]" />

  <div class="mt-4 surface p-4 md:p-6">
    <div class="flex items-start gap-4">
      <div class="flex-1">
        <div class="text-2xl font-extrabold">{{ $author->name }}</div>
        @if($profile?->bio)
          <div class="mt-2 text-sm text-muted">{{ $profile->bio }}</div>
        @endif

        <div class="mt-3 flex flex-wrap gap-2 text-sm">
          @if($profile?->twitter)<a class="hover:text-brand-600" rel="noopener nofollow" href="{{ $profile->twitter }}">Twitter</a>@endif
          @if($profile?->instagram)<a class="hover:text-brand-600" rel="noopener nofollow" href="{{ $profile->instagram }}">Instagram</a>@endif
          @if($profile?->website)<a class="hover:text-brand-600" rel="noopener nofollow" href="{{ $profile->website }}">Website</a>@endif
        </div>
      </div>
    </div>
  </div>

  <div class="public-article-grid mt-6">
    @foreach($items as $a)
      <x-public.article-card :article="$a" />
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
