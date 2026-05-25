<?php

namespace App\Services\SynapCores;

use App\Exceptions\SynapCores\AuthException;
use App\Exceptions\SynapCores\QueryException;
use App\Exceptions\SynapCores\TimeoutException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SynapCoresClient
{
    public function __construct(
        private readonly AuthManager $authManager,
        private readonly string $baseUrl,
        private readonly int $timeout,
    ) {
    }

    /**
     * @param  array<int, mixed>  $parameters
     * @return array<string, mixed>
     */
    public function postQuery(string $sql, array $parameters = [], bool $retryOnAuth = true): array
    {
        try {
            $response = $this->sendQueryRequest($sql, $parameters);
        } catch (ConnectionException $exception) {
            Log::error('SynapCores connection failed', ['message' => $exception->getMessage()]);
            throw new TimeoutException('SynapCores request timed out or is unreachable.', 0, $exception);
        }

        if ($response->status() === 401 && $retryOnAuth) {
            $this->authManager->invalidate();
            return $this->postQuery($sql, $parameters, false);
        }

        return $this->parseResponse($response);
    }

    /**
     * @param  array<int, mixed>  $parameters
     */
    private function sendQueryRequest(string $sql, array $parameters): Response
    {
        $payload = ['sql' => $sql];

        if ($parameters !== []) {
            $payload['parameters'] = $parameters;
        }

        return Http::baseUrl(rtrim($this->baseUrl, '/'))
            ->timeout($this->timeout)
            ->acceptJson()
            ->withToken($this->authManager->getToken())
            ->post('/v1/query/execute', $payload);
    }

    /**
     * @return array<string, mixed>
     */
    private function parseResponse(Response $response): array
    {
        $body = $response->json();

        if (! is_array($body)) {
            throw new QueryException('SynapCores returned an invalid response.');
        }

        if ($response->status() === 401) {
            throw new AuthException($body['error']['message'] ?? 'SynapCores authentication failed.');
        }

        if ($response->failed()) {
            $message = $body['error']['message'] ?? $body['error'] ?? 'SynapCores query failed.';
            Log::error('SynapCores query error', ['status' => $response->status(), 'body' => $body]);
            throw new QueryException(is_string($message) ? $message : json_encode($message));
        }

        return $body;
    }
}
