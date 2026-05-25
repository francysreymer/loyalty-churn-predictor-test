<?php

namespace App\Services\SynapCores;

class QueryService
{
    public function __construct(
        private readonly SynapCoresClient $client,
    ) {
    }

    /**
     * @param  array<int, mixed>  $parameters
     * @return array<int, array<string, mixed>>
     */
    public function execute(string $sql, array $parameters = []): array
    {
        $response = $this->client->postQuery($sql, $parameters);

        return $this->mapRows($response['data'] ?? []);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<int, array<string, mixed>>
     */
    private function mapRows(array $data): array
    {
        $columns = collect($data['columns'] ?? [])->pluck('name')->all();
        $rows = $data['rows'] ?? [];

        if ($columns === []) {
            return [];
        }

        return collect($rows)
            ->map(function (array $row) use ($columns): array {
                $mapped = [];

                foreach ($columns as $index => $column) {
                    $mapped[$column] = $row[$index] ?? null;
                }

                return $mapped;
            })
            ->all();
    }
}
