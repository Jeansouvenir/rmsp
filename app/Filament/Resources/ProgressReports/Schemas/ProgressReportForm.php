<?php

namespace App\Filament\Resources\ProgressReports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProgressReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Progress Report title')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Progress Report Name'))
                            ->placeholder(__('Enter progress report name'))
                            ->required(),

                        Select::make('planned_activity_id')
                            ->relationship('planned_activity', 'title')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('reporting_period')
                            ->options([
                                'daily' => 'Daily',
                                'weekly' => 'Weekly',
                                'monthly' => 'Monthly',
                                'quarterly' => 'Quarterly',
                                'semi_annual' => 'Semi_annual',
                                'annual' => 'Annual',
                            ])
                            ->default('daily'),

                        TextInput::make('achieved_value')
                            ->label(__('Achieved Value'))
                            ->placeholder(__('Enter achieved value'))
                            ->numeric()
                            ->required(),

                        RichEditor::make('progress_description')
                            ->label(__('Progress Description'))
                            ->placeholder(__('Enter progress description'))
                            ->columnSpanFull(),

                        FileUpload::make('evidence_document')
                            ->label(__('Evidence Document'))
                            ->directory('evidence-document')
                            ->visibility('private') // Ensures files are not publicly accessible
                            ->acceptedFileTypes([
                                'application/pdf',
                                'application/vnd.ms-excel', 
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                'image/*',
                            ])
                            ->maxSize(10240) // 10MB limit
                            ->downloadable()
                            ->multiple()
                            ->columnSpanFull(),

                        DatePicker::make('submitted_date')
                            ->label(__('Submitted Date'))
                            ->date()
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
