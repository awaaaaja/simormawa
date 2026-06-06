<?php

namespace App\Filament\Resources\KalenderKegiatanResource\Pages;

use App\Filament\Resources\KalenderKegiatanResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewKalenderKegiatan extends ViewRecord
{
    protected static string $resource = KalenderKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->visible(fn (): bool => KalenderKegiatanResource::canEdit($this->record)),
        ];
    }
}
