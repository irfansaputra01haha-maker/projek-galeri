<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Photo;
use App\Models\Video;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'counts' => [
                'Album terbit' => Album::published()->count(),
                'Album draft' => Album::where('is_published', false)->count(),
                'Foto' => Photo::count(),
                'Video' => Video::count(),
                'Suka' => Like::count(),
                'Komentar' => Comment::count(),
            ],
            'latest' => Album::with('category')->withCount('photos')->latest()->take(6)->get(),
        ]);
    }
}
