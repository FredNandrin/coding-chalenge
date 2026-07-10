<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class QdrantException extends Exception
{
    public function __construct(
        string $message = 'Qdrant request failed.',
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct(
            $message,
            $code,
            $previous
        );
    }
}