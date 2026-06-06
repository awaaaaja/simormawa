<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasOrmawaStructureAccess;
use App\Filament\Resources\OrmawaDivisionResource\Pages\CreateOrmawaDivision;
use App\Filament\Resources\OrmawaDivisionResource\Pages\EditOrmawaDivision;
use App\Filament\Resources\OrmawaDivisionResource\Pages\ListOrmawaDivisions;
use App\Filament\Resources\OrmawaDivisionResource\Pages\ViewOrmawaDivision;
use App\Models\Ormawa;
use App\Models\OrmawaDivision;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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

class OrmawaDivisionResource extends Resource
{
    use HasOrmawaStructureAccess;

    protected static ?string $model = OrmawaDivision::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static ?string $navigationLabel = 'Divisi ORMAWA';

    protected static ?string $modelLabel = 'Divisi ORMAWA';

    protected static ?string $pluralModelLabel = 'Divisi ORMAWA';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'ormawa-divisions';

    public static function getEloquentQuery(): Builder
    {
        return static::scopeStructureQuery(parent::getEloquentQuery()->with('ormawa'));
    }

    private static function scopeStructureQuery(Builder $query): Builder
    {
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
                ->required(),
            TextInput::make('name')->label('Nama Divisi/Kementerian/Komisi')->required()->maxLength(255),
            TextInput::make('type')->label('Jenis Unit')->datalist(['Divisi', 'Kementerian', 'Departemen', 'Bidang', 'Biro', 'Komisi'])->maxLength(100),
            Textarea::make('description')->label('Deskripsi')->rows(3)->columnSpanFull(),
            Textarea::make('main_tasks')->label('Tugas Utama')->rows(4)->columnSpanFull(),
            Textarea::make('featured_programs')->label('Program Unggulan')->rows(3)->columnSpanFull(),
            TextInput::make('sort_order')->label('Urutan')->numeric()->default(0)->minValue(0),
            Toggle::make('is_active')->label('Aktif')->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Nama Unit')->searchable()->sortable(),
            TextColumn::make('type')->label('Jenis')->badge()->placeholder('-'),
            TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable()->sortable(),
            TextColumn::make('members_count')->counts('members')->label('Pengurus'),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])->filters([
            SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
            TernaryFilter::make('is_active')->label('Status Aktif'),
        ])->recordActions([
            ViewAction::make(),
            EditAction::make()->visible(fn (OrmawaDivision $record): bool => static::canEdit($record)),
            DeleteAction::make()->visible(fn (OrmawaDivision $record): bool => static::canDelete($record)),
        ])->toolbarActions([
            BulkActionGroup::make([DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny())]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrmawaDivisions::route('/'),
            'create' => CreateOrmawaDivision::route('/create'),
            'view' => ViewOrmawaDivision::route('/{record}'),
            'edit' => EditOrmawaDivision::route('/{record}/edit'),
        ];
    }
}
