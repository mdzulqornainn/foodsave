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
        if (($conf = config('webpush.openssl_conf')) && is_file($conf)) {
            // Diteruskan juga ke proses turunan (artisan serve, schedule:work)
            putenv("OPENSSL_CONF={$conf}");
            $_SERVER["OPENSSL_CONF"] = $conf;
        }
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
