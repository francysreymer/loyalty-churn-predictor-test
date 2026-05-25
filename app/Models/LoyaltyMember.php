<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LoyaltyMember extends Model
{
    protected $fillable = [
        'tier',
        'tenure_months',
        'visits_30d',
        'spend_30d',
        'last_visit_at',
        'churned',
    ];

    protected function casts(): array
    {
        return [
            'tenure_months' => 'integer',
            'visits_30d' => 'integer',
            'spend_30d' => 'decimal:2',
            'last_visit_at' => 'datetime',
            'churned' => 'boolean',
        ];
    }

    public function churnPrediction(): HasOne
    {
        return $this->hasOne(ChurnPrediction::class);
    }

    public function retentionOfferLogs(): HasMany
    {
        return $this->hasMany(RetentionOfferLog::class);
    }
}
