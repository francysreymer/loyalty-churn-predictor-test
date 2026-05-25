<?php

namespace App\Http\Controllers;

use App\Actions\GetAtRiskMembersAction;
use App\Actions\GetDashboardStatsAction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(
        GetAtRiskMembersAction $atRiskAction,
        GetDashboardStatsAction $statsAction,
    ): View {
        $stats = $statsAction->execute();

        return view('dashboard.index', [
            'members' => $atRiskAction->execute(),
            'stats' => $stats,
            'chartLabels' => ['Bronze', 'Silver', 'Gold', 'Platinum'],
            'chartValues' => collect(['Bronze', 'Silver', 'Gold', 'Platinum'])
                ->map(fn (string $tier): int => $stats['at_risk_by_tier'][$tier] ?? 0)
                ->values()
                ->all(),
        ]);
    }
}
