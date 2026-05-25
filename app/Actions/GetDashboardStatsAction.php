<?php

namespace App\Actions;

use App\Models\ChurnPrediction;
use App\Models\LoyaltyMember;
use Illuminate\Support\Facades\DB;

class GetDashboardStatsAction
{
    /**
     * @return array{
     *     total_members: int,
     *     at_risk_members: int,
     *     average_churn_probability: float|null,
     *     premium_at_risk: int,
     *     at_risk_by_tier: array<string, int>
     * }
     */
    public function execute(): array
    {
        $totalMembers = LoyaltyMember::query()->count();

        $atRiskQuery = LoyaltyMember::query()
            ->where('churned', false)
            ->whereHas('churnPrediction');

        $atRiskMembers = (clone $atRiskQuery)->count();

        $averageChurnProbability = ChurnPrediction::query()
            ->whereHas('loyaltyMember', fn ($query) => $query->where('churned', false))
            ->avg('churn_probability');

        $premiumAtRisk = (clone $atRiskQuery)
            ->whereIn('tier', ['Gold', 'Platinum'])
            ->count();

        $atRiskByTier = (clone $atRiskQuery)
            ->select('tier', DB::raw('count(*) as total'))
            ->groupBy('tier')
            ->pluck('total', 'tier')
            ->all();

        foreach (['Bronze', 'Silver', 'Gold', 'Platinum'] as $tier) {
            $atRiskByTier[$tier] ??= 0;
        }

        return [
            'total_members' => $totalMembers,
            'at_risk_members' => $atRiskMembers,
            'average_churn_probability' => $averageChurnProbability !== null ? (float) $averageChurnProbability : null,
            'premium_at_risk' => $premiumAtRisk,
            'at_risk_by_tier' => $atRiskByTier,
        ];
    }
}
