<?php

namespace App\Providers;

use App\Services\Qdrant\CollectionService;
use App\Services\Qdrant\PointService;
use App\Services\Qdrant\QdrantClient;
use App\Services\Qdrant\QdrantManager;
use Illuminate\Support\ServiceProvider;

class QdrantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../../config/qdrant.php', 'qdrant');

        $this->app->singleton(QdrantClient::class, function (): QdrantClient {
            $host = config('qdrant.host');
            $port = config('qdrant.port');
            $apiKey = config('qdrant.api_key');
            $timeout = config('qdrant.timeout');

            return new QdrantClient(
                baseUrl: "{$host}:{$port}",
                apiKey: $apiKey,
                timeout: (int) $timeout,
            );
        });

        $this->app->singleton(CollectionService::class, function (): CollectionService {
            return new CollectionService($this->app->make(QdrantClient::class));
        });

        $this->app->singleton(PointService::class, function (): PointService {
            return new PointService($this->app->make(QdrantClient::class));
        });

        $this->app->singleton(QdrantManager::class, function (): QdrantManager {
            return new QdrantManager(
                collections: $this->app->make(CollectionService::class),
                points: $this->app->make(PointService::class),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes(
            [__DIR__.'/../../config/qdrant.php' => config_path('qdrant.php')],
            'qdrant-config',
        );
    }
}
