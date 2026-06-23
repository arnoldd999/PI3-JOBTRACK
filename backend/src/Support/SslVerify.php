<?php

declare(strict_types=1);

namespace JobTrack\Support;

/**
 * Resolves Guzzle `verify` option for HTTPS on Windows/dev (cURL error 60).
 *
 * Checks env keys in order, then SSL_CA_FILE, then defaults to true.
 *
 * @return bool|string false = skip verify (dev only), string = path to cacert.pem
 */
final class SslVerify
{
    /**
     * @param list<string> $envKeys e.g. ['GOOGLE_SSL_VERIFY', 'DEEPSEEK_SSL_VERIFY']
     */
    public static function forGuzzle(array $envKeys = ['SSL_VERIFY']): bool|string
    {
        foreach ($envKeys as $key) {
            $resolved = self::readEnvKey($key);
            if ($resolved !== null) {
                return $resolved;
            }
        }

        $caFile = $_ENV['SSL_CA_FILE'] ?? getenv('SSL_CA_FILE') ?: '';
        if ($caFile !== '' && is_readable($caFile)) {
            return $caFile;
        }

        $bundled = dirname(__DIR__, 2) . '/certs/cacert.pem';
        if (is_readable($bundled)) {
            return $bundled;
        }

        return true;
    }

    /**
     * @return bool|string|null
     */
    private static function readEnvKey(string $key): bool|string|null
    {
        $raw = $_ENV[$key] ?? getenv($key);
        if ($raw === false || $raw === null || $raw === '') {
            return null;
        }

        $value = trim((string) $raw);
        $normalized = strtolower($value);

        if (in_array($normalized, ['0', 'false', 'off', 'no'], true)) {
            return false;
        }

        if (in_array($normalized, ['1', 'true', 'on', 'yes'], true)) {
            return true;
        }

        if (is_readable($value)) {
            return $value;
        }

        return null;
    }
}
