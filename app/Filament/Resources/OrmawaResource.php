<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\OrmawaResource\Pages\CreateOrmawa;
use App\Filament\Resources\OrmawaResource\Pages\EditOrmawa;
use App\Filament\Resources\OrmawaResource\Pages\ListOrmawas;
use App\Filament\Resources\OrmawaResource\Pages\ViewOrmawa;
use App\Filament\Support\SimOrmawaOptions;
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
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OrmawaResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Ormawa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'ORMAWA';

    protected static ?string $modelLabel = 'ORMAWA';

    protected static ?string $pluralModelLabel = 'ORMAWA';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'ormawas';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        return $user ? static::scopeOrmawaRecordToUser($query, $user) : $query->whereRaw('1 = 0');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state)))
                ->maxLength(255),
            TextInput::make('slug')
                ->disabled()
                ->dehydrated(false)
                ->maxLength(255),
            Select::make('jenis_ormawa')
                ->label('Jenis ORMAWA')
                ->options(SimOrmawaOptions::jenisOrmawa())
                ->live()
                ->required(),
            TextInput::make('fakultas')
                ->maxLength(255),
            TextInput::make('program_studi')
                ->label('Program Studi')
                ->visible(fn (Get $get): bool => $get('jenis_ormawa') === 'HIMA/HMPS')
                ->maxLength(255),
            FileUpload::make('logo')
                ->disk('public')
                ->directory('logos')
                ->image()
                ->downloadable()
                ->openable(),
            Textarea::make('deskripsi')
                ->rows(4)
                ->columnSpanFull(),
            Textarea::make('visi')
                ->rows(3)
                ->columnSpanFull(),
            Textarea::make('misi')
                ->rows(3)
                ->columnSpanFull(),
            TextInput::make('ketua')
                ->maxLength(255),
            TextInput::make('kontak')
                ->maxLength(255),
            TextInput::make('email')
                ->email()
                ->maxLength(255),
            TextInput::make('instagram')
                ->maxLength(255),
            TextInput::make('periode')
                ->maxLength(255),
            FileUpload::make('sk_kepengurusan')
                ->label('SK Kepengurusan')
                ->disk('public')
                ->directory('sk')
                ->downloadable()
                ->openable(),
            Toggle::make('status')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('jenis_ormawa')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'UKM' ? 'success' : 'info')
                    ->searchable(),
                TextColumn::make('ketua')
                    ->placeholder('-')
                    ->searchable(),
                IconColumn::make('status')
                    ->boolean(),
                TextColumn::make('periode')
                    ->placeholder('-')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('jenis_ormawa')
                    ->label('Jenis ORMAWA')
                    ->options(SimOrmawaOptions::jenisOrmawa()),
                TernaryFilter::make('status'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                    ->visible(fn (Ormawa $record): bool => static::canEdit($record)),
                DeleteAction::make()
                    ->visible(fn (Ormawa $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        if ($user?->isSuperAdmin()) {
            return true;
        }

        return $user?->isAdminOrmawa()
            && (int) $record->id === (int) $user->ormawa_id;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrmawas::route('/'),
            'create' => CreateOrmawa::route('/create'),
            'view' => ViewOrmawa::route('/{record}'),
            'edit' => EditOrmawa::route('/{record}/edit'),
        ];
    }
}
