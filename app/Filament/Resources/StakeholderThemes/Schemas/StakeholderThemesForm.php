<?php

namespace App\Filament\Resources\StakeholderThemes\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class StakeholderThemesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Stakeholder Theme details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Stakeholder theme Name'))
                            ->placeholder(__('Enter stakeholder theme name'))
                            ->required(),

                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->placeholder(__('Select a stakeholder'))
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->live()
                            ->required(),
                        
                        Select::make('theme_id')
                            ->label(__('Theme Name'))
                            ->placeholder(__('Select a theme'))
                            ->relationship('theme', 'name')
                            ->preload()
                            ->searchable()
                            ->live()
                            ->required()
                            ->unique(
                                table: 'stakeholder_themes', 
                                column: 'theme_id',
                                ignorable: fn ($record) => $record, // Ignore the current record when editing
                                modifyRuleUsing: function (Unique $rule, Get $get) {
                                    // This tells Laravel: "Only trigger 'unique' if BOTH stakeholder and theme match"
                                    return $rule->where('stakeholder_id', $get('stakeholder_id'));
                                }
                            )
                            ->validationMessages([
                                'unique' => __('This stakeholder already has this theme assigned.'),
                            ]),
                    ])->columnSpanFull()
            ]);
    }
}
