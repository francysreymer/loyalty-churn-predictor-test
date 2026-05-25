<?php

namespace App\Services;

use Carbon\Carbon;

class LoyaltyMemberGenerator
{
    private const TIERS = [
        'Bronze' => 60,
        'Silver' => 25,
        'Gold' => 12,
        'Platinum' => 3,
    ];

    /**
     * @return array<int, array<string, mixed>>
     */
    public function generate(int $count = 7500): array
    {
        $members = [];

        for ($index = 1; $index <= $count; $index++) {
            $tier = $this->pickTier();
            $tenureMonths = random_int(1, 72);
            $visits30d = $this->randomVisits($tier);
            $spend30d = $this->randomSpend($tier);
            $lastVisitAt = $this->randomLastVisit($visits30d);
            $inactiveDays = Carbon::now()->diffInDays($lastVisitAt);
            $churned = $this->resolveChurned($tier, $visits30d, $spend30d, $inactiveDays);

            $members[] = [
                'tier' => $tier,
                'tenure_months' => $tenureMonths,
                'visits_30d' => $visits30d,
                'spend_30d' => $spend30d,
                'last_visit_at' => $lastVisitAt,
                'churned' => $churned,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $members;
    }

    private function pickTier(): string
    {
        $roll = random_int(1, 100);
        $cursor = 0;

        foreach (self::TIERS as $tier => $weight) {
            $cursor += $weight;

            if ($roll <= $cursor) {
                return $tier;
            }
        }

        return 'Bronze';
    }

    private function randomVisits(string $tier): int
    {
        return match ($tier) {
            'Bronze' => random_int(0, 8),
            'Silver' => random_int(2, 15),
            'Gold' => random_int(5, 25),
            'Platinum' => random_int(10, 40),
            default => random_int(0, 10),
        };
    }

    private function randomSpend(string $tier): float
    {
        return match ($tier) {
            'Bronze' => random_int(2000, 15000) / 100,
            'Silver' => random_int(8000, 40000) / 100,
            'Gold' => random_int(20000, 80000) / 100,
            'Platinum' => random_int(50000, 200000) / 100,
            default => random_int(2000, 20000) / 100,
        };
    }

    private function randomLastVisit(int $visits30d): Carbon
    {
        if ($visits30d >= 8) {
            return Carbon::now()->subDays(random_int(0, 14));
        }

        if ($visits30d >= 3) {
            return Carbon::now()->subDays(random_int(7, 45));
        }

        return Carbon::now()->subDays(random_int(30, 120));
    }

    private function resolveChurned(string $tier, int $visits30d, float $spend30d, int $inactiveDays): bool
    {
        $riskScore = 0;

        if ($visits30d < 2) {
            $riskScore += 40;
        }

        if ($spend30d < $this->spendThreshold($tier)) {
            $riskScore += 35;
        }

        if ($inactiveDays > 45) {
            $riskScore += 35;
        }

        $churnProbability = min(95, max(5, $riskScore));

        if (random_int(1, 100) <= 20) {
            return random_int(0, 1) === 1;
        }

        return random_int(1, 100) <= $churnProbability;
    }

    private function spendThreshold(string $tier): float
    {
        return match ($tier) {
            'Bronze' => 100.0,
            'Silver' => 150.0,
            'Gold' => 250.0,
            'Platinum' => 400.0,
            default => 100.0,
        };
    }
}
