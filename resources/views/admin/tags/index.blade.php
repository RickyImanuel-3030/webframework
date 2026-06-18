@extends('layouts.admin')

@section('title', 'Tag - CMS')

@section('content')
  <x-admin.page-header title="Tag" description="Kelola tag untuk memperkuat klasifikasi dan penemuan artikel di newsroom.">
    <x-slot:actions>
      <a href="{{ route('admin.tags.create') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto">Tambah</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4">
    <x-ui.table :headers="['Nama', 'Slug', 'Aksi']">
      @foreach($tags as $t)
        <tr class="border-t" style="border-color: rgb(var(--border));">
          <td class="px-4 py-3 font-semibold">{{ $t->name }}</td>
          <td class="px-4 py-3 text-sm text-muted">{{ $t->slug }}</td>
          <td class="px-4 py-3 text-sm">
            <a class="hover:text-brand-600" href="{{ route('admin.tags.edit', $t) }}">Edit</a>
          </td>
        </tr>
      @endforeach

      @slot('mobile')
        @foreach($tags as $t)
          <div class="surface p-4">
            <div class="font-semibold">{{ $t->name }}</div>
            <div class="text-xs text-muted">{{ $t->slug }}</div>
            <div class="mt-2"><a class="text-sm hover:text-brand-600" href="{{ route('admin.tags.edit', $t) }}">Edit</a></div>
          </div>
        @endforeach
      @endslot
    </x-ui.table>
  </div>
@endsection
