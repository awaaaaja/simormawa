<?php

namespace App\Filament\Resources\OrmawaProgramResource\Pages;

use App\Filament\Resources\OrmawaProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrmawaProgram extends EditRecord
{
    protected static string $resource = OrmawaProgramResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()->visible(fn (): bool => OrmawaProgramResource::canDelete($this->record))];
    }
}
