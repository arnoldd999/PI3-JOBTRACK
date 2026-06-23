<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\ProfileService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;
use Slim\Psr7\Stream;

final class ProfileController
{
    public function __construct(private readonly ProfileService $profiles)
    {
    }

    public function show(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        try {
            $profile = $this->profiles->get($userId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok(['profile' => $profile]);
    }

    public function update(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();

        try {
            $profile = $this->profiles->update($userId, $body);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 422);
        }

        return JsonResponse::ok(['profile' => $profile]);
    }

    public function uploadCv(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $files = $request->getUploadedFiles();
        $file = $files['file'] ?? null;

        if ($file === null) {
            return JsonResponse::error('No se recibió ningún archivo', 422);
        }

        try {
            $profile = $this->profiles->uploadCv($userId, $file);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 422);
        }

        return JsonResponse::ok(['profile' => $profile]);
    }

    public function downloadCv(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        try {
            $cv = $this->profiles->getCvForDownload($userId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        $handle = fopen($cv['path'], 'rb');
        if ($handle === false) {
            return JsonResponse::error('No se pudo leer el CV', 500);
        }

        $stream = new Stream($handle);

        return $response
            ->withHeader('Content-Type', $cv['mime_type'])
            ->withHeader('Content-Disposition', 'attachment; filename="' . $cv['filename'] . '"')
            ->withHeader('Content-Length', (string) filesize($cv['path']))
            ->withBody($stream);
    }

    public function deleteCv(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        try {
            $profile = $this->profiles->deleteCv($userId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 422);
        }

        return JsonResponse::ok(['profile' => $profile]);
    }
}
