<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'Library IMS',
        'env' => env('APP_ENV', 'local'),
        'base_path' => env('APP_BASE_PATH', ''),
        'per_page' => 10,
        'loan_days' => (int) env('LOAN_DAYS', '14'),
        'max_active_loans' => (int) env('MAX_ACTIVE_LOANS', '3'),
        'fine_per_day' => (int) env('FINE_PER_DAY', '1000'),
    ],
    'db' => [
        'host' => env('DB_HOST', 'db'),
        'port' => (int) env('DB_PORT', '3306'),
        'name' => env('DB_NAME', 'library'),
        'user' => env('DB_USER', 'library'),
        'password' => env('DB_PASSWORD', 'secret'),
    ],
    'upload' => [
        'cover_dir' => dirname(__DIR__) . '/public/assets/images/covers',
        'cover_max_bytes' => 2 * 1024 * 1024,
    ],
];
