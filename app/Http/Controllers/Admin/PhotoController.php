<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use App\Models\Setting;
use App\Services\ImageProcessor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    /** Menerima satu foto per request (diunggah berurutan oleh JavaScript). */
    public function store(Request $request, Album $album, ImageProcessor $processor)
    {
        $this->authorizeAlbum($album);

        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
            'photo.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
        ]);

        $paths = $processor->store($request->file('photo'), "albums/{$album->id}", Setting::current());

        $photo = $album->photos()->create($paths + [
            'sort_order' => (Photo::where('album_id', $album->id)->max('sort_order') ?? 0) + 1,
        ]);

        if (! $album->cover_photo_id) {
            $album->update(['cover_photo_id' => $photo->id]);
        }

        return response()->json(['id' => $photo->id, 'thumb' => $photo->thumb_url]);
    }

    public function update(Request $request, Photo $photo)
    {
        $this->authorizeAlbum($photo->album);

        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
        $data['sort_order'] = $data['sort_order'] ?? $photo->sort_order;

        $photo->update($data);

        return back()->with('success', 'Foto diperbarui.');
    }

    public function cover(Photo $photo)
    {
        $this->authorizeAlbum($photo->album);
        $photo->album->update(['cover_photo_id' => $photo->id]);

        return back()->with('success', 'Sampul album diperbarui.');
    }

    public function destroy(Photo $photo)
    {
        $album = $photo->album;
        $this->authorizeAlbum($album);

        Storage::disk('public')->delete([$photo->file_path, $photo->thumbnail_path]);
        $photo->delete();

        if ($album->cover_photo_id == $photo->id) {
            $next = Photo::where('album_id', $album->id)->orderBy('sort_order')->orderBy('id')->first();
            $album->update(['cover_photo_id' => $next?->id]);
        }

        return back()->with('success', 'Foto dihapus.');
    }

    private function authorizeAlbum(Album $album): void
    {
        abort_unless(
            auth()->user()->isSuperAdmin() || $album->user_id === auth()->id(),
            403,
            'Anda hanya dapat mengelola album milik sendiri.'
        );
    }
}
