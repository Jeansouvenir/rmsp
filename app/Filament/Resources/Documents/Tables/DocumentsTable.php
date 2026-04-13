<?php

namespace App\Filament\Resources\Documents\Tables;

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
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DocumentsTable
{
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Achievement Details'))
                    ->schema([
                        TextEntry::make('title')
                            ->label(__('Titlerial'))
                            ->weight('bold'),

                            
                        // TextEntry::make('evidence_document')
                        //     ->label(__('Evidence Documents'))
                        //     ->listWithLineBreaks()
                        //     // We manually generate the URL using our secure route
                        //     ->url(fn ($state): string => route('secure.document', ['path' => basename($state)]), shouldOpenInNewTab: true)
                        //     ->formatStateUsing(fn ($state) => basename($state))
                        //     ->color('primary')
                        //     ->icon('heroicon-m-lock-closed'),
            ])->columnSpanFull(),
        ]);
    }
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('Document Title'))
                    ->placeholder(__('Enter document title'))
                    ->searchable(),
                TextColumn::make('document_type')
                    ->label(__('Document Type'))
                    ->searchable(),
            
                TextColumn::make('user.name')
                    ->label(__('Uploaded By'))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('publication_date')
                    ->label(__('Publication Date'))
                    ->date('d-m-Y')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('authoring_organisation')
                    ->label(__('Authoring Organization'))
                    ->searchable(),
                TextColumn::make('stakeholder.name')
                    ->label(__('Stakeholder Name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('theme.name')
                    ->label(__('Theme Name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('keywords')
                    ->label(__('Keywords'))
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => is_array($state) ? implode(', ', $state) : $state)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('file_path')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('access_level')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('date_uploaded')
                    ->date()
                    ->sortable()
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
