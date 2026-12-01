<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $videos = Video::with('category')
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas(
                'category', fn ($c) => $c->where('slug', $request->input('kategori'))
            ))
            ->latest()->paginate(12)->withQueryString();

        return view('videos.index', [
            'videos' => $videos,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
