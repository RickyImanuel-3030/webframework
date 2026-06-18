@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>'Foto','href'=>route('photo.index')],
    ['label'=>$photo->title]
  ]" />

  <div class="mt-4 surface p-4 md:p-6">
    <div class="text-2xl font-extrabold">{{ $photo->title }}</div>
    @if($photo->excerpt)<div class="mt-2 text-sm text-muted">{{ $photo->excerpt }}</div>@endif

    <div class="mt-4">
      <img class="w-full rounded-3xl border border-[rgb(var(--border))]" loading="lazy"
           src="{{ \App\Support\MediaPath::publicUrl($photo->image_path) }}"
           alt="{{ $photo->title }}">
    </div>
  </div>
@endsection
