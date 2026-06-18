@extends('layouts.admin')

@section('title', $video->exists ? 'Edit Video – CMS' : 'Tambah Video – CMS')

@section('content')
  <x-admin.page-header
    :title="$video->exists ? 'Edit video' : 'Tambah video'"
    description="Kelola metadata video, sumber embed, dan file upload dalam satu form yang konsisten."
  >
    <x-slot:actions>
      <a href="{{ route('admin.videos.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ $video->exists ? route('admin.videos.update',$video) : route('admin.videos.store') }}" enctype="multipart/form-data" class="grid gap-3">
      @csrf
      @if($video->exists) @method('PUT') @endif

      <div>
        <label class="text-sm font-semibold">Title</label>
        <x-ui.input name="title" required maxlength="190" :value="$video->title" />
      </div>

      <div>
        <label class="text-sm font-semibold">Slug (optional)</label>
        <x-ui.input name="slug" maxlength="190" :value="$video->slug" placeholder="auto jika kosong" />
      </div>

      <div>
        <label class="text-sm font-semibold">Excerpt</label>
        <textarea name="excerpt" maxlength="400"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]">{{ old('excerpt',$video->excerpt) }}</textarea>
      </div>

      <div>
        <label class="text-sm font-semibold">Video URL (embed src)</label>
        <x-ui.input name="video_url" maxlength="500" :value="$video->video_url" placeholder="https://www.youtube.com/embed/..." />
        @error('video_url')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Upload Video File (opsional)</label>
        <input
          type="file"
          name="video_file"
          accept="video/mp4,video/webm,video/ogg"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]"
        >
        @error('video_file')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        <div class="text-xs text-muted mt-1">Jika file dipilih, URL video akan otomatis memakai file hasil upload.</div>
      </div>

      <div>
        <label class="text-sm font-semibold">Cover Image Path (optional)</label>
        <x-ui.input name="cover_image_path" maxlength="500" :value="$video->cover_image_path" />
        @error('cover_image_path')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Upload Cover Image (opsional)</label>
        <input
          type="file"
          name="cover_image_file"
          accept="image/*"
          class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))]"
        >
        @error('cover_image_file')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-semibold">Published At (optional)</label>
          <x-ui.input type="datetime-local" name="published_at" :value="old('published_at', $video->published_at?->format('Y-m-d\TH:i'))" />
        </div>
        <label class="flex items-center gap-2 text-sm">
          <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$video->is_featured)) />
          Featured
        </label>
      </div>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.videos.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
