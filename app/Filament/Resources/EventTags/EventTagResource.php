<?php

namespace App\Filament\Resources\EventTags;

use App\Filament\Resources\EventTags\Pages\CreateEventTag;
use App\Filament\Resources\EventTags\Pages\EditEventTag;
use App\Filament\Resources\EventTags\Pages\ListEventTags;
use App\Filament\Resources\EventTags\Schemas\EventTagForm;
use App\Filament\Resources\EventTags\Tables\EventTagsTable;
use App\Models\EventTag;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EventTagResource extends Resource
{
    protected static ?string $model = EventTag::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Tag;
    // hide menu to the menu left bar
    protected static bool $shouldRegisterNavigation = true;
    public static function getNavigationGroup(): ?string
    {
        return __('Events');
    }
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return EventTagForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventTagsTable::configure($table);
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
            'index' => ListEventTags::route('/'),
            'create' => CreateEventTag::route('/create'),
            'edit' => EditEventTag::route('/{record}/edit'),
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
