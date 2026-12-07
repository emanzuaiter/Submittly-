<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Assignment;
use App\Models\Submission;
use Carbon\Carbon;

class TeacherInsights extends StatsOverviewWidget
{
    protected function getColumns(): int
    {
        return 4; // ⬅️ صاروا 4 كاردات
    }

    protected function getStats(): array
    {
        $teacherId = auth()->id();
        $now = Carbon::now();

        $assignments = Assignment::whereHas('course', function ($q) use ($teacherId) {
            $q->where('instructor_id', $teacherId);
        });

        $assignmentIds = (clone $assignments)->pluck('id');

        $totalAssignments = $assignmentIds->count();

        // ✔ Assignments عليها تسليم
        $submitted = Submission::whereIn('assignment_id', $assignmentIds)
            ->distinct('assignment_id')
            ->count('assignment_id');

        // 🔴 Overdue (ولا طالب سلّم + انتهى الوقت)
        $overdue = (clone $assignments)
            ->whereNotIn('id', function ($q) {
                $q->select('assignment_id')->from('submissions');
            })
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $now)
            ->count();

        // 🟡 Not Submitted (Still Time)
        $waiting = max($totalAssignments - $submitted - $overdue, 0);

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

            // 📄 Total
            Stat::make('📄 Total Assignments', $totalAssignments)
                ->description('Assignments in your courses')
                ->color('info')
                ->extraAttributes($cardStyle),

            // ✔ Submitted
            Stat::make('✔ Submitted', $submitted)
                ->description('Assignments with at least one submission')

                ->color('success')
                ->extraAttributes($cardStyle),

            // 🟡 Still Time
            Stat::make('⏳ Not Submitted (Still Time)', $waiting)
                ->description('Deadline not reached yet')
                ->color('warning')
                ->extraAttributes($cardStyle),

            // 🔴 Overdue
            Stat::make('❌ Overdue', $overdue)
                ->description('Deadline passed with no submissions')
                ->color('danger')
                ->extraAttributes($cardStyle),
        ];
    }
}
