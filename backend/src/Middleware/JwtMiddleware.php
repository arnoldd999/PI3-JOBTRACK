<?php

declare(strict_types=1);

namespace JobTrack\Middleware;

use Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use JobTrack\Support\JsonResponse;
use JobTrack\Support\JwtHelper;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use UnexpectedValueException;

final class JwtMiddleware implements MiddlewareInterface
{
    public function process(Request $request, RequestHandler $handler): Response
    {
        $header = $request->getHeaderLine('Authorization');

        if (!preg_match('/Bearer\s+(\S+)/', $header, $matches)) {
            return JsonResponse::error('Missing or invalid Authorization header', 401);
        }

        try {
            $payload = JwtHelper::decode($matches[1]);
        } catch (ExpiredException) {
            return JsonResponse::error('Token expired', 401);
        } catch (SignatureInvalidException | UnexpectedValueException) {
            return JsonResponse::error('Invalid token', 401);
        }

        return $handler->handle(
            $request
                ->withAttribute('user_id', (int) $payload->sub)
                ->withAttribute('user_email', (string) $payload->email)
        );
    }
}
