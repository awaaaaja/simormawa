<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MyOrmawaProfileResource\Pages\EditMyOrmawaProfile;
use App\Filament\Resources\MyOrmawaProfileResource\Pages\ListMyOrmawaProfiles;
use App\Filament\Resources\MyOrmawaProfileResource\Pages\ViewMyOrmawaProfile;
use App\Models\Ormawa;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MyOrmawaProfileResource extends Resource
{
    protected static ?string $model = Ormawa::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'Profil ORMAWA Saya';

    protected static ?string $modelLabel = 'Profil ORMAWA';

    protected static ?string $pluralModelLabel = 'Profil ORMAWA';

    protected static string|\UnitEnum|null $navigationGroup = 'Master Data';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'my-ormawa-profile';

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user?->isAdminOrmawa()) {
            return $query->whereKey($user->ormawa_id);
        }

        return $user?->isSuperAdmin() ? $query : $query->whereRaw('1 = 0');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama ORMAWA')->disabled()->dehydrated(false),
            TextInput::make('type')->label('Jenis ORMAWA')->disabled()->dehydrated(false),
            FileUpload::make('logo')->label('Logo')->disk('public')->directory('logos')->image()->maxSize(2048)->openable(),
            FileUpload::make('banner')->label('Banner')->disk('public')->directory('ormawa-banners')->image()->maxSize(4096)->openable(),
            Textarea::make('short_description')->label('Deskripsi Singkat')->rows(3)->maxLength(500)->columnSpanFull(),
            Textarea::make('description')->label('Deskripsi Organisasi')->rows(5)->columnSpanFull(),
            Textarea::make('vision')->label('Visi')->rows(4)->columnSpanFull(),
            Textarea::make('mission')->label('Misi')->rows(5)->columnSpanFull(),
            Textarea::make('objectives')->label('Tujuan Organisasi')->rows(5)->columnSpanFull(),
            Textarea::make('address')->label('Alamat Sekretariat')->rows(3)->columnSpanFull(),
            TextInput::make('email')->email()->maxLength(255),
            TextInput::make('phone')->label('Nomor Telepon')->maxLength(50),
            TextInput::make('instagram')->maxLength(255),
            TextInput::make('website')->url()->maxLength(255),
            Toggle::make('is_active')->label('Aktif')->disabled(fn (): bool => ! (auth()->user()?->isSuperAdmin() ?? false))->dehydrated(fn (): bool => auth()->user()?->isSuperAdmin() ?? false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            ImageColumn::make('logo')->disk('public')->label('Logo')->square(),
            TextColumn::make('name')->label('Nama ORMAWA')->searchable(),
            TextColumn::make('type')->label('Jenis')->badge(),
            TextColumn::make('email')->placeholder('-'),
            TextColumn::make('instagram')->placeholder('-'),
            IconColumn::make('is_active')->label('Aktif')->boolean(),
        ])->recordActions([
            ViewAction::make(),
            EditAction::make()->visible(fn (Ormawa $record): bool => static::canEdit($record)),
        ]);
    }

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyRole(['super_admin', 'admin_ormawa']) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin()
            || ($user?->isAdminOrmawa() && (int) $user->ormawa_id === (int) $record->id);
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMyOrmawaProfiles::route('/'),
            'view' => ViewMyOrmawaProfile::route('/{record}'),
            'edit' => EditMyOrmawaProfile::route('/{record}/edit'),
        ];
    }
}
