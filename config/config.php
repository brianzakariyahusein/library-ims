<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'Library IMS',
        'env' => env('APP_ENV', 'local'),
        'base_path' => env('APP_BASE_PATH', ''),
        'per_page' => 10,
    ],
    'db' => [
        'host' => env('DB_HOST', 'db'),
        'port' => (int) env('DB_PORT', '3306'),
        'name' => env('DB_NAME', 'library'),
        'user' => env('DB_USER', 'library'),
        'password' => env('DB_PASSWORD', 'secret'),
    ],
];
