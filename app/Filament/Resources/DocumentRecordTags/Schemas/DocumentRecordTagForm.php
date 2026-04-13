<?php

namespace App\Filament\Resources\DocumentRecordTags\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentRecordTagForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Document Record Tag Information'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Tag Name'))
                            ->placeholder(__('Enter tag name'))
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
