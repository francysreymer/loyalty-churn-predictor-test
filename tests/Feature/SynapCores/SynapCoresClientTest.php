<?php

namespace Tests\Feature\SynapCores;

use App\Exceptions\SynapCores\AuthException;
use App\Services\SynapCores\AuthManager;
use App\Services\SynapCores\SynapCoresClient;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SynapCoresClientTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'synapcores.url' => 'http://synapcores.test',
            'synapcores.api_key' => 'aidb_test_key',
            'synapcores.timeout' => 5,
        ]);

        Cache::flush();
    }

    public function test_it_executes_query_with_cached_api_key(): void
    {
        Http::fake([
            'synapcores.test/v1/query/execute' => Http::response([
                'data' => [
                    'columns' => [['name' => 'ok', 'data_type' => 'INTEGER', 'nullable' => true]],
                    'rows' => [[1]],
                ],
            ]),
        ]);

        $client = app(SynapCoresClient::class);
        $response = $client->postQuery('SELECT 1 AS ok');

        $this->assertSame(1, $response['data']['rows'][0][0]);

        Http::assertSent(function ($request): bool {
            return $request->hasHeader('Authorization', 'Bearer aidb_test_key')
                && $request['sql'] === 'SELECT 1 AS ok';
        });
    }

    public function test_it_retries_once_after_unauthorized_response(): void
    {
        Http::fake([
            'synapcores.test/v1/query/execute' => Http::sequence()
                ->push(['error' => ['message' => 'Unauthorized']], 401)
                ->push([
                    'data' => [
                        'columns' => [['name' => 'ok', 'data_type' => 'INTEGER', 'nullable' => true]],
                        'rows' => [[1]],
                    ],
                ]),
        ]);

        $client = app(SynapCoresClient::class);
        $response = $client->postQuery('SELECT 1 AS ok');

        $this->assertSame(1, $response['data']['rows'][0][0]);
        Http::assertSentCount(2);
    }

    public function test_auth_manager_requires_api_key(): void
    {
        config(['synapcores.api_key' => '']);

        $this->expectException(AuthException::class);

        app(AuthManager::class)->getToken();
    }
}
