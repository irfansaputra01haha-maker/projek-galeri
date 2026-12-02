<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Album;
use App\Models\Category;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $albums = Album::published()
            ->with('category')
            ->withCount(['photos', 'likes', 'comments' => fn ($q) => $q->where('is_approved', true)])
            ->when($request->filled('q'), function ($query) use ($request) {
                $s = $request->string('q')->trim()->toString();
                $query->where(fn ($w) => $w
                    ->where('title', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")
                    ->orWhere('location', 'like', "%{$s}%"));
            })
            ->when($request->filled('category'), fn ($q) => $q->whereHas(
                'category', fn ($c) => $c->where('slug', $request->string('category')->toString())
            ))
            ->when($request->filled('year'), fn ($q) => $q->where('academic_year_id', (int) $request->input('year')))
            ->latestEvent()
            ->paginate(12)
            ->withQueryString();

        return view('gallery.index', [
            'albums' => $albums,
            'categories' => Category::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('name')->get(),
        ]);
    }

    public function show(Request $request, Album $album)
    {
        abort_unless($album->is_published || auth()->check(), 404);

        $album->load(['photos', 'category', 'academicYear', 'user']);

        $related = Album::published()
            ->with('category')->withCount(['photos', 'likes', 'comments' => fn ($q) => $q->where('is_approved', true)])
            ->where('id', '!=', $album->id)
            ->when($album->category_id, fn ($q) => $q->where('category_id', $album->category_id))
            ->latestEvent()->take(3)->get();

        $comments = $album->comments()->where('is_approved', true)->latest()->take(50)->get();
        $likesCount = $album->likes()->count();
        $visitorId = $request->cookie(LikeController::COOKIE);
        $liked = $visitorId
            ? $album->likes()->where('visitor_hash', hash('sha256', $visitorId))->exists()
            : false;

        return view('gallery.show', compact('album', 'related', 'comments', 'likesCount', 'liked'));
    }
}
