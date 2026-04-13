<?php

namespace App\Filament\Resources\DocumentRecordCategories;

use App\Filament\Resources\DocumentRecordCategories\Pages\CreateDocumentRecordCategory;
use App\Filament\Resources\DocumentRecordCategories\Pages\EditDocumentRecordCategory;
use App\Filament\Resources\DocumentRecordCategories\Pages\ListDocumentRecordCategories;
use App\Filament\Resources\DocumentRecordCategories\Schemas\DocumentRecordCategoryForm;
use App\Filament\Resources\DocumentRecordCategories\Tables\DocumentRecordCategoriesTable;
use App\Models\DocumentRecordCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentRecordCategoryResource extends Resource
{
    protected static ?string $model = DocumentRecordCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationGroup(): ?string
    {
        return __('Documents');
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return DocumentRecordCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentRecordCategoriesTable::configure($table);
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
            'index' => ListDocumentRecordCategories::route('/'),
            'create' => CreateDocumentRecordCategory::route('/create'),
            'edit' => EditDocumentRecordCategory::route('/{record}/edit'),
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
