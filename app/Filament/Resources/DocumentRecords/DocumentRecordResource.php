<?php

namespace App\Filament\Resources\DocumentRecords;

use App\Filament\Resources\DocumentRecords\Pages\CreateDocumentRecord;
use App\Filament\Resources\DocumentRecords\Pages\EditDocumentRecord;
use App\Filament\Resources\DocumentRecords\Pages\ListDocumentRecords;
use App\Filament\Resources\DocumentRecords\Schemas\DocumentRecordForm;
use App\Filament\Resources\DocumentRecords\Tables\DocumentRecordsTable;
use App\Models\DocumentRecord;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentRecordResource extends Resource
{
    protected static ?string $model = DocumentRecord::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';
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
        return DocumentRecordForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DocumentRecordsTable::configure($table);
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
            'index' => ListDocumentRecords::route('/'),
            'create' => CreateDocumentRecord::route('/create'),
            'edit' => EditDocumentRecord::route('/{record}/edit'),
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
