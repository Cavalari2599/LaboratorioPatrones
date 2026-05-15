<?php

namespace App\Providers;

use App\Contracts\IAnimalRepository;
use App\Repositories\EloquentAnimalRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            IAnimalRepository::class,
            EloquentAnimalRepository::class
        );
    }

    public function boot(): void
    {
        //
    }
}