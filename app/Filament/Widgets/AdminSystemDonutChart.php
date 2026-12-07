<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class AdminSystemDonutChart extends ChartWidget
{
    protected static ?string $heading = 'Users Distribution';
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 1;

    protected function getMaxHeight(): string
    {
        return '275px';
    }

    protected function getMinHeight(): string
    {
        return '275px';
    }

    protected function getData(): array
    {
        $admins = User::where('role_id', 1)->count();
        $teachers = User::where('role_id', 2)->count();
        $students = User::where('role_id', 3)->count();

        $total = $admins + $teachers + $students;

        $adminsPct = $total ? round(($admins / $total) * 100, 1) : 0;
        $teachersPct = $total ? round(($teachers / $total) * 100, 1) : 0;
        $studentsPct = $total ? round(($students / $total) * 100, 1) : 0;

        return [
            'datasets' => [
                [
                    'data' => [$admins, $teachers, $students],
                    'backgroundColor' => [
                        'rgba(239,68,68,0.35)',
                        'rgba(59,130,246,0.35)',
                        'rgba(34,197,94,0.35)',
                    ],
                    'borderWidth' => 0,
                    'hoverOffset' => 0,
                ],
            ],
            'labels' => [
                "Admins ({$admins} — {$adminsPct}%)",
                "Teachers ({$teachers} — {$teachersPct}%)",
                "Students ({$students} — {$studentsPct}%)",
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '70%',
            'maintainAspectRatio' => false,

            // 🟢 نضيف scales وهمية مثل البار
            'scales' => [
                'x' => [
                    'display' => false,
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'display' => false,
                    'grid' => [
                        // نفس خط البار (يغطي الخلفية)
                        'color' => 'rgba(148,163,184,0.12)',
                        'lineWidth' => 1,
                    ],
                ],
            ],

            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'font' => ['size' => 11],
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
        return 'doughnut';
    }
}
