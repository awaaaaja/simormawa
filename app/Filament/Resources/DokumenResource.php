<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\DokumenResource\Pages\CreateDokumen;
use App\Filament\Resources\DokumenResource\Pages\EditDokumen;
use App\Filament\Resources\DokumenResource\Pages\ListDokumens;
use App\Filament\Resources\DokumenResource\Pages\ViewDokumen;
use App\Filament\Support\SimOrmawaOptions;
use App\Models\Dokumen;
use App\Models\Ormawa;
use App\Traits\HasOrmawaScopeQuery;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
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

class DokumenResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Dokumen::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Dokumen';

    protected static ?string $modelLabel = 'Dokumen';

    protected static ?string $pluralModelLabel = 'Dokumen';

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'dokumens';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['ormawa', 'uploader']);
        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->isAdminOrmawa()) {
            return $query->where('ormawa_id', $user->ormawa_id);
        }

        return $query;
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
                ->preload(),
            TextInput::make('judul')->required()->maxLength(255),
            TextInput::make('kategori')
                ->datalist(['SK', 'Template', 'Pedoman', 'Laporan Public', 'AD/ART', 'Notulen'])
                ->maxLength(255)
                ->required(),
            FileUpload::make('file')
                ->disk('public')
                ->directory('arsip')
                ->downloadable()
                ->openable(),
            Select::make('akses')
                ->options(SimOrmawaOptions::dokumenAkses())
                ->default('Public')
                ->required(),
            Textarea::make('deskripsi')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->searchable()->limit(40),
                TextColumn::make('kategori')->badge()->searchable(),
                TextColumn::make('akses')->badge()->color(fn (?string $state): string => $state === 'Public' ? 'success' : 'info'),
                TextColumn::make('ormawa.nama')->label('ORMAWA')->placeholder('-')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('akses')->options(SimOrmawaOptions::dokumenAkses()),
                SelectFilter::make('kategori')->options(fn (): array => Dokumen::query()->whereNotNull('kategori')->distinct()->pluck('kategori', 'kategori')->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Dokumen $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (Dokumen $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    protected static function createRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'admin_ormawa'];
    }

    protected static function editAllRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDokumens::route('/'),
            'create' => CreateDokumen::route('/create'),
            'view' => ViewDokumen::route('/{record}'),
            'edit' => EditDokumen::route('/{record}/edit'),
        ];
    }
}
