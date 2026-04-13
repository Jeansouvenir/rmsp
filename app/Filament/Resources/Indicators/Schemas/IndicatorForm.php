<?php

namespace App\Filament\Resources\Indicators\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class IndicatorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Indicator details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Indicator Name'))
                            ->required(),
                        TextInput::make('indicator_type')
                            ->label(__('Indicator Type'))
                            ->placeholder(__('Enter indicator type'))
                            ->required(),
                        TextInput::make('unit_of_measure')
                            ->label(__('Unit of Measure'))
                            ->placeholder(__('Enter unit measure')),
                        Select::make('sector_priority_id')
                            ->label(__('Sector Priority Name'))
                            ->relationship('sectorPriority', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),
                        RichEditor::make('description')
                            ->label(__('Indicator Description'))
                            ->placeholder(__('Enter indicator description'))
                            ->columnSpanFull(),
                        DatePicker::make('submitted_date'),
                        Select::make('status')
                            ->options(['approved' => 'Approved', 'draft' => 'Draft'])
                            ->default('draft')
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
