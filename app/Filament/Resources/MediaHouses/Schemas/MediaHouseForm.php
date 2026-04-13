<?php

namespace App\Filament\Resources\MediaHouses\Schemas;

use App\Models\MediaType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MediaHouseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Media House Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Media House Name'))
                            ->placeholder('Radio 12')
                            ->required(),
                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->required(),

                        Select::make('media_category')
                            ->label(__('Media Category'))
                            ->multiple()
                            // Fetch 'name' for display and 'id' as the saved value
                            ->options(MediaType::all()->pluck('name', 'id')) 
                            ->preload()
                            ->searchable()
                            ->default('radio')
                            ->required(),

                        Select::make('ownership_type')
                            ->label(__('Ownership Type'))
                            ->options([
                                'public' => 'Public',
                                'private' => 'Private',
                                'faith-based' => 'Faith based',
                                'community' => 'Community',
                                'non-profit' => 'Non profit',
                            ])
                            ->default('private')
                            ->required(),
                        Grid::make(2)
                            ->schema([
                                Select::make('broadcast_scope')
                                    ->label(__('Broadcast Scope'))
                                    ->options([
                                        'national' => 'National',
                                        'provincial' => 'Provincial',
                                        'district' => 'District',
                                        'local' => 'Local',
                                        'international' => 'International',
                                    ])
                                    ->default('national')
                                    ->required(),

                                Select::make('primary_language')
                                    ->label(__('Primary Language'))
                                    ->options([
                                        'kinyarwanda' => 'Kinyarwanda',
                                        'english' => 'English',
                                        'french' => 'French',
                                        'swahili' => 'Swahili',
                                    ])
                                    ->searchable()
                                    ->live()
                                    ->required(),

                                Repeater::make('secondary_language')
                                    ->label(__('Other Languages'))
                                    ->schema([
                                        Select::make('language')
                                            ->options(function (Get $get, $state) {
                                                // 1. Define all available options
                                                $options = [
                                                    'english' => 'English',
                                                    'french' => 'French',
                                                    'swahili' => 'Swahili',
                                                    'kinyarwanda' => 'Kinyarwanda',
                                                ];

                                                // 2. Get the Primary Language from the parent form
                                                $primary = strtolower($get('../../primary_language') ?? '');

                                                // 3. Get all currently selected languages in the repeater
                                                // We go up one level '../' to get the full repeater array
                                                $selectedInRepeater = collect($get('../..'))
                                                    ->pluck('language') // Extract the 'language' key from each row
                                                    ->filter(fn ($value) => $value !== $state) // Don't filter out the CURRENT row's value
                                                    ->map(fn ($value) => strtolower($value))
                                                    ->toArray();

                                                // 4. Filter the options
                                                return array_filter($options, function ($label, $key) use ($primary, $selectedInRepeater) {
                                                    $keyLower = strtolower($key);
                                                    
                                                    // Hide if it matches Primary Language
                                                    if ($keyLower === $primary) return false;
                                                    
                                                    // Hide if it is already selected in another repeater row
                                                    if (in_array($keyLower, $selectedInRepeater)) return false;

                                                    return true;
                                                }, ARRAY_FILTER_USE_BOTH);
                                            })
                                            ->live() // Ensures the list updates immediately when another row changes
                                            ->native(false)
                                    ])
                                    // --- THIS SECTION HIDES THE BUTTON ---
                                    ->maxItems(function (Get $get) {
                                        $allLanguages = ['english', 'french', 'swahili'];
                                        $primary = strtolower($get('primary_language') ?? '');

                                        // If the primary language is one of our options, the max items 
                                        // in the repeater should be (Total - 1)
                                        if (in_array($primary, $allLanguages)) {
                                            return count($allLanguages) - 1;
                                        }

                                        return count($allLanguages);
                                    })
                                    ->columns(1)
                                    ->itemLabel(fn (array $state): ?string => ucfirst($state['language'] ?? 'New Language'))
                                    ->collapsible()
                                    ->addActionLabel('Add Language')
                                    ->columnSpanFull()
                            ])->columnSpanFull(),
                            
                            RichEditor::make('editorial_focus')
                                ->label(__('Editorial Focus'))
                                ->placeholder(__('Enter editorial focus'))
                                ->columnSpanFull(),
                            
                            Grid::make(3)
                                ->schema([
                                    Select::make('licence_status')
                                        ->label(__('Licence Status'))
                                        ->options(['valid' => 'Valid', 'expired' => 'Expired'])
                                        ->default('valid')
                                        ->required(),
                                    TextInput::make('licence_issuer')
                                        ->label(__('Licence Issuer'))
                                        ->placeholder('RMC')
                                        ->required(),
                                    DatePicker::make('licence_expiry_date')
                                        ->label(__('Licence Expiry Date'))
                                        ->required(),
                                    ])->columnSpanFull(),

                            Grid::make(3)
                                ->schema([
                                    TextInput::make('audience_size_estimate')
                                        ->label(__('Audience Size Estimate'))
                                        ->placeholder(__('Enter audience size estimate'))
                                        ->numeric()
                                        ->required(),

                                    TextInput::make('newsroom_size')
                                        ->label(__('Newsroom Size'))
                                        ->placeholder(__('Enter newsroom size'))
                                        ->numeric()
                                        ->required(),

                                    DatePicker::make('year_started_operations')
                                        ->label(__('Year Started Operations'))
                                        ->required(),
                                    ])->columnSpanFull(),
                                
                                Select::make('location')
                                    ->label(__('District Name'))
                                    ->relationship('district', 'name')
                                    ->preload()
                                    ->searchable()
                                    ->required(),

                                Toggle::make('is_featured')
                                    ->label(__('Is Featured'))
                                    ->onIcon('heroicon-m-check')
                                    ->offIcon('heroicon-m-x-mark')
                                    ->onColor('success')
                                    ->offColor('danger')
                                    ->default(false),
                        ])->columnSpanFull(),
            ]);
    }
}
