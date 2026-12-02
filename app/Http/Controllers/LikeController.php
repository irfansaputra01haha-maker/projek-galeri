<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class LikeController extends Controller
{
    public const COOKIE = 'visitor_id';

    /** Suka / batal suka. Satu pengunjung (berdasarkan cookie) hanya bisa menyukai satu kali per album. */
    public function toggle(Request $request, Album $album)
    {
        abort_unless($album->is_published || auth()->check(), 404);

        $visitorId = $request->cookie(self::COOKIE) ?: (string) Str::uuid();
        $hash = hash('sha256', $visitorId);

        $like = Like::where('album_id', $album->id)->where('visitor_hash', $hash)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            Like::create(['album_id' => $album->id, 'visitor_hash' => $hash]);
            $liked = true;
        }

        Cookie::queue(self::COOKIE, $visitorId, 60 * 24 * 365);

        return response()->json([
            'liked' => $liked,
            'count' => $album->likes()->count(),
        ]);
    }
}
