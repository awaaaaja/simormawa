<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\KalenderKegiatanResource\Pages\CreateKalenderKegiatan;
use App\Filament\Resources\KalenderKegiatanResource\Pages\EditKalenderKegiatan;
use App\Filament\Resources\KalenderKegiatanResource\Pages\ListKalenderKegiatans;
use App\Filament\Resources\KalenderKegiatanResource\Pages\ViewKalenderKegiatan;
use App\Filament\Support\SimOrmawaOptions;
use App\Models\KalenderKegiatan;
use App\Models\Ormawa;
use App\Models\ProgramKerja;
use App\Traits\HasOrmawaScopeQuery;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KalenderKegiatanResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = KalenderKegiatan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Kalender';

    protected static ?string $modelLabel = 'Kalender Kegiatan';

    protected static ?string $pluralModelLabel = 'Kalender Kegiatan';

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'kalender-kegiatans';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['ormawa', 'programKerja']);
        $user = auth()->user();

        if ($user?->hasRole('bem')) {
            return $query;
        }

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
                ->live()
                ->searchable()
                ->preload(),
            Select::make('program_kerja_id')
                ->label('Program Kerja')
                ->options(fn (Get $get): array => ProgramKerja::query()
                    ->when($get('ormawa_id'), fn (Builder $query, int $ormawaId) => $query->where('ormawa_id', $ormawaId))
                    ->when(auth()->user()?->isAdminOrmawa(), fn (Builder $query) => $query->where('ormawa_id', auth()->user()?->ormawa_id))
                    ->pluck('nama_program', 'id')
                    ->all())
                ->searchable()
                ->preload(),
            TextInput::make('nama_kegiatan')->required()->maxLength(255),
            DatePicker::make('tanggal_mulai')->required(),
            DatePicker::make('tanggal_selesai'),
            TimePicker::make('jam_mulai'),
            TimePicker::make('jam_selesai'),
            TextInput::make('lokasi')->maxLength(255),
            Textarea::make('deskripsi')->rows(3)->columnSpanFull(),
            Select::make('status')
                ->options(SimOrmawaOptions::kalenderStatus())
                ->default('Direncanakan')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kegiatan')->searchable()->sortable(),
                TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable(),
                TextColumn::make('tanggal_mulai')->date()->sortable(),
                TextColumn::make('tanggal_selesai')->date()->placeholder('-'),
                TextColumn::make('status')->badge()->color(fn (?string $state): string => SimOrmawaOptions::statusColor($state)),
            ])
            ->filters([
                SelectFilter::make('status')->options(SimOrmawaOptions::kalenderStatus()),
                SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
                Filter::make('tanggal_mulai')
                    ->schema([
                        DatePicker::make('from')->label('Dari Tanggal'),
                        DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_mulai', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('tanggal_mulai', '<=', $date))),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (KalenderKegiatan $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (KalenderKegiatan $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    protected static function createRoles(): array
    {
        return ['super_admin', 'bem', 'admin_ormawa'];
    }

    protected static function viewAnyRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem', 'admin_ormawa'];
    }

    protected static function editAllRoles(): array
    {
        return ['super_admin', 'bem'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKalenderKegiatans::route('/'),
            'create' => CreateKalenderKegiatan::route('/create'),
            'view' => ViewKalenderKegiatan::route('/{record}'),
            'edit' => EditKalenderKegiatan::route('/{record}/edit'),
        ];
    }
}
