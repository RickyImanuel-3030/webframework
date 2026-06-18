<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Services\SlugService;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::query()->orderBy('name')->paginate(30);
        return view('admin.tags.index', compact('tags'));
    }

    public function create()
    {
        return view('admin.tags.form', ['tag' => new Tag()]);
    }

    public function store(Request $request, SlugService $slugger)
    {
        $data = $request->validate(['name' => ['required','string','max:80']]);
        $tag = Tag::query()->create([
            'name' => $data['name'],
            'slug' => $slugger->uniqueSlug($data['name'], Tag::class),
        ]);

        return redirect()->route('admin.tags.edit', $tag)->with('status','Tag dibuat.');
    }

    public function edit(Tag $tag)
    {
        return view('admin.tags.form', compact('tag'));
    }

    public function update(Request $request, Tag $tag, SlugService $slugger)
    {
        $data = $request->validate([
            'name' => ['required','string','max:80'],
            'regenerate_slug' => ['sometimes','boolean'],
        ]);

        $tag->name = $data['name'];
        if ($request->boolean('regenerate_slug')) {
            $tag->slug = $slugger->uniqueSlug($data['name'], Tag::class, 'slug', $tag->id);
        }
        $tag->save();

        return back()->with('status','Tag diperbarui.');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();
        return back()->with('status','Tag dihapus.');
    }
}
