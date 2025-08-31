<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BadgeController as AdminBadgeController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController as PublicArticleController;
use App\Http\Controllers\CategoryController as PublicCategoryController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
 Route::resource('badges', AdminBadgeController::class);
    Route::resource('articles', ArticleController::class);
    Route::resource('categories', CategoryController::class)->except(['show']); // Categories typically don't need a 'show' page
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class)
     ->except(['create', 'show']);
});
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{slug}', [PublicArticleController::class, 'show'])->name('articles.show');
Route::get('/categories/{slug}', [PublicCategoryController::class, 'show'])->name('categories.show');
require __DIR__.'/auth.php';


Route::post('/articles/{article}/comments', [CommentController::class, 'store'])
     ->middleware('auth')
     ->name('comments.store');

Route::resource('users', \App\Http\Controllers\Admin\UserController::class)
     ->except(['create', 'show']);

     Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});

Route::get('/badges', [BadgeController::class, 'index'])->name('badges.index');
Route::post('/badges/{badge}/buy', [BadgeController::class, 'buy'])
     ->middleware('auth')
     ->name('badges.buy');