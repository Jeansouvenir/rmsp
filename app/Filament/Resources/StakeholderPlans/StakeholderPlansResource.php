<?php

namespace App\Filament\Resources\StakeholderPlans;

use App\Filament\Resources\StakeholderPlans\Pages\CreateStakeholderPlans;
use App\Filament\Resources\StakeholderPlans\Pages\EditStakeholderPlans;
use App\Filament\Resources\StakeholderPlans\Pages\ListStakeholderPlans;
use App\Filament\Resources\StakeholderPlans\Schemas\StakeholderPlansForm;
use App\Filament\Resources\StakeholderPlans\Tables\StakeholderPlansTable;
use App\Models\StakeholderPlans;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StakeholderPlansResource extends Resource
{
    protected static ?string $model = StakeholderPlans::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';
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
        return StakeholderPlansForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StakeholderPlansTable::configure($table);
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
            'index' => ListStakeholderPlans::route('/'),
            'create' => CreateStakeholderPlans::route('/create'),
            'edit' => EditStakeholderPlans::route('/{record}/edit'),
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
