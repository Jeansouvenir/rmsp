<?php

namespace App\Filament\Resources\EventCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Event Category details'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Event Category Name'))
                            ->placeholder(__('Enter event category name'))
                            ->required()
                    ])->columnSpanFull(),    
            ]);
    }
}
