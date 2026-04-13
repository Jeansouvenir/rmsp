<?php

namespace App\Filament\Resources\Institutions\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InstitutionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Institution Detaills')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Institution Name'))
                            ->placeholder('Enter institution Name')
                            ->required(),
                        
                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        TextInput::make('institution_role')
                            ->label(__('Institution Role'))
                            ->placeholder('Enter institution role'),

                        TextInput::make('services_provided')
                            ->label(__('Services Provided'))
                            ->placeholder('Enter services provided'),

                        RichEditor::make('legal_mandate')
                            ->label(__('Legal Mandate'))
                            ->placeholder('Enter legal mandate')
                            ->columnSpanFull(),

                        RichEditor::make('jurisdiction')
                            ->label(__('Jurisdiction'))
                            ->placeholder('Enter jurisdiction')
                            ->columnSpanFull(),

                    ])->columnSpanFull(),
            ]);
    }
}
