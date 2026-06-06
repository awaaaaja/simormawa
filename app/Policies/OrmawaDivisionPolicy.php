<?php

namespace App\Policies;

use App\Models\OrmawaDivision;
use App\Models\User;

class OrmawaDivisionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa', 'mpm', 'bem', 'lkpka', 'kemahasiswaan']);
    }

    public function view(User $user, OrmawaDivision $division): bool
    {
        return $user->hasAnyRole(['super_admin', 'mpm', 'bem', 'lkpka', 'kemahasiswaan'])
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $division->ormawa_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa']);
    }

    public function update(User $user, OrmawaDivision $division): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $division->ormawa_id);
    }

    public function delete(User $user, OrmawaDivision $division): bool
    {
        return $user->isSuperAdmin();
    }
}
