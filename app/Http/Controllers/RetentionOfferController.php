<?php

namespace App\Http\Controllers;

use App\Actions\SendRetentionOfferAction;
use App\Models\LoyaltyMember;
use Illuminate\Http\RedirectResponse;

class RetentionOfferController extends Controller
{
    public function store(LoyaltyMember $member, SendRetentionOfferAction $action): RedirectResponse
    {
        $action->execute($member);

        return redirect()
            ->route('dashboard.index')
            ->with('success', "Retention offer logged for member #{$member->id}.");
    }
}
