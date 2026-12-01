<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        $host = request()->getHost();
        if (
            request()->header('x-forwarded-proto') === 'https'
            || str_ends_with($host, '.lhr.life')
            || str_ends_with($host, '.ngrok-free.app')
            || str_ends_with($host, '.ngrok.io')
        ) {
            URL::forceScheme('https');
        }
    }
}
