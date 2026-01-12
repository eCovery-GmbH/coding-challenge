<?php

namespace App\Providers;

use App\Services\Training\TrainingGenerator;
use App\Services\Training\TrainingGeneratorInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        $this->app->bind(
            TrainingGeneratorInterface::class,
            TrainingGenerator::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
