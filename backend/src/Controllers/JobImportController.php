<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\JobImportService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;

final class JobImportController
{
    public function __construct(private readonly JobImportService $imports)
    {
    }

    public function import(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();
        $url = (string) ($body['url'] ?? '');

        try {
            $result = $this->imports->import($userId, $url);
        } catch (RuntimeException $e) {
            $status = str_contains($e->getMessage(), 'Scraper') ? 502 : 422;

            return JsonResponse::error($e->getMessage(), $status);
        }

        return JsonResponse::ok($result, 201);
    }
}
