<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        $items = Video::query()->orderByDesc('published_at')->paginate(12)->withQueryString();
        return view('public.videos', compact('items'));
    }

    public function show(Video $video)
    {
        $metaTitle = $video->title;
        $metaDescription = $video->excerpt ?: $video->title;

        return view('public.video-show', compact('video', 'metaTitle', 'metaDescription'));
    }
}
