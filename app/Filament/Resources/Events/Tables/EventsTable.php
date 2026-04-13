<?php

namespace App\Filament\Resources\Events\Tables;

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

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('Event Name'))
                    ->searchable(),

                TextColumn::make('venue')
                    ->label(__('Event Venue'))
                    ->searchable(),

                TextColumn::make('district.name')
                    ->label(__('District Name'))
                    ->sortable(),

                TextColumn::make('start_date')
                    ->label(__('Start Date'))
                    ->date('d-m-Y H:i')
                    ->sortable(),

                TextColumn::make('end_date')
                    ->label(__('End Date'))
                    ->date('d-m-Y H:i')
                    ->sortable(),

                TextColumn::make('stakeholder.name')
                    ->label(__('Stakeholder Name'))
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('contact_person')
                    ->label(__('Contact Person Name'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('contact_person_phone')
                    ->label(__('Contact Person Phone'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('contact_person_email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('registration_link')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('visibility_status')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('event_report')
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
