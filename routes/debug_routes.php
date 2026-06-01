<?php

use Illuminate\Support\Facades\Route;
use App\Models\Article;

// Debug route
Route::get('/debug-articles', function () {
    try {
        $articles = Article::with(['author', 'category', 'tags'])->get();
        
        return view('debug.articles', ['articles' => $articles]);
    } catch (Exception $e) {
        return '<h1>Error</h1><pre>' . $e->getMessage() . '</pre>';
    }
})->name('debug.articles');
