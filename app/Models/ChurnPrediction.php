<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChurnPrediction extends Model
{
    protected $fillable = [
        'loyalty_member_id',
        'churn_probability',
        'predicted_at',
    ];

    protected function casts(): array
    {
        return [
            'churn_probability' => 'decimal:6',
            'predicted_at' => 'datetime',
        ];
    }

    public function loyaltyMember(): BelongsTo
    {
        return $this->belongsTo(LoyaltyMember::class);
    }
}
