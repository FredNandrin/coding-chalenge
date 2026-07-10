<?php

namespace App\Clients;

use App\Interfaces\QdrantClientInterface;
use App\Exceptions\QdrantException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\Client\PendingRequest;

class QdrantClient implements QdrantClientInterface
{
    private string $baseUrl;

    public function __construct(
        private readonly HttpFactory $http,
    ) {
        $this->baseUrl = sprintf(
            '%s://%s:%d',
            config('qdrant.scheme'),
            config('qdrant.host'),
            config('qdrant.port')
        );
    }

    /**
     * Send a GET request.
     */
    public function get(
        string $endpoint,
        array $query = []
    ): Response {
        return $this->send(
            'GET',
            $endpoint,
            $query
        );
    }

    /**
     * Send a POST request.
     */
    public function post(
        string $endpoint,
        array $payload = []
    ): Response {
        return $this->send(
            'POST',
            $endpoint,
            $payload
        );
    }

    /**
     * Send a PUT request.
     */
    public function put(
        string $endpoint,
        array $payload = []
    ): Response {
        return $this->send(
            'PUT',
            $endpoint,
            $payload
        );
    }

    /**
     * Send a PATCH request.
     */
    public function patch(
        string $endpoint,
        array $payload = []
    ): Response {
        return $this->send(
            'PATCH',
            $endpoint,
            $payload
        );
    }

    /**
     * Send a DELETE request.
     */
    public function delete(
        string $endpoint,
        array $payload = []
    ): Response {
        return $this->send(
            'DELETE',
            $endpoint,
            $payload
        );
    }

    /**
     * Send an HTTP request.
     *
     * @throws QdrantException
     */
    private function send(
        string $method,
        string $endpoint,
        array $payload = []
    ): Response {

        try {

            return $this->request()
                ->send(
                    $method,
                    $this->url($endpoint),
                    [
                        'json' => $payload,
                    ]
                )
                ->throw();

        } catch (RequestException $exception) {

            throw new QdrantException(
                $exception->response?->json('status.error')
                    ?? $exception->getMessage(),
                previous: $exception,
            );

        }
    }

    /**
     * Create the pending HTTP request.
     */
    private function request(): PendingRequest
    {
        $request = $this->http
            ->acceptJson()
            ->contentType('application/json')
            ->timeout(config('qdrant.timeout'));

        if ($apiKey = config('qdrant.api_key')) {
            $request->withHeader(
                'api-key',
                $apiKey
            );
        }

        return $request;
    }

    /**
     * Build the request URL.
     */
    private function url(
        string $endpoint
    ): string {
        return $this->baseUrl . $endpoint;
    }
}