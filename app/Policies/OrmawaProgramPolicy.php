<?php

namespace App\Policies;

use App\Models\OrmawaProgram;
use App\Models\User;

class OrmawaProgramPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa', 'mpm', 'bem', 'lkpka', 'kemahasiswaan']);
    }

    public function view(User $user, OrmawaProgram $program): bool
    {
        return $user->hasAnyRole(['super_admin', 'mpm', 'bem', 'lkpka', 'kemahasiswaan'])
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $program->ormawa_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa']);
    }

    public function update(User $user, OrmawaProgram $program): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $program->ormawa_id);
    }

    public function delete(User $user, OrmawaProgram $program): bool
    {
        return $user->isSuperAdmin();
    }
}
