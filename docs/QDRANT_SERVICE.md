# Qdrant Service

This application wraps the Qdrant HTTP API behind Laravel services and a facade.

## Configuration

The service reads its connection settings from [config/qdrant.php](config/qdrant.php).

Supported environment variables:

- `QDRANT_HOST` default `http://localhost`
- `QDRANT_PORT` default `6333`
- `QDRANT_API_KEY` optional
- `QDRANT_TIMEOUT` default `30`

Example:

```env
QDRANT_HOST=http://localhost
QDRANT_PORT=6333
QDRANT_API_KEY=
QDRANT_TIMEOUT=30
```

## Access Patterns

You can access the service in three ways.

### Facade

```php
use App\Facades\Qdrant;

$results = Qdrant::search('documents', [0.12, 0.34, 0.56], [
    'limit' => 5,
    'with_payload' => true,
]);
```

### Manager

```php
use App\Services\Qdrant\QdrantManager;

class SearchController
{
    public function __construct(private readonly QdrantManager $qdrant) {}

    public function __invoke(): array
    {
        return $this->qdrant->search('documents', [0.12, 0.34, 0.56], [
            'limit' => 5,
        ]);
    }
}
```

### Dedicated Services

```php
use App\Services\Qdrant\CollectionService;
use App\Services\Qdrant\PointService;

class QdrantExample
{
    public function __construct(
        private readonly CollectionService $collections,
        private readonly PointService $points,
    ) {}
}
```

## Collection Operations

Available through `Qdrant::collections()` or injected `CollectionService`.

### List collections

```php
$response = Qdrant::collections()->list();

$collections = $response['result']['collections'];
```

### Get collection details

```php
$response = Qdrant::collections()->get('documents');
```

### Check whether a collection exists

```php
$exists = Qdrant::collections()->exists('documents')['result']['exists'];
```

### Create a collection

```php
Qdrant::collections()->create('documents', [
    'vectors' => [
        'size' => 768,
        'distance' => 'Cosine',
    ],
]);
```

### Update a collection

```php
Qdrant::collections()->update('documents', [
    'optimizers_config' => [
        'indexing_threshold' => 10000,
    ],
]);
```

### Delete a collection

```php
Qdrant::collections()->delete('documents');
```

## Point Operations

Available through `Qdrant::points()` or injected `PointService`.

### Get one point

```php
$response = Qdrant::points()->get('documents', 42);
```

### Get multiple points

```php
$response = Qdrant::points()->getMany('documents', [1, 2, 3], [
    'with_payload' => true,
]);
```

### Upsert points

```php
Qdrant::points()->upsert('documents', [
    [
        'id' => 1,
        'vector' => [0.12, 0.34, 0.56],
        'payload' => ['title' => 'First document'],
    ],
    [
        'id' => 2,
        'vector' => [0.91, 0.17, 0.08],
        'payload' => ['title' => 'Second document'],
    ],
]);
```

### Search by vector

Use `Qdrant::search(...)` for the common case, or `Qdrant::points()->search(...)` if you want the point service explicitly.

```php
$response = Qdrant::search('documents', [0.12, 0.34, 0.56], [
    'limit' => 10,
    'filter' => [
        'must' => [
            [
                'key' => 'status',
                'match' => ['value' => 'published'],
            ],
        ],
    ],
    'with_payload' => true,
]);

$points = $response['result']['points'];
```

Important:

- The service method is still named `search()` for convenience.
- Internally it uses Qdrant's `POST /collections/{collection}/points/query` endpoint.
- Qdrant deprecated `POST /collections/{collection}/points/search`.
- Search results are returned in `$response['result']['points']`.

### Scroll points

```php
$response = Qdrant::points()->scroll('documents', [
    'limit' => 20,
    'with_payload' => true,
]);

$points = $response['result']['points'];
$nextOffset = $response['result']['next_page_offset'];
```

### Count points

```php
$response = Qdrant::points()->count('documents', [
    'must' => [
        [
            'key' => 'status',
            'match' => ['value' => 'published'],
        ],
    ],
]);

$count = $response['result']['count'];
```

### Delete points by ID

```php
Qdrant::points()->deleteByIds('documents', [1, 2, 3]);
```

### Delete points by filter

```php
Qdrant::points()->deleteByFilter('documents', [
    'must' => [
        [
            'key' => 'status',
            'match' => ['value' => 'archived'],
        ],
    ],
]);
```

### Set payload

```php
Qdrant::points()->setPayload('documents', ['category' => 'news'], [1, 2, 3]);
```

### Delete payload keys

```php
Qdrant::points()->deletePayload('documents', ['category', 'draft'], [1, 2, 3]);
```

### Clear payload

```php
Qdrant::points()->clearPayload('documents', [1, 2, 3]);
```

## Error Handling

`QdrantClient` throws `RuntimeException` when Qdrant responds with a failed HTTP status.

```php
use RuntimeException;

try {
    $response = Qdrant::search('documents', [0.12, 0.34, 0.56]);
} catch (RuntimeException $exception) {
    report($exception);
}
```
