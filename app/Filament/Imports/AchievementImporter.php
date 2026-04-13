<?php

namespace App\Filament\Imports;

use App\Models\Achievement;
use App\Models\Stakeholder;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Support\Number;

class AchievementImporter extends Importer
{
    protected static ?string $model = Achievement::class;

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('title')
                ->label('Title')
                ->requiredMapping()
                ->rules(['required', 'max:255']),

            ImportColumn::make('description')
                ->label('Description')
                ->requiredMapping()
                ->rules(['required']),

            ImportColumn::make('year')
                ->label('Year')
                ->requiredMapping()
                ->rules(['required'])
                ->castStateUsing(function (string $state): string {
                    return \Carbon\Carbon::createFromFormat('d-m-Y', $state)->format('Y-m-d');
                }),

            ImportColumn::make('stakeholder')
                ->fillRecordUsing(function ($record, $state) {
                    // intentionally empty — handled in beforeSave
                }),

            ImportColumn::make('created_at')
                ->label('Created At'),
        ];
    }

    public function beforeSave(): void
    {
        $stakeholderValue = $this->data['stakeholder'] ?? null;

        if ($stakeholderValue) {
            $this->record->stakeholder_id = Stakeholder::where('name', $stakeholderValue)
                ->orWhere('short_name', $stakeholderValue)
                ->value('id');
        }
    }

    public function resolveRecord(): ?Achievement
    {
        return new Achievement();
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your achievement import has completed and ' . Number::format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }
}