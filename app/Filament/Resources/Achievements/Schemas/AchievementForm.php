<?php

namespace App\Filament\Resources\Achievements\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Achievement Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Achievement Title'))
                            ->placeholder('Enter achievement title')
                            ->required()
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label(__('Achievement Description'))
                            ->placeholder('Enter achievement description')
                            ->required()
                            ->columnSpanFull(),
                        
                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->placeholder(__('Rwanda Broadcasting Agency (RBA)'))
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('year')
                            ->label(__('Year'))
                            ->date()
                            ->required(),

                        FileUpload::make('evidence_document')
                            ->label(__('Evidence Document'))
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->disk('private')
                            ->directory('evidence-documents')
                            ->visibility('private')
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
                            ->deletable(true)
                            ->columnSpanFull(),

                        TextInput::make('photo_url')
                            ->label(__('Photo Url'))
                            ->placeholder(__('Enter photo URL'))
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
