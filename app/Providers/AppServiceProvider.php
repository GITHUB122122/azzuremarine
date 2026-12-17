<?php

namespace App\Providers;

use App\Support\ImageUrl;
use Illuminate\Foundation\AliasLoader;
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
        // Img::to('images/...') in Blade: versioned image URLs.
        AliasLoader::getInstance()->alias('Img', ImageUrl::class);
    }
}
