<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Services\MediaUploadService;
use App\Services\SlugService;
use App\Support\MediaPath;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Throwable;

class PhotoController extends Controller
{
    public function index()
    {
        $photos = Photo::query()->orderByDesc('id')->paginate(20);
        return view('admin.photos.index', compact('photos'));
    }

    public function create()
    {
        return view('admin.photos.form', ['photo' => new Photo()]);
    }

    public function store(Request $request, SlugService $slugger, MediaUploadService $uploader)
    {
        $data = $request->validate([
            'title' => ['required','string','max:190'],
            'excerpt' => ['nullable','string','max:400'],
            'image_path' => ['nullable','string','max:500','required_without:image_file'],
            'image_file' => ['nullable','image','mimes:jpg,jpeg,png,webp,gif','max:5120'],
            'published_at' => ['nullable','date'],
            'is_featured' => ['sometimes','boolean'],
        ]);

        $imagePath = MediaPath::normalizeStoragePath($data['image_path'] ?? null);
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeImageWithFallback($request->file('image_file'), $uploader, (int) $request->user()->id);
        }

        $photo = Photo::query()->create([
            'title' => $data['title'],
            'slug' => $slugger->uniqueSlug($data['title'], Photo::class),
            'excerpt' => $data['excerpt'] ?? null,
            'image_path' => $imagePath,
            'published_at' => $data['published_at'] ?? null,
            'is_featured' => (bool)($data['is_featured'] ?? false),
        ]);

        return redirect()->route('admin.photos.edit', $photo)->with('status','Foto berhasil dibuat.');
    }

    public function edit(Photo $photo)
    {
        return view('admin.photos.form', compact('photo'));
    }

    public function update(Request $request, Photo $photo, SlugService $slugger, MediaUploadService $uploader)
    {
        $data = $request->validate([
            'title' => ['required','string','max:190'],
            'excerpt' => ['nullable','string','max:400'],
            'image_path' => ['nullable','string','max:500','required_without:image_file'],
            'image_file' => ['nullable','image','mimes:jpg,jpeg,png,webp,gif','max:5120'],
            'published_at' => ['nullable','date'],
            'is_featured' => ['sometimes','boolean'],
            'regenerate_slug' => ['sometimes','boolean'],
        ]);

        $imagePath = MediaPath::normalizeStoragePath($data['image_path'] ?? null);
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeImageWithFallback($request->file('image_file'), $uploader, (int) $request->user()->id);
        }

        $photo->fill([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'image_path' => $imagePath,
            'published_at' => $data['published_at'] ?? null,
        ]);
        $photo->is_featured = (bool)($data['is_featured'] ?? false);
        if ($request->boolean('regenerate_slug')) {
            $photo->slug = $slugger->uniqueSlug($data['title'], Photo::class, 'slug', $photo->id);
        }
        $photo->save();

        return back()->with('status','Foto berhasil diperbarui.');
    }

    public function destroy(Photo $photo)
    {
        $photo->delete();
        return back()->with('status','Foto berhasil dihapus.');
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
