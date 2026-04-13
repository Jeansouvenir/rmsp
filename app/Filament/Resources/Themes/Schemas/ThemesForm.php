<?php

namespace App\Filament\Resources\Themes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ThemesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('name')
                    ->label(__('Theme Name'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Theme Name'))
                            ->placeholder(__('Enter theme name'))
                            ->required()
                            ->columnSpanFull(),

                        RichEditor::make('description')
                            ->label(__('Theme Description'))
                            ->placeholder(__('Enter theme description'))
                            ->columnSpanFull(),

                        FileUpload::make('attachments')
                            ->label(__('Theme Attachments'))
                            ->directory('themes-attachments/private')
                            ->visibility('private')
                            ->multiple()
                            ->reorderable() // Keeps the array index consistent
                            ->appendFiles() // Prevents overwriting previous files by mistake
                            ->acceptedFileTypes([
                                // PDF & Images
                                'application/pdf',
                                'image/*',
                                
                                // Excel (.xls and .xlsx)
                                'application/vnd.ms-excel', 
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                
                                // Word (.doc and .docx)
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                
                                // Powerpoint (.ppt and .pptx)
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                
                                // Text Files (.txt)
                                'text/plain',
                            ])
                            ->maxSize(10240)
                            ->downloadable()
                            ->columnSpanFull(),
                    ])->columnSpanFull()
            ]);
    }
}
