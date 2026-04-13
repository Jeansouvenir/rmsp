<?php

namespace App\Filament\Resources\DevelopmentPartners;

use App\Filament\Resources\DevelopmentPartners\Pages\CreateDevelopmentPartners;
use App\Filament\Resources\DevelopmentPartners\Pages\EditDevelopmentPartners;
use App\Filament\Resources\DevelopmentPartners\Pages\ListDevelopmentPartners;
use App\Filament\Resources\DevelopmentPartners\Schemas\DevelopmentPartnersForm;
use App\Filament\Resources\DevelopmentPartners\Tables\DevelopmentPartnersTable;
use App\Models\DevelopmentPartner;
use App\Models\DevelopmentPartners;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DevelopmentPartnersResource extends Resource
{
    protected static ?string $model = DevelopmentPartner::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return DevelopmentPartnersForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DevelopmentPartnersTable::configure($table);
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
            'index' => ListDevelopmentPartners::route('/'),
            'create' => CreateDevelopmentPartners::route('/create'),
            'edit' => EditDevelopmentPartners::route('/{record}/edit'),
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
