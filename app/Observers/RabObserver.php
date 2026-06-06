<?php

namespace App\Observers;

use App\Events\DocumentSubmitted;
use App\Models\Rab;
use App\Models\ReviewLog;

class RabObserver
{
    public function updated(Rab $rab): void
    {
        if (! $rab->wasChanged('status')) {
            return;
        }

        ReviewLog::create([
            'user_id' => auth()->id(),
            'reviewable_type' => Rab::class,
            'reviewable_id' => $rab->id,
            'status_sebelumnya' => $rab->getOriginal('status'),
            'status_baru' => $rab->status,
            'catatan' => $rab->catatan_reviewer,
        ]);

        if ($rab->status === 'Diajukan') {
            event(new DocumentSubmitted($rab, 'RAB'));
        }
    }
}
