<?php

namespace App\Filament\Resources\Documents;

use App\Filament\Resources\DocumentResource\Pages\ViewDocument;
use App\Filament\Resources\Documents\Pages\CreateDocument;
use App\Filament\Resources\Documents\Pages\EditDocument;
use App\Filament\Resources\Documents\Pages\ListDocuments;
use App\Filament\Resources\Documents\Schemas\DocumentForm;
use App\Filament\Resources\Documents\Tables\DocumentsTable;
use App\Models\Document;
use BackedEnum;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationGroup(): ?string
    {
        return __('Documents');
    }
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return DocumentForm::configure($schema);
    }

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

                                TextEntry::make('document_type')
                                    ->label(__('Document Type'))
                                    ->weight('bold'),

                                TextEntry::make('publication_date')
                                    ->label(__('Publication Date'))
                                    ->date('d-m-Y'),
                            ])->columns(3),

                        Grid::make()
                            ->schema([
                                 TextEntry::make('authoring_organisation')
                                    ->label(__('Authoring Organization')),

                                TextEntry::make('stakeholder.name')
                                    ->label(__('Stakeholder Name')),

                                TextEntry::make('theme.name')
                                    ->label(__('Theme Name')),
                        ])->columns(3),

                        TextEntry::make('summary')
                            ->label(__('Document Summary'))
                            ->html(),

                        Grid::make()
                            ->schema([
                                TextEntry::make('file_path')
                                    ->label(__('Evidence Document'))
                                    ->icon('heroicon-m-document-text')
                                    ->color('primary')
                                    ->url(fn ($state): ?string => $state)
                                    ->formatStateUsing(fn ($state) => basename($state)) 
                                    ->weight('bold')
                                    ->openUrlInNewTab(),

                                TextEntry::make('keywords')
                                    ->label(__('Keyword(s)')),

                                TextEntry::make('languages')
                                    ->label(__('Languages'))
                                    ->badge()
                                    ->state(fn ($record) => array_column($record->languages ?? [], 'language'))
                                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                        ])->columns(3),

                        Grid::make()
                            ->schema([
                                TextEntry::make('access_level')
                                    ->label(__('Access Level'))
                                    ->formatStateUsing(fn (string $state) => ucfirst($state)),
                                
                                TextEntry::make('date_uploaded')
                                    ->label(__('Date Uploaded'))
                                    ->date('d-m-Y'),
                                
                                TextEntry::make('created_at')
                                    ->label(__('Date Created'))
                                    ->date('d-m-Y'),
                        ])->columns(3),
                        
                        Section::make()
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label(__('Created By:')),
                            ]),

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

    public static function table(Table $table): Table
    {
        return DocumentsTable::configure($table);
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
            'index' => ListDocuments::route('/'),
            'view' => ViewDocument::route('/{record}'),
            'create' => CreateDocument::route('/create'),
            'edit' => EditDocument::route('/{record}/edit'),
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
