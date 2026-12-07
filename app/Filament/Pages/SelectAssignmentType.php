<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Http\Request;

class SelectAssignmentType extends Page
{
    protected static string $view = 'filament.pages.select-assignment-type';

    protected static bool $shouldRegisterNavigation = false;

    public int $courseId;

    public function mount(Request $request)
    {
        $this->courseId = $request->get('course_id');
    }
}
