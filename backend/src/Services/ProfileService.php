<?php

declare(strict_types=1);

namespace JobTrack\Services;

use JobTrack\Repositories\ProfileRepository;
use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

final class ProfileService
{
    public function __construct(
        private readonly ProfileRepository $profiles,
        private readonly CvStorageService $cvStorage,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function get(int $userId): array
    {
        $profile = $this->profiles->findByUserId($userId);

        if ($profile === null) {
            throw new RuntimeException('Perfil no encontrado');
        }

        return $profile;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function update(int $userId, array $data): array
    {
        if (isset($data['remote_preference']) && !in_array($data['remote_preference'], ['onsite', 'remote', 'hybrid', null], true)) {
            throw new RuntimeException('Preferencia remota no válida');
        }

        return $this->profiles->update($userId, $data);
    }

    /**
     * @return array<string, mixed>
     */
    public function uploadCv(int $userId, UploadedFileInterface $file): array
    {
        $stored = $this->cvStorage->save($userId, $file);

        return $this->profiles->updateCvMetadata($userId, $stored['filename'], $stored['mime_type']);
    }

    /**
     * @return array{path: string, filename: string, mime_type: string}
     */
    public function getCvForDownload(int $userId): array
    {
        $meta = $this->profiles->getCvMetadata($userId);

        if ($meta === null) {
            throw new RuntimeException('No hay CV guardado');
        }

        return $this->cvStorage->resolve($userId, $meta['filename'], $meta['mime_type']);
    }

    /**
     * @return array<string, mixed>
     */
    public function deleteCv(int $userId): array
    {
        $this->cvStorage->delete($userId);

        return $this->profiles->clearCvMetadata($userId);
    }
}
