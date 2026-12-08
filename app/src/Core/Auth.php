<?php

declare(strict_types=1);

namespace App\Core;

use App\Models\User;

/** Who is logged in. */
final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    /** The logged-in user, or null. Read fresh from the database on each request. */
    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = $_SESSION['user_id'] ?? null;
            self::$user = is_int($id) ? User::findById($id) : null;
        }
        return self::$user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): int
    {
        return (int) (self::user()['id'] ?? 0);
    }

    public static function login(int $userId): void
    {
        Session::regenerate();
        $_SESSION['user_id'] = $userId;
        unset($_SESSION['csrf_token']);
        self::$loaded = false;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        Session::regenerate();
        self::$user = null;
        self::$loaded = true;
    }

    /** Stop here and go to the login page if nobody is logged in. */
    public static function requireLogin(): array
    {
        $user = self::user();
        if ($user === null) {
            Session::flash('error', 'Please log in to see this page.');
            redirect('/login');
        }
        return $user;
    }
}
