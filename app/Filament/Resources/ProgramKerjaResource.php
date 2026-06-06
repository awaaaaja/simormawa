<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\ProgramKerjaResource\Pages\CreateProgramKerja;
use App\Filament\Resources\ProgramKerjaResource\Pages\EditProgramKerja;
use App\Filament\Resources\ProgramKerjaResource\Pages\ListProgramKerjas;
use App\Filament\Resources\ProgramKerjaResource\Pages\ViewProgramKerja;
use App\Filament\Resources\Proposals\ProposalResource;
use App\Filament\Support\SimOrmawaOptions;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use App\Traits\HasOrmawaScopeQuery;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProgramKerjaResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = ProgramKerja::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Program Kerja';

    protected static ?string $modelLabel = 'Program Kerja';

    protected static ?string $pluralModelLabel = 'Program Kerja';

    protected static string|\UnitEnum|null $navigationGroup = 'Program & Dokumen';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'program-kerjas';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with('ormawa');
        $user = auth()->user();

        return $user ? static::scopeEloquentBuilderToUser($query, $user) : $query->whereRaw('1 = 0');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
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
            TextInput::make('nama_program')
                ->required()
                ->maxLength(255),
            Textarea::make('deskripsi')
                ->rows(3)
                ->columnSpanFull(),
            Textarea::make('tujuan')
                ->rows(3)
                ->columnSpanFull(),
            TextInput::make('penanggung_jawab')
                ->maxLength(255),
            DatePicker::make('tanggal_mulai'),
            DatePicker::make('tanggal_selesai'),
            TextInput::make('lokasi')
                ->maxLength(255),
            TextInput::make('target_peserta')
                ->numeric()
                ->minValue(0),
            TextInput::make('estimasi_anggaran')
                ->label('Estimasi Anggaran')
                ->prefix('Rp')
                ->numeric()
                ->minValue(0),
            Select::make('status')
                ->options(SimOrmawaOptions::programKerjaStatus())
                ->default('Draft')
                ->required(),
            TextInput::make('periode')
                ->maxLength(255),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_program')->searchable()->sortable(),
                TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable()->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (?string $state): string => SimOrmawaOptions::statusColor($state)),
                TextColumn::make('tanggal_mulai')->date()->sortable(),
                TextColumn::make('estimasi_anggaran')->label('Estimasi')->money('IDR', locale: 'id')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(SimOrmawaOptions::programKerjaStatus()),
                SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
                SelectFilter::make('periode')->options(fn (): array => ProgramKerja::query()->whereNotNull('periode')->distinct()->pluck('periode', 'periode')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('buatProposal')
                    ->label('Buat Proposal')
                    ->icon(Heroicon::OutlinedRectangleStack)
                    ->url(fn (ProgramKerja $record): string => ProposalResource::getUrl('create', ['program_kerja_id' => $record->id]))
                    ->visible(fn (ProgramKerja $record): bool => auth()->user()?->isSuperAdmin()
                        || (auth()->user()?->isAdminOrmawa() && (int) $record->ormawa_id === (int) auth()->user()?->ormawa_id)),
                EditAction::make()->visible(fn (ProgramKerja $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (ProgramKerja $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProgramKerjas::route('/'),
            'create' => CreateProgramKerja::route('/create'),
            'view' => ViewProgramKerja::route('/{record}'),
            'edit' => EditProgramKerja::route('/{record}/edit'),
        ];
    }
}
