<?php

use App\Http\Controllers\Admin\AdsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\PostsController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;

Route::get('/admin.dashboard', function () {
    return view('admin.dashboard');
})->name('dashboard');

// Front routes
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::get('/categoryPost/{slug}', [FrontController::class, 'categoryPost'])->name('categoryPost');
Route::get('/postDetail/{slug}', [FrontController::class, 'postDetail'])->name('postDetail');
Route::middleware('web')->group(function () {
    Route::get('/lang/{lang}', function ($lang) {
        session(['lang' => $lang]);
        return back();
    });
});

Route::get('/search',[FrontController::class, 'search'])->name('search');  //search

// Admin routes
Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Category CRUD
    Route::resource('categories', CategoriesController::class);

    // Post CRUD
    Route::resource('post', PostsController::class);
    // Tag CRUD

    Route::resource('admin/posts', PostsController::class);

});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('tags', TagController::class);
});

// Profil routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('ads', AdsController::class);
    });

});

require __DIR__.'/auth.php';

