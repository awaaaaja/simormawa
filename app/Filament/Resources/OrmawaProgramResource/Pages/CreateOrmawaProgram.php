<?php

namespace App\Filament\Resources\OrmawaProgramResource\Pages;

use App\Filament\Resources\OrmawaProgramResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrmawaProgram extends CreateRecord
{
    protected static string $resource = OrmawaProgramResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }
}
