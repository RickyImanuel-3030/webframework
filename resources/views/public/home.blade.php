@extends('layouts.public')

@section('title', ($siteName ?? config('app.name')).' - Berita Terbaru')

@section('content')
  @php
    $lead = $breaking->first() ?? $latest->first();
    $daily = $latest->take(5);
    $dailyPrimary = $daily->first();
    $dailyRest = $daily->slice(1, 4);
    $featuredSlides = collect($heroSlides ?? [])
      ->merge([$lead])
      ->merge($featured)
      ->filter()
      ->unique('id')
      ->take(8)
      ->values()
      ->map(fn($a) => [
        'id' => $a->id,
        'title' => $a->title,
        'excerpt' => $a->excerpt,
        'url' => route('article.show', $a),
        'image' => \App\Support\MediaPath::publicUrlOrDefault($a->cover_image_path),
      ]);
  @endphp

  <div class="public-home-shell">
    <div class="public-home-hero">
      <div class="public-home-primary">
        <section
          class="news-panel public-hero-panel public-home-featured"
          x-data="featuredSlider({{ \Illuminate\Support\Js::from($featuredSlides) }})"
          x-init="init()"
          @mouseenter="stop()"
          @mouseleave="start()"
        >
          <div class="public-home-featured-stage">
            <div class="absolute top-4 left-4 z-10 section-label section-label-red">Featured Articles</div>
            <template x-if="slides.length">
              <div class="absolute inset-0">
                <div class="absolute inset-0 overflow-hidden">
                  <div
                    class="flex h-full w-full transition-transform duration-700 ease-in-out"
                    :style="`transform: translateX(-${current * 100}%);`"
                  >
                    <template x-for="slide in slides" :key="slide.id">
                      <div class="relative h-full w-full shrink-0">
                        <img class="absolute inset-0 h-full w-full object-cover" :src="slide.image" :alt="slide.title">
                        <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(0,0,0,.78),rgba(0,0,0,.12))]"></div>
                        <div class="absolute bottom-0 left-0 right-0 p-6 text-white lg:p-8">
                          <a class="block text-[1.85rem] font-black leading-tight hover:underline line-clamp-2 lg:text-[2.45rem]" :href="slide.url" x-text="slide.title"></a>
                          <p class="mt-3 max-w-2xl text-sm/relaxed text-white/85 line-clamp-2 lg:text-[0.96rem]" x-show="slide.excerpt" x-text="slide.excerpt"></p>
                        </div>
                      </div>
                    </template>
                  </div>
                </div>

                <button type="button" class="absolute left-4 top-1/2 -translate-y-1/2 h-10 w-10 rounded-full bg-black/40 text-white hover:bg-black/60" @click="prev()" aria-label="Previous featured news">&lsaquo;</button>
                <button type="button" class="absolute right-4 top-1/2 -translate-y-1/2 h-10 w-10 rounded-full bg-black/40 text-white hover:bg-black/60" @click="next()" aria-label="Next featured news">&rsaquo;</button>
              </div>
            </template>

            <template x-if="!slides.length">
              <div class="absolute inset-0">
                <div class="absolute inset-0 bg-[linear-gradient(135deg,#5a5a5a,#2f2f2f)]"></div>
                <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(0,0,0,.72),rgba(0,0,0,.15))]"></div>
                @if($lead)
                  <div class="absolute bottom-0 left-0 right-0 p-6 text-white">
                    <a class="block text-2xl font-bold leading-tight hover:underline line-clamp-2" href="{{ route('article.show',$lead) }}">{{ $lead->title }}</a>
                  </div>
                @endif
              </div>
            </template>
          </div>
        </section>

        <section class="news-panel public-side-stack p-4">
          <section class="space-y-2">
            <div class="text-3xl font-black leading-none">Fullpower Social</div>
            <p class="text-sm text-muted">Ikuti kanal sosial redaksi untuk update cepat.</p>
            <div class="flex flex-wrap gap-2 text-xs font-semibold uppercase">
              @if(!empty($socialFacebook))<a class="news-social-btn" href="{{ $socialFacebook }}" rel="noopener nofollow">Facebook</a>@endif
              @if(!empty($socialX))<a class="news-social-btn" href="{{ $socialX }}" rel="noopener nofollow">X</a>@endif
              @if(!empty($socialInstagram))<a class="news-social-btn" href="{{ $socialInstagram }}" rel="noopener nofollow">Instagram</a>@endif
              @if(!empty($socialYoutube))<a class="news-social-btn" href="{{ $socialYoutube }}" rel="noopener nofollow">Youtube</a>@endif
              @if(!empty($socialLinkedin))<a class="news-social-btn" href="{{ $socialLinkedin }}" rel="noopener nofollow">LinkedIn</a>@endif
              @if(!empty($socialTiktok))<a class="news-social-btn" href="{{ $socialTiktok }}" rel="noopener nofollow">TikTok</a>@endif
              @if(!empty($socialWhatsapp))<a class="news-social-btn" href="{{ $socialWhatsapp }}" rel="noopener nofollow">WhatsApp</a>@endif
            </div>
          </section>

          <div class="mt-3">
            <x-public.ad-slot slot="sidebar" />
          </div>

          <section class="mt-3 space-y-2 public-current-issue">
            <div class="section-label section-label-blue">Current Issue</div>
            <div>
              @if($featured->first())
                <article class="public-current-issue-item">
                  <img class="public-current-issue-media" src="{{ \App\Support\MediaPath::publicUrlOrDefault($featured->first()->cover_image_path) }}" alt="{{ $featured->first()->title }}">
                  <div>
                    <a class="block text-[1rem] font-semibold leading-snug hover:text-brand-600 line-clamp-2" href="{{ route('article.show',$featured->first()) }}">{{ $featured->first()->title }}</a>
                    <div class="mt-1 text-sm text-muted">{{ $featured->first()->published_at?->diffForHumans() }}</div>
                  </div>
                </article>
              @endif
            </div>
          </section>
        </section>
      </div>

      <aside class="public-home-rail">
        <section class="news-panel public-home-latest p-5 lg:p-6">
          <div class="panel-head">
            <div class="section-label section-label-red">Berita Terbaru</div>
          </div>

          @if($dailyPrimary)
            <article class="public-home-latest-feature">
              <img
                class="absolute inset-0 h-full w-full object-cover"
                loading="lazy"
                src="{{ \App\Support\MediaPath::publicUrlOrDefault($dailyPrimary->cover_image_path) }}"
                alt="{{ $dailyPrimary->title }}"
              >
              <div class="absolute inset-0 bg-[linear-gradient(to_top,rgba(0,0,0,.78),rgba(0,0,0,.12))]"></div>
              <div class="relative z-10 flex h-full flex-col justify-end p-4 text-white">
                <div class="text-xs text-white/85">{{ $dailyPrimary->published_at?->diffForHumans() }}</div>
                <a class="mt-2 block text-[1.08rem] font-bold leading-snug hover:underline line-clamp-2" href="{{ route('article.show', $dailyPrimary) }}">
                  {{ $dailyPrimary->title }}
                </a>
              </div>
            </article>
          @endif

          <div class="public-home-latest-list">
            @foreach($dailyRest as $a)
              <article class="public-home-latest-item">
                <img
                  class="public-home-latest-thumb"
                  loading="lazy"
                  src="{{ \App\Support\MediaPath::publicUrlOrDefault($a->cover_image_path) }}"
                  alt="{{ $a->title }}"
                >
                <div>
                  <a class="block text-[1rem] font-semibold leading-snug hover:text-brand-600 line-clamp-2" href="{{ route('article.show', $a) }}">
                    {{ $a->title }}
                  </a>
                  <div class="mt-1 text-sm text-muted">{{ $a->published_at?->diffForHumans() }}</div>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      </aside>
    </div>

    <div class="news-grid mt-6 gap-6">
      <section class="news-panel p-5 lg:col-span-12 lg:p-6">
        <div class="panel-head">
          <div class="section-label section-label-blue">Trending Tags</div>
          <a href="{{ route('trending') }}" class="panel-view-all">View</a>
        </div>
        <div class="mt-4 flex flex-wrap gap-2">
          @foreach($trendingTags as $t)
            <a class="news-tag" href="{{ route('tag.show',$t) }}">#{{ $t->name }}</a>
          @endforeach
        </div>

        <div class="mt-5 border-t border-[rgb(var(--border))] pt-4">
          <div class="text-sm font-semibold uppercase tracking-wide text-muted">Cover Story</div>
          @if($trendingArticles->first())
            <a class="mt-2 block text-lg font-bold leading-tight hover:text-brand-600 line-clamp-2" href="{{ route('article.show',$trendingArticles->first()) }}">
              {{ $trendingArticles->first()->title }}
            </a>
          @endif
        </div>
      </section>
    </div>

    @if(($homeCategoryColumns ?? collect())->isNotEmpty())
      <section class="mt-8">
        <div class="public-category-showcase">
          @foreach($homeCategoryColumns as $category)
            @php
              $columnArticles = $category->home_articles ?? collect();
              $mainArticle = $columnArticles->first();
              $subArticles = $columnArticles->slice(1, 4);
              $mainViews = $mainArticle
                ? ($mainArticle->view_count >= 1000
                    ? number_format($mainArticle->view_count / 1000, 1).'k'
                    : number_format($mainArticle->view_count))
                : null;
            @endphp

            <div class="public-category-column">
              <div class="public-category-head">
                <a href="{{ route('category.show', $category) }}" class="public-category-title">
                  <span>{{ $category->name }}</span>
                  <span class="public-category-chevron">&rsaquo;</span>
                </a>
              </div>

              @if($mainArticle)
                <article class="public-category-feature">
                  <img
                    class="absolute inset-0 h-full w-full object-cover"
                    loading="lazy"
                    src="{{ \App\Support\MediaPath::publicUrlOrDefault($mainArticle->cover_image_path) }}"
                    alt="{{ $mainArticle->title }}"
                  >

                  <div class="relative z-10 flex min-h-[13.6rem] flex-col justify-end p-5 text-white">
                    <div class="text-sm text-white/85">{{ $mainArticle->published_at?->diffForHumans() }}</div>
                    <a class="mt-3 block text-[1.08rem] font-bold leading-snug hover:underline line-clamp-2" href="{{ route('article.show', $mainArticle) }}">
                      {{ $mainArticle->title }}
                    </a>
                    <div class="mt-4 flex items-center justify-between gap-3 text-sm text-white/85">
                      <span class="truncate">{{ $mainArticle->author?->name }}</span>
                      <span class="shrink-0">{{ $mainViews }}</span>
                    </div>
                  </div>
                </article>
              @endif

              <div class="public-category-list">
                @foreach($subArticles as $article)
                  <article class="public-category-item">
                    <img
                      class="public-category-thumb"
                      loading="lazy"
                      src="{{ \App\Support\MediaPath::publicUrlOrDefault($article->cover_image_path) }}"
                      alt="{{ $article->title }}"
                    >

                    <div>
                      <a class="block text-[1.02rem] font-medium leading-snug hover:text-brand-600 line-clamp-2" href="{{ route('article.show', $article) }}">
                        {{ $article->title }}
                      </a>
                      <div class="mt-1 text-sm text-muted">
                        {{ $article->published_at?->diffForHumans() ?? optional($article->published_at)->format('d M Y') }}
                      </div>
                    </div>
                  </article>
                @endforeach
              </div>
            </div>
          @endforeach
        </div>
      </section>
    @endif
  </div>

@endsection
