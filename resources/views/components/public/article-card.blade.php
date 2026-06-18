@props(['article'])

@php
  $publishedLabel = $article->published_at?->diffForHumans() ?? optional($article->published_at)->format('d M Y');
  $viewLabel = $article->view_count >= 1000
      ? number_format($article->view_count / 1000, 1).'k'
      : number_format($article->view_count);
@endphp

<article class="public-article-card">
  <a href="{{ route('article.show', $article) }}" class="public-article-card-link">
    <div class="public-article-card-media-shell">
      <img
        class="public-article-card-media"
        loading="lazy"
        src="{{ \App\Support\MediaPath::publicUrlOrDefault($article->cover_image_path) }}"
        alt="{{ $article->title }}"
      />

      @if($article->category?->name)
        <span class="public-article-card-badge">{{ $article->category->name }}</span>
      @endif
    </div>

    <div class="public-article-card-body">
      <h3 class="public-article-card-title line-clamp-2">
        {{ $article->title }}
      </h3>

      @if($article->excerpt)
        <p class="public-article-card-excerpt line-clamp-3">{{ $article->excerpt }}</p>
      @endif

      <div class="public-article-card-meta">
        <span>{{ $publishedLabel }}</span>
        <span>{{ $viewLabel }} views</span>
      </div>
    </div>
  </a>
</article>
