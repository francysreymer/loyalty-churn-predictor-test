<?php

namespace App\Actions;

use App\Models\ChurnPrediction;
use App\Services\SynapCores\QueryService;
use Illuminate\Support\Collection;

class PredictChurnAction
{
    public function __construct(
        private readonly QueryService $queryService,
    ) {
    }

    /**
     * @return array{count: int, preview: Collection<int, array<string, mixed>>}
     */
    public function execute(): array
    {
        $experimentName = (string) config('synapcores.experiment_name');

        $sql = sprintf(
            "SELECT id, tier, tenure_months, visits_30d, spend_30d,
                    AUTOML.PREDICT('%s', tier, tenure_months, visits_30d, spend_30d) AS churn_prob
             FROM loyalty_members
             WHERE churned = 0",
            $experimentName,
        );

        $rows = $this->queryService->execute($sql);
        $predictedAt = now();

        foreach ($rows as $row) {
            ChurnPrediction::query()->updateOrCreate(
                ['loyalty_member_id' => (int) $row['id']],
                [
                    'churn_probability' => (float) $row['churn_prob'],
                    'predicted_at' => $predictedAt,
                ],
            );
        }

        $preview = collect($rows)
            ->sortByDesc(fn (array $row): float => (float) $row['churn_prob'])
            ->take(5)
            ->values();

        return [
            'count' => count($rows),
            'preview' => $preview,
        ];
    }
}
