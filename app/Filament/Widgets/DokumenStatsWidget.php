<?php

namespace App\Filament\Widgets;

use App\Models\Aspirasi;
use App\Models\Lpj;
use App\Models\Proposal;
use App\Models\Rab;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class DokumenStatsWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Monitoring Dokumen';

    protected function getStats(): array
    {
        return [
            Stat::make('Proposal Menunggu Review', $this->proposalQuery()->where('status', 'Dalam Review')->count())
                ->color('warning'),
            Stat::make('RAB Menunggu Review', $this->rabQuery()->where('status', 'Dalam Review')->count())
                ->color('info'),
            Stat::make('LPJ Menunggu Review', $this->lpjQuery()->where('status', 'Dalam Review')->count())
                ->color('warning'),
            Stat::make('Aspirasi Masuk', Aspirasi::where('status', 'Masuk')->count())
                ->color('success'),
        ];
    }

    private function proposalQuery(): Builder
    {
        $query = Proposal::query();
        $user = auth()->user();

        if ($user?->isAdminOrmawa()) {
            $query->where('ormawa_id', $user->ormawa_id);
        }

        return $query;
    }

    private function rabQuery(): Builder
    {
        $query = Rab::query();
        $user = auth()->user();

        if ($user?->isAdminOrmawa()) {
            $query->where('ormawa_id', $user->ormawa_id);
        }

        return $query;
    }

    private function lpjQuery(): Builder
    {
        $query = Lpj::query();
        $user = auth()->user();

        if ($user?->isAdminOrmawa()) {
            $query->where('ormawa_id', $user->ormawa_id);
        }

        return $query;
    }
}
