<?php

namespace App\Filament\Resources\ProjectEntries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Project Entry details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Project Title'))
                            ->placeholder(__('Enter project title'))
                            ->required(),

                        TextInput::make('implementer')
                            ->label(__('Project Implementer'))
                            ->placeholder(__('Enter project implementer'))
                            ->required(),

                        TextInput::make('partners')
                            ->label(__('Project Partner'))
                            ->placeholder(__('Enter project partner'))
                            ->columnSpanFull(),

                        DatePicker::make('start_date')
                            ->date()
                            ->required(),

                        DatePicker::make('end_date')
                            ->date()
                            ->required(),

                        Select::make('status')
                            ->options(['planned' => 'Planned', 'ongoing' => 'Ongoing', 'completed' => 'Completed'])
                            ->default('ongoing')
                            ->required(),

                        Select::make('geographic_coverage')
                            ->options([
                                'international' => 'International',
                                'national' => 'National',
                                'provincial' => 'Provincial',
                                'district' => 'District',
                                'sector' => 'Sector',
                            ])
                            ->searchable()
                            ->default('national')
                            ->required(),

                        TextInput::make('themes')
                            ->label(__('Themes'))
                            ->placeholder(__('Enter project theme Name'))
                            ->columnSpanFull(),

                        RichEditor::make('objectives')
                            ->label(__('Objective'))
                            ->placeholder(__('Enter project objective'))
                            ->columnSpanFull(),

                        RichEditor::make('outputs')
                            ->label(__('Output'))
                            ->placeholder(__('Enter project output'))
                            ->columnSpanFull(),

                        TextInput::make('links_to_evidence')
                            ->label(__('Link to Evidence'))
                            ->placeholder(__('Enter project link to evidence'))
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
