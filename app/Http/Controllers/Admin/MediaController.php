<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaFile;
use App\Services\MediaUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MediaController extends Controller
{
    public function index()
    {
        $media = MediaFile::query()->with('uploader')->orderByDesc('id')->paginate(24);
        return view('admin.media.index', compact('media'));
    }

    public function store(Request $request, MediaUploadService $uploader)
    {
        $request->validate(['file' => ['required','file']]);

        $media = $uploader->uploadPublicImage($request->file('file'), Auth::id());

        return response()->json([
            'id' => $media->id,
            'url' => asset('storage/'.$media->path),
            'path' => $media->path,
            'mime' => $media->mime,
        ]);
    }
}
