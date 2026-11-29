<?php

namespace App\Services\SportsApi;

use App\Models\ApiProvider;
use App\Services\SportsApi\Contracts\SportsApiProviderInterface;
use InvalidArgumentException;

class SportsApiManager
{
    protected array $providers = [];

    public function register(
        string $name,
        SportsApiProviderInterface $provider
    ): void {
        $this->providers[$name] = $provider;
    }

    public function driver(string $name): SportsApiProviderInterface
    {
        if (! isset($this->providers[$name])) {
            throw new InvalidArgumentException(
                "Sports API provider [{$name}] is not registered."
            );
        }

        return $this->providers[$name];
    }

    public function getAvailableProviders()
    {
        return ApiProvider::query()
            ->where('status', 'active')
            ->get();
    }
}
