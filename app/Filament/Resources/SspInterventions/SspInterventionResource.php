<?php

namespace App\Filament\Resources\SspInterventions;

use App\Filament\Resources\SspInterventions\Pages\CreateSspIntervention;
use App\Filament\Resources\SspInterventions\Pages\EditSspIntervention;
use App\Filament\Resources\SspInterventions\Pages\ListSspInterventions;
use App\Filament\Resources\SspInterventions\Schemas\SspInterventionForm;
use App\Filament\Resources\SspInterventions\Tables\SspInterventionsTable;
use App\Models\SspIntervention;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SspInterventionResource extends Resource
{
    protected static ?string $model = SspIntervention::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';
    protected static ?string $navigationLabel = 'SSP Interventions';

    public static function getNavigationGroup(): ?string
    {
        return __('All SSP');
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return SspInterventionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SspInterventionsTable::configure($table);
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
            'index' => ListSspInterventions::route('/'),
            'create' => CreateSspIntervention::route('/create'),
            'edit' => EditSspIntervention::route('/{record}/edit'),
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
