<?php

declare(strict_types=1);

namespace JobTrack\Support;

use Google\Client as GoogleClient;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

final class GoogleTokenVerifier
{
    public static function fromEnv(): self
    {
        $clientId = $_ENV['GOOGLE_CLIENT_ID'] ?? getenv('GOOGLE_CLIENT_ID') ?: '';

        if ($clientId === '') {
            throw new RuntimeException('GOOGLE_CLIENT_ID is not configured');
        }

        return new self($clientId);
    }

    public function __construct(private readonly string $clientId)
    {
    }

    /**
     * @return array{sub: string, email: string, email_verified: bool, name?: string}
     */
    public function verify(string $idToken): array
    {
        $client = new GoogleClient(['client_id' => $this->clientId]);
        $client->setHttpClient(new GuzzleClient([
            'verify' => SslVerify::forGuzzle([
                'GOOGLE_SSL_VERIFY',
                'DEEPSEEK_SSL_VERIFY',
                'SSL_VERIFY',
            ]),
            'timeout' => 15,
        ]));

        try {
            $payload = $client->verifyIdToken($idToken);
        } catch (GuzzleException $e) {
            $msg = $e->getMessage();
            if (str_contains($msg, 'cURL error 60') || str_contains($msg, 'SSL certificate')) {
                throw new RuntimeException(
                    'SSL error verifying Google token. Set DEEPSEEK_SSL_VERIFY=false or SSL_CA_FILE in backend/.env (Windows dev).'
                );
            }

            throw new RuntimeException('Google verification request failed: ' . $msg);
        }

        if ($payload === false) {
            throw new RuntimeException('Invalid Google token');
        }

        $email = strtolower(trim((string) ($payload['email'] ?? '')));
        $sub = (string) ($payload['sub'] ?? '');
        $verified = filter_var($payload['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($sub === '' || $email === '' || !$verified) {
            throw new RuntimeException('Google account email not verified');
        }

        return [
            'sub' => $sub,
            'email' => $email,
            'email_verified' => $verified,
            'name' => isset($payload['name']) ? (string) $payload['name'] : null,
        ];
    }
}
