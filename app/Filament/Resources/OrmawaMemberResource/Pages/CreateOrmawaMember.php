<?php

namespace App\Filament\Resources\OrmawaMemberResource\Pages;

use App\Filament\Resources\OrmawaMemberResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrmawaMember extends CreateRecord
{
    protected static string $resource = OrmawaMemberResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }
}
