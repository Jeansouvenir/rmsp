<?php

namespace App\Filament\Resources\SspInterventions\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SspInterventionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('SSP Intervention Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Intervention Title'))
                            ->placeholder(__('Enter the title of the intervention'))
                            ->required()
                            ->columnSpanFull(),

                        Select::make('ssp_output_id')
                            ->relationship('ssp_output', 'title')
                            ->label(__('SSP Output'))
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('institution_id')
                            ->relationship('institution', 'name')
                            ->label(__('Institution'))
                            ->searchable()
                            ->preload()
                            ->required(),

                        RichEditor::make('description')
                            ->label(__('Description'))
                            ->placeholder(__('Enter a detailed description of the intervention'))
                            ->required()
                            ->columnSpanFull(),
                    ])->columnSpanFull()
            ]);
    }
}
