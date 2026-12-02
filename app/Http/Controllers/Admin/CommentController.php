<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        return view('admin.comments.index', [
            'comments' => Comment::with('album')->latest()->paginate(20),
        ]);
    }

    public function toggle(Comment $comment)
    {
        $comment->update(['is_approved' => ! $comment->is_approved]);

        return back()->with('success', $comment->is_approved ? 'Komentar ditampilkan.' : 'Komentar disembunyikan.');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }
}
