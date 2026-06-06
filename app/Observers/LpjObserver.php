<?php

namespace App\Observers;

use App\Events\DocumentSubmitted;
use App\Models\Lpj;
use App\Models\ReviewLog;

class LpjObserver
{
    public function updated(Lpj $lpj): void
    {
        if (! $lpj->wasChanged('status')) {
            return;
        }

        ReviewLog::create([
            'user_id' => auth()->id(),
            'reviewable_type' => Lpj::class,
            'reviewable_id' => $lpj->id,
            'status_sebelumnya' => $lpj->getOriginal('status'),
            'status_baru' => $lpj->status,
            'catatan' => $lpj->catatan_reviewer,
        ]);

        if ($lpj->status === 'Diajukan') {
            event(new DocumentSubmitted($lpj, 'LPJ'));
        }
    }
}
