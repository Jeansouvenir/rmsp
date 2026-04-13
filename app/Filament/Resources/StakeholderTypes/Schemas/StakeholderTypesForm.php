<?php

namespace App\Filament\Resources\StakeholderTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StakeholderTypesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Stakeholder Type Details')
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Stakeholder Type Name'))
                            ->placeholder(__('Enter stakeholder type name'))
                            ->required()
                    ])->columnSpanFull()
            ]);
    }
}
