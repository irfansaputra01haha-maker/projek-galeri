<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'school_name', 'tagline', 'logo', 'banner', 'address', 'phone', 'email',
        'instagram', 'facebook', 'youtube', 'watermark_enabled', 'allow_download',
    ];

    protected static ?Setting $cached = null;

    protected function casts(): array
    {
        return [
            'watermark_enabled' => 'boolean',
            'allow_download' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::$cached ??= static::query()->first() ?? static::create([
            'school_name' => 'SMK TI DWIGUNA',
            'tagline' => 'Galeri kegiatan dan dokumentasi sekolah',
            'address' => 'Alamat sekolah belum diisi',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/'.$this->logo) : null;
    }

    public function getBannerUrlAttribute(): ?string
    {
        return $this->banner ? asset('storage/'.$this->banner) : null;
    }
}
