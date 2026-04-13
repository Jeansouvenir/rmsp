<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    TextInput::make('name')
                        ->label(__('Name'))
                        ->placeholder(__('John Doe'))
                        ->required()
                        ->string(),

                    TextInput::make('email')
                        ->label(__('Email address'))
                        ->placeholder(__('johndoe@email.com'))
                        ->email()
                        ->required(),

                    //  Textarea::make('app_authentication_secret')
                    //     ->hiddenOn('edit')
                    //     ->columnSpanFull(),

                    // Textarea::make('app_authentication_recovery_codes')
                    //     ->hiddenOn('edit')
                    //     ->columnSpanFull(),

                    TextInput::make('password')
                        ->label(__('Password'))
                        ->placeholder(__('**********'))
                        ->password()
                        ->required()
                        ->revealable()
                        ->hiddenOn('edit')
                        ->required(fn (string $operation): bool => $operation === 'create'),

                    Toggle::make('is_active')
                        ->label(__('Account Status'))
                        ->onIcon('heroicon-m-check')
                        ->offIcon('heroicon-m-x-mark')
                        ->onColor('success')
                        ->offColor('danger')
                        ->default(true),

                    // user roles
                    Select::make('roles')
                        ->relationship('roles', 'name')
                        ->preload()
                        ->searchable()
                        ->multiple()
                ])->columns(2)
                ->columnSpanFull(),
            ]);
    }
}
