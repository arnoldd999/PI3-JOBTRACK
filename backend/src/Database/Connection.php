<?php

declare(strict_types=1);

namespace JobTrack\Database;

use PDO;
use RuntimeException;

final class Connection
{
    public static function fromEnv(): PDO
    {
        $url = $_ENV['DATABASE_URL'] ?? getenv('DATABASE_URL') ?: '';

        if ($url === '') {
            throw new RuntimeException('DATABASE_URL is not configured');
        }

        $parts = parse_url($url);

        if ($parts === false || ($parts['scheme'] ?? '') !== 'postgresql') {
            throw new RuntimeException('DATABASE_URL must be a postgresql:// URL');
        }

        $host = $parts['host'] ?? 'localhost';
        $port = $parts['port'] ?? 5432;
        $dbname = ltrim($parts['path'] ?? '', '/');
        $user = $parts['user'] ?? '';
        $pass = $parts['pass'] ?? '';

        $pdo = new PDO(
            "pgsql:host={$host};port={$port};dbname={$dbname}",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );

        return $pdo;
    }
}
