<?php

namespace App\Providers;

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
        if (app()->environment('local')) {
            $currentHost = request()->getSchemeAndHttpHost();

            // Jika sedang pakai ngrok, pakai URL dinamis dari request
            if (str_contains($currentHost, 'ngrok')) {
                \Illuminate\Support\Facades\URL::forceRootUrl($currentHost);
                \Illuminate\Support\Facades\URL::   forceScheme('https');
            }
        }

        if (app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
