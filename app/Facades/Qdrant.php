<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array listCollections()
 * @method static array getCollection(string $name)
 * @method static array createCollection(string $name, int $dimension = 384)
 * @method static array updateCollection(string $name, array $configuration)
 * @method static array deleteCollection(string $name)
 * @method static array upsertPoints(string $collection, array $points)
 * @method static array retrievePoints(string $collection, array $ids)
 * @method static array deletePoints(string $collection, array $ids)
 * @method static array searchPoints(string $collection, array $vector, int $limit = 10)
 * @method static array scrollPoints(string $collection, array $filter = [], int $limit = 10)
 */
class Qdrant extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'qdrant';
    }
}