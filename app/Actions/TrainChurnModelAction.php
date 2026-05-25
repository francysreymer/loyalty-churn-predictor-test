<?php

namespace App\Actions;

use App\Exceptions\SynapCores\QueryException;
use App\Services\SynapCores\QueryService;
use Illuminate\Support\Facades\Log;

class TrainChurnModelAction
{
    public function __construct(
        private readonly QueryService $queryService,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function execute(): array
    {
        $experimentName = (string) config('synapcores.experiment_name');

        $this->dropExistingModel($experimentName);

        $createSql = sprintf(
            "CREATE EXPERIMENT %s AS
            SELECT tier, tenure_months, visits_30d, spend_30d, churned
            FROM loyalty_members
            WITH (
                task_type='binary_classification',
                target_column='churned',
                max_trials=3
            )",
            $experimentName,
        );

        $createResult = $this->queryService->execute($createSql);
        $trainResult = $this->attemptTrain($experimentName);

        return [
            'create' => $createResult,
            'train' => $trainResult,
        ];
    }

    private function dropExistingModel(string $experimentName): void
    {
        try {
            $this->queryService->execute(sprintf('DROP MODEL %s', $experimentName));
        } catch (QueryException $exception) {
            Log::info('DROP MODEL skipped.', ['message' => $exception->getMessage()]);
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    private function attemptTrain(string $experimentName): ?array
    {
        try {
            return $this->queryService->execute(sprintf('TRAIN %s', $experimentName));
        } catch (QueryException $exception) {
            Log::info('TRAIN statement skipped; CREATE EXPERIMENT already trains the model.', [
                'message' => $exception->getMessage(),
            ]);

            return null;
        }
    }
}
