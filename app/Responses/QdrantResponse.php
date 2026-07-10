<?php

namespace App\Responses;

use Illuminate\Http\Client\Response;

class QdrantResponse
{
    public function __construct(
        private readonly Response $response,
    ) {
    }


    /**
     * Get the complete response payload.
     */
    public function toArray(): array
    {
        return $this->response->json() ?? [];
    }


    /**
     * Get Qdrant result data.
     */
    public function result(): mixed
    {
        return $this->response->json('result');
    }


    /**
     * Check if request was successful.
     */
    public function successful(): bool
    {
        return $this->response->successful();
    }


    /**
     * Get HTTP status code.
     */
    public function status(): int
    {
        return $this->response->status();
    }
}