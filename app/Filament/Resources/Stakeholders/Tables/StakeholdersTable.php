<?php

namespace App\Filament\Resources\Stakeholders\Tables;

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

class StakeholdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('logo')
                    ->label(__('Logo'))
                    ->disk('public')
                    ->visibility('public'),

                // TextColumn::make('name')
                //     ->label(__('Stakeholder Name'))
                //     ->searchable()
                //     ->sortable(),

                TextColumn::make('short_name')
                    ->label(__('Short Name'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('date_established')
                    ->label(__('Established Date'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('registration_number')
                    ->label(__('Registration Number'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('registration_status')
                    ->label(__('Registration Status'))
                    ->searchable()
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'active' => 'heroicon-m-bolt',
                        'inactive' => 'heroicon-m-x-circle',
                        default => 'heroicon-m-question-mark-circle',
                    })->toggleable(isToggledHiddenByDefault: true),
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
                //EditAction::make(),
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
