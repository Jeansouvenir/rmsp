<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Models\Event;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->heading('Event Details')
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Event Name'))
                            ->placeholder(__('Enter event name'))
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->required()
                            ->unique(Event::class, 'slug', ignoreRecord: true),

                        RichEditor::make('description')
                            ->placeholder(__('Enter event description'))
                            ->required()
                            ->columnSpanFull(),

                        FileUpload::make('banner')
                            ->image()
                            ->maxSize(2048)
                            ->directory('/event-banner')
                            ->disk('public')
                            ->columnSpanFull(),

                        TextInput::make('venue')
                            ->label(__('Event Venue Address'))
                            ->placeholder(__('Enter venue address'))
                            ->required(),

                        Select::make('district_id')
                            ->label(__('District'))
                            ->relationship('district', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('event_category_id')
                            ->label(__('Event Category'))
                            ->placeholder(__('Enter category'))
                            ->relationship('categories', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Category Name')
                                    ->placeholder(__('Enter category name'))
                                    ->required()
                                    ->unique('event_categories', 'name'),
                            ])
                            ->createOptionModalHeading('Add New Category')
                            ->required(),

                        Select::make('tags')
                            ->label(__('Event Tag(s)'))
                            ->placeholder(__('Select event tags'))
                            ->relationship('tags', 'name')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Tag Name')
                                    ->placeholder(__('Enter tag name'))
                                    ->required()
                                    ->unique('event_tags', 'name'),
                            ])
                            ->createOptionModalHeading('Add New Tag')
                            ->required(),

                        DateTimePicker::make('published_at')
                            ->label(__('Publish Date & Time'))
                            //->native(false)
                            ->minDate(now()) 
                            ->disabledDates(fn () => []) // Not needed with minDate, but good to know
                            ->helperText('Select a future date to schedule, or leave empty to publish immediately.')
                            ->columnSpanFull()
                            ->suffixAction(
                                Action::make('setNow')
                                    ->icon('heroicon-m-clock')
                                    ->action(fn ($set) => $set('published_at', now()))
                            )
                    ])->columnSpanFull(),

                Section::make()
                    ->columns(2)
                    ->schema([
                        DateTimePicker::make('start_date')
                            ->required(),
                        DateTimePicker::make('end_date')
                            ->required(),
                        Select::make('stakeholder_id')
                            ->label(__('Stakeholder Name'))
                            ->relationship('stakeholder', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('registration_link')
                            ->label(__('Registration Link'))
                            ->placeholder(__('https://abc.org'))
                            ->required(),
                        RichEditor::make('event_report')
                            ->label(__('Event Report'))
                            ->placeholder(__('Enter event report'))
                            ->columnSpanFull(),
                            
                        FileUpload::make('event_report_files')
                            ->label(__('Event Report File(s)'))
                            ->directory('event-reports/private')
                            ->visibility('private')
                            ->multiple()
                            ->reorderable() // Keeps the array index consistent
                            ->appendFiles() // Prevents overwriting previous files by mistake
                            ->acceptedFileTypes([
                                // PDF & Images
                                'application/pdf',
                                'image/*',
                                
                                // Excel (.xls and .xlsx)
                                'application/vnd.ms-excel', 
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                
                                // Word (.doc and .docx)
                                'application/msword',
                                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                
                                // Powerpoint (.ppt and .pptx)
                                'application/vnd.ms-powerpoint',
                                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                                
                                // Text Files (.txt)
                                'text/plain',
                            ])
                            ->maxSize(10240)
                            ->downloadable()
                            ->columnSpanFull(),
                    ])->columnSpanFull(),
                
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('contact_person')
                            ->label(__('Contact Person Name'))
                            ->placeholder(__('Enter contact person name'))
                            ->required()
                            ->columnSpanFull(),
                        TextInput::make('contact_person_phone')
                            ->label(__('Contact Person Phone Number'))
                            ->placeholder(__('Enter contact person phone number'))
                            ->tel()
                            ->required(),
                        TextInput::make('contact_person_email')
                            ->label(__('Contact Person Email Address'))
                            ->placeholder(__('Enter person contact email address'))
                            ->email(),

                        ToggleButtons::make('visibility_status')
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
                            ->inline()
                    ])->columnSpanFull()
            ]);
    }
}
