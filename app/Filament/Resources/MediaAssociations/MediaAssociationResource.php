<?php

namespace App\Filament\Resources\MediaAssociations;

use App\Filament\Resources\MediaAssociations\Pages\CreateMediaAssociation;
use App\Filament\Resources\MediaAssociations\Pages\EditMediaAssociation;
use App\Filament\Resources\MediaAssociations\Pages\ListMediaAssociations;
use App\Filament\Resources\MediaAssociations\Schemas\MediaAssociationForm;
use App\Filament\Resources\MediaAssociations\Tables\MediaAssociationsTable;
use App\Models\MediaAssociation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MediaAssociationResource extends Resource
{
    protected static ?string $model = MediaAssociation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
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
        return MediaAssociationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MediaAssociationsTable::configure($table);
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
            'index' => ListMediaAssociations::route('/'),
            'create' => CreateMediaAssociation::route('/create'),
            'edit' => EditMediaAssociation::route('/{record}/edit'),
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
