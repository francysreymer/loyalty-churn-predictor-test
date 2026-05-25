<?php

namespace App\Console\Commands;

use App\Actions\TrainChurnModelAction;
use Illuminate\Console\Command;

class SynapCoresTrainCommand extends Command
{
    protected $signature = 'synapcores:train';

    protected $description = 'Create and train the churn_v1 experiment in SynapCores';

    public function handle(TrainChurnModelAction $action): int
    {
        $this->info('Training churn model in SynapCores...');

        $result = $action->execute();

        $this->info('Experiment created successfully.');

        if ($result['train'] !== null) {
            $this->info('TRAIN statement completed.');
        } else {
            $this->comment('TRAIN skipped — CREATE EXPERIMENT already trained the model on this SynapCores version.');
        }

        return self::SUCCESS;
    }
}
