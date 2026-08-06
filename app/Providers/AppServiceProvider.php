<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * تسجيل أي خدمات للتطبيق.
     */
    public function register(): void
    {
        //
    }

    /**
     * تهيئة أي خدمات للتطبيق.
     */
    public function boot(): void
    {
        if (app()->environment('production')) {
        URL::forceScheme('https');
    }
    
    }
}
