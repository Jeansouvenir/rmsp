<?php

namespace App\Filament\Resources\EventTags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EventTagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Event Tag details'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Event Tag Name'))
                            ->placeholder(__('Enter event tag name'))
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
