<?php

namespace App\Filament\Resources\Proposals\Schemas;

use App\Models\Ormawa;
use App\Models\ProgramKerja;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProposalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('program_kerja_id')
                    ->label('Program Kerja')
                    ->options(fn (): array => ProgramKerja::query()
                        ->when(auth()->user()?->isAdminOrmawa(), fn ($query) => $query->where('ormawa_id', auth()->user()?->ormawa_id))
                        ->with('ormawa')
                        ->get()
                        ->mapWithKeys(fn (ProgramKerja $programKerja): array => [
                            $programKerja->id => $programKerja->nama_program.' - '.($programKerja->ormawa?->nama ?? 'ORMAWA'),
                        ])
                        ->all())
                    ->searchable()
                    ->preload()
                    ->default(fn (): ?int => request()->integer('program_kerja_id') ?: null)
                    ->required(),
                Select::make('ormawa_id')
                    ->label('ORMAWA')
                    ->options(fn (): array => Ormawa::query()
                        ->when(auth()->user()?->isAdminOrmawa(), fn ($query) => $query->whereKey(auth()->user()?->ormawa_id))
                        ->pluck('nama', 'id')
                        ->all())
                    ->default(fn (): ?int => auth()->user()?->isAdminOrmawa() ? auth()->user()?->ormawa_id : null)
                    ->disabled(fn (): bool => auth()->user()?->isAdminOrmawa())
                    ->dehydrated()
                    ->required(),
                TextInput::make('nomor_pengajuan')
                    ->label('Nomor Pengajuan')
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('judul')
                    ->maxLength(200)
                    ->required(),
                TextInput::make('dana_diajukan')
                    ->label('Dana Diajukan')
                    ->prefix('Rp')
                    ->numeric()
                    ->minValue(10000)
                    ->required(),
                DatePicker::make('tanggal_kegiatan')
                    ->label('Tanggal Kegiatan'),
                Textarea::make('tujuan_kegiatan')
                    ->label('Tujuan Kegiatan')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('alasan_pengajuan_dana')
                    ->label('Alasan Pengajuan Dana')
                    ->rows(3)
                    ->columnSpanFull(),
                FileUpload::make('file_proposal')
                    ->label('File Proposal')
                    ->disk('private')
                    ->directory('proposal')
                    ->acceptedFileTypes([
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    ])
                    ->maxSize(20480)
                    ->downloadable()
                    ->openable()
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'Draft' => 'Draft',
                        'Diajukan' => 'Diajukan',
                        'Dalam Review' => 'Dalam Review',
                        'Revisi' => 'Revisi',
                        'Disetujui' => 'Disetujui',
                        'Ditolak' => 'Ditolak',
                        'Dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('Draft')
                    ->disabled(fn (): bool => ! auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']))
                    ->dehydrated(fn (): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']))
                    ->required(),
                TextInput::make('dana_disetujui')
                    ->label('Dana Disetujui')
                    ->prefix('Rp')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                TextInput::make('revisi_ke')
                    ->label('Revisi Ke')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false),
                Textarea::make('catatan_reviewer')
                    ->label('Catatan Reviewer')
                    ->disabled(fn (): bool => ! auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']))
                    ->dehydrated(fn (): bool => auth()->user()?->hasAnyRole(['super_admin', 'kemahasiswaan', 'lkpka', 'mpm']))
                    ->columnSpanFull(),
            ]);
    }
}
