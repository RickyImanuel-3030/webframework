@extends('layouts.admin')

@section('title', $photo->exists ? 'Edit Foto – CMS' : 'Tambah Foto – CMS')

@section('content')
  <x-admin.page-header
    :title="$photo->exists ? 'Edit foto' : 'Tambah foto'"
    description="Kelola metadata, gambar utama, dan jadwal tayang untuk konten foto."
  >
    <x-slot:actions>
      <a href="{{ route('admin.photos.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ $photo->exists ? route('admin.photos.update',$photo) : route('admin.photos.store') }}" enctype="multipart/form-data" class="grid gap-3">
      @csrf
      @if($photo->exists) @method('PUT') @endif

      <div>
        <label class="text-sm font-semibold">Title</label>
        <x-ui.input name="title" required maxlength="190" :value="$photo->title" />
      </div>

      <div>
        <label class="text-sm font-semibold">Slug (optional)</label>
        <x-ui.input name="slug" maxlength="190" :value="$photo->slug" placeholder="auto jika kosong" />
      </div>

      <div>
        <label class="text-sm font-semibold">Excerpt</label>
        <textarea name="excerpt" maxlength="400"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]">{{ old('excerpt',$photo->excerpt) }}</textarea>
      </div>

      <div>
        <label class="text-sm font-semibold">Image Path</label>
        <x-ui.input name="image_path" maxlength="500" :value="$photo->image_path" placeholder="upload via media library, lalu paste path" />
        @error('image_path')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Upload Image (opsional)</label>
        <input
          type="file"
          name="image_file"
          accept="image/*"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]"
        >
        @error('image_file')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        <div class="text-xs text-muted mt-1">Jika file dipilih, path foto akan otomatis memakai hasil upload.</div>
      </div>

      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-semibold">Published At (optional)</label>
          <x-ui.input type="datetime-local" name="published_at" :value="old('published_at', $photo->published_at?->format('Y-m-d\TH:i'))" />
        </div>
        <label class="flex items-center gap-2 text-sm">
          <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$photo->is_featured)) />
          Featured
        </label>
      </div>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.photos.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
