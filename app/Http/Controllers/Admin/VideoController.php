<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        return view('admin.videos.index', [
            'videos' => Video::with('category')->latest()->paginate(15),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return redirect()->route('admin.videos.index');
    }

    public function store(Request $request)
    {
        Video::create($request->validate($this->rules()));

        return back()->with('success', 'Video ditambahkan.');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', [
            'video' => $video,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Video $video)
    {
        $video->update($request->validate($this->rules()));

        return redirect()->route('admin.videos.index')->with('success', 'Video diperbarui.');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return back()->with('success', 'Video dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'youtube_url' => ['required', 'url', function ($attribute, $value, $fail) {
                if (! Video::extractId($value)) {
                    $fail('Tautan YouTube tidak valid.');
                }
            }],
        ];
    }
}
