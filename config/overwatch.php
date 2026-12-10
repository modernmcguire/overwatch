<?php

use ModernMcGuire\Overwatch\Metrics\LaravelVersion;
use ModernMcGuire\Overwatch\Metrics\PhpVersion;

return [

    'secret' => env('OVERWATCH_SECRET'),

    'metrics' => [
        PhpVersion::class,
        LaravelVersion::class,
    ],
];
