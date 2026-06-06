<?php

namespace App\Filament\Resources\OrmawaDivisionResource\Pages;

use App\Filament\Resources\OrmawaDivisionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrmawaDivision extends EditRecord
{
    protected static string $resource = OrmawaDivisionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()->visible(fn (): bool => OrmawaDivisionResource::canDelete($this->record))];
    }
}
