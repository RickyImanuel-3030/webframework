@extends('layouts.public')

@section('title', 'Video – Fullpower News')
@section('meta_description', 'Kumpulan video unggulan dan terbaru dari redaksi.')

@section('content')
  <x-ui.breadcrumb :items="[
    ['label'=>'Beranda','href'=>route('home')],
    ['label'=>'Video']
  ]" />

  <div class="mt-4 grid gap-3">
    @foreach($items as $v)
      <a class="surface p-4 block hover:border-brand-600 transition" href="{{ route('video.show',$v) }}">
        <div class="text-xs text-muted">{{ optional($v->published_at)->format('d M Y') }}</div>
        <div class="mt-1 font-bold">{{ $v->title }}</div>
        @if($v->excerpt)<div class="mt-2 text-sm text-muted">{{ $v->excerpt }}</div>@endif
      </a>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$items" />
@endsection
