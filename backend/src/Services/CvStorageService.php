<?php

declare(strict_types=1);

namespace JobTrack\Services;

use Psr\Http\Message\UploadedFileInterface;
use RuntimeException;

final class CvStorageService
{
    private const MAX_BYTES = 2_097_152; // 2 MB

  /** @var array<string, string> */
    private const ALLOWED_MIMES = [
        'application/pdf' => 'pdf',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    ];

    public function __construct(private readonly string $storageRoot)
    {
    }

    public static function fromEnv(): self
    {
        $relative = $_ENV['CV_STORAGE_PATH'] ?? 'storage/cvs';
        $backendRoot = dirname(__DIR__, 2);
        $root = $backendRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relative);

        return new self($root);
    }

    /**
     * @return array{filename: string, mime_type: string}
     */
    public function save(int $userId, UploadedFileInterface $file): array
    {
        if ($file->getError() !== UPLOAD_ERR_OK) {
            throw new RuntimeException('Error al subir el archivo');
        }

        $size = $file->getSize();
        if ($size === null || $size > self::MAX_BYTES) {
            throw new RuntimeException('El archivo no puede superar 2 MB');
        }

        $mime = strtolower((string) $file->getClientMediaType());
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            throw new RuntimeException('Solo se permiten archivos PDF o DOCX');
        }

        $originalName = $file->getClientFilename() ?? 'cv';
        $filename = $this->sanitizeFilename($originalName, self::ALLOWED_MIMES[$mime]);

        $userDir = $this->userDir($userId);
        if (!is_dir($userDir) && !mkdir($userDir, 0755, true) && !is_dir($userDir)) {
            throw new RuntimeException('No se pudo crear el directorio de almacenamiento');
        }

        $this->clearUserFiles($userDir);

        $targetPath = $userDir . DIRECTORY_SEPARATOR . $filename;
        $file->moveTo($targetPath);

        return [
            'filename' => $filename,
            'mime_type' => $mime,
        ];
    }

    /**
     * @return array{path: string, filename: string, mime_type: string}
     */
    public function resolve(int $userId, string $filename, string $mimeType): array
    {
        $path = $this->userDir($userId) . DIRECTORY_SEPARATOR . $filename;

        if (!is_file($path)) {
            throw new RuntimeException('No hay CV guardado');
        }

        return [
            'path' => $path,
            'filename' => $filename,
            'mime_type' => $mimeType,
        ];
    }

    public function delete(int $userId): void
    {
        $userDir = $this->userDir($userId);
        if (!is_dir($userDir)) {
            return;
        }

        $this->clearUserFiles($userDir);
        @rmdir($userDir);
    }

    private function userDir(int $userId): string
    {
        return $this->storageRoot . DIRECTORY_SEPARATOR . (string) $userId;
    }

    private function sanitizeFilename(string $name, string $expectedExt): string
    {
        $base = basename($name);
        $base = preg_replace('/[^\w.\- ]+/u', '_', $base) ?? 'cv';
        $base = trim($base, "._ \t\n\r\0\x0B");

        if ($base === '') {
            $base = 'cv';
        }

        $ext = strtolower(pathinfo($base, PATHINFO_EXTENSION));
        if ($ext !== $expectedExt) {
            $stem = pathinfo($base, PATHINFO_FILENAME) ?: 'cv';
            $base = $stem . '.' . $expectedExt;
        }

        if (strlen($base) > 255) {
            $base = substr(pathinfo($base, PATHINFO_FILENAME), 0, 250) . '.' . $expectedExt;
        }

        return $base;
    }

    private function clearUserFiles(string $userDir): void
    {
        if (!is_dir($userDir)) {
            return;
        }

        $entries = scandir($userDir);
        if ($entries === false) {
            return;
        }

        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $userDir . DIRECTORY_SEPARATOR . $entry;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
}
