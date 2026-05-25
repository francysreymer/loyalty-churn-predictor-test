<?php

namespace App\Actions;

use App\Models\LoyaltyMember;
use App\Models\RetentionOfferLog;

class SendRetentionOfferAction
{
    public function execute(LoyaltyMember $member): RetentionOfferLog
    {
        return RetentionOfferLog::query()->create([
            'loyalty_member_id' => $member->id,
            'sent_at' => now(),
        ]);
    }
}
