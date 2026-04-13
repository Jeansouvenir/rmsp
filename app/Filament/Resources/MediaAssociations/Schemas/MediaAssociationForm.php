<?php

namespace App\Filament\Resources\MediaAssociations\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MediaAssociationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Media Association details'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Media Association Name'))
                            ->placeholder(__('Enter media association name'))
                            ->required(),

                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->preload()
                            ->searchable()
                            ->required(),

                        TextInput::make('membership_type')
                            ->label(__('Membership Type'))
                            ->placeholder(__('Enter membership type'))
                            ->required(),

                        TextInput::make('target_group')
                            ->label(__('Target Group'))
                            ->placeholder(__('Enter target group'))
                            ->required(),

                        TextInput::make('area_of_work')
                            ->label(__('Area of Work'))
                            ->placeholder(__('Enter area of work'))
                            ->required(),
                            
                        TextInput::make('number_of_members')
                            ->label(__('Number of Members'))
                            ->placeholder(__('Enter number of members'))
                            ->numeric()
                            ->required(),

                     Repeater::make('services_offered')
                        ->label(__('Services Offered'))
                        ->schema([
                            // This MUST be service_name to match your JSON: [{"service_name": "..."}]
                            TextInput::make('service_name') 
                                ->label(__('Service Name'))
                                ->placeholder(__('e.g., Financial Auditing'))
                                ->required(),
                        ])
                        ->itemLabel(fn (array $state): ?string => $state['service_name'] ?? 'New Service')
                        ->collapsible()
                        ->defaultItems(1)
                        ->reorderableWithButtons()
                        ->columnSpanFull()
                    ])->columnSpanFull(),
            ]);
    }
}
