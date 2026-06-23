<?php

declare(strict_types=1);

namespace JobTrack\Clients;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use RuntimeException;

final class ScraperClient
{
    private Client $http;

    public function __construct(
        private readonly string $baseUrl,
        private readonly int $timeoutSeconds = 30,
    ) {
        $this->http = new Client([
            'base_uri' => rtrim($this->baseUrl, '/') . '/',
            'timeout' => $this->timeoutSeconds,
            'http_errors' => false,
        ]);
    }

    public static function fromEnv(): self
    {
        $url = $_ENV['SCRAPER_URL'] ?? getenv('SCRAPER_URL') ?: 'http://localhost:8001';
        $timeout = (int) ($_ENV['SCRAPER_TIMEOUT'] ?? getenv('SCRAPER_TIMEOUT') ?: 30);

        return new self($url, $timeout);
    }

    /**
     * @return array<string, mixed>
     */
    public function import(string $url): array
    {
        try {
            $response = $this->http->post('import', [
                'json' => ['url' => $url],
            ]);
        } catch (GuzzleException $e) {
            throw new RuntimeException('Scraper unreachable: ' . $e->getMessage(), 0, $e);
        }

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        if ($response->getStatusCode() >= 400) {
            $detail = is_array($data) ? ($data['detail'] ?? $body) : $body;
            throw new RuntimeException('Scraper error: ' . (is_string($detail) ? $detail : json_encode($detail)));
        }

        if (!is_array($data)) {
            throw new RuntimeException('Invalid scraper response');
        }

        return $data;
    }
}
