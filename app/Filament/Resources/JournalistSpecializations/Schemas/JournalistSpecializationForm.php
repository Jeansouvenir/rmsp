<?php

namespace App\Filament\Resources\JournalistSpecializations\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JournalistSpecializationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
                ->schema([
                    Section::make()
                        ->heading('Journalist Specialization Details')
                        ->columnSpanFull()
                        ->schema([
                            TextInput::make('name')
                                ->label(__('Specialization Name'))
                                ->placeholder('e.g., Political Reporting, Sports Journalism')
                                ->required()
                                ->maxLength(255),
                        ])
                    ]);
    }
}
