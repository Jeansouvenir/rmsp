<?php

namespace App\Filament\Resources\JobOpportunities\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;

class JobOpportunityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Job Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Job Title'))
                            ->placeholder(__('Enter Job title'))
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('job_position')
                            ->label(__('Job Position'))
                            ->placeholder(__('Enter Job position'))
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state) {
                                $set('slug', Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->label(__('Job Position Slug'))
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('job_location')
                            ->label(__('Job Location'))
                            ->placeholder(__('Enter Job location'))
                            ->required(),

                        RichEditor::make('description')
                            ->label(__('Job Description'))
                            ->placeholder(__('Enter Job description'))
                            ->required()
                            ->columnSpanFull(),

                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),
                        Select::make('job_category_id')
                            ->label(__('Job Category'))
                            ->relationship('jobCategory', 'title')
                            ->preload()
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('title')
                                    ->label(__('Job Category Name'))
                                    ->required()
                                    ->unique('job_categories', 'title'),
                            ])
                            ->createOptionModalHeading('Add Job Category')
                            ->required(),

                        FileUpload::make('attachment')
                            ->label(__('Attachment(s)'))
                            ->multiple()
                            ->directory('job-attachments')
                            ->disk('public')
                            ->visibility('public')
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

                        DatePicker::make('posted_on')
                            ->label(__('Posted Date'))
                            ->required(),
                        DatePicker::make('end_date')
                            ->label(__('Expiry Date'))
                            ->native(false) // Better UI for date selection
                            ->displayFormat('d/m/Y')
                            ->minDate(now()->startOfDay()) // Restricts selection to today or later
                            ->validationMessages([
                                'min_date' => __('The expiry date must be a future date.'),
                            ])
                            ->required(),

                        ToggleButtons::make('status')
                            ->label(__('Current Status'))
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'published' => 'Published',
                                'archived' => 'Archived',
                            ])
                            ->colors([
                                'active' => 'success',
                                'inactive' => 'danger',
                                'published' => 'info',
                                'archived' => 'gray',
                            ])
                            ->icons([
                                'active' => 'heroicon-m-check-circle',
                                'inactive' => 'heroicon-m-x-circle',
                                'published' => 'heroicon-m-check-badge',
                                'archived' => 'heroicon-m-archive-box',
                            ])
                            ->default('active')
                            ->inline()
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
