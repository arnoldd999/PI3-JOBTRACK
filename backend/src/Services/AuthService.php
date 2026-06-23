<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\UserRepository;
use JobTrack\Support\GoogleTokenVerifier;
use JobTrack\Support\JwtHelper;
use RuntimeException;

final class AuthService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    /**
     * @return array{user: array<string, mixed>, token: string}
     */
    public function register(string $email, string $password): array
    {
        $email = strtolower(trim($email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Invalid email address');
        }

        if (strlen($password) < 8) {
            throw new RuntimeException('Password must be at least 8 characters');
        }

        $existing = $this->users->findByEmail($email);
        if ($existing !== null) {
            if (($existing['auth_provider'] ?? 'local') === 'google' && empty($existing['password_hash'])) {
                throw new RuntimeException('This account uses Google sign-in');
            }
            throw new RuntimeException('Email already registered');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $user = $this->users->create($email, $hash);

        return $this->sessionResponse($user);
    }

    /**
     * @return array{user: array<string, mixed>, token: string}
     */
    public function login(string $email, string $password): array
    {
        $user = $this->users->findByEmail($email);

        if ($user === null) {
            throw new RuntimeException('Invalid credentials');
        }

        if (empty($user['password_hash'])) {
            throw new RuntimeException('This account uses Google sign-in');
        }

        if (!password_verify($password, $user['password_hash'])) {
            throw new RuntimeException('Invalid credentials');
        }

        return $this->sessionResponse($user);
    }

    /**
     * @return array{user: array<string, mixed>, token: string}
     */
    public function loginWithGoogle(string $credential): array
    {
        $verifier = GoogleTokenVerifier::fromEnv();
        $googleUser = $verifier->verify($credential);

        $googleId = $googleUser['sub'];
        $email = $googleUser['email'];

        $byGoogle = $this->users->findByGoogleId($googleId);
        if ($byGoogle !== null) {
            return $this->sessionResponse($byGoogle);
        }

        $byEmail = $this->users->findByEmail($email);
        if ($byEmail !== null) {
            if (!empty($byEmail['google_id']) && $byEmail['google_id'] !== $googleId) {
                throw new RuntimeException('Google account conflict for this email');
            }

            $user = empty($byEmail['google_id'])
                ? $this->users->linkGoogle((int) $byEmail['id'], $googleId)
                : $byEmail;

            return $this->sessionResponse($user);
        }

        $user = $this->users->createFromGoogle($email, $googleId);

        return $this->sessionResponse($user);
    }

    /**
     * @return array<string, mixed>
     */
    public function me(int $userId): array
    {
        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new RuntimeException('User not found');
        }

        return $user;
    }

    /**
     * @param array<string, mixed> $user
     * @return array{user: array<string, mixed>, token: string}
     */
    private function sessionResponse(array $user): array
    {
        unset($user['password_hash']);

        return [
            'user' => $user,
            'token' => JwtHelper::encode((int) $user['id'], $user['email']),
        ];
    }
}
