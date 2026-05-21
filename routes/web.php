<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', HomeController::class)->name('home');
Route::get('/berita/{slug}', DetailController::class)->name('detail');
Route::get('/kategori/{slug}', CategoryController::class)->name('category');
Route::get('/search', SearchController::class)->name('search');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [PageController::class, 'contact'])->name('contact');
Route::post('/kontak', [PageController::class, 'sendContact'])->name('contact.send');
Route::post('/komentar', [CommentController::class, 'store'])->name('comment.store');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('posts', PostController::class);
    Route::resource('categories', AdminCategoryController::class);
    Route::resource('users', UserController::class);
    Route::resource('comments', AdminCommentController::class, ['only' => ['index', 'destroy']]);
    
    Route::post('/comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('comments.approve');
    Route::post('/comments/{comment}/reject', [AdminCommentController::class, 'reject'])->name('comments.reject');
});

// Auth Routes
require __DIR__.'/auth.php';
