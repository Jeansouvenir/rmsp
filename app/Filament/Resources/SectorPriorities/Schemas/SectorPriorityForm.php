<?php

namespace App\Filament\Resources\SectorPriorities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SectorPriorityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('name')
                    ->label(__('Sector Priority details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Sector Priority Name'))
                            ->placeholder(__('Enter Priority Name'))
                            ->required(),
                        TextInput::make('governance')
                            ->label(__('Governance'))
                            ->placeholder(__('Enter Governance detail'))
                            ->required(),

                        TextInput::make('sub_sector')
                            ->label(__('Sub Sector'))
                            ->placeholder(__('Enter Sub-sector detail'))
                            ->required()
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label(__('Sector Priority Description'))
                            ->placeholder(__('Enter sector priority detail'))
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('reference_document')
                            ->label(__('Reference Document'))
                            ->multiple()
                            ->directory('reference-documents')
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
                            ->required()
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
            ]);
    }
}
