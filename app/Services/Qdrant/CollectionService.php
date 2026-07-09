<?php

namespace App\Services\Qdrant;

class CollectionService
{
    public function __construct(private readonly QdrantClient $client) {}

    /**
     * List all collections.
     *
     * @return array{result: array{collections: array<array{name: string}>}}
     */
    public function list(): array
    {
        return $this->client->get('/collections');
    }

    /**
     * Get detailed information about a collection.
     *
     * @return array{result: array<string, mixed>}
     */
    public function get(string $collectionName): array
    {
        return $this->client->get("/collections/{$collectionName}");
    }

    /**
     * Check whether a collection exists.
     *
     * @return array{result: array{exists: bool}}
     */
    public function exists(string $collectionName): array
    {
        return $this->client->get("/collections/{$collectionName}/exists");
    }

    /**
     * Create a new collection.
     *
     * @param  array<string, mixed>  $params  CreateCollection schema fields
     * @return array{result: bool}
     */
    public function create(string $collectionName, array $params = []): array
    {
        return $this->client->put("/collections/{$collectionName}", $params);
    }

    /**
     * Update parameters of an existing collection.
     *
     * @param  array<string, mixed>  $params  UpdateCollection schema fields
     * @return array{result: bool}
     */
    public function update(string $collectionName, array $params = []): array
    {
        return $this->client->patch("/collections/{$collectionName}", $params);
    }

    /**
     * Delete a collection and all its associated data.
     *
     * @return array{result: bool}
     */
    public function delete(string $collectionName): array
    {
        return $this->client->delete("/collections/{$collectionName}");
    }
}
