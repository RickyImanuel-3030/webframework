<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Video;
use App\Models\AdsBanner;
use App\Services\TrendingService;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index(TrendingService $trending)
    {
        $payload = Cache::remember('public:home', now()->addMinutes(5), function () {
            $breaking = Article::query()->breaking()->with(['category','author'])->latest('published_at')->take(6)->get();
            $latest = Article::query()->published()->with(['category','author'])->latest('published_at')->take(12)->get();
            $popular = Article::query()->published()->with(['category','author'])->orderByDesc('view_count')->take(10)->get();
            $featured = Article::query()->featured()->with(['category','author'])->latest('published_at')->take(6)->get();
            $heroSlides = Article::query()
                ->published()
                ->with(['category','author'])
                ->whereNotNull('cover_image_path')
                ->where('cover_image_path', '!=', '')
                ->latest('published_at')
                ->take(8)
                ->get();

            $trendingTags = Tag::query()
                ->select('tags.*')
                ->join('article_tag', 'tags.id', '=', 'article_tag.tag_id')
                ->join('articles', 'articles.id', '=', 'article_tag.article_id')
                ->where('articles.status', 'published')
                ->groupBy('tags.id')
                ->orderByRaw('COUNT(article_tag.tag_id) DESC')
                ->take(10)->get();

            $videoFeatured = Video::query()->orderByDesc('published_at')->first();
            $homeCategoryColumns = Category::query()
                ->where('is_active', true)
                ->whereHas('articles', fn($q) => $q->published())
                ->withCount([
                    'articles as published_articles_count' => fn($q) => $q->published(),
                ])
                ->orderByDesc('published_articles_count')
                ->take(6)
                ->get()
                ->map(function ($category) {
                    $category->setRelation('home_articles', Article::query()
                        ->published()
                        ->with(['category', 'author'])
                        ->where('category_id', $category->id)
                        ->latest('published_at')
                        ->take(5)
                        ->get());

                    return $category;
                })
                ->filter(fn($category) => $category->home_articles->isNotEmpty())
                ->values();

            $ads = AdsBanner::query()->where('is_active', true)->get()->groupBy('slot');

            return compact('breaking','latest','popular','featured','heroSlides','trendingTags','videoFeatured','homeCategoryColumns','ads');
        });

        $payload['trendingArticles'] = Cache::remember('public:trending:home', now()->addMinutes(5), fn() => $trending->getTrending(8));

        return view('public.home', $payload);
    }
}
