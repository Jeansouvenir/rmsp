<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                ->heading('Contact details')
                ->columns(2)
                ->schema([
                    Select::make('stakeholder_id')
                        ->label(__('Stakeholder Name'))
                        ->relationship('stakeholder', 'name')
                        ->preload()
                        ->searchable()
                        ->required(),

                    TextInput::make('full_name')
                        ->label(__('Full Name'))
                        ->placeholder(__('Enter full name'))
                        ->required(),

                    TextInput::make('position_title')
                        ->placeholder(__('Enter position title'))
                        ->label(__('Position Title'))
                        ->required()
                        ->columnSpanFull(),

                    TextInput::make('email')
                        ->label(__('Email Address'))
                        ->placeholder(__('Enter email address'))
                        ->email()
                        ->required(),
                    TextInput::make('phone')
                        ->label(__('Phone Number'))
                        ->placeholder(__('Enter phone number'))
                        ->tel()
                        ->required(),
                    
                    TextInput::make('preferred_contact')
                        ->label(__('Preferred Contact'))
                        ->placeholder(__('Enter preferred contact')),

                    Select::make('status')
                        ->options(['active' => 'Active', 'inactive' => 'Inactive'])
                        ->default('active')
                        ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
