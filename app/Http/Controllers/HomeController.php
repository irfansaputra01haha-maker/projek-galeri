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
        $latestAlbums = Album::published()
            ->with(['category', 'coverPhoto'])
            ->withCount('photos')
            ->latest('event_date')->latest('id')
            ->take(6)->get();

        $stats = [
            'Album Kegiatan' => Album::published()->count(),
            'Foto Dokumentasi' => Photo::whereIn('album_id', Album::published()->select('id'))->count(),
            'Video' => Video::count(),
            'Kategori' => Category::count(),
        ];

        $videos = Video::latest()->take(3)->get();
        $categories = Category::orderBy('name')->get();

        return view('home', compact('latestAlbums', 'stats', 'videos', 'categories'));
    }
}
