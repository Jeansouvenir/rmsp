<?php

namespace App\Filament\Resources\SectorPriorities;

use App\Filament\Resources\SectorPriorities\Pages\CreateSectorPriority;
use App\Filament\Resources\SectorPriorities\Pages\EditSectorPriority;
use App\Filament\Resources\SectorPriorities\Pages\ListSectorPriorities;
use App\Filament\Resources\SectorPriorities\Schemas\SectorPriorityForm;
use App\Filament\Resources\SectorPriorities\Tables\SectorPrioritiesTable;
use App\Models\SectorPriority;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SectorPriorityResource extends Resource
{
    protected static ?string $model = SectorPriority::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return SectorPriorityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SectorPrioritiesTable::configure($table);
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
            'index' => ListSectorPriorities::route('/'),
            'create' => CreateSectorPriority::route('/create'),
            'edit' => EditSectorPriority::route('/{record}/edit'),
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
