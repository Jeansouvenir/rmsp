<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Update Role Information')
                    ->description('Manage the role details and settings.')
                    ->columns(1)
                    ->components([
                        TextInput::make('name')
                    ->required(),
                ])->columnSpanFull()
        ]);
    }
}
