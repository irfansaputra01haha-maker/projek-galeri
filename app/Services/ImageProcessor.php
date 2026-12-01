<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Alignment;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageProcessor
{
    /**
     * Kompres foto (maks 1920px, WebP), buat thumbnail 480x360,
     * dan tempel watermark logo bila diaktifkan.
     *
     * @return array{file_path: string, thumbnail_path: string}
     */
    public function store(
        UploadedFile $file,
        string $dir,
        ?Setting $setting = null
    ): array {
        $manager = new ImageManager(new Driver());
        $disk = Storage::disk('public');

        $name = Str::uuid() . '.webp';

        // Baca foto upload
        $image = $manager->decodeSplFileInfo($file);
        $image->scaleDown(width: 1920, height: 1920);

        // Watermark logo
        if (
            $setting?->watermark_enabled &&
            $setting->logo &&
            $disk->exists($setting->logo)
        ) {
            $logo = $manager->decodePath(
                $disk->path($setting->logo)
            );

            $logo->scaleDown(
                width: max(80, (int) ($image->width() * 0.12))
            );

            $image->insert(
                $logo,
                20,
                20,
                Alignment::BOTTOM_RIGHT,
                0.6
            );
        }

        // Simpan foto utama dalam format WebP
        $disk->put(
            "$dir/$name",
            (string) $image->encodeUsingFileExtension(
                'webp',
                quality: 80
            )
        );

        // Buat thumbnail
        $thumb = $manager->decodeSplFileInfo($file);
        $thumb->cover(480, 360);

        $disk->put(
            "$dir/thumbs/$name",
            (string) $thumb->encodeUsingFileExtension(
                'webp',
                quality: 75
            )
        );

        return [
            'file_path' => "$dir/$name",
            'thumbnail_path' => "$dir/thumbs/$name",
        ];
    }
}
