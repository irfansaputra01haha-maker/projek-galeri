<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    protected $fillable = ['category_id', 'title', 'youtube_url', 'description'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public static function extractId(?string $url): ?string
    {
        if ($url && preg_match(
            '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~',
            $url,
            $m
        )) {
            return $m[1];
        }

        return null;
    }

    public function getYoutubeIdAttribute(): ?string
    {
        return self::extractId($this->youtube_url);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return 'https://img.youtube.com/vi/'.$this->youtube_id.'/hqdefault.jpg';
    }
}
