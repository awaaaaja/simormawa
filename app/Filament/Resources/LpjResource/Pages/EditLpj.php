<?php

namespace App\Filament\Resources\LpjResource\Pages;

use App\Filament\Resources\LpjResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLpj extends EditRecord
{
    protected static string $resource = LpjResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(fn (): bool => LpjResource::canDelete($this->record)),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
            unset($data['status'], $data['catatan_reviewer']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->dokumentasis()->update([
            'program_kerja_id' => $this->record->program_kerja_id,
            'ormawa_id' => $this->record->ormawa_id,
        ]);
    }
}
