<?php

namespace App\Filament\Resources\AssignmentResource\Pages;

use App\Filament\Resources\AssignmentResource;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\AssignmentResource\Widgets\AssignmentStats;

class ViewAssignment extends ViewRecord
{
    protected static string $resource = AssignmentResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            AssignmentStats::class,
        ];
    }
}
