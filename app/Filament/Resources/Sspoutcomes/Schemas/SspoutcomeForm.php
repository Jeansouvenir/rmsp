<?php

namespace App\Filament\Resources\Sspoutcomes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SspoutcomeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('SSP Outcome details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('SSP Outcome Title'))
                            ->placeholder(__('Enter SSP outcome title'))
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label(__('SSP Outcome Description'))
                            ->placeholder(__('Enter SSP outcome Description'))
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('reference_document')
                            ->label(__('Reference Document'))
                            ->directory('sspoutcome-reference-docs')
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
                    ])->columnSpanFull(),
            ]);
    }
}
