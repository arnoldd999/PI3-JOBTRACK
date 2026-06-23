<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\AnalyticsService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class AnalyticsController
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function summary(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        return JsonResponse::ok($this->analytics->summary($userId));
    }
}
