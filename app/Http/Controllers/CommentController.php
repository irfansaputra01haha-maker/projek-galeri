<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Album $album)
    {
        abort_unless($album->is_published || auth()->check(), 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'body' => ['required', 'string', 'min:2', 'max:1000'],
            'website' => ['nullable', 'max:0'], // honeypot anti-spam: harus kosong
        ], [
            'name.required' => 'Nama wajib diisi.',
            'body.required' => 'Komentar wajib diisi.',
            'body.min' => 'Komentar terlalu pendek.',
            'body.max' => 'Komentar maksimal 1000 karakter.',
            'website.max' => 'Pengiriman ditolak.',
        ]);

        $album->comments()->create([
            'name' => strip_tags($data['name']),
            'body' => strip_tags($data['body']),
            'is_approved' => true, // ubah ke false jika ingin setiap komentar disetujui admin dulu
        ]);

        return redirect(route('gallery.show', $album) . '#komentar')->with('comment_sent', 'Komentar Anda terkirim.');
    }
}
