<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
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
                        ->required()
                        ->string(),

                    TextInput::make('email')
                        ->label('Email address')
                        ->email()
                        ->required(),

                     Textarea::make('app_authentication_secret')
                        ->hiddenOn('edit')
                        ->columnSpanFull(),

                    Textarea::make('app_authentication_recovery_codes')
                        ->hiddenOn('edit')
                        ->columnSpanFull(),

                    Toggle::make('has_email_authentication')
                        ->hiddenOn('edit')
                        ->required(),

                    TextInput::make('password')
                    ->password()
                    ->required()
                    ->hiddenOn('edit')
                    ->required(fn (string $operation): bool => $operation === 'create'),
                ])->columns(2)
                ->columnSpanFull(),
            ]);
    }
}
