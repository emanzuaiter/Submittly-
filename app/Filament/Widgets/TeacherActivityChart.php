<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Assignment;
use App\Models\Submission;
use Carbon\Carbon;

class TeacherActivityChart extends ChartWidget
{
    protected static ?string $heading = 'Assignments Status Overview';

    protected function getData(): array
    {
        $teacherId = auth()->id();
        $now = Carbon::now();

        $assignments = Assignment::whereHas('course', function ($q) use ($teacherId) {
            $q->where('instructor_id', $teacherId);
        });

        $assignmentIds = (clone $assignments)->pluck('id');

        $total = $assignmentIds->count();

        $submitted = Submission::whereIn('assignment_id', $assignmentIds)
            ->distinct('assignment_id')
            ->count('assignment_id');

        $overdue = (clone $assignments)
            ->whereNotIn('id', function ($q) {
                $q->select('assignment_id')->from('submissions');
            })
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $now)
            ->count();

        $waiting = max($total - $submitted - $overdue, 0);

        return [
            'datasets' => [
                [
                    'label' => 'Assignments Overview',
                    'data' => [
                        $submitted,
                        $waiting,
                        $overdue,
                        $total,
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
                    'borderSkipped' => false,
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

    // ✅ نفس إعدادات الأدمن والطالب (دارك + لايت)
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
                        'color' => 'rgba(148,163,184,0.12)', // ناعم في الثيمين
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
                        // ❌ لا usePointStyle → مربعات افتراضية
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
