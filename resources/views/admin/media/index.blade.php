@extends('layouts.admin')

@section('title', 'Media Library - CMS')

@section('content')
  <x-admin.page-header title="Media library" description="Upload dan gunakan ulang media gambar yang tersimpan di storage publik dalam format yang sudah dioptimalkan." />

  @can('media.upload')
    <div class="mt-4 surface p-4">
      <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        @csrf
        <input type="file" name="file" accept="image/*" required class="w-full text-sm sm:w-auto" />
        <x-ui.button class="w-full sm:w-auto" type="submit" variant="secondary">Upload</x-ui.button>
        <div class="text-xs text-muted sm:max-w-xs">Validasi MIME dan size tetap dijalankan di server.</div>
      </form>
    </div>
  @endcan

  <div class="mt-4 grid gap-3 md:grid-cols-3 lg:grid-cols-4">
    @foreach($media as $m)
      <div class="surface p-3">
        <img class="h-40 w-full rounded-xl border border-[rgb(var(--border))] object-cover"
             loading="lazy"
             src="{{ asset('storage/' . $m->path) }}"
             alt="{{ $m->original_name }}">
        <div class="mt-2 break-all text-xs text-muted">{{ $m->path }}</div>
        <div class="mt-1 text-xs text-muted">by {{ $m->uploader?->name }}</div>
      </div>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$media" />
@endsection
