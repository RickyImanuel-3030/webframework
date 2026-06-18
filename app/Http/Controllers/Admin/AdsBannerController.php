<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdsBanner;
use Illuminate\Http\Request;

class AdsBannerController extends Controller
{
    public function index()
    {
        $ads = AdsBanner::query()->orderByDesc('id')->paginate(20);
        return view('admin.ads.index', compact('ads'));
    }

    public function create()
    {
        return view('admin.ads.form', ['ad' => new AdsBanner()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'slot' => ['required','in:header,sidebar,in_article,footer'],
            'title' => ['required','string','max:120'],
            'image_path' => ['nullable','string','max:500'],
            'target_url' => ['required','url','max:500'],
            'is_active' => ['sometimes','boolean'],
            'starts_at' => ['nullable','date'],
            'ends_at' => ['nullable','date','after_or_equal:starts_at'],
        ]);

        $ad = AdsBanner::query()->create([
            'slot'=>$data['slot'],
            'title'=>$data['title'],
            'image_path'=>$data['image_path'] ?? null,
            'target_url'=>$data['target_url'],
            'is_active'=>(bool)($data['is_active'] ?? false),
            'starts_at'=>$data['starts_at'] ?? null,
            'ends_at'=>$data['ends_at'] ?? null,
        ]);

        return redirect()->route('admin.ads.edit', $ad)->with('status','Iklan dibuat.');
    }

    public function edit(AdsBanner $ad)
    {
        return view('admin.ads.form', compact('ad'));
    }

    public function update(Request $request, AdsBanner $ad)
    {
        $data = $request->validate([
            'slot' => ['required','in:header,sidebar,in_article,footer'],
            'title' => ['required','string','max:120'],
            'image_path' => ['nullable','string','max:500'],
            'target_url' => ['required','url','max:500'],
            'is_active' => ['sometimes','boolean'],
            'starts_at' => ['nullable','date'],
            'ends_at' => ['nullable','date','after_or_equal:starts_at'],
        ]);

        $ad->fill($data);
        $ad->is_active = (bool)($data['is_active'] ?? false);
        $ad->save();

        return back()->with('status','Iklan diperbarui.');
    }

    public function destroy(AdsBanner $ad)
    {
        $ad->delete();
        return back()->with('status','Iklan dihapus.');
    }
}
