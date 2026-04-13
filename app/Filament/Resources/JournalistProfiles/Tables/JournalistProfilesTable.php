<?php

namespace App\Filament\Resources\JournalistProfiles\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class JournalistProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo')
                    ->label(__('Profile Photo'))
                    ->circular()
                    ->defaultImageUrl(asset('images/default-avatar.png'))
                    ->disk('public'),

                TextColumn::make('full_name')
                    ->label(__('Full Name'))
                    ->searchable(),

                TextColumn::make('gender')
                    ->label(__('Gender'))
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->searchable(),
                
                TextColumn::make('date_of_birth')
                    ->label(__('Date of Birth'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('phone')
                    ->label(__('Phone number'))
                    ->copyable()
                    ->icon('heroicon-m-clipboard-document')
                    ->tooltip('Copy Phone Number')
                    ->copyMessage('Phone copied to clipboard')
                    ->searchable(),

                TextColumn::make('email')
                    ->label(__('Email Address'))
                    ->copyable()
                    ->icon('heroicon-m-clipboard-document')
                    ->tooltip('Copy Email address')
                    ->copyMessage('Email copied to clipboard')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('accreditation_status')
                    ->label(__('Accreditation Status'))
                    ->sortable()

                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('press_card_number')
                    ->label(__('Press Card Number'))
                    ->sortable(),

                TextColumn::make('specialization')
                    ->label(__('Specialization'))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('district.name')
                    ->label(__('District'))
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('sector.name')
                    ->label(__('Sector'))
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('disability_inclusion_info')
                    ->label(__('Disability Inclusion'))
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('bio')
                    ->label(__('Bio'))
                    ->formatStateUsing(fn ($state) => $state ? ucfirst($state) : '-')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->sortable()
                    ->date('d-m-Y')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()::make('view')
                        ->color('gray')
                        ->icon(Heroicon::Eye),

                    EditAction::make('edit')
                        ->color('success')
                        ->icon(Heroicon::PencilSquare),
                    DeleteAction::make('delete')
                        ->color('danger')
                        ->icon(Heroicon::Trash),
                        
                    RestoreAction::make()
                        ->color('warning'),
                    ForceDeleteAction::make(),
                ])
                ->label('More actions')
                ->button()
                ->color('primary'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
        ->defaultSort('created_at', 'desc');
    }
}
