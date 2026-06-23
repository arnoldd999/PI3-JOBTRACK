<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\AiCompareService;
use JobTrack\Services\AiCoverLetterService;
use JobTrack\Services\AiFollowUpService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;

final class AiController
{
    public function __construct(
        private readonly AiCompareService $compareService,
        private readonly AiFollowUpService $followUpService,
        private readonly AiCoverLetterService $coverLetterService,
    ) {
    }

    public function compareOffers(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();
        $ids = $body['application_ids'] ?? [];

        if (!is_array($ids)) {
            return JsonResponse::error('application_ids must be an array', 422);
        }

        try {
            $result = $this->compareService->compare($userId, $ids);
        } catch (RuntimeException $e) {
            if ($e->getMessage() === 'Profile incomplete for AI compare') {
                return JsonResponse::error(
                    'Completa tu perfil (skills, años de experiencia y preferencia remota) antes de comparar.',
                    422,
                    ['code' => 'profile_incomplete']
                );
            }

            $status = str_contains($e->getMessage(), 'not found') ? 404 : 422;

            return JsonResponse::error($e->getMessage(), $status);
        } catch (\Throwable $e) {
            return JsonResponse::error('AI service unavailable: ' . $e->getMessage(), 503);
        }

        return JsonResponse::ok($result);
    }

    public function followUpMessage(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();
        $applicationId = (int) ($body['application_id'] ?? 0);

        if ($applicationId <= 0) {
            return JsonResponse::error('application_id is required', 422);
        }

        try {
            $result = $this->followUpService->generate($userId, $applicationId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        } catch (\Throwable $e) {
            return JsonResponse::error('AI service unavailable: ' . $e->getMessage(), 503);
        }

        return JsonResponse::ok($result);
    }

    public function coverLetter(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();
        $applicationId = (int) ($body['application_id'] ?? 0);

        if ($applicationId <= 0) {
            return JsonResponse::error('application_id is required', 422);
        }

        try {
            $result = $this->coverLetterService->generate($userId, $applicationId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        } catch (\Throwable $e) {
            return JsonResponse::error('AI service unavailable: ' . $e->getMessage(), 503);
        }

        return JsonResponse::ok($result);
    }
}
