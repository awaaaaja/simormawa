<?php

namespace App\Policies;

use App\Models\Lpj;
use App\Models\User;

class LpjPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem', 'admin_ormawa']);
    }

    public function view(User $user, Lpj $lpj): bool
    {
        return $user->isReviewer()
            || ($user->isAdminOrmawa() && (int) $user->ormawa_id === (int) $lpj->ormawa_id);
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa']);
    }

    public function update(User $user, Lpj $lpj): bool
    {
        return $user->isSuperAdmin()
            || ($user->isAdminOrmawa()
                && (int) $user->ormawa_id === (int) $lpj->ormawa_id
                && in_array($lpj->status, ['Belum Upload', 'Draft', 'Revisi'], true));
    }

    public function delete(User $user, Lpj $lpj): bool
    {
        return $user->isSuperAdmin();
    }
}
