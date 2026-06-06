<?php

namespace App\Filament\Resources\RabResource\Pages;

use App\Filament\Resources\RabResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRabs extends ListRecords
{
    protected static string $resource = RabResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->visible(fn (): bool => RabResource::canCreate()),
        ];
    }
}
