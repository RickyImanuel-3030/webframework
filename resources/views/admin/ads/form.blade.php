@extends('layouts.admin')

@section('title', $ad->exists ? 'Edit Iklan – CMS' : 'Tambah Iklan – CMS')

@section('content')
  <x-admin.page-header
    :title="$ad->exists ? 'Edit iklan' : 'Tambah iklan'"
    description="Atur slot banner, periode aktif, dan target URL dari satu form yang lebih rapi."
  >
    <x-slot:actions>
      <a href="{{ route('admin.ads.index') }}" class="w-full sm:w-auto">
        <x-ui.button class="w-full sm:w-auto" variant="secondary">Kembali</x-ui.button>
      </a>
    </x-slot:actions>
  </x-admin.page-header>

  <div class="mt-4 surface p-4">
    <form method="post" action="{{ $ad->exists ? route('admin.ads.update',$ad) : route('admin.ads.store') }}" class="grid gap-3">
      @csrf
      @if($ad->exists) @method('PUT') @endif

      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-semibold">Slot</label>
          <x-ui.select name="slot" required>
            @foreach(['header','sidebar','in_article','footer'] as $slot)
              <option value="{{ $slot }}" @selected(old('slot',$ad->slot)===$slot)>{{ $slot }}</option>
            @endforeach
          </x-ui.select>
          @error('slot')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="text-sm font-semibold">Title</label>
          <x-ui.input name="title" required maxlength="190" :value="$ad->title" />
          @error('title')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
        </div>
      </div>

      <div>
        <label class="text-sm font-semibold">Target URL</label>
        <x-ui.input name="target_url" required maxlength="500" :value="$ad->target_url" />
        @error('target_url')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
      </div>

      <div>
        <label class="text-sm font-semibold">Image Path (optional)</label>
        <x-ui.input name="image_path" maxlength="500" :value="$ad->image_path" placeholder="upload via media library, lalu paste path" />
      </div>

      <div class="grid md:grid-cols-2 gap-3">
        <div>
          <label class="text-sm font-semibold">Starts At (optional)</label>
          <x-ui.input type="datetime-local" name="starts_at" :value="old('starts_at', $ad->starts_at?->format('Y-m-d\TH:i'))" />
        </div>
        <div>
          <label class="text-sm font-semibold">Ends At (optional)</label>
          <x-ui.input type="datetime-local" name="ends_at" :value="old('ends_at', $ad->ends_at?->format('Y-m-d\TH:i'))" />
        </div>
      </div>

      <label class="flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active',$ad->is_active)) />
        Aktif
      </label>

      <div class="flex gap-2">
        <x-ui.button type="submit">Simpan</x-ui.button>
        <a href="{{ route('admin.ads.index') }}"><x-ui.button variant="secondary">Kembali</x-ui.button></a>
      </div>
    </form>
  </div>
@endsection
