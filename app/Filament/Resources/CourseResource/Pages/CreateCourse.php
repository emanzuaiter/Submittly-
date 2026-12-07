<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Tables\Columns\BadgeColumn;


class CreateCourse extends CreateRecord
{
    protected static string $resource = CourseResource::class;
    
}
