<?php

namespace App\Filament\Resources\OrmawaMemberResource\Pages;

use App\Filament\Resources\OrmawaMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrmawaMembers extends ListRecords
{
    protected static string $resource = OrmawaMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->visible(fn (): bool => OrmawaMemberResource::canCreate())];
    }
}
