<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AspirasiResource\Pages\CreateAspirasi;
use App\Filament\Resources\AspirasiResource\Pages\EditAspirasi;
use App\Filament\Resources\AspirasiResource\Pages\ListAspirasies;
use App\Filament\Resources\AspirasiResource\Pages\ViewAspirasi;
use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Support\SimOrmawaOptions;
use App\Models\Aspirasi;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AspirasiResource extends Resource
{
    use HasOrmawaScopeQuery;
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Aspirasi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Aspirasi';

    protected static ?string $modelLabel = 'Aspirasi';

    protected static ?string $pluralModelLabel = 'Aspirasi';

    protected static string|\UnitEnum|null $navigationGroup = 'Monitoring';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'aspirasies';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Toggle::make('is_anonim')
                ->label('Anonim')
                ->live()
                ->default(false),
            TextInput::make('nama')
                ->visible(fn (Get $get): bool => ! (bool) $get('is_anonim'))
                ->maxLength(255),
            TextInput::make('nim')
                ->label('NIM')
                ->visible(fn (Get $get): bool => ! (bool) $get('is_anonim'))
                ->maxLength(255),
            TextInput::make('prodi')
                ->visible(fn (Get $get): bool => ! (bool) $get('is_anonim'))
                ->maxLength(255),
            Select::make('kategori')
                ->options(SimOrmawaOptions::aspirasiKategori())
                ->required(),
            TextInput::make('judul')
                ->required()
                ->maxLength(255),
            Textarea::make('isi')
                ->rows(6)
                ->required()
                ->columnSpanFull(),
            FileUpload::make('lampiran')
                ->disk('public')
                ->directory('aspirasi')
                ->downloadable()
                ->openable(),
            Select::make('status')
                ->options(SimOrmawaOptions::aspirasiStatus())
                ->default('Masuk')
                ->disabled(fn (): bool => ! static::isReviewer())
                ->dehydrated()
                ->required(),
            Textarea::make('tanggapan')
                ->label('Tanggapan')
                ->disabled(fn (): bool => ! static::isReviewer())
                ->dehydrated(fn (): bool => static::isReviewer())
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_tampil')->label('Nama')->searchable(['nama']),
                TextColumn::make('kategori')->badge()->color('info'),
                TextColumn::make('judul')->searchable()->limit(45),
                TextColumn::make('status')->badge()->color(fn (?string $state): string => SimOrmawaOptions::statusColor($state)),
                TextColumn::make('created_at')->label('Tanggal')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(SimOrmawaOptions::aspirasiStatus()),
                SelectFilter::make('kategori')->options(SimOrmawaOptions::aspirasiKategori()),
                TernaryFilter::make('is_anonim')->label('Anonim'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Aspirasi $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (Aspirasi $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    protected static function viewAnyRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm', 'bem'];
    }

    protected static function createRoles(): array
    {
        return ['super_admin'];
    }

    protected static function editAllRoles(): array
    {
        return ['super_admin', 'kemahasiswaan', 'lkpka', 'mpm'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAspirasies::route('/'),
            'create' => CreateAspirasi::route('/create'),
            'view' => ViewAspirasi::route('/{record}'),
            'edit' => EditAspirasi::route('/{record}/edit'),
        ];
    }
}
