<?php

namespace App\Filament\Resources\DocumentRecordCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentRecordCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Document Record Category Information'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Category Name'))
                            ->placeholder(__('Enter the name of the document record category'))
                            ->required(),
                    ])->columnspanFull(),
            ]);
    }
}
