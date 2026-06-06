<?php

namespace App\Filament\Widgets;

use App\Models\KalenderKegiatan;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class KegiatanBulanIniWidget extends TableWidget
{
    protected static ?string $heading = 'Kegiatan Terdekat Bulan Ini';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getKegiatanQuery())
            ->columns([
                TextColumn::make('nama_kegiatan')
                    ->label('Nama Kegiatan')
                    ->searchable(),
                TextColumn::make('ormawa.nama')
                    ->label('ORMAWA')
                    ->placeholder('-'),
                TextColumn::make('tanggal_mulai')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Disetujui', 'Selesai' => 'success',
                        'Berjalan' => 'info',
                        'Dibatalkan' => 'danger',
                        default => 'warning',
                    }),
            ])
            ->paginated(false);
    }

    private function getKegiatanQuery(): Builder
    {
        return KalenderKegiatan::query()
            ->with('ormawa')
            ->whereBetween('tanggal_mulai', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->orderBy('tanggal_mulai')
            ->limit(5);
    }
}
