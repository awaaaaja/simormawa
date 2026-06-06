<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Concerns\HasOrmawaStructureAccess;
use App\Filament\Resources\OrmawaProgramResource\Pages\CreateOrmawaProgram;
use App\Filament\Resources\OrmawaProgramResource\Pages\EditOrmawaProgram;
use App\Filament\Resources\OrmawaProgramResource\Pages\ListOrmawaPrograms;
use App\Filament\Resources\OrmawaProgramResource\Pages\ViewOrmawaProgram;
use App\Models\Ormawa;
use App\Models\OrmawaDivision;
use App\Models\OrmawaProgram;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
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

class OrmawaProgramResource extends Resource
{
    use HasOrmawaStructureAccess;

    protected static ?string $model = OrmawaProgram::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $navigationLabel = 'Program Unggulan';

    protected static ?string $modelLabel = 'Program ORMAWA';

    protected static ?string $pluralModelLabel = 'Program ORMAWA';

    protected static string|\UnitEnum|null $navigationGroup = 'Program & Dokumen';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'ormawa-programs';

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
                ->searchable()->preload(),
            TextInput::make('name')->label('Nama Program')->required()->maxLength(255),
            Textarea::make('description')->label('Deskripsi')->required()->rows(4)->columnSpanFull(),
            Select::make('category')->label('Kategori')->options([
                'unggulan' => 'Unggulan', 'rutin' => 'Rutin', 'insidental' => 'Insidental', 'kolaborasi' => 'Kolaborasi',
            ])->required(),
            Select::make('status')->options([
                'planned' => 'Direncanakan', 'ongoing' => 'Berjalan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
            ])->default('planned')->required(),
            TextInput::make('period')->label('Periode')->maxLength(100),
            DatePicker::make('start_date')->label('Tanggal Mulai'),
            DatePicker::make('end_date')->label('Tanggal Selesai')->afterOrEqual('start_date'),
            FileUpload::make('cover_image')->label('Sampul Program')->disk('public')->directory('ormawa-programs')->image()->maxSize(4096)->openable(),
            Toggle::make('is_featured')->label('Tampilkan sebagai Program Unggulan')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('cover_image')->label('Sampul')->disk('public')->square(),
            TextColumn::make('name')->label('Nama Program')->searchable()->sortable(),
            TextColumn::make('ormawa.nama')->label('ORMAWA')->searchable(),
            TextColumn::make('division.name')->label('Divisi')->placeholder('-'),
            TextColumn::make('category')->label('Kategori')->badge(),
            TextColumn::make('status')->badge()->color(fn (string $state): string => match ($state) {
                'ongoing' => 'info', 'completed' => 'success', 'cancelled' => 'danger', default => 'gray',
            }),
            IconColumn::make('is_featured')->label('Unggulan')->boolean(),
        ])->filters([
            SelectFilter::make('ormawa_id')->label('ORMAWA')->options(fn (): array => Ormawa::query()->pluck('nama', 'id')->all()),
            SelectFilter::make('category')->options(['unggulan' => 'Unggulan', 'rutin' => 'Rutin', 'insidental' => 'Insidental', 'kolaborasi' => 'Kolaborasi']),
            SelectFilter::make('status')->options(['planned' => 'Direncanakan', 'ongoing' => 'Berjalan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan']),
            TernaryFilter::make('is_featured')->label('Program Unggulan'),
        ])->recordActions([
            ViewAction::make(),
            EditAction::make()->visible(fn (OrmawaProgram $record): bool => static::canEdit($record)),
            DeleteAction::make()->visible(fn (OrmawaProgram $record): bool => static::canDelete($record)),
        ])->toolbarActions([
            BulkActionGroup::make([DeleteBulkAction::make()->visible(fn (): bool => static::canDeleteAny())]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrmawaPrograms::route('/'),
            'create' => CreateOrmawaProgram::route('/create'),
            'view' => ViewOrmawaProgram::route('/{record}'),
            'edit' => EditOrmawaProgram::route('/{record}/edit'),
        ];
    }
}
