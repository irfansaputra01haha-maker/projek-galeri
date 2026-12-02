<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasSlug;

    protected $fillable = ['name', 'slug'];

    public function slugSource(): string
    {
        return 'name';
    }

    public function albums()
    {
        return $this->hasMany(Album::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }
}
