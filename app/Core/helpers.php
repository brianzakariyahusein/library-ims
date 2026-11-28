<?php

declare(strict_types=1);

/**
 * Read a configuration value from the environment.
 */
function env(string $key, ?string $default = null): ?string
{
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

    if ($value === false || $value === null || $value === '') {
        return $default;
    }

    return (string) $value;
}

/**
 * Escape a value for safe HTML output (XSS protection).
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Read a dot-notated application config value.
 */
function config(string $key, mixed $default = null): mixed
{
    static $config = null;
    $config ??= require dirname(__DIR__, 2) . '/config/config.php';

    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

/**
 * Build an application URL, respecting an optional base path.
 */
function url(string $path = ''): string
{
    $base = rtrim((string) config('app.base_path', ''), '/');

    return $base . '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Set or read a one-time flash message.
 */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;

        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return $value;
}

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(?string $token): bool
{
    return is_string($token) && isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function verify_csrf(): void
{
    if (!csrf_verify($_POST['_token'] ?? null)) {
        abort(419, 'Your session expired. Please go back and try again.');
    }
}

/**
 * Render a view from app/views.
 */
function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require dirname(__DIR__) . '/views/' . $view . '.php';
}

function abort(int $code, string $message): never
{
    http_response_code($code);
    render('errors/error', [
        'title' => (string) $code,
        'code' => $code,
        'message' => $message,
    ]);
    exit;
}

/**
 * Format an amount as Indonesian rupiah, for example "Rp 12.000".
 */
function format_rupiah(int|float|string $amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

/**
 * Format a stored date or datetime for display, for example "28 Nov 2026".
 */
function format_date(?string $value): string
{
    if ($value === null || $value === '') {
        return '-';
    }

    return date('d M Y', strtotime($value));
}
