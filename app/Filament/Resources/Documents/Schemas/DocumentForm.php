<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Document details'))
                    ->columns(2)
                    ->schema([
                       TextInput::make('title')
                            ->label(__('Document Title'))
                            ->placeholder(__('Enter document title'))
                            ->required(),
                        TextInput::make('document_type')
                            ->label(__('Document Type'))
                            ->placeholder(__('Enter document type'))
                            ->required(), 
                        RichEditor::make('summary')
                            ->label(__('Document Summary'))
                            ->placeholder(__('Enter document summary'))
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('file_path')
                            ->label(__('File Path'))
                            ->placeholder(__('Enter file path'))
                            ->required(),
                        DatePicker::make('publication_date')
                            ->label(__('Publication Date'))
                            ->required(),

                        TextInput::make('authoring_organisation')
                            ->label(__('Authoring Organization'))
                            ->placeholder(__('Enter file path'))
                            ->required(),

                        Select::make('stakeholder_id')
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        Select::make('theme_id')
                            ->relationship('theme', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        TextInput::make('keywords')
                            ->label(__('Keyword'))
                            ->placeholder(__('Enter Keyword'))
                            ->helperText('Separate tags with commas (e.g., Keyword1, Keyword2, Keyword3)')
                            ->formatStateUsing(function ($state) {
                                return is_array($state) ? implode(', ', $state) : $state;
                            })
                            ->dehydrateStateUsing(function ($state) {
                                if (empty($state)) return [];
                                
                                return collect(explode(',', $state))
                                    ->map(fn ($item) => trim($item))
                                    ->filter()
                                    ->values()
                                    ->toArray();
                            })
                            ->required(),

                        Repeater::make('languages')
                            ->label(__('Languages'))
                            ->schema([
                                Select::make('language')
                                    ->label(__('Select Language'))
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->live() 
                                    ->options([
                                        'english' => 'English',
                                        'french' => 'French',
                                        'swahili' => 'Swahili',
                                        'kinyarwanda' => 'Kinyarwanda',
                                    ])
                                    ->required()
                                    ->searchable(),
                            ])
                            ->columns(1)
                            ->itemLabel(fn (array $state): ?string => 
                                isset($state['language']) ? ucfirst($state['language']) : __('Select a Language')
                            )
                            ->collapsible()
                            ->defaultItems(1)
                            ->addActionLabel(__('Add another language'))
                            ->columnSpanFull(),
                        TextInput::make('access_level')
                            ->label(__('Access Level'))
                            ->placeholder(__('Enter Access Level'))
                            ->required(),
                        DatePicker::make('date_uploaded')
                            ->date()
                            ->required(),

                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->label(__('Uploaded By'))
                            ->default(auth()->id()) 
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->columnSpanFull(),
                ])->columnSpanFull(),
            ]);
    }
}
