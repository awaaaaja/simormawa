<?php

namespace App\Observers;

use App\Events\DocumentSubmitted;
use App\Models\Proposal;
use App\Models\ReviewLog;

class ProposalObserver
{
    public function updated(Proposal $proposal): void
    {
        if (! $proposal->wasChanged('status')) {
            return;
        }

        ReviewLog::create([
            'user_id' => auth()->id(),
            'reviewable_type' => Proposal::class,
            'reviewable_id' => $proposal->id,
            'status_sebelumnya' => $proposal->getOriginal('status'),
            'status_baru' => $proposal->status,
            'catatan' => $proposal->catatan_reviewer,
        ]);

        if ($proposal->status === 'Diajukan') {
            event(new DocumentSubmitted($proposal, 'Proposal'));
        }
    }
}
