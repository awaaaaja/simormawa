<?php

namespace App\Policies;

use App\Models\Proposal;
use App\Models\User;

class ProposalPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem', 'admin_ormawa']);
    }

    public function view(User $user, Proposal $proposal): bool
    {
        if ($user->isReviewer()) {
            return true;
        }

        return $user->isAdminOrmawa() && (int) $proposal->ormawa_id === (int) $user->ormawa_id;
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super_admin', 'admin_ormawa']);
    }

    public function update(User $user, Proposal $proposal): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdminOrmawa()
            && $proposal->ormawa_id === $user->ormawa_id
            && $proposal->isEditableByOrmawa();
    }

    public function delete(User $user, Proposal $proposal): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isAdminOrmawa()
            && $proposal->ormawa_id === $user->ormawa_id
            && $proposal->status === 'Draft';
    }

    public function review(User $user, Proposal $proposal): bool
    {
        return $proposal->canBeReviewedBy($user);
    }

    public function approve(User $user, Proposal $proposal): bool
    {
        return $proposal->canBeReviewedBy($user);
    }

    public function reject(User $user, Proposal $proposal): bool
    {
        return $proposal->canBeReviewedBy($user);
    }

    public function requestRevision(User $user, Proposal $proposal): bool
    {
        return $proposal->canBeReviewedBy($user);
    }
}
