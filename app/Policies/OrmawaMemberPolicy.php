<?php

namespace App\Policies;

use App\Models\OrmawaMember;
use App\Models\User;

class OrmawaMemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa', 'mpm', 'bem', 'lkpka', 'kemahasiswaan']);
    }

    public function view(User $user, OrmawaMember $member): bool
    {
        return $user->hasAnyRole(['super_admin', 'mpm', 'bem', 'lkpka', 'kemahasiswaan'])
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $member->ormawa_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa']);
    }

    public function update(User $user, OrmawaMember $member): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $member->ormawa_id);
    }

    public function delete(User $user, OrmawaMember $member): bool
    {
        return $user->isSuperAdmin();
    }
}
