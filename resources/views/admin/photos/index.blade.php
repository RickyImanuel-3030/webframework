@extends('layouts.admin')

@section('title', 'Foto - CMS')

@section('content')
  <x-admin.page-header title="Foto" description="Kelola galeri foto dengan tampilan yang lebih ringkas untuk editing dan publish.">
    <x-slot:actions>
      <a href="{{ route('admin.photos.create') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto">Tambah</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 grid gap-3 md:grid-cols-2">
    @foreach($photos as $p)
      <div class="surface flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0">
          <div class="truncate font-semibold">{{ $p->title }}</div>
          <div class="text-xs text-muted">{{ $p->slug }} • {{ $p->published_at?->format('d M Y') ?? '-' }}</div>
        </div>
        <a href="{{ route('admin.photos.edit', $p) }}" class="w-full sm:w-auto"><x-ui.button class="w-full sm:w-auto" variant="secondary">Edit</x-ui.button></a>
      </div>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$photos" />
@endsection
