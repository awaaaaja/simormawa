<?php

namespace App\Filament\Resources\OrmawaProgramResource\Pages;

use App\Filament\Resources\OrmawaProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrmawaPrograms extends ListRecords
{
    protected static string $resource = OrmawaProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->visible(fn (): bool => OrmawaProgramResource::canCreate())];
    }
}
