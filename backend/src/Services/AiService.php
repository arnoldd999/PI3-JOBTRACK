<?php

declare(strict_types=1);

namespace JobTrack\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use JobTrack\Support\SslVerify;
use RuntimeException;

final class AiService
{
    private Client $http;

    /**
     * @param bool|string $sslVerify Guzzle `verify`: true, false, or path to CA bundle (cacert.pem)
     */
    public function __construct(
        private readonly string $apiKey,
        private readonly string $model,
        private readonly string $baseUrl,
        bool|string $sslVerify = true,
    ) {
        $this->http = new Client([
            'base_uri' => rtrim($baseUrl, '/') . '/',
            'timeout' => 90,
            'verify' => $sslVerify,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public static function fromEnv(): self
    {
        $key = $_ENV['DEEPSEEK_API_KEY'] ?? getenv('DEEPSEEK_API_KEY') ?: '';

        if ($key === '') {
            throw new RuntimeException('DEEPSEEK_API_KEY is not configured');
        }

        $model = $_ENV['DEEPSEEK_MODEL'] ?? getenv('DEEPSEEK_MODEL') ?: 'deepseek-chat';
        $baseUrl = $_ENV['DEEPSEEK_API_URL'] ?? getenv('DEEPSEEK_API_URL')
            ?: 'https://api.deepseek.com/v1';

        return new self($key, $model, $baseUrl, SslVerify::forGuzzle(['DEEPSEEK_SSL_VERIFY', 'SSL_VERIFY']));
    }

    public function chat(string $systemPrompt, string $userPrompt): string
    {
        try {
            $response = $this->http->post('chat/completions', [
                'json' => [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $userPrompt],
                    ],
                    'temperature' => 0.4,
                ],
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('LLM request failed: ' . $e->getMessage(), 0, $e);
        }

        $body = json_decode((string) $response->getBody(), true);

        if ($response->getStatusCode() >= 400) {
            $msg = $body['error']['message'] ?? 'LLM API error';
            throw new RuntimeException($msg);
        }

        $content = $body['choices'][0]['message']['content'] ?? null;

        if (!is_string($content) || trim($content) === '') {
            throw new RuntimeException('Empty LLM response');
        }

        return trim($content);
    }
}
