<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasOrmawaStructureAccess;
use App\Filament\Resources\OrmawaMemberResource\Pages\CreateOrmawaMember;
use App\Filament\Resources\OrmawaMemberResource\Pages\EditOrmawaMember;
use App\Filament\Resources\OrmawaMemberResource\Pages\ListOrmawaMembers;
use App\Filament\Resources\OrmawaMemberResource\Pages\ViewOrmawaMember;
use App\Models\Ormawa;
use App\Models\OrmawaDivision;
use App\Models\OrmawaMember;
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
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrmawaMemberResource extends Resource
{
    use HasOrmawaStructureAccess;

    protected static ?string $model = OrmawaMember::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $navigationLabel = 'Pengurus ORMAWA';

    protected static ?string $modelLabel = 'Pengurus ORMAWA';

    protected static ?string $pluralModelLabel = 'Pengurus ORMAWA';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 4;

    protected static ?string $slug = 'ormawa-members';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()->with(['ormawa', 'division']);
        $user = auth()->user();

        if ($user?->isAdminOrmawa()) {
            return $query->where('ormawa_id', $user->ormawa_id);
        }

        return $user?->hasAnyRole(['super_admin', 'mpm', 'bem', 'lkpka', 'kemahasiswaan'])
            ? $query
            : $query->whereRaw('1 = 0');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('ormawa_id')->label('ORMAWA')
                ->options(fn (): array => Ormawa::query()->orderBy('nama')->pluck('nama', 'id')->all())
                ->default(fn (): ?int => auth()->user()?->isAdminOrmawa() ? auth()->user()->ormawa_id : null)
                ->visible(fn (): bool => auth()->user()?->isSuperAdmin() ?? false)
                ->live()
                ->required(),
            Select::make('division_id')->label('Divisi/Kementerian/Komisi')
                ->options(fn (Get $get): array => OrmawaDivision::query()
                    ->where('ormawa_id', auth()->user()?->isAdminOrmawa() ? auth()->user()->ormawa_id : $get('ormawa_id'))
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->pluck('name', 'id')
                    ->all())
                ->searchable()
                ->preload(),
            TextInput::make('name')->label('Nama')->required()->maxLength(255),
            TextInput::make('nim')->label('NIM')->maxLength(50),
            TextInput::make('position')->label('Jabatan')->required()->maxLength(255),
            TextInput::make('period')->label('Periode')->maxLength(100),
            FileUpload::make('photo')->label('Foto Pengurus')->disk('public')->directory('ormawa-members')->image()->maxSize(2048)->openable(),
            Textarea::make('bio')->label('Bio Singkat')->rows(3)->columnSpanFull(),
            TextInput::make('instagram')->maxLength(255),
            TextInput::make('email')->email()->maxLength(255),
            TextInput::make('phone')->label('Telepon')->maxLength(50),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)->minValue(0),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('photo')->label('Foto')->disk('public')->circular()->defaultImageUrl(url('/images/avatar-fallback.png')),
            TextColumn::make('name')->label('Nama')->searchable()->sortable(),
            TextColumn::make('position')->label('Jabatan')->searchable(),
            TextColumn::make('division.name')->label('Divisi')->placeholder('Pimpinan Inti'),
            TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable()->sortable(),
            TextColumn::make('period')->label('Periode')->placeholder('-'),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])->filters([
            SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
            SelectFilter::make('division_id')->label('Divisi')->options(fn (): array => OrmawaDivision::query()->pluck('name', 'id')->all()),
            TernaryFilter::make('is_active')->label('Status Aktif'),
        ])->recordActions([
            ViewAction::make(),
            EditAction::make()->visible(fn (OrmawaMember $record): bool => static::canEdit($record)),
            DeleteAction::make()->visible(fn (OrmawaMember $record): bool => static::canDelete($record)),
        ])->toolbarActions([
            BulkActionGroup::make([DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny())]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrmawaMembers::route('/'),
            'create' => CreateOrmawaMember::route('/create'),
            'view' => ViewOrmawaMember::route('/{record}'),
            'edit' => EditOrmawaMember::route('/{record}/edit'),
        ];
    }
}
