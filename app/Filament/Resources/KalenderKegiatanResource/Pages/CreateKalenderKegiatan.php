<?php

namespace App\Filament\Resources\KalenderKegiatanResource\Pages;

use App\Filament\Resources\KalenderKegiatanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKalenderKegiatan extends CreateRecord
{
    protected static string $resource = KalenderKegiatanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }
}
