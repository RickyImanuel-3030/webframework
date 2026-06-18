@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>$title]
  ]" />

  <div class="mt-4 surface p-4 md:p-6 prose dark:prose-invert max-w-none">
    <h1>{{ $title }}</h1>
    @if(!empty($aboutContent))
      {!! nl2br(e($aboutContent)) !!}
    @else
      <p>Konten halaman belum diisi. Silakan update dari Admin &gt; Settings &gt; Konten Halaman Publik.</p>
    @endif
  </div>
@endsection
