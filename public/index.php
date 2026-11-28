<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\BookController;
use App\Controllers\CategoryController;
use App\Controllers\DashboardController;
use App\Controllers\FineController;
use App\Controllers\LoanController;
use App\Controllers\MemberController;
use App\Controllers\ReturnController;
use App\Controllers\ShelfController;
use App\Controllers\StaffController;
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

    $auth = new AuthController();
    $dashboard = new DashboardController($db);
    $books = new BookController($db);
    $categories = new CategoryController($db);
    $shelves = new ShelfController($db);
    $members = new MemberController($db);
    $loans = new LoanController($db);
    $returns = new ReturnController($db);
    $fines = new FineController($db);
    $staff = new StaffController($db);

    $router = new Router();

    $router->get('/login', [$auth, 'showLogin'], 'guest');
    $router->post('/login', [$auth, 'login'], 'guest');
    $router->post('/logout', [$auth, 'logout']);

    $router->get('/', [$dashboard, 'index']);

    $router->get('/books', [$books, 'index']);
    $router->get('/books/export', [$books, 'export']);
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

    $router->get('/shelves', [$shelves, 'index']);
    $router->post('/shelves', [$shelves, 'store']);
    $router->post('/shelves/{id}', [$shelves, 'update']);
    $router->post('/shelves/{id}/delete', [$shelves, 'destroy']);

    $router->get('/members', [$members, 'index']);
    $router->get('/members/create', [$members, 'create']);
    $router->post('/members', [$members, 'store']);
    $router->get('/members/{id}', [$members, 'show']);
    $router->get('/members/{id}/edit', [$members, 'edit']);
    $router->post('/members/{id}', [$members, 'update']);

    $router->get('/borrow', [$loans, 'create']);
    $router->post('/borrow', [$loans, 'store']);

    $router->get('/returns', [$returns, 'index']);
    $router->post('/returns/{id}', [$returns, 'store']);

    $router->get('/fines', [$fines, 'index']);
    $router->post('/fines/{id}/pay', [$fines, 'pay']);
    $router->post('/fines/{id}/waive', [$fines, 'waive'], 'admin');

    $router->get('/staff', [$staff, 'index'], 'admin');
    $router->get('/staff/create', [$staff, 'create'], 'admin');
    $router->post('/staff', [$staff, 'store'], 'admin');
    $router->get('/staff/{id}/edit', [$staff, 'edit'], 'admin');
    $router->post('/staff/{id}', [$staff, 'update'], 'admin');
    $router->post('/staff/{id}/status', [$staff, 'toggleStatus'], 'admin');
    $router->post('/staff/{id}/password', [$staff, 'resetPassword'], 'admin');

    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (Throwable $exception) {
    error_log((string) $exception);

    if ($debug) {
        throw $exception;
    }

    abort(500, 'An unexpected server error occurred.');
}
