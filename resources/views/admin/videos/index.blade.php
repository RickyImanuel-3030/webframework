@extends('layouts.admin')

@section('title', 'Video - CMS')

@section('content')
  <x-admin.page-header title="Video" description="Kelola konten video dengan cepat, termasuk metadata dasar dan tanggal publish.">
    <x-slot:actions>
      <a href="{{ route('admin.videos.create') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto">Tambah</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 grid gap-3">
    @foreach($videos as $v)
      <div class="surface flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
          <div class="break-words font-semibold">{{ $v->title }}</div>
          <div class="text-xs text-muted">{{ $v->slug }} • {{ $v->published_at?->format('d M Y') ?? '-' }}</div>
        </div>
        <a href="{{ route('admin.videos.edit', $v) }}" class="w-full sm:w-auto"><x-ui.button class="w-full sm:w-auto" variant="secondary">Edit</x-ui.button></a>
      </div>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$videos" />
@endsection
