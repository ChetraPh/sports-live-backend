<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SportsApi\SportsApiManager;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(
            SportsApiManager::class,
            function ($app) {
                $manager = new SportsApiManager();

                $manager->registerDefaults();

                return $manager;
            }
        );
    }

    public function boot(): void
    {
        //
    }
}
