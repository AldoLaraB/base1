<?php

namespace App\Providers;

use App\Models\Post;
use App\Observers\Blog\PostObserver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        $purifierCache = config('purifier.cachePath');

        if (is_string($purifierCache) && $purifierCache !== '') {
            File::ensureDirectoryExists($purifierCache);
        }

        Post::observe(PostObserver::class);
    }
}
