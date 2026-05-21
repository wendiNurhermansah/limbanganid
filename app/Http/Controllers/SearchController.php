<?php

namespace App\Http\Controllers;

use App\Models\Post;

class SearchController extends Controller
{
    public function __invoke()
    {
        $query = request('q');
        $posts = [];

        if ($query) {
            $posts = Post::where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                      ->orWhere('content', 'like', "%{$query}%");
                })
                ->latest()
                ->paginate(10);
        }

        return view('frontend.search', compact('posts', 'query'));
    }
}
