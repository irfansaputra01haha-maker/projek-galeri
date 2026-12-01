<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Album;
use App\Models\Category;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $albums = Album::with(['category', 'user', 'coverPhoto'])
            ->withCount('photos')
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('q'), fn ($q) => $q->where('title', 'like', '%'.$request->input('q').'%'))
            ->when($request->input('status') === 'published', fn ($q) => $q->where('is_published', true))
            ->when($request->input('status') === 'draft', fn ($q) => $q->where('is_published', false))
            ->latest('event_date')->latest('id')
            ->paginate(15)->withQueryString();

        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.albums.create', $this->formData() + [
            'defaultYear' => AcademicYear::where('is_active', true)->value('id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['is_published'] = $request->boolean('is_published');
        $data['user_id'] = $request->user()->id;
        $data['slug'] = Album::makeSlug($data['title']);

        $album = Album::create($data);

        return redirect()->route('admin.albums.edit', $album)
            ->with('success', 'Album dibuat. Sekarang unggah foto-fotonya.');
    }

    public function edit(Album $album)
    {
        $this->authorizeAlbum($album);

        return view('admin.albums.edit', $this->formData() + [
            'album' => $album,
            'photos' => Photo::where('album_id', $album->id)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, Album $album)
    {
        $this->authorizeAlbum($album);

        $data = $request->validate($this->rules());
        $data['is_published'] = $request->boolean('is_published');
        $album->update($data);

        return back()->with('success', 'Album diperbarui.');
    }

    public function destroy(Album $album)
    {
        $this->authorizeAlbum($album);

        Storage::disk('public')->deleteDirectory("albums/{$album->id}");
        $album->delete();

        return redirect()->route('admin.albums.index')->with('success', 'Album dihapus.');
    }

    private function authorizeAlbum(Album $album): void
    {
        abort_unless(
            auth()->user()->isSuperAdmin() || $album->user_id === auth()->id(),
            403,
            'Anda hanya dapat mengelola album milik sendiri.'
        );
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('name')->get(),
            'years' => AcademicYear::orderByDesc('name')->get(),
        ];
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'academic_year_id' => ['nullable', 'exists:academic_years,id'],
            'event_date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'photographer' => ['nullable', 'string', 'max:150'],
            'tags' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
