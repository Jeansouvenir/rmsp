<?php

namespace App\Filament\Resources\ActivityIndicators;

use App\Filament\Resources\ActivityIndicators\Pages\CreateActivityIndicator;
use App\Filament\Resources\ActivityIndicators\Pages\EditActivityIndicator;
use App\Filament\Resources\ActivityIndicators\Pages\ListActivityIndicators;
use App\Filament\Resources\ActivityIndicators\Schemas\ActivityIndicatorForm;
use App\Filament\Resources\ActivityIndicators\Tables\ActivityIndicatorsTable;
use App\Models\ActivityIndicator;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ActivityIndicatorResource extends Resource
{
    protected static ?string $model = ActivityIndicator::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationGroup(): ?string
    {
        return __('Indicators');
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return ActivityIndicatorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ActivityIndicatorsTable::configure($table);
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
            'index' => ListActivityIndicators::route('/'),
            'create' => CreateActivityIndicator::route('/create'),
            'edit' => EditActivityIndicator::route('/{record}/edit'),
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
