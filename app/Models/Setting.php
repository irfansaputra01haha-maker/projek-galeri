<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'school_name', 'tagline', 'hero_title', 'hero_subtitle', 'logo', 'hero_image',
        'address', 'phone', 'email', 'instagram', 'facebook', 'youtube', 'maps_embed', 'watermark_enabled',
    ];

    protected function casts(): array
    {
        return ['watermark_enabled' => 'boolean'];
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static(['school_name' => 'SMK TI DWIGUNA']);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? asset('storage/' . $this->logo) : null;
    }

    /** Tautan untuk tombol "Buka di Google Maps". */
    public function getMapsLinkAttribute(): ?string
    {
        return $this->address
            ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->school_name . ' ' . $this->address)
            : null;
    }

    public function getHeroUrlAttribute(): ?string
    {
        return $this->hero_image ? asset('storage/' . $this->hero_image) : null;
    }
}
