<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Video;

class HomeController extends Controller
{
    public function index()
    {
        $albums = Album::published()->with('category')->withCount(['photos', 'likes', 'comments' => fn ($q) => $q->where('is_approved', true)])->latestEvent()->take(6)->get();
        $videos = Video::latest()->take(3)->get();
        $categories = Category::withCount(['albums' => fn ($q) => $q->published()])->orderBy('name')->get();

        $stats = [
            'albums' => Album::published()->count(),
            'photos' => Photo::whereHas('album', fn ($q) => $q->published())->count(),
            'videos' => Video::count(),
            'categories' => $categories->count(),
        ];

        return view('home', compact('albums', 'videos', 'categories', 'stats'));
    }
}
