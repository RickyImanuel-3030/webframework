@extends('layouts.admin')

@section('title', $tag->exists ? 'Edit Tag – CMS' : 'Tambah Tag – CMS')

@section('content')
  <x-admin.page-header
    :title="$tag->exists ? 'Edit tag' : 'Tambah tag'"
    description="Gunakan tag untuk memperkaya klasifikasi artikel dan mempermudah pencarian konten."
  >
    <x-slot:actions>
      <a href="{{ route('admin.tags.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ $tag->exists ? route('admin.tags.update',$tag) : route('admin.tags.store') }}" class="grid gap-3">
      @csrf
      @if($tag->exists) @method('PUT') @endif

      <div>
        <label class="text-sm font-semibold">Nama</label>
        <x-ui.input name="name" required maxlength="120" :value="$tag->name" />
        @error('name')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Slug (opsional)</label>
        <x-ui.input name="slug" maxlength="140" :value="$tag->slug" placeholder="auto jika kosong" />
        @error('slug')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.tags.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
