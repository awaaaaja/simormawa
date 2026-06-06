<?php

namespace App\Providers;

use App\Models\Lpj;
use App\Models\Ormawa;
use App\Models\OrmawaDivision;
use App\Models\OrmawaMember;
use App\Models\OrmawaProgram;
use App\Models\Proposal;
use App\Models\Rab;
use App\Policies\LpjPolicy;
use App\Policies\OrmawaDivisionPolicy;
use App\Policies\OrmawaMemberPolicy;
use App\Policies\OrmawaPolicy;
use App\Policies\OrmawaProgramPolicy;
use App\Policies\ProposalPolicy;
use App\Policies\RabPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('export-proposals', fn ($user): bool => $user->hasAnyRole([
            'super_admin',
            'kemahasiswaan',
            'lkpka',
            'mpm',
            'admin_ormawa',
        ]));

        Gate::policy(Ormawa::class, OrmawaPolicy::class);
        Gate::policy(OrmawaDivision::class, OrmawaDivisionPolicy::class);
        Gate::policy(OrmawaMember::class, OrmawaMemberPolicy::class);
        Gate::policy(OrmawaProgram::class, OrmawaProgramPolicy::class);
        Gate::policy(Proposal::class, ProposalPolicy::class);
        Gate::policy(Rab::class, RabPolicy::class);
        Gate::policy(Lpj::class, LpjPolicy::class);
    }
}
