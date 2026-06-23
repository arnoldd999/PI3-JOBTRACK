<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\ApplicationService;
use JobTrack\Services\MatchScoreService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;

final class ApplicationController
{
    public function __construct(
        private readonly ApplicationService $applications,
        private readonly MatchScoreService $matchScore,
    ) {
    }

    public function index(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        return JsonResponse::ok([
            'applications' => $this->applications->list($userId),
        ]);
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $id = (int) ($args['id'] ?? 0);

        try {
            $application = $this->applications->get($userId, $id);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok(['application' => $application]);
    }

    public function create(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();

        try {
            $application = $this->applications->create($userId, $body);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 422);
        }

        return JsonResponse::ok(['application' => $application], 201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $id = (int) ($args['id'] ?? 0);
        $body = (array) $request->getParsedBody();

        try {
            $application = $this->applications->update($userId, $id, $body);
        } catch (RuntimeException $e) {
            $status = str_contains($e->getMessage(), 'not found') ? 404 : 422;

            return JsonResponse::error($e->getMessage(), $status);
        }

        return JsonResponse::ok(['application' => $application]);
    }

    public function delete(Request $request, Response $response, array $args): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $id = (int) ($args['id'] ?? 0);

        try {
            $this->applications->delete($userId, $id);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok(['deleted' => true]);
    }

    public function history(Request $request, Response $response, array $args): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $id = (int) ($args['id'] ?? 0);

        try {
            $timeline = $this->applications->history($userId, $id);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok(['timeline' => $timeline]);
    }

    public function matchScore(Request $request, Response $response, array $args): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $id = (int) ($args['id'] ?? 0);
        $query = $request->getQueryParams();
        $forceRefresh = filter_var($query['refresh'] ?? false, FILTER_VALIDATE_BOOLEAN);

        try {
            $result = $this->matchScore->getScore($userId, $id, $forceRefresh);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok([
            'application_id' => $id,
            'match_score' => $result['score'],
            'match_details' => $result['details'],
            'cached' => $result['cached'],
        ]);
    }
}
