<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Post Content')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Post Name'))
                            ->placeholder(__('Enter post name'))
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        TextInput::make('slug')
                            ->disabled()
                            ->dehydrated()
                            ->unique(ignoreRecord: true)
                            ->required(),

                        FileUpload::make('image')
                            ->label(__('Post Image'))
                            ->image()
                            ->maxSize(2048)
                            ->directory('/post-images')
                            ->disk('public')
                            ->columnSpanFull(),

                        RichEditor::make('content')
                            ->label(__('Post Content'))
                            ->placeholder(__('Enter content'))
                            ->required()
                            ->columnSpanFull(),

                        Hidden::make('user_id')
                            ->default(auth()->id()),

                        Select::make('post_category_id')
                            ->label(__('Category Name'))
                            ->relationship(name: 'postCategory', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Category Name')
                                    ->required()
                                    ->unique('post_categories', 'name'),
                            ])
                            ->createOptionModalHeading('Add New Category')
                            ->required(),

                        Select::make('tags')
                            ->label(__('Tag Name'))
                            ->relationship(name: 'postTags', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->multiple()
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('Tag Name')
                                    ->required()
                                    ->unique('post_tags', 'name'),
                            ])
                            ->createOptionModalHeading('Add New Category'),

                        DateTimePicker::make('published_at')
                            ->required()
                            ->label(__('Published At'))
                            ->default(now())
                            ->displayFormat('d-m-Y H:i:s')
                            ->native(false),

                        ToggleButtons::make('status')
                            ->label(__('Status'))
                            ->required()
                            ->options([
                                'published' => 'Published',
                                'draft' => 'Draft',
                                'archive' => 'Archive',
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->colors([
                                'published' => 'success',
                                'draft' => 'gray',
                                'archive' => 'warning',
                                'active' => 'info',
                                'inactive' => 'danger',
                            ])
                            ->icons([
                                'published' => 'heroicon-o-check-circle',
                                'draft' => 'heroicon-o-pencil',
                                'archive' => 'heroicon-o-archive-box',
                                'active' => 'heroicon-o-bolt',
                                'inactive' => 'heroicon-o-x-circle',
                            ])
                            ->inline()
                    ])->columnSpan(2)
            ]);
    }
}
