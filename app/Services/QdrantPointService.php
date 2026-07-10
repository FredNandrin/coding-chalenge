<?php

namespace App\Services;

use App\Interfaces\QdrantClientInterface;
use App\Responses\QdrantResponse;
use Illuminate\Http\Client\Response;

class QdrantPointService
{
    public function __construct(
        private readonly QdrantClientInterface $client,
    ) {
    }

    /**
     * Retrieve one or multiple points by IDs.
     */
    public function getPoints(
        string $collection,
        array $ids,
        bool $withPayload = true,
        bool $withVector = false,
    ): array {
        return $this->response(
            $this->client->post(
                "/collections/{$collection}/points",
                [
                    'ids' => $ids,
                    'with_payload' => $withPayload,
                    'with_vector' => $withVector,
                ]
            )
        )->toArray();
    }

    /**
     * Upsert points into a collection.
     */
    public function upsertPoints(
        string $collection,
        array $points,
        bool $wait = true,
    ): array {
        return $this->response(
            $this->client->put(
                "/collections/{$collection}/points",
                [
                    'points' => $points,
                    'wait' => $wait,
                ]
            )
        )->toArray();
    }

    /**
     * Delete points by IDs.
     */
    public function deletePoints(
        string $collection,
        array $ids,
        bool $wait = true,
    ): array {
        return $this->response(
            $this->client->post(
                "/collections/{$collection}/points/delete",
                [
                    'points' => $ids,
                    'wait' => $wait,
                ]
            )
        )->toArray();
    }

    /**
     * Delete points by filter.
     */
    public function deletePointsByFilter(
        string $collection,
        array $filter,
        bool $wait = true,
    ): array {
        if (empty($filter)) {
            throw new \InvalidArgumentException(
                'Filter cannot be empty when deleting points.'
            );
        }
        return $this->response(
            $this->client->post(
                "/collections/{$collection}/points/delete",
                [
                    'filter' => $filter,
                    'wait' => $wait,
                ]
            )
        )->toArray();
    }

    /**
     * Scroll points from a collection.
     */
    public function scrollPoints(
        string $collection,
        ?array $filter = null,
        int $limit = 10,
        ?array $offset = null,
        bool $withPayload = true,
        bool $withVector = false,
    ): array {
        $payload = [
            'limit' => $limit,
            'with_payload' => $withPayload,
            'with_vector' => $withVector,
        ];
        if ($filter !== null) {
            $payload['filter'] = $filter;
        }
        if ($offset !== null) {
            $payload['offset'] = $offset;
        }
        return $this->response(
            $this->client->post(
                "/collections/{$collection}/points/scroll",
                $payload
            )
        )->toArray();
    }

    /**
     * Query points by vector similarity.
     */
    public function queryPoints(
        string $collection,
        array $vector,
        int $limit = 10,
        array $options = [],
    ): array {
        return $this->response(
            $this->client->post(
                "/collections/{$collection}/points/query",
                array_merge(
                    [
                        'query' => $vector,
                        'limit' => $limit,
                    ],
                    $options
                )
            )
        )->toArray();
    }

    /**
     * Count points in a collection.
     */
    public function countPoints(
        string $collection,
        ?array $filter = null,
        bool $exact = true,
    ): array {
        $payload = [
            'exact' => $exact,
        ];
        if ($filter !== null) {
            $payload['filter'] = $filter;
        }
        return $this->response(
            $this->client->post(
                "/collections/{$collection}/points/count",
                $payload
            )
        )->toArray();
    }

    private function response(
        Response $response
    ): QdrantResponse {
        return new QdrantResponse($response);
    }
}