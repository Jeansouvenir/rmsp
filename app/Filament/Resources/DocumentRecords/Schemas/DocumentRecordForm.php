<?php

namespace App\Filament\Resources\DocumentRecords\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DocumentRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Document Record Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Document Record Title'))
                            ->placeholder(__('Enter the title of the document record'))
                            ->required()
                            ->columnspanFull(),

                        Select::make('document_record_category_id')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label(__('Category Name'))
                                    ->placeholder(__('e.g., Financial Reports, HR Documents'))
                                    ->required()
                                    ->unique('document_record_categories', 'name'), // Update table name if different
                            ])
                            ->createOptionModalHeading(__('Create New Category')),

                        Select::make('document_record_tag_id')
                            ->relationship('tag', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label(__('Tag Name'))
                                    ->placeholder(__('e.g., Financial, HR'))
                                    ->required()
                                    ->unique('document_record_tags', 'name'), // Update table name if different
                            ])
                            ->createOptionModalHeading(__('Create New Tag')),

                            TextInput::make('author')
                                ->label(__('Author'))
                                ->placeholder(__('Enter the author of the document record'))
                                ->required(),

                            DatePicker::make('published_date')
                                ->label(__('Published Date'))
                                ->date()
                                ->required(),

                            RichEditor::make('summary')
                                ->label(__('Summary'))
                                ->placeholder(__('Enter a summary of the document record'))
                                ->required()
                                ->columnSpanFull(),

                            FileUpload::make('file')
                                ->label(__('Document Record File'))
                                ->directory('document-record/private')
                                ->visibility('private')
                                ->multiple()
                                ->live()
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
                    ])->columnspanFull(),
            ]);
    }
}
