<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = ['category_id', 'title', 'youtube_url', 'description'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getYoutubeIdAttribute(): ?string
    {
        $pattern = '~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $this->youtube_url, $m) ? $m[1] : null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id ? 'https://www.youtube-nocookie.com/embed/' . $this->youtube_id : null;
    }

    public function getThumbnailUrlAttribute(): string
    {
        return $this->youtube_id
            ? 'https://img.youtube.com/vi/' . $this->youtube_id . '/hqdefault.jpg'
            : Album::placeholder();
    }
}
