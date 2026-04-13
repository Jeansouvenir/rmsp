<?php

namespace App\Filament\Resources\JournalistProfiles;

use App\Filament\Resources\DocumentResource\Pages\ViewJournalistProfiles;
use App\Filament\Resources\JournalistProfiles\Pages\CreateJournalistProfiles;
use App\Filament\Resources\JournalistProfiles\Pages\EditJournalistProfiles;
use App\Filament\Resources\JournalistProfiles\Pages\ListJournalistProfiles;
use App\Filament\Resources\JournalistProfiles\Schemas\JournalistProfilesForm;
use App\Filament\Resources\JournalistProfiles\Tables\JournalistProfilesTable;
use App\Filament\Resources\JournalistProfiles\Widgets\JournalistsOverview;
use App\Models\JournalistProfiles;
use BackedEnum;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class JournalistProfilesResource extends Resource
{
    protected static ?string $model = JournalistProfiles::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::User;
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('Profiles');
    }

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return JournalistProfilesForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading(__('Journalist Details'))
                    ->schema([
                        Grid::make()
                            ->schema([
                                TextEntry::make('full_name')
                                    ->label(__('Full Name'))
                                    ->weight('bold'),

                                TextEntry::make('gender')
                                    ->label(__('Gender'))
                                    ->weight('bold'),

                                TextEntry::make('date_of_birth')
                                    ->label(__('Date of Birth'))
                                    ->date('d-m-Y')
                                    ->weight('bold'),

                                TextEntry::make('press_card_number')
                                    ->label(__('Press Card Number'))
                                    ->weight('bold'),

                                TextEntry::make('phone')
                                    ->label(__('Phone Number'))
                                    ->weight('bold'),

                                TextEntry::make('email')
                                    ->label(__('Email Address'))
                                    ->weight('bold'),

                                TextEntry::make('district.name')
                                    ->label(__('District'))
                                    ->weight('bold'),

                                TextEntry::make('sector.name')
                                    ->label(__('Sector'))
                                    ->weight('bold'),

                                TextEntry::make('specialization')
                                    ->label(__('Specialization'))
                                    ->weight('bold'),

                                TextEntry::make('accreditation_status')
                                    ->label(__('Accreditation Status'))
                                    ->weight('bold')
                                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                                TextEntry::make('public_visibility_status')
                                    ->label(__('Visibility Status'))
                                    ->weight('bold')
                                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),

                                TextEntry::make('created_at')
                                    ->label(__('Created At'))
                                    ->date('d-m-Y H:i')
                                    ->weight('bold'),
                                
                                ImageEntry::make('photo')
                                    ->label(__('Profile Picture'))
                                    ->disk('public')
                                    ->width(120)
                                    ->height(120)
                                    ->extraImgAttributes([
                                        'class' => 'rounded-xl border border-gray-200 shadow-sm',
                                    ])
                                    ->formatStateUsing(function ($state) {
                                        return is_array($state) ? head($state) : $state;
                                    })
                                    // 5. Hide the entry if there is no photo
                                    ->visible(fn ($state) => !empty($state)),

                            ])->columns(3),

                        TextEntry::make('disability_inclusion_info')
                            ->label(__('Disability Inclusion'))
                            ->html()
                            ->visible(fn ($state) => !empty($state))
                            ->formatStateUsing(fn ($state) => ucfirst($state)),

                        TextEntry::make('bio')
                            ->label(__('Journalist Bio'))
                            ->html()
                            ->visible(fn ($state) => !empty($state))
                            ->formatStateUsing(fn ($state) => ucfirst($state)),
            ])->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return JournalistProfilesTable::configure($table);
    }

    public static function getWidgets(): array
    {
        return [
            JournalistsOverview::class,
        ];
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
            'index' => ListJournalistProfiles::route('/'),
            'create' => CreateJournalistProfiles::route('/create'),
            'view' => ViewJournalistProfiles::route('/{record}'),
            'edit' => EditJournalistProfiles::route('/{record}/edit'),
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
