<?php

namespace App\Providers;

use App\Clients\QdrantClient;
use App\Interfaces\QdrantClientInterface;
use App\Services\QdrantService;
use Illuminate\Support\ServiceProvider;

class QdrantServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(
            QdrantClientInterface::class,
            QdrantClient::class
        );

        $this->app->singleton(
            QdrantService::class
        );

        $this->app->alias(
            QdrantService::class,
            'qdrant'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
