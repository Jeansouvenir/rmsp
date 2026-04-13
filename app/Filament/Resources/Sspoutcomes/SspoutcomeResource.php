<?php

namespace App\Filament\Resources\Sspoutcomes;

use App\Filament\Resources\Sspoutcomes\Pages\CreateSspoutcome;
use App\Filament\Resources\Sspoutcomes\Pages\EditSspoutcome;
use App\Filament\Resources\Sspoutcomes\Pages\ListSspoutcomes;
use App\Filament\Resources\Sspoutcomes\Schemas\SspoutcomeForm;
use App\Filament\Resources\Sspoutcomes\Tables\SspoutcomesTable;
use App\Models\Sspoutcome;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SspoutcomeResource extends Resource
{
    protected static ?string $model = Sspoutcome::class;
    protected static ?string $navigationLabel = 'SSP Outcomes';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationGroup(): ?string
    {
        return __('All SSP');
    }
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
    
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return SspoutcomeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SspoutcomesTable::configure($table);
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
            'index' => ListSspoutcomes::route('/'),
            'create' => CreateSspoutcome::route('/create'),
            'edit' => EditSspoutcome::route('/{record}/edit'),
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
