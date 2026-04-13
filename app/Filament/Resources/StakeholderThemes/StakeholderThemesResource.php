<?php

namespace App\Filament\Resources\StakeholderThemes;

use App\Filament\Resources\StakeholderThemes\Pages\CreateStakeholderThemes;
use App\Filament\Resources\StakeholderThemes\Pages\EditStakeholderThemes;
use App\Filament\Resources\StakeholderThemes\Pages\ListStakeholderThemes;
use App\Filament\Resources\StakeholderThemes\Schemas\StakeholderThemesForm;
use App\Filament\Resources\StakeholderThemes\Tables\StakeholderThemesTable;
use App\Models\StakeholderThemes;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StakeholderThemesResource extends Resource
{
    protected static ?string $model = StakeholderThemes::class;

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
        return StakeholderThemesForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StakeholderThemesTable::configure($table);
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
            'index' => ListStakeholderThemes::route('/'),
            'create' => CreateStakeholderThemes::route('/create'),
            'edit' => EditStakeholderThemes::route('/{record}/edit'),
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
