<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Like
{
    /** True if this user already likes this picture. */
    public static function exists(int $userId, int $imageId): bool
    {
        $stmt = Database::get()->prepare('SELECT 1 FROM likes WHERE user_id = ? AND image_id = ?');
        $stmt->execute([$userId, $imageId]);
        return $stmt->fetchColumn() !== false;
    }

    /** Like if not liked yet, else remove the like. */
    public static function toggle(int $userId, int $imageId): void
    {
        $db = Database::get();
        if (self::exists($userId, $imageId)) {
            $db->prepare('DELETE FROM likes WHERE user_id = ? AND image_id = ?')->execute([$userId, $imageId]);
        } else {
            $db->prepare('INSERT IGNORE INTO likes (user_id, image_id) VALUES (?, ?)')->execute([$userId, $imageId]);
        }
    }
}
