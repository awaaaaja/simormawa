<?php

namespace App\Policies;

use App\Models\Ormawa;
use App\Models\User;

class OrmawaPolicy
{
    public function viewAny(?User $user = null): bool
    {
        return true;
    }

    public function view(?User $user, Ormawa $ormawa): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    public function update(User $user, Ormawa $ormawa): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $ormawa->id);
    }

    public function delete(User $user, Ormawa $ormawa): bool
    {
        return $user->isSuperAdmin();
    }
}
