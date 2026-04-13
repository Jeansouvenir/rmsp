<?php

namespace App\Filament\Resources\JobCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JobCategoriesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->label(__('Job Categories details'))
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Category Title'))
                            ->placeholder(__('Enter category title'))
                            ->required(),
                    ])->columnSpanFull()
            ]);
    }
}
