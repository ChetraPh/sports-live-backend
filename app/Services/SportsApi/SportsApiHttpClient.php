<?php

namespace App\Services\SportsApi;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use Illuminate\Http\Client\ConnectionException;

class SportsApiHttpClient
{
    private string $baseUrl;

    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim(
            config('services.sports_api.base_url'),
            '/'
        );

        $this->apiKey = config('services.sports_api.key') ?? '';

        if ($this->apiKey === '') {
            throw new RuntimeException(
                'Sports API key is not configured.'
            );
        }

        if ($this->baseUrl === '') {
            throw new RuntimeException(
                'Sports API base URL is not configured.'
            );
        }
    }

    /**
     * Send a GET request to API-SPORTS.
     *
     * @throws ConnectionException
     * @throws RuntimeException
     */
    public function get(
        string $endpoint,
        array $parameters = []
    ): array {
        $endpoint = ltrim($endpoint, '/');

        try {
            $response = Http::withHeaders([
                'x-apisports-key' => $this->apiKey,
            ])
                ->timeout(20)
                ->get(
                    "{$this->baseUrl}/{$endpoint}",
                    $parameters
                );

            if ($response->failed()) {
                throw new RuntimeException(
                    "Sports API HTTP error: {$response->status()}"
                );
            }

            $data = $response->json();

            if (! is_array($data)) {
                throw new RuntimeException(
                    'Invalid JSON response from Sports API.'
                );
            }

            return $data;

        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Could not connect to Sports API.',
                previous: $exception
            );
        }
    }

    /**
     * Check API connection and account status.
     */
    public function getStatus(): array
    {
        return $this->get('status');
    }
}
