<?php

namespace App\Filament\Resources\AssignmentResource\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Submission;
use App\Models\Assignment;

class AssignmentStats extends StatsOverviewWidget
{
    public ?Assignment $record = null;

    protected function getStats(): array
    {
        if (! $this->record) {
            return [];
        }

        $assignment = $this->record;

        $totalStudents = $assignment->course->students()->count();

        $submissions = Submission::where('assignment_id', $assignment->id)->get();

        $submitted = $submissions->unique('student_id')->count();

        $late = $submissions->filter(fn ($submission) =>
            $assignment->due_date &&
            $submission->submitted_at &&
            $submission->submitted_at->gt($assignment->due_date)
        )->count();

        $notSubmitted = max($totalStudents - $submitted, 0);

        $files = $submissions->count();

        return [
            Stat::make('👥 Students', $totalStudents)
                ->color('gray'),

            Stat::make('✅ Submitted', $submitted)
                ->color('success'),

            Stat::make('❌ Not Submitted', $notSubmitted)
                ->color('danger'),

            Stat::make('⏰ Late', $late)
                ->color('warning'),

            Stat::make('📎 Files', $files)
                ->color('info'),
        ];
    }
}
