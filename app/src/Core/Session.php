<?php

declare(strict_types=1);

namespace App\Core;

/** Session start and flash messages (messages shown once, on the next page). */
final class Session
{
    /** Starts the session with a safe cookie (httponly, samesite). */
    public static function start(): void
    {
        session_name('camagru_session');
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => (($_SERVER['HTTPS'] ?? '') !== '' && $_SERVER['HTTPS'] !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    /** Give a new session id. Call it on login and logout. */
    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    /** @param 'success'|'error' $type */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    /** @return array<int, array{type: string, message: string}> */
    public static function takeFlashes(): array
    {
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flashes;
    }

    /** Remember form values to fill the form again after an error. */
    public static function setOld(array $values): void
    {
        $_SESSION['old'] = $values;
    }

    /** Gives the saved form values once, then forgets them. */
    public static function takeOld(): array
    {
        $old = $_SESSION['old'] ?? [];
        unset($_SESSION['old']);
        return $old;
    }
}
