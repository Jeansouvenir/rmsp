<?php

namespace App\Filament\Resources\SspOutputs\Schemas;

use App\Models\sspoutcome;
use App\Models\SSPOutput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SspOutputForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('SSP Output details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                           ->label(__('SSP Output Title'))
                           ->placeholder(__('Enter the title of the SSP Output'))
                           ->required(),
                           
                        Select::make('ssp_outcome_id')
                            ->label(__('SSP Outcome Name'))
                            ->options(sspoutcome::pluck('title', 'id'))
                            ->searchable()
                            ->preload()
                            ->required(),

                        RichEditor::make('description')
                            ->label(__('SSP Output Description'))
                            ->placeholder(__('Enter the description of the SSP Output'))
                            ->required()
                            ->columnSpanFull(),

                    ])->columnSpanFull(),
            ]);
    }
}
