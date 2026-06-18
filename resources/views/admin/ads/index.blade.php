@extends('layouts.admin')

@section('title', 'Iklan Banner - CMS')

@section('content')
  <x-admin.page-header title="Iklan banner" description="Kelola banner per slot, periode tayang, dan status aktif dalam satu area yang lebih ringkas.">
    <x-slot:actions>
      <a href="{{ route('admin.ads.create') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto">Tambah</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 grid gap-3">
    @foreach($ads as $a)
      <div class="surface flex flex-col gap-3 p-4 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
        <div class="min-w-0">
          <div class="break-words font-semibold">{{ $a->title }}</div>
          <div class="text-xs text-muted">Slot: {{ $a->slot }} • Active: {{ $a->is_active ? 'Ya' : 'Tidak' }}</div>
          <div class="text-xs text-muted">Range: {{ $a->starts_at?->format('d M Y') ?? '-' }} → {{ $a->ends_at?->format('d M Y') ?? '-' }}</div>
        </div>
        <div class="flex w-full gap-2 sm:w-auto">
          <a href="{{ route('admin.ads.edit', $a) }}" class="w-full sm:w-auto"><x-ui.button class="w-full sm:w-auto" variant="secondary">Edit</x-ui.button></a>
        </div>
      </div>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$ads" />
@endsection
