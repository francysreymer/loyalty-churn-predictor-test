<?php

namespace Tests\Feature\Api;

use App\Models\ChurnPrediction;
use App\Models\LoyaltyMember;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AtRiskMemberControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_active_members_sorted_by_churn_probability(): void
    {
        $highRisk = LoyaltyMember::query()->create([
            'tier' => 'Gold',
            'tenure_months' => 18,
            'visits_30d' => 1,
            'spend_30d' => 40.00,
            'last_visit_at' => now()->subDays(70),
            'churned' => false,
        ]);

        $lowRisk = LoyaltyMember::query()->create([
            'tier' => 'Platinum',
            'tenure_months' => 48,
            'visits_30d' => 20,
            'spend_30d' => 1200.00,
            'last_visit_at' => now()->subDays(2),
            'churned' => false,
        ]);

        ChurnPrediction::query()->create([
            'loyalty_member_id' => $highRisk->id,
            'churn_probability' => 0.92,
            'predicted_at' => now(),
        ]);

        ChurnPrediction::query()->create([
            'loyalty_member_id' => $lowRisk->id,
            'churn_probability' => 0.08,
            'predicted_at' => now(),
        ]);

        $response = $this->getJson('/api/members/at-risk');

        $response->assertOk()
            ->assertJsonPath('meta.count', 2)
            ->assertJsonPath('data.0.id', $highRisk->id)
            ->assertJsonPath('data.0.churn_probability', 0.92)
            ->assertJsonPath('data.1.id', $lowRisk->id);
    }
}
