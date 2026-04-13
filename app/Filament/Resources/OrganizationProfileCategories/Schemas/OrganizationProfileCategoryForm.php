<?php

namespace App\Filament\Resources\OrganizationProfileCategories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrganizationProfileCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Organization Profile details')
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->placeholder(__('Enter category name'))
                            ->required(),
                    ])->columnSpanFull()
            ]);
    }
}
