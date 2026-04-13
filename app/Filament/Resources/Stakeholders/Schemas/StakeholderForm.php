<?php

namespace App\Filament\Resources\Stakeholders\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class StakeholderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Stakeholder Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Stakeholder\'s Name'))
                            ->placeholder(__('Enter stakeholder\'s name'))
                            ->required(),

                        TextInput::make('short_name')
                            ->label(__('Stakeholder\'s Short Name'))
                            ->placeholder(__('Enter stakeholder\'s short name or acronym'))
                            ->required(),

                        FileUpload::make('logo')
                            ->image()
                            ->label(__('Stakeholder\'s Logo'))
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('/stakeholder-logos')
                            ->required()
                            ->columnSpanFull(),

                        DatePicker::make('date_established')
                            ->label(__('Established Date'))
                            ->prefixIcon('heroicon-m-calendar-days')
                            ->maxDate(now())
                            ->required(),

                        ToggleButtons::make('registration_status')
                            ->label(__('Registration Status'))
                            ->required()
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->colors([
                                'active' => 'info',
                                'inactive' => 'danger',
                            ])
                            ->icons([
                                'active' => 'heroicon-o-bolt',
                                'inactive' => 'heroicon-o-x-circle',
                            ])
                            ->inline(),

                        RichEditor::make('description')
                            ->label(__('Description'))
                            ->placeholder(__('Enter description'))
                            ->columnSpanFull(),

                        RichEditor::make('mission')
                            ->label(__('Mission'))
                            ->placeholder(__('Enter mission'))
                            ->columnSpanFull(),

                        RichEditor::make('vision')
                            ->label(__('Vision'))
                            ->placeholder(__('Enter vision'))
                            ->columnSpanFull(),
                ])->columnSpanFull(),

                Section::make()
                    ->heading('Contact Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('physical_address')
                            ->label(__('Physical Address'))
                            ->placeholder(__('Enter physical address'))
                            ->required()
                            ->prefixIcon('heroicon-m-map-pin')
                            ->columnSpanFull(),

                        Select::make('district_id')
                            ->label(__('District Name'))
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),

                        Select::make('sector_id')
                            ->label(__('Sector Name'))
                            ->relationship(
                                name: 'sector', 
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, callable $get) {
                                    // Get the single ID from the district_id field
                                    $districtId = $get('district_id');

                                    // If no district is selected, return an empty set or all (optional)
                                    if (! $districtId) {
                                        return $query->whereRaw('1 = 0'); 
                                    }

                                    // Show only sectors belonging to that specific district
                                    return $query->where('district_id', $districtId);
                                }
                            )
                            ->live()
                            ->preload()
                            ->searchable()
                            ->required(),

                        TextInput::make('phone')
                            ->label(__('Phone Number'))
                            ->placeholder(__('Enter phone number'))
                            ->prefixIcon('heroicon-m-phone')
                            ->placeholder('+250788888888')
                            ->required(),

                        TextInput::make('email')
                            ->label(__('Email Address'))
                            ->email()
                            ->prefixIcon('heroicon-m-envelope')
                            ->placeholder(__('info@email.com'))
                            ->required(),

                        TextInput::make('website')
                            ->label(__('Website'))
                            ->placeholder(__('https://website.com'))
                            ->required()
                            ->prefixIcon('heroicon-m-globe-alt')
                            ->columnSpanFull(),
                        Repeater::make('social_media_links')
                            ->label(__('Social Media Links'))
                            ->schema([
                                // 1. Platform Selection
                                Select::make('platform')
                                    ->options([
                                        'facebook' => 'Facebook',
                                        'twitter' => 'X (Twitter)',
                                        'instagram' => 'Instagram',
                                        'linkedin' => 'LinkedIn',
                                        'youtube' => 'YouTube',
                                        'whatsapp' => 'WhatsApp',
                                    ])
                                    ->native(false),

                                TextInput::make('url')
                                    ->label('Profile URL')
                                    ->url()
                                    ->placeholder(__('https://...'))
                            ])
                            ->columns(2)
                            ->itemLabel(fn (array $state): ?string => ucfirst($state['platform'] ?? 'New Link')) // Shows the name on the header
                            ->collapsible()
                            ->addActionLabel('Add Social Profile')
                            ->columnSpanFull()
                        
                    ])->columnSpanFull()
            ]);
    }
}
