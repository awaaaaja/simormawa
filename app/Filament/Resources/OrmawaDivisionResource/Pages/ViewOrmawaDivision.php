<?php

namespace App\Filament\Resources\OrmawaDivisionResource\Pages;

use App\Filament\Resources\OrmawaDivisionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrmawaDivision extends ViewRecord
{
    protected static string $resource = OrmawaDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()->visible(fn (): bool => OrmawaDivisionResource::canEdit($this->record))];
    }
}
