<?php

namespace App\Filament\Resources\PlannedActivities\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PlannedActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Planned Activity details')
                    ->columns(2)
                    ->schema([
                        Select::make('stakeholder_plan_id')
                            ->relationship('stakeholder_plan', 'title')
                            ->preload()
                            ->searchable()
                            ->required(),
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->placeholder(__('Enter title'))
                            ->required(),

                        RichEditor::make('description')
                            ->label(__('Description'))
                            ->placeholder(__('Enter description'))
                            ->columnSpanFull(),
                        
                            DatePicker::make('start_date')
                                ->required(),
                            DatePicker::make('end_date')
                                ->required(),
                            TextInput::make('location')
                                ->label(__('Location'))
                                ->placeholder(__('Enter location'))
                                ->required(),
                            TextInput::make('budget')
                                ->label(__('Description'))
                                ->placeholder(__('Enter budget amount'))
                                ->prefix('RWF')
                                ->required()
                                ->numeric(),

                            RichEditor::make('expected_output')
                                ->label(__('Expected Output'))
                                ->placeholder(__('Enter expected output'))
                                ->required()
                                ->columnSpanFull(),
                            RichEditor::make('responsible_unit')
                                ->label(__('Responsible Unit'))
                                ->placeholder(__('Enter responsible unit'))
                                ->required()
                                ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
