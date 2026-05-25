<?php

namespace App\Http\Controllers\Api;

use App\Actions\GetAtRiskMembersAction;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class AtRiskMemberController extends Controller
{
    public function index(GetAtRiskMembersAction $action): JsonResponse
    {
        $members = $action->execute();

        return response()->json([
            'data' => $members->map(fn ($member): array => [
                'id' => $member->id,
                'tier' => $member->tier,
                'tenure_months' => $member->tenure_months,
                'visits_30d' => $member->visits_30d,
                'spend_30d' => (float) $member->spend_30d,
                'last_visit_at' => $member->last_visit_at?->toIso8601String(),
                'churn_probability' => (float) $member->churnPrediction?->churn_probability,
            ])->values(),
            'meta' => [
                'count' => $members->count(),
            ],
        ]);
    }
}
