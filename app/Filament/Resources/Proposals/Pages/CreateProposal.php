<?php

namespace App\Filament\Resources\Proposals\Pages;

use App\Filament\Resources\Proposals\ProposalResource;
use App\Models\ProgramKerja;
use Filament\Resources\Pages\CreateRecord;

class CreateProposal extends CreateRecord
{
    protected static string $resource = ProposalResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (auth()->user()?->isAdminOrmawa()) {
            $data['ormawa_id'] = auth()->user()->ormawa_id;
        }

        if (blank($data['ormawa_id'] ?? null) && filled($data['program_kerja_id'] ?? null)) {
            $data['ormawa_id'] = ProgramKerja::query()->whereKey($data['program_kerja_id'])->value('ormawa_id');
        }

        $data['status'] = 'Draft';

        return $data;
    }
}
