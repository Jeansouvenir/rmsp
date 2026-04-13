<?php

namespace App\Filament\Resources\Achievements\Tables;

use Filament\Actions\Action;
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
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AchievementsTable
{
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Achievement Details'))
                    ->schema([
                        TextEntry::make('title')
                            ->label(__('Title'))
                            ->weight('bold'),

                        TextEntry::make('year')
                            ->label(__('Year'))
                            ->date('d-m-Y')
                            ->weight('bold'),
                            
                        TextEntry::make('description')
                            ->html()
                            ->columnSpanFull(),

                        TextEntry::make('stakeholder.name')
                            ->label(__('Stakeholder Name'))
                            ->weight('bold'),

                        TextEntry::make('created_at')
                            ->label(__('Created At'))
                            ->date('d-m-Y')
                            ->weight('bold'),
                            
                        TextEntry::make('evidence_document')
                            ->label(__('Evidence Documents'))
                            ->listWithLineBreaks()
                            // We manually generate the URL using our secure route
                            ->url(fn ($state): string => route('secure.document', ['path' => basename($state)]), shouldOpenInNewTab: true)
                            ->formatStateUsing(fn ($state) => basename($state))
                            ->color('primary')
                            ->icon('heroicon-m-lock-closed'),
            ])->columnSpanFull(),
        ]);
    }
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('Achievement Title'))
                    ->searchable(),

                TextColumn::make('year')
                    ->label(__('Year'))
                    ->date('d-m-Y')
                    ->sortable(),

                TextColumn::make('description')
                    ->label(__('Description'))
                    ->searchable()
                    ->formatStateUsing(fn (string $state): string => strip_tags($state))
                    ->limit(30)
                    ->extraAttributes([
                        //'data-tippy-placement' => 'bottom',
                        'data-tippy-maxWidth' => '600',
                    ])
                    ->tooltip(fn (TextColumn $column): string => strip_tags($column->getState())),

                TextColumn::make('stakeholder.name')
                    ->label(__('Stakeholder Name'))
                    ->searchable(),

                TextColumn::make('evidence_document')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('photo_url')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('stakeholder_id')
                    ->label(__('Filter by Stakeholder'))
                    ->relationship('stakeholder', 'name')
                    ->searchable()
                    ->preload()
                    ->indicator('Stakeholder'),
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
