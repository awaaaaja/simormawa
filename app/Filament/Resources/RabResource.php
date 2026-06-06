<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\RabResource\Pages\CreateRab;
use App\Filament\Resources\RabResource\Pages\EditRab;
use App\Filament\Resources\RabResource\Pages\ListRabs;
use App\Filament\Resources\RabResource\Pages\ViewRab;
use App\Filament\Support\SimOrmawaOptions;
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
use Filament\Forms\Components\Placeholder;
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

class RabResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Rab::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'RAB';

    protected static ?string $modelLabel = 'RAB';

    protected static ?string $pluralModelLabel = 'RAB';

    protected static string|\UnitEnum|null $navigationGroup = 'Program & Dokumen';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'rabs';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['ormawa', 'programKerja', 'proposal']);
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
            TextInput::make('nomor_rab')
                ->label('Nomor RAB')
                ->disabled()
                ->dehydrated(false),
            TextInput::make('judul')
                ->required()
                ->maxLength(255),
            TextInput::make('sumber_dana')
                ->maxLength(255),
            FileUpload::make('file_rab')
                ->label('File RAB')
                ->disk('private')
                ->directory('rab')
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->downloadable()
                ->openable(),
            Select::make('status')
                ->options(SimOrmawaOptions::rabStatus())
                ->default('Draft')
                ->disabled(fn (): bool => ! static::isReviewer())
                ->dehydrated()
                ->required(),
            Textarea::make('catatan_reviewer')
                ->label('Catatan Reviewer')
                ->visible(fn (): bool => static::isReviewer() || filled(request()->route('record')))
                ->disabled(fn (): bool => ! static::isReviewer())
                ->dehydrated(fn (): bool => static::isReviewer())
                ->columnSpanFull(),
            Repeater::make('items')
                ->label('Rincian Item RAB')
                ->relationship('items')
                ->schema([
                    TextInput::make('nama_item')->required()->maxLength(255),
                    TextInput::make('kategori')->maxLength(255),
                    TextInput::make('jumlah')->numeric()->minValue(0)->required(),
                    TextInput::make('satuan')->required()->maxLength(255),
                    TextInput::make('harga_satuan')->label('Harga Satuan')->prefix('Rp')->numeric()->minValue(0)->required(),
                    TextInput::make('keterangan')->maxLength(255),
                ])
                ->columns(3)
                ->defaultItems(1)
                ->columnSpanFull(),
            Placeholder::make('total_anggaran_preview')
                ->label('Total Anggaran')
                ->content(fn (Get $get): string => 'Rp '.number_format(collect($get('items') ?? [])->sum(
                    fn (array $item): float => (float) ($item['jumlah'] ?? 0) * (float) ($item['harga_satuan'] ?? 0)
                ), 0, ',', '.')),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nomor_rab')->label('Nomor')->searchable(),
                TextColumn::make('judul')->searchable()->limit(35),
                TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable(),
                TextColumn::make('total_anggaran')->label('Total Anggaran')->money('IDR', locale: 'id')->sortable(),
                TextColumn::make('status')->badge()->color(fn (?string $state): string => SimOrmawaOptions::statusColor($state)),
            ])
            ->filters([
                SelectFilter::make('status')->options(SimOrmawaOptions::rabStatus()),
                SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Rab $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (Rab $record): bool => static::canDelete($record)),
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
            'index' => ListRabs::route('/'),
            'create' => CreateRab::route('/create'),
            'view' => ViewRab::route('/{record}'),
            'edit' => EditRab::route('/{record}/edit'),
        ];
    }
}
