<?php

namespace App\Filament\Resources\OrmawaProgramResource\Pages;

use App\Filament\Resources\OrmawaProgramResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrmawaProgram extends ViewRecord
{
    protected static string $resource = OrmawaProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()->visible(fn (): bool => OrmawaProgramResource::canEdit($this->record))];
    }
}
