<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    private const YT = '~(youtu\.be/|youtube\.com/(watch\?|embed/|shorts/|live/))~';

    public function index()
    {
        return view('admin.videos.index', [
            'videos' => Video::with('category')->latest()->paginate(15),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Video::create($this->validated($request));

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
        $video->update($this->validated($request));

        return redirect()->route('admin.videos.index')->with('success', 'Video disimpan.');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return back()->with('success', 'Video dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'youtube_url' => ['required', 'url', 'regex:' . self::YT],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
        ], [
            'youtube_url.regex' => 'Masukkan tautan YouTube yang valid.',
        ]);
    }
}
