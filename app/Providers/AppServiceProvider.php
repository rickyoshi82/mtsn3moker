<?php

namespace App\Providers;

use App\Routing\SessionTokenUrlGenerator;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        config(['session-token.base_cookie' => config('session.cookie')]);

        $this->app->extend('url', function (UrlGenerator $url): SessionTokenUrlGenerator {
            return SessionTokenUrlGenerator::fromUrlGenerator($url);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
