<?php

namespace App\Filament\Resources\SspIndicators;

use App\Filament\Resources\SspIndicators\Pages\CreateSspIndicator;
use App\Filament\Resources\SspIndicators\Pages\EditSspIndicator;
use App\Filament\Resources\SspIndicators\Pages\ListSspIndicators;
use App\Filament\Resources\SspIndicators\Schemas\SspIndicatorForm;
use App\Filament\Resources\SspIndicators\Tables\SspIndicatorsTable;
use App\Models\SspIndicator;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SspIndicatorResource extends Resource
{
    protected static ?string $model = SspIndicator::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    protected static ?string $navigationLabel = 'SSP Indicators';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationGroup(): ?string
    {
        return __('All SSP');
    }

    public static function form(Schema $schema): Schema
    {
        return SspIndicatorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SspIndicatorsTable::configure($table);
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
            'index' => ListSspIndicators::route('/'),
            'create' => CreateSspIndicator::route('/create'),
            'edit' => EditSspIndicator::route('/{record}/edit'),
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
