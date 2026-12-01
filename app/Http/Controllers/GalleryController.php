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
            ->with(['category', 'coverPhoto'])
            ->withCount('photos')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->input('q').'%';
                $query->where(fn ($w) => $w
                    ->where('title', 'like', $term)
                    ->orWhere('tags', 'like', $term)
                    ->orWhere('description', 'like', $term));
            })
            ->when($request->filled('kategori'), fn ($query) => $query->whereHas(
                'category', fn ($c) => $c->where('slug', $request->input('kategori'))
            ))
            ->when($request->filled('tahun'), fn ($query) => $query->where('academic_year_id', $request->input('tahun')))
            ->latest('event_date')->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('albums.index', [
            'albums' => $albums,
            'categories' => Category::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('name')->get(),
        ]);
    }

    public function show(Album $album)
    {
        // Album draft hanya bisa dipratinjau oleh pengelola yang sudah login.
        abort_unless($album->is_published || auth()->check(), 404);

        $album->load(['category', 'academicYear', 'coverPhoto']);
        $photos = $album->photos()->orderBy('sort_order')->orderBy('id')->get();

        $related = Album::published()
            ->with(['category', 'coverPhoto'])
            ->withCount('photos')
            ->where('category_id', $album->category_id)
            ->where('id', '!=', $album->id)
            ->latest('event_date')->take(3)->get();

        return view('albums.show', compact('album', 'photos', 'related'));
    }
}
