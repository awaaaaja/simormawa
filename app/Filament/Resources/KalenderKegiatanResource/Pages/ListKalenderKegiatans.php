<?php

namespace App\Filament\Resources\KalenderKegiatanResource\Pages;

use App\Filament\Resources\KalenderKegiatanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKalenderKegiatans extends ListRecords
{
    protected static string $resource = KalenderKegiatanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(fn (): bool => KalenderKegiatanResource::canCreate()),
        ];
    }
}
