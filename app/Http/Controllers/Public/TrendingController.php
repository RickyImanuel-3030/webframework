<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\TrendingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Pagination\LengthAwarePaginator;

class TrendingController extends Controller
{
    public function index(TrendingService $trending)
    {
        $halfLifeHours = 48;
        $perPage = 12;

        $articles = Cache::remember(
            'public:trending',
            now()->addMinutes(5),
            fn() => $trending->getTrending(24, $halfLifeHours)
        );

        $page = LengthAwarePaginator::resolveCurrentPage();
        $items = new LengthAwarePaginator(
            $articles->forPage($page, $perPage)->values(),
            $articles->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('public.trending', compact('items', 'halfLifeHours'));
    }
}
