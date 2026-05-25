<?php

namespace App\Services\SynapCores;

use App\Exceptions\SynapCores\AuthException;
use Illuminate\Support\Facades\Cache;

class AuthManager
{
    private const CACHE_KEY = 'synapcores.auth.token';

    public function __construct(
        private readonly string $apiKey,
    ) {
    }

    public function getToken(): string
    {
        if ($this->apiKey === '') {
            throw new AuthException('SYNAPCORES_API_KEY is not configured.');
        }

        return Cache::remember(self::CACHE_KEY, now()->addHours(12), fn (): string => $this->apiKey);
    }

    public function invalidate(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
