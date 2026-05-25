<?php

namespace Tests\Feature;

use App\Actions\PredictChurnAction;
use App\Models\ChurnPrediction;
use App\Models\LoyaltyMember;
use App\Services\SynapCores\QueryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class PredictChurnActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_persists_prediction_scores_from_synapcores_rows(): void
    {
        config(['synapcores.experiment_name' => 'churn_v1']);

        $activeMember = LoyaltyMember::query()->create([
            'tier' => 'Gold',
            'tenure_months' => 24,
            'visits_30d' => 1,
            'spend_30d' => 45.00,
            'last_visit_at' => now()->subDays(60),
            'churned' => false,
        ]);

        LoyaltyMember::query()->create([
            'tier' => 'Bronze',
            'tenure_months' => 6,
            'visits_30d' => 0,
            'spend_30d' => 15.00,
            'last_visit_at' => now()->subDays(90),
            'churned' => true,
        ]);

        $queryService = Mockery::mock(QueryService::class);
        $queryService->shouldReceive('execute')
            ->once()
            ->andReturn([
                [
                    'id' => $activeMember->id,
                    'tier' => 'Gold',
                    'tenure_months' => 24,
                    'visits_30d' => 1,
                    'spend_30d' => 45.0,
                    'churn_prob' => 0.91,
                ],
            ]);

        $this->app->instance(QueryService::class, $queryService);

        $result = app(PredictChurnAction::class)->execute();

        $this->assertSame(1, $result['count']);
        $this->assertDatabaseHas('churn_predictions', [
            'loyalty_member_id' => $activeMember->id,
            'churn_probability' => 0.91,
        ]);
        $this->assertSame(1, ChurnPrediction::query()->count());
    }
}
