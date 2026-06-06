<?php

namespace App\Filament\Resources\OrmawaMemberResource\Pages;

use App\Filament\Resources\OrmawaMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrmawaMember extends EditRecord
{
    protected static string $resource = OrmawaMemberResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()->visible(fn (): bool => OrmawaMemberResource::canDelete($this->record))];
    }
}
