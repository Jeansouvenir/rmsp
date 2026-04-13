<?php

namespace App\Filament\Resources\DocumentRecordTags;

use App\Filament\Resources\DocumentRecordTags\Pages\CreateDocumentRecordTag;
use App\Filament\Resources\DocumentRecordTags\Pages\EditDocumentRecordTag;
use App\Filament\Resources\DocumentRecordTags\Pages\ListDocumentRecordTags;
use App\Filament\Resources\DocumentRecordTags\Schemas\DocumentRecordTagForm;
use App\Filament\Resources\DocumentRecordTags\Tables\DocumentRecordTagsTable;
use App\Models\DocumentRecordTag;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentRecordTagResource extends Resource
{
    protected static ?string $model = DocumentRecordTag::class;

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
        return DocumentRecordTagForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentRecordTagsTable::configure($table);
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
            'index' => ListDocumentRecordTags::route('/'),
            'create' => CreateDocumentRecordTag::route('/create'),
            'edit' => EditDocumentRecordTag::route('/{record}/edit'),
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
