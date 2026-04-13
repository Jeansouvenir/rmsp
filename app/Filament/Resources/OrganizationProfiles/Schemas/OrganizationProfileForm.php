<?php

namespace App\Filament\Resources\OrganizationProfiles\Schemas;

use App\Models\Sector;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class OrganizationProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Organization Profile Information'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Organization Name'))
                            ->placeholder(__('Enter the name of the organization'))
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('email')
                            ->label(__('Email address'))
                            ->placeholder(__('Enter the email address of the organization'))
                            ->email()
                            ->required(),
                        TextInput::make('phone')
                            ->label(__('Phone number'))
                            ->placeholder(__('Enter the phone number of the organization'))
                            ->tel()
                            ->required(),
                        
                        Select::make('organization_profile_category_id')
                            ->relationship('category', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label(__('Category Name'))
                                    ->required()
                                    ->unique('organization_profile_categories', 'name'),
                            ]),
                            
                        Select::make('media_type_id')
                            ->label(__('Media Type'))
                            ->relationship('mediaType', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label(__('Media Type Name'))
                                    ->placeholder(__('e.g., Radio, TV, Online News'))
                                    ->required()
                                    ->unique('media_types', 'name'),
                            ]),

                        Select::make('ownership_type')
                            ->options([
                                'public' => 'Public',
                                'private' => 'Private',
                                'non_profit' => 'Non profit',
                                'faith-based' => 'Faith based',
                            ])
                            ->default('private')
                            ->searchable()
                            ->required(),
                        DatePicker::make('established_date')
                            ->required(),

                        Select::make('coverage_area')
                            ->options([
                                'national' => 'National', 'province' => 'Province', 'district' => 'District'
                            ])
                            ->searchable()
                            ->required()
                            ->columnSpanFull(),

                        Select::make('district_id')
                            ->label(__('District'))
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload()
                            ->live() 
                            // Reset sector_id if the district changes
                            ->afterStateUpdated(fn (Set $set) => $set('sector_id', null)) 
                            ->required(),

                        Select::make('sector_id')
                            ->label(__('Sector'))
                            ->placeholder(fn (Get $get) => $get('district_id') ? __('Select a sector') : __('Select a district first'))
                            ->options(function (Get $get) {
                                $districtId = $get('district_id');
                                
                                if (! $districtId) {
                                    return [];
                                }

                                return Sector::where('district_id', $districtId)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->preload()
                            ->live()
                            ->disabled(fn (Get $get) => ! $get('district_id'))
                            ->required(),

                        TextInput::make('website')
                            ->url()
                            ->placeholder(__('Enter the website URL of the organization'))
                            ->columnSpanFull(),

                        Repeater::make('social_media')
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
                                    ->placeholder('https://...')
                            ])
                            ->columns(2)
                            ->itemLabel(fn (array $state): ?string => ucfirst($state['platform'] ?? 'New Link')) // Shows the name on the header
                            ->collapsible()
                            ->addActionLabel('Add Social Profile')
                            ->columnSpanFull(),
                        
                        RichEditor::make('description')
                            ->label(__('Organization Description'))
                            ->placeholder(__('Provide a detailed description of the organization, its mission, and activities.'))
                            ->required()
                            ->columnSpanFull(),

                        Repeater::make('services')
                            ->label(__('Services'))
                            ->schema([
                                TextInput::make('service_name')
                                    ->label(__('Service Name'))
                                    ->placeholder(__('e.g., General Consultation'))
                                    ->required(),
                            ])
                            ->createItemButtonLabel(__('Add Service'))
                            ->grid(2) // Displays items in two columns to save vertical space
                            ->reorderable()
                            ->cloneable()
                            ->columnSpanFull(),

                        ToggleButtons::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'verified' => 'Verified',
                            ])
                            ->colors([
                                'draft' => 'gray',
                                'verified' => 'success',
                            ])
                            ->icons([
                                'draft' => 'heroicon-o-pencil-square',
                                'verified' => 'heroicon-o-check-badge',
                            ])
                            ->default('draft')
                            ->inline() // Puts the buttons in a single row
                            ->required(),
                        
                    ])->columnSpanFull(),
            ]);
    }
}
