<?php

namespace App\Filament\Resources\StakeholderPlans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StakeholderPlansForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Stakeholder Plans Details')
                    ->columns(2)
                    ->schema([
                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        TextInput::make('title')
                            ->label(__('Title'))
                            ->placeholder('Enter the Title')
                            ->required(),

                        RichEditor::make('description')
                            ->label(__('Description'))
                            ->placeholder('Enter description')
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('strategic_objectives')
                            ->label(__('Strategic Objectives'))
                            ->placeholder('Enter stategic objectives')
                            ->columnSpanFull(),
                        
                        TextInput::make('planned_budget')
                            ->label(__('Planned Budget'))
                            ->placeholder('Enter the planned budget')
                            ->numeric()
                            ->prefix('RWF')
                            ->required(),

                        DatePicker::make('date')
                            ->label(__('Date'))
                            ->date()
                    ])->columnSpanFull()
            ]);
    }
}
