@extends('layouts.admin')

@section('title', 'Kategori - CMS')

@section('content')
  <x-admin.page-header title="Kategori" description="Kelola kategori berita agar struktur konten tetap rapi dan mudah dinavigasi.">
    <x-slot:actions>
      <a href="{{ route('admin.categories.create') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto">Tambah</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4">
    <x-ui.table :headers="['Nama', 'Slug', 'Aktif', 'Aksi']">
      @foreach($categories as $c)
        <tr class="border-t" style="border-color: rgb(var(--border));">
          <td class="px-4 py-3 font-semibold">{{ $c->name }}</td>
          <td class="px-4 py-3 text-sm text-muted">{{ $c->slug }}</td>
          <td class="px-4 py-3 text-sm">{{ $c->is_active ? 'Ya' : 'Tidak' }}</td>
          <td class="px-4 py-3 text-sm">
            <a class="hover:text-brand-600" href="{{ route('admin.categories.edit', $c) }}">Edit</a>
          </td>
        </tr>
      @endforeach

      @slot('mobile')
        @foreach($categories as $c)
          <div class="surface p-4">
            <div class="font-semibold">{{ $c->name }}</div>
            <div class="text-xs text-muted">{{ $c->slug }}</div>
            <div class="mt-2 text-xs text-muted">Aktif: {{ $c->is_active ? 'Ya' : 'Tidak' }}</div>
            <div class="mt-2"><a class="text-sm hover:text-brand-600" href="{{ route('admin.categories.edit', $c) }}">Edit</a></div>
          </div>
        @endforeach
      @endslot
    </x-ui.table>
  </div>
@endsection
