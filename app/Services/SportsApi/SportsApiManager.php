<?php

namespace App\Services\SportsApi;

use App\Models\ApiProvider;
use App\Services\SportsApi\Contracts\SportsApiProviderInterface;
use App\Services\SportsApi\Providers\ApiSportsFootballProvider;
use App\Services\SportsApi\Providers\MockSportsApiProvider;
use InvalidArgumentException;

class SportsApiManager
{
    /**
     * Registered Sports API providers.
     */
    protected array $providers = [];

    /**
     * Register a sports API provider.
     */
    public function register(
        string $name,
        SportsApiProviderInterface $provider
    ): void {
        $this->providers[$name] = $provider;
    }

    /**
     * Get a registered provider by name.
     */
    public function driver(string $name): SportsApiProviderInterface
    {
        if (! isset($this->providers[$name])) {
            throw new InvalidArgumentException(
                "Sports API provider [{$name}] is not registered."
            );
        }

        return $this->providers[$name];
    }

    /**
     * Get all active providers from database.
     */
    public function getAvailableProviders()
    {
        return ApiProvider::query()
            ->where('status', 'active')
            ->get();
    }

    /**
     * Register default API providers.
     */
    public function registerDefaults(): void
    {
        // Primary Provider: API-SPORTS
        $this->register(
            'api_sports',
            app(ApiSportsFootballProvider::class)
        );

        // Testing Provider: Mock API
        $this->register(
            'mock',
            app(MockSportsApiProvider::class)
        );
    }
}
