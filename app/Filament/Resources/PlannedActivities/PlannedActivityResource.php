<?php

namespace App\Filament\Resources\PlannedActivities;

use App\Filament\Resources\PlannedActivities\Pages\CreatePlannedActivity;
use App\Filament\Resources\PlannedActivities\Pages\EditPlannedActivity;
use App\Filament\Resources\PlannedActivities\Pages\ListPlannedActivities;
use App\Filament\Resources\PlannedActivities\Schemas\PlannedActivityForm;
use App\Filament\Resources\PlannedActivities\Tables\PlannedActivitiesTable;
use App\Filament\Resources\PlannedActivities\Widgets\PlannedActivitiesOverview;
use App\Models\PlannedActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlannedActivityResource extends Resource
{
    protected static ?string $model = PlannedActivity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';
    public static function getWidgets(): array
    {
        return [
            PlannedActivitiesOverview::class,
        ];
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return PlannedActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PlannedActivitiesTable::configure($table);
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
            'index' => ListPlannedActivities::route('/'),
            'create' => CreatePlannedActivity::route('/create'),
            'edit' => EditPlannedActivity::route('/{record}/edit'),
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
