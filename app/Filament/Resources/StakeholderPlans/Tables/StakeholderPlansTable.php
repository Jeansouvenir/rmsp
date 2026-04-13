<?php

namespace App\Filament\Resources\StakeholderPlans\Tables;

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
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class StakeholderPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('stakeholder.name')
                    ->label(__('Stakeholder Name')),

                TextColumn::make('title')
                    ->label(__('Planned Budget Title'))
                    ->limit(50),

                TextColumn::make('planned_budget')
                    ->label(__('Planned Budget Amount'))
                    ->numeric()
                    ->money('RWF')
                    ->summarize(
                        Sum::make()
                            ->label(__('Total Budget'))
                            ->money('RWF')
                    )
                    ->extraAttributes([
                        'class' => 'font-bold text-primary-600 text-success-600', // Makes the total bold and colored
                    ]),

                TextColumn::make('description')
                    ->label(__('Planned Budget Description'))
                    ->formatStateUsing(fn (string $state): string => strip_tags($state))
                    ->limit(30)
                    ->extraAttributes([
                        //'data-tippy-placement' => 'bottom',
                        'data-tippy-maxWidth' => '600',
                    ])
                    ->tooltip(fn (TextColumn $column): string => strip_tags($column->getState())),

                TextColumn::make('strategic_objectives')
                    ->label(__('Stategic Objectives'))
                    ->formatStateUsing(fn (string $state): string => strip_tags($state))
                    ->limit(20)
                    ->tooltip(fn (TextColumn $column): string => strip_tags($column->getState())),
                
                TextColumn::make('created_at')
                    ->label(__('Created At'))
                    ->date('d-m-Y')
                    ->toggleable(isToggledHiddenByDefault: true),
                
            ])
            ->groups([
                Group::make('stakeholder.name')
                    ->label(__('Stakeholder'))
                    ->collapsible(), // Allows users to expand/collapse the group
            ])
            // Optional: Make it grouped by default when the page loads
            ->defaultGroup('stakeholder.name')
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
