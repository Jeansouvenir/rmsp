<?php

namespace App\Filament\Resources\MediaAssociations\Tables;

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
use Filament\Tables\Table;

class MediaAssociationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('stakeholder.name')
                    ->sortable(),
                TextColumn::make('membership_type')
                    ->searchable(),
                TextColumn::make('area_of_work')
                    ->searchable(),
                TextColumn::make('number_of_members')
                    ->label(__('Number of Members'))
                    ->numeric()
                    ->sortable()
                    ->summarize(
                        Sum::make()
                            ->label(__('Total Members'))
                            ->numeric()
                    ),
                TextColumn::make('services_offered')
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return '-';

                        // If it's JSON string
                        $data = is_string($state) ? json_decode($state, true) : $state;

                        // If it's a single item, wrap it into array
                        if (isset($data['service_name'])) {
                            $data = [$data];
                        }

                        if (!is_array($data)) return '-';

                        return collect($data)
                            ->pluck('service_name')
                            ->filter()
                            ->map(fn ($lang) => ucfirst($lang))
                            ->join(', ');
                    })
                    ->searchable()
                    ->bulleted()
                    ->limitList(3)
                    ->expandableLimitedList()
                    ->listWithLineBreaks(),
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
