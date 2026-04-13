<?php

namespace App\Filament\Resources\PostCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Post Category Information')
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Category Name'))
                            ->placeholder(__('Enter category name'))
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
