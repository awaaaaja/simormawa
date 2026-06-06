<?php

namespace App\Filament\Resources\MyOrmawaProfileResource\Pages;

use App\Filament\Resources\MyOrmawaProfileResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMyOrmawaProfile extends ViewRecord
{
    protected static string $resource = MyOrmawaProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()->visible(fn (): bool => MyOrmawaProfileResource::canEdit($this->record))];
    }
}
