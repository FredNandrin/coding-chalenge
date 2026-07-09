<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Qdrant Host
    |--------------------------------------------------------------------------
    |
    | The base URL for the Qdrant vector database instance.
    |
    */
    'host' => env('QDRANT_HOST', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Qdrant Port
    |--------------------------------------------------------------------------
    |
    | The port Qdrant is running on.
    |
    */
    'port' => env('QDRANT_PORT', 6333),

    /*
    |--------------------------------------------------------------------------
    | Qdrant API Key
    |--------------------------------------------------------------------------
    |
    | Optional API key for authentication. Leave null for unauthenticated access.
    |
    */
    'api_key' => env('QDRANT_API_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Qdrant Timeout
    |--------------------------------------------------------------------------
    |
    | Request timeout in seconds.
    |
    */
    'timeout' => env('QDRANT_TIMEOUT', 30),
];
