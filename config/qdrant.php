<?php

return [
    'host' => env('QDRANT_HOST', 'http://192.168.178.82:6333'),
    'api_key' => env('QDRANT_API_KEY'),
    'collection' => env('QDRANT_COLLECTION', 'documents'),
    'vector_size' => (int) env('QDRANT_VECTOR_SIZE', 1536),
    'distance' => 'Cosine',
];