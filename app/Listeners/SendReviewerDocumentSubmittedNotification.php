<?php

namespace App\Listeners;

use App\Events\DocumentSubmitted;
use App\Models\User;
use App\Notifications\DocumentSubmittedNotification;

class SendReviewerDocumentSubmittedNotification
{
    public function handle(DocumentSubmitted $event): void
    {
        User::role(['kemahasiswaan', 'lkpka', 'mpm'])
            ->where('status', true)
            ->get()
            ->each(fn (User $user) => $user->notify(new DocumentSubmittedNotification(
                document: $event->document,
                documentType: $event->documentType,
            )));
    }
}
