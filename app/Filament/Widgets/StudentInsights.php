<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Course;
use Carbon\Carbon;

class StudentInsights extends StatsOverviewWidget
{
    protected function getColumns(): int
    {
        return 4; 
    }

    protected function getStats(): array
    {
        $studentId = auth()->id();
        $now = Carbon::now();

       
        $courseIds = Course::whereHas('students', fn ($q) =>
            $q->where('users.id', $studentId)
        )->pluck('id');

        $assignments = Assignment::whereIn('course_id', $courseIds);

        $totalAssignments = (clone $assignments)->count();

        $submittedIds = Submission::where('student_id', $studentId)
            ->pluck('assignment_id')
            ->unique();

        $submitted = $submittedIds->count();

        //  Overdue
        $overdue = (clone $assignments)
            ->whereNotIn('id', $submittedIds)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $now)
            ->count();

        //  Still Time
        $waiting = (clone $assignments)
            ->whereNotIn('id', $submittedIds)
            ->where(function ($q) use ($now) {
                $q->whereNull('due_date')
                  ->orWhereDate('due_date', '>=', $now);
            })
            ->count();

        $cardStyle = [
            'class' => '
                bg-gray-800/60 
                border border-gray-700/60
                rounded-xl
                shadow-md 
                hover:shadow-lg 
                transition
            ',
        ];

        return [

            // Total
            Stat::make('📄 Total Assignments', $totalAssignments)
                ->description('Assignments assigned to you')
                ->color('info')
                ->extraAttributes($cardStyle),

            //  Submitted
            Stat::make('✔ Submitted', $submitted)
                ->description('Assignments you submitted')
                ->color('success')
                ->extraAttributes($cardStyle),

            //  Still Time
            Stat::make('⏳ Not Submitted (Still Time)', $waiting)
                ->description('You still can submit')
                ->color('warning')
                ->extraAttributes($cardStyle),

            //  Overdue
            Stat::make('❌ Overdue', $overdue)
                ->description('Submission deadline passed')
                ->color('danger')
                ->extraAttributes($cardStyle),
        ];
    }
}
