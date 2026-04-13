<?php

namespace App\Filament\Resources\DevelopmentPartners\Schemas;

use App\Models\District;
use App\Models\Sector;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DevelopmentPartnersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Development Partners details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Development Partner Name'))
                            ->placeholder(__('Enter development partner name'))
                            ->required(),

                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        TextInput::make('partner_type')
                            ->label(__('Development Partner Type'))
                            ->placeholder(__('Enter development partner type'))
                            ->required(),

                        TextInput::make('thematic_focus')
                            ->label(__('Thematic Focus'))
                            ->placeholder(__('Enter thematic focus'))
                            ->required(),

                        TextInput::make('support_type')
                            ->label(__('Support Type'))
                            ->placeholder(__('Enter support type'))
                            ->required(),

                        TextInput::make('operational_period')
                            ->label(__('Operational Period'))
                            ->placeholder(__('Enter operational period'))
                            ->required(),

                        Repeater::make('geographic_scope')
                            ->label(__('Operation Areas'))
                            ->schema([
                                // 1. District Selection
                                Select::make('district_id')
                                    ->label(__('District'))
                                    ->options(District::orderBy('name', 'asc')->pluck('name', 'id'))
                                    ->searchable()
                                    ->live() // Essential for the Sector dropdown to react
                                    ->afterStateUpdated(fn (Set $set) => $set('sector_id', null)) // Reset sector if district changes
                                    ->required(),

                                // 2. Sector Selection (Dependent on District)
                                Select::make('sector_id')
                                    ->label(__('Sector'))
                                    ->options(function (Get $get) {
                                        $districtId = $get('district_id');

                                        if (! $districtId) {
                                            return [];
                                        }

                                        // Query the Sector model from Didier's package
                                        return Sector::where('district_id', $districtId)
                                            ->orderBy('name', 'asc')
                                            ->pluck('name', 'id');
                                    })
                                    ->searchable()
                                    ->required()
                                    ->disabled(fn (Get $get): bool => ! $get('district_id')), // Lock until district is selected
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->columnSpanFull()
                    ])->columnSpanFull()
            ]);
    }
}
