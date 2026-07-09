<?php

namespace App\Services\Qdrant;

class QdrantManager
{
    public function __construct(
        private readonly CollectionService $collections,
        private readonly PointService $points,
    ) {}

    public function collections(): CollectionService
    {
        return $this->collections;
    }

    public function points(): PointService
    {
        return $this->points;
    }

    /**
     * Search points in a collection by vector similarity.
     *
     * @param  array<int, float|int>  $vector
     * @param  array<string, mixed>  $options
     * @return array{result: array{points: array<array<string, mixed>>}}
     */
    public function search(string $collectionName, array $vector, array $options = []): array
    {
        return $this->points->search($collectionName, $vector, $options);
    }
}
