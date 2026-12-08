<?php

declare(strict_types=1);

namespace App\Core;

use PDO;

/** One shared connection to the database. */
final class Database
{
    private static ?PDO $pdo = null;

    /** Opens the connection to MySQL the first time, then gives the same one. */
    public static function get(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                env('DB_HOST', 'db'),
                env('DB_PORT', '3306'),
                env('DB_NAME', 'camagru')
            );
            self::$pdo = new PDO($dsn, env('DB_USER'), env('DB_PASSWORD'), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                // Real prepared statements: the SQL and the data are sent apart.
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        }
        return self::$pdo;
    }
}
