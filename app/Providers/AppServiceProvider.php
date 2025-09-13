<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use App\Models\Ad;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        // 1) popularPosts uchun
        View::composer('section.popularPosts', function ($view) {
            $popularPosts = Post::orderByDesc('views')->take(4)->get();
            $ad = Ad::first();
            $view->with('popularPosts', $popularPosts, 'add');
        });

        // 2) categories ni frontLayout ga uzatish
        View::composer('layouts.frontLayout', function ($view) {
            $categories = Category::all();
            $ad = Ad::first();
            $view->with('categories', $categories, 'ad');
        });


    }
}
