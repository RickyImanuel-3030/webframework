@extends('layouts.admin')

@section('title', 'Artikel - CMS')

@section('content')
  @php
    $statusKey = request('status');
    $tabs = [
      ['key' => null, 'label' => 'Semua', 'href' => route('admin.articles.index')],
      ['key' => 'draft', 'label' => 'Draft', 'href' => route('admin.articles.index', ['status' => 'draft'])],
      ['key' => 'submitted', 'label' => 'Submitted', 'href' => route('admin.articles.index', ['status' => 'submitted'])],
      ['key' => 'review', 'label' => 'Review', 'href' => route('admin.articles.index', ['status' => 'review'])],
      ['key' => 'revision', 'label' => 'Revision', 'href' => route('admin.articles.index', ['status' => 'revision'])],
      ['key' => 'published', 'label' => 'Published', 'href' => route('admin.articles.index', ['status' => 'published'])],
      ['key' => 'archived', 'label' => 'Archived', 'href' => route('admin.articles.index', ['status' => 'archived'])],
    ];
    $active = $statusKey ?: null;
  @endphp

  <x-admin.page-header title="Manajemen artikel" description="Kelola alur berita dari draft sampai publish dalam tampilan yang lebih fokus dan mudah dipindai.">
    @can('create', \App\Models\Article::class)
      <x-slot:actions>
        <a href="{{ route('admin.articles.create') }}" class="w-full sm:w-auto">
          <x-ui.button class="w-full sm:w-auto">Buat Artikel</x-ui.button>
        </a>
      </x-slot:actions>
    @endcan
  </x-admin.page-header>

  <div class="mt-4">
    <x-ui.tabs :tabs="$tabs" :active="$active" />
  </div>

  <div class="mt-4">
    <x-ui.table :headers="['Judul', 'Status', 'Penulis', 'Update', 'Aksi']">
      @foreach($articles as $a)
        <tr class="border-t" style="border-color: rgb(var(--border));">
          <td class="px-4 py-3 font-semibold">
            @can('view', $a)
              <a class="hover:text-brand-600" href="{{ route('admin.articles.edit', $a) }}">{{ $a->title }}</a>
            @else
              <span>{{ $a->title }}</span>
            @endcan
            <div class="text-xs text-muted">{{ $a->category?->name }}</div>
          </td>
          <td class="px-4 py-3"><x-ui.badge-status :status="$a->status" /></td>
          <td class="px-4 py-3 text-sm">{{ $a->author?->name }}</td>
          <td class="px-4 py-3 text-sm text-muted">{{ $a->updated_at->diffForHumans() }}</td>
          <td class="px-4 py-3 text-sm">
            @can('view', $a)
              <a class="hover:text-brand-600" href="{{ route('admin.articles.edit', $a) }}">
                @can('update', $a)
                  Edit
                @else
                  Review
                @endcan
              </a>
            @else
              <span class="text-muted">-</span>
            @endcan
          </td>
        </tr>
      @endforeach

      @slot('mobile')
        @foreach($articles as $a)
          <div class="surface p-4">
            <div class="font-semibold">
              @can('view', $a)
                <a class="hover:text-brand-600" href="{{ route('admin.articles.edit', $a) }}">{{ $a->title }}</a>
              @else
                <span>{{ $a->title }}</span>
              @endcan
            </div>
            <div class="mt-2 flex items-center gap-2">
              <x-ui.badge-status :status="$a->status" />
              <span class="text-xs text-muted">{{ $a->author?->name }}</span>
            </div>
            <div class="mt-2 text-xs text-muted">Update: {{ $a->updated_at->diffForHumans() }}</div>
          </div>
        @endforeach
      @endslot
    </x-ui.table>

    <x-ui.pagination :paginator="$articles" />
  </div>
@endsection
