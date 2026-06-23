<?php

declare(strict_types=1);

namespace JobTrack\Repositories;

use PDO;

final class UserRepository
{
    public function __construct(private readonly PDO $db)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, email, password_hash, google_id, auth_provider, created_at, updated_at
             FROM users WHERE email = :email'
        );
        $stmt->execute(['email' => strtolower(trim($email))]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByGoogleId(string $googleId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, email, password_hash, google_id, auth_provider, created_at, updated_at
             FROM users WHERE google_id = :google_id'
        );
        $stmt->execute(['google_id' => $googleId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, email, auth_provider, created_at, updated_at FROM users WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function findByIdWithCredentials(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, email, password_hash, auth_provider, created_at, updated_at FROM users WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'password_hash' => $passwordHash,
        ]);
    }

    public function deleteById(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function create(string $email, string $passwordHash): array
    {
        $email = strtolower(trim($email));

        $stmt = $this->db->prepare(
            'INSERT INTO users (email, password_hash, auth_provider)
             VALUES (:email, :password_hash, \'local\')
             RETURNING id, email, auth_provider, created_at, updated_at'
        );
        $stmt->execute([
            'email' => $email,
            'password_hash' => $passwordHash,
        ]);

        $user = $stmt->fetch();
        $this->createEmptyProfile((int) $user['id']);

        return $user;
    }

    public function createFromGoogle(string $email, string $googleId): array
    {
        $email = strtolower(trim($email));

        $stmt = $this->db->prepare(
            'INSERT INTO users (email, password_hash, google_id, auth_provider)
             VALUES (:email, NULL, :google_id, \'google\')
             RETURNING id, email, auth_provider, created_at, updated_at'
        );
        $stmt->execute([
            'email' => $email,
            'google_id' => $googleId,
        ]);

        $user = $stmt->fetch();
        $this->createEmptyProfile((int) $user['id']);

        return $user;
    }

    public function linkGoogle(int $userId, string $googleId): array
    {
        $stmt = $this->db->prepare(
            'UPDATE users SET google_id = :google_id, updated_at = NOW()
             WHERE id = :id
             RETURNING id, email, auth_provider, created_at, updated_at'
        );
        $stmt->execute([
            'id' => $userId,
            'google_id' => $googleId,
        ]);

        $user = $stmt->fetch();
        if ($user === false) {
            throw new \RuntimeException('User not found');
        }

        return $user;
    }

    private function createEmptyProfile(int $userId): void
    {
        $profile = $this->db->prepare(
            'INSERT INTO user_profiles (user_id) VALUES (:user_id) RETURNING id'
        );
        $profile->execute(['user_id' => $userId]);
    }
}
