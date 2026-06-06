<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BeritaResource\Pages\CreateBerita;
use App\Filament\Resources\BeritaResource\Pages\EditBerita;
use App\Filament\Resources\BeritaResource\Pages\ListBeritas;
use App\Filament\Resources\BeritaResource\Pages\ViewBerita;
use App\Filament\Resources\Concerns\HasSimOrmawaResourceAccess;
use App\Filament\Support\SimOrmawaOptions;
use App\Models\Berita;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class BeritaResource extends Resource
{
    use HasSimOrmawaResourceAccess;

    protected static ?string $model = Berita::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Berita';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $pluralModelLabel = 'Berita';

    protected static string|\UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'beritas';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('penulis');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')
                ->required()
                ->live(onBlur: true)
                ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state)))
                ->maxLength(255),
            TextInput::make('slug')
                ->disabled()
                ->dehydrated(false)
                ->maxLength(255),
            FileUpload::make('gambar')
                ->disk('public')
                ->directory('berita')
                ->image()
                ->downloadable()
                ->openable(),
            Select::make('kategori')
                ->options(SimOrmawaOptions::beritaKategori())
                ->required(),
            RichEditor::make('isi')
                ->required()
                ->columnSpanFull(),
            Select::make('status')
                ->options([
                    'Draft' => 'Draft',
                    'Publikasi' => 'Publikasi',
                ])
                ->default('Draft')
                ->required(),
            DateTimePicker::make('published_at')
                ->label('Published At'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('judul')->searchable()->limit(45),
                TextColumn::make('kategori')->badge()->searchable(),
                TextColumn::make('status')->badge()->color(fn (?string $state): string => SimOrmawaOptions::statusColor($state)),
                TextColumn::make('published_at')->dateTime()->sortable()->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')->options(['Draft' => 'Draft', 'Publikasi' => 'Publikasi']),
                SelectFilter::make('kategori')->options(SimOrmawaOptions::beritaKategori()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->visible(fn (Berita $record): bool => static::canEdit($record)),
                DeleteAction::make()->visible(fn (Berita $record): bool => static::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny()),
                ]),
            ]);
    }

    protected static function viewAnyRoles(): array
    {
        return ['super_admin', 'bem'];
    }

    protected static function createRoles(): array
    {
        return ['super_admin', 'bem'];
    }

    protected static function editAllRoles(): array
    {
        return ['super_admin', 'bem'];
    }

    protected static function deleteRoles(): array
    {
        return ['super_admin'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBeritas::route('/'),
            'create' => CreateBerita::route('/create'),
            'view' => ViewBerita::route('/{record}'),
            'edit' => EditBerita::route('/{record}/edit'),
        ];
    }
}
