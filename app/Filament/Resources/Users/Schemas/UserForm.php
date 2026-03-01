<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use League\CommonMark\Extension\CommonMark\Node\Block\Heading;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Update user Information')
                    ->description('Manage the user details and settings.')
                    ->columns(3)
                    ->components([
                TextInput::make('name')
                    ->required(),

                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),

                Select::make('role_id')
                    ->label(__('User Role'))
                    ->relationship('role', 'name'),

                TextInput::make('password')
                    ->label(__('Password'))
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord) // required only on create
                    ->visible(fn ($livewire) => $livewire instanceof \Filament\Resources\Pages\CreateRecord), // visible only on create
                Toggle::make('is_active')
                    ->label(__('User Account Is Active'))
                    ->default(true)
                    ->required(),
                ])->columnSpanFull(),
            ]);
    }
}
