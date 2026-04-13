<?php

namespace App\Filament\Resources\ProjectEntries;

use App\Filament\Resources\ProjectEntries\Pages\CreateProjectEntry;
use App\Filament\Resources\ProjectEntries\Pages\EditProjectEntry;
use App\Filament\Resources\ProjectEntries\Pages\ListProjectEntries;
use App\Filament\Resources\ProjectEntries\Schemas\ProjectEntryForm;
use App\Filament\Resources\ProjectEntries\Tables\ProjectEntriesTable;
use App\Models\ProjectEntry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProjectEntryResource extends Resource
{
    protected static ?string $model = ProjectEntry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    
    public static function form(Schema $schema): Schema
    {
        return ProjectEntryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectEntriesTable::configure($table);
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
            'index' => ListProjectEntries::route('/'),
            'create' => CreateProjectEntry::route('/create'),
            'edit' => EditProjectEntry::route('/{record}/edit'),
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
