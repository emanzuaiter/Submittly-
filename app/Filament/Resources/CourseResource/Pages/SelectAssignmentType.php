<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use Filament\Resources\Pages\Page;

class SelectAssignmentType extends Page
{
    protected static string $resource = CourseResource::class;

    protected static string $view = 'filament.pages.select-assignment-type';

    protected static ?string $title = 'Select Assignment Type';
}
