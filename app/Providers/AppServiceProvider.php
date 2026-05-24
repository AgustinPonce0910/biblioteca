<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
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
        Paginator::useTailwind();
        
        // Establecer el locale basado en: query param > session > cookie > default
        $locale = request()->query('lang') 
                  ?? session('locale') 
                  ?? request()->cookie('locale', config('app.locale'));
        
        if (in_array($locale, ['es', 'en'], true)) {
            \Illuminate\Support\Facades\App::setLocale($locale);
            session(['locale' => $locale]);
        }
    }
}
