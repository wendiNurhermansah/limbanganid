<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;

class DetailController extends Controller
{
    public function __invoke($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        
        $post->increment('views');

        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->limit(4)
            ->get();

        $approvedComments = $post->approvedComments()->get();

        return view('frontend.detail', compact('post', 'relatedPosts', 'approvedComments'));
    }
}
