@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori – CMS' : 'Tambah Kategori – CMS')

@section('content')
  <x-admin.page-header
    :title="$category->exists ? 'Edit kategori' : 'Tambah kategori'"
    description="Rapikan struktur kategori berita agar navigasi dan pengelompokan artikel tetap jelas."
  >
    <x-slot:actions>
      <a href="{{ route('admin.categories.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ $category->exists ? route('admin.categories.update',$category) : route('admin.categories.store') }}" class="grid gap-3">
      @csrf
      @if($category->exists) @method('PUT') @endif

      <div>
        <label class="text-sm font-semibold">Nama</label>
        <x-ui.input name="name" required maxlength="120" :value="$category->name" />
        @error('name')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Slug (opsional)</label>
        <x-ui.input name="slug" maxlength="140" :value="$category->slug" placeholder="auto jika kosong" />
        @error('slug')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Deskripsi</label>
        <textarea name="description" maxlength="500"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]">{{ old('description',$category->description) }}</textarea>
      </div>

      <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active',$category->is_active)) />
        Aktif
      </label>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.categories.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
