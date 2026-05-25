<?php

namespace App\Console\Commands;

use App\Actions\PredictChurnAction;
use Illuminate\Console\Command;

class SynapCoresPredictCommand extends Command
{
    protected $signature = 'synapcores:predict';

    protected $description = 'Score active loyalty members and store churn probabilities';

    public function handle(PredictChurnAction $action): int
    {
        $this->info('Running churn predictions via SynapCores...');

        $result = $action->execute();

        $this->info("Scored {$result['count']} active members.");

        if ($result['preview']->isNotEmpty()) {
            $this->newLine();
            $this->table(
                ['ID', 'Tier', 'Visits', 'Spend', 'P(churn)'],
                $result['preview']->map(fn (array $row): array => [
                    $row['id'],
                    $row['tier'],
                    $row['visits_30d'],
                    number_format((float) $row['spend_30d'], 2),
                    number_format((float) $row['churn_prob'], 4),
                ])->all(),
            );
        }

        return self::SUCCESS;
    }
}
