<?php

namespace App\Services;

class QdrantService
{
    public function __construct(
        private readonly QdrantCollectionService $collections,
        private readonly QdrantPointService $points,
    ) {
    }


    public function collections(): QdrantCollectionService
    {
        return $this->collections;
    }


    public function points(): QdrantPointService
    {
        return $this->points;
    }
}