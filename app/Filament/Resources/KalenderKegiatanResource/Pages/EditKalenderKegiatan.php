<?php

namespace App\Filament\Resources\KalenderKegiatanResource\Pages;

use App\Filament\Resources\KalenderKegiatanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKalenderKegiatan extends EditRecord
{
    protected static string $resource = KalenderKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(fn (): bool => KalenderKegiatanResource::canDelete($this->record)),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }
}
