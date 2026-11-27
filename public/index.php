<?php

declare(strict_types=1);

use App\Controllers\BookController;
use App\Controllers\CategoryController;
use App\Controllers\DashboardController;
use App\Core\Database;
use App\Core\Router;

require dirname(__DIR__) . '/vendor/autoload.php';

$debug = config('app.env') !== 'production';
ini_set('display_errors', $debug ? '1' : '0');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
    ]);
    session_start();
}

try {
    $db = Database::connection();

    $dashboard = new DashboardController($db);
    $books = new BookController($db);
    $categories = new CategoryController($db);

    $router = new Router();
    $router->get('/', [$dashboard, 'index']);

    $router->get('/books', [$books, 'index']);
    $router->get('/books/create', [$books, 'create']);
    $router->post('/books', [$books, 'store']);
    $router->get('/books/{id}', [$books, 'show']);
    $router->get('/books/{id}/edit', [$books, 'edit']);
    $router->post('/books/{id}', [$books, 'update']);
    $router->post('/books/{id}/delete', [$books, 'destroy']);

    $router->get('/categories', [$categories, 'index']);
    $router->post('/categories', [$categories, 'store']);
    $router->post('/categories/{id}', [$categories, 'update']);
    $router->post('/categories/{id}/delete', [$categories, 'destroy']);

    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $exception) {
    error_log((string) $exception);

    if ($debug) {
        throw $exception;
    }

    abort(500, 'An unexpected server error occurred.');
}
