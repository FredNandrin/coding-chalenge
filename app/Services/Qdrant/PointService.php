<?php

namespace App\Services\Qdrant;

class PointService
{
    public function __construct(private readonly QdrantClient $client) {}

    /**
     * Retrieve a single point by ID.
     *
     * @return array{result: array<string, mixed>}
     */
    public function get(string $collectionName, int|string $id): array
    {
        return $this->client->get("/collections/{$collectionName}/points/{$id}");
    }

    /**
     * Retrieve multiple points by their IDs.
     *
     * @param  array<int|string>  $ids
     * @param  array<string, mixed>  $options  Extra options (with_payload, with_vector, shard_key)
     * @return array{result: array<array<string, mixed>>}
     */
    public function getMany(string $collectionName, array $ids, array $options = []): array
    {
        return $this->client->post("/collections/{$collectionName}/points", array_merge(['ids' => $ids], $options));
    }

    /**
     * Upsert (insert or update) points into a collection.
     *
     * @param  array<array<string, mixed>>  $points  Array of PointStruct objects
     * @param  array<string, mixed>  $options  Extra options (shard_key, update_filter)
     * @param  bool  $wait  Wait for changes to be applied
     * @return array{result: array<string, mixed>}
     */
    public function upsert(string $collectionName, array $points, array $options = [], bool $wait = true): array
    {
        $body = array_merge(['points' => $points], $options);

        return $this->client->put("/collections/{$collectionName}/points", $body, ['wait' => $wait ? 'true' : 'false']);
    }

    /**
     * Delete points from a collection by their IDs.
     *
     * @param  array<int|string>  $ids
     * @param  bool  $wait  Wait for changes to be applied
     * @return array{result: array<string, mixed>}
     */
    public function deleteByIds(string $collectionName, array $ids, bool $wait = true): array
    {
        return $this->client->post("/collections/{$collectionName}/points/delete", ['points' => $ids], ['wait' => $wait ? 'true' : 'false']);
    }

    /**
     * Delete points from a collection using a filter.
     *
     * @param  array<string, mixed>  $filter  Qdrant filter object
     * @param  bool  $wait  Wait for changes to be applied
     * @return array{result: array<string, mixed>}
     */
    public function deleteByFilter(string $collectionName, array $filter, bool $wait = true): array
    {
        return $this->client->post("/collections/{$collectionName}/points/delete", ['filter' => $filter], ['wait' => $wait ? 'true' : 'false']);
    }

    /**
     * Scroll through points in a collection with optional filtering.
     *
     * @param  array<string, mixed>  $params  ScrollRequest fields (filter, limit, offset, with_payload, with_vector)
     * @return array{result: array{points: array<array<string, mixed>>, next_page_offset: int|string|null}}
     */
    public function scroll(string $collectionName, array $params = []): array
    {
        return $this->client->post("/collections/{$collectionName}/points/scroll", $params);
    }

    /**
     * Search points by vector with optional filtering and scoring options.
     *
     * @param  array<int, float|int>  $vector
     * @param  array<string, mixed>  $options  Extra options (filter, limit, with_payload, with_vector, score_threshold, params, using, prefetch)
     * @return array{result: array{points: array<array<string, mixed>>}}
     */
    public function search(string $collectionName, array $vector, array $options = []): array
    {
        return $this->client->post(
            "/collections/{$collectionName}/points/query",
            array_merge(['query' => $vector], $options),
        );
    }

    /**
     * Count points matching a filter.
     *
     * @param  array<string, mixed>  $filter  Qdrant filter object
     * @param  bool  $exact  Use exact count (slower but precise)
     * @return array{result: array{count: int}}
     */
    public function count(string $collectionName, array $filter = [], bool $exact = true): array
    {
        $body = ['exact' => $exact];
        if ($filter !== []) {
            $body['filter'] = $filter;
        }

        return $this->client->post("/collections/{$collectionName}/points/count", $body);
    }

    /**
     * Set payload values on specific points.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<int|string>  $pointIds
     * @return array{result: array<string, mixed>}
     */
    public function setPayload(string $collectionName, array $payload, array $pointIds, bool $wait = true): array
    {
        return $this->client->post(
            "/collections/{$collectionName}/points/payload",
            ['payload' => $payload, 'points' => $pointIds],
            ['wait' => $wait ? 'true' : 'false'],
        );
    }

    /**
     * Delete specific payload keys from points.
     *
     * @param  array<string>  $keys
     * @param  array<int|string>  $pointIds
     * @return array{result: array<string, mixed>}
     */
    public function deletePayload(string $collectionName, array $keys, array $pointIds, bool $wait = true): array
    {
        return $this->client->post(
            "/collections/{$collectionName}/points/payload/delete",
            ['keys' => $keys, 'points' => $pointIds],
            ['wait' => $wait ? 'true' : 'false'],
        );
    }

    /**
     * Clear all payload from specific points.
     *
     * @param  array<int|string>  $pointIds
     * @return array{result: array<string, mixed>}
     */
    public function clearPayload(string $collectionName, array $pointIds, bool $wait = true): array
    {
        return $this->client->post(
            "/collections/{$collectionName}/points/payload/clear",
            ['points' => $pointIds],
            ['wait' => $wait ? 'true' : 'false'],
        );
    }
}
