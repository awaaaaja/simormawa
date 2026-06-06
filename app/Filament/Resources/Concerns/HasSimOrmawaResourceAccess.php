<?php

namespace App\Filament\Resources\Concerns;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

trait HasSimOrmawaResourceAccess
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(static::viewAnyRoles()) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasAnyRole(static::createRoles()) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->hasAnyRole(static::editAllRoles())) {
            return true;
        }

        return $user->isAdminOrmawa()
            && in_array('admin_ormawa', static::editOwnRoles(), true)
            && (int) ($record->ormawa_id ?? $record->id) === (int) $user->ormawa_id;
    }

    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();

        return $user?->hasAnyRole(static::deleteRoles()) ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->hasAnyRole(static::deleteRoles()) ?? false;
    }

    protected static function viewAnyRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'admin_ormawa'];
    }

    protected static function createRoles(): array
    {
        return ['super_admin', 'admin_ormawa'];
    }

    protected static function editAllRoles(): array
    {
        return ['super_admin'];
    }

    protected static function editOwnRoles(): array
    {
        return ['admin_ormawa'];
    }

    protected static function deleteRoles(): array
    {
        return ['super_admin'];
    }

    protected static function isReviewer(?User $user = null): bool
    {
        return ($user ?? auth()->user())?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']) ?? false;
    }
}
