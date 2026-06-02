<?php

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route publik untuk menampilkan detail artikel
Route::get('/berita/{slug}', [App\Http\Controllers\ArticleController::class, 'show'])->name('articles.show');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route Group Middleware Auth untuk bagian backend Admin
Route::middleware(['auth'])->group(function () {
    // Redirect /dashboard to /admin/dashboard
    Route::redirect('/dashboard', '/admin/dashboard');
    
    Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'users' => \App\Models\User::count(),
            'categories' => Category::count(),
            'articles' => Article::count(),
            'recentArticles' => Article::with(['category', 'author'])->orderBy('created_at', 'desc')->limit(5)->get(),
        ]);
    })->name('dashboard');

    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->except(['show']);
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
    Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class)->except(['show']);
    Route::resource('tags', App\Http\Controllers\Admin\TagController::class)->except(['show']);
    });
});
