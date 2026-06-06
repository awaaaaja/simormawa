<?php

namespace App\Filament\Resources\OrmawaDivisionResource\Pages;

use App\Filament\Resources\OrmawaDivisionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrmawaDivisions extends ListRecords
{
    protected static string $resource = OrmawaDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->visible(fn (): bool => OrmawaDivisionResource::canCreate())];
    }
}
