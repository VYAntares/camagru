<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User
{
    public static function findById(int $id): ?array
    {
        return self::findBy('id', $id);
    }

    public static function findByUsername(string $username): ?array
    {
        return self::findBy('username', $username);
    }

    public static function findByEmail(string $email): ?array
    {
        return self::findBy('email', $email);
    }

    /** $column is never user input: it is one of the names above. */
    private static function findBy(string $column, int|string $value): ?array
    {
        $stmt = Database::get()->prepare("SELECT * FROM users WHERE $column = ?");
        $stmt->execute([$value]);
        $user = $stmt->fetch();
        return $user === false ? null : $user;
    }

    public static function create(string $username, string $email, string $password): int
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT)]);
        return (int) Database::get()->lastInsertId();
    }

    public static function markVerified(int $id): void
    {
        Database::get()->prepare('UPDATE users SET is_verified = 1 WHERE id = ?')->execute([$id]);
    }

    public static function updateProfile(int $id, string $username, string $email): void
    {
        Database::get()
            ->prepare('UPDATE users SET username = ?, email = ? WHERE id = ?')
            ->execute([$username, $email, $id]);
    }

    public static function updatePassword(int $id, string $password): void
    {
        Database::get()
            ->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function setNotifyComments(int $id, bool $notify): void
    {
        Database::get()
            ->prepare('UPDATE users SET notify_comments = ? WHERE id = ?')
            ->execute([$notify ? 1 : 0, $id]);
    }
}
