<?php

namespace App\Filament\Resources\SspOutputs\Tables;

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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class SspOutputsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('SSP Output Title'))
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn (TextColumn $column): string => strip_tags($column->getState())),

                TextColumn::make('outcome.title')
                    ->label(__('SSP Outcome Title'))
                    ->searchable()
                    ->limit(30)
                    ->tooltip(fn (TextColumn $column): string => strip_tags($column->getState())),

                TextColumn::make('description')
                    ->label(__('SSP Output Description'))
                    ->formatStateUsing(fn (string $state): string => strip_tags($state))
                    ->searchable()
                    ->limit(30)
                    ->extraAttributes([
                        //'data-tippy-placement' => 'bottom',
                        'data-tippy-maxWidth' => '600',
                    ])
                    ->tooltip(fn (TextColumn $column): string => strip_tags($column->getState())),

                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->date('d-m-Y')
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
