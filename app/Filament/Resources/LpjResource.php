<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\LpjResource\Pages\CreateLpj;
use App\Filament\Resources\LpjResource\Pages\EditLpj;
use App\Filament\Resources\LpjResource\Pages\ListLpjs;
use App\Filament\Resources\LpjResource\Pages\ViewLpj;
use App\Filament\Support\SimOrmawaOptions;
use App\Models\Lpj;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use App\Models\Proposal;
use App\Models\Rab;
use App\Traits\HasOrmawaScopeQuery;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class LpjResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Lpj::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'LPJ';

    protected static ?string $modelLabel = 'LPJ';

    protected static ?string $pluralModelLabel = 'LPJ';

    protected static string|\UnitEnum|null $navigationGroup = 'Program & Dokumen';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'lpjs';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['ormawa', 'programKerja', 'proposal', 'rab']);
        $user = auth()->user();

        return $user ? static::scopeEloquentBuilderToUser($query, $user) : $query->whereRaw('1 = 0');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('program_kerja_id')
                ->label('Program Kerja')
                ->options(fn (): array => ProgramKerja::query()
                    ->when(auth()->user()?->isAdminOrmawa(), fn (Builder $query) => $query->where('ormawa_id', auth()->user()?->ormawa_id))
                    ->pluck('nama_program', 'id')
                    ->all())
                ->live()
                ->searchable()
                ->preload()
                ->required(),
            Select::make('proposal_id')
                ->label('Proposal')
                ->options(fn (Get $get): array => Proposal::query()
                    ->when($get('program_kerja_id'), fn (Builder $query, int $programKerjaId) => $query->where('program_kerja_id', $programKerjaId))
                    ->when(auth()->user()?->isAdminOrmawa(), fn (Builder $query) => $query->where('ormawa_id', auth()->user()?->ormawa_id))
                    ->pluck('judul', 'id')
                    ->all())
                ->searchable()
                ->preload(),
            Select::make('rab_id')
                ->label('RAB')
                ->options(fn (Get $get): array => Rab::query()
                    ->when($get('program_kerja_id'), fn (Builder $query, int $programKerjaId) => $query->where('program_kerja_id', $programKerjaId))
                    ->when($get('proposal_id'), fn (Builder $query, int $proposalId) => $query->where('proposal_id', $proposalId))
                    ->when(auth()->user()?->isAdminOrmawa(), fn (Builder $query) => $query->where('ormawa_id', auth()->user()?->ormawa_id))
                    ->pluck('judul', 'id')
                    ->all())
                ->searchable()
                ->preload(),
            Select::make('ormawa_id')
                ->label('ORMAWA')
                ->options(fn (): array => Ormawa::query()
                    ->when(auth()->user()?->isAdminOrmawa(), fn (Builder $query) => $query->whereKey(auth()->user()?->ormawa_id))
                    ->pluck('nama', 'id')
                    ->all())
                ->default(fn (): ?int => auth()->user()?->isAdminOrmawa() ? auth()->user()->ormawa_id : null)
                ->disabled(fn (): bool => auth()->user()?->isAdminOrmawa() ?? false)
                ->dehydrated()
                ->searchable()
                ->preload()
                ->required(),
            TextInput::make('nomor_lpj')->label('Nomor LPJ')->disabled()->dehydrated(false),
            TextInput::make('judul')->required()->maxLength(255),
            Textarea::make('ringkasan_kegiatan')->rows(4)->columnSpanFull(),
            TextInput::make('jumlah_peserta')->numeric()->minValue(0),
            TextInput::make('realisasi_anggaran')->prefix('Rp')->numeric()->minValue(0),
            Textarea::make('kendala')->rows(3)->columnSpanFull(),
            Textarea::make('evaluasi')->rows(3)->columnSpanFull(),
            FileUpload::make('file_lpj')
                ->label('File LPJ')
                ->disk('private')
                ->directory('lpj')
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                ])
                ->downloadable()
                ->openable(),
            FileUpload::make('file_bukti_pengeluaran')
                ->label('Bukti Pengeluaran')
                ->disk('private')
                ->directory('bukti')
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                ->downloadable()
                ->openable(),
            Select::make('status')
                ->options(SimOrmawaOptions::lpjStatus())
                ->default('Belum Upload')
                ->disabled(fn (): bool => ! static::isReviewer())
                ->dehydrated()
                ->required(),
            Textarea::make('catatan_reviewer')
                ->label('Catatan Reviewer')
                ->visible(fn (): bool => static::isReviewer() || filled(request()->route('record')))
                ->disabled(fn (): bool => ! static::isReviewer())
                ->dehydrated(fn (): bool => static::isReviewer())
                ->columnSpanFull(),
            Repeater::make('dokumentasis')
                ->label('Dokumentasi')
                ->relationship('dokumentasis')
                ->schema([
                    FileUpload::make('file')
                        ->disk('public')
                        ->directory('dokumentasi')
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                        ->downloadable()
                        ->openable()
                        ->required(),
                    TextInput::make('caption')->maxLength(255),
                ])
                ->columns(2)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_lpj')->label('Nomor')->searchable(),
                TextColumn::make('judul')->searchable()->limit(35),
                TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable(),
                TextColumn::make('jumlah_peserta')->numeric()->sortable(),
                TextColumn::make('realisasi_anggaran')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')->badge()->color(fn (?string $state): string => SimOrmawaOptions::statusColor($state)),
            ])
            ->filters([
                SelectFilter::make('status')->options(SimOrmawaOptions::lpjStatus()),
                SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Lpj $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (Lpj $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    protected static function editAllRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLpjs::route('/'),
            'create' => CreateLpj::route('/create'),
            'view' => ViewLpj::route('/{record}'),
            'edit' => EditLpj::route('/{record}/edit'),
        ];
    }
}
