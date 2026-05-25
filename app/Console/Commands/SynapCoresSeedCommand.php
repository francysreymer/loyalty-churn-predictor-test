<?php

namespace App\Console\Commands;

use App\Actions\SeedLoyaltyMembersAction;
use Illuminate\Console\Command;

class SynapCoresSeedCommand extends Command
{
    protected $signature = 'synapcores:seed {--count=7500 : Number of loyalty members to generate}';

    protected $description = 'Generate loyalty members with ML signal and sync to SynapCores';

    public function handle(SeedLoyaltyMembersAction $action): int
    {
        $count = (int) $this->option('count');

        $this->info("Generating {$count} loyalty members...");

        $created = $action->execute($count);

        $this->info("Seeded {$created} members into SQLite and SynapCores.");

        return self::SUCCESS;
    }
}
