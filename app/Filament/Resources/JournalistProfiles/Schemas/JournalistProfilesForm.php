<?php

namespace App\Filament\Resources\JournalistProfiles\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class JournalistProfilesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Journalist profile details')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('full_name')
                            ->label(__('Full Name'))
                            ->placeholder(__('Enter full name'))
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('photo')
                            ->label(__('Profile Picture'))
                            ->image()
                            ->maxSize(2048)
                            ->directory('/profile-images')
                            ->disk('public')
                            ->columnSpanFull(),

                        Select::make('gender')
                            ->label(__('Gender'))
                            ->options([
                                'male'=> 'Male',
                                'female'=> 'Female',
                            ])
                            ->required(),
                        
                        DatePicker::make('date_of_birth')
                            ->displayFormat('d/m/Y')
                            ->prefixIcon('heroicon-m-calendar-days')
                            ->required(),

                        TextInput::make('email')
                            ->label(__('Email Address'))
                            ->placeholder(__('Enter email address'))
                            ->email()
                            ->placeholder('example@email.com')
                            ->prefixIcon('heroicon-m-envelope')
                            ->required(),
                            
                        TextInput::make('phone')
                            ->label(__('Phone Number'))
                            ->placeholder(__('Enter phone number'))
                            ->tel()
                            ->placeholder('+2507xxxxxxxx')
                            ->prefixIcon('heroicon-m-phone')
                            ->required(),

                        Select::make('media_house_id')
                            ->relationship('mediahouses', 'name')
                            ->label(__('Media House'))
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->required(),

                        ToggleButtons::make('accreditation_status')
                            ->label(__('Accreditation Status'))
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->icons([
                                'active' => 'heroicon-o-check-circle',
                                'inactive' => 'heroicon-o-x-circle',
                            ])
                            ->colors([
                                'active' => 'success',
                                'inactive' => 'danger',
                            ])
                            ->default('active')
                            ->required()
                            ->inline(),

                        TextInput::make('press_card_number')
                            ->label(__('Press Card Number'))
                            ->placeholder(__('Enter press card number'))
                            ->required(),

                        Select::make('specialization')
                            ->label(__('Select Specialization'))
                            ->relationship('specialization', 'name')
                            ->placeholder(__('Enter specialization'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        
                        Select::make('district_id')
                            ->label(__('District Name'))
                            ->relationship('district', 'name')
                            ->preload()
                            ->live()
                            ->searchable()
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

                        RichEditor::make('disability_inclusion_info')
                            ->label(__('Disability Inclusion'))
                            ->placeholder(__('Enter disability inclusion'))
                            ->columnSpanFull(),

                        RichEditor::make('bio')
                            ->label(__('Bio'))
                            ->placeholder(__('Enter bio'))
                            ->columnSpanFull(),
                        
                        ToggleButtons::make('public_visibility_status')
                            ->label(__('Public Visibility Status'))
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->icons([
                                'active' => 'heroicon-o-check-circle',
                                'inactive' => 'heroicon-o-x-circle',
                            ])
                            ->colors([
                                'active' => 'success',
                                'inactive' => 'danger',
                            ])
                            ->default('active')
                            ->required()
                            ->inline(),
                    ])->columns(2),
            ]);
    }
}
