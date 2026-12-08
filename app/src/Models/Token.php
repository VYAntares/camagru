<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * One-time tokens for email links (account confirmation, password reset).
 * The user gets the token in the link. The database keeps only its hash.
 */
final class Token
{
    public const VERIFY = 'verify';
    public const RESET = 'reset';

    /** Make a new token. Old tokens of the same type for this user stop working. */
    public static function create(int $userId, string $type, int $lifetimeSeconds): string
    {
        $db = Database::get();
        $db->prepare('DELETE FROM tokens WHERE user_id = ? AND type = ?')->execute([$userId, $type]);

        $token = bin2hex(random_bytes(32));
        $db->prepare(
            'INSERT INTO tokens (user_id, type, token_hash, expires_at)
             VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND))'
        )->execute([$userId, $type, hash('sha256', $token), $lifetimeSeconds]);

        return $token;
    }

    /** The user id of a valid token, or null. Does not use the token. */
    public static function findUserId(string $token, string $type): ?int
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        $stmt = Database::get()->prepare(
            'SELECT user_id FROM tokens WHERE token_hash = ? AND type = ? AND expires_at > NOW()'
        );
        $stmt->execute([hash('sha256', $token), $type]);
        $userId = $stmt->fetchColumn();
        return $userId === false ? null : (int) $userId;
    }

    /** Check the token and delete it, so it works only once. */
    public static function consume(string $token, string $type): ?int
    {
        $userId = self::findUserId($token, $type);
        if ($userId !== null) {
            Database::get()
                ->prepare('DELETE FROM tokens WHERE user_id = ? AND type = ?')
                ->execute([$userId, $type]);
        }
        return $userId;
    }
}
