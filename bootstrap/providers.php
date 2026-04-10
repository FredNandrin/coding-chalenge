<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use App\Providers\QdrantServiceProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    QdrantServiceProvider::class,
];
