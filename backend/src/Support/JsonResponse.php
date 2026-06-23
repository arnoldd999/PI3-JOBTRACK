<?php

declare(strict_types=1);

namespace JobTrack\Support;

use Psr\Http\Message\ResponseInterface as Response;
use Slim\Psr7\Response as SlimResponse;

final class JsonResponse
{
    public static function ok(mixed $data, int $status = 200): Response
    {
        return self::json($data, $status);
    }

    public static function error(string $message, int $status = 400, ?array $extra = null): Response
    {
        $payload = ['error' => $message];

        if ($extra !== null) {
            $payload = array_merge($payload, $extra);
        }

        return self::json($payload, $status);
    }

    public static function json(mixed $data, int $status = 200): Response
    {
        $response = new SlimResponse($status);
        $response->getBody()->write(json_encode($data, JSON_THROW_ON_ERROR));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
