<?php

namespace App\Providers;

use App\Services\SynapCores\AuthManager;
use App\Services\SynapCores\QueryService;
use App\Services\SynapCores\SynapCoresClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AuthManager::class, function (): AuthManager {
            return new AuthManager((string) config('synapcores.api_key'));
        });

        $this->app->singleton(SynapCoresClient::class, function ($app): SynapCoresClient {
            return new SynapCoresClient(
                $app->make(AuthManager::class),
                (string) config('synapcores.url'),
                (int) config('synapcores.timeout'),
            );
        });

        $this->app->singleton(QueryService::class);
    }

    public function boot(): void
    {
        //
    }
}
