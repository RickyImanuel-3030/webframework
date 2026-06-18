@extends('layouts.admin')

@section('title', 'Moderasi Komentar - CMS')

@section('content')
  <x-admin.page-header title="Moderasi komentar" description="Review komentar masuk dengan tampilan yang lebih rapi untuk approve, hide, atau hapus tanpa kehilangan konteks artikel." />

  <div class="grid gap-3">
    @foreach($comments as $c)
      <div class="surface p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-start sm:justify-between">
          <div class="min-w-0">
            <div class="font-semibold">{{ $c->name }} <span class="text-xs text-muted">({{ $c->email }})</span></div>
            <div class="text-xs text-muted">
              Artikel: <a class="hover:text-brand-600" href="{{ route('admin.articles.edit', $c->article_id) }}">#{{ $c->article_id }}</a>
              • {{ $c->created_at->format('d M Y H:i') }}
              • Status: <span class="font-semibold">{{ $c->status }}</span>
            </div>
          </div>
          <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row">
            <form method="post" action="{{ route('admin.comments.approve', $c) }}" class="w-full sm:w-auto">
              @csrf
              <x-ui.button class="w-full sm:w-auto" variant="secondary" type="submit">Approve</x-ui.button>
            </form>
            <form method="post" action="{{ route('admin.comments.hide', $c) }}" class="w-full sm:w-auto">
              @csrf
              <x-ui.button class="w-full sm:w-auto" variant="secondary" type="submit">Hide</x-ui.button>
            </form>
            <form method="post" action="{{ route('admin.comments.destroy', $c) }}" class="w-full sm:w-auto">
              @csrf
              @method('DELETE')
              <x-ui.button class="w-full sm:w-auto" variant="danger" type="submit">Delete</x-ui.button>
            </form>
          </div>
        </div>
        <div class="mt-4 text-sm leading-7">{{ e($c->content) }}</div>
      </div>
    @endforeach
  </div>

  <x-ui.pagination :paginator="$comments" />
@endsection
