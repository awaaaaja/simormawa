<?php

namespace App\Filament\Resources\LpjResource\Pages;

use App\Filament\Resources\LpjResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLpj extends CreateRecord
{
    protected static string $resource = LpjResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        $data['status'] ??= 'Belum Upload';

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->dokumentasis()->update([
            'program_kerja_id' => $this->record->program_kerja_id,
            'ormawa_id' => $this->record->ormawa_id,
        ]);
    }
}
