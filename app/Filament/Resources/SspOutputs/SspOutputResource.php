<?php

namespace App\Filament\Resources\SspOutputs;

use App\Filament\Resources\SspOutputs\Pages\CreateSspOutput;
use App\Filament\Resources\SspOutputs\Pages\EditSspOutput;
use App\Filament\Resources\SspOutputs\Pages\ListSspOutputs;
use App\Filament\Resources\SspOutputs\Schemas\SspOutputForm;
use App\Filament\Resources\SspOutputs\Tables\SspOutputsTable;
use App\Models\SspOutput;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SspOutputResource extends Resource
{
    protected static ?string $model = SspOutput::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';
    protected static ?string $navigationLabel = 'SSP Outputs';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    public static function getNavigationGroup(): ?string
    {
        return __('All SSP');
    }

    public static function form(Schema $schema): Schema
    {
        return SspOutputForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SspOutputsTable::configure($table);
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
            'index' => ListSspOutputs::route('/'),
            'create' => CreateSspOutput::route('/create'),
            'edit' => EditSspOutput::route('/{record}/edit'),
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
