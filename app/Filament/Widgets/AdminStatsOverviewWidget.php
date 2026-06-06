<?php

namespace App\Filament\Widgets;

use App\Models\Ormawa;
use App\Models\ProgramKerja;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverviewWidget extends StatsOverviewWidget
{
    protected ?string $heading = 'Ringkasan Master Data';

    protected function getStats(): array
    {
        return [
            Stat::make('Total ORMAWA Aktif', Ormawa::where('status', true)->count())
                ->color('primary'),
            Stat::make('Total HIMA/HMPS', Ormawa::where('jenis_ormawa', 'HIMA/HMPS')->count())
                ->color('info'),
            Stat::make('Total Program Kerja', ProgramKerja::count())
                ->color('success'),
            Stat::make('Total UKM', Ormawa::where('jenis_ormawa', 'UKM')->count())
                ->color('warning'),
        ];
    }
}
