<?php

namespace App\Traits;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

trait HasOrmawaScopeQuery
{
    public static function scopeEloquentBuilderToUser(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])) {
            return $query;
        }

        if ($user->isAdminOrmawa()) {
            return $query->where('ormawa_id', $user->ormawa_id);
        }

        return $query->whereRaw('1 = 0');
    }

    public static function scopeOrmawaRecordToUser(Builder $query, User $user): Builder
    {
        if ($user->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'])) {
            return $query;
        }

        if ($user->isAdminOrmawa()) {
            return $query->whereKey($user->ormawa_id);
        }

        return $query->whereRaw('1 = 0');
    }
}
