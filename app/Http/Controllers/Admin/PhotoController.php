<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use App\Services\ImageProcessor;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function store(Request $request, Album $album, ImageProcessor $processor)
    {
        $request->validate([
            'photos' => ['required', 'array', 'max:100'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // maks. 5 MB per foto
        ], [
            'photos.required' => 'Pilih minimal satu foto.',
            'photos.*.image' => 'Berkas harus berupa gambar.',
            'photos.*.mimes' => 'Format yang diizinkan: JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran satu foto maksimal 5 MB.',
        ]);

        $order = (int) Photo::where('album_id', $album->id)->max('sort_order');

        foreach ($request->file('photos') as $file) {
            $paths = $processor->store($file, "albums/{$album->id}");
            $album->photos()->create($paths + ['sort_order' => ++$order]);
        }

        if (! $album->cover_image) {
            $first = $album->photos()->first();
            $album->update(['cover_image' => $first?->file_path]);
        }

        return back()->with('success', count($request->file('photos')) . ' foto berhasil diunggah.');
    }

    public function update(Request $request, Photo $photo)
    {
        $photo->update($request->validate(['caption' => ['nullable', 'string', 'max:255']]));

        return back()->with('success', 'Keterangan foto disimpan.');
    }

    public function cover(Photo $photo)
    {
        $photo->album->update(['cover_image' => $photo->file_path]);

        return back()->with('success', 'Sampul album diganti.');
    }

    public function destroy(Photo $photo, ImageProcessor $processor)
    {
        $album = $photo->album;
        $processor->delete($photo->file_path, $photo->thumbnail_path);
        $wasCover = $album->cover_image === $photo->file_path;
        $photo->delete();

        if ($wasCover) {
            $album->update(['cover_image' => $album->photos()->first()?->file_path]);
        }

        return back()->with('success', 'Foto dihapus.');
    }
}
