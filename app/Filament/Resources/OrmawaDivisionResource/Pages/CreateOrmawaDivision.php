<?php

namespace App\Filament\Resources\OrmawaDivisionResource\Pages;

use App\Filament\Resources\OrmawaDivisionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrmawaDivision extends CreateRecord
{
    protected static string $resource = OrmawaDivisionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }
}
