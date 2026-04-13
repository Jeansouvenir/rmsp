<?php

namespace App\Filament\Resources\StakeholderTypes;

use App\Filament\Resources\StakeholderTypes\Pages\CreateStakeholderTypes;
use App\Filament\Resources\StakeholderTypes\Pages\EditStakeholderTypes;
use App\Filament\Resources\StakeholderTypes\Pages\ListStakeholderTypes;
use App\Filament\Resources\StakeholderTypes\Schemas\StakeholderTypesForm;
use App\Filament\Resources\StakeholderTypes\Tables\StakeholderTypesTable;
use App\Models\StakeholderTypes;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StakeholderTypesResource extends Resource
{
    protected static ?string $model = StakeholderTypes::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Stakeholders');
    }

    public static function form(Schema $schema): Schema
    {
        return StakeholderTypesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StakeholderTypesTable::configure($table);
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
            'index' => ListStakeholderTypes::route('/'),
            'create' => CreateStakeholderTypes::route('/create'),
            'edit' => EditStakeholderTypes::route('/{record}/edit'),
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
