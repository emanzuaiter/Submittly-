<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class AdminUsersChart extends ChartWidget
{
    protected static ?string $heading = 'User Distribution';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => [
                        User::where('role_id', 1)->count(), // Admins
                        User::where('role_id', 2)->count(), // Teachers
                        User::where('role_id', 3)->count(), // Students
                    ],
                ],
            ],
            'labels' => ['Admins', 'Teachers', 'Students'],
        ];
    }

    protected function getType(): string
    {
        return 'bar'; 
    }
}
