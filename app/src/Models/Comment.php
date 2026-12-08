<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Comment
{
    public static function create(int $imageId, int $userId, string $body): void
    {
        Database::get()
            ->prepare('INSERT INTO comments (image_id, user_id, body) VALUES (?, ?, ?)')
            ->execute([$imageId, $userId, $body]);
    }

    public static function forImage(int $imageId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT c.body, c.created_at, u.username
             FROM comments c JOIN users u ON u.id = c.user_id
             WHERE c.image_id = ? ORDER BY c.created_at ASC, c.id ASC'
        );
        $stmt->execute([$imageId]);
        return $stmt->fetchAll();
    }
}
