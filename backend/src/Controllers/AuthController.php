<?php

declare(strict_types=1);

namespace JobTrack\Controllers;

use JobTrack\Services\AccountService;
use JobTrack\Services\AuthService;
use JobTrack\Support\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use RuntimeException;

final class AuthController
{
    public function __construct(
        private readonly AuthService $auth,
        private readonly AccountService $account,
    ) {
    }

    public function register(Request $request, Response $response): Response
    {
        $body = (array) $request->getParsedBody();
        $email = (string) ($body['email'] ?? '');
        $password = (string) ($body['password'] ?? '');

        try {
            $result = $this->auth->register($email, $password);
        } catch (RuntimeException $e) {
            $status = str_contains($e->getMessage(), 'already registered') ? 409 : 422;

            return JsonResponse::error($e->getMessage(), $status);
        }

        return JsonResponse::ok($result, 201);
    }

    public function login(Request $request, Response $response): Response
    {
        $body = (array) $request->getParsedBody();
        $email = (string) ($body['email'] ?? '');
        $password = (string) ($body['password'] ?? '');

        try {
            $result = $this->auth->login($email, $password);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 401);
        }

        return JsonResponse::ok($result);
    }

    public function google(Request $request, Response $response): Response
    {
        $body = (array) $request->getParsedBody();
        $credential = (string) ($body['credential'] ?? '');

        if ($credential === '') {
            return JsonResponse::error('Missing Google credential', 422);
        }

        try {
            $result = $this->auth->loginWithGoogle($credential);
        } catch (RuntimeException $e) {
            $message = $e->getMessage();
            $status = match (true) {
                str_contains($message, 'not configured') => 503,
                str_contains($message, 'Invalid Google') => 401,
                default => 422,
            };

            return JsonResponse::error($message, $status);
        }

        return JsonResponse::ok($result);
    }

    public function me(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        try {
            $user = $this->auth->me($userId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok(['user' => $user]);
    }

    public function changePassword(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');
        $body = (array) $request->getParsedBody();
        $currentPassword = (string) ($body['current_password'] ?? '');
        $newPassword = (string) ($body['new_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '') {
            return JsonResponse::error('Indica la contraseña actual y la nueva', 422);
        }

        try {
            $this->account->changePassword($userId, $currentPassword, $newPassword);
        } catch (RuntimeException $e) {
            $status = match (true) {
                str_contains($e->getMessage(), 'Google') => 403,
                str_contains($e->getMessage(), 'actual') => 401,
                default => 422,
            };

            return JsonResponse::error($e->getMessage(), $status);
        }

        return JsonResponse::ok(['message' => 'Contraseña actualizada']);
    }

    public function deleteAccount(Request $request, Response $response): Response
    {
        $userId = (int) $request->getAttribute('user_id');

        try {
            $this->account->deleteAccount($userId);
        } catch (RuntimeException $e) {
            return JsonResponse::error($e->getMessage(), 404);
        }

        return JsonResponse::ok(['message' => 'Cuenta eliminada']);
    }
}
