<?php

namespace App\Filament\Resources\RabResource\Pages;

use App\Filament\Resources\RabResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRab extends CreateRecord
{
    protected static string $resource = RabResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        $data['status'] ??= 'Draft';

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->update([
            'total_anggaran' => $this->record->items()->sum('total'),
        ]);
    }
}
