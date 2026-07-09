<?php

namespace App\Services\Qdrant;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Config;

class QdrantClient
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client([
            'base_uri' => Config::get('qdrant.host'),
            'headers' => array_filter([
                'Content-Type' => 'application/json',
                'api-key' => Config::get('qdrant.api_key'),
            ]),
        ]);
    }

    public function listCollections(): array
    {
        $response = $this->http->get('/collections');

        return json_decode($response->getBody()->getContents(), true)['result']['collections'] ?? [];
    }

    public function createCollectionIfMissing(?string $name = null): void
    {
        $name ??= Config::get('qdrant.collection');

        $exists = $this->http->get("/collections/{$name}")->getStatusCode() === 200;

        if (! $exists) {
            $this->http->put("/collections/{$name}", [
                'json' => [
                    'vectors' => [
                        'size' => Config::get('qdrant.vector_size'),
                        'distance' => Config::get('qdrant.distance'),
                    ],
                ],
            ]);
        }
    }

    public function upsert(array $points, ?string $collection = null): array
    {
        $collection ??= Config::get('qdrant.collection');

        $response = $this->http->put("/collections/{$collection}/points", [
            'json' => ['points' => $points],
            'query' => ['wait' => 'true'],
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    public function search(array $vector, int $limit = 5, array $filter = [], ?string $collection = null): array
    {
        $collection ??= Config::get('qdrant.collection');

        $payload = [
            'vector' => $vector,
            'limit' => $limit,
            'with_payload' => true,
        ];

        if (! empty($filter)) {
            $payload['filter'] = $filter;
        }

        $response = $this->http->post("/collections/{$collection}/points/search", [
            'json' => $payload,
        ]);

        return json_decode($response->getBody()->getContents(), true)['result'] ?? [];
    }

    public function delete(array $ids, ?string $collection = null): void
    {
        $collection ??= Config::get('qdrant.collection');

        $this->http->post("/collections/{$collection}/points/delete", [
            'json' => ['points' => $ids],
        ]);
    }
}