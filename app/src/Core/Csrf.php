<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Protection against Cross Site Request Forgery.
 * Each session has a secret token. Every POST form sends it back.
 * A form on another website cannot know it.
 */
final class Csrf
{
    /** The secret token of this session. Made on first use. */
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /** True if the token sent by the form is the token of this session. */
    public static function check(string $token): bool
    {
        return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
