<?php

declare(strict_types=1);

namespace JobTrack\Support;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use RuntimeException;
use stdClass;

final class JwtHelper
{
    private const TTL_SECONDS = 604800; // 7 days

    public static function encode(int $userId, string $email): string
    {
        $secret = self::secret();
        $now = time();

        return JWT::encode([
            'sub' => $userId,
            'email' => $email,
            'iat' => $now,
            'exp' => $now + self::TTL_SECONDS,
        ], $secret, 'HS256');
    }

    public static function decode(string $token): stdClass
    {
        return JWT::decode($token, new Key(self::secret(), 'HS256'));
    }

    private static function secret(): string
    {
        $secret = $_ENV['JWT_SECRET'] ?? getenv('JWT_SECRET') ?: '';

        if ($secret === '') {
            throw new RuntimeException('JWT_SECRET is not configured');
        }

        return $secret;
    }
}
