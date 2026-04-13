<?php

namespace App\Filament\Resources\ActivityIndicators\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityIndicatorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Activity indicator details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Activity Name'))
                            ->placeholder(__('Enter activity name'))
                            ->required(),

                        Select::make('planned_activity_id')
                            ->relationship('planned_activity', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Select::make('indicator_id')
                            ->relationship('indicator', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('reporting_frequency')
                            ->options([
                                'daily' => 'Daily',
                                'weekly' => 'Weekly',
                                'monthly' => 'Monthly',
                                'quarterly' => 'Quarterly',
                                'semiannual' => 'Semiannual',
                                'annual' => 'Annual',
                            ])
                            ->default('daily')
                            ->searchable()
                            ->preload()
                            ->required(),

                        RichEditor::make('baseline')
                            ->label(__('Baseline'))
                            ->placeholder(__('Enter baseline'))
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('current_value')
                            ->label(__('Current Value'))
                            ->placeholder(__('Enter current value'))
                            ->numeric()
                            ->required(),

                        TextInput::make('target_value')
                            ->label(__('Target Value'))
                            ->placeholder(__('Enter target value'))
                            ->numeric()
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
