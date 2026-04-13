<?php

namespace App\Filament\Resources\JournalistSpecializations;

use App\Filament\Resources\JournalistSpecializations\Pages\CreateJournalistSpecialization;
use App\Filament\Resources\JournalistSpecializations\Pages\EditJournalistSpecialization;
use App\Filament\Resources\JournalistSpecializations\Pages\ListJournalistSpecializations;
use App\Filament\Resources\JournalistSpecializations\Schemas\JournalistSpecializationForm;
use App\Filament\Resources\JournalistSpecializations\Tables\JournalistSpecializationsTable;
use App\Models\JournalistSpecialization;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JournalistSpecializationResource extends Resource
{
    protected static ?string $model = JournalistSpecialization::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Profiles');
    }

    public static function form(Schema $schema): Schema
    {
        return JournalistSpecializationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JournalistSpecializationsTable::configure($table);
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
            'index' => ListJournalistSpecializations::route('/'),
            'create' => CreateJournalistSpecialization::route('/create'),
            'edit' => EditJournalistSpecialization::route('/{record}/edit'),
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
