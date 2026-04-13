<?php

namespace App\Filament\Resources\ProjectEntries\Pages;

use App\Filament\Resources\ProjectEntries\ProjectEntryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProjectEntry extends CreateRecord
{
    protected static string $resource = ProjectEntryResource::class;
}
