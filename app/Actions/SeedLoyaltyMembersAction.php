<?php

namespace App\Actions;

use App\Services\LoyaltyMemberGenerator;
use App\Services\SynapCores\QueryService;
use Illuminate\Support\Facades\DB;

class SeedLoyaltyMembersAction
{
    public function __construct(
        private readonly LoyaltyMemberGenerator $generator,
        private readonly QueryService $queryService,
    ) {
    }

    public function execute(int $count = 7500): int
    {
        DB::table('churn_predictions')->delete();
        DB::table('retention_offer_logs')->delete();
        DB::table('loyalty_members')->delete();

        $members = $this->generator->generate($count);

        foreach (array_chunk($members, 500) as $chunk) {
            DB::table('loyalty_members')->insert($chunk);
        }

        $this->seedSynapCores($members);

        return count($members);
    }

    /**
     * @param  array<int, array<string, mixed>>  $members
     */
    private function seedSynapCores(array $members): void
    {
        $this->queryService->execute('DROP TABLE IF EXISTS loyalty_members');
        $this->queryService->execute(
            'CREATE TABLE loyalty_members (
                id INTEGER,
                tier TEXT,
                tenure_months INTEGER,
                visits_30d INTEGER,
                spend_30d REAL,
                last_visit_at TEXT,
                churned INTEGER
            )'
        );

        $localMembers = DB::table('loyalty_members')
            ->orderBy('id')
            ->get(['id', 'tier', 'tenure_months', 'visits_30d', 'spend_30d', 'last_visit_at', 'churned']);

        foreach ($localMembers->chunk(200) as $chunk) {
            $values = $chunk
                ->map(function ($member): string {
                    $lastVisit = addslashes((string) $member->last_visit_at);
                    $tier = addslashes((string) $member->tier);
                    $churned = $member->churned ? 1 : 0;

                    return sprintf(
                        "(%d, '%s', %d, %d, %.2f, '%s', %d)",
                        $member->id,
                        $tier,
                        $member->tenure_months,
                        $member->visits_30d,
                        $member->spend_30d,
                        $lastVisit,
                        $churned,
                    );
                })
                ->implode(', ');

            $this->queryService->execute(
                "INSERT INTO loyalty_members (id, tier, tenure_months, visits_30d, spend_30d, last_visit_at, churned) VALUES {$values}"
            );
        }
    }
}
