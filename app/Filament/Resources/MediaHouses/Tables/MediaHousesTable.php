<?php

namespace App\Filament\Resources\MediaHouses\Tables;

use App\Models\MediaType;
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
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MediaHousesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('stakeholder.name')
                    ->searchable()
                    ->sortable(),
            
                TextColumn::make('media_category')
    ->label(__('Categories'))
    ->badge()
    ->separator(',')
    ->formatStateUsing(function ($state) {
        // 1. Fetch all MediaTypes once and cache them in a static variable 
        // to avoid running a query for every row in the table.
        static $types;
        if (! $types) {
            $types = MediaType::pluck('name', 'id')->toArray();
        }

        // 2. Map the ID (state) to the Name
        return $types[$state] ?? $state;
    })
    ->searchable(),

                TextColumn::make('ownership_type')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->searchable(),

                TextColumn::make('broadcast_scope')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                TextColumn::make('primary_language')
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->searchable(),
                    
                TextColumn::make('secondary_language')
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return '-';

                        // If it's JSON string
                        $data = is_string($state) ? json_decode($state, true) : $state;

                        // If it's a single item, wrap it into array
                        if (isset($data['language'])) {
                            $data = [$data];
                        }

                        if (!is_array($data)) return '-';

                        return collect($data)
                            ->pluck('language')
                            ->filter()
                            ->map(fn ($lang) => ucfirst($lang))
                            ->join(', ');
                    })
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                    
                TextColumn::make('licence_status')
                    ->label(__('Licence Status'))
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('licence_issuer')
                    ->label(__('Licence Issuer'))
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('licence_expiry_date')
                    ->label(__('Licence Expiry Date'))
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('audience_size_estimate')
                    ->label(__('Audience Size Status'))
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('newsroom_size')
                    ->label(__('Newsroom Size'))
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('year_started_operations')
                    ->label(__('Year Started Operations'))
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
