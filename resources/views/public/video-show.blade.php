@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>'Video','href'=>route('video.index')],
    ['label'=>$video->title]
  ]" />

  <div class="mt-4 surface p-4 md:p-6">
    <div class="text-2xl font-extrabold">{{ $video->title }}</div>
    @if($video->excerpt)<div class="mt-2 text-sm text-muted">{{ $video->excerpt }}</div>@endif

    <div class="mt-4">
      <div class="aspect-video w-full rounded-2xl overflow-hidden border border-[rgb(var(--border))]">
        @php
          $videoUrl = (string) $video->video_url;
          $videoUrl = preg_replace('#^https?://localhost/storage/#i', '/storage/', $videoUrl) ?? $videoUrl;
          $isUploadedFile = str_starts_with($videoUrl, '/storage/') || \Illuminate\Support\Str::endsWith(strtolower($videoUrl), ['.mp4', '.webm', '.ogg']);
        @endphp
        @if($isUploadedFile)
          <video class="w-full h-full bg-black" controls playsinline preload="metadata">
            <source src="{{ $videoUrl }}">
            Browser Anda tidak mendukung video HTML5.
          </video>
        @else
          <iframe class="w-full h-full" src="{{ $videoUrl }}" title="{{ $video->title }}"
            loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        @endif
      </div>
    </div>
  </div>
@endsection
