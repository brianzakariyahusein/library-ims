<?php

declare(strict_types=1);

namespace App\Core;

final class Middleware
{
    /**
     * Enforce the access level declared for a route.
     *
     * guest: only for visitors who are not logged in (login page)
     * auth:  any active logged-in user (Admin or Staff)
     * admin: only active users with the admin role
     */
    public static function handle(string $access): void
    {
        match ($access) {
            'guest' => self::guest(),
            'auth' => self::authenticated(),
            'admin' => self::admin(),
            default => abort(500, 'Unknown access level: ' . $access),
        };
    }

    private static function guest(): void
    {
        if (Auth::check()) {
            redirect('/');
        }
    }

    private static function authenticated(): void
    {
        if (!Auth::check()) {
            redirect('login');
        }
    }

    private static function admin(): void
    {
        self::authenticated();

        if (!Auth::isAdmin()) {
            abort(403, 'Only administrators can access this page.');
        }
    }
}
