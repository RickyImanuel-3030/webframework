<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Photo;

class PhotoController extends Controller
{
    public function index()
    {
        $items = Photo::query()->orderByDesc('published_at')->paginate(12)->withQueryString();
        return view('public.photos', compact('items'));
    }

    public function show(Photo $photo)
    {
        $metaTitle = $photo->title;
        $metaDescription = $photo->excerpt ?: $photo->title;

        return view('public.photo-show', compact('photo', 'metaTitle', 'metaDescription'));
    }
}
