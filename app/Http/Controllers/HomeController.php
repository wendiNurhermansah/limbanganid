<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;

class HomeController extends Controller
{
    public function __invoke()
    {
        $breakingNews = Post::where('status', 'published')
            ->latest()
            ->first();

        $latestPosts = Post::where('status', 'published')
            ->latest()
            ->limit(6)
            ->get();

        $popularPosts = Post::where('status', 'published')
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        $categories = Category::all();

        return view('frontend.home', compact('breakingNews', 'latestPosts', 'popularPosts', 'categories'));
    }
}
