<?php

namespace App\Filament\Resources\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait HasOrmawaStructureAccess
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isAdminOrmawa()) {
            return $query->where('ormawa_id', $user->ormawa_id);
        }

        if ($user->hasAnyRole(['super_admin', 'mpm', 'bem', 'lkpka', 'kemahasiswaan'])) {
            return $query;
        }

        return $query->whereRaw('1 = 0');
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin_ormawa', 'mpm', 'bem', 'lkpka', 'kemahasiswaan']) ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin_ormawa']) ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin()
            || ($user?->isAdminOrmawa() && (int) $record->ormawa_id === (int) $user->ormawa_id);
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }
}
