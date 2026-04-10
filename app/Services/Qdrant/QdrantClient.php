<?php

namespace App\Services\Qdrant;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * QdrantClient : CRUD operation on https://raw.githubusercontent.com/qdrant/qdrant/refs/heads/master/docs/redoc/master/openapi.json
 */
class QdrantClient
{
    private PendingRequest $http;

    public function __construct(private readonly string $baseUrl, private readonly ?string $apiKey = null, private readonly int $timeout = 30)
    {
        $this->http = $this->buildClient();
    }

    private function buildClient(): PendingRequest
    {
        $client = Http::baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            ->acceptJson()
            ->asJson();

        if ($this->apiKey !== null) {
            $client = $client->withHeaders(['api-key' => $this->apiKey]);
        }

        return $client;
    }

    public function get(string $path, array $query = []): array
    {
        $response = $this->http->get($path, $query);

        return $this->unwrap($response);
    }

    public function post(string $path, array $body = [], array $query = []): array
    {
        $response = $this->http->withQueryParameters($query)->post($path, $body);

        return $this->unwrap($response);
    }

    public function put(string $path, array $body = [], array $query = []): array
    {
        $response = $this->http->withQueryParameters($query)->put($path, $body);

        return $this->unwrap($response);
    }

    public function patch(string $path, array $body = [], array $query = []): array
    {
        $response = $this->http->withQueryParameters($query)->patch($path, $body);

        return $this->unwrap($response);
    }

    public function delete(string $path, array $query = []): array
    {
        $response = $this->http->withQueryParameters($query)->delete($path);

        return $this->unwrap($response);
    }

    private function unwrap(Response $response): array
    {
        if ($response->failed()) {
            $error = $response->json('status.error') ?? $response->reason();
            throw new RuntimeException("Qdrant API error: {$error}", $response->status());
        }

        return $response->json() ?? [];
    }
}
