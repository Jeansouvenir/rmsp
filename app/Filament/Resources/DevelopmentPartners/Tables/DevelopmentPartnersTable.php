<?php

namespace App\Filament\Resources\DevelopmentPartners\Tables;

use App\Models\District;
use App\Models\Sector;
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

class DevelopmentPartnersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->columns([
                TextColumn::make('name')
                    ->label(__('Development Partner')),

                TextColumn::make('stakeholder.name')
                    ->label(__('Stakeholder Name')),

                TextColumn::make('partner_type')
                    ->label(__('Partner Type')),

                TextColumn::make('thematic_focus')
                    ->label(__('Thematic Focus'))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('support_type')
                    ->label(__('Support Type'))
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('operational_period')
                    ->label(__('Operational Period')),

                // TextColumn::make('geographic_scope')
                //     ->label(__('Geographic Scope')),
                TextColumn::make('geographic_scope')
                    ->label(__('Geographic Scope'))
                    ->formatStateUsing(function ($state) {
                        if (empty($state)) return '-';
                        $data = is_string($state) ? json_decode($state, true) : $state;
                        if (isset($data['sector_id'])) {
                            $data = [$data];
                        }
                        if (!is_array($data)) return '-';
                        return collect($data)->map(function ($item) {
                            $dId = $item['district_id'] ?? null;
                            $sId = $item['sector_id'] ?? null;
                            if (!$dId) return null;
                            $districtName = ucfirst(strtolower(District::find($dId)?->name ?? "Unknown"));
                            $sectorName = ucfirst(strtolower(Sector::find($sId)?->name ?? "Unknown"));
                            return "District: {$districtName} | Sector: {$sectorName}";
                        })
                        ->filter()
                        ->join('<br>');
                    })
                    ->searchable()
                    ->badge()
                    ->color('info')
                    ->listWithLineBreaks()
                    ->limitList(3)
                    ->expandableLimitedList()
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
