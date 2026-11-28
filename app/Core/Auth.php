<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;
    private static ?string $dummyHash = null;

    /**
     * Verify credentials and start an authenticated session.
     */
    public static function attempt(string $username, string $password): bool
    {
        $users = new User(Database::connection());
        $user = $users->findByUsername($username);

        if ($user === null) {
            // Spend the same time as a real check so usernames cannot be probed by timing.
            password_verify($password, self::dummyHash());

            return false;
        }

        if ((int) $user['is_active'] !== 1 || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        self::regenerateSession();
        unset($_SESSION['csrf']);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role'] = $user['role'];

        self::forget();

        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['role'], $_SESSION['csrf']);
        self::regenerateSession();

        self::forget();
    }

    /**
     * The currently logged-in active user, or null. Inactive users are logged out.
     *
     * @return array<string, mixed>|null
     */
    public static function user(): ?array
    {
        if (self::$loaded) {
            return self::$user;
        }

        self::$loaded = true;
        $id = $_SESSION['user_id'] ?? null;

        if ($id === null) {
            return self::$user = null;
        }

        $user = (new User(Database::connection()))->find((int) $id);

        if ($user === null || (int) $user['is_active'] !== 1) {
            self::logout();

            return self::$user = null;
        }

        return self::$user = $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? null) === 'admin';
    }

    public static function id(): ?int
    {
        $user = self::user();

        return $user === null ? null : (int) $user['id'];
    }

    private static function regenerateSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    private static function forget(): void
    {
        self::$user = null;
        self::$loaded = false;
    }

    private static function dummyHash(): string
    {
        return self::$dummyHash ??= password_hash('dummy-password-for-timing', PASSWORD_DEFAULT);
    }
}
