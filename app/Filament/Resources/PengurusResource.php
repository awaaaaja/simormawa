<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Resources\PengurusResource\Pages\CreatePengurus;
use App\Filament\Resources\PengurusResource\Pages\EditPengurus;
use App\Filament\Resources\PengurusResource\Pages\ListPengurus;
use App\Filament\Resources\PengurusResource\Pages\ViewPengurus;
use App\Models\Ormawa;
use App\Models\Pengurus;
use App\Traits\HasOrmawaScopeQuery;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PengurusResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Pengurus::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Pengurus';

    protected static ?string $modelLabel = 'Pengurus';

    protected static ?string $pluralModelLabel = 'Pengurus';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'pengurus';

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
            TextInput::make('nama')
                ->required()
                ->maxLength(255),
            TextInput::make('nim')
                ->label('NIM')
                ->maxLength(255),
            TextInput::make('prodi')
                ->label('Prodi')
                ->maxLength(255),
            TextInput::make('fakultas')
                ->maxLength(255),
            TextInput::make('jabatan')
                ->required()
                ->maxLength(255),
            TextInput::make('divisi')
                ->maxLength(255),
            FileUpload::make('foto')
                ->disk('public')
                ->directory('foto-pengurus')
                ->image()
                ->downloadable()
                ->openable(),
            TextInput::make('kontak')
                ->maxLength(255),
            TextInput::make('periode')
                ->maxLength(255),
            Toggle::make('status')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->searchable()->sortable(),
                TextColumn::make('jabatan')->searchable()->sortable(),
                TextColumn::make('divisi')->placeholder('-')->searchable(),
                TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable()->sortable(),
                IconColumn::make('status')->boolean(),
            ])
            ->filters([
                SelectFilter::make('ormawa_id')
                    ->label('ORMAWA')
                    ->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
                SelectFilter::make('jabatan')
                    ->options(fn (): array => Pengurus::query()->whereNotNull('jabatan')->distinct()->pluck('jabatan', 'jabatan')->all()),
                TernaryFilter::make('status'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Pengurus $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (Pengurus $record): bool => static::canDelete($record)),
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
            'index' => ListPengurus::route('/'),
            'create' => CreatePengurus::route('/create'),
            'view' => ViewPengurus::route('/{record}'),
            'edit' => EditPengurus::route('/{record}/edit'),
        ];
    }
}
