<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\AccountService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;
use Slim\Psr7\Response as SlimResponse;

final class AccountController
{
    public function __construct(private readonly AccountService $account)
    {
    }

    public function export(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        try {
            $data = $this->account->exportAccount($userId);
        } catch (RuntimeException $e) {
            return \JobTrack\Support\JsonResponse::error($e->getMessage(), 404);
        }

        $json = json_encode($data, JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $filename = 'jobtrack-export-' . date('Y-m-d') . '.json';

        $response = new SlimResponse(200);
        $response->getBody()->write($json);

        return $response
            ->withHeader('Content-Type', 'application/json; charset=utf-8')
            ->withHeader('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
