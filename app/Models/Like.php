<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{
    protected $fillable = ['album_id', 'visitor_hash'];

    public function album()
    {
        return $this->belongsTo(Album::class);
    }
}
