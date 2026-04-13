<?php

namespace App\Filament\Resources\MediaTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Media Type Information'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Media Type Name'))
                            ->placeholder(__('Enter the name of the media type'))
                            ->required()
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
