<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Assignment;
use Illuminate\Http\Request;

class CreateMcqAssignment extends Page
{
    protected static string $view = 'filament.pages.create-mcq-assignment';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $title = 'Create MCQ Assignment';

    public ?int $courseId = null;

    public string $assignmentTitle = '';
    public ?string $description = null;
    public ?string $due_date = null;

    public function mount(Request $request)
    {
        $this->courseId = $request->get('course_id');
    }

    public function create()
    {
        $assignment = Assignment::create([
            'course_id' => $this->courseId,
            'title' => $this->assignmentTitle,
            'description' => $this->description,
            'due_date' => $this->due_date,
            'type' => 'mcq',
        ]);

        return redirect()->to(
            url('/admin/mcq/' . $assignment->id . '/questions')
        );
    }
}
