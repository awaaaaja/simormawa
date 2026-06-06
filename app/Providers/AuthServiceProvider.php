<?php

namespace App\Providers;

use App\Models\Lpj;
use App\Models\Ormawa;
use App\Models\Proposal;
use App\Models\Rab;
use App\Policies\LpjPolicy;
use App\Policies\OrmawaPolicy;
use App\Policies\ProposalPolicy;
use App\Policies\RabPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::policy(Ormawa::class, OrmawaPolicy::class);
        Gate::policy(Proposal::class, ProposalPolicy::class);
        Gate::policy(Rab::class, RabPolicy::class);
        Gate::policy(Lpj::class, LpjPolicy::class);
    }
}
