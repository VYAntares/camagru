<?php

declare(strict_types=1);

namespace App\Core;

/** Form checks. Each function returns an error message, or null if OK. */
final class Validator
{
    /** Username: 3 to 20 letters, numbers or _. */
    public static function username(string $username): ?string
    {
        if (!preg_match('/^[A-Za-z0-9_]{3,20}$/', $username)) {
            return 'Username: 3 to 20 characters, only letters, numbers and _.';
        }
        return null;
    }

    /** Email must be a valid address. */
    public static function email(string $email): ?string
    {
        if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Please enter a valid email address.';
        }
        return null;
    }

    /** Password: 8 to 72 characters with a lowercase letter, an uppercase letter and a number. */
    public static function password(string $password): ?string
    {
        if (strlen($password) < 8 || strlen($password) > 72
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[0-9]/', $password)) {
            return 'Password: 8 to 72 characters, with at least one lowercase letter, one uppercase letter and one number.';
        }
        return null;
    }

    /** Comment: 1 to 500 characters. */
    public static function comment(string $body): ?string
    {
        $length = mb_strlen($body);
        if ($length < 1 || $length > 500) {
            return 'A comment must have 1 to 500 characters.';
        }
        return null;
    }
}
