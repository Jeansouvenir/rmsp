<?php

namespace App\Filament\Resources\Stakeholders;

use App\Filament\Resources\Stakeholders\Pages\CreateStakeholder;
use App\Filament\Resources\Stakeholders\Pages\EditStakeholder;
use App\Filament\Resources\Stakeholders\Pages\ListStakeholders;
use App\Filament\Resources\Stakeholders\Schemas\StakeholderForm;
use App\Filament\Resources\Stakeholders\Tables\StakeholdersTable;
use App\Models\Stakeholder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StakeholderResource extends Resource
{
    protected static ?string $model = Stakeholder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingLibrary;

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
        return StakeholderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StakeholdersTable::configure($table);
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
            'index' => ListStakeholders::route('/'),
            'create' => CreateStakeholder::route('/create'),
            'edit' => EditStakeholder::route('/{record}/edit'),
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
