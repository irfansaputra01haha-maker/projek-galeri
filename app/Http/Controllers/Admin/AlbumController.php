<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Album;
use App\Models\Category;
use App\Services\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $albums = Album::with('category')
            ->withCount(['photos', 'likes', 'comments'])
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%' . $request->string('q')->trim() . '%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.albums.create', $this->formData(new Album(['is_published' => false])));
    }

    public function store(Request $request, ImageProcessor $processor)
    {
        $data = $request->validate($this->rules() + [
            'photos' => ['nullable', 'array', 'max:100'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photos.*.image' => 'Berkas harus berupa gambar.',
            'photos.*.mimes' => 'Format foto yang diizinkan: JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran satu foto maksimal 5 MB.',
        ]);
        unset($data['photos']);
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id'] = $request->user()->id;

        $album = Album::create($data);

        $uploaded = 0;
        foreach ($request->file('photos', []) as $file) {
            $paths = $processor->store($file, "albums/{$album->id}");
            $album->photos()->create($paths + ['sort_order' => ++$uploaded]);
        }

        if ($uploaded > 0) {
            $album->update(['cover_image' => $album->photos()->first()?->file_path]);
        }

        return redirect()->route('admin.albums.edit', $album)
            ->with('success', $uploaded > 0 ? "Album dibuat dengan {$uploaded} foto." : 'Album dibuat. Sekarang unggah foto-fotonya.');
    }

    public function edit(Album $album)
    {
        $album->load('photos');

        return view('admin.albums.edit', $this->formData($album));
    }

    public function update(Request $request, Album $album)
    {
        $data = $request->validate($this->rules());
        $data['is_published'] = $request->boolean('is_published');

        $album->update($data);

        return back()->with('success', 'Album disimpan.');
    }

    public function destroy(Album $album)
    {
        Storage::disk('public')->deleteDirectory("albums/{$album->id}");
        $album->delete();

        return redirect()->route('admin.albums.index')->with('success', 'Album dihapus.');
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'photographer' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }

    private function formData(Album $album): array
    {
        return [
            'album' => $album,
            'categories' => Category::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('name')->get(),
        ];
    }
}
