@extends('layouts.public')

@section('title', $metaTitle)
@section('meta_description', $metaDescription)
@section('og_type', 'article')

@push('schema')
<script type="application/ld+json">
{!! json_encode($schemaArticle, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
</script>
<script type="application/ld+json">
{!! json_encode($schemaBreadcrumb, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
  @if(!empty($previewMode))
    <div class="surface border-amber-300 bg-amber-50 px-4 py-3 text-sm text-amber-900">
      Mode preview admin. Halaman ini belum tentu dapat diakses publik sebelum artikel dipublish.
    </div>
  @endif

  <x-ui.breadcrumb :items="$breadcrumbs" />

  <article class="mt-4">
    <header class="grid gap-2">
      <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
        <span class="px-2 py-1 rounded-full border border-[rgb(var(--border))]">{{ $article->category->name }}</span>
        <span>&bull;</span>
        <span>{{ optional($article->published_at)->format('d M Y, H:i') }}</span>
        <span>&bull;</span>
        <span>{{ $article->reading_time }} menit baca</span>
        <span>&bull;</span>
        <span>{{ number_format($article->view_count) }} views</span>
      </div>

      <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight leading-tight">
        {{ $article->title }}
      </h1>

      <div class="text-sm text-muted">
        Oleh <a class="hover:text-brand-600" href="{{ route('author.show',$article->author_id) }}">{{ $article->author->name }}</a>
      </div>

      <img class="mt-3 w-full rounded-3xl border border-[rgb(var(--border))] object-cover"
           loading="lazy"
           src="{{ \App\Support\MediaPath::publicUrlOrDefault($article->cover_image_path) }}"
           alt="{{ $article->title }}">
    </header>

    <div class="my-6">
      <x-public.ad-slot slot="in_article" />
    </div>

    <section class="mt-6 surface p-4 md:p-6">
      <div class="prose dark:prose-invert max-w-none">
        {!! $renderedContentHtml !!}
      </div>
    </section>

    <div class="mt-6 flex flex-wrap items-center gap-2">
      @foreach($article->tags as $t)
        <a href="{{ route('tag.show',$t) }}" class="px-3 py-1 rounded-full text-xs border border-[rgb(var(--border))] hover:text-brand-600">
          #{{ $t->name }}
        </a>
      @endforeach
    </div>

    @unless(!empty($previewMode))
      <section class="mt-6 surface p-4">
        <div class="font-bold">Bagikan</div>
        <div class="mt-3 flex flex-wrap gap-2">
          @foreach($shareLinks as $key => $_)
            @php
              $label = match($key) {
                'wa' => 'WhatsApp',
                'fb' => 'Facebook',
                'x' => 'X',
                'telegram' => 'Telegram',
                default => strtoupper($key),
              };
              $brand = match($key) {
                'wa' => 'background:#25D366;color:#fff;',
                'fb' => 'background:#1877F2;color:#fff;',
                'x' => 'background:#111827;color:#fff;',
                'telegram' => 'background:#2AABEE;color:#fff;',
                default => 'background:rgb(var(--surface-3));color:rgb(var(--text));',
              };
            @endphp
            <a
              class="inline-flex h-10 w-10 items-center justify-center rounded-xl transition focus:outline-none focus-visible:ring-2 focus-visible:ring-[rgb(var(--focus))] focus-visible:ring-offset-2 focus-visible:ring-offset-[rgb(var(--surface))] border border-[rgb(var(--border))]"
              style="{{ $brand }}"
              href="{{ route('share.redirect', ['article' => $article, 'channel' => $key]) }}"
              target="_blank"
              rel="noopener nofollow"
              title="{{ $label }}"
              aria-label="Bagikan ke {{ $label }}"
            >
              @if($key === 'wa')
                <svg class="h-5 w-5 block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.5 0 .16 5.35.16 11.92c0 2.1.55 4.15 1.6 5.95L0 24l6.3-1.66a11.84 11.84 0 0 0 5.76 1.47h.01c6.56 0 11.9-5.34 11.9-11.91 0-3.18-1.24-6.16-3.45-8.42Zm-8.46 18.3h-.01a9.9 9.9 0 0 1-5.05-1.39l-.36-.22-3.74.98 1-3.64-.23-.37a9.9 9.9 0 0 1-1.52-5.25C2.16 6.44 6.59 2 12.05 2c2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.9 6.99c0 5.46-4.44 9.9-9.88 9.9Z"/>
                </svg>
              @elseif($key === 'fb')
                <svg class="h-5 w-5 block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07c0 6.02 4.39 11 10.13 11.93v-8.43H7.08v-3.5h3.05V9.41c0-3.03 1.8-4.7 4.56-4.7 1.32 0 2.7.24 2.7.24v2.97h-1.52c-1.5 0-1.97.94-1.97 1.9v2.27h3.36l-.54 3.5H13.9V24C19.62 23.07 24 18.1 24 12.07Z"/>
                </svg>
              @elseif($key === 'x')
                <svg class="h-5 w-5 block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.25l-4.9-6.42L6.44 22H3.33l7.24-8.28L.8 2h6.4l4.43 5.86L18.9 2Z"/>
                </svg>
              @elseif($key === 'telegram')
                <svg class="h-5 w-5 block" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                  <path d="M9.78 15.17 9.4 20.5c.54 0 .77-.23 1.05-.5l2.5-2.38 5.18 3.79c.95.53 1.62.25 1.88-.87l3.41-15.97h.01c.31-1.46-.53-2.03-1.46-1.68L1.95 10.4c-1.4.55-1.38 1.33-.24 1.69l5.11 1.6L18.69 6.2c.56-.35 1.07-.16.64.19"/>
                </svg>
              @else
                <span class="text-xs font-bold">{{ strtoupper($key) }}</span>
              @endif
            </a>
          @endforeach
        </div>
        <div class="mt-2 text-xs text-muted">Share counter dihitung server-side via endpoint share.</div>
      </section>
    @endunless

    <section class="mt-6">
      <h2 class="text-lg font-bold">Related Posts</h2>
      <div class="public-article-grid mt-3">
        @foreach($related as $a)
          <x-public.article-card :article="$a" />
        @endforeach
      </div>
    </section>

    @if($commentsEnabled)
      <section id="comments" class="mt-8">
        <h2 class="text-lg font-bold">Komentar</h2>

        <x-ui.card>
          <form method="post" action="{{ route('article.comment.store', $article) }}" class="grid gap-3">
            @csrf
            <div class="grid md:grid-cols-2 gap-3">
              <div>
                <label class="text-sm font-semibold">Nama</label>
                <x-ui.input name="name" required maxlength="100" />
                @error('name')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
              </div>
              <div>
                <label class="text-sm font-semibold">Email</label>
                <x-ui.input type="email" name="email" required maxlength="190" />
                @error('email')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
              </div>
            </div>
            <div>
              <label class="text-sm font-semibold">Komentar</label>
              <textarea name="content" required maxlength="1000"
                class="w-full rounded-xl border px-3 py-2 text-sm bg-[rgb(var(--surface))] border-[rgb(var(--border))] text-[rgb(var(--text))] focus:ring-2 focus:ring-[rgb(var(--focus))] focus:border-[rgb(var(--focus))]"></textarea>
              @error('content')<div class="text-xs text-red-600 mt-1">{{ $message }}</div>@enderror
            </div>
            <div>
              <x-ui.button type="submit">Kirim</x-ui.button>
              <span class="ml-2 text-xs text-muted">Komentar masuk antrian moderasi.</span>
            </div>
          </form>
        </x-ui.card>

        <div class="mt-4 grid gap-3">
          @forelse($comments as $c)
            <div class="surface p-4">
              <div class="text-sm font-semibold">{{ $c->name }}</div>
              <div class="text-xs text-muted">{{ $c->created_at->format('d M Y H:i') }}</div>
              <div class="mt-2 text-sm">{{ e($c->content) }}</div>
            </div>
          @empty
            <div class="text-sm text-muted">Belum ada komentar.</div>
          @endforelse
        </div>
      </section>
    @endif
  </article>
@endsection
