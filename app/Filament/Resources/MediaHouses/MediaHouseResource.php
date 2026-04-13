<?php

namespace App\Filament\Resources\MediaHouses;

use App\Filament\Resources\MediaHouses\Pages\CreateMediaHouse;
use App\Filament\Resources\MediaHouses\Pages\EditMediaHouse;
use App\Filament\Resources\MediaHouses\Pages\ListMediaHouses;
use App\Filament\Resources\MediaHouses\Schemas\MediaHouseForm;
use App\Filament\Resources\MediaHouses\Tables\MediaHousesTable;
use App\Filament\Resources\MediaHouses\Widgets\MeadiahouseOverview;
use App\Models\MediaHouse;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MediaHouseResource extends Resource
{
    protected static ?string $model = MediaHouse::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getWidgets(): array
    {
        return [
            MeadiahouseOverview::class,
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Media');
    }

    public static function form(Schema $schema): Schema
    {
        return MediaHouseForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaHousesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMediaHouses::route('/'),
            'create' => CreateMediaHouse::route('/create'),
            'edit' => EditMediaHouse::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
