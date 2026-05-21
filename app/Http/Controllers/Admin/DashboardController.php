<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPosts = Post::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $totalComments = Comment::count();
        $popularPosts = Post::orderBy('views', 'desc')->limit(5)->get();
        $recentPosts = Post::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalPosts',
            'totalCategories',
            'totalUsers',
            'totalComments',
            'popularPosts',
            'recentPosts'
        ));
    }
}
