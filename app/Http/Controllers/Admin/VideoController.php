<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Video;
use App\Services\MediaUploadService;
use App\Services\SlugService;
use App\Support\MediaPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Throwable;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::query()->orderByDesc('id')->paginate(20);
        return view('admin.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.videos.form', ['video' => new Video()]);
    }

    public function store(Request $request, SlugService $slugger, MediaUploadService $uploader)
    {
        $data = $request->validate([
            'title' => ['required','string','max:190'],
            'excerpt' => ['nullable','string','max:400'],
            'video_url' => ['nullable','url','max:500','required_without:video_file'],
            'video_file' => ['nullable','file','mimetypes:video/mp4,video/webm,video/ogg','max:51200'],
            'cover_image_path' => ['nullable','string','max:500'],
            'cover_image_file' => ['nullable','image','mimes:jpg,jpeg,png,webp,gif','max:5120'],
            'published_at' => ['nullable','date'],
            'is_featured' => ['sometimes','boolean'],
        ]);

        $videoUrl = $data['video_url'] ?? null;
        if ($request->hasFile('video_file')) {
            $storedPath = $request->file('video_file')->store('videos', 'public');
            $videoUrl = '/storage/'.$storedPath;
        } elseif (is_string($videoUrl)) {
            $videoUrl = preg_replace('#^https?://localhost/storage/#i', '/storage/', $videoUrl) ?? $videoUrl;
        }

        $coverImagePath = MediaPath::normalizeStoragePath($data['cover_image_path'] ?? null);
        if ($request->hasFile('cover_image_file')) {
            $coverImagePath = $this->storeImageWithFallback($request->file('cover_image_file'), $uploader, (int) $request->user()->id);
        }

        $video = Video::query()->create([
            'title' => $data['title'],
            'slug' => $slugger->uniqueSlug($data['title'], Video::class),
            'excerpt' => $data['excerpt'] ?? null,
            'video_url' => $videoUrl,
            'cover_image_path' => $coverImagePath,
            'published_at' => $data['published_at'] ?? null,
            'is_featured' => (bool)($data['is_featured'] ?? false),
        ]);

        return redirect()->route('admin.videos.edit', $video)->with('status','Video berhasil dibuat.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.form', compact('video'));
    }

    public function update(Request $request, Video $video, SlugService $slugger, MediaUploadService $uploader)
    {
        $data = $request->validate([
            'title' => ['required','string','max:190'],
            'excerpt' => ['nullable','string','max:400'],
            'video_url' => ['nullable','url','max:500','required_without:video_file'],
            'video_file' => ['nullable','file','mimetypes:video/mp4,video/webm,video/ogg','max:51200'],
            'cover_image_path' => ['nullable','string','max:500'],
            'cover_image_file' => ['nullable','image','mimes:jpg,jpeg,png,webp,gif','max:5120'],
            'published_at' => ['nullable','date'],
            'is_featured' => ['sometimes','boolean'],
            'regenerate_slug' => ['sometimes','boolean'],
        ]);

        $videoUrl = $data['video_url'] ?? null;
        if ($request->hasFile('video_file')) {
            $storedPath = $request->file('video_file')->store('videos', 'public');
            $videoUrl = '/storage/'.$storedPath;
        } elseif (is_string($videoUrl)) {
            $videoUrl = preg_replace('#^https?://localhost/storage/#i', '/storage/', $videoUrl) ?? $videoUrl;
        }

        $coverImagePath = MediaPath::normalizeStoragePath($data['cover_image_path'] ?? null);
        if ($request->hasFile('cover_image_file')) {
            $coverImagePath = $this->storeImageWithFallback($request->file('cover_image_file'), $uploader, (int) $request->user()->id);
        }

        $video->fill([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'video_url' => $videoUrl,
            'cover_image_path' => $coverImagePath,
            'published_at' => $data['published_at'] ?? null,
        ]);
        $video->is_featured = (bool)($data['is_featured'] ?? false);
        if ($request->boolean('regenerate_slug')) {
            $video->slug = $slugger->uniqueSlug($data['title'], Video::class, 'slug', $video->id);
        }
        $video->save();

        return back()->with('status','Video berhasil diperbarui.');
    }

    public function destroy(Video $video)
    {
        $video->delete();
        return back()->with('status','Video berhasil dihapus.');
    }

    private function storeImageWithFallback(UploadedFile $file, MediaUploadService $uploader, int $uploaderId): string
    {
        try {
            return $uploader->uploadPublicImage($file, $uploaderId)->path;
        } catch (Throwable) {
            return $file->store('media', 'public');
        }
    }
}
