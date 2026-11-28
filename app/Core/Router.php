<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    /** @var array<string, list<array{pattern: string, handler: callable, access: string}>> */
    private array $routes = [];

    /**
     * @param 'guest'|'auth'|'admin' $access
     */
    public function get(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->add('GET', $path, $handler, $access);
    }

    /**
     * @param 'guest'|'auth'|'admin' $access
     */
    public function post(string $path, callable $handler, string $access = 'auth'): void
    {
        $this->add('POST', $path, $handler, $access);
    }

    /**
     * @param 'guest'|'auth'|'admin' $access
     */
    public function add(string $method, string $path, callable $handler, string $access = 'auth'): void
    {
        $normalized = rtrim($path, '/') ?: '/';
        $pattern = '#^' . preg_replace('#\{[a-zA-Z_]+\}#', '([^/]+)', $normalized) . '$#';

        $this->routes[$method][] = ['pattern' => $pattern, 'handler' => $handler, 'access' => $access];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        $base = rtrim((string) config('app.base_path', ''), '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base)) ?: '/';
        }

        $path = rtrim($path, '/') ?: '/';

        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $path, $matches) === 1) {
                Middleware::handle($route['access']);
                ($route['handler'])(...array_slice($matches, 1));

                return;
            }
        }

        abort(404, 'The page you are looking for does not exist.');
    }
}
