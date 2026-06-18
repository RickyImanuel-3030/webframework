<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $sort = $request->query('sort', 'newest');

        $query = Article::query()->published()->with(['category', 'author']);

        if ($q !== '') {
            $driver = DB::connection()->getDriverName();
            $useMysqlFullText = $driver === 'mysql' && mb_strlen($q) >= 3;

            if ($useMysqlFullText) {
                $query->whereRaw(
                    'MATCH(title, excerpt, content_html) AGAINST (? IN NATURAL LANGUAGE MODE)',
                    [$q]
                );
            } else {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $q).'%';
                $query->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content_html', 'like', $like);
                });
            }
        }

        if ($sort === 'popular') {
            $query->orderByDesc('view_count');
        } else {
            $query->orderByDesc('published_at');
        }

        $items = $query->paginate(12)->withQueryString();
        $metaTitle = $q !== ''
            ? Str::limit('Hasil pencarian: '.$q, 70)
            : 'Pencarian';
        $metaDescription = $q !== ''
            ? Str::limit('Hasil pencarian untuk "'.$q.'".', 160)
            : 'Cari berita terbaru berdasarkan kata kunci.';

        return view('public.search', compact('q', 'sort', 'items', 'metaTitle', 'metaDescription'));
    }
}
