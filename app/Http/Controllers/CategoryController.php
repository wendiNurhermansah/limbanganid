<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;

class CategoryController extends Controller
{
    public function __invoke($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = $category->posts()
            ->where('status', 'published')
            ->latest()
            ->paginate(10);

        $categories = Category::all();

        return view('frontend.category', compact('category', 'posts', 'categories'));
    }
}
