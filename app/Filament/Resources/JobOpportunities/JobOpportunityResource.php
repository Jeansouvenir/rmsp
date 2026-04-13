<?php

namespace App\Filament\Resources\JobOpportunities;

use App\Filament\Resources\JobOpportunities\Pages\CreateJobOpportunity;
use App\Filament\Resources\JobOpportunities\Pages\EditJobOpportunity;
use App\Filament\Resources\JobOpportunities\Pages\ListJobOpportunities;
use App\Filament\Resources\JobOpportunities\Schemas\JobOpportunityForm;
use App\Filament\Resources\JobOpportunities\Tables\JobOpportunitiesTable;
use App\Filament\Resources\JobOpportunities\Widgets\JobOpportunitiesOverview;
use App\Filament\Resources\JobOpportunityResource\Pages;
use App\Models\JobOpportunity;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class JobOpportunityResource extends Resource
{
    protected static ?string $model = JobOpportunity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Briefcase;

    protected static ?string $recordTitleAttribute = 'title';
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Achievement Details'))
                    ->schema([
                        Grid::make()
                            ->schema([
                                TextEntry::make('title')
                                    ->label(__('Title'))
                                    ->weight('bold'),

                                TextEntry::make('job_position')
                                    ->label(__('Job Position'))
                                    ->weight('bold'),

                                TextEntry::make('posted_on')
                                    ->label(__('Posted Date'))
                                    ->date('d-m-Y'),
                            ])->columns(3),

                        Grid::make()
                            ->schema([
                                TextEntry::make('stakeholder.name')
                                    ->label(__('Stakeholder Name'))
                                    ->weight('bold'),

                                TextEntry::make('jobCategory.title')
                                    ->label(__('Job Category'))
                                    ->weight('bold'),

                                TextEntry::make('job_location')
                                    ->label(__('Job Location'))
                                    ->weight('bold'),

                            ])->columns(3),

                            TextEntry::make('description')
                                ->label(__('Job Description'))
                                ->html(),

                            Grid::make()
                                ->schema([
                                    TextEntry::make('posted_on')
                                        ->label(__('Posted Date'))
                                        ->weight('bold'),

                                    TextEntry::make('end_date')
                                        ->label(__('End Date'))
                                        ->weight('bold'),

                                    TextEntry::make('status')
                                        ->label(__('Job Status'))
                                        ->weight('bold')
                                        ->badge()
                                        ->color('info')
                                        ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                            ])->columns(3),

                            Grid::make()
                                ->schema([
                                    TextEntry::make('attachment')
                                        ->label(__('Attachment'))
                                        ->icon('heroicon-m-document-text')
                                        ->color('primary')
                                        ->weight('bold')
                                        ->url(function ($state) {
                                            if (empty($state)) return null;
                                            $path = is_array($state) ? head($state) : $state;
                                            return Storage::disk('public')->url($path);
                                        })
                                        ->openUrlInNewTab()
                                        ->formatStateUsing(function ($state) {
                                            $path = is_array($state) ? head($state) : $state;
                                            return $path ? ucfirst(basename($path)) : __('No Attachment');
                                        })
                                        ->visible(fn ($state) => !empty($state)),
                                ])->columns(3),
            ])->columnSpanFull(),
        ]);
    }
    public static function getWidgets(): array
    {
        return [
            JobOpportunitiesOverview::class,
        ];
    }
    public static function getNavigationGroup(): ?string
    {
        return __('Jobs');
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return JobOpportunityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JobOpportunitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListJobOpportunities::route('/'),
            'create' => CreateJobOpportunity::route('/create'),
            'view' => Pages\ViewJobOpportunity::route('/{record}'),
            'edit' => EditJobOpportunity::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
        ]);
    }
}
