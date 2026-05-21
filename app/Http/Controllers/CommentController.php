<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class CommentController extends Controller
{
    public function store()
    {
        $validated = request()->validate([
            'post_id' => 'required|exists:posts,id',
            'name' => 'required|string',
            'comment' => 'required|string',
        ]);

        Comment::create($validated);

        return redirect()->back()->with('success', 'Komentar Anda telah dikirim dan menunggu persetujuan');
    }
}
