<?php

namespace App\Facades;

use App\Services\Qdrant\CollectionService;
use App\Services\Qdrant\PointService;
use App\Services\Qdrant\QdrantManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static CollectionService collections()
 * @method static PointService points()
 * @method static array{result: array{points: array<array<string, mixed>>}} search(string $collectionName, array $vector, array $options = [])
 *
 * @see QdrantManager
 */
class Qdrant extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return QdrantManager::class;
    }
}
