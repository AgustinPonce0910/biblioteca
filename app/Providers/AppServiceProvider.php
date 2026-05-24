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
        
        // Establecer el locale basado en: query param > cookie > session > default
        $locale = request()->query('lang') 
                  ?? request()->cookie('locale')
                  ?? session('locale') 
                  ?? config('app.locale');
        
        if (in_array($locale, ['es', 'en'], true)) {
            App::setLocale($locale);
            session(['locale' => $locale]);
            // Set cookie to persist language across tabs (expires in 1 year)
            cookie()->queue(cookie('locale', $locale, 525600));
        }
    }
}
