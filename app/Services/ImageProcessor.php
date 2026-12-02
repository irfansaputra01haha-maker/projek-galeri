<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageProcessor
{
    private const MAX_SIDE = 1920;

    /**
     * Kompres, buat thumbnail, dan (opsional) beri watermark logo sekolah.
     * Gambar di-encode ulang sehingga aman dari file berbahaya yang menyamar sebagai gambar.
     *
     * @return array{file_path: string, thumbnail_path: string}
     */
    public function store(UploadedFile $file, string $dir): array
    {
        $disk = Storage::disk('public');
        $manager = new ImageManager(new Driver());
        $name = Str::uuid() . '.jpg';

        $image = \App\Support\GdLoader::read($manager, $file->getRealPath());
        $image->scaleDown(width: self::MAX_SIDE, height: self::MAX_SIDE);

        $setting = Setting::current();
        if ($setting->watermark_enabled && $setting->logo && $disk->exists($setting->logo)) {
            $mark = \App\Support\GdLoader::read($manager, $disk->path($setting->logo))->scaleDown(width: 160);
            $image->place($mark, 'bottom-right', 24, 24, 60);
        }

        $disk->put("$dir/$name", (string) $image->toJpeg(80));

        $thumb = \App\Support\GdLoader::read($manager, $file->getRealPath())->cover(480, 360);
        $disk->put("$dir/thumbs/$name", (string) $thumb->toJpeg(75));

        return ['file_path' => "$dir/$name", 'thumbnail_path' => "$dir/thumbs/$name"];
    }

    public function delete(?string ...$paths): void
    {
        Storage::disk('public')->delete(array_filter($paths));
    }
}
