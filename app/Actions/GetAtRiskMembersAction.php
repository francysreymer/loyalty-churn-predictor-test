<?php

namespace App\Actions;

use App\Models\LoyaltyMember;
use Illuminate\Support\Collection;

class GetAtRiskMembersAction
{
    /**
     * @return Collection<int, LoyaltyMember>
     */
    public function execute(int $limit = 50): Collection
    {
        return LoyaltyMember::query()
            ->with('churnPrediction')
            ->where('churned', false)
            ->whereHas('churnPrediction')
            ->join('churn_predictions', 'loyalty_members.id', '=', 'churn_predictions.loyalty_member_id')
            ->orderByDesc('churn_predictions.churn_probability')
            ->select('loyalty_members.*')
            ->limit($limit)
            ->get();
    }
}
