<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Mengatasi Error "Form Not Secure" pada Cloudflare Tunnel / Ngrok
        // Memaksa seluruh form, link, dan aset menggunakan protokol HTTPS
        if (request()->header('x-forwarded-proto') === 'https' || env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }
    }
}