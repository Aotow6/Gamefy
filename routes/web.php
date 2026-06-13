<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

// Public
Route::get('/', [ArticleController::class, 'index'])->name('home');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Auth users
Route::middleware('auth')->group(function () {
    Route::post('/artikel/{article}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/artikel/{article}/like', [LikeController::class, 'toggle'])->name('likes.toggle');
});

// Admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/upload-image', [Admin\ArticleController::class, 'uploadImage'])->name('upload-image');
    Route::post('/discard-uploads', [Admin\ArticleController::class, 'discardUploads'])->name('discard-uploads');
    Route::resource('articles', Admin\ArticleController::class);
    Route::resource('categories', Admin\CategoryController::class)->except(['create', 'edit', 'show']);
    Route::resource('games', Admin\GameController::class)->except(['create', 'edit', 'show']);
});

require __DIR__.'/auth.php';