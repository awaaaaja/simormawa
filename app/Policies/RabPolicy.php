<?php

namespace App\Policies;

use App\Models\Rab;
use App\Models\User;

class RabPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem', 'admin_ormawa']);
    }

    public function view(User $user, Rab $rab): bool
    {
        return $user->isReviewer()
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $rab->ormawa_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa']);
    }

    public function update(User $user, Rab $rab): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdminOrmawa()
                && (int) $user->ormawa_id === (int) $rab->ormawa_id
                && in_array($rab->status, ['Draft', 'Revisi'], true));
    }

    public function delete(User $user, Rab $rab): bool
    {
        return $user->isSuperAdmin();
    }
}
