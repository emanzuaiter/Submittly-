<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Assignment;
use Carbon\Carbon;

class AdminSystemBarChart extends ChartWidget
{
    protected static ?string $heading = 'Assignments Overview (Bar)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $today = Carbon::today();

        $open = Assignment::query()
            ->where(function ($q) use ($today) {
                $q->whereNull('due_date')
                    ->orWhereDate('due_date', '>=', $today);
            })
            ->count();

        $dueSoon = Assignment::query()
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', $today)
            ->whereDate('due_date', '<=', $today->copy()->addDays(7))
            ->count();

        $withSubmissions = Assignment::query()
            ->whereHas('submissions')
            ->count();

        $withoutSubmissions = Assignment::query()
            ->whereDoesntHave('submissions')
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'System assignment status overview',
                    'data' => [$open, $dueSoon, $withSubmissions, $withoutSubmissions],
                    'backgroundColor' => [
                        'rgba(59,130,246,0.4)',
                        'rgba(245,158,11,0.4)',
                        'rgba(34,197,94,0.4)',
                        'rgba(239,68,68,0.4)',
                    ],
                    'borderColor' => [
                        '#3b82f6',
                        '#f59e0b',
                        '#22c55e',
                        '#ef4444',
                    ],
                    'borderWidth' => 2,
                    'barThickness' => 36,
                    'maxBarThickness' => 40,
                    'borderRadius' => 0,
                    'borderSkipped' => false,
                ],
            ],
            'labels' => [
                'Open',
                'Due Soon',
                'With Submissions',
                'Without Submissions',
            ],
        ];
    }

    // ✅ هون التحكم الحقيقي بالـ Grid lines (للدارك واللايت)
    protected function getOptions(): array
    {
        return [
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'beginAtZero' => true,

                    // ✅ خط موجود بس ناعم جدًا في الاثنين
                    'grid' => [
                        'color' => 'rgba(148,163,184,0.12)', // soft slate line
                        'lineWidth' => 1,
                    ],

                    // (اختياري) خفف إطار المحور نفسه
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
