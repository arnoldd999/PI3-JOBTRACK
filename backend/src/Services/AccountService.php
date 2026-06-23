<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ApplicationRepository;
use JobTrack\Repositories\ProfileRepository;
use JobTrack\Repositories\UserRepository;
use RuntimeException;

final class AccountService
{
    public function __construct(
        private readonly UserRepository $users,
        private readonly ProfileRepository $profiles,
        private readonly ApplicationRepository $applications,
        private readonly CvStorageService $cvStorage,
    ) {
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): void
    {
        $user = $this->users->findByIdWithCredentials($userId);

        if ($user === null) {
            throw new RuntimeException('Usuario no encontrado');
        }

        if (($user['auth_provider'] ?? 'local') !== 'local' || empty($user['password_hash'])) {
            throw new RuntimeException('Esta cuenta usa Google. La contraseña se gestiona en Google.');
        }

        if (!password_verify($currentPassword, $user['password_hash'])) {
            throw new RuntimeException('La contraseña actual no es correcta');
        }

        if (strlen($newPassword) < 8) {
            throw new RuntimeException('La nueva contraseña debe tener al menos 8 caracteres');
        }

        if ($currentPassword === $newPassword) {
            throw new RuntimeException('La nueva contraseña debe ser distinta a la actual');
        }

        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $this->users->updatePassword($userId, $hash);
    }

    /**
     * @return array<string, mixed>
     */
    public function exportAccount(int $userId): array
    {
        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new RuntimeException('Usuario no encontrado');
        }

        $profile = $this->profiles->findByUserId($userId);
        $apps = $this->applications->findAllByUserId($userId);

        $cvMeta = $this->profiles->getCvMetadata($userId);
        if ($cvMeta !== null && $profile !== null) {
            $cvMeta['uploaded_at'] = $profile['cv_uploaded_at'] ?? null;
        }

        return [
            'exported_at' => gmdate('c'),
            'user' => $user,
            'profile' => $profile,
            'cv' => $cvMeta,
            'applications' => $apps,
        ];
    }

    public function deleteAccount(int $userId): void
    {
        $user = $this->users->findById($userId);

        if ($user === null) {
            throw new RuntimeException('Usuario no encontrado');
        }

        $this->cvStorage->delete($userId);
        $this->users->deleteById($userId);
    }
}
