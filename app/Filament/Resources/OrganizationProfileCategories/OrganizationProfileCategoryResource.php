<?php

namespace App\Filament\Resources\OrganizationProfileCategories;

use App\Filament\Resources\OrganizationProfileCategories\Pages\CreateOrganizationProfileCategory;
use App\Filament\Resources\OrganizationProfileCategories\Pages\EditOrganizationProfileCategory;
use App\Filament\Resources\OrganizationProfileCategories\Pages\ListOrganizationProfileCategories;
use App\Filament\Resources\OrganizationProfileCategories\Schemas\OrganizationProfileCategoryForm;
use App\Filament\Resources\OrganizationProfileCategories\Tables\OrganizationProfileCategoriesTable;
use App\Models\OrganizationProfileCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrganizationProfileCategoryResource extends Resource
{
    protected static ?string $model = OrganizationProfileCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationGroup(): ?string
    {
        return __('Profiles');
    }

    public static function form(Schema $schema): Schema
    {
        return OrganizationProfileCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrganizationProfileCategoriesTable::configure($table);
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
            'index' => ListOrganizationProfileCategories::route('/'),
            'create' => CreateOrganizationProfileCategory::route('/create'),
            'edit' => EditOrganizationProfileCategory::route('/{record}/edit'),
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
