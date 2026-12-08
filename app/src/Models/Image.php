<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Image
{
    /** Saves a new picture for a user. Returns its id. */
    public static function create(int $userId, string $filename): int
    {
        Database::get()
            ->prepare('INSERT INTO images (user_id, filename) VALUES (?, ?)')
            ->execute([$userId, $filename]);
        return (int) Database::get()->lastInsertId();
    }

    /** One image with its author name, like count and comment count. */
    public static function find(int $id): ?array
    {
        $stmt = Database::get()->prepare(self::selectWithCounts() . ' WHERE i.id = ?');
        $stmt->execute([$id]);
        $image = $stmt->fetch();
        return $image === false ? null : $image;
    }

    /** Number of pictures in the gallery. */
    public static function countAll(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM images')->fetchColumn();
    }

    /** One page of the gallery, newest first. */
    public static function page(int $limit, int $offset): array
    {
        $stmt = Database::get()->prepare(
            self::selectWithCounts() . ' ORDER BY i.created_at DESC, i.id DESC LIMIT ? OFFSET ?'
        );
        $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** All the pictures of one user, newest first. */
    public static function byUser(int $userId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT id, filename, created_at FROM images
             WHERE user_id = ? ORDER BY created_at DESC, id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Deletes a picture from the database. */
    public static function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM images WHERE id = ?')->execute([$id]);
    }

    /** SQL start to read pictures with the author name, like count and comment count. */
    private static function selectWithCounts(): string
    {
        return 'SELECT i.id, i.user_id, i.filename, i.created_at, u.username,
                    (SELECT COUNT(*) FROM likes l WHERE l.image_id = i.id) AS like_count,
                    (SELECT COUNT(*) FROM comments c WHERE c.image_id = i.id) AS comment_count
                FROM images i
                JOIN users u ON u.id = i.user_id';
    }
}
