<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasSlug;

    protected $fillable = [
        'category_id', 'academic_year_id', 'user_id', 'title', 'slug', 'description',
        'event_date', 'location', 'photographer', 'cover_image', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class)->orderBy('sort_order')->orderBy('id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeLatestEvent($query)
    {
        return $query->orderByDesc('event_date')->orderByDesc('id');
    }

    /** URL sampul ukuran penuh (untuk header/OG image). */
    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }

        $first = $this->photos()->first();

        return $first ? $first->url : self::placeholder();
    }

    /** URL sampul versi thumbnail (untuk kartu album). */
    public function getCoverThumbUrlAttribute(): string
    {
        if ($this->cover_image) {
            $thumb = dirname($this->cover_image) . '/thumbs/' . basename($this->cover_image);

            return asset('storage/' . $thumb);
        }

        $first = $this->photos()->first();

        return $first ? $first->thumb_url : self::placeholder();
    }

    public static function placeholder(): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480"><rect width="100%" height="100%" fill="#e5e9f2"/><text x="50%" y="50%" fill="#8a94ab" font-family="sans-serif" font-size="22" text-anchor="middle">Belum ada foto</text></svg>';

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
