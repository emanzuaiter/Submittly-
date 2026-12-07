<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Assignment;
use App\Models\Submission;
use App\Models\Course;
use Carbon\Carbon;

class StudentSubmissionsChart extends ChartWidget
{
    protected static ?string $heading = 'My Assignments Status';

    protected function getData(): array
    {
        $studentId = auth()->id();
        $now = Carbon::now();

        // Courses الطالب
        $courseIds = Course::whereHas(
            'students',
            fn($q) => $q->where('users.id', $studentId)
        )->pluck('id');

        $assignments = Assignment::whereIn('course_id', $courseIds);

        $totalAssignments = (clone $assignments)->count();

        $submittedIds = Submission::where('student_id', $studentId)
            ->pluck('assignment_id')
            ->unique();

        $submitted = $submittedIds->count();

        // ❌ Overdue
        $overdue = (clone $assignments)
            ->whereNotIn('id', $submittedIds)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $now)
            ->count();

        // ⏳ Still Time
        $waiting = (clone $assignments)
            ->whereNotIn('id', $submittedIds)
            ->where(function ($q) use ($now) {
                $q->whereNull('due_date')
                    ->orWhereDate('due_date', '>=', $now);
            })
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'My Assignments Overview',
                    'data' => [
                        $submitted,
                        $waiting,
                        $overdue,
                        $totalAssignments,
                    ],
                    'backgroundColor' => [
                        'rgba(34,197,94,0.4)',   // green
                        'rgba(245,158,11,0.4)',  // orange
                        'rgba(239,68,68,0.4)',   // red
                        'rgba(96,165,250,0.35)', // blue
                    ],
                    'borderColor' => [
                        '#22c55e',
                        '#f59e0b',
                        '#ef4444',
                        '#60a5fa',
                    ],
                    'borderWidth' => 2,
                    'barThickness' => 36,
                    'maxBarThickness' => 40,
                    'borderRadius' => 0,
                    'borderSkipped' => false, // ✅ نفس الأدمن
                ],
            ],

            'labels' => [
                '✔ Submitted',
                '⏳ Not Submitted',
                '❌ Overdue',
                '📄 Total Assignments',
            ],
        ];
    }

    // ✅ نفس إعدادات الأدمن حرفيًا
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'color' => 'rgba(148,163,184,0.12)',
                        'lineWidth' => 1,
                    ],
                    'border' => [
                        'display' => false,
                    ],
                    'ticks' => [
                        'precision' => 0,
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'padding' => 8,
                    ],
                ],
                'tooltip' => [
                    'backgroundColor' => 'rgba(0,0,0,0.75)',
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
