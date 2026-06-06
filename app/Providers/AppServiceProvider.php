<?php

namespace App\Providers;

use App\Events\DocumentSubmitted;
use App\Listeners\SendReviewerDocumentSubmittedNotification;
use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Rab;
use App\Observers\LpjObserver;
use App\Observers\ProposalObserver;
use App\Observers\RabObserver;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Proposal::observe(ProposalObserver::class);
        Rab::observe(RabObserver::class);
        Lpj::observe(LpjObserver::class);

        Event::listen(
            DocumentSubmitted::class,
            SendReviewerDocumentSubmittedNotification::class,
        );
    }
}
