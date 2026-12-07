<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Course;
use App\Models\Assignment;
use App\Models\Submission;
use Carbon\Carbon;

class AdminInsights extends StatsOverviewWidget
{
    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        $cardStyle = [
            'class' => '
                bg-gray-900/70
                border border-white/20
                rounded-xl
                shadow-md
                hover:shadow-lg
                transition
            ',
        ];

        $today = Carbon::today();

        // ===== Assignments with at least one submission =====
        $assignmentsWithSubmissions = Assignment::whereHas('submissions')->count();

        // ===== Assignments with no submissions =====
        $assignmentsWithoutSubmissions = Assignment::whereDoesntHave('submissions')->count();

        // ===== Assignments due soon =====
        $dueSoon = Assignment::query()
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays(7))
            ->count();

        return [
            // ===== الصف الأول =====
            Stat::make('🛡️ Admins', User::where('role_id', 1)->count())
                ->description('Total Administrators')
                ->color('danger')
                ->extraAttributes($cardStyle),

            Stat::make('🧑‍💼 Teachers', User::where('role_id', 2)->count())
                ->description('Active teachers')
                ->color('info')
                ->extraAttributes($cardStyle),

            Stat::make('👥 Students', User::where('role_id', 3)->count())
                ->description('Enrolled students')
                ->color('success')
                ->extraAttributes($cardStyle),

            Stat::make('📚 Courses', Course::count())
                ->description('Available courses')
                ->color('warning')
                ->extraAttributes($cardStyle),

            // ===== الصف الثاني =====
            Stat::make('📄 Assignments', Assignment::count())
                ->description('Total assignments')
                ->color('primary')
                ->extraAttributes($cardStyle),

            Stat::make('📩 Assignments with Submissions', $assignmentsWithSubmissions)
                ->description('Assignments that received at least one submission')
                ->color('success')
                ->extraAttributes($cardStyle),

            Stat::make('🚫 Assignments Without Submissions', $assignmentsWithoutSubmissions)
                ->description('Assignments with no student submissions')
                ->color('danger')
                ->extraAttributes($cardStyle),

            Stat::make('⏰ Assignments due within 7 days', $dueSoon)
                ->description('Upcoming deadlines')
                ->color('warning')
                ->extraAttributes($cardStyle),
        ];
    }
}
