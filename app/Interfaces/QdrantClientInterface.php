<?php

namespace App\Interfaces;

use Illuminate\Http\Client\Response;

interface QdrantClientInterface
{
    /**
     * Send a GET request.
     */
    public function get(
        string $endpoint,
        array $query = []
    ): Response;

    /**
     * Send a POST request.
     */
    public function post(
        string $endpoint,
        array $payload = []
    ): Response;

    /**
     * Send a PUT request.
     */
    public function put(
        string $endpoint,
        array $payload = []
    ): Response;

    /**
     * Send a PATCH request.
     */
    public function patch(
        string $endpoint,
        array $payload = []
    ): Response;

    /**
     * Send a DELETE request.
     */
    public function delete(
        string $endpoint,
        array $payload = []
    ): Response;
}