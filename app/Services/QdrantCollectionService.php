<?php

namespace App\Services;

use App\Interfaces\QdrantClientInterface;
use App\Responses\QdrantResponse;
use App\Exceptions\QdrantException;
use Illuminate\Http\Client\Response;

class QdrantCollectionService
{
    public function __construct(
        private readonly QdrantClientInterface $client,
    ) {
    }

    /**
     * List all collections.
     */
    public function listCollections(): array
    {
        return $this->response(
            $this->client->get('/collections')
        )->toArray();
    }

    /**
     * Get a collection.
     */
    public function getCollection(
        string $name
    ): array {
        return $this->response(
            $this->client->get("/collections/{$name}")
        )->toArray();
    }

   /**
     * Check if collection exists.
     */
    public function exists(
        string $name
    ): bool {
        try {
            $this->client->get(
                "/collections/{$name}"
            );
            return true;
        } catch (QdrantException) {
            return false;
        }
    }

    /**
     * Create a collection.
     */
    public function createCollection(
        string $name,
        int $dimension = 384,
        string $distance = 'Cosine',
    ): array {
        return $this->response(
            $this->client->put(
                "/collections/{$name}",
                [
                    'vectors' => [
                        'size' => $dimension,
                        'distance' => $distance,
                    ],
                ]
            )
        )->toArray();
    }

    /**
     * Update a collection.
     */
    public function updateCollection(
        string $name,
        array $configuration,
    ): array {
        return $this->response(
            $this->client->patch(
                "/collections/{$name}",
                $configuration
            )
        )->toArray();
    }

    /**
     * Delete a collection.
     */
    public function deleteCollection(
        string $name,
    ): array {
        return $this->response(
            $this->client->delete(
                "/collections/{$name}"
            )
        )->toArray();
    }

    private function response(
        Response $response
    ): QdrantResponse {
        return new QdrantResponse($response);
    }
}