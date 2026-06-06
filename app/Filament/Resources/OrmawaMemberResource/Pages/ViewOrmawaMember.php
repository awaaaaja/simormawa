<?php

namespace App\Filament\Resources\OrmawaMemberResource\Pages;

use App\Filament\Resources\OrmawaMemberResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewOrmawaMember extends ViewRecord
{
    protected static string $resource = OrmawaMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()->visible(fn (): bool => OrmawaMemberResource::canEdit($this->record))];
    }
}
