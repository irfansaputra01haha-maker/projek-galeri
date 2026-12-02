<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoGalleryController extends Controller
{
    public function index(Request $request)
    {
        $videos = Video::with('category')
            ->when($request->filled('category'), fn ($q) => $q->whereHas(
                'category', fn ($c) => $c->where('slug', $request->string('category')->toString())
            ))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('videos.index', [
            'videos' => $videos,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
