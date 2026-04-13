<?php

namespace App\Filament\Resources\SspIndicators\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SspIndicatorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('SSP Indicator Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->placeholder(__('Enter SSP Indicator name'))
                            ->required(),

                        Select::make('ssp_intervention_id')
                            ->label(__('SSP Intervention'))
                            ->relationship('sspIntervention', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('unit_of_measure')
                            ->label(__('Unit of Measure'))
                            ->placeholder(__('Enter unit of measure'))
                            ->required(),

                        TextInput::make('baseline')
                            ->label(__('Baseline Value'))
                            ->placeholder(__('Enter baseline value'))
                            ->numeric()
                            ->required(),

                        TextInput::make('target')
                            ->label(__('Target Value'))
                            ->placeholder(__('Enter target value'))
                            ->numeric()
                            ->required(),

                        Select::make('reporting_frequency')
                            ->label(__('Reporting Frequency'))
                            ->placeholder(__('Enter reporting frequency'))
                            ->options([
                                'daily' => __('Daily'),
                                'weekly' => __('Weekly'),
                                'monthly' => __('Monthly'),
                                'quarterly' => __('Quarterly'),
                                'semiannual' => __('Semi-Annual'),
                                'annual' => __('Annual'),
                            ])
                            ->searchable()
                            ->preload()
                            ->required()
                    ])->columnSpanFull(),
            ]);
    }
}
