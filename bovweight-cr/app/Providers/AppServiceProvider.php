<?php

namespace App\Providers;

use App\Contracts\IRazaFactory;
use App\Services\Factory\RazaFactory;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Singleton: misma instancia en toda la aplicación
        $this->app->singleton(IRazaFactory::class, RazaFactory::class);
    }

    public function boot(): void
    {
        //
    }
}