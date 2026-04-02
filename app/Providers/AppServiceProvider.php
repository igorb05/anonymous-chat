<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        // Broadcast::routes();

        RateLimiter::for('messages', function (Request $request) {
            return Limit::perMinute(30)->by($request->session()->getId());
        });

        RateLimiter::for('typing', function (Request $request) {
            return Limit::perMinute(60)->by($request->session()->getId());
        });

        require base_path('routes/channels.php');
    }
}
